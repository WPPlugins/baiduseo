<?php
if(!defined('ABSPATH'))exit;

class baiduseo_llms_export{
    private const OPTION = 'seo_llms_export_job';
    private const HOOK = 'baiduseo_llms_export_batch';
    private const BATCH_SIZE = 200;

    public function init(){
        add_action(self::HOOK,[$this,'process'],10,1);
        add_action('wp_ajax_baiduseo_llms_export',[$this,'ajax']);
    }

    public function ajax(){
        if(!current_user_can('manage_options') || !isset($_POST['nonce']) ||
            !wp_verify_nonce(sanitize_text_field(wp_unslash($_POST['nonce'])),'baiduseo')){
            echo wp_json_encode(['code'=>0,'msg'=>'没有权限']);exit;
        }
        $operation = isset($_POST['operation']) ? sanitize_key(wp_unslash($_POST['operation'])) : 'status';
        if(!in_array($operation,['status','start','process','cancel'],true)){
            echo wp_json_encode(['code'=>0,'msg'=>'无效的导出操作']);exit;
        }
        $result = $this->$operation();
        if(is_wp_error($result)){
            echo wp_json_encode(['code'=>0,'msg'=>$result->get_error_message(),'data'=>$this->status()]);exit;
        }
        echo wp_json_encode(['code'=>1,'data'=>$result]);exit;
    }

    private function job(){
        $job = get_option(self::OPTION);
        return is_array($job) ? $job : [];
    }

    private function save($job){
        if(get_option(self::OPTION) === false){
            $saved = add_option(self::OPTION,$job,'',false);
        }else{
            $saved = update_option(self::OPTION,$job,false);
        }
        if(!$saved && get_option(self::OPTION) !== $job)throw new RuntimeException('无法保存导出进度，请检查数据库');
    }

    private function temporary_path($job){
        if(empty($job['id']) || !preg_match('/^[a-f0-9-]{36}$/',$job['id'])){
            throw new RuntimeException('导出任务标识无效，请重新生成');
        }
        return ABSPATH . '.llms-articles-' . $job['id'] . '.tmp';
    }

    private function lock(){
        try {
            $handle = new SplFileObject(ABSPATH . '.llms-export.lock', 'c');
        } catch (RuntimeException $error) {
            return new WP_Error('llms_permissions','网站目录无法写入，请检查文件权限；全量导出需要直接写入权限');
        }
        if(!$handle->flock(LOCK_EX | LOCK_NB)){
            return new WP_Error('llms_busy','正在处理另一批文章，请稍后重试');
        }
        return $handle;
    }

    private function schedule($job){
        if(!wp_next_scheduled(self::HOOK,[$job['id']])){
            wp_schedule_single_event(time() + 10,self::HOOK,[$job['id']]);
        }
    }

    public function status(){
        $job = $this->job();
        $file = ABSPATH . 'llms-articles.txt';
        clearstatcache(true,$file);
        $available = is_file($file);
        $status = isset($job['status']) ? $job['status'] : 'idle';
        $total = isset($job['total']) ? (int)$job['total'] : 0;
        $processed = isset($job['processed']) ? (int)$job['processed'] : 0;
        return [
            'status'=>$status,
            'total'=>$total,
            'processed'=>$processed,
            'percent'=>$status === 'completed' ? 100 : ($total ? min(99,(int)floor($processed * 100 / $total)) : 0),
            'message'=>isset($job['message']) ? $job['message'] : '',
            'startedAt'=>isset($job['started_at']) ? $job['started_at'] : '',
            'completedAt'=>isset($job['completed_at']) ? $job['completed_at'] : '',
            'fileAvailable'=>$available,
            'fileUrl'=>site_url('/llms-articles.txt'),
            'fileBytes'=>$available ? filesize($file) : 0,
            'cronDisabled'=>defined('DISABLE_WP_CRON') && DISABLE_WP_CRON,
        ];
    }

    public function start(){
        $lock = $this->lock();
        if(is_wp_error($lock))return $lock;
        $path = '';
        try{
            $previous = $this->job();
            if(isset($previous['status']) && in_array($previous['status'],['running','publishing'],true)){
                return new WP_Error('llms_running','已有全量导出任务，请等待完成或先取消');
            }
            global $wpdb;
            $snapshot = $wpdb->get_row("SELECT COUNT(*) AS total, COALESCE(MAX(ID),0) AS max_id FROM {$wpdb->posts} WHERE post_type='post' AND post_status='publish' AND post_password=''");
            if(!$snapshot || $wpdb->last_error)throw new RuntimeException('无法统计公开文章，请检查数据库');
            $job = [
                'id'=>wp_generate_uuid4(),
                'status'=>'running',
                'total'=>(int)$snapshot->total,
                'max_id'=>(int)$snapshot->max_id,
                'last_id'=>0,
                'processed'=>0,
                'started_at'=>current_time('Y-m-d H:i:s'),
                'message'=>'',
            ];
            $path = $this->temporary_path($job);
            $header = "\xEF\xBB\xBF" . '# 全量公开文章清单' . "\n" . 'Export-ID: ' . $job['id'] . "\n";
            $header .= 'Generated: ' . $job['started_at'] . "\n\n";
            if(@file_put_contents($path,$header,LOCK_EX) !== strlen($header)){
                throw new RuntimeException('无法创建临时清单，请检查网站目录权限和磁盘空间');
            }
            $job['bytes'] = strlen($header);
            $this->save($job);
            $this->schedule($job);
            if(!empty($previous['id'])){
                wp_clear_scheduled_hook(self::HOOK,[$previous['id']]);
                $previous_path = $this->temporary_path($previous);
                if(is_file($previous_path))wp_delete_file($previous_path);
            }
            return $this->status();
        }catch(Throwable $error){
            if($path && is_file($path))wp_delete_file($path);
            return new WP_Error('llms_start',$error->getMessage());
        }finally{
            $lock->flock(LOCK_UN);
        }
    }

    private function publish(&$job){
        $job['status'] = 'publishing';
        $this->save($job);
        $temporary = $this->temporary_path($job);
        $final = ABSPATH . 'llms-articles.txt';
        if(is_file($temporary)){
            // phpcs:ignore WordPress.WP.AlternativeFunctions.rename_rename -- Atomic replacement keeps the previous download intact on failure. WP_Filesystem_Direct::move() removes the destination before renaming.
            if(!@rename($temporary,$final)){
                throw new RuntimeException('无法替换正式清单，旧文件已保留，请检查文件权限');
            }
        }else{
            try {
                $header = (new SplFileObject($final, 'rb'))->fread(256);
            } catch (RuntimeException $error) {
                $header = false;
            }
            if($header === false || strpos($header,'Export-ID: ' . $job['id']) === false){
                throw new RuntimeException('临时清单丢失，请重新生成');
            }
        }
        $job['status'] = 'completed';
        $job['completed_at'] = current_time('Y-m-d H:i:s');
        $this->save($job);
        wp_clear_scheduled_hook(self::HOOK,[$job['id']]);
    }

    public function process($job_id = ''){
        $lock = $this->lock();
        if(is_wp_error($lock)){
            $job = $this->job();
            if(!empty($job['id']) && in_array($job['status'],['running','publishing'],true))$this->schedule($job);
            return $lock;
        }
        $handle = null;
        $job = [];
        try{
            $job = $this->job();
            if(!$job || ($job_id && $job_id !== $job['id']) || !in_array($job['status'],['running','publishing'],true)){
                return $this->status();
            }
            $this->schedule($job);
            if($job['status'] === 'publishing'){
                $this->publish($job);
                return $this->status();
            }
            try {
                $handle = new SplFileObject($this->temporary_path($job), 'r+b');
            } catch (RuntimeException $error) {
                throw new RuntimeException('无法恢复临时清单，请检查磁盘空间后重新生成');
            }
            if(($handle->fstat()['size'] ?? 0) < $job['bytes'] || !$handle->ftruncate($job['bytes']) || $handle->fseek($job['bytes']) !== 0){
                throw new RuntimeException('无法恢复临时清单，请检查磁盘空间后重新生成');
            }
            global $wpdb;
            $ids = $wpdb->get_col($wpdb->prepare("SELECT ID FROM {$wpdb->posts} WHERE post_type='post' AND post_status='publish' AND post_password='' AND ID > %d AND ID <= %d ORDER BY ID ASC LIMIT %d",$job['last_id'],$job['max_id'],self::BATCH_SIZE));
            if($wpdb->last_error)throw new RuntimeException('文章查询失败，请检查数据库');
            if($ids){
                $posts = get_posts([
                    'post_type'=>'post','post_status'=>'publish','has_password'=>false,
                    'numberposts'=>self::BATCH_SIZE,'post__in'=>array_map('intval',$ids),'orderby'=>'post__in',
                ]);
                if($wpdb->last_error)throw new RuntimeException('文章读取失败，请检查数据库');
                $text = '';
                foreach($posts as $post){
                    $title = trim(preg_replace('/\s+/u',' ',wp_strip_all_tags(get_the_title($post))));
                    $excerpt = trim(preg_replace('/\s+/u',' ',wp_html_excerpt($post->post_excerpt,160)));
                    $url = esc_url_raw(get_permalink($post));
                    $text .= '- ' . $title . ': ' . $url . ($excerpt ? ' - ' . $excerpt : '') . "\n";
                }
                if($text !== '' && $handle->fwrite($text) !== strlen($text)){
                    throw new RuntimeException('文章写入失败，请检查磁盘空间');
                }
                if(!$handle->fflush())throw new RuntimeException('无法保存文章清单，请检查磁盘空间');
                $job['bytes'] = $handle->ftell();
                $job['last_id'] = (int)end($ids);
                $job['processed'] += count($posts);
                $this->save($job);
            }
            $handle = null;
            if(count($ids) < self::BATCH_SIZE || $job['last_id'] >= $job['max_id']){
                $this->publish($job);
            }else{
                $this->schedule($job);
            }
            return $this->status();
        }catch(Throwable $error){
            if($job){
                $job['status'] = 'failed';
                $job['message'] = $error->getMessage();
                $this->save($job);
                wp_clear_scheduled_hook(self::HOOK,[$job['id']]);
            }
            return new WP_Error('llms_process',$error->getMessage());
        }finally{
            $handle = null;
            $lock->flock(LOCK_UN);
        }
    }

    public function cancel(){
        $lock = $this->lock();
        if(is_wp_error($lock))return $lock;
        try{
            $job = $this->job();
            if($job && in_array($job['status'],['running','publishing'],true)){
                $path = $this->temporary_path($job);
                if(is_file($path)){
                    wp_delete_file($path);
                    clearstatcache(true, $path);
                    if(is_file($path))return new WP_Error('llms_cancel','无法清理临时清单，请稍后重试');
                }
                wp_clear_scheduled_hook(self::HOOK,[$job['id']]);
                $job['status'] = 'canceled';
                $this->save($job);
            }
            return $this->status();
        }finally{
            $lock->flock(LOCK_UN);
        }
    }
}

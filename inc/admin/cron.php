<?php
if(!defined('ABSPATH'))exit;
class baiduseo_cron{
    public const TASKS = [
        'baiduseo_cronhook' => ['hourly', 'baiduseo_cronexec'],
        'baiduseo_original_sync' => ['baiduseo_every_five_minute', 'baiduseo_tongbu5'],
        'baiduseo_original_submit' => ['hourly', 'submit_original'],
        'baiduseo_traffic_maintenance' => ['baiduseo_every_five_minute', 'baiduseo_liuliang'],
        'baiduseo_site_maintenance' => ['hourly', 'site_maintenance'],
    ];

    public function init() {
        foreach (self::TASKS as $hook => [, $callback]) {
            add_action($hook, [$this, $callback]);
        }
        $this->schedule();
    }

    public function schedule() {
        $delay = 0;
        foreach (self::TASKS as $hook => [$interval]) {
            if (!wp_next_scheduled($hook)) {
                wp_schedule_event(time() + $delay, $interval, $hook);
            }
            $delay += 15;
        }
    }

    public static function with_lock($name, callable $callback) {
        global $wpdb;
        $key = 'baiduseo_' . md5(DB_NAME . ':' . $wpdb->prefix . ':' . $name);
        if ((int)$wpdb->get_var($wpdb->prepare('SELECT GET_LOCK(%s, 0)', $key)) !== 1) {
            return null;
        }
        try {
            return $callback();
        } finally {
            $wpdb->get_var($wpdb->prepare('SELECT RELEASE_LOCK(%s)', $key));
        }
    }

    public function submit_original() {
        if (!empty(get_option('baiduseo_wyc')['wyc'])) {
            self::with_lock('original_automatic', [$this, 'baiduseo_wyc']);
        }
    }

    public function baiduseo_cronexec(){
        require_once(ABSPATH . 'wp-admin/includes/file.php');
        $baiduseo_auto = get_option('baiduseo_zz');
        if(isset($baiduseo_auto['status']) && is_string($baiduseo_auto['status']) &&  strpos($baiduseo_auto['status'],'2') !== false){
            if(isset($baiduseo_auto['pingtai']) && is_string($baiduseo_auto['pingtai']) && in_array('1', array_map('trim', explode(',', $baiduseo_auto['pingtai'])), true)){
    	        $today = date_i18n('Y-m-d', current_time('timestamp'));
    	        $baiduseo_bd_chao = get_option('baiduseo_bd_chao');
    
    	        if($baiduseo_bd_chao!=$today){
    	            $this->baiduseo_zz();
    	        }
    	    }
    	    if(isset($baiduseo_auto['pingtai']) && is_string($baiduseo_auto['pingtai']) && strpos($baiduseo_auto['pingtai'],'2')!==false){
    	         $this->baiduseo_bing();
    	    }
    	    
    	    if(isset($baiduseo_auto['pingtai']) && is_string($baiduseo_auto['pingtai']) && strpos($baiduseo_auto['pingtai'],'4')!==false){
    	         $this->baiduseo_google();
    	    }
        	if(isset($baiduseo_auto['pingtai']) && is_string($baiduseo_auto['pingtai']) && (strpos($baiduseo_auto['pingtai'],'5')!==false || strpos($baiduseo_auto['pingtai'],'6')!==false || strpos($baiduseo_auto['pingtai'],'7')!==false || strpos($baiduseo_auto['pingtai'],'8')!==false || strpos($baiduseo_auto['pingtai'],'9')!==false || strpos($baiduseo_auto['pingtai'],'10')!==false )){
    	         $this->baiduseo_indexnow();
    	    }
        }
    }

    public function site_maintenance() {
        require_once(ABSPATH . 'wp-admin/includes/file.php');
        if (!empty(get_option('baiduseo_zhizhu')['open'])) {
            $this->baiduseo_zhizhu();
        }
        $this->baiduseo_kp();
        $this->wztkj_linkhh();
        $sitemap = get_option('seo_baidu_sitemap');
        if (!empty($sitemap['sitemap_open'])) {
            $this->baiduseo_sitemap();
        }
        if (!empty($sitemap['silian_open'])) {
            $this->baiduseo_silian();
        }
        $this->baiduseo_tongji();
        $this->baiduseo_clear_log();
    }

    public function baiduseo_tongbu5() {
        baiduseo_original::sync();
    }

    public function  baiduseo_indexnow(){
        
        global $wpdb;
        $baiduseo_wzt_log = baiduseo_kp::baiduseo_wzt_log();
        if($baiduseo_wzt_log){
            $token = baiduseo_kp::baiduseo_get_key();
            
        
        global $wp_rewrite;
	    if(!$wp_rewrite){
	       $wp_rewrite = new wp_rewrite();
	    }
	    
	    $baiduseo_auto = get_option('baiduseo_zz');
	    $pingtai = explode(',',$baiduseo_auto['pingtai']);
	    if(isset($baiduseo_auto['guowai_num']) && $baiduseo_auto['guowai_num']){
	        $bdpt_num = $baiduseo_auto['guowai_num'];
	    }else{
	        return;
	    }
	    if(!isset($token[0])){
	        return;
	    }
        $baiduseo_indexnow_record = get_option('baiduseo_indexnow_record');
        
        if(isset($baiduseo_auto['post_type']) && $baiduseo_auto['post_type']){
            
            
            if(isset($baiduseo_indexnow_record['id']) && $baiduseo_indexnow_record['id']){
                $id =$baiduseo_indexnow_record['id'];
            }else{
                $id = 0;
            }
          
            $article = $wpdb->get_results($wpdb->prepare('select ID from '.$wpdb->prefix . 'posts where post_status="publish" AND FIND_IN_SET(`post_type`,%s) and ID>%d order by ID asc limit %d',$baiduseo_auto['post_type'],$id,$bdpt_num),ARRAY_A);
            
           
        	$urls = [];
        	if(!empty($article)){
        	    $ids = end($article)['ID'];
                foreach($article as $key=>$val){
                    $urls[] = get_permalink($val["ID"]);
                    
                }
                foreach($pingtai as $s=>$ss){
                    if($ss>4){
                    baiduseo_zz::indexnow($urls,$ids,0,$ss);
                    }
                }
              
            }else{
                $baiduseo_indexnow_record['id'] =0;
                update_option('baiduseo_indexnow_record',$baiduseo_indexnow_record);
            }
        }
        $baiduseo_indexnow_record = get_option('baiduseo_indexnow_record');
        if(isset($baiduseo_auto['post_type']) && $baiduseo_auto['post_type']){
           
            if(isset($baiduseo_indexnow_record['tag_id']) && $baiduseo_indexnow_record['tag_id']){
                $tag_id =$baiduseo_indexnow_record['tag_id'];
            }else{
                $tag_id = 0;
            }
          
            $tag = $wpdb->get_results($wpdb->prepare('select a.term_id,b.taxonomy from '.$wpdb->prefix . 'terms as a left join '.$wpdb->prefix . 'term_taxonomy as b on a.term_id=b.term_id  where FIND_IN_SET(`taxonomy`,%s)  and a.term_id>%d limit  %d',$baiduseo_auto['post_type'],$tag_id,$bdpt_num),ARRAY_A);
            
            if(!empty($tag)){
                
                $ids = end($tag)['term_id'];
                $urls = [];
                foreach($tag as $k=>$v){
                    
                    if($v['taxonomy']=='category'){
                        $urls[] = get_category_link($v['term_id']);
                        
                    }elseif($v['taxonomy']=='post_tag'){
                         
                         $urls[] =get_tag_link($v['term_id']);
                        
                    }else{
                        $term = get_term_by('ID',$v['term_id'],$v['term_id']);
                        if($term){
                            $urls[] = $term;
                            
                        }
                         
                    }
                     foreach($pingtai as $s=>$ss){
                                if($ss>4){
                                baiduseo_zz::indexnow($urls,0,$ids,$ss);
                                }
                            }
                    
                }
                
            }else{
                $baiduseo_indexnow_record = get_option('baiduseo_indexnow_record');
                $baiduseo_indexnow_record['tag_id'] = 0;
                $ids = 0;
                update_option('baiduseo_indexnow_record',$baiduseo_indexnow_record);
            }
            
        }
        }
    }
    public function baiduseo_google(){
         global $wpdb;
         $baiduseo_wzt_log = baiduseo_kp::baiduseo_wzt_log();
        if($baiduseo_wzt_log){
            
           $token = baiduseo_kp::baiduseo_get_key();
            
        global $wp_rewrite;
	    if(!$wp_rewrite){
	       $wp_rewrite = new wp_rewrite();
	    }
	    
	    $baiduseo_auto = get_option('baiduseo_zz');
	    if(isset($baiduseo_auto['guowai_num']) && $baiduseo_auto['guowai_num']){
	        $bdpt_num = $baiduseo_auto['guowai_num'];
	    }else{
	        return;
	    }
	    
        $baiduseo_google_record = get_option('baiduseo_google_record');
        
        if(isset($baiduseo_auto['post_type']) && $baiduseo_auto['post_type']){
            
            if(!isset($token[0])){
                return;
            }
            if(isset($baiduseo_google_record['id']) && $baiduseo_google_record['id']){
                $id =$baiduseo_google_record['id'];
            }else{
                $id = 0;
            }
          
            $article = $wpdb->get_results($wpdb->prepare('select ID from '.$wpdb->prefix . 'posts where post_status="publish" AND FIND_IN_SET(`post_type`,%s) and ID>%d order by ID asc limit %d',$baiduseo_auto['post_type'],$id,$bdpt_num),ARRAY_A);
            
            
        	$urls = [];
        	if(!empty($article)){
        	    $ids = end($article)['ID'];
                foreach($article as $key=>$val){
                    baiduseo_zz::google(get_permalink($val["ID"]),$ids);
                }
              
            }else{
                $baiduseo_google_record['id'] =0;
                update_option('baiduseo_google_record',$baiduseo_google_record);
            }
        }
        $baiduseo_google_record = get_option('baiduseo_google_record');
        if(isset($baiduseo_auto['post_type']) && $baiduseo_auto['post_type']){
           
            if(isset($baiduseo_google_record['tag_id']) && $baiduseo_google_record['tag_id']){
                $tag_id =$baiduseo_google_record['tag_id'];
            }else{
                $tag_id = 0;
            }
            if(!isset($token[1])){
                return;
            }
            $tag = $wpdb->get_results($wpdb->prepare('select a.term_id,b.taxonomy from '.$wpdb->prefix . 'terms as a left join '.$wpdb->prefix . 'term_taxonomy as b on a.term_id=b.term_id  where FIND_IN_SET(`taxonomy`,%s)  and a.term_id>%d limit  %d',$baiduseo_auto['post_type'],$tag_id,$bdpt_num),ARRAY_A);
            
            if(!empty($tag)){
                
                $ids = end($tag)['term_id'];
                foreach($tag as $k=>$v){
                    
                    if($v['taxonomy']=='category'){
                        
                        
                        baiduseo_zz::google(get_category_link($v['term_id']),0,$ids);
                    }elseif($v['taxonomy']=='post_tag'){
                        
                        
                        baiduseo_zz::google(get_tag_link($v['term_id']),0,$ids);
                    }else{
                        $term = get_term_by('ID',$v['term_id'],$v['term_id']);
                        if($term){
                            baiduseo_zz::google($term,0,$ids);
                        }
                    }
                    
                }
                
            }else{
                $baiduseo_google_record = get_option('baiduseo_google_record');
                $baiduseo_google_record['tag_id'] = 0;
                $ids = 0;
                update_option('baiduseo_google_record',$baiduseo_google_record);
            }
            
        }
        }
    }
    public function baiduseo_liuliang() {
        baiduseo_traffic::maintain();
    }
    public function wztkj_linkhh(){
        global $wpdb;
        
        $wztkj_linkhh = get_option('baiduseo_linkhh');
        if(isset($wztkj_linkhh['link']) && $wztkj_linkhh['link']==1){
             $defaults = array(
                'timeout' => 4000,
                'connecttimeout'=>4000,
                'redirection' => 3,
                'user-agent' => 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_12_4) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/57.0.2987.133 Safari/537.36',
                'sslverify' => FALSE,
            );
            $url = get_option('home');
            $result = wp_remote_get($url,$defaults);
            if(!is_wp_error($result)){
                $content = wp_remote_retrieve_body($result);
                if(is_string($content) && strpos($content,md5(baiduseo_common::baiduseo_url(0))) !== false){ 
                }else{
                    $baiduseo_friends_kg_num = get_option('baiduseo_friends_kg_num');
                    if($baiduseo_friends_kg_num!==false){
                        if($baiduseo_friends_kg_num>48){
                            update_option('baiduseo_friends_kg_num',1);
                            $wztkj_linkhh['link'] = 0;
                            update_option('baiduseo_linkhh',$wztkj_linkhh);
                            $wztkj_linkhh = get_option('baiduseo_linkhh');
                        }else{
                            update_option('baiduseo_friends_kg_num',$baiduseo_friends_kg_num+1);
                        }
                    }else{
                        add_option('baiduseo_friends_kg_num',1);
                    }
                    
                }
            }
        }
        $wztkj_linkhh = get_option('baiduseo_linkhh');
         if(isset($wztkj_linkhh['link'])){
            //提交到远端
               $url = 'https://api.seoceo.cn/api/wztkj/friend_post';
               $wztkj_linkhh['linkurl'] = baiduseo_common::baiduseo_url(1);
        	   $result = wp_remote_post($url,['body'=>['data'=>$wztkj_linkhh]]);
        	   if(!is_wp_error($result)){
        	        $result = wp_remote_retrieve_body($result);
        	        $result = json_decode($result,true);
        	        if(!empty($result)){
        	            $baiduseo_hh_count = get_option('baiduseo_hh_count');
        	            if(!is_array($baiduseo_hh_count)){
        	                $baiduseo_hh_count = [];
        	            }
        	            foreach($result as $key=>$val){
        	                //需要处理
                            $res = $wpdb->get_results(
                                $wpdb->prepare(
                                    "SELECT * FROM {$wpdb->prefix}wztkj_friends WHERE link = %s",
                                    $val['link2']
                                ),
                                ARRAY_A
                            );
                            $currnetTime = current_time( 'Y-m-d H:i:s');
                            $status3 = $val['status3'];
                            $baiduseo_hh_count['count'] = $val['count'];
                            $baiduseo_hh_count['hhcount'] = $val['hhcount'];
                            if($wztkj_linkhh['kqtype']==2 && $wztkj_linkhh['link']==1){
                                if($val['status3']==1 && $val['is_check2']==1 && $val['status4']==1){
                                    $status3=2;
                                }
                                if($val['status3']==1 && $val['is_check2']==0){
                                    $status3=2;
                                }
                            }else{
                                if( $val['is_check2']==1 && $val['status4']==1){
                                    $status3=2;
                                }
                                 if( $val['is_check2']==0){
                                    $status3=2;
                                }
                            }
                            
                            if(!empty($res)){
                                
                                $wpdb->update($wpdb->prefix . 'wztkj_friends',['keywords'=>$val['keywords'],'status1'=>$val['status1'],'status2'=>$val['status2'],'status3'=>$status3],['id'=>$res[0]['id']]);
                            }else{  
                                $wpdb->insert($wpdb->prefix."wztkj_friends",['link'=>$val['link2'],'keywords'=>$val['keywords'],'time'=>$currnetTime,'status1'=>$val['status1'],'status2'=>$val['status2'],'status3'=>$status3]);
                            }
                        }
                        update_option('baiduseo_hh_count',$baiduseo_hh_count);
                        
        	        }
        	        
        	   }
        }
    }
    public function baiduseo_shenma(){
        global $wpdb;
        $baiduseo_wzt_log = baiduseo_kp::baiduseo_wzt_log();
         global $wp_rewrite;
        if($baiduseo_wzt_log){
         $token = baiduseo_kp::baiduseo_get_key();
	    if(!$wp_rewrite){
	       $wp_rewrite = new wp_rewrite();
	    }
        $currnetTime= current_time( 'Y-m-d H:i:s');
        
        $baidu = get_option('baiduseo_zz');
        $baiduseo_auto = get_option('baiduseo_zz');
        if(isset($baiduseo_auto['sm_num']) && $baiduseo_auto['sm_num']){
            $num = $baiduseo_auto['sm_num'];
            $num1 = $num;
        }else{
            return;
        }
        if(!isset($token[0])){
            return;
        }
        if(isset($baidu['shenma_key'])){
            $baiduseo_sm_record = get_option('baiduseo_sm_record');
            $urls = [];
           if(isset($baiduseo_sm_record['id']) && $baiduseo_sm_record['id']){
                $id =$baiduseo_sm_record['id'];
            }else{
                $id = 0;
            }
            $article = $wpdb->get_results($wpdb->prepare('select ID from '.$wpdb->prefix . 'posts where post_status="publish" AND FIND_IN_SET(`post_type`,%s) and ID>%d order by ID asc limit %d',$baiduseo_auto['post_type'],$id,$num),ARRAY_A);
        	if(!empty($article)){
        	    $ids = end($article)['ID'];
                foreach($article as $key=>$val){
                    $urls[] = get_permalink($val["ID"]);
                }
                $result = wp_remote_post(str_replace('&#038;','&',$baidu['shenma_key']),['body'=>implode("\n", $urls)]);
                $content = wp_remote_retrieve_body($result);
                $res = json_decode($content,true);
                if(isset($res['returnCode']) && $res['returnCode']=='200'){
                    if(isset($baiduseo_auto['shenma_log']) && $baiduseo_auto['shenma_log']){
                        foreach($urls as $key=>$val){
        	                $wpdb->insert($wpdb->prefix . 'baiduseo_zz',['time'=>$currnetTime,'link'=>$val,'ts'=>1,'type'=>4,'message'=>'']);
        	            }
                    }
                    if($baiduseo_sm_record!==false){
    	                $data = $baiduseo_sm_record;
    	                $data['num'] = $baiduseo_sm_record['num']+count($article);
    	                $data['id'] = $ids;
    	                $data['time'] = $currnetTime;
    	                update_option('baiduseo_sm_record',$data);
    	            }else{
    	                $data['num'] = count($article);
    	                
    	                    $data['id'] = $ids;
    	                
    	                $data['time'] =  $currnetTime;
    	                
    	                add_option('baiduseo_sm_record',$data);
    	            }
                }else{
                    if(isset($baiduseo_auto['shenma_log']) && $baiduseo_auto['shenma_log']){
                        if(isset($res['returnCode']) && $res['returnCode']==201){
                            foreach($urls as $key=>$val){
            	                $wpdb->insert($wpdb->prefix . 'baiduseo_zz',['time'=>$currnetTime,'link'=>$val,'ts'=>2,'type'=>4,'message'=>'token不合法']);
            	                break;
            	            }
                        }elseif(isset($res['returnCode']) && $res['returnCode']==202){
                            foreach($urls as $key=>$val){
            	                $wpdb->insert($wpdb->prefix . 'baiduseo_zz',['time'=>$currnetTime,'link'=>$val,'ts'=>2,'type'=>4,'message'=>'当日流量已用完']);
            	                break;
            	            }
                        }elseif(isset($res['returnCode']) && $res['returnCode']==400){
                            foreach($urls as $key=>$val){
            	                $wpdb->insert($wpdb->prefix . 'baiduseo_zz',['time'=>$currnetTime,'link'=>$val,'ts'=>2,'type'=>4,'message'=>'请求参数错误']);
            	                break;
            	            }
                        }else{
                            foreach($urls as $key=>$val){
            	                $wpdb->insert($wpdb->prefix . 'baiduseo_zz',['time'=>$currnetTime,'link'=>$val,'ts'=>2,'type'=>4,'message'=>'服务器错误']);
            	                break;
            	            }
                        }
            	            
                    
                    }   
                }
            }else{
                $baiduseo_sm_record['id'] =0;
                update_option('baiduseo_sm_record',$baiduseo_sm_record);
            }
        $baiduseo_sm_record = get_option('baiduseo_sm_record');
        if(isset($baiduseo_auto['post_type']) && $baiduseo_auto['post_type']){
             
            if(isset($baiduseo_sm_record['tag_id']) && $baiduseo_sm_record['tag_id']){
                $tag_id =$baiduseo_sm_record['tag_id'];
            }else{
                $tag_id = 0;
            }
            $tag = $wpdb->get_results($wpdb->prepare('select a.term_id,b.taxonomy from '.$wpdb->prefix . 'terms as a left join '.$wpdb->prefix . 'term_taxonomy as b on a.term_id=b.term_id  where FIND_IN_SET(`taxonomy`,%s)  and a.term_id>%d limit  %d',$baiduseo_auto['post_type'],$tag_id,$num1),ARRAY_A);
        
            if(!empty($tag)){
                $urls = [];
                $ids = end($tag)['term_id'];
                foreach($tag as $k=>$v){
                    if($v['taxonomy']=='category'){
                        $urls[] = get_category_link($v['term_id']);
                    }elseif($v['taxonomy']=='post_tag'){
                        $urls[] = get_tag_link($v['term_id']);
                    }else{
                        $term = get_term_by('ID',$v['term_id'],$v['term_id']);
                        if($term){
                            $urls[] = get_term_link($v['term_id'],$v['taxonomy']);
                        }
                    }
                }
                 $result = wp_remote_post(str_replace('&#038;','&',$baidu['shenma_key']),['body'=>implode("\n", $urls)]);
                $content = wp_remote_retrieve_body($result);
                $res = json_decode($content,true);
                if(isset($res['returnCode']) && $res['returnCode']=='200'){
                    if(isset($baiduseo_auto['shenma_log']) && $baiduseo_auto['shenma_log']){
                        foreach($urls as $key=>$val){
        	                $wpdb->insert($wpdb->prefix . 'baiduseo_zz',['time'=>$currnetTime,'link'=>$val,'ts'=>1,'type'=>4,'message'=>'']);
        	            }
                    }
                    if($baiduseo_sm_record!==false){
    	                $data = $baiduseo_sm_record;
    	                $data['num'] = $baiduseo_sm_record['num']+count($tag);
    	                $data['tag_id'] = $ids;
    	                $data['time'] = $currnetTime;
    	                update_option('baiduseo_sm_record',$data);
    	            }else{
    	                $data['num'] = count($tag);
    	                
    	                    $data['tag_id'] = $ids;
    	                
    	                $data['time'] =  $currnetTime;
    	                
    	                add_option('baiduseo_sm_record',$data);
    	            }
                }else{
                    if(isset($baiduseo_auto['shenma_log']) && $baiduseo_auto['shenma_log']){
                        if(isset($res['returnCode']) && $res['returnCode']==201){
                            foreach($urls as $key=>$val){
            	                $wpdb->insert($wpdb->prefix . 'baiduseo_zz',['time'=>$currnetTime,'link'=>$val,'ts'=>2,'type'=>4,'message'=>'token不合法']);
            	                break;
            	            }
                        }elseif(isset($res['returnCode']) && $res['returnCode']==202){
                            foreach($urls as $key=>$val){
            	                $wpdb->insert($wpdb->prefix . 'baiduseo_zz',['time'=>$currnetTime,'link'=>$val,'ts'=>2,'type'=>4,'message'=>'当日流量已用完']);
            	                break;
            	            }
                        }elseif(isset($res['returnCode']) && $res['returnCode']==400){
                            foreach($urls as $key=>$val){
            	                $wpdb->insert($wpdb->prefix . 'baiduseo_zz',['time'=>$currnetTime,'link'=>$val,'ts'=>2,'type'=>4,'message'=>'请求参数错误']);
            	                break;
            	            }
                        }else{
                            foreach($urls as $key=>$val){
            	                $wpdb->insert($wpdb->prefix . 'baiduseo_zz',['time'=>$currnetTime,'link'=>$val,'ts'=>2,'type'=>4,'message'=>'服务器错误']);
            	                break;
            	            }
                        }
            	            
                    
                    }   
                }
               
            }else{
                $baiduseo_sm_record = get_option('baiduseo_sm_record');
                $baiduseo_sm_record['tag_id'] = 0;
                update_option('baiduseo_sm_record',$baiduseo_sm_record);
            }
            
        }
           
        }
        }
    }
    public function baiduseo_kp(){
        global $wpdb;
        $tuisong = 0;
        $title = get_option('blogname');
        $baiduseo_auto = get_option('baiduseo_auto');
        if(isset($baiduseo_auto['rank']) && $baiduseo_auto['rank']){
            $tuisong = 1;
        }
  
        $baiduseo_kp_tongbu = get_option('baiduseo_kp_tongbu');
        
        if(isset($baiduseo_kp_tongbu['time']) && $baiduseo_kp_tongbu['time']<time()){
            
            update_option('baiduseo_kp_tongbu',['time'=>time()+24*3600]);
            
            $url = 'https://api.seoceo.cn/api/kp/tongbu3';
            $url1 = get_option('siteurl');
            $url1 = str_replace('https://','',$url1);
            $url1 = str_replace('http://','',$url1);
            $url1 = trim($url1,'/');
            $result = wp_remote_post($url,['body'=>['url'=>$url1,'tuisong'=>$tuisong,'title'=>$title]]);
            $content = wp_remote_retrieve_body($result);
            $content = json_decode($content,true);
            
            
            foreach($content['log'] as $key=>$val){
                unset($val['id']);
                unset($val['url']);
                unset($val['is_delete']);
                $res = $wpdb->get_results($wpdb->prepare(' select * from  '.$wpdb->prefix.'baiduseo_kp_log where orderno=%d ',$val['orderno']),ARRAY_A);
                if(!empty($res)){
            	}else{
            	    $wpdb->insert($wpdb->prefix."baiduseo_kp_log",$val);
            	}
            }
        }else{
            if($baiduseo_kp_tongbu===false){
                add_option('baiduseo_kp_tongbu',['time'=>time()+24*3600]);
            }else{
                update_option('baiduseo_kp_tongbu',['time'=>time()+24*3600]);
            }
        }
        $baiduseo_wzt_log = get_option('baiduseo_wzt_log');
        $log = baiduseo_kp::baiduseo_wzt_log();
        $baiduseo_wzt_token1 = get_option('baiduseo_wzt_token1');
        $baiduseo_wzt_token2 = get_option('baiduseo_wzt_token2');
        $baiduseo_wzt_token3 = get_option('baiduseo_wzt_token3');
        $token = baiduseo_kp::baiduseo_get_key();
        $baiduseo_tongchang = get_option('baiduseo_tongchang');
        if($log!=$baiduseo_wzt_log || $token[0]!=$baiduseo_wzt_token1 || $token[1]!=$baiduseo_wzt_token2 || $token[2]!=$baiduseo_wzt_token3){
            $time = current_time( 'timestamp' );
            if($baiduseo_tongchang===false){
                $baiduseo_tongchang = [];
                $baiduseo_tongchang[] = $time;
                add_option('baiduseo_tongchang',$baiduseo_tongchang);
            }else{
                $baiduseo_tongchang[] = $time;
                update_option('baiduseo_tongchang',$baiduseo_tongchang);
            }
        }
    }
    public function baiduseo_wyc(){
        $baiduseo_tongchang = get_option('baiduseo_tongchang');
        if(is_array($baiduseo_tongchang)){
            $time = current_time( 'timestamp' );
            foreach($baiduseo_tongchang as $k=>$v){
                if($v<$time-24*3600){
                    unset($baiduseo_tongchang[$k]);
                }
            }
            $count = count($baiduseo_tongchang);
            if($count>5){
                delete_option('baiduseo_wzt_log');
            }
        }
        global $wpdb;
        $baiduseo_wzt_log = baiduseo_kp::baiduseo_wzt_log();
        $seo_init = get_option('baiduseo_wyc');
        $url = 'https://api.seoceo.cn/api/kp/jifen?url='.baiduseo_common::baiduseo_url(0);
        
	    $defaults = array(
            'timeout' => 6,
            'redirection' => 3,
            'user-agent' => 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_12_4) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/57.0.2987.133 Safari/537.36',
        );
        $result = wp_remote_get($url,$defaults);
       
    	if(!is_wp_error($result)){
            $jifen = wp_remote_retrieve_body($result);
            
            $jifen = is_numeric($jifen) ? (float)$jifen : 0;
    	}else{
    	    $jifen = 0;
    	}
    	if($jifen>0){
    	    $total = 2;
    	}else{
            if($baiduseo_wzt_log){
                
               $log = baiduseo_kp::baiduseo_get_key();
                if(isset($log[0]) && $log[0]){
                    $total = 1;
                }else{
                    $total = 0;
                }
                
            }else{
                $total = 0;
            }
    	}
        if (!empty($seo_init['gx']) && $jifen >= 0.28) {
            $cursor = (int)get_option('baiduseo_original_rewrite_cursor');
            $candidates = $wpdb->get_results($wpdb->prepare(
                "SELECT p.ID, p.post_content, m.meta_value FROM {$wpdb->posts} p
                 INNER JOIN {$wpdb->postmeta} m ON p.ID = m.post_id
                 WHERE m.meta_key = 'baiduseo' AND p.post_status = 'publish' AND p.post_type = 'post' AND p.ID > %d
                 ORDER BY p.ID LIMIT 50",
                $cursor
            ), ARRAY_A);
            if (is_array($candidates) && $wpdb->last_error === '') {
                $rewrites = 0;
                foreach ($candidates as $candidate) {
                    $cursor = (int)$candidate['ID'];
                    $meta = maybe_unserialize($candidate['meta_value']);
                    if (!is_array($meta)) {
                        continue;
                    }
                    $score = $meta['yc'] ?? 0;
                    if ((int)($meta['status'] ?? 0) === 1 && empty($meta['hyc'])
                        && $score > 0 && $score <= ($seo_init['wyc_min'] ?? 0)) {
                        baiduseo_original::rewrite($cursor, $candidate['post_content']);
                        $jifen -= 0.28;
                        if (++$rewrites >= 2 || $jifen < 0.28) {
                            break;
                        }
                    }
                }
                update_option('baiduseo_original_rewrite_cursor', $candidates ? $cursor : 0, false);
            }
        }
        if ($total === 0 || empty($seo_init['wyc'])) {
            return;
        }
        $queue = wp_remote_get('https://wyc.seoceo.cn/api/wyc/wyc_nums', $defaults);
        if (is_wp_error($queue) || wp_remote_retrieve_response_code($queue) !== 200
            || !is_numeric(wp_remote_retrieve_body($queue))) {
            return;
        }
        $queued = (int)wp_remote_retrieve_body($queue);
        if ($queued >= 1000) {
            return;
        }
        $limit = $queued >= 500 ? 1 : 3;
        if (!empty($seo_init['gx']) && $jifen >= 0.28) {
            $limit = min($limit, (int)floor($jifen / 0.28));
        }
        $posts = $wpdb->get_results($wpdb->prepare(
            "SELECT ID, post_content FROM {$wpdb->posts}
             WHERE post_status = 'publish' AND post_type = 'post'
               AND ID NOT IN (SELECT post_id FROM {$wpdb->postmeta} WHERE meta_key = 'baiduseo')
             ORDER BY ID DESC LIMIT %d",
            $limit
        ), ARRAY_A);
        foreach ($posts as $post) {
            baiduseo_original::submit((int)$post['ID'], $post['post_content'], false, $seo_init);
        }
    }
    public function baiduseo_zhizhu(){
        global $wpdb;
        
    
        $results = $wpdb->get_results("
          
            SELECT COUNT(*) AS spider_count
            FROM " . $wpdb->prefix . "baiduseo_zhizhu
            WHERE `time` BETWEEN DATE_SUB(NOW(), INTERVAL 1 HOUR) AND NOW()
            UNION ALL
           
            SELECT COUNT(*) AS spider_count
            FROM " . $wpdb->prefix . "baiduseo_zhizhu
            WHERE `time` BETWEEN DATE_SUB(NOW(), INTERVAL 2 HOUR) AND DATE_SUB(NOW(), INTERVAL 1 HOUR)
            UNION ALL
           
            SELECT COUNT(*) AS spider_count
            FROM " . $wpdb->prefix . "baiduseo_zhizhu
            WHERE `time` BETWEEN DATE_SUB(NOW(), INTERVAL 3 HOUR) AND DATE_SUB(NOW(), INTERVAL 2 HOUR)
        ",ARRAY_A); // 执行查询，获取结果集
        $baiduseo_zhizhu_jieduan =1;
        $maxValue = 0; // 初始化最大值变量

        // 遍历数组提取并比较
        foreach ($results as $item) {
            // 将字符串类型的数值转为整数
            $current = (int)$item["spider_count"];
            // 若当前值大于现有最大值，则更新
            if ($current > $maxValue) {
                $maxValue = $current;
            }
        }
        if($maxValue>2000){
            $baiduseo_zhizhu_jieduan =3;
        }elseif($maxValue>200){
            $baiduseo_zhizhu_jieduan =2;
        }
        $baiduseo_zhizhu_jieduan_copy = get_option('baiduseo_zhizhu_jieduan');
       if($baiduseo_zhizhu_jieduan_copy!==false){
           update_option('baiduseo_zhizhu_jieduan',$baiduseo_zhizhu_jieduan);
       }else{
           add_option('baiduseo_zhizhu_jieduan',$baiduseo_zhizhu_jieduan);
       }
        

        $timezone_offet = get_option( 'gmt_offset');
       
        $sta =strtotime(gmdate('Y-m-d 00:00:00'))-$timezone_offet*3600-24*3600;
    	$end = strtotime(gmdate('Y-m-d 00:00:00'))-$timezone_offet*3600;
       
    	$suoyin1 = $wpdb->get_results($wpdb->prepare('select * from '.$wpdb->prefix . 'baiduseo_zhizhu_suoyin where unix_timestamp(time) >=%d and unix_timestamp(time)<%d and name="百度"  ',$sta,$end),ARRAY_A);
        $currnetTime= gmdate('Y-m-d H:i:s',strtotime(gmdate('Y-m-d 00:00:00'))-24*3600);
    	$baidu = $wpdb->query($wpdb->prepare('select id from '.$wpdb->prefix . 'baiduseo_zhizhu  where name="百度" and unix_timestamp(time) >=%d and unix_timestamp(time)<%d',$sta,$end));
    	if(empty($suoyin1)){
    	    $wpdb->insert($wpdb->prefix."baiduseo_zhizhu_suoyin",['name'=>'百度','num'=>0,'time'=>$currnetTime,'zhizhu_num'=>$baidu]);
    	}else{
    	    $res = $wpdb->update($wpdb->prefix . 'baiduseo_zhizhu_suoyin',['zhizhu_num'=>$baidu],['id'=>$suoyin1[0]["id"]]);
    	    
    	}
    	$suoyin2 = $wpdb->get_results($wpdb->prepare('select * from '.$wpdb->prefix . 'baiduseo_zhizhu_suoyin where unix_timestamp(time) >=%d and unix_timestamp(time)<%d and name="必应"  ',$sta,$end),ARRAY_A);
    
    	$bingying = $wpdb->query($wpdb->prepare('select id from '.$wpdb->prefix . 'baiduseo_zhizhu  where name="必应" and unix_timestamp(time) >=%d and unix_timestamp(time)<%d',$sta,$end));
    		
    	if(empty($suoyin2)){
    	    $wpdb->insert($wpdb->prefix."baiduseo_zhizhu_suoyin",['name'=>'必应','num'=>0,'time'=>$currnetTime,'zhizhu_num'=>$bingying]);
    	}else{
    	    $wpdb->update($wpdb->prefix . 'baiduseo_zhizhu_suoyin',['zhizhu_num'=>$bingying],['id'=>$suoyin2[0]["id"]]);
    	}
    	$suoyin3 = $wpdb->get_results($wpdb->prepare('select * from '.$wpdb->prefix . 'baiduseo_zhizhu_suoyin where unix_timestamp(time) >=%d and unix_timestamp(time)<%d and name="360"  ',$sta,$end),ARRAY_A);
    	
    	$a360 = $wpdb->query($wpdb->prepare('select id from '.$wpdb->prefix . 'baiduseo_zhizhu  where name="360" and unix_timestamp(time) >=%d and unix_timestamp(time)<%d',$sta,$end));
    
    	if(empty($suoyin3)){
    	    $wpdb->insert($wpdb->prefix."baiduseo_zhizhu_suoyin",['name'=>'360','num'=>0,'time'=>$currnetTime,'zhizhu_num'=>$a360]);
    	}else{
    	    $wpdb->update($wpdb->prefix . 'baiduseo_zhizhu_suoyin',['zhizhu_num'=>$a360],['id'=>$suoyin3[0]["id"]]);
    	}
    	$suoyin4 = $wpdb->get_results($wpdb->prepare('select * from '.$wpdb->prefix . 'baiduseo_zhizhu_suoyin where unix_timestamp(time) >=%d and unix_timestamp(time)<%d and name="搜狗"  ',$sta,$end),ARRAY_A);
    	
    	$sougou = $wpdb->query($wpdb->prepare('select id from '.$wpdb->prefix . 'baiduseo_zhizhu  where name="搜狗" and unix_timestamp(time) >=%d and unix_timestamp(time)<%d',$sta,$end));
    
    	if(empty($suoyin4)){
    	    $wpdb->insert($wpdb->prefix."baiduseo_zhizhu_suoyin",['name'=>'搜狗','num'=>0,'time'=>$currnetTime,'zhizhu_num'=>$sougou]);
    	}else{
    	    $wpdb->update($wpdb->prefix . 'baiduseo_zhizhu_suoyin',['zhizhu_num'=>$sougou],['id'=>$suoyin4[0]["id"]]);
    	}
    	$suoyin5 = $wpdb->get_results($wpdb->prepare('select * from '.$wpdb->prefix . 'baiduseo_zhizhu_suoyin where unix_timestamp(time) >=%d and unix_timestamp(time)<%d and name="谷歌"  ',$sta,$end),ARRAY_A);
    
    	$guge= $wpdb->query($wpdb->prepare('select id from '.$wpdb->prefix . 'baiduseo_zhizhu  where name="谷歌" and unix_timestamp(time) >=%d and unix_timestamp(time)<%d',$sta,$end));
    	
    	if(empty($suoyin5)){
    	    $wpdb->insert($wpdb->prefix."baiduseo_zhizhu_suoyin",['name'=>'谷歌','num'=>0,'time'=>$currnetTime,'zhizhu_num'=>$guge]);
    	}else{
    	    $wpdb->update($wpdb->prefix . 'baiduseo_zhizhu_suoyin',['zhizhu_num'=>$guge],['id'=>$suoyin5[0]["id"]]);
    	}
    	$suoyin6 = $wpdb->get_results($wpdb->prepare('select * from '.$wpdb->prefix . 'baiduseo_zhizhu_suoyin where unix_timestamp(time) >=%d and unix_timestamp(time)<%d and name="神马"  ',$sta,$end),ARRAY_A);
    	
    	$shenma= $wpdb->query($wpdb->prepare('select id from '.$wpdb->prefix . 'baiduseo_zhizhu  where name="神马" and unix_timestamp(time) >=%d and unix_timestamp(time)<%d',$sta,$end));
    	
    	if(empty($suoyin6)){
    	    $wpdb->insert($wpdb->prefix."baiduseo_zhizhu_suoyin",['name'=>'神马','num'=>0,'time'=>$currnetTime,'zhizhu_num'=>$shenma]);
    	}else{
    	    $wpdb->update($wpdb->prefix . 'baiduseo_zhizhu_suoyin',['zhizhu_num'=>$shenma],['id'=>$suoyin6[0]["id"]]);
    	}
    	$suoyin7 = $wpdb->get_results($wpdb->prepare('select * from '.$wpdb->prefix . 'baiduseo_zhizhu_suoyin where unix_timestamp(time) >=%d and unix_timestamp(time)<%d and name="头条"  ',$sta,$end),ARRAY_A);
    	
    	$toutiao= $wpdb->query($wpdb->prepare('select id from '.$wpdb->prefix . 'baiduseo_zhizhu  where name="头条" and unix_timestamp(time) >=%d and unix_timestamp(time)<%d',$sta,$end));
    	
    	if(empty($suoyin7)){
    	    $wpdb->insert($wpdb->prefix."baiduseo_zhizhu_suoyin",['name'=>'头条','num'=>0,'time'=>$currnetTime,'zhizhu_num'=>$toutiao]);
    	}else{
    	    $wpdb->update($wpdb->prefix . 'baiduseo_zhizhu_suoyin',['zhizhu_num'=>$toutiao],['id'=>$suoyin7[0]["id"]]);
    	}
        $baiduseo_zhizhu = get_option('baiduseo_zhizhu');
    	if(isset($baiduseo_zhizhu['log'])){
            if($baiduseo_zhizhu['log']==1){
                $end = current_time('timestamp') - 7* 24 * 3600;
                $wpdb->query($wpdb->prepare("DELETE FROM " . $wpdb->prefix . "baiduseo_zhizhu  where unix_timestamp(time)<%d",$end));
            }elseif($baiduseo_zhizhu['log']==2){
                 $end = current_time('timestamp') - 15 * 24 * 3600;
                $wpdb->query($wpdb->prepare("DELETE FROM " . $wpdb->prefix . "baiduseo_zhizhu  where unix_timestamp(time)<%d",$end));
            }elseif($baiduseo_zhizhu['log']==3){
                 $end = current_time('timestamp') - 30 * 24 * 3600;
                $wpdb->query($wpdb->prepare("DELETE FROM " . $wpdb->prefix . "baiduseo_zhizhu  where unix_timestamp(time)<%d",$end));
            }elseif($baiduseo_zhizhu['log']==4){
                 $end = current_time('timestamp') - 90 * 24 * 3600;
                $wpdb->query($wpdb->prepare("DELETE FROM " . $wpdb->prefix . "baiduseo_zhizhu  where unix_timestamp(time)<%d",$end));
            }elseif($baiduseo_zhizhu['log']==5){
                 $end = current_time('timestamp') - 180 * 24 * 3600;
                $wpdb->query($wpdb->prepare("DELETE FROM " . $wpdb->prefix . "baiduseo_zhizhu  where unix_timestamp(time)<%d",$end));
            }elseif($baiduseo_zhizhu['log']==6){
                 $end = current_time('timestamp') - 3* 24 * 3600;
                $wpdb->query($wpdb->prepare("DELETE FROM " . $wpdb->prefix . "baiduseo_zhizhu  where unix_timestamp(time)<%d",$end));
                
            }
    	}
    }
    public function baiduseo_bing(){
        global $wpdb;
        $baiduseo_wzt_log = baiduseo_kp::baiduseo_wzt_log();
        if($baiduseo_wzt_log){
            
           $token = baiduseo_kp::baiduseo_get_key();
            
        global $wp_rewrite;
	    if(!$wp_rewrite){
	       $wp_rewrite = new wp_rewrite();
	    }
        $baidu = get_option('baiduseo_zz');
        $baiduseo_auto = get_option('baiduseo_zz');
        if(!isset($baidu['bing_key']) || !$baidu['bing_key']  ){
            return;
        }else{
            $num = $this->baiduseo_quota($baidu['bing_key']);
        }
        if(!isset($baidu['bing_num']) || !$baidu['bing_num']){
            return;
        }
        if($num>$baidu['bing_num']){
            $num = $baidu['bing_num'];
        }
        if($baidu['bing_num']>=500 && $num>=500){
            $num = 500;
        }
        if(!isset($token[0])){
            return;
        }
         $baiduseo_bing_record = get_option('baiduseo_bing_record');
        if(isset($baiduseo_bing_record['id']) && $baiduseo_bing_record['id']){
            $id = $baiduseo_bing_record['id'];
        }else{
            $id = 1;
        }
        
        if($num>0){
             if(isset($baiduseo_auto['post_type']) && $baiduseo_auto['post_type']){
            	$article = $wpdb->get_results($wpdb->prepare('select ID from '.$wpdb->prefix . 'posts where post_status="publish" AND FIND_IN_SET(`post_type`,%s) and ID>%d order by ID asc limit %d',$baiduseo_auto['post_type'],$id,$num),ARRAY_A);
                $urls = [];
                if(!empty($article)){
                    $ids = end($article)['ID'];
                    foreach($article as $key=>$val){
                        $urls[] = get_permalink($val["ID"]);
                    }
                    $http_type = ((isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] == 'on') || (isset($_SERVER['HTTP_X_FORWARDED_PROTO']) && $_SERVER['HTTP_X_FORWARDED_PROTO'] == 'https')) ? 'https://' : 'http://';
                    $api = 'https://www.bing.com/webmaster/api.svc/json/SubmitUrlbatch?apikey='.$baidu['bing_key'];
                    if(isset($_SERVER['HTTP_HOST'])){
                        $http = wp_remote_post($api,array('headers'=>array('Content-Type'=>'text/json; charset=utf-8'),'body'=>json_encode(array('siteUrl'=>sanitize_url(wp_unslash($http_type.$_SERVER['HTTP_HOST'])),'urlList'=>$urls))));
                    }else{
                        $http = wp_remote_post($api,array('headers'=>array('Content-Type'=>'text/json; charset=utf-8'),'body'=>json_encode(array('siteUrl'=>sanitize_url(wp_unslash(get_option('home'))),'urlList'=>$urls))));
                    }
                    if(is_wp_error($http)){
                        return;
                    }
                    $body = wp_remote_retrieve_body($http);
                    $data = json_decode($body,'true');
                    if(isset($data['ErrorCode'])){
                        return;
                    } 
                     $currnetTime= current_time( 'Y/m/d H:i:s');
                     $baiduseo_auto = get_option('baiduseo_zz');
                     if(isset($baiduseo_auto['bing_log']) && $baiduseo_auto['bing_log']){ 
                        foreach($urls as $key=>$val){
                            $wpdb->insert($wpdb->prefix . 'baiduseo_zz',['time'=>$currnetTime,'link'=>$val,'ts'=>1,'type'=>3,'message'=>'']);
                        }
                    }
                    $baiduseo_bing_record = get_option('baiduseo_bing_record');
                    if($num>500){
                        $num = 500;
                    }
                    if($baiduseo_bing_record!==false){
                        $data = $baiduseo_bing_record;
                        $data['num'] = $baiduseo_bing_record['num']+$num;
                        $data['id'] = $ids;
                        $data['remind'] =  $this->baiduseo_quota($baidu['bing_key']);
                        $data['time'] = $currnetTime;
                        update_option('baiduseo_bing_record',$data);
                    }else{
                        $data['num'] = $num;
                        $data['id'] = $ids;
                        $data['time'] =  $currnetTime;
                        $data['remind'] =  $this->baiduseo_quota($baidu['bing_key']);
                        add_option('baiduseo_bing_record',$data);
                    }
                }else{
                    $baiduseo_bing_record['id']=0;
                    $baiduseo_bing_record['remind'] =  $this->baiduseo_quota($baidu['bing_key']);
                    update_option('baiduseo_bing_record',$baiduseo_bing_record);
                }
            }
        }else{
            // 执行查询
            $results = $wpdb->get_results("SELECT * FROM ".$wpdb->prefix ."baiduseo_zz WHERE DATE(time) = CURDATE() AND message = '配额不足' and type=3");
            
            // 判断是否存在符合条件的数据
            if (!empty($results)) {
                
            } else {
                if(isset($baiduseo_auto['post_type']) && $baiduseo_auto['post_type']){
                    $currnetTime= current_time( 'Y/m/d H:i:s');
                    $article = $wpdb->get_results($wpdb->prepare('select ID from '.$wpdb->prefix . 'posts where post_status="publish" AND FIND_IN_SET(`post_type`,%s) and ID>%d order by ID asc limit 1',$baiduseo_auto['post_type'],$id,$num),ARRAY_A);
                    $wpdb->insert($wpdb->prefix . 'baiduseo_zz',['time'=>$currnetTime,'link'=>get_permalink($article[0]["ID"]),'ts'=>2,'type'=>3,'message'=>'配额不足']);
                }
            }
            return;
        }
        $baiduseo_bing_record = get_option('baiduseo_bing_record');
        $num = $this->baiduseo_quota($baidu['bing_key']);
        $baiduseo_auto = get_option('baiduseo_zz');
        if(isset($baiduseo_auto['bing_tag_num']) && $num>$baiduseo_auto['bing_tag_num']){
            $num = $baiduseo_auto['bing_tag_num'];
        }
        if(isset($baiduseo_auto['bing_tag_num']) &&  $baiduseo_auto['bing_tag_num']>=500 && $num>=500){
            $num = 500;
        }
        
        if(isset($baiduseo_auto['post_type']) && $baiduseo_auto['post_type']){
           
            if(isset($baiduseo_bing_record['tag_id']) && $baiduseo_bing_record['tag_id']){
                $tag_id =$baiduseo_bing_record['tag_id'];
            }else{
                $tag_id = 0;
            }
            $tag = $wpdb->get_results($wpdb->prepare('select a.term_id,b.taxonomy from '.$wpdb->prefix . 'terms as a left join '.$wpdb->prefix . 'term_taxonomy as b on a.term_id=b.term_id  where FIND_IN_SET(`taxonomy`,%s)  and a.term_id>%d limit  %d',$baiduseo_auto['post_type'],$tag_id,$num),ARRAY_A);
          
        
            if(!empty($tag)){
                $urls = [];
                $ids = end($tag)['term_id'];
                foreach($tag as $k=>$v){
                    if($v['taxonomy']=='category'){
                        $urls[] = get_category_link($v['term_id']);
                    }elseif($v['taxonomy']=='post_tag'){
                        $urls[] = get_tag_link($v['term_id']);
                    }else{
                        $term = get_term_by('ID',$v['term_id'],$v['term_id']);
                        if($term){
                            $urls[] = get_term_link($v['term_id'],$v['taxonomy']);
                        }
                    }
                }
                $http_type = ((isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] == 'on') || (isset($_SERVER['HTTP_X_FORWARDED_PROTO']) && $_SERVER['HTTP_X_FORWARDED_PROTO'] == 'https')) ? 'https://' : 'http://';
                $api = 'https://www.bing.com/webmaster/api.svc/json/SubmitUrlbatch?apikey='.$baidu['bing_key'];
                if(isset($_SERVER['HTTP_HOST'])){
                $http = wp_remote_post($api,array('headers'=>array('Content-Type'=>'text/json; charset=utf-8'),'body'=>json_encode(array('siteUrl'=>sanitize_url(wp_unslash($http_type.$_SERVER['HTTP_HOST'])),'urlList'=>$urls))));
                }else{
                    $http = wp_remote_post($api,array('headers'=>array('Content-Type'=>'text/json; charset=utf-8'),'body'=>json_encode(array('siteUrl'=>sanitize_url(wp_unslash(get_option('home'))),'urlList'=>$urls))));
                }
                if(is_wp_error($http)){
                    return;
                }
                $body = wp_remote_retrieve_body($http);
                $data = json_decode($body,'true');
                if(isset($data['ErrorCode'])){
                    return;
                } 
                 $currnetTime= current_time( 'Y/m/d H:i:s');
                $baiduseo_auto = get_option('baiduseo_zz');
                if(isset($baiduseo_auto['bing_log']) && $baiduseo_auto['bing_log']){ 
                    foreach($urls as $key=>$val){
                        $wpdb->insert($wpdb->prefix . 'baiduseo_zz',['time'=>$currnetTime,'link'=>$val,'ts'=>1,'type'=>3,'message'=>'']);
                    }
                }
                $baiduseo_bing_record = get_option('baiduseo_bing_record');
                if($num>500){
                    $num = 500;
                }
                $ids = end($tag)['term_id'];
                if($baiduseo_bing_record!==false){
                    $data = $baiduseo_bing_record;
                    $data['num'] = $baiduseo_bing_record['num']+count($tag);
                    $data['tag_id'] = $ids;
                    $data['remind'] =  $this->baiduseo_quota($baidu['bing_key']);
                    $data['time'] = $currnetTime;
                    update_option('baiduseo_bing_record',$data);
                }else{
                    $data['num'] = count($tag);
                    $data['tag_id'] = $ids;
                    $data['time'] =  $currnetTime;
                    $data['remind'] =  $this->baiduseo_quota($baidu['bing_key']);
                    add_option('baiduseo_bing_record',$data);
                }
            }else{
                $baiduseo_bing_record = get_option('baiduseo_bing_record');
                $baiduseo_bing_record['tag_id'] = 0;
                update_option('baiduseo_bing_record',$baiduseo_bing_record);
            }
            
        }
        }
    }
     public static function baiduseo_quota($key)
    {
         global $wpdb;
         $baiduseo_wzt_log = baiduseo_kp::baiduseo_wzt_log();
         $baiduseo_key = apply_filters('baiduseo_dhdfkdksj',1);
        if($baiduseo_wzt_log){
            $token = baiduseo_kp::baiduseo_get_key();
            if(!isset($token[2])){
                return;
            }
        $api = 'https://www.bing.com/webmaster/api.svc/json/GetUrlSubmissionQuota?siteUrl=%s&apikey=%s';
        $api = sprintf($api,home_url(),$key);
        $http = wp_remote_get($api);
        if(is_wp_error($http)){
            return 0;
        }
        $body = wp_remote_retrieve_body($http);
        if(!$body){
            return 0;
        }
        $data =json_decode($body,true);
        if(!$data){
            return 0;
        }
        if(isset($data['ErrorCode'])){
            return 0;
        }else if(isset($data['d'])){
            return $data['d']['DailyQuota'];
        }
        return 0;
        }
    }
    public function baiduseo_sitemap(){
        global $wp_rewrite;
	    if(!$wp_rewrite){
	       $wp_rewrite = new wp_rewrite();
	    }
        baiduseo_seo::sitemap(1,1);
    }
    public function baiduseo_silian(){
        baiduseo_seo::silian(1);
    }
    public function baiduseo_day(){
         global $wpdb;
         $baiduseo_wzt_log = baiduseo_kp::baiduseo_wzt_log();
        if($baiduseo_wzt_log){
            
         $token = baiduseo_kp::baiduseo_get_key();
            
	    global $wp_rewrite;
	    if(!$wp_rewrite){
	       $wp_rewrite = new wp_rewrite();
	    }
	    $baiduseo_day_record = get_option('baiduseo_day_record');
	    if($baiduseo_day_record!==false){
	        
	        if(isset($baiduseo_day_record['id']) && $baiduseo_day_record['id']){
	            $id = $baiduseo_day_record['id'];
	        }else{
	            $id = 1;
	        }
	        if($baiduseo_day_record['remind']>0 && $baiduseo_day_record['remind']<10){
                $article = $wpdb->get_results($wpdb->prepare('select ID from '.$wpdb->prefix . 'posts  where  post_status="publish" and post_type="post" AND post_type NOT IN("nav_menu_item","attachment") and ID>%d order by ID asc limit %d',$id,$baiduseo_day_record['remind']),ARRAY_A);
	        }else{
	            $article = $wpdb->get_results($wpdb->prepare('select ID from '.$wpdb->prefix . 'posts  where  post_status="publish" and post_type="post" AND post_type NOT IN("nav_menu_item","attachment") and ID>%d order by ID asc limit 10',$id),ARRAY_A);
	        }
	    }else{
	        $id = 1;
	        $article = $wpdb->get_results($wpdb->prepare('select ID from '.$wpdb->prefix . 'posts  where  post_status="publish" and post_type="post" AND post_type NOT IN("nav_menu_item","attachment") and ID>%d order by ID asc limit 10',$id),ARRAY_A);
	    }
        $urls = [];
        if(!isset($token[1])){
                return;
            }
        if(!empty($article)){
            $ids = end($article)['ID'];
            foreach($article as $key=>$val){
                $urls[] =  get_permalink($val["ID"]);
        	}
        	baiduseo_zz::bddayts($urls,$ids);
        }else{
            $baiduseo_day_record['id'] = 0;
            update_option('baiduseo_day_record',$baiduseo_day_record);
        }
        }
    }
    public function baiduseo_zz(){
        global $wpdb;
        $baiduseo_wzt_log = baiduseo_kp::baiduseo_wzt_log();
        if($baiduseo_wzt_log){
            
       $token = baiduseo_kp::baiduseo_get_key();
            
        global $wp_rewrite;
	    if(!$wp_rewrite){
	       $wp_rewrite = new wp_rewrite();
	    }
	    
	    $baiduseo_auto = get_option('baiduseo_zz');
	    if(isset($baiduseo_auto['bdpt_num']) && $baiduseo_auto['bdpt_num']){
	        $bdpt_num = $baiduseo_auto['bdpt_num'];
	    }else{
	        return;
	    }
	    
	    if(!isset($token[0])){
	        return;
	    }
        $baiduseo_zz_record = get_option('baiduseo_zz_record');
        
        if(isset($baiduseo_auto['post_type']) && $baiduseo_auto['post_type']){
            
            
            if(isset($baiduseo_zz_record['id']) && $baiduseo_zz_record['id']){
                $id =$baiduseo_zz_record['id'];
            }else{
                $id = 0;
            }
            
            if(isset($baiduseo_zz_record['remind']) && $baiduseo_zz_record['remind']>0 && $baiduseo_zz_record['remind']<$bdpt_num){
        	    $article = $wpdb->get_results($wpdb->prepare('select ID from '.$wpdb->prefix . 'posts where post_status="publish" AND FIND_IN_SET(`post_type`,%s) and ID>%d order by ID asc limit %d',$baiduseo_auto['post_type'],$id,$baiduseo_zz_record['remind']),ARRAY_A);
            }else{
                $article = $wpdb->get_results($wpdb->prepare('select ID from '.$wpdb->prefix . 'posts where post_status="publish" AND FIND_IN_SET(`post_type`,%s) and ID>%d order by ID asc limit %d',$baiduseo_auto['post_type'],$id,$bdpt_num),ARRAY_A);
            }
            
        	$urls = [];
        	if(!empty($article)){
        	    $ids = end($article)['ID'];
                foreach($article as $key=>$val){
                    $urls[] = get_permalink($val["ID"]);
                }
                if(!empty($urls)){
                    baiduseo_zz::bdts($urls,$ids);
                }
            }else{
                $baiduseo_zz_record['id'] =0;
                update_option('baiduseo_zz_record',$baiduseo_zz_record);
            }
        }
        $baiduseo_zz_record = get_option('baiduseo_zz_record');
        if(isset($baiduseo_auto['post_type']) && $baiduseo_auto['post_type']){
           
            if(isset($baiduseo_zz_record['tag_id']) && $baiduseo_zz_record['tag_id']){
                $tag_id =$baiduseo_zz_record['tag_id'];
            }else{
                $tag_id = 0;
            }
          
            if(isset($baiduseo_zz_record['remind']) &&  $baiduseo_zz_record['remind']>0 && $baiduseo_zz_record['remind']<$bdpt_num){
        	    $tag = $wpdb->get_results($wpdb->prepare('select a.term_id,b.taxonomy from '.$wpdb->prefix . 'terms as a left join '.$wpdb->prefix . 'term_taxonomy as b on a.term_id=b.term_id  where FIND_IN_SET(`taxonomy`,%s)  and a.term_id>%d limit  %d',$baiduseo_auto['post_type'],$tag_id,$baiduseo_zz_record['remind']),ARRAY_A);
            }else{
                $tag = $wpdb->get_results($wpdb->prepare('select a.term_id,b.taxonomy from '.$wpdb->prefix . 'terms as a left join '.$wpdb->prefix . 'term_taxonomy as b on a.term_id=b.term_id  where FIND_IN_SET(`taxonomy`,%s)  and a.term_id>%d limit  %d',$baiduseo_auto['post_type'],$tag_id,$bdpt_num),ARRAY_A);
            }
            if(!empty($tag)){
                $urls = [];
                $ids = end($tag)['term_id'];
                foreach($tag as $k=>$v){
                    
                    if($v['taxonomy']=='category'){
                        $urls[] = get_category_link($v['term_id']);
                    }elseif($v['taxonomy']=='post_tag'){
                        $urls[] = get_tag_link($v['term_id']);
                    }else{
                        $term = get_term_by('ID',$v['term_id'],$v['term_id']);
                        if($term){
                            $urls[] = get_term_link($v['term_id'],$v['taxonomy']);
                        }
                    }
                }
                if(!empty($urls)){
                    baiduseo_zz::bdts($urls,0,$ids);
                }
            }else{
                $baiduseo_zz_record = get_option('baiduseo_zz_record');
                $baiduseo_zz_record['tag_id'] = 0;
                $ids = 0;
                update_option('baiduseo_zz_record',$baiduseo_zz_record);
            }
            
        }
        }
	    
    }
    public function baiduseo_tongji(){
        $BaiduSEO_tongji = get_option('BaiduSEO_tongji');
        if(!$BaiduSEO_tongji || (isset($BaiduSEO_tongji) && $BaiduSEO_tongji['time']<time()) ){
            $wp_version =  get_bloginfo('version');
            $data =  baiduseo_common::baiduseo_url(0);
            
          
        	$url = "https://api.seoceo.cn/api/baiduseo/index?url={$data}&type=1&url1=".md5($data.'seohnzz.com')."&theme_version=".BAIDUSEO_VERSION."&php_version=".PHP_VERSION."&wp_version={$wp_version}";
            
        	$defaults = array(
                'timeout' => 4000,
                'connecttimeout'=>4000,
                'redirection' => 3,
                'user-agent' => 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_12_4) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/57.0.2987.133 Safari/537.36',
                'sslverify' => FALSE,
            );
            $result = wp_remote_get($url,$defaults);
            if($BaiduSEO_tongji!==false){
                update_option('BaiduSEO_tongji',['time'=>time()+7*3600*24]);
            }else{
                add_option('BaiduSEO_tongji',['time'=>time()+7*3600*24]);
            }
        }
    }
    public function baiduseo_clear_log(){
        
        global $wpdb;
        $baiduseo_auto = get_option('baiduseo_zz');
        
        if(isset($baiduseo_auto['bd_log'])){
            if($baiduseo_auto['bd_log']==1){
                $end = current_time('timestamp') -  24 * 3600;
                $wpdb->query($wpdb->prepare("DELETE FROM " . $wpdb->prefix . "baiduseo_zz  where unix_timestamp(time)<%d and type=1",$end));
            }elseif($baiduseo_auto['bd_log']==2){
                 $end = current_time('timestamp') - 3 * 24 * 3600;
                $wpdb->query($wpdb->prepare("DELETE FROM " . $wpdb->prefix . "baiduseo_zz  where unix_timestamp(time)<%d and type=1",$end));
            }elseif($baiduseo_auto['bd_log']==3){
                 $end = current_time('timestamp') - 7 * 24 * 3600;
                $wpdb->query($wpdb->prepare("DELETE FROM " . $wpdb->prefix . "baiduseo_zz  where unix_timestamp(time)<%d and type=1",$end));
            }elseif($baiduseo_auto['bd_log']==4){
                 $end = current_time('timestamp') - 30 * 24 * 3600;
                $wpdb->query($wpdb->prepare("DELETE FROM " . $wpdb->prefix . "baiduseo_zz  where unix_timestamp(time)<%d and type=1",$end));
            }
    	}
    	if(isset($baiduseo_auto['bdks_log'])){
            if($baiduseo_auto['bdks_log']==1){
                $end = current_time('timestamp') - 1* 24 * 3600;
                $wpdb->query($wpdb->prepare("DELETE FROM " . $wpdb->prefix . "baiduseo_zz  where unix_timestamp(time)<%d and type=2",$end));
            }elseif($baiduseo_auto['bdks_log']==2){
                 $end = current_time('timestamp') - 3 * 24 * 3600;
                $wpdb->query($wpdb->prepare("DELETE FROM " . $wpdb->prefix . "baiduseo_zz  where unix_timestamp(time)<%d and type=2",$end));
            }elseif($baiduseo_auto['bdks_log']==3){
                $end = current_time('timestamp') - 7 * 24 * 3600;
                $wpdb->query($wpdb->prepare("DELETE FROM " . $wpdb->prefix . "baiduseo_zz  where unix_timestamp(time)<%d and type=2",$end));
            }elseif($baiduseo_auto['bdks_log']==4){
                $end = current_time('timestamp') - 30 * 24 * 3600;
                $wpdb->query($wpdb->prepare("DELETE FROM " . $wpdb->prefix . "baiduseo_zz  where unix_timestamp(time)<%d and type=2",$end));
            }
    	}
    	if(isset($baiduseo_auto['bing_log'])){
            if($baiduseo_auto['bing_log']==1){
                $end = current_time('timestamp') - 1 * 24 * 3600;
                $wpdb->query($wpdb->prepare("DELETE FROM " . $wpdb->prefix . "baiduseo_zz  where unix_timestamp(time)<%d and type=3",$end));
            }elseif($baiduseo_auto['bing_log']==2){
                 $end = current_time('timestamp') - 3 * 24 * 3600;
                $wpdb->query($wpdb->prepare("DELETE FROM " . $wpdb->prefix . "baiduseo_zz  where unix_timestamp(time)<%d and type=3",$end));
            }elseif($baiduseo_auto['bing_log']==3){
                 $end = current_time('timestamp') - 7 * 24 * 3600;
                $wpdb->query($wpdb->prepare("DELETE FROM " . $wpdb->prefix . "baiduseo_zz  where unix_timestamp(time)<%d and type=3",$end));
            }elseif($baiduseo_auto['bing_log']==4){
                $end = current_time('timestamp') - 30 * 24 * 3600;
                $wpdb->query($wpdb->prepare("DELETE FROM " . $wpdb->prefix . "baiduseo_zz  where unix_timestamp(time)<%d and type=3",$end));
            }
    	}
        if(isset($baiduseo_auto['shenma_log'])){
            if($baiduseo_auto['shenma_log']==1){
                $end = current_time('timestamp') - 1 * 24 * 3600;
                $wpdb->query($wpdb->prepare("DELETE FROM " . $wpdb->prefix . "baiduseo_zz  where unix_timestamp(time)<%d and type=4",$end));
            }elseif($baiduseo_auto['shenma_log']==2){
                 $end = current_time('timestamp') - 3 * 24 * 3600;
                $wpdb->query($wpdb->prepare("DELETE FROM " . $wpdb->prefix . "baiduseo_zz  where unix_timestamp(time)<%d and type=4",$end));
            }elseif($baiduseo_auto['shenma_log']==3){
                 $end = current_time('timestamp') - 7 * 24 * 3600;
                $wpdb->query($wpdb->prepare("DELETE FROM " . $wpdb->prefix . "baiduseo_zz  where unix_timestamp(time)<%d and type=4",$end));
            }elseif($baiduseo_auto['shenma_log']==4){
                $end = current_time('timestamp') - 30 * 24 * 3600;
                $wpdb->query($wpdb->prepare("DELETE FROM " . $wpdb->prefix . "baiduseo_zz  where unix_timestamp(time)<%d and type=4",$end));
            }
    	}
    	if(isset($baiduseo_auto['indexNow_log'])){
            if($baiduseo_auto['indexNow_log']==1){
                $end = current_time('timestamp') - 1 * 24 * 3600;
                $wpdb->query($wpdb->prepare("DELETE FROM " . $wpdb->prefix . "baiduseo_zz  where unix_timestamp(time)<%d and type=5",$end));
            }elseif($baiduseo_auto['indexNow_log']==2){
                 $end = current_time('timestamp') - 3 * 24 * 3600;
                $wpdb->query($wpdb->prepare("DELETE FROM " . $wpdb->prefix . "baiduseo_zz  where unix_timestamp(time)<%d and type=5",$end));
            }elseif($baiduseo_auto['indexNow_log']==3){
                 $end = current_time('timestamp') - 7 * 24 * 3600;
                $wpdb->query($wpdb->prepare("DELETE FROM " . $wpdb->prefix . "baiduseo_zz  where unix_timestamp(time)<%d and type=5",$end));
            }elseif($baiduseo_auto['indexNow_log']==4){
                 $end = current_time('timestamp') - 30 * 24 * 3600;
                $wpdb->query($wpdb->prepare("DELETE FROM " . $wpdb->prefix . "baiduseo_zz  where unix_timestamp(time)<%d and type=5",$end));
            }
    	}
    		if(isset($baiduseo_auto['indexNow_bing_log'])){
            if($baiduseo_auto['indexNow_bing_log']==1){
                $end = current_time('timestamp') - 1* 24 * 3600;
                $wpdb->query($wpdb->prepare("DELETE FROM " . $wpdb->prefix . "baiduseo_zz  where unix_timestamp(time)<%d and type=7",$end));
            }elseif($baiduseo_auto['indexNow_bing_log']==2){
                 $end = current_time('timestamp') - 3 * 24 * 3600;
                $wpdb->query($wpdb->prepare("DELETE FROM " . $wpdb->prefix . "baiduseo_zz  where unix_timestamp(time)<%d and type=7",$end));
            }elseif($baiduseo_auto['indexNow_bing_log']==3){
                 $end = current_time('timestamp') - 7 * 24 * 3600;
                $wpdb->query($wpdb->prepare("DELETE FROM " . $wpdb->prefix . "baiduseo_zz  where unix_timestamp(time)<%d and type=7",$end));
            }elseif($baiduseo_auto['indexNow_bing_log']==4){
                $end = current_time('timestamp') - 30 * 24 * 3600;
                $wpdb->query($wpdb->prepare("DELETE FROM " . $wpdb->prefix . "baiduseo_zz  where unix_timestamp(time)<%d and type=7",$end));
            }
    	}
    	if(isset($baiduseo_auto['seznam_log'])){
            if($baiduseo_auto['seznam_log']==1){
                $end = current_time('timestamp') - 1 * 24 * 3600;
                $wpdb->query($wpdb->prepare("DELETE FROM " . $wpdb->prefix . "baiduseo_zz  where unix_timestamp(time)<%d and type=8",$end));
            }elseif($baiduseo_auto['seznam_log']==2){
                 $end = current_time('timestamp') - 3 * 24 * 3600;
                $wpdb->query($wpdb->prepare("DELETE FROM " . $wpdb->prefix . "baiduseo_zz  where unix_timestamp(time)<%d and type=8",$end));
            }elseif($baiduseo_auto['seznam_log']==3){
                 $end = current_time('timestamp') - 7 * 24 * 3600;
                $wpdb->query($wpdb->prepare("DELETE FROM " . $wpdb->prefix . "baiduseo_zz  where unix_timestamp(time)<%d and type=8",$end));
            }elseif($baiduseo_auto['seznam_log']==4){
                 $end = current_time('timestamp') - 30 * 24 * 3600;
                $wpdb->query($wpdb->prepare("DELETE FROM " . $wpdb->prefix . "baiduseo_zz  where unix_timestamp(time)<%d and type=8",$end));
            }
    	}
    		if(isset($baiduseo_auto['yandex_log'])){
            if($baiduseo_auto['yandex_log']==1){
                $end = current_time('timestamp') - 1 * 24 * 3600;
                $wpdb->query($wpdb->prepare("DELETE FROM " . $wpdb->prefix . "baiduseo_zz  where unix_timestamp(time)<%d and type=9",$end));
            }elseif($baiduseo_auto['yandex_log']==2){
                 $end = current_time('timestamp') - 3 * 24 * 3600;
                $wpdb->query($wpdb->prepare("DELETE FROM " . $wpdb->prefix . "baiduseo_zz  where unix_timestamp(time)<%d and type=9",$end));
            }elseif($baiduseo_auto['yandex_log']==3){
                 $end = current_time('timestamp') - 7 * 24 * 3600;
                $wpdb->query($wpdb->prepare("DELETE FROM " . $wpdb->prefix . "baiduseo_zz  where unix_timestamp(time)<%d and type=9",$end));
            }elseif($baiduseo_auto['yandex_log']==4){
                 $end = current_time('timestamp') - 30 * 24 * 3600;
                $wpdb->query($wpdb->prepare("DELETE FROM " . $wpdb->prefix . "baiduseo_zz  where unix_timestamp(time)<%d and type=9",$end));
            }
    	}
    		if(isset($baiduseo_auto['naver_log'])){
            if($baiduseo_auto['naver_log']==1){
                $end = current_time('timestamp') - 1 * 24 * 3600;
                $wpdb->query($wpdb->prepare("DELETE FROM " . $wpdb->prefix . "baiduseo_zz  where unix_timestamp(time)<%d and type=10",$end));
            }elseif($baiduseo_auto['naver_log']==2){
                 $end = current_time('timestamp') - 3 * 24 * 3600;
                $wpdb->query($wpdb->prepare("DELETE FROM " . $wpdb->prefix . "baiduseo_zz  where unix_timestamp(time)<%d and type=10",$end));
            }elseif($baiduseo_auto['naver_log']==3){
                 $end = current_time('timestamp') - 7 * 24 * 3600;
                $wpdb->query($wpdb->prepare("DELETE FROM " . $wpdb->prefix . "baiduseo_zz  where unix_timestamp(time)<%d and type=10",$end));
            }elseif($baiduseo_auto['naver_log']==4){
                 $end = current_time('timestamp') - 30 * 24 * 3600;
                $wpdb->query($wpdb->prepare("DELETE FROM " . $wpdb->prefix . "baiduseo_zz  where unix_timestamp(time)<%d and type=10",$end));
            }
    	}
    	
    		if(isset($baiduseo_auto['yep_log'])){
            if($baiduseo_auto['yep_log']==1){
                
                $end = current_time('timestamp') - 1 * 24 * 3600;
                $wpdb->query($wpdb->prepare("DELETE FROM " . $wpdb->prefix . "baiduseo_zz  where unix_timestamp(time)<%d and type=11",$end));
            }elseif($baiduseo_auto['yep_log']==2){
               
                 $end = current_time('timestamp') - 3 * 24 * 3600;
                $wpdb->query($wpdb->prepare("DELETE FROM " . $wpdb->prefix . "baiduseo_zz  where unix_timestamp(time)<%d and type=11",$end));
            }elseif($baiduseo_auto['yep_log']==3){
               $end = current_time('timestamp') - 7 * 24 * 3600; 
                // 调试输出：查看计算出的7天前具体日期（方便确认是否正确）
               
                // 执行删除操作
                $res = $wpdb->query($wpdb->prepare(
                    "DELETE FROM " . $wpdb->prefix . "baiduseo_zz 
                     WHERE UNIX_TIMESTAMP(time) < %d AND type = 11", 
                    $end
                ));
            }elseif($baiduseo_auto['yep_log']==4){
                
                 $end = current_time('timestamp') - 30 * 24 * 3600;
                $wpdb->query($wpdb->prepare("DELETE FROM " . $wpdb->prefix . "baiduseo_zz  where unix_timestamp(time)<%d and type=11",$end));
            }
    	}
    	
    	if(isset($baiduseo_auto['guge_log'])){
            if($baiduseo_auto['guge_log']==1){
                $end = current_time('timestamp') - 1 * 24 * 3600;
                $wpdb->query($wpdb->prepare("DELETE FROM " . $wpdb->prefix . "baiduseo_zz  where unix_timestamp(time)<%d and type=6",$end));
            }elseif($baiduseo_auto['guge_log']==2){
                 $end = current_time('timestamp') - 3 * 24 * 3600;
                $wpdb->query($wpdb->prepare("DELETE FROM " . $wpdb->prefix . "baiduseo_zz  where unix_timestamp(time)<%d and type=6",$end));
            }elseif($baiduseo_auto['guge_log']==3){
                 $end = current_time('timestamp') - 7 * 24 * 3600;
                $wpdb->query($wpdb->prepare("DELETE FROM " . $wpdb->prefix . "baiduseo_zz  where unix_timestamp(time)<%d and type=6",$end));
            }elseif($baiduseo_auto['guge_log']==4){
                 $end = current_time('timestamp') - 30 * 24 * 3600;
                $wpdb->query($wpdb->prepare("DELETE FROM " . $wpdb->prefix . "baiduseo_zz  where unix_timestamp(time)<%d and type=6",$end));
            }
    	}
    }
    
}
?>

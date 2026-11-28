<?php
if(!defined('ABSPATH'))exit;
    class baiduseo_get{
        public function init(){
            if (current_user_can('manage_options')) {
                add_action('wp_ajax_baiduseo_get_zhizhu', [$this,'zhizhu']);
                add_action('wp_ajax_baiduseo_zhizhu_tubiao', [$this,'baiduseo_zhizhu_tubiao']);
                add_action('wp_ajax_baiduseo_zhizhu_dangqian', [$this,'baiduseo_zhizhu_dangqian']);
                add_action('wp_ajax_baiduseo_get_zhizhu_con', [$this,'baiduseo_get_zhizhu_con']);
                add_action('wp_ajax_baiduseo_get_cate', [$this,'baiduseo_get_cate']);
                add_action('wp_ajax_baiduseo_get_page', [$this,'baiduseo_get_page']);
                add_action('wp_ajax_baiduseo_get_seo', [$this,'baiduseo_get_seo']);
                add_action('wp_ajax_baiduseo_get_llms_posts', [$this,'baiduseo_get_llms_posts']);
                add_action('wp_ajax_baiduseo_get_cate_seo', [$this,'baiduseo_get_cate_seo']);
                add_action('wp_ajax_baiduseo_get_page_seo', [$this,'baiduseo_get_page_seo']);
                add_action('wp_ajax_baiduseo_get_geo', [$this,'baiduseo_get_geo']);
                add_action('wp_ajax_baiduseo_get_wyc', [$this,'baiduseo_get_wyc']);
                add_action('wp_ajax_baiduseo_get_yuanchuang', [$this,'yuanchuang']);
                add_action('wp_ajax_baiduseo_get_zhigai_log', [$this,'zhigai_log']);
                add_action('wp_ajax_baiduseo_get_cate_type', [$this,'baiduseo_get_cate_type']);
                add_action('wp_ajax_baiduseo_get_post_type', [$this,'baiduseo_get_post_type']);
                add_action('wp_ajax_baiduseo_get_zz', [$this,'baiduseo_get_zz']);
                add_action('wp_ajax_baiduseo_get_bbpt', [$this,'bbpt']);
                add_action('wp_ajax_baiduseo_get_bbks', [$this,'bbks']);
                add_action('wp_ajax_baiduseo_get_bing', [$this,'bing']);
                add_action('wp_ajax_baiduseo_get_indexnow', [$this,'indexnow']);
                add_action('wp_ajax_baiduseo_get_google', [$this,'baiduseo_get_google']);
                add_action('wp_ajax_baiduseo_get_shenma', [$this,'shenma']);
                add_action('wp_ajax_baiduseo_get_bdpe', [$this,'baiduseo_get_bdpe']);
                add_action('wp_ajax_baiduseo_get_bingpe', [$this,'baiduseo_get_bingpe']);
                add_action('wp_ajax_baiduseo_get_youhua', [$this,'baiduseo_get_youhua']);
                add_action('wp_ajax_baiduseo_get_quanzhong', [$this,'baiduseo_get_quanzhong']);
                add_action('wp_ajax_baiduseo_get_rank', [$this,'baiduseo_get_rank']);
                add_action('wp_ajax_baiduseo_get_keywords', [$this,'baiduseo_get_keywords']);
                add_action('wp_ajax_baiduseo_get_neilian', [$this,'neilian']);
                add_action('wp_ajax_baiduseo_get_tag', [$this,'baiduseo_get_tag']);
                add_action('wp_ajax_baiduseo_get_long', [$this,'baiduseo_get_long']);
                add_action('wp_ajax_baiduseo_get_friends_sz', [$this,'baiduseo_get_friends_sz']);
                add_action('wp_ajax_baiduseo_get_friends_open', [$this,'baiduseo_get_friends_open']);
                add_action('wp_ajax_baiduseo_get_friends_tongji', [$this,'baiduseo_get_friends_tongji']);
                add_action('wp_ajax_baiduseo_get_friends1', [$this,'friends1']);
                add_action('wp_ajax_baiduseo_get_friends2', [$this,'friends2']);
                add_action('wp_ajax_baiduseo_get_friends3', [$this,'friends3']);
                add_action('wp_ajax_baiduseo_get_titles', [$this,'baiduseo_get_titles']);
                add_action('wp_ajax_baiduseo_get_tongxun', [$this,'baiduseo_get_tongxun']);
                add_action('wp_ajax_baiduseo_get_liuliang', [$this,'baiduseo_get_liuliang']);
                add_action('wp_ajax_baiduseo_get_liuliang_pv', [$this,'baiduseo_get_liuliang_pv']);
                add_action('wp_ajax_baiduseo_get_liuliang_uv', [$this,'baiduseo_get_liuliang_uv']);
                add_action('wp_ajax_baiduseo_get_liuliang_ip', [$this,'baiduseo_get_liuliang_ip']);
                add_action('wp_ajax_baiduseo_get_liuliang_source', [$this,'baiduseo_get_liuliang_source']);
                add_action('wp_ajax_baiduseo_get_liuliang_sf', [$this,'baiduseo_get_liuliang_sf']);
                add_action('wp_ajax_baiduseo_get_liuliang_sl', [$this,'baiduseo_get_liuliang_sl']);
                add_action('wp_ajax_baiduseo_get_liuliang_list', [$this,'baiduseo_get_liuliang_list']);
                add_action('wp_ajax_baiduseo_liuliang_export', [$this,'baiduseo_liuliang_export']);
                add_action('wp_ajax_baiduseo_fix_ai_source', [$this,'baiduseo_fix_ai_source']);
                add_action('wp_ajax_baiduseo_get_vip', [$this,'baiduseo_get_vip']);
                add_action('wp_ajax_baiduseo_get_301', [$this,'baiduseo_get_301']);
                add_action('wp_ajax_baiduseo_get_key', [$this,'baiduseo_get_key']);
                add_action('wp_ajax_baiduseo_liuliang_ditu', [$this,'baiduseo_liuliang_ditu']);
                add_action('wp_ajax_baiduseo_get_zhizhu_tongji', [$this,'baiduseo_get_zhizhu_tongji']);
                add_action('wp_ajax_baiduseo_get_zhizhu_tongji_2', [$this,'baiduseo_get_zhizhu_tongji_2']);
                add_action('wp_ajax_baiduseo_get_pingfen', [$this,'baiduseo_get_pingfen']);
                add_action('wp_ajax_baiduseo_get_gonggao', [$this,'baiduseo_get_gonggao']);
                add_action('wp_ajax_baiduseo_gonggao_read', [$this,'baiduseo_gonggao_read']);
                add_action('wp_ajax_baiduseo_get_beian', [$this,'baiduseo_get_beian']);
                add_action('wp_ajax_baiduseo_get_seojc_jifen', [$this,'baiduseo_get_seojc_jifen']);
                 add_action('wp_ajax_baiduseo_get_kp_jifen', [$this,'baiduseo_get_kp_jifen']);
            }
            
            
        }
        private function check_permission($capability = 'manage_options', $object_id = 0) {
            if (
                !isset($_POST['nonce']) ||
                !wp_verify_nonce(
                    sanitize_text_field(wp_unslash($_POST['nonce'])),
                    'baiduseo'
                )
            ) {
                echo wp_json_encode(['code'=>0,'msg'=>'没有权限']);exit;
            }
        
            if ($object_id > 0) {
                if (!current_user_can($capability, $object_id)) {
                    echo wp_json_encode(['code'=>0,'msg'=>'没有权限']);exit;
                }
            } else {
                if (!current_user_can($capability)) {
                    echo wp_json_encode(['code'=>0,'msg'=>'没有权限']);exit;
                }
            }
        }
        private function baiduseo_llms_default_form(){
            return [
                'siteName'=>get_option('blogname'),
                'language'=>'zh-CN',
                'sitemapUrl'=>trim(get_option('home'),'/').'/sitemap.xml',
                'siteIntro'=>get_option('blogdescription'),
                'businessScope'=>'',
                'targetUsers'=>'',
                'serviceArea'=>'',
            ];
        }
        private function baiduseo_llms_saved_map($items){
            $map = [];
            if(!is_array($items)){
                return $map;
            }
            foreach($items as $item){
                if(is_array($item) && isset($item['id'])){
                    $map[(string)$item['id']] = $item;
                }
            }
            return $map;
        }
        private function baiduseo_llms_merge_entries($entries,$saved_items){
            $saved_map = $this->baiduseo_llms_saved_map($saved_items);
            foreach($entries as $key=>$entry){
                $entry_id = isset($entry['id']) ? (string)$entry['id'] : '';
                if($entry_id !== '' && isset($saved_map[$entry_id])){
                    if(array_key_exists('checked',$saved_map[$entry_id])){
                        $entries[$key]['checked'] = (bool)$saved_map[$entry_id]['checked'];
                    }
                    if(array_key_exists('desc',$saved_map[$entry_id])){
                        $entries[$key]['desc'] = $saved_map[$entry_id]['desc'];
                    }
                }
            }
            return $entries;
        }
        private function baiduseo_llms_excerpt($content){
            $content = wp_strip_all_tags((string)$content);
            $content = trim(preg_replace('/\s+/u',' ',$content));
            if(function_exists('mb_substr')){
                return mb_substr($content,0,120);
            }
            return substr($content,0,120);
        }
        private function baiduseo_llms_posts($post_type){
            $posts = get_posts([
                'post_type'=>$post_type,
                'post_status'=>'publish',
                'numberposts'=>-1,
                'orderby'=>$post_type === 'page' ? 'menu_order title' : 'date',
                'order'=>$post_type === 'page' ? 'ASC' : 'DESC',
            ]);
            $data = [];
            foreach($posts as $post){
                $desc = $post->post_excerpt ? $this->baiduseo_llms_excerpt($post->post_excerpt) : '';
                $data[] = [
                    'id'=>(int)$post->ID,
                    'title'=>get_the_title($post),
                    'url'=>get_permalink($post),
                    'desc'=>$desc,
                    'checked'=>true,
                ];
            }
            return $data;
        }
        private function baiduseo_llms_categories(){
            $categories = get_categories(['hide_empty'=>false]);
            $data = [];
            foreach($categories as $category){
                $category_link = get_category_link($category->term_id);
                $data[] = [
                    'id'=>(int)$category->term_id,
                    'title'=>$category->name,
                    'url'=>is_wp_error($category_link) ? '' : $category_link,
                    'desc'=>$this->baiduseo_llms_excerpt($category->description),
                    'checked'=>true,
                ];
            }
            return $data;
        }
        private function baiduseo_llms_builder(){
            $saved = get_option('seo_llms_builder');
            if(!is_array($saved)){
                $saved = [];
            }
            $saved_form = isset($saved['form']) && is_array($saved['form']) ? $saved['form'] : [];
            $saved_posts = isset($saved['posts']) && is_array($saved['posts']) ? $saved['posts'] : [];
            $selected_ids = [];
            foreach($saved_posts as $item){
                if(is_array($item) && !empty($item['checked']) && !empty($item['id'])){
                    $selected_ids[absint($item['id'])] = absint($item['id']);
                }
            }
            $posts_overflow = count($selected_ids) > 100 ? count($selected_ids) : 0;
            $selected_posts = [];
            if($selected_ids && !$posts_overflow){
                $selected_posts = get_posts([
                    'post_type'=>'post',
                    'post_status'=>'publish',
                    'has_password'=>false,
                    'numberposts'=>100,
                    'post__in'=>array_values($selected_ids),
                    'orderby'=>'post__in',
                ]);
            }
            $builder = [
                'form'=>array_merge($this->baiduseo_llms_default_form(),$saved_form),
                'pages'=>$this->baiduseo_llms_merge_entries($this->baiduseo_llms_posts('page'),isset($saved['pages']) ? $saved['pages'] : []),
                'posts'=>$this->baiduseo_llms_merge_entries($this->baiduseo_llms_post_entries($selected_posts),$saved_posts),
                'postsOverflow'=>$posts_overflow,
                'postMode'=>isset($saved['postMode']) && $saved['postMode'] === 'all' ? 'all' : 'selected',
                'categories'=>$this->baiduseo_llms_merge_entries($this->baiduseo_llms_categories(),isset($saved['categories']) ? $saved['categories'] : []),
                'manualLinks'=>isset($saved['manualLinks']) && is_array($saved['manualLinks']) ? $saved['manualLinks'] : [],
                'entryGroups'=>isset($saved['entryGroups']) && is_array($saved['entryGroups']) ? $saved['entryGroups'] : [],
                'customModules'=>isset($saved['customModules']) && is_array($saved['customModules']) ? $saved['customModules'] : [],
            ];
            return $builder;
        }
        public function baiduseo_get_beian(){
            $this->check_permission('manage_options');
             
            $beian = get_option('baiduseo_beian');
            echo wp_json_encode(['code'=>1,'data'=>$beian]);exit; 
            
        }
        public function baiduseo_gonggao_read(){
            $this->check_permission('manage_options');
            global $wpdb;
            $res = $wpdb->insert($wpdb->prefix."baiduseo_gonggao",['gid'=>isset($_POST['id'])?(int)$_POST['id']:0]);
        }
        public function baiduseo_get_gonggao(){
             $this->check_permission('manage_options');
                global $wpdb;
              
                $defaults = array(
                    'timeout' => 5,
                    'connecttimeout'=>4000,
                    'redirection' => 3,
                    'user-agent' => 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_12_4) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/57.0.2987.133 Safari/537.36',
                    'sslverify' => FALSE,
                );
                $page =isset($_POST['page'])?(int)$_POST['page']:0;
                $url = 'https://api.seoceo.cn/api/rank/gonggao?type=1&page='.$page;
                $result = wp_remote_get($url,$defaults);
                if(!is_wp_error($result)){
                    $result = wp_remote_retrieve_body($result);
                    $result = json_decode($result,true);
                    foreach($result['data'] as $k=>$v){
                        $re = $wpdb->query($wpdb->prepare('select * from '.$wpdb->prefix . 'baiduseo_gonggao where gid=%d ',$v['id']),ARRAY_A);
                        if($re){
                            $result['data'][$k]['is_read'] =1;
                        }else{
                            $result['data'][$k]['is_read'] =0;
                        }
                    }
                    
                    echo wp_json_encode(['code'=>1,'data'=>$result['data'],'total'=>(int)$result['total']]);exit; 
                }else{
                    echo wp_json_encode(['code'=>0]);exit;
                }
             
        }
        public function baiduseo_get_pingfen(){
              $this->check_permission('manage_options');
                $baiduseo_pingfen = get_option('baiduseo_pingfen');
                echo wp_json_encode(['code'=>1,'data'=>$baiduseo_pingfen?$baiduseo_pingfen:0]);exit;
            
        }
        public  function baiduseo_get_zhizhu_tongji_2(){
           
             $this->check_permission('manage_options');
                global $wpdb;
                
                
                $list = $wpdb->get_results('select * from '.$wpdb->prefix . 'baiduseo_zhizhu where type=200 order by num desc limit 20',ARRAY_A);
                foreach($list as $k=>$v){
                    $list[$k]['id'] = $k+1;
                }
               
                $list1 = $wpdb->get_results('select  * from '.$wpdb->prefix . 'baiduseo_zhizhu where type=404 order by num desc limit 20',ARRAY_A);
                foreach($list1 as $k=>$v){
                    $list1[$k]['id'] = $k+1;
                }
                echo wp_json_encode(['code'=>1,'data'=>$list,'data1'=>$list1]);exit;
            
        }
        public function baiduseo_get_zhizhu_tongji(){
             $this->check_permission('manage_options');
                global $wpdb;
               
                $list = $wpdb->get_results('select sum(num) as nums from '.$wpdb->prefix . 'baiduseo_zhizhu where type=200',ARRAY_A);
                $sql1 = 'select sum(num) as nums from '.$wpdb->prefix . 'baiduseo_zhizhu where type=404';
                $list1 = $wpdb->get_results( 'select sum(num) as nums from '.$wpdb->prefix . 'baiduseo_zhizhu where type=404',ARRAY_A);
                echo wp_json_encode(['code'=>1,'data'=>[['value'=>isset($list[0]['nums'])&& $list[0]['nums']?$list[0]['nums']:0,'name'=>200,'itemStyle'=>['color'=>'#009688']],['value'=>isset($list1[0]['nums'])&& $list1[0]['nums']?$list1[0]['nums']:0,'name'=>404,'itemStyle'=>['color'=>'#005796']]]]);exit;
            
        }
        public function baiduseo_liuliang_ditu(){
             $this->check_permission('manage_options');
                global $wpdb;
                $arr = [];
                $count = $wpdb->query('select id from '.$wpdb->prefix . 'baiduseo_liuliang',ARRAY_A);
               
                if(!$count){
                    $count =1;
                }
                $n = $wpdb->query('select id from '.$wpdb->prefix . 'baiduseo_liuliang where sheng="河南省"',ARRAY_A);
                $n1 = $wpdb->query('select id from '.$wpdb->prefix . 'baiduseo_liuliang where sheng="香港"',ARRAY_A);
                $n2 = $wpdb->query('select id from '.$wpdb->prefix . 'baiduseo_liuliang where sheng="黑龙江省"',ARRAY_A);
                $n3 = $wpdb->query('select id from '.$wpdb->prefix . 'baiduseo_liuliang where sheng="吉林省"',ARRAY_A);
                $n4 = $wpdb->query('select id from '.$wpdb->prefix . 'baiduseo_liuliang where sheng="辽宁省"',ARRAY_A);
                $n5 = $wpdb->query('select id from '.$wpdb->prefix . 'baiduseo_liuliang where sheng="内蒙古"',ARRAY_A);
                $n6 = $wpdb->query('select id from '.$wpdb->prefix . 'baiduseo_liuliang where sheng="新疆"',ARRAY_A);
                $n7 = $wpdb->query('select id from '.$wpdb->prefix . 'baiduseo_liuliang where sheng="青海省"',ARRAY_A);
                $n8 = $wpdb->query('select id from '.$wpdb->prefix . 'baiduseo_liuliang where sheng="甘肃省"',ARRAY_A);
                $n9 = $wpdb->query('select id from '.$wpdb->prefix . 'baiduseo_liuliang where sheng="宁夏"',ARRAY_A);
                $n10 = $wpdb->query('select id from '.$wpdb->prefix . 'baiduseo_liuliang where sheng="山西省"',ARRAY_A);
                $n11 = $wpdb->query('select id from '.$wpdb->prefix . 'baiduseo_liuliang where sheng="河北省"',ARRAY_A);
                $n12 = $wpdb->query('select id from '.$wpdb->prefix . 'baiduseo_liuliang where sheng="北京"',ARRAY_A);
                $n13 = $wpdb->query('select id from '.$wpdb->prefix . 'baiduseo_liuliang where sheng="天津"',ARRAY_A);
                $n14 = $wpdb->query('select id from '.$wpdb->prefix . 'baiduseo_liuliang where sheng="山东省"',ARRAY_A);
                $n15 = $wpdb->query('select id from '.$wpdb->prefix . 'baiduseo_liuliang where sheng="陕西省"',ARRAY_A);
                $n16 = $wpdb->query('select id from '.$wpdb->prefix . 'baiduseo_liuliang where sheng="江苏省"',ARRAY_A);
                $n17 = $wpdb->query('select id from '.$wpdb->prefix . 'baiduseo_liuliang where sheng="西藏"',ARRAY_A);
                $n18 = $wpdb->query('select id from '.$wpdb->prefix . 'baiduseo_liuliang where sheng="四川省"',ARRAY_A);
                $n19 = $wpdb->query('select id from '.$wpdb->prefix . 'baiduseo_liuliang where sheng="湖北省"',ARRAY_A);
                $n20 = $wpdb->query('select id from '.$wpdb->prefix . 'baiduseo_liuliang where sheng="安徽省"',ARRAY_A);
                $n21 = $wpdb->query('select id from '.$wpdb->prefix . 'baiduseo_liuliang where sheng="上海"',ARRAY_A);
                $n22 = $wpdb->query('select id from '.$wpdb->prefix . 'baiduseo_liuliang where sheng="浙江省"',ARRAY_A);
                $n23 = $wpdb->query('select id from '.$wpdb->prefix . 'baiduseo_liuliang where sheng="福建省"',ARRAY_A);
                $n24 = $wpdb->query('select id from '.$wpdb->prefix . 'baiduseo_liuliang where sheng="台湾省"',ARRAY_A);
                $n25 = $wpdb->query('select id from '.$wpdb->prefix . 'baiduseo_liuliang where sheng="江西省"',ARRAY_A);
                $n26 = $wpdb->query('select id from '.$wpdb->prefix . 'baiduseo_liuliang where sheng="湖南省"',ARRAY_A);
                $n27 = $wpdb->query('select id from '.$wpdb->prefix . 'baiduseo_liuliang where sheng="广东省"',ARRAY_A);
                $n28 = $wpdb->query('select id from '.$wpdb->prefix . 'baiduseo_liuliang where sheng="广西"',ARRAY_A);
                $n29 = $wpdb->query('select id from '.$wpdb->prefix . 'baiduseo_liuliang where sheng="贵州省"',ARRAY_A);
                $n30 = $wpdb->query('select id from '.$wpdb->prefix . 'baiduseo_liuliang where sheng="海南省"',ARRAY_A);
                $n31 = $wpdb->query('select id from '.$wpdb->prefix . 'baiduseo_liuliang where sheng="重庆"',ARRAY_A);
                $n32 = $wpdb->query('select id from '.$wpdb->prefix . 'baiduseo_liuliang where sheng="云南省"',ARRAY_A);
                $n33 = $wpdb->query('select id from '.$wpdb->prefix . 'baiduseo_liuliang where sheng="澳门"',ARRAY_A);
               
                $arr =[
                    [
                        'sheng'=>'河南',
                        'num'=>$n,
                        'zhanbi'=>round($n*100/$count,2),
                    ],
                    [
                        'sheng'=>'香港',
                        'num'=>$n1,
                        'zhanbi'=>round($n1*100/$count,2),
                    ],
                    [
                        'sheng'=>'黑龙江',
                        'num'=>$n2,
                        'zhanbi'=>round($n2*100/$count,2),
                    ],
                    [
                        'sheng'=>'吉林',
                        'num'=>$n3,
                        'zhanbi'=>round($n3*100/$count,2),
                    ],
                    [
                        'sheng'=>'辽宁',
                        'num'=>$n4,
                        'zhanbi'=>round($n4*100/$count,2),
                    ],
                    [
                        'sheng'=>'内蒙古',
                        'num'=>$n5,
                        'zhanbi'=>round($n5*100/$count,2),
                    ],
                    [
                        'sheng'=>'新疆',
                        'num'=>$n6,
                        'zhanbi'=>round($n6*100/$count,2),
                    ],
                    [
                        'sheng'=>'青海',
                        'num'=>$n7,
                        'zhanbi'=>round($n7*100/$count,2),
                    ],
                    [
                        'sheng'=>'甘肃',
                        'num'=>$n8,
                        'zhanbi'=>round($n8*100/$count,2),
                    ],
                    [
                        'sheng'=>'宁夏',
                        'num'=>$n9,
                        'zhanbi'=>round($n9*100/$count,2),
                    ],
                    [
                        'sheng'=>'山西',
                        'num'=>$n10,
                        'zhanbi'=>round($n10*100/$count,2),
                    ],
                    [
                        'sheng'=>'河北',
                        'num'=>$n11,
                        'zhanbi'=>round($n11*100/$count,2),
                    ],
                    [
                        'sheng'=>'北京',
                        'num'=>$n12,
                        'zhanbi'=>round($n12*100/$count,2),
                    ],
                    [
                        'sheng'=>'天津',
                        'num'=>$n13,
                        'zhanbi'=>round($n13*100/$count,2),
                    ],
                    [
                        'sheng'=>'山东',
                        'num'=>$n14,
                        'zhanbi'=>round($n14*100/$count,2),
                    ],
                    [
                        'sheng'=>'陕西',
                        'num'=>$n15,
                        'zhanbi'=>round($n15*100/$count,2),
                    ],
                    [
                        'sheng'=>'江苏',
                        'num'=>$n16,
                        'zhanbi'=>round($n16*100/$count,2),
                    ],
                    [
                        'sheng'=>'西藏',
                        'num'=>$n17,
                        'zhanbi'=>round($n17*100/$count,2),
                    ],
                    [
                        'sheng'=>'四川',
                        'num'=>$n18,
                        'zhanbi'=>round($n18*100/$count,2),
                    ],
                    [
                        'sheng'=>'湖北',
                        'num'=>$n19,
                        'zhanbi'=>round($n19*100/$count,2),
                    ],
                    [
                        'sheng'=>'安徽',
                        'num'=>$n20,
                        'zhanbi'=>round($n20*100/$count,2),
                    ],
                    [
                        'sheng'=>'上海',
                        'num'=>$n21,
                        'zhanbi'=>round($n21*100/$count,2),
                    ],
                    [
                        'sheng'=>'浙江',
                        'num'=>$n22,
                        'zhanbi'=>round($n22*100/$count,2),
                    ],
                    [
                        'sheng'=>'福建',
                        'num'=>$n23,
                        'zhanbi'=>round($n23*100/$count,2),
                    ],
                     [
                        'sheng'=>'台湾',
                        'num'=>$n24,
                        'zhanbi'=>round($n24*100/$count,2),
                    ],
                     [
                        'sheng'=>'江西',
                        'num'=>$n25,
                        'zhanbi'=>round($n25*100/$count,2),
                    ],
                     [
                        'sheng'=>'湖南',
                        'num'=>$n26,
                        'zhanbi'=>round($n26*100/$count,2),
                    ],
                     [
                        'sheng'=>'广东',
                        'num'=>$n27,
                        'zhanbi'=>round($n27*100/$count,2),
                    ],
                     [
                        'sheng'=>'广西',
                        'num'=>$n28,
                        'zhanbi'=>round($n28*100/$count,2),
                    ],
                     [
                        'sheng'=>'贵州',
                        'num'=>$n29,
                        'zhanbi'=>round($n29*100/$count,2),
                    ],
                     [
                        'sheng'=>'海南',
                        'num'=>$n30,
                        'zhanbi'=>round($n30*100/$count,2),
                    ],
                     [
                        'sheng'=>'重庆',
                        'num'=>$n31,
                        'zhanbi'=>round($n31*100/$count,2),
                    ],
                     [
                        'sheng'=>'云南',
                        'num'=>$n32,
                        'zhanbi'=>round($n32*100/$count,2),
                    ],
                    [
                        'sheng'=>'澳门',
                        'num'=>$n33,
                        'zhanbi'=>round($n33*100/$count,2),
                    ],
                    [
                        'sheng'=>'其它（含国外）',
                        'num'=>$count-$n-$n1-$n2-$n3-$n4-$n5-$n6-$n7-$n8-$n9-$n10-$n11-$n12-$n13-$n14-$n15-$n16-$n17-$n18-$n19-$n20-$n21-$n22-$n23-$n24-$n25-$n26-$n27-$n28-$n29-$n30-$n31-$n32-$n33,
                        'zhanbi'=>round(($count-$n-$n1-$n2-$n3-$n4-$n5-$n6-$n7-$n8-$n9-$n10-$n11-$n12-$n13-$n14-$n15-$n16-$n17-$n18-$n19-$n20-$n21-$n22-$n23-$n24-$n25-$n26-$n27-$n28-$n29-$n30-$n31-$n32-$n33)*100/$count,2),
                    ],
                    
                ];
                if($count==1){
                    echo wp_json_encode(['code'=>1,'data'=>$arr]);exit;
                }else{
                    $paytime = array();
                    foreach ($arr as $v) {
                        $paytime[] = $v['num'];
                    }
                    array_multisort($paytime, SORT_DESC, $arr);
                    echo wp_json_encode(['code'=>1,'data'=>$arr]);exit;
                }
            
        }
        public function baiduseo_get_key(){
             $this->check_permission('manage_options');
                $baiduseo_wzt_log = baiduseo_kp::baiduseo_wzt_log();
                echo wp_json_encode(['code'=>1,'data'=>$baiduseo_wzt_log]);exit;
           
        }
        public function baiduseo_get_301(){
             $this->check_permission('manage_options');
                $url_301['url'] = baiduseo_common::baiduseo_url(0).'/';
                
                $site_url1 = baiduseo_common::baiduseo_url(1);
               
                $defaults = array(
                    'timeout' => 4, // 修正为秒
                    'connecttimeout' => 4, // 修正为秒
                    'redirection' => 3,
                    'user-agent' => 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_12_4) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/57.0.2987.133 Safari/537.36',
                    'sslverify' => FALSE,
                );
                $http_type = ((isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] == 'on') || (isset($_SERVER['HTTP_X_FORWARDED_PROTO']) && $_SERVER['HTTP_X_FORWARDED_PROTO'] == 'https')) ? 'https://' : 'http://';
                $url = str_replace('www.','', $url_301['url']);
                
                $url_301['url1'] = $url;
                $url1 = $http_type.$url;
                $url_301['url2'] = 'www.'.$url;
                $url2 = $http_type.'www.'.$url;
                $url_301['status'] = 0;
        
                // 修复：获取跳转URL的正确方式
                $result = wp_remote_get($url1,$defaults);
                if(!is_wp_error($result)){
                    $url_301['re_url1'] = wp_remote_retrieve_header($result, 'location') ?: $url1;
                }else{
                    $url_301['re_url1'] =''; 
                }
        
                $result1 = wp_remote_get($url2,$defaults);
                if(!is_wp_error($result1)){
                    $url_301['re_url2'] = wp_remote_retrieve_header($result1, 'location') ?: $url2;
                }else{
                    $url_301['re_url2'] =''; 
                }
        
                // 增强校验：确保跳转URL属于目标域名
                $target_domain = wp_parse_url($site_url1, PHP_URL_HOST);
                $re_url1_domain = wp_parse_url($url_301['re_url1'], PHP_URL_HOST);
                $re_url2_domain = wp_parse_url($url_301['re_url2'], PHP_URL_HOST);
                
                if( ($re_url1_domain === $target_domain || $re_url2_domain === $target_domain) ){
                    $url_301['status'] = 1;
                }else{
                    $url_301['status'] = 0;
                }
        
                echo wp_json_encode(['code'=>1,'data'=>$url_301]);exit;
            
        }
        public function baiduseo_get_vip(){
             $this->check_permission('manage_options');
                 $defaults = array(
                    'timeout' => 4000,
                    'connecttimeout'=>4000,
                    'redirection' => 3,
                    'user-agent' => 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_12_4) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/57.0.2987.133 Safari/537.36',
                    'sslverify' => FALSE,
                );
                $baiduseo_level = get_option('baiduseo_level');
                $now = current_time('timestamp');
                $cache_valid = is_array($baiduseo_level)
                    && isset($baiduseo_level[0], $baiduseo_level[2], $baiduseo_level[3], $baiduseo_level[4])
                    && (int) $baiduseo_level[4] >= $now - 24 * 3600
                    && (string) $baiduseo_level[3] === BAIDUSEO_VERSION
                    && (string) $baiduseo_level[2] === BAIDUSEO_VERSION;

                if(!$cache_valid){
                    $url = 'https://api.seoceo.cn/api/money/level1?url='.baiduseo_common::baiduseo_url(0);
                    $result = wp_remote_get($url,$defaults);
                    if(is_wp_error($result)){
                        echo wp_json_encode(['code'=>0,'msg'=>'授权状态获取失败，请稍后重试']);exit;
                    }
                    $response_code = (int) wp_remote_retrieve_response_code($result);
                    if ($response_code < 200 || $response_code >= 300) {
                        echo wp_json_encode(['code'=>0,'msg'=>'授权状态获取失败，请稍后重试']);exit;
                    }

                    $level = json_decode(wp_remote_retrieve_body($result), true);
                    if(!is_array($level) || !isset($level['level'], $level['version'])){
                        echo wp_json_encode(['code'=>0,'msg'=>'授权状态响应异常，请稍后重试']);exit;
                    }

                    $level1 = is_array($level['level'])
                        ? array_values($level['level'])
                        : explode(',', (string) $level['level']);
                    if(!isset($level1[0]) || $level1[0] === ''){
                        echo wp_json_encode(['code'=>0,'msg'=>'授权状态响应异常，请稍后重试']);exit;
                    }

                    $level1[2] = (string) $level['version'];
                    $level1[3] = BAIDUSEO_VERSION;
                    $level1[4] = $now;
                    update_option('baiduseo_level',$level1, false);
                }else{
                    $level1 = $baiduseo_level;
                }

                echo wp_json_encode(['code'=>1,'data'=>['level'=>$level1]]);exit;
            
        }
        private function liuliang_time_bounds($start, $end){
            $storage_timezone = wp_timezone();
            return [
                $start->setTimezone($storage_timezone)->format('Y-m-d H:i:s'),
                $end->setTimezone($storage_timezone)->format('Y-m-d H:i:s'),
            ];
        }
        private function liuliang_beijing_time($value){
            if (!$value || strpos($value, '0000-00-00') === 0) {
                return $value;
            }
            return (new DateTimeImmutable($value, wp_timezone()))->setTimezone(new DateTimeZone('Asia/Shanghai'))->format('Y-m-d H:i:s');
        }
        private function liuliang_date_bounds($date){
            $timezone = new DateTimeZone('Asia/Shanghai');
            $start = DateTimeImmutable::createFromFormat('!Y-m-d', $date, $timezone);
            if (!$start || $start->format('Y-m-d') !== $date) {
                return false;
            }
            return $this->liuliang_time_bounds($start, $start->modify('+1 day'));
        }
        private function liuliang_visitor_filter($table, $filters) {
            $conditions = ['status = 1'];
            $values = [];
            $visitor = (int)($filters['fangke'] ?? 1);
            if ($visitor === 1 || $visitor === 2) {
                $conditions[] = 'is_new = %d';
                $values[] = $visitor === 1 ? 1 : 0;
            }
            foreach (['pinci', 'shendu'] as $column) {
                $range = (int)($filters[$column] ?? 1);
                if ($range >= 1 && $range <= 4) {
                    $conditions[] = "{$column} = %d";
                    $values[] = $range;
                } elseif ($range === 5 || $range === 6) {
                    $conditions[] = "{$column} BETWEEN %d AND %d";
                    array_push($values, ...($range === 5 ? [5, 10] : [11, 20]));
                } elseif ($range === 7) {
                    $conditions[] = "{$column} > 20";
                }
            }
            $duration = (int)($filters['shichang'] ?? 1);
            $endpoints = [1 => 30, 60, 90, 180, 300, 600];
            if ($duration >= 2 && $duration <= 7) {
                $conditions[] = 'shichang > %d';
                $values[] = $endpoints[$duration - 1];
            }
            if (isset($endpoints[$duration])) {
                $conditions[] = 'shichang <= %d';
                $values[] = $endpoints[$duration];
            }
            $date = sanitize_text_field(wp_unslash($filters['time'] ?? ''));
            if ($date) {
                $bounds = $this->liuliang_date_bounds($date);
                if ($bounds === false) {
                    return null;
                }
                $conditions[] = 'time >= %s AND time < %s';
                array_push($values, ...$bounds);
            }
            foreach (['rukou' => 'url', 'ip' => 'ip', 'session' => 'session'] as $filter => $column) {
                $value = sanitize_text_field(wp_unslash($filters[$filter] ?? ''));
                if ($value !== '') {
                    $conditions[] = "{$column} = %s";
                    $values[] = $value;
                }
            }
            $source = [1 => '直接访问', '付费访问', '外部链接', '自然流量', 'AI来源'][(int)($filters['source'] ?? 0)] ?? '';
            if ($source !== '') {
                $conditions[] = 'baiduseo_detail = %s';
                $values[] = $source;
            }
            $type = (int)($filters['type'] ?? 0);
            if ($type === 1 || $type === 2) {
                $conditions[] = 'type = %d';
                $values[] = $type;
            }
            return [" FROM {$table} WHERE " . implode(' AND ', $conditions), $values];
        }

        public function baiduseo_get_liuliang_list() {
            $this->check_permission('manage_options');
            global $wpdb;
            $table = $wpdb->prefix . 'baiduseo_liuliang';
            $filter = $this->liuliang_visitor_filter($table, $_POST);
            if ($filter === null) {
                wp_send_json(['code' => 0, 'msg' => '日期格式无效']);
            }
            [$where, $values] = $filter;
            $page = max(1, (int)($_POST['page'] ?? 1));
            $offset = min($page - 1, intdiv(PHP_INT_MAX, 50)) * 50;
            $page_sql = "SELECT visitor.* FROM {$table} visitor
                INNER JOIN (SELECT id {$where} ORDER BY id DESC LIMIT %d, 50) page_ids
                    ON page_ids.id = visitor.id
                ORDER BY visitor.id DESC";
            // phpcs:ignore WordPress.DB.PreparedSQL.NotPrepared,PluginCheck.Security.DirectDB.UnescapedDBParameter -- Filter values and offset are prepared below.
            $list = $wpdb->get_results($wpdb->prepare($page_sql, array_merge($values, [$offset])), ARRAY_A);
            if ($wpdb->last_error !== '') {
                wp_send_json(['code' => 0, 'msg' => '访客列表查询失败，请重试']);
            }
            if ($list) {
                $list = $this->liuliang_add_page_details($list, $table);
                if ($list === null) {
                    wp_send_json(['code' => 0, 'msg' => '访问详情查询失败，请重试']);
                }
            }
            $refresh_totals = ($_POST['refresh_totals'] ?? '') === '1';
            $statistics = $this->liuliang_statistics('SELECT id, is_new' . $where, $values, $refresh_totals);
            if ($statistics === null) {
                wp_send_json(['code' => 0, 'msg' => '访客统计查询失败，请重试']);
            }
            $count = $statistics['count'];
            unset($statistics['count']);
            wp_send_json([
                'code' => 1, 'data' => $list, 'count' => $count, 'pagesize' => 50,
                'total' => ceil($count / 50), 'diyu' => get_option('baiduseo_liuliang_diyu'), 'newold' => $statistics,
            ]);
        }

        private function liuliang_add_page_details($list, $table) {
            global $wpdb;
            $ids = array_column($list, 'id');
            $id_placeholders = implode(', ', array_fill(0, count($ids), '%d'));
            $previous_sql = "SELECT visitor.id AS visitor_id, (
                    SELECT earlier.time FROM {$table} earlier
                    WHERE earlier.status = 1
                        AND earlier.session = COALESCE(visitor.session, '')
                        AND earlier.id < visitor.id
                    ORDER BY earlier.id DESC
                    LIMIT 1
                ) AS time
                FROM {$table} visitor
                WHERE visitor.id IN ({$id_placeholders})";
            // phpcs:ignore WordPress.DB.PreparedSQL.NotPrepared,PluginCheck.Security.DirectDB.UnescapedDBParameter -- Placeholders are generated for page IDs.
            $previous_rows = $wpdb->get_results($wpdb->prepare($previous_sql, $ids), ARRAY_A);
            if ($wpdb->last_error !== '') {
                return null;
            }
            $previous_times = array_column($previous_rows, 'time', 'visitor_id');

            // On large IN lists, the optimizer can otherwise scan the entire table
            // when most rows have pid=0. Each visitor's path is sorted below.
            $path_index = baiduseo_traffic::has_indexes() ? ' FORCE INDEX (baiduseo_visit_pid)' : '';
            $paths_sql = "SELECT * FROM {$table}{$path_index} WHERE pid IN ({$id_placeholders})";
            // phpcs:ignore WordPress.DB.PreparedSQL.NotPrepared,PluginCheck.Security.DirectDB.UnescapedDBParameter -- Placeholders are generated for page IDs.
            $child_rows = $wpdb->get_results($wpdb->prepare($paths_sql, $ids), ARRAY_A);
            if ($wpdb->last_error !== '') {
                return null;
            }
            $children = [];
            foreach ($child_rows as $child) {
                $children[$child['pid']][$child['id']] = $child;
            }

            foreach ($list as &$row) {
                $id = $row['id'];
                $path = $children[$id] ?? [];
                $total_pages = count($path) + 1;
                $path[$id] = $row;
                ksort($path, SORT_NUMERIC);
                $duration = 0;
                foreach ($path as &$step) {
                    if (!$step['shichang']) {
                        $step['shichang'] = $step['updatetime']
                            ? strtotime($step['updatetime']) - strtotime($step['time'])
                            : 1;
                    }
                    $duration += $step['shichang'];
                    $step['time'] = $this->liuliang_beijing_time($step['time']);
                    $step['updatetime'] = $this->liuliang_beijing_time($step['updatetime']);
                    $step['opentime'] = substr($step['time'], 11, 8);
                }
                unset($step);

                $row['news'] = isset($previous_times[$id]) ? 1 : 0;
                if ($row['news']) {
                    $row['shang'] = $this->liuliang_beijing_time($previous_times[$id]);
                }
                $row['totalpage'] = $total_pages;
                $row['lujing'] = array_values($path);
                $row['end'] = end($path)['url'];
                $row['shichang'] = $row['shichang'] ?: $duration;
                $row['time'] = $this->liuliang_beijing_time($row['time']);
                $row['updatetime'] = $this->liuliang_beijing_time($row['updatetime']);
            }
            unset($row);
            return $list;
        }

        public function baiduseo_fix_ai_source(){
            $this->check_permission('manage_options');
            global $wpdb;

            $table = $wpdb->prefix . 'baiduseo_liuliang';
            $ai_sources = [
                'chatgpt.com',
                'chat.openai.com',
                'openai.com',
                'perplexity.ai',
                'pplx.ai',
                'claude.ai',
                'poe.com',
                'you.com',
                'gemini.google.com',
                'bard.google.com',
                'copilot.microsoft.com',
                'bing.com/chat',
                'metaso.cn',
                'kimi.moonshot.cn',
                'kimi.com',
                'doubao.com',
                'link.wttur.cn',
                'yuanbao.tencent.com',
                'ima.qq.com',
                'tongyi.aliyun.com',
                'qianwen.aliyun.com',
                'yiyan.baidu.com',
                'chat.baidu.com',
                'deepseek.com',
                'deepseek.ai',
                'chatglm.cn',
                'zhipuai.cn',
                'coze.cn',
                'grok.com',
                'x.ai'
            ];

            $like_sql = [];
            $like_args = [];
            foreach ($ai_sources as $source) {
                $like = '%' . $wpdb->esc_like($source) . '%';
                $like_sql[] = '(source LIKE %s OR url LIKE %s)';
                $like_args[] = $like;
                $like_args[] = $like;
            }

            if (empty($like_sql)) {
                echo wp_json_encode(['code'=>1,'count'=>0,'msg'=>'没有可修正的数据']);exit;
            }

            $source_where = '(' . implode(' OR ', $like_sql) . ')';
            $detail_where = "(baiduseo_detail IS NULL OR baiduseo_detail = '' OR baiduseo_detail = '直接访问' OR baiduseo_detail = '外部链接')";
            $child_source_where = str_replace(['source LIKE', 'url LIKE'], ['child.source LIKE', 'child.url LIKE'], $source_where);
            $child_detail_where = str_replace('baiduseo_detail', 'child.baiduseo_detail', $detail_where);

            $child_sql = "
                UPDATE {$table} child
                INNER JOIN {$table} parent ON child.pid = parent.id
                SET parent.baiduseo_detail = 'AI来源'
                WHERE child.pid > 0
                AND (parent.baiduseo_detail IS NULL OR parent.baiduseo_detail = '' OR parent.baiduseo_detail = '直接访问' OR parent.baiduseo_detail = '外部链接')
                AND (child.baiduseo_detail = 'AI来源' OR ({$child_detail_where} AND {$child_source_where}))
            ";
            // phpcs:ignore WordPress.DB.PreparedSQL.NotPrepared,PluginCheck.Security.DirectDB.UnescapedDBParameter -- SQL is built from a hard-coded AI source list; LIKE values are prepared below.
            $parent_count = (int)$wpdb->query($wpdb->prepare($child_sql, $like_args));

            $row_sql = "
                UPDATE {$table}
                SET baiduseo_detail = 'AI来源'
                WHERE {$detail_where}
                AND {$source_where}
            ";
            // phpcs:ignore WordPress.DB.PreparedSQL.NotPrepared,PluginCheck.Security.DirectDB.UnescapedDBParameter -- SQL is built from a hard-coded AI source list; LIKE values are prepared below.
            $row_count = (int)$wpdb->query($wpdb->prepare($row_sql, $like_args));
            $total = $parent_count + $row_count;
            if ($total > 0) {
                self::invalidate_liuliang_statistics();
            }

            echo wp_json_encode(['code'=>1,'count'=>$total,'parent_count'=>$parent_count,'row_count'=>$row_count,'msg'=>'AI来源修正完成']);exit;
        }
        public function baiduseo_liuliang_export() {
            $this->check_permission('manage_options');
            global $wpdb;
            $table = $wpdb->prefix . 'baiduseo_liuliang';
            $filter = $this->liuliang_visitor_filter($table, $_POST);
            if ($filter === null) {
                wp_send_json(['code' => 0, 'msg' => '日期格式无效']);
            }
            [$where, $values] = $filter;
            try {
                $output = new SplTempFileObject(0);
            } catch (RuntimeException $error) {
                wp_send_json(['code' => 0, 'msg' => '无法生成访客报表，请重试']);
            }
            if ($wpdb->query('START TRANSACTION WITH CONSISTENT SNAPSHOT') === false) {
                wp_send_json(['code' => 0, 'msg' => '无法生成访客报表，请重试']);
            }
            try {
                $snapshot_sql = 'SELECT COUNT(*) AS total, MAX(id) AS last_id' . $where . ' AND id > %d';
                // phpcs:ignore WordPress.DB.PreparedSQL.NotPrepared,PluginCheck.Security.DirectDB.UnescapedDBParameter -- The WHERE clauses are fixed and all filter values are bound here.
                $snapshot = $wpdb->get_row($wpdb->prepare($snapshot_sql, array_merge($values, [0])), ARRAY_A);
                $written = $snapshot && $wpdb->last_error === ''
                    && $this->liuliang_write_csv($output, $table, $where, $values, $snapshot);
            } finally {
                $wpdb->query('ROLLBACK');
            }
            if (!$written) {
                wp_send_json(['code' => 0, 'msg' => '访客报表生成失败，请重试']);
            }
            $filename = rawurlencode('访客报表_' . current_time('Ymd_His') . '.csv');
            nocache_headers();
            header('Content-Type: text/csv; charset=UTF-8');
            header('Content-Length: ' . $output->ftell());
            header('Content-Disposition: attachment; filename="' . $filename . '"; filename*=UTF-8\'\'' . $filename);
            $output->rewind();
            $output->fpassthru();
            exit;
        }

        private function liuliang_write_csv($output, $table, $where, $values, $snapshot) {
            global $wpdb;
            $headers = ['序号','首次访问','最后访问','地域','首次访问来源','入口页面','访问IP','访问时长','访问页数','访客类型','访客识别码','上一次访问时间','本次来源','最后停留在','操作系统','语言环境','浏览器','访问频次','访问路径'];
            if ($output->fwrite("\xEF\xBB\xBF") !== 3 || $output->fputcsv($headers, ',', '"', '') === false) {
                return false;
            }
            $ordinal = (int)$snapshot['total'];
            $cursor = (int)$snapshot['last_id'];
            $comparison = '<=';
            if (baiduseo_traffic::has_indexes()) {
                // Keep the cursor inside the index range. A ref lookup on status alone
                // can reread all newer rows on every batch despite the cursor predicate.
                $where = str_replace("FROM {$table} WHERE", "FROM {$table} FORCE INDEX (baiduseo_visit_status_id) WHERE", $where);
            }
            while ($cursor > 0) {
                $batch_sql = 'SELECT *' . $where . " AND id {$comparison} %d ORDER BY id DESC LIMIT 200";
                // phpcs:ignore WordPress.DB.PreparedSQL.NotPrepared,PluginCheck.Security.DirectDB.UnescapedDBParameter -- Filter clauses and the cursor comparison use fixed SQL, with all values bound below.
                $rows = $wpdb->get_results($wpdb->prepare($batch_sql, array_merge($values, [$cursor])), ARRAY_A);
                if ($wpdb->last_error !== '') {
                    return false;
                }
                if (!$rows) {
                    break;
                }
                $cursor = (int)end($rows)['id'];
                $comparison = '<';
                $rows = $this->liuliang_add_page_details($rows, $table);
                if ($rows === null) {
                    return false;
                }
                foreach ($rows as $row) {
                    $path = $row['lujing'];
                    $last = end($path);
                    $source = $row['baiduseo_detail'] ?: '直接访问';
                    $seconds = (int)$row['shichang'];
                    $duration = $seconds >= 60 ? intdiv($seconds, 60) . "'" . ($seconds % 60 ? ($seconds % 60) . '"' : '') : $seconds . '"';
                    $fields = [
                        max(1, $ordinal--), $row['time'], count($path) > 1 ? $last['time'] : '',
                        $row['sheng'], $source, $row['url'], $row['ip'], $duration, $row['totalpage'],
                        (int)$row['is_new'] === 0 ? '新访客' : '旧访客', $row['session'], $row['shang'] ?? '',
                        $source, $row['end'], $row['pla'], $row['lan'], $row['liulanqi'], $row['pinci'],
                        implode(' -> ', array_filter(array_column($path, 'url'))),
                    ];
                    $fields = array_map(static function ($value) {
                        $value = (string)$value;
                        return preg_match('/^(?:[\x00-\x20]*[=+@-]|[\t\r\n])/', $value) ? "'" . $value : $value;
                    }, $fields);
                    if ($output->fputcsv($fields, ',', '"', '') === false) {
                        return false;
                    }
                }
            }
            return $ordinal === 0;
        }

        public static function invalidate_liuliang_statistics() {
            update_option('baiduseo_liuliang_stats_revision', wp_generate_uuid4(), false);
        }

        private function liuliang_statistics($visitor_sql, $values = [], $refresh = false) {
            global $wpdb;
            $revision = get_option('baiduseo_liuliang_stats_revision', '');
            $signature = hash('sha256', serialize([$visitor_sql, $values, $revision]));
            // Bound database-backed transients to 16 slots per site, even for many distinct filters.
            $cache_key = 'baiduseo_liuliang_stats_' . $signature[0];
            if (!$refresh) {
                $cached = get_transient($cache_key);
                if (is_array($cached) && $cached['signature'] === $signature) {
                    return $cached['statistics'];
                }
            }

            $table = $wpdb->prefix . 'baiduseo_liuliang';
            $sql = 'SELECT
                COUNT(*) AS visitor_count,
                COALESCE(SUM(CASE WHEN visitors.is_new=1 THEN 1 ELSE 0 END),0) AS data,
                COALESCE(SUM(CASE WHEN visitors.is_new=0 THEN 1 ELSE 0 END),0) AS data1,
                COALESCE(SUM(CASE WHEN visitors.is_new=1 THEN 1+COALESCE(pages.page_count,0) ELSE 0 END),0) AS data2,
                COALESCE(SUM(CASE WHEN visitors.is_new=0 THEN 1+COALESCE(pages.page_count,0) ELSE 0 END),0) AS data3
                FROM (' . $visitor_sql . ') visitors
                LEFT JOIN (SELECT pid,COUNT(*) AS page_count FROM ' . $table . ' WHERE pid>%d GROUP BY pid) pages
                ON pages.pid=visitors.id';
            // phpcs:ignore WordPress.DB.PreparedSQL.NotPrepared,PluginCheck.Security.DirectDB.UnescapedDBParameter -- Both callers build the visitor subquery from fixed clauses and bind the filter values here.
            $counts = $wpdb->get_row($wpdb->prepare($sql, array_merge($values, [0])), ARRAY_A);
            if ($counts === null || $wpdb->last_error !== '') {
                return null;
            }
            $statistics = [
                'count'=>(int)$counts['visitor_count'],
                'data'=>(int)($counts['data'] ?? 0),
                'data1'=>(int)($counts['data1'] ?? 0),
                'data2'=>(int)($counts['data2'] ?? 0),
                'data3'=>(int)($counts['data3'] ?? 0),
            ];
            set_transient($cache_key, ['signature'=>$signature,'statistics'=>$statistics], MINUTE_IN_SECONDS);
            return $statistics;
        }
        public function baiduseo_get_liuliang_sl(){
            $this->check_permission('manage_options');
            global $wpdb;
            $visitor_sql = 'select id, is_new from '.$wpdb->prefix.'baiduseo_liuliang where status=1';
            $bounds = [];
            if (!empty($_POST['time'])) {
                $bounds = $this->liuliang_date_bounds(sanitize_text_field(wp_unslash($_POST['time'])));
                if (!$bounds) {
                    wp_send_json(['code'=>0,'msg'=>'日期格式无效']);
                }
                $visitor_sql .= ' and time >= %s and time < %s';
            }
            $counts = $this->liuliang_statistics($visitor_sql, $bounds);
            if ($counts === null) {
                echo wp_json_encode(['code'=>0,'msg'=>'访客统计查询失败，请重试']);exit;
            }
            unset($counts['count']);
            echo wp_json_encode(array_merge(['code'=>1],$counts));exit;
        }
        public function baiduseo_get_liuliang_sf(){
           $this->check_permission('manage_options');
                global $wpdb;
                 $res = $wpdb->get_results('select *,count(id) as a from '.$wpdb->prefix . 'baiduseo_liuliang  group by url order by a desc limit 10',ARRAY_A);
                 $count = 0;
                 foreach($res as $key=>$val){
                    $count +=$val['a'];
                 }
                 
                  foreach($res as $key=>$val){
                    $res[$key]['zhanbi'] =round($val['a']*100/$count,2).'%';
                    $res[$key]['rank'] = $key+1;
                 }
                  echo wp_json_encode(['code'=>1,'data'=>$res]);exit;
           
        }
        public function baiduseo_get_liuliang_source(){
            $this->check_permission('manage_options');
                global $wpdb;
                 $res = $wpdb->get_results('select *,count(id) as a from '.$wpdb->prefix . 'baiduseo_liuliang group by source order by a desc limit 10',ARRAY_A);
                
                 $count = 0;
                 foreach($res as $key=>$val){
                    $count +=$val['a'];
                 }
                 
                  foreach($res as $key=>$val){
                    $res[$key]['zhanbi'] =round($val['a']*100/$count,2).'%';
                    $res[$key]['rank'] = $key+1;
                 }
                  echo wp_json_encode(['code'=>1,'data'=>$res]);exit;
           
        }
        public function baiduseo_get_liuliang_ip() {
            $this->liuliang_report('ip');
        }

        public function baiduseo_get_liuliang_uv() {
            $this->liuliang_report('shibie');
        }

        public function baiduseo_get_liuliang_pv() {
            $this->liuliang_report(null);
        }

        private function liuliang_report($distinct) {
            $this->check_permission('manage_options');
            $type = (int)($_POST['type'] ?? 1);
            $today = new DateTimeImmutable('today', new DateTimeZone('Asia/Shanghai'));

            switch ($type) {
                case 2:
                    $start = $today->modify('monday this week');
                    $period = 'week';
                    $step = '+1 day';
                    $labels = $distinct === 'shibie' ? ['周一', '周二', '周三', '周四', '周五', '周六', '周日'] : array_map('strval', range(1, 7));
                    $names = ['本周', '上周', '上上周'];
                    break;
                case 3:
                    $start = $today->modify('first day of this month');
                    $period = 'month';
                    $step = '+1 day';
                    $labels = array_map('strval', range(1, 31));
                    $names = ['本月', '上月', '上上月'];
                    break;
                default:
                    $start = $today;
                    $period = 'day';
                    $step = '+1 hour';
                    $labels = array_map(static function ($hour) {
                        return $hour . ':00';
                    }, range(0, 23));
                    $names = ['今天', '昨天', '前天'];
                    break;
            }

            $series = [];
            $totals = [];
            foreach ($names as $index => $name) {
                $period_start = $start->modify('-' . $index . ' ' . $period);
                $period_end = $period_start->modify('+1 ' . $period);
                $counts = $this->liuliang_buckets($period_start, $period_end, $step, count($labels), $distinct);
                if ($counts === null) {
                    wp_send_json(['code' => 0, 'msg' => '流量统计查询失败，请重试']);
                }
                $series[] = ['name' => $name, 'type' => 'line', 'smooth' => true, 'data' => $counts];
                if ($distinct === null) {
                    $totals[] = array_sum($counts);
                    continue;
                }
                global $wpdb;
                $table = $wpdb->prefix . 'baiduseo_liuliang';
                $bounds = $this->liuliang_time_bounds($period_start, $period_end);
                if ($distinct === 'ip') {
                    $total = $wpdb->get_var($wpdb->prepare(
                        "SELECT COUNT(DISTINCT ip) FROM {$table} WHERE time >= %s AND time < %s",
                        $bounds
                    ));
                } else {
                    $total = $wpdb->get_var($wpdb->prepare(
                        "SELECT COUNT(DISTINCT shibie) FROM {$table} WHERE time >= %s AND time < %s",
                        $bounds
                    ));
                }
                if ($total === null) {
                    wp_send_json(['code' => 0, 'msg' => '流量统计查询失败，请重试']);
                }
                $totals[] = (int)$total;
            }

            wp_send_json([
                'code' => 1,
                'data1' => ['series' => $series, 'xdata' => $labels],
                'data2' => $totals[0],
                'data3' => $totals[1],
                'data4' => $totals[2],
            ]);
        }

        private function liuliang_buckets($start, $end, $step, $size, $distinct) {
            global $wpdb;
            $table = $wpdb->prefix . 'baiduseo_liuliang';
            $counts = array_fill(0, $size, 0);
            $bucket_cases = [];
            $values = [];
            $boundary = $start;
            for ($index = 0; $index < $size && $boundary < $end; $index++) {
                $next = $boundary->modify($step);
                [, $bucket_end] = $this->liuliang_time_bounds($boundary, $next);
                $bucket_cases[] = 'WHEN time < %s THEN %d';
                $values[] = $bucket_end;
                $values[] = $index;
                $boundary = $next;
            }

            // Convert bucket boundaries in PHP so MySQL can use an index on the stored timestamp.
            $cases = implode(' ', $bucket_cases);
            $values = array_merge($values, $this->liuliang_time_bounds($start, $end));
            $aggregate = match ($distinct) {
                'ip' => 'COUNT(DISTINCT ip)',
                'shibie' => 'COUNT(DISTINCT shibie)',
                default => 'COUNT(*)',
            };
            $sql = "SELECT CASE {$cases} END AS bucket, {$aggregate} AS views
                FROM {$table} WHERE time >= %s AND time < %s GROUP BY bucket";
            // phpcs:ignore WordPress.DB.PreparedSQL.NotPrepared,PluginCheck.Security.DirectDB.UnescapedDBParameter -- Date boundaries and bucket numbers are bound below.
            $rows = $wpdb->get_results($wpdb->prepare($sql, $values), ARRAY_A);
            if ($wpdb->last_error !== '') {
                return null;
            }

            foreach ($rows as $row) {
                if ($row['bucket'] !== null) {
                    $counts[(int)$row['bucket']] = (int)$row['views'];
                }
            }
            return $counts;
        }

        public function baiduseo_get_liuliang(){
             $this->check_permission('manage_options');
                $baiduseo_wyc = get_option('baiduseo_liuliang');
                echo wp_json_encode(['code'=>1,'data'=>$baiduseo_wyc]);exit;
           
        }
        public function baiduseo_get_tongxun(){
            $this->check_permission('manage_options');
                $tongxun = baiduseo_common::baiduseo_tongxun();
                $siteurl = trim(get_option('siteurl'),'/');;
                echo wp_json_encode(['code'=>1,'data'=>['key'=>$tongxun,'url'=>$siteurl]]);exit;
            
        }
        public function baiduseo_get_titles(){
             $this->check_permission('manage_options');
                $blogname = get_option('blogname');
                $blogdescription = get_option('blogdescription');
                echo wp_json_encode(['code'=>1,'data'=>['title'=>$blogname,'futitle'=>$blogdescription]]);exit;
            
        }
        public function baiduseo_get_friends_tongji(){
            $this->check_permission('manage_options');
                 global $wpdb;
                $count = $wpdb->query("SELECT * FROM ".$wpdb->prefix ."wztkj_friends where status1=0 and status2=0 and status3=0 ",ARRAY_A);
                
                if((isset($data['kqtype']) && $data['kqtype']==2) && isset($data['link']) && $data['link']==1 ){
                      $count1 = $wpdb->query("SELECT * FROM ".$wpdb->prefix ."wztkj_friends  where status1=5 or (status1=0 and status2=0 and status3=0)",ARRAY_A);
                  
                 }else{
                      $count1 = $wpdb->query("SELECT * FROM ".$wpdb->prefix ."wztkj_friends  where status1=5 or (status1=0 and status2=0)",ARRAY_A);
                      
                 }
                $count2 = $wpdb->query("SELECT * FROM ".$wpdb->prefix ."wztkj_friends where status1=5",ARRAY_A);
                
                $baiduseo_hh_count = get_option('baiduseo_hh_count');   
                echo wp_json_encode(['code'=>1,'data'=>['shenhe'=>$count,'succ'=>$count1,'xianyou'=>isset($baiduseo_hh_count['hhcount'])?$baiduseo_hh_count['hhcount']:'--','shoudong'=>$count2,'qingqiu'=>isset($baiduseo_hh_count['count'])?$baiduseo_hh_count['count']:'--']]);exit;
            
           
        }
        public function baiduseo_get_friends_open(){
            $this->check_permission('manage_options');
                $str = '<?php if(class_exists("baiduseo_seo")){echo '.'baiduseo_seo::baiduseo_friends_hh("'.md5(baiduseo_common::baiduseo_url(0)).'");}?>';
                $str2 = '';
                echo wp_json_encode(['code'=>1,'data'=>['php'=>$str,'jianma'=>'[baiduseofriends]']]);exit;
           
        }
        public function baiduseo_get_friends_sz(){
            $this->check_permission('manage_options');
               $wztkj_linkhh = get_option('baiduseo_linkhh');
                echo wp_json_encode(['code'=>1,'data'=>$wztkj_linkhh]);exit;
           
        } 
        public function baiduseo_get_long(){
             global $wpdb;
           $this->check_permission('manage_options');
                $long = $wpdb->get_results('select * from  '.$wpdb->prefix.'baiduseo_long order by id desc',ARRAY_A);
                $jifen = baiduseo_kp::get_jifen();
                echo wp_json_encode(['code'=>1,'data'=>$long,'jifen'=>$jifen]);exit;
            
        }
        public function baiduseo_get_tag(){
            $this->check_permission('manage_options');
                $baiduseo_tag_manage = get_option('baiduseo_tag');
                
                if($baiduseo_tag_manage===false){
                    $baiduseo_tag_manage = [
                        'num'=>0,
                        'nlnum'=>0
                    ];
                }else{
                    if(isset($baiduseo_tag_manage['bqgl']) && is_string($baiduseo_tag_manage['bqgl'])){
                        $baiduseo_tag_manage['bqgl'] = explode(',',$baiduseo_tag_manage['bqgl']);
                    }
                }
                echo wp_json_encode(['code'=>1,'data'=>$baiduseo_tag_manage]);exit;
           
        }
        public function baiduseo_get_keywords(){
            $this->check_permission('manage_options');
                global $wpdb;
                 $keywords = $wpdb->get_results('select * from '.$wpdb->prefix . 'baiduseo_keywords',ARRAY_A);
                    foreach($keywords as $key=>$val){
                        if($val['prev']==50){
                            $keywords[$key]['prev'] = $val['prev'].'+';
                        }
                        if($val['prev']==0){
                            $keywords[$key]['prev'] = '--'; 
                        }
                        
                        if(!$val['title']){
                            $keywords[$key]['title']='未知';
                        }
                        if(!$val['time']){
                            $keywords[$key]['time']='--';
                        }
                    }
                echo wp_json_encode(['code'=>1,'data'=>$keywords]);exit;
           
        }
        public  function baiduseo_get_rank(){
           $this->check_permission('manage_options');
                $baiduseo_rank = get_option('baiduseo_rank');
                echo wp_json_encode(['code'=>1,'data'=>$baiduseo_rank]);exit;
            
        }
        public function baiduseo_get_quanzhong(){
            $this->check_permission('manage_options');
                $baiduseo_quanzhong = get_option('baiduseo_quanzhong');
                if(!isset($baiduseo_quanzhong['time']) || $baiduseo_quanzhong['time']<time()-24*3600){
                    $url = 'https://api.seoceo.cn/api/rank/quanzhong?url='.baiduseo_common::baiduseo_url(0);
                    $defaults = array(
                        'timeout' => 4000,
                        'redirection' => 4000,
                        'user-agent' => 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_12_4) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/57.0.2987.133 Safari/537.36',
                        'sslverify' => FALSE,
                    );
                    $result = wp_remote_get($url,$defaults);
                    if(!is_wp_error($result)){
                        $result = wp_remote_retrieve_body($result);
                        $content = json_decode($result,true);
                        if($content){
                            $content = $content[0];
                            $content['url'] = esc_url(baiduseo_common::baiduseo_url(1));
                            echo wp_json_encode(['code'=>1,'data'=>$content]);exit;
                        }else{
                            echo wp_json_encode(['code'=>0]);exit;
                        }
                    }else{
                        echo wp_json_encode(['code'=>0]);exit;
                    }
                }else{
                    echo wp_json_encode(['code'=>1,'data'=>$baiduseo_quanzhong]);exit;
                }
           
        }
        public  function baiduseo_get_youhua(){
            $this->check_permission('manage_options');
                $baidu = get_option('baiduseo_youhua');;
               
                echo wp_json_encode(['code'=>1,'data'=>$baidu]);exit;
            
        }
        public function baiduseo_get_bingpe(){
            $this->check_permission('manage_options');
                $baiduseo_cron = new baiduseo_cron();
                $baidu = get_option('baiduseo_zz');
                $num =  $baiduseo_cron->baiduseo_quota($baidu['bing_key']);
                echo wp_json_encode(['code'=>1,'data'=>$num]);exit;
            
        }
        public function baiduseo_get_bdpe(){
            $this->check_permission('manage_options');
                $urls[] = get_option('home');
                baiduseo_zz::bdts($urls,0,0);
                
                $baiduseo_zz_record = get_option('baiduseo_zz_record');
                 echo wp_json_encode(['code'=>1,'data'=>$baiduseo_zz_record]);exit;
           
        }
        public function baiduseo_get_zz(){
            $this->check_permission('manage_options');
                
                $baidu = baiduseo_set::baiduseo_get_option(baiduseo_kp::baiduseo_wzt_log(),'baiduseo_zz');
                if(empty($baidu)){
                    $baidu = get_option('baiduseo_zz');
                    baiduseo_set::baiduseo_set_option(baiduseo_kp::baiduseo_wzt_log(),'baiduseo_zz',$baidu);
                }
                 echo wp_json_encode(['code'=>1,'data'=>$baidu]);exit;
           
        }
         public function baiduseo_get_post_type(){
           $this->check_permission('manage_options');
                $args = array(
                    'public' => true,
                );
                $post_types = get_post_types($args, 'objects'); // 获取公开文章类型对象
                
                // 先排除指定类型
                unset($post_types['attachment']);
                unset($post_types['elementor_library']);
                
                // 排除没有任何“无层级标签”（非层级分类法）的文章类型
                foreach ($post_types as $key => $post_type) {
                    $has_non_hierarchical = false;
                    
                    // 关键：用 get_object_taxonomies 获取该文章类型关联的所有分类法（对象形式）
                    $taxonomies = get_object_taxonomies($post_type->name, 'objects');
                    
                    // 遍历分类法，检查是否有非层级的（无层级标签）
                    foreach ($taxonomies as $taxonomy) {
                        // 确认分类法有效且为非层级（标签类）
                        if (is_object($taxonomy) && property_exists($taxonomy, 'hierarchical') && !$taxonomy->hierarchical) {
                            $has_non_hierarchical = true;
                            break;
                        }
                    }
                    
                    // 若无任何非层级分类法，则排除该文章类型
                    if (!$has_non_hierarchical) {
                        unset($post_types[$key]);
                    }
                }
                
                echo wp_json_encode(['code' => 1, 'post' => $post_types]);
                exit;
           
        }
        public function baiduseo_get_cate_type(){
           $this->check_permission('manage_options');
                $args       = array(
                    'public' => true,
                );
                $post_types = get_post_types( $args, 'objects' );
                unset( $post_types['attachment'] );
                unset( $post_types['elementor_library'] );
                $data = [];
                
                foreach($post_types as $key=>$val){
                    $data[] = get_object_taxonomies($val->name,'objects');
                    
                }
               
                 echo wp_json_encode(['code'=>1,'data'=>$data,'post'=>$post_types]);exit;
            
        }
        public function baiduseo_get_wyc(){
            $this->check_permission('manage_options');
                global $wpdb;
                $baiduseo_wyc = get_option('baiduseo_wyc');
                $baiduseo_wyc['jifen'] = baiduseo_kp::get_jifen();
                $baiduseo_wyc_xh = $wpdb->get_var(
                    'SELECT COUNT(*) FROM ' . $wpdb->prefix . 'baiduseo_kp_log WHERE type=1'
                );
                $baiduseo_wyc['xiaohao'] = $baiduseo_wyc_xh*0.28;
                 echo wp_json_encode(['code'=>1,'data'=>$baiduseo_wyc]);exit;
            
        }
         public function baiduseo_get_kp_jifen(){
            $this->check_permission('manage_options');
                global $wpdb;
                $baiduseo_wyc = [];
                $baiduseo_wyc['jifen'] = baiduseo_kp::get_jifen();
                
                 echo wp_json_encode(['code'=>1,'data'=>$baiduseo_wyc]);exit;
           
        }
        public function baiduseo_get_seojc_jifen(){
            $this->check_permission('manage_options');
                global $wpdb;
                $baiduseo_wyc = [];
                $baiduseo_wyc['jifen'] = baiduseo_kp::get_jifen();
                $baiduseo_wyc_xh = $wpdb->get_var(
                    'SELECT SUM(num) FROM ' . $wpdb->prefix . 'baiduseo_kp_log WHERE type=5'
                );
                $baiduseo_wyc['xiaohao'] = $baiduseo_wyc_xh === null ? 0 : abs($baiduseo_wyc_xh);
                 echo wp_json_encode(['code'=>1,'data'=>$baiduseo_wyc]);exit;
            
        }
        public function baiduseo_get_page_seo(){
            $this->check_permission('manage_options');
                $page=isset($_POST['page'])?(int)$_POST['page']:0;
                if($page && $page === (int)get_option('page_on_front')){
                    $baiduseo_page = get_option('seo_init');
                }else{
                    $baiduseo_page = get_post_meta( $page, 'baiduseo_page', true );
                }
                 echo wp_json_encode(['code'=>1,'data'=>$baiduseo_page]);exit;

        }
        public function baiduseo_get_cate_seo(){
            $this->check_permission('manage_options');
                $cate = isset($_POST['cate'])?(int)$_POST['cate']:0;
                $seo_init = get_option('baiduseo_cate_'.$cate);
                echo wp_json_encode(['code'=>1,'data'=>$seo_init]);exit;
            
        }
        private function baiduseo_get_geo_image($post_id){
            $image = get_the_post_thumbnail_url($post_id, 'full');
            return $image ? $image : '';
        }
        private function baiduseo_geo_default_form(){
            return [
                'pageType'=>'',
                'pageUrl'=>'',
                'seoTitle'=>'',
                'seoKeywords'=>'',
                'seoDesc'=>'',
                'shareImage'=>'',
                'shareImageId'=>'',
                'ogImage'=>'',
                'ogImageId'=>'',
                'twitterImage'=>'',
                'twitterImageId'=>'',
                'schemaType'=>'OrganizationWebSite',
                'companyName'=>'',
                'companyAddress'=>'',
                'phone'=>'',
                'email'=>'',
                'author'=>'',
                'published'=>'',
                'modified'=>'',
                'serviceName'=>'',
                'areaServed'=>'',
                'faqText'=>'',
                'customSchemaJson'=>'',
                'wechat'=>'',
                'weibo'=>'',
                'zhihu'=>'',
                'bili'=>'',
                'xurl'=>'',
                'linkedin'=>'',
                'facebook'=>'',
                'youtube'=>'',
                'baiduVerify'=>'',
                'bingVerify'=>'',
                'soVerify'=>'',
                'sogouVerify'=>'',
                'shenmaVerify'=>''
            ];
        }
        private function baiduseo_geo_source_form_keys(){
            return ['pageType','pageUrl','seoTitle','seoKeywords','seoDesc','shareImage','shareImageId','author','published','modified'];
        }
        private function baiduseo_geo_schema_source_form_map(){
            return [
                'title'=>'seoTitle',
                'desc'=>'seoDesc',
                'url'=>'pageUrl',
                'image'=>'shareImage',
                'author'=>'author',
                'published'=>'published',
                'modified'=>'modified'
            ];
        }
        private function baiduseo_geo_filter_saved_form($form){
            if(!is_array($form)) return [];
            return $form;
        }
        private function baiduseo_geo_apply_manual_source_form($form, $saved_form, $schema_source){
            if(!is_array($schema_source)) return $form;
            foreach($this->baiduseo_geo_schema_source_form_map() as $source_key=>$form_key){
                if(isset($schema_source[$source_key]) && $schema_source[$source_key] === 'manual'){
                    $form[$form_key] = isset($saved_form[$form_key]) ? $saved_form[$form_key] : '';
                    if($source_key === 'image'){
                        $form['shareImageId'] = isset($saved_form['shareImageId']) ? $saved_form['shareImageId'] : '';
                    }
                }
            }
            return $form;
        }
        private function baiduseo_geo_verify_content($value){
            $value = trim((string)$value);
            if($value === '') return '';
            $value = sanitize_text_field(html_entity_decode($value, ENT_QUOTES, get_bloginfo('charset')));
            if($value === '' || strlen($value) > 256) return '';
            if(!preg_match('/^[A-Za-z0-9._:-]+$/', $value)) return '';
            return $value;
        }
        private function baiduseo_geo_webmaster_verify_form(){
            $baiduseo_zz = baiduseo_set::baiduseo_get_option(baiduseo_kp::baiduseo_wzt_log(), 'baiduseo_zz');
            if(empty($baiduseo_zz)) $baiduseo_zz = get_option('baiduseo_zz');
            if(!is_array($baiduseo_zz)) return [];
            $form = [];
            $zz_link = isset($baiduseo_zz['zz_link']) ? trim((string)$baiduseo_zz['zz_link']) : '';
            $baidu_token = '';
            if($zz_link !== ''){
                $query = wp_parse_url(str_replace('&#038;', '&', $zz_link), PHP_URL_QUERY);
                if($query){
                    parse_str($query, $params);
                    $baidu_token = isset($params['token']) ? $this->baiduseo_geo_verify_content($params['token']) : '';
                }
            }
            $form['baiduVerify'] = $baidu_token;
            $form['bingVerify'] = isset($baiduseo_zz['bing_key']) ? $this->baiduseo_geo_verify_content($baiduseo_zz['bing_key']) : '';
            return $form;
        }
        private function baiduseo_geo_home_form(){
            $seo = get_option('seo_init');
            $front_page_id = (int)get_option('page_on_front');
            $title = get_bloginfo('name');
            $keywords = is_array($seo) && isset($seo['keywords']) ? $seo['keywords'] : '';
            $description = is_array($seo) && isset($seo['description']) ? $seo['description'] : '';
            $image = '';
            $author = '';
            $published = '';
            $modified = '';
            if($front_page_id){
                $front_page = get_post($front_page_id);
                if($front_page && $front_page->post_type === 'page'){
                    $title = get_post_field('post_title', $front_page_id, 'raw');
                    $image = $this->baiduseo_get_geo_image($front_page_id);
                    $author = get_the_author_meta('display_name', $front_page->post_author);
                    $published = get_the_date('c', $front_page_id);
                    $modified = get_the_modified_date('c', $front_page_id);
                }
            }
            if(!$image){
                $custom_logo_id = get_theme_mod('custom_logo');
                if($custom_logo_id){
                    $image = wp_get_attachment_image_url($custom_logo_id, 'full');
                }
            }
            return [
                'pageType'=>'website',
                'pageUrl'=>home_url('/'),
                'seoTitle'=>$title ? $title : '',
                'seoKeywords'=>$keywords ? $keywords : '',
                'seoDesc'=>$description ? $description : '',
                'shareImage'=>$image ? $image : '',
                'author'=>$author ? $author : '',
                'published'=>$published ? $published : '',
                'modified'=>$modified ? $modified : ''
            ];
        }
        private function baiduseo_geo_category_form($id){
            $term = $id ? get_term($id) : false;
            if(!$term || is_wp_error($term)){
                return [];
            }
            $seo = get_option('baiduseo_cate_'.$id);
            $keywords = is_array($seo) && isset($seo['keywords']) ? $seo['keywords'] : '';
            $description = is_array($seo) && isset($seo['description']) ? $seo['description'] : '';
            if(!$description){
                $description = term_description($id);
                $description = $description ? wp_strip_all_tags($description) : '';
            }
            return [
                'pageType'=>'category',
                'pageUrl'=>get_term_link($term),
                'seoTitle'=>$term->name,
                'seoKeywords'=>$keywords ? $keywords : '',
                'seoDesc'=>$description ? $description : '',
                'shareImage'=>'',
                'author'=>'',
                'published'=>'',
                'modified'=>''
            ];
        }
        private function baiduseo_geo_page_form($id){
            $post = $id ? get_post($id) : false;
            if(!$post || $post->post_type !== 'page'){
                return [];
            }
            $seo = get_post_meta($id, 'baiduseo_page', true);
            $keywords = is_array($seo) && isset($seo['keywords']) ? $seo['keywords'] : '';
            $description = is_array($seo) && isset($seo['description']) ? $seo['description'] : '';
            if(!$description && $post->post_excerpt){
                $description = wp_strip_all_tags($post->post_excerpt);
            }
            return [
                'pageType'=>'page',
                'pageUrl'=>get_permalink($id),
                'seoTitle'=>get_post_field('post_title', $id, 'raw'),
                'seoKeywords'=>$keywords ? $keywords : '',
                'seoDesc'=>$description ? $description : '',
                'shareImage'=>$this->baiduseo_get_geo_image($id),
                'author'=>get_the_author_meta('display_name', $post->post_author),
                'published'=>get_the_date('c', $id),
                'modified'=>get_the_modified_date('c', $id)
            ];
        }
        private function baiduseo_geo_apply_form($config, $target_form){
            $has_config = is_array($config);
            $config = is_array($config) ? $config : [];
            $saved_form = isset($config['form']) && is_array($config['form']) ? $config['form'] : [];
            $filtered_form = $this->baiduseo_geo_filter_saved_form($saved_form);
            $base_form = $has_config ? array_merge($target_form, $filtered_form) : $target_form;
            $config['form'] = array_merge($this->baiduseo_geo_default_form(), $base_form, $this->baiduseo_geo_webmaster_verify_form());
            return $config;
        }
        public function baiduseo_get_geo(){
            $this->check_permission('manage_options');
            $type = isset($_POST['type']) ? sanitize_text_field(wp_unslash($_POST['type'])) : 'home';
            $id = isset($_POST['id']) ? (int)$_POST['id'] : 0;
            $reload = isset($_POST['reload']) ? (int)$_POST['reload'] : 0;
            if($type === 'common'){
                echo wp_json_encode(['code'=>1,'data'=>baiduseo_common::baiduseo_geo_common_config()]);exit;
            }
            if($type === 'page' && $id && $id === (int)get_option('page_on_front')) $type = 'home';
            if($type === 'home'){
                $raw = get_option('baiduseo_geo_home');
                $data = $raw;
                $target_form = $this->baiduseo_geo_home_form();
            }elseif($type === 'category'){
                $term = $id ? get_term($id, 'category') : false;
                if(!$term || is_wp_error($term)){
                    echo wp_json_encode(['code'=>0,'msg'=>'请选择有效分类']);exit;
                }
                $raw = get_option('baiduseo_geo_cate_'.$id);
                $data = $raw;
                $target_form = $this->baiduseo_geo_category_form($id);
            }elseif($type === 'post_default'){
                $raw = $reload ? false : get_option('baiduseo_geo_posts');
                $data = baiduseo_common::baiduseo_geo_article_config($raw);
                $target_form = $data['form'];
            }elseif($type === 'post'){
                $post = $id ? get_post($id) : false;
                if(!$post || $post->post_type !== 'post' || in_array($post->post_status, ['trash','auto-draft'], true) || !current_user_can('edit_post',$id)){
                    echo wp_json_encode(['code'=>0,'msg'=>'请选择有编辑权限且不在回收站的文章']);exit;
                }
                $individual = get_post_meta($id,'baiduseo_geo_post',true);
                $has_override = is_array($individual) && !empty($individual);
                $defaults = get_option('baiduseo_geo_posts');
                $has_defaults = is_array($defaults) && !empty($defaults);
                $raw = $has_override && !$reload ? $individual : $defaults;
                $base = $has_override && !$reload ? $individual : baiduseo_common::baiduseo_geo_article_config($defaults);
                $data = baiduseo_common::baiduseo_geo_article_config($base, $post);
                $data['articleHasOverride'] = $has_override;
                $data['articleHasDefaults'] = $has_defaults;
                $target_form = $data['form'];
            }elseif($type === 'page'){
                $post = $id ? get_post($id) : false;
                if(!$post || $post->post_type !== 'page' || !current_user_can('edit_post',$id)){
                    echo wp_json_encode(['code'=>0,'msg'=>'请选择有编辑权限的页面']);exit;
                }
                $raw = get_post_meta($id,'baiduseo_geo_page',true);
                $data = $raw;
                $target_form = $this->baiduseo_geo_page_form($id);
            }else{
                echo wp_json_encode(['code'=>0,'msg'=>'类型错误']);exit;
            }
            if($reload && $type !== 'post' && $type !== 'post_default') $raw = $data = false;
            $uses_common = baiduseo_common::baiduseo_geo_uses_common($raw);
            $data = $this->baiduseo_geo_apply_form($data, $target_form);
            $data = baiduseo_common::baiduseo_geo_resolve_common($data, $uses_common);
            $data['usesCommon'] = $uses_common;
            if ($type === 'post' || $type === 'post_default') {
                $article_defaults = $type === 'post_default' ? $raw : get_option('baiduseo_geo_posts');
                $data['autoEnabled'] = is_array($article_defaults) && !empty($article_defaults['autoEnabled']);
            }
            if ($type === 'post' || $type === 'post_default') $data['articleListUrl'] = admin_url('edit.php?post_type=post');
            echo wp_json_encode(['code'=>1,'data'=>$data]);exit;
        }
        public function baiduseo_get_zhizhu_con(){
            $this->check_permission('manage_options');
                $baiduseo_zhizhu = baiduseo_set::baiduseo_get_option(baiduseo_kp::baiduseo_wzt_log(),'baiduseo_zhizhu');
                if(empty($baiduseo_zhizhu)){
                    $baiduseo_zhizhu = get_option('baiduseo_zhizhu');
                    baiduseo_set::baiduseo_set_option(baiduseo_kp::baiduseo_wzt_log(),'baiduseo_zhizhu',$baiduseo_zhizhu);
                }
                echo wp_json_encode(['code'=>1,'data'=>$baiduseo_zhizhu]);exit;
            
        }
        private function baiduseo_llms_post_entries($posts){
            $entries = [];
            foreach($posts as $post){
                $entries[] = [
                    'id'=>(int)$post->ID,
                    'title'=>get_the_title($post),
                    'url'=>get_permalink($post),
                    'desc'=>$this->baiduseo_llms_excerpt($post->post_excerpt),
                    'checked'=>false,
                ];
            }
            return $entries;
        }
        public function baiduseo_get_llms_posts(){
            $this->check_permission('manage_options');
            $page = isset($_POST['page']) ? max(1,(int)$_POST['page']) : 1;
            $search = isset($_POST['search']) ? sanitize_text_field(wp_unslash($_POST['search'])) : '';
            $category = isset($_POST['category']) ? absint($_POST['category']) : 0;
            $args = [
                'post_type'=>'post',
                'post_status'=>'publish',
                'has_password'=>false,
                'posts_per_page'=>20,
                'paged'=>$page,
                'no_found_rows'=>false,
                'ignore_sticky_posts'=>true,
                'orderby'=>['date'=>'DESC','ID'=>'DESC'],
                's'=>$search,
            ];
            if($category){
                $args['cat'] = $category;
            }
            $query = new WP_Query($args);
            if($page > 1 && !$query->posts){
                $args['paged'] = 1;
                $query = new WP_Query($args);
                $page = max(1,(int)$query->max_num_pages);
                if($page > 1){
                    $args['paged'] = $page;
                    $query = new WP_Query($args);
                }
            }
            echo wp_json_encode(['code'=>1,'data'=>[
                'items'=>$this->baiduseo_llms_post_entries($query->posts),
                'page'=>$page,
                'total'=>(int)$query->found_posts,
                'totalPages'=>max(1,(int)$query->max_num_pages),
                'hasMore'=>$page < (int)$query->max_num_pages,
            ]]);exit;
        }
        public function baiduseo_get_seo(){
            $this->check_permission('manage_options');
                $llms_mode = isset($_POST['llms_mode']) ? sanitize_text_field(wp_unslash($_POST['llms_mode'])) : '';
                if($llms_mode === 'reset'){
                    delete_option('seo_llms_builder');
                }
                
                $seo_init = get_option('seo_init');
                if(!is_array($seo_init)){
                    $seo_init = [];
                }
                $seo_301_404_url['url_404'] = get_option('seo_301_404_url');
                $seo_301_404_url['url_404']['url_404'] = $seo_301_404_url['url_404']['404_url'];
                $sitemap['sitemap'] = get_option('seo_baidu_sitemap');
                $seo_alt_auto['alt'] = get_option('seo_alt_auto');
                $rootbot['robots'] = get_option('seo_robots_sc');
                $llms['llms'] = get_option('seo_llms_txt');
                if(!is_array($llms['llms'])){
                    $llms['llms'] = [
                        'content'=>'',
                        'time'=>'',
                        'url'=>trim(get_option('home'),'/').'/llms.txt',
                        'open'=>1,
                    ];
                }
                $llms['llms']['open'] = isset($llms['llms']['open']) ? (int)$llms['llms']['open'] : 1;
                if($llms_mode === 'builder' || $llms_mode === 'reset'){
                    $llms['llms']['builder'] = $this->baiduseo_llms_builder();
                }
                $silian['silian'] = get_option('seo_baidu_silian');
                $blogname['biaoti'] = get_option('blogname');
                $blogdescription['fubiaoti'] = get_option('blogdescription');
                $data = array_merge($seo_init,$seo_301_404_url,$sitemap,$seo_alt_auto,$rootbot,$llms,$silian,$blogname,$blogdescription);
                echo wp_json_encode(['code'=>1,'data'=>$data]);exit;
            
        }
        public  function baiduseo_get_page(){
           $this->check_permission('manage_options');
                global $wpdb;
                $page = $wpdb->get_results('select ID,post_title from '.$wpdb->prefix . 'posts where post_status="publish" and post_type="page" order by ID desc ',ARRAY_A);
                echo wp_json_encode(['code'=>1,'data'=>$page]);exit;
            
        }
        public function baiduseo_get_cate(){
            $this->check_permission('manage_options');
                global $wpdb;
                $page = $wpdb->get_results('select a.term_id,a.name from '.$wpdb->prefix . 'terms as a join '.$wpdb->prefix . 'term_taxonomy as b on a .term_id=b.term_id where b.taxonomy NOT IN("post_tag","nav_menu","wp_theme","language","term_language","term_translations","protag","videotag","goodstag","apptag","booktag","sitetag") ',ARRAY_A);
                echo wp_json_encode(['code'=>1,'data'=>$page]);exit;
            
        }
        public function baiduseo_zhizhu_tubiao(){
            $this->check_permission('manage_options');
                if(isset($_POST['time']) && sanitize_text_field(wp_unslash($_POST['time']))){
                    $year = substr(sanitize_text_field(wp_unslash($_POST['time'])),0,4);
                    $month = substr(sanitize_text_field(wp_unslash($_POST['time'])),5,2);
                }else{
                    $year = '';
                    $month = '';
                }
                 baiduseo_zhizhu::baiduseo_zhizhu_tubiao($year,$month);
            
        }
        public function baiduseo_zhizhu_dangqian(){
            $this->check_permission('manage_options');
                baiduseo_zhizhu::baiduseo_zhizhu_dangqian();
            
        }
        public function zhigai_log(){
            $this->check_permission('manage_options');
                global $wpdb;
                $p1 = isset($_POST['pages'])?(int)$_POST['pages']:1;
                $start1 = ($p1-1)*20;
                $count = $wpdb->query('select * from '.$wpdb->prefix . 'baiduseo_kp_log where type=1  order by id desc ',ARRAY_A);
                $kp_log = $wpdb->get_results($wpdb->prepare('select * from '.$wpdb->prefix . 'baiduseo_kp_log where type=1 order by id desc limit %d ,20',$start1),ARRAY_A);
                foreach($kp_log as $key=>$val){
                    $kp_log[$key]['title'] = get_post($val['num'])->post_title;
                }
                echo wp_json_encode(['code'=>1,'msg'=>'','count'=>$count,'data'=>$kp_log,'pagesize'=>20,'total'=>ceil($count/20)]);exit;
           
        }


        public function yuanchuang() {
            $this->check_permission('manage_options');
            global $wpdb;
            $page = max(1, (int)($_POST['pages'] ?? 1));
            $offset = min($page - 1, intdiv(PHP_INT_MAX, 20)) * 20;
            $count = (int)$wpdb->get_var($wpdb->prepare(
                "SELECT COUNT(*) FROM {$wpdb->posts} p INNER JOIN {$wpdb->postmeta} m ON m.post_id = p.ID WHERE m.meta_key = %s",
                'baiduseo'
            ));
            $posts = $wpdb->get_results($wpdb->prepare(
                "SELECT p.ID, p.post_title, m.meta_value FROM {$wpdb->posts} p INNER JOIN {$wpdb->postmeta} m ON m.post_id = p.ID
                 WHERE m.meta_key = %s ORDER BY p.ID DESC LIMIT %d, 20",
                'baiduseo', $offset
            ), ARRAY_A);
            if ($posts === null || $wpdb->last_error !== '') {
                wp_send_json(['code' => 0, 'msg' => '原创检测记录加载失败']);
            }
            $sync_failed = (int)get_option('baiduseo_original_sync_error');
            $rows = [];
            foreach ($posts as $post) {
                $meta = maybe_unserialize($post['meta_value']);
                $meta = is_array($meta) ? $meta : [];
                $status = (int)($meta['status'] ?? 0);
                $waiting = baiduseo_original::waiting($meta);
                if ($status === 1) {
                    $label = $meta['addtime'] ?? '--';
                } elseif (!$waiting) {
                    $label = '等待超时，可重新检测';
                } elseif ($sync_failed && time() - $sync_failed < 86400) {
                    $label = '同步暂不可用，等待重试';
                } else {
                    $label = $status === 4 ? '提交结果待确认' : '检测中';
                }
                $originality = $meta['yc'] ?? null;
                $rewritten = '--';
                if ($originality === null) {
                    $score = $label;
                } elseif ((int)$originality === 101) {
                    $score = '内容超出';
                } elseif ((int)$originality === 102) {
                    $score = '无效内容';
                } elseif (!empty($meta['hyc'])) {
                    $score = $meta['hyc'] . '%';
                    $rewritten = (int)($meta['gx_status'] ?? 0) === 2 ? '智改失败' : $originality . '%';
                } else {
                    $score = $originality . '%';
                }
                $rows[] = [
                    'ID' => $post['ID'], 'link' => get_permalink($post['ID']),
                    'post_title' => $post['post_title'], 'num' => $meta['num'] ?? $label,
                    'tjtime' => $meta['tjtime'] ?? '', 'jifen' => $meta['kouchu'] ?? '0',
                    'yc' => $score, 'hyc' => $rewritten, 'time' => $label,
                    'content_edit' => $meta['content_edit'] ?? '<div style="padding:50px 0;text-align:center;">' . esc_html($label) . '</div>',
                ];
            }
            wp_send_json(['code' => 1, 'msg' => '', 'count' => $count, 'data' => $rows, 'pagesize' => 20]);
        }

        public function zhizhu(){
           $this->check_permission('manage_options');
                $pages = isset($_POST['pages'])?(int)$_POST['pages']:1;
                $sta = isset($_POST['start'])?sanitize_text_field(wp_unslash($_POST['start'])):'';
                $end = isset($_POST['end'])?sanitize_text_field(wp_unslash($_POST['end'])):"";
                $search = isset($_POST['search'])?sanitize_text_field(wp_unslash($_POST['search'])):'';
                $type = isset($_POST['type'])?sanitize_text_field(wp_unslash($_POST['type'])):0;
                $type2 = isset($_POST['type2'])?sanitize_text_field(wp_unslash($_POST['type2'])):0;
                $orders = isset($_POST['orders'])?sanitize_text_field(wp_unslash($_POST['orders'])):1;
                $data = baiduseo_zhizhu::baiduseo_zhizhu_data($pages,$sta,$end,$search,$type,$type2,$orders);
            
            
            
        }
        public function bbpt(){
            $this->check_permission('manage_options');
                global $wpdb;
                $p1 = isset($_POST['pages'])?(int)$_POST['pages']:1;
                $start1 = ($p1-1)*20;
                $count = $wpdb->query("SELECT * FROM ".$wpdb->prefix ."baiduseo_zz  where type=1 ",ARRAY_A);
                $post1 = $wpdb->get_results($wpdb->prepare("SELECT * FROM ".$wpdb->prefix ."baiduseo_zz  where type=1 order by id desc limit %d,20",$start1),ARRAY_A);
                $baiduseo_zz_record = get_option('baiduseo_zz_record');
                 if($baiduseo_zz_record===false){
                    $baiduseo_zz_record = [
                     'num'=>0,
                     'remind'=>0
                     ];
                 }else{
                     if(!isset($baiduseo_zz_record['num']) && is_array($baiduseo_zz_record)){
                         $baiduseo_zz_record['num'] =0;
                     }
                     if(!isset($baiduseo_zz_record['remind']) && is_array($baiduseo_zz_record)){
                         $baiduseo_zz_record['remind'] =0;
                     }
                 }
                echo wp_json_encode(['code'=>1,'msg'=>'','count'=>$count,'data'=>$post1,'pagesize'=>20,'leiji'=>$baiduseo_zz_record]);exit;
           
            
        }
        public function  baiduseo_get_google(){
           $this->check_permission('manage_options');
                global $wpdb;
                $p1 = isset($_POST['pages'])?(int)$_POST['pages']:1;
                $start1 = ($p1-1)*20;
                $count = $wpdb->query("SELECT * FROM ".$wpdb->prefix ."baiduseo_zz  where type=6 ",ARRAY_A);
                $post1 = $wpdb->get_results($wpdb->prepare("SELECT * FROM ".$wpdb->prefix ."baiduseo_zz  where type=6 order by id desc limit %d,20",$start1),ARRAY_A);
                 $baiduseo_google_record = get_option('baiduseo_google_record');
                 if($baiduseo_google_record===false){
                     $baiduseo_google_record = [
                         'num'=>0,
                         'remind'=>0
                         ];
                 }else{
                     if(!isset($baiduseo_google_record['num']) && is_array($baiduseo_google_record)){
                         $baiduseo_google_record['num'] =0;
                     }
                     if(!isset($baiduseo_google_record['remind']) && is_array($baiduseo_google_record)){
                         $baiduseo_google_record['remind'] =0;
                     }
                 }
                echo wp_json_encode(['code'=>1,'msg'=>'','count'=>$count,'data'=>$post1,'pagesize'=>20,'leiji'=>$baiduseo_google_record]);exit;
           
        }
        public function bbks(){
           $this->check_permission('manage_options');
                global $wpdb;
                $p1 = isset($_POST['pages'])?(int)$_POST['pages']:1;
                $start1 = ($p1-1)*20;
                $count = $wpdb->query("SELECT * FROM ".$wpdb->prefix ."baiduseo_zz  where type=2 ",ARRAY_A);
                $post1 = $wpdb->get_results($wpdb->prepare("SELECT * FROM ".$wpdb->prefix ."baiduseo_zz  where type=2 order by id desc limit %d,20",$start1),ARRAY_A);
                $baiduseo_day_record = get_option('baiduseo_day_record');
                if($baiduseo_day_record===false){
                    $baiduseo_day_record = [
                             'num'=>0,
                             'remind'=>0
                             ];
                }else{
                     if(!isset($baiduseo_day_record['num']) && is_array($baiduseo_day_record)){
                         $baiduseo_day_record['num'] =0;
                     }
                     if(!isset($baiduseo_day_record['remind']) && is_array($baiduseo_day_record)){
                         $baiduseo_day_record['remind'] =0;
                     }
                 }
                echo wp_json_encode(['code'=>1,'msg'=>'','count'=>$count,'data'=>$post1,'pagesize'=>20,'leiji'=>$baiduseo_day_record]);exit;
          
        }
        public function bing(){
           $this->check_permission('manage_options');
                global $wpdb;
                $p1 = isset($_POST['pages'])?(int)$_POST['pages']:1;
                $start1 = ($p1-1)*20;
                $count = $wpdb->query("SELECT * FROM ".$wpdb->prefix ."baiduseo_zz  where type=3 ",ARRAY_A);
                $post1 = $wpdb->get_results($wpdb->prepare("SELECT * FROM ".$wpdb->prefix ."baiduseo_zz  where type=3 order by id desc limit %d,20",$start1),ARRAY_A);
                $baiduseo_bing_record = get_option('baiduseo_bing_record');
                if($baiduseo_bing_record===false){
                    $baiduseo_bing_record = [
                         'num'=>0,
                         'remind'=>0
                    ];
                }else{
                     if(!isset($baiduseo_bing_record['num']) && is_array($baiduseo_bing_record)){
                         $baiduseo_bing_record['num'] =0;
                     }
                     if(!isset($baiduseo_bing_record['remind']) && is_array($baiduseo_bing_record)){
                         $baiduseo_bing_record['remind'] =0;
                     }
                 }
                echo wp_json_encode(['code'=>1,'msg'=>'','count'=>$count,'data'=>$post1,'pagesize'=>20,'leiji'=>$baiduseo_bing_record]);exit;
           
        }
        public function indexnow(){
            $this->check_permission('manage_options');
            global $wpdb;
            $p1 = isset($_POST['pages'])?(int)$_POST['pages']:1;
            $type = isset($_POST['type'])?(int)$_POST['type']:5;
            $start1 = ($p1-1)*20;
            $count = $wpdb->query($wpdb->prepare("SELECT * FROM ".$wpdb->prefix ."baiduseo_zz  where type=%d ",$type),ARRAY_A);
            $post1 = $wpdb->get_results($wpdb->prepare("SELECT * FROM ".$wpdb->prefix ."baiduseo_zz  where type=%d order by id desc limit %d,20",$type,$start1),ARRAY_A);
             $baiduseo_indexnow_record = get_option('baiduseo_indexnow_record');
             if($baiduseo_indexnow_record===false){
                $baiduseo_indexnow_record = [
                         'num'=>0,
                         'remind'=>0
                         ];
             }else{
                     if(!isset($baiduseo_indexnow_record['num']) && is_array($baiduseo_indexnow_record)){
                         $baiduseo_indexnow_record['num'] =0;
                     }
                     if(!isset($baiduseo_indexnow_record['remind']) && is_array($baiduseo_indexnow_record)){
                         $baiduseo_indexnow_record['remind'] =0;
                     }
                 }
            echo wp_json_encode(['code'=>1,'msg'=>'','count'=>$count,'data'=>$post1,'pagesize'=>20,'leiji'=>$baiduseo_indexnow_record]);exit;
           
        }
        public function shenma(){
            $this->check_permission('manage_options');
                 global $wpdb;
                $p1 = isset($_POST['pages'])?(int)$_POST['pages']:1;
                $start1 = ($p1-1)*20;
                $count = $wpdb->query("SELECT * FROM ".$wpdb->prefix ."baiduseo_zz  where type=4 ",ARRAY_A);
                $post1 = $wpdb->get_results($wpdb->prepare("SELECT * FROM ".$wpdb->prefix ."baiduseo_zz  where type=4 order by id desc limit %d,20",$start1),ARRAY_A);
                $baiduseo_sm_record = get_option('baiduseo_sm_record');
                 if($baiduseo_sm_record===false){
                $baiduseo_sm_record = [
                         'num'=>0,
                         'remind'=>0
                         ];
                 }else{
                     if(!isset($baiduseo_sm_record['num']) && is_array($baiduseo_sm_record)){
                         $baiduseo_sm_record['num'] =0;
                     }
                     if(!isset($baiduseo_sm_record['remind']) && is_array($baiduseo_sm_record)){
                         $baiduseo_sm_record['remind'] =0;
                     }
                 }
                echo wp_json_encode(['code'=>1,'msg'=>'','count'=>$count,'data'=>$post1,'pagesize'=>20,'leiji'=>$baiduseo_sm_record]);exit;
           
        }
        public function neilian(){
           $this->check_permission('manage_options');
                global $wpdb;
               
                if(isset($_POST['keywords'])){
                    $search = sanitize_text_field(wp_unslash($_POST['keywords']));
                    $post1 = $wpdb->get_results($wpdb->prepare("SELECT * FROM ".$wpdb->prefix ."baiduseo_neilian where keywords like %s order by id desc ",'%'.$search.'%'),ARRAY_A);
                    echo wp_json_encode(['code'=>1,'msg'=>'','count'=>$count,'data'=>$post1,'pagesize'=>20,]);exit; 
                }else{
                    $p1 = isset($_POST['pages'])?(int)$_POST['pages']:1;
                    $start1 = ($p1-1)*20;
                    $count = $wpdb->query("SELECT * FROM ".$wpdb->prefix ."baiduseo_neilian  ",ARRAY_A);
                    $post1 = $wpdb->get_results($wpdb->prepare("SELECT * FROM ".$wpdb->prefix ."baiduseo_neilian order by id desc limit %d,20",$start1),ARRAY_A);
                    echo wp_json_encode(['code'=>1,'msg'=>'','count'=>$count,'data'=>$post1,'pagesize'=>20,'total'=>ceil($count/20)]);exit;
                }
            
        }
        public function friends1(){
            $this->check_permission('manage_options');
                global $wpdb;
                $p1 = isset($_POST['pages'])?(int)$_POST['pages']:1;
                $start1 = ($p1-1)*30;
                $count = $wpdb->query("SELECT * FROM ".$wpdb->prefix ."wztkj_friends where status1=0 and status2=0 and status3=0 ",ARRAY_A);
                $post1 = $wpdb->get_results($wpdb->prepare("SELECT * FROM ".$wpdb->prefix ."wztkj_friends where status1=0 and status2=0 and status3=0 order by id desc limit %d,30",$start1),ARRAY_A);
                if(!empty($post1)){
                         $timezone_offet = 0;
                       
                        $end = time();
                        
                        foreach($post1 as $key=>$val){
                            
                            $sta =strtotime($val['time'])-$timezone_offet*3600;
                             $time = $end-$sta;
                              if( $time<3600){
                                 $post1[$key]['times'] =  '刚刚';
                            }else if($time<24*3600 && $time>=3600){
                                $post1[$key]['times'] =  floor($time/3600).'小时前';
                            }elseif($time>=24*3600 && $time<30*24*3600){
                                 $post1[$key]['times'] =   floor($time/3600/24).'天前';
                            }elseif($time>=30*24*3600 && $time<30*24*3600*12){
                                 $post1[$key]['times'] =  floor($time/3600/24/30).'月前';
                            }elseif($time>=30*24*3600*12 ){
                                 $post1[$key]['times'] =  floor($time/3600/24/30/12).'年前';
                            }
                           
                        }
                    }
                echo wp_json_encode(['code'=>1,'msg'=>'','count'=>$count,'data'=>$post1,'pagesize'=>30,'total'=>ceil($count/30)]);exit;
                
           
        }
        public function friends2(){
           $this->check_permission('manage_options');
                global $wpdb;
               
               
                    $p1 = isset($_POST['pages'])?(int)$_POST['pages']:1;
                    $start1 = ($p1-1)*30;
                   
                     $data = get_option('baiduseo_linkhh');
                    
                     if(isset($data['kqtype']) && $data['kqtype']==2 ){
                          $count = $wpdb->query("SELECT * FROM ".$wpdb->prefix ."wztkj_friends  where status1=5 or (status1=0 and status2=0 and status3=2)",ARRAY_A);
                        $post1 = $wpdb->get_results($wpdb->prepare("SELECT * FROM ".$wpdb->prefix ."wztkj_friends where status1=5 or (status1=0 and status2=0 and status3=2) order by id desc limit %d,30",$start1),ARRAY_A);
                     }else{
                          $count = $wpdb->query("SELECT * FROM ".$wpdb->prefix ."wztkj_friends  where status1=5 or (status1=0 and status2=0)",ARRAY_A);
                          $post1 = $wpdb->get_results($wpdb->prepare("SELECT * FROM ".$wpdb->prefix ."wztkj_friends where status1=5 or (status1=0 and status2=0) order by id desc limit %d,30",$start1),ARRAY_A);
                     }
                    if(!empty($post1)){
                         $timezone_offet = 0;
                       
                        $end = time();
                        
                        foreach($post1 as $key=>$val){
                            
                            $sta =strtotime($val['time'])-$timezone_offet*3600;
                             $time = $end-$sta;
                              if( $time<3600){
                                 $post1[$key]['times'] =  '刚刚';
                            }else if($time<24*3600 && $time>=3600){
                                $post1[$key]['times'] =  floor($time/3600).'小时前';
                            }elseif($time>=24*3600 && $time<30*24*3600){
                                 $post1[$key]['times'] =   floor($time/3600/24).'天前';
                            }elseif($time>=30*24*3600 && $time<30*24*3600*12){
                                 $post1[$key]['times'] =  floor($time/3600/24/30).'月前';
                            }elseif($time>=30*24*3600*12 ){
                                 $post1[$key]['times'] =  floor($time/3600/24/30/12).'年前';
                            }
                                    
                        }
                    }
                    echo wp_json_encode(['code'=>1,'msg'=>'','count'=>$count,'data'=>$post1,'pagesize'=>30,'total'=>ceil($count/30)]);exit;
                
           
        }
        public function friends3(){
            $this->check_permission('manage_options');
                global $wpdb;
                    $p1 = isset($_POST['pages'])?(int)$_POST['pages']:1;
                    $start1 = ($p1-1)*30;
                    
                    $data = get_option('baiduseo_linkhh');
                     if(isset($data['kqtype']) && $data['kqtype']==2 ){
                         $count = $wpdb->query("SELECT * FROM ".$wpdb->prefix ."wztkj_friends  where (status1!=5 and status1!=0) or status2!=0 or (status3!=2 and status1=0 and status2=0) ",ARRAY_A);
                         $post1 = $wpdb->get_results($wpdb->prepare("SELECT * FROM ".$wpdb->prefix ."wztkj_friends where (status1!=5 and status1!=0) or status2!=0 or (status3!=2 and status1=0 and status2=0)   order by id desc limit %d,30",$start1),ARRAY_A);
                     }else{
                        
                         $count = $wpdb->query("SELECT * FROM ".$wpdb->prefix ."wztkj_friends where (status1!=5 and status1!=0) or status2!=0  ",ARRAY_A);
                         $post1 = $wpdb->get_results($wpdb->prepare("SELECT * FROM ".$wpdb->prefix ."wztkj_friends where (status1!=5 and status1!=0) or status2!=0   order by id desc limit %d,30",$start1),ARRAY_A);
                     }
                     $data = get_option('baiduseo_linkhh');
                    if(!empty($post1)){
                         $timezone_offet = 0;
                       
                        $end = time();
                        
                        foreach($post1 as $key=>$val){
                            
                            $sta =strtotime($val['time'])-$timezone_offet*3600;
                             $time = $end-$sta;
                              if( $time<3600){
                                 $post1[$key]['times'] =  '刚刚';
                            }else if($time<24*3600 && $time>=3600){
                                $post1[$key]['times'] =  floor($time/3600).'小时前';
                            }elseif($time>=24*3600 && $time<30*24*3600){
                                 $post1[$key]['times'] =   floor($time/3600/24).'天前';
                            }elseif($time>=30*24*3600 && $time<30*24*3600*12){
                                 $post1[$key]['times'] =  floor($time/3600/24/30).'月前';
                            }elseif($time>=30*24*3600*12 ){
                                 $post1[$key]['times'] =  floor($time/3600/24/30/12).'年前';
                            }
                            
                       
                           
                        }
                    }
                    echo wp_json_encode(['code'=>1,'msg'=>'','count'=>$count,'data'=>$post1,'pagesize'=>30,'total'=>ceil($count/30)]);exit;
                
          
        }
    }

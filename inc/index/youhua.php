<?php
if(!defined('ABSPATH'))exit;
class baiduseo_youhua{
    public function init(){
        $baiduseo_youhua = get_option('baiduseo_youhua', []);
        if (empty($baiduseo_youhua)) return;
        $function_map = [
            'thumb'      => 'baiduseo_thumb',
            'head_dy'    => 'baiduseo_head_dy',
            'xml_rpc'    => 'baiduseo_xml_rpc',
            'feed'       => 'baiduseo_feed',
            'gravatar'   => 'baiduseo_gravatar',
            'lan'        => 'baiduseo_lan',
            'wp_json'    => 'baiduseo_wp_json',
            'art_cron'   => 'baiduseo_art_cron', 
        ];
    
       
        foreach ($function_map as $option_key => $method_name) {
            if (isset($baiduseo_youhua[$option_key]) && $baiduseo_youhua[$option_key]) {
                $this->$method_name(); 
            }
        }
    }
    public function init_category(){
        $settings = get_option('baiduseo_youhua', []);
        $is_ajax = function_exists('wp_doing_ajax')
            ? wp_doing_ajax()
            : (defined('DOING_AJAX') && DOING_AJAX);
        if (!$is_ajax && get_option('baiduseo_category_flush_pending', 0)) {
            add_action('wp_loaded', [$this, 'baiduseo_maybe_refresh_rules'], 99);
        }
        if (empty($settings['category'])) return;
        if ($is_ajax) {
            add_action('created_category', [$this, 'baiduseo_refresh_rules']);
            add_action('delete_category', [$this, 'baiduseo_refresh_rules']);
            add_action('edited_category', [$this, 'baiduseo_refresh_rules']);
            return;
        }
        $this->baiduseo_category();
    }
    public function baiduseo_bootstrap() {
            
    	if(!wp_next_scheduled( 'baiduseo_art_cron' )){
            wp_schedule_event( time(), 'baiduseo_every_five_minute', 'baiduseo_art_cron' );
        }
        
    }
    public function baiduseo_cronexec() {
    	global $wpdb;
    	$scheduled_ids = $wpdb->get_col(
    		$wpdb->prepare(
    			"SELECT ID FROM {$wpdb->posts} WHERE post_date <= %s AND post_status = 'future' LIMIT %d",
    			current_time( 'mysql', 0 ),
    			20
    		)
    	);
    	
    	if ( ! count( $scheduled_ids ) ) {
    		return;
    	}
    
    	array_map( 'wp_publish_post', $scheduled_ids );
    }
    public function baiduseo_art_cron(){
        add_action( 'plugins_loaded', [$this,'baiduseo_bootstrap'] );
        add_action( 'baiduseo_art_cron',[$this,'baiduseo_cronexec'] );
        
        
        
    }
    public function  baiduseo_wp_json(){
        add_filter('rest_pre_dispatch', [$this,'baiduseo_restrict_rest_api_to_same_origin'], 10, 3);
        if(isset($_SERVER['REQUEST_URI']) && is_string($_SERVER['REQUEST_URI']) &&  strpos(sanitize_text_field( wp_unslash( $_SERVER['REQUEST_URI'] ) ), 'wp-sitemap-users') !== false){
                status_header(404);
            header('Content-Type: application/xml; charset=' . esc_attr(get_bloginfo('charset')));
            echo '<?xml version="1.0" encoding="' . esc_attr(get_bloginfo('charset')) . '"?>';
            echo '<error><message>Not Found</message></error>';
            exit;
        }
        add_filter('wp_sitemaps_add_provider', function ($provider, $name) {
            if ($name === 'users') {
                return false;
            }
            return $provider;
        }, 10, 2);

    }
    function baiduseo_remove_user_sitemap_from_index($entry, $provider) {
        // 检查当前条目是否为用户站点地图（匹配 "wp-sitemap-users-" 开头的URL）
        if ($provider === 'user' || $provider === 'users') {
            // 返回null表示从列表中移除该条目
            return false;
        }
        return $entry;
    }
    public function baiduseo_restrict_rest_api_to_same_origin($result, $wp_rest_server, $request ){
          // Check if it's a request to access users endpoint
        if (is_string($request->get_route()) &&  strpos( $request->get_route(), '/wp/v2/users' ) !== false ) {
            // Check if current user can edit users (typically administrators)
            if ( ! current_user_can( 'edit_users' ) ) {
                // Return a permission denied error
                 return '404 Forbidden';
                
            }
        }
        return $result;
    }
     public function baiduseo_thumb(){
        add_filter('pre_option_thumbnail_size_w',   '__return_zero');
        add_filter('pre_option_thumbnail_size_h',   '__return_zero');
        add_filter('pre_option_medium_size_w',      '__return_zero');
        add_filter('pre_option_medium_size_h',      '__return_zero');
        add_filter('pre_option_large_size_w',       '__return_zero');
        add_filter('pre_option_large_size_h',       '__return_zero');
    
        add_filter('intermediate_image_sizes_advanced', [$this,'disable_image_sizes']);

        
      
        add_filter('image_resize_dimensions', [$this,'disable_single_image_size'], 10, 6);
    }
    public  function disable_image_sizes($sizes) {
        unset($sizes['thumbnail']);
        unset($sizes['medium']);
        unset($sizes['large']);
        return $sizes;
    }
    //禁用特定图片尺寸生成
    public  function disable_single_image_size($size) {
        return false;
    }
    public function baiduseo_head_dy(){
        remove_action( 'wp_head', 'feed_links', 2 ); //移除feed
        remove_action( 'wp_head', 'feed_links_extra', 3 ); //移除feed
        remove_action( 'wp_head', 'rsd_link' ); //移除离线编辑器开放接口
        remove_action( 'wp_head', 'wlwmanifest_link' );  //移除离线编辑器开放接口
        remove_action( 'wp_head', 'index_rel_link' );//去除本页唯一链接信息
        remove_action('wp_head', 'parent_post_rel_link', 10, 0 );//清除前后文信息
        remove_action('wp_head', 'start_post_rel_link', 10, 0 );//清除前后文信息
        remove_action( 'wp_head', 'adjacent_posts_rel_link_wp_head', 10, 0 );
        remove_action( 'wp_head', 'locale_stylesheet' );
        // remove_action('publish_future_post','check_and_publish_future_post',10, 1 );
        remove_action( 'wp_head', 'noindex', 1 );
        remove_action( 'wp_head', 'wp_generator' ); //移除WordPress版本
        remove_action( 'wp_head', 'rel_canonical' );
        remove_action( 'wp_head', 'wp_shortlink_wp_head', 10, 0 );
        remove_action( 'template_redirect', 'wp_shortlink_header', 11, 0 );
    }
    public function baiduseo_xml_rpc(){
        add_filter( 'xmlrpc_methods', [$this,'baiduseo_remove_xmlrpc_pingback_ping'] );
        
    }
    public function baiduseo_remove_xmlrpc_pingback_ping( $methods ) {
        unset( $methods['pingback.ping'] );
        return $methods;
    }
    public function baiduseo_feed(){
        add_action('do_feed', [$this,'baiduseo_digwp_disable_feed'], 1);
        add_action('do_feed_rdf', [$this,'baiduseo_digwp_disable_feed'], 1);
        add_action('do_feed_rss', [$this,'baiduseo_digwp_disable_feed'], 1);
        add_action('do_feed_rss2', [$this,'baiduseo_digwp_disable_feed'], 1);
        add_action('do_feed_atom', [$this,'baiduseo_digwp_disable_feed'], 1);
    }
    public function baiduseo_digwp_disable_feed(){
        wp_die('<h1>Feed已经关闭, 请访问网站<a href="'.esc_url(get_bloginfo('url')).'">首页</a>!</h1>');
    }
    public function baiduseo_gravatar(){
        add_filter( 'get_avatar', function ($avatar) {
            return '';
        }, 10, 3 );
    }
    public function baiduseo_lan(){
        add_filter( 'locale', [$this,'baiduseo_language'] );
    }
    public function baiduseo_language($locale) {
        $locale = ( is_admin() ) ? $locale : 'en_US';
        return $locale;
    }
    public function baiduseo_category(){
        /* actions */
        add_action('created_category',  [$this,'baiduseo_refresh_rules']);
        add_action('delete_category',   [$this,'baiduseo_refresh_rules']);
        add_action('edited_category',   [$this,'baiduseo_refresh_rules']);
        add_action('init',              [$this,'baiduseo_permastruct']);
        
        /* filters */
        add_filter('category_rewrite_rules', [$this,'baiduseo_rewrite_rules']);
        add_filter('query_vars',             [$this,'baiduseo_query_vars']);    // Adds 'category_redirect' query variable
        add_filter('request',                [$this,'baiduseo_request']);
    }
    public function baiduseo_schedule_rules_refresh() {
        update_option('baiduseo_category_flush_pending', 1, false);
    }
    public function baiduseo_maybe_refresh_rules() {
        if (!get_option('baiduseo_category_flush_pending', 0)) return;

        flush_rewrite_rules(false);
        delete_option('baiduseo_category_flush_pending');
    }
    public function baiduseo_refresh_rules() {
        // Term management uses AJAX. Rebuild once on the next regular request so
        // the XML response can finish without rewrite generation during wp_die().
        $this->baiduseo_schedule_rules_refresh();
    }
    public function baiduseo_permastruct()
    {
        global $wp_rewrite;
        global $wp_version;
    
        if ( $wp_version >= 3.4 ) {
            $wp_rewrite->extra_permastructs['category']['struct'] = '%category%';
        } else {
            $wp_rewrite->extra_permastructs['category'][0] = '%category%';
        }
    }
    public function baiduseo_query_vars($public_query_vars) {
        $public_query_vars[] = 'category_redirect';
        return $public_query_vars;
    }
    function baiduseo_rewrite_rules($category_rewrite) {
        global $wp_rewrite;
        $category_rewrite=array();
    
        /* WPML is present: temporary disable terms_clauses filter to get all categories for rewrite */
        if ( class_exists( 'Sitepress' ) ) {
            global $sitepress;
            $terms_clauses_priority = has_filter('terms_clauses', array($sitepress, 'terms_clauses'));
            if ($terms_clauses_priority !== false) {
                remove_filter('terms_clauses', array($sitepress, 'terms_clauses'), $terms_clauses_priority);
            }
            try {
                $categories = get_categories(array('hide_empty' => false));
            } finally {
                if ($terms_clauses_priority !== false) {
                    add_filter('terms_clauses', array($sitepress, 'terms_clauses'), $terms_clauses_priority, 4);
                }
            }
        } else {
            $categories = get_categories( array( 'hide_empty' => false ) );
        }
        if (!is_array($categories)) return $category_rewrite;

        $pagination_base = preg_quote($wp_rewrite->pagination_base, '#');
        $feed_base = preg_quote($wp_rewrite->feed_base, '#');
        $feeds = is_array($wp_rewrite->feeds) ? $wp_rewrite->feeds : [];
        $feeds = array_map(function ($feed) {
            return preg_quote($feed, '#');
        }, $feeds);
        $feed_pattern = implode('|', $feeds);

        foreach( $categories as $category ) {
            $category_nicename = $this->baiduseo_category_path($category);
            if ($category_nicename === '') continue;
    
            $category_pattern = preg_quote($category_nicename, '#');
            if ($feed_pattern !== '') {
                $feed_prefix = $feed_base === '' ? '' : '(?:'.$feed_base.'/)?';
                $category_rewrite['('.$category_pattern.')/'.$feed_prefix.'('.$feed_pattern.')/?$'] = 'index.php?category_name=$matches[1]&feed=$matches[2]';
            }
            $category_rewrite['('.$category_pattern.')/embed/?$'] = 'index.php?category_name=$matches[1]&embed=true';
            $category_rewrite["({$category_pattern})/{$pagination_base}/?([0-9]{1,})/?$"] = 'index.php?category_name=$matches[1]&paged=$matches[2]';
            foreach ((array) $wp_rewrite->endpoints as $endpoint) {
                if (!is_array($endpoint) || count($endpoint) < 3 || !defined('EP_CATEGORIES') || !($endpoint[0] & EP_CATEGORIES)) continue;
                $endpoint_match = $endpoint[1] . '(/(.*))?/?$';
                $category_rewrite['('.$category_pattern.')/'.$endpoint_match] = 'index.php?category_name=$matches[1]&'.$endpoint[2].'=$matches[3]';
            }
            $category_rewrite['('.$category_pattern.')/?$'] = 'index.php?category_name=$matches[1]';
        }
    
        // Redirect support from Old Category Base
        $old_category_base = get_option( 'category_base' ) ? get_option( 'category_base' ) : 'category';
        $old_category_base = trim( $old_category_base, '/' );
        if ($old_category_base !== '' && $old_category_base !== '.') {
            $category_rewrite[preg_quote($old_category_base, '#').'/(.*)$'] = 'index.php?category_redirect=$matches[1]';
        }
        return $category_rewrite;
    }
    private function baiduseo_category_path($category) {
        if (!is_object($category) || empty($category->slug)) return '';

        $slugs = [];
        $taxonomy = get_taxonomy('category');
        $hierarchical = $taxonomy
            && is_array($taxonomy->rewrite)
            && !empty($taxonomy->rewrite['hierarchical']);
        $ancestors = $hierarchical
            ? array_reverse(get_ancestors((int) $category->term_id, 'category', 'taxonomy'))
            : [];
        foreach ($ancestors as $ancestor_id) {
            $ancestor = get_term($ancestor_id, 'category');
            if (!is_wp_error($ancestor) && $ancestor && !empty($ancestor->slug)) {
                $slugs[] = $ancestor->slug;
            }
        }
        $slugs[] = $category->slug;

        return implode('/', $slugs);
    }
    public function baiduseo_request($query_vars) {
        if( isset( $query_vars['category_redirect'] ) ) {
            $catlink = $this->baiduseo_category_redirect_url($query_vars['category_redirect']);
            if ($catlink && wp_safe_redirect($catlink, 301)) exit;

            unset($query_vars['category_redirect']);
            $query_vars['error'] = '404';
        }
        return $query_vars;
    }
    private function baiduseo_category_redirect_url($raw_target) {
        if (!is_string($raw_target)) return false;

        $target = rawurldecode(trim(wp_unslash($raw_target)));
        if ($target === '' || preg_match('/[\x00-\x1F\x7F\\\\]/', $target)) return false;
        if (strpos($target, '://') !== false || strpos($target, '//') === 0) return false;

        $segments = array_values(array_filter(explode('/', trim($target, '/')), 'strlen'));
        if (empty($segments)) return false;
        foreach ($segments as $segment) {
            if ($segment === '.' || $segment === '..' || strpos($segment, ':') !== false) return false;
        }

        global $wp_rewrite;
        $suffix_type = '';
        $suffix_value = '';
        $last = end($segments);
        $feeds = is_array($wp_rewrite->feeds) ? $wp_rewrite->feeds : ['feed', 'rdf', 'rss', 'rss2', 'atom'];

        if (in_array($last, $feeds, true)) {
            $suffix_type = 'feed';
            $suffix_value = $last;
            array_pop($segments);
            if (!empty($segments) && end($segments) === $wp_rewrite->feed_base) array_pop($segments);
        } elseif (count($segments) >= 3 && ctype_digit((string) $last)) {
            $pagination_index = count($segments) - 2;
            if ($segments[$pagination_index] === $wp_rewrite->pagination_base && (int) $last > 0) {
                $suffix_type = 'paged';
                $suffix_value = (int) $last;
                array_splice($segments, $pagination_index, 2);
            }
        } elseif ($last === 'embed') {
            $suffix_type = 'path';
            $suffix_value = array_pop($segments);
        }

        if (empty($segments)) return false;
        $category = get_category_by_path(implode('/', $segments), true);
        if (!$category || is_wp_error($category)) {
            $endpoint_result = $this->baiduseo_category_endpoint_target($segments);
            if (!$endpoint_result) return false;
            $category = $endpoint_result['category'];
            $suffix_type = 'path';
            $suffix_value = $endpoint_result['path'];
        }

        if ($suffix_type === 'feed') {
            return get_category_feed_link($category->term_id, $suffix_value);
        }

        $catlink = get_category_link($category->term_id);
        if (is_wp_error($catlink)) return false;
        if ($suffix_type === 'paged') {
            $page_path = $wp_rewrite->pagination_base . '/' . $suffix_value;
            return trailingslashit($catlink) . user_trailingslashit($page_path, 'paged');
        }
        if ($suffix_type === 'path') {
            return trailingslashit($catlink) . user_trailingslashit($suffix_value, 'category');
        }

        return $catlink;
    }
    private function baiduseo_category_endpoint_target($segments) {
        global $wp_rewrite;
        $segment_count = count($segments);
        if ($segment_count < 2) return false;

        foreach ((array) $wp_rewrite->endpoints as $endpoint) {
            if (!is_array($endpoint) || count($endpoint) < 2 || !defined('EP_CATEGORIES') || !($endpoint[0] & EP_CATEGORIES)) continue;
            $endpoint_pattern = '#^(?:' . str_replace('#', '\\#', $endpoint[1]) . ')$#';
            for ($index = $segment_count - 1; $index > 0; $index--) {
                if (!preg_match($endpoint_pattern, $segments[$index])) continue;
                $category = get_category_by_path(implode('/', array_slice($segments, 0, $index)), true);
                if ($category && !is_wp_error($category)) {
                    return [
                        'category' => $category,
                        'path' => implode('/', array_slice($segments, $index)),
                    ];
                }
            }
        }

        return false;
    }
    
    
}

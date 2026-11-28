<?php 
/*
Plugin Name: SEO合集(支持百度/Google/Bing/头条推送)
Description: 含百度站长、360站长、Bing站长、今日头条站长、神马站长、IndexNow、tag标签内链、友情链接、百度地图sitemap、Google地图、 谷歌地图、关键词排名查询监控、360站长JS自动推送、 文章原创率检测、文章伪原创、 网站蜘蛛、robots、图片alt标签、天级推送、category隐藏、死链查询、百度自动推送、批量提交URL到站长、百度收录查询、批量推送未收录、301/404等功能、AI文章助手、流量监控。
Version: 2.2.7
Requires PHP: 8.0
Author: 沃之涛科技
Author URI: https://www.seoceo.cn
License: GPLv3
License URI: https://www.gnu.org/licenses/gpl-3.0.html
*/
if(!defined('ABSPATH'))exit;
define('BAIDUSEO_VERSION','2.2.7');
define('BAIDUSEO_FILE',__FILE__);
define('BAIDUSEO_NAME',plugin_basename(__FILE__));

register_activation_hook(__FILE__, 'baiduseo_plugin_activate');
register_deactivation_hook(__FILE__, 'baiduseo_plugin_deactivate');

function baiduseo_for_each_site($network_wide, $callback) {
    if (!is_multisite() || !$network_wide) {
        call_user_func($callback);
        return;
    }

    $offset = 0;
    do {
        $site_ids = get_sites(['fields' => 'ids', 'number' => 100, 'offset' => $offset]);
        foreach ($site_ids as $site_id) {
            switch_to_blog((int) $site_id);
            try {
                call_user_func($callback);
            } finally {
                restore_current_blog();
            }
        }
        $offset += count($site_ids);
    } while (count($site_ids) === 100);
}

function baiduseo_plugin_activate($network_wide = false) {
    baiduseo_for_each_site($network_wide, function () {
        update_option('baiduseo_category_flush_pending', 1, false);
    });
}

function baiduseo_plugin_deactivate($network_wide = false) {
    baiduseo_for_each_site($network_wide, function () {
        delete_option('baiduseo_category_flush_pending');
        foreach (array_keys(baiduseo_cron::TASKS) as $hook) {
            wp_clear_scheduled_hook($hook);
        }
        flush_rewrite_rules(true);
    });
}

spl_autoload_register('baiduseo_autoload');
function baiduseo_autoload($class) {
    $prefix = 'baiduseo_';

    if (strpos($class, $prefix) !== 0) {
        return;
    }
    $class_map = [
        'common'         => 'inc/common/index.php',
        'cron'           => 'inc/admin/cron.php',
        'traffic'        => 'inc/admin/traffic.php',
        'original'       => 'inc/admin/original.php',
        'cron_tongbu'    => 'inc/admin/cron_tongbu.php',
        'cron_ts'        => 'inc/admin/cron_ts.php',
        'cron_zhizhu'    => 'inc/admin/cron_zhizhu.php',
        'post'           => 'inc/admin/post.php',
        'get'            => 'inc/admin/get.php',
        'llms_export'    => 'inc/admin/llms_export.php',
        'kp'             => 'inc/admin/kp.php',
        'seo'            => 'inc/admin/seo.php',
        'tag'            => 'inc/admin/tag.php',
        'zhizhu'         => 'inc/admin/zhizhu.php',
        'zz'             => 'inc/admin/zz.php',
        'youhua'         => 'inc/index/youhua.php',
        'media_cleanup'  => 'inc/index/media-cleanup.php',
        'set'            => 'inc/admin/set.php',
        
    ];
    
    $class_name = substr($class, strlen($prefix));

    // 检查映射数组中是否存在该类
    if (isset($class_map[$class_name])) {
        $file = plugin_dir_path(BAIDUSEO_FILE) . $class_map[$class_name];
        if (file_exists($file)) {
            require_once $file;
        }
    }
}

add_action('plugins_loaded', 'baiduseo_init');
function baiduseo_init() {
    require_once plugin_dir_path(BAIDUSEO_FILE) . 'inc/custom-geo.php';
    (new baiduseo_custom_geo())->init();
    (new baiduseo_llms_export())->init();
    if (baiduseo_is_core_category_ajax_request()) {
        (new baiduseo_youhua())->init_category();
        return;
    }

    (new baiduseo_common())->init();
    (new baiduseo_kp())->init();
    // Bind callbacks on normal requests too, including manual cron runners.
    baiduseo_init_cron();
    // Register the five-minute maintenance hook on normal requests as well.
    // The callback only runs when WordPress executes the scheduled cron event.
    $baiduseo_cron_zhizhu = new baiduseo_cron_zhizhu();
    $baiduseo_cron_zhizhu->init();
    $baiduseo_youhua = new baiduseo_youhua();
    $baiduseo_youhua->init_category();
    (new baiduseo_media_cleanup())->init();
    if (is_admin()) {
        
        baiduseo_init_admin();
    } else {
        
        $baiduseo_youhua->init();
        
    }
    (new baiduseo_zhizhu())->init();

}

function baiduseo_is_core_category_ajax_request() {
    $is_ajax = function_exists('wp_doing_ajax')
        ? wp_doing_ajax()
        : (defined('DOING_AJAX') && DOING_AJAX);
    if (!$is_ajax || !isset($_REQUEST['action'], $_REQUEST['taxonomy'])) {
        return false;
    }

    $action = sanitize_key(wp_unslash($_REQUEST['action']));
    $taxonomy = sanitize_key(wp_unslash($_REQUEST['taxonomy']));
    return $taxonomy === 'category'
        && in_array($action, ['add-tag', 'inline-save-tax', 'delete-tag'], true);
}

function baiduseo_init_admin() {
    (new baiduseo_get())->init();
    (new baiduseo_post())->init();
    (new baiduseo_kp())->init();
    (new baiduseo_seo())->init();
    (new baiduseo_tag())->init();
    
    (new baiduseo_zz())->init();
}
function baiduseo_init_cron() {
    (new baiduseo_cron())->init();
    (new baiduseo_cron_tongbu())->init();
    (new baiduseo_cron_ts())->init();
}








	





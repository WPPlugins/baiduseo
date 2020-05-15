<?php  
/*
Plugin Name: 百度站长熊掌号SEO合集
Description: 合集含有百度站长、熊掌号、百度地图sitemap、robots、图片alt标签、天级推送、百度自动推送、批量提交URL到熊掌号、批量提交URL到站长、百度收录查询、批量推送未收录、301/404等功能。后续功能关键词排名、MIP等相关SEO功能逐步完善开发中。

Version: 0.0.2
Author: 沃之涛科技
Author URI: https://www.seohnzz.com
*/

// 声明全局变量$wpdb 和 数据表名常量
global $wpdb;
define('MY_NEW_TABLE', $wpdb->prefix . 'baidu_seo_day');
require plugin_dir_path( __FILE__ ) . 'function.php';//公用函数 
require plugin_dir_path( __FILE__ ) . 'post.php';//公用函数 
add_filter( 'plugin_action_links_seo/seo_title_baidu.php', 'baiduseo_plugin_action_links');
function baiduseo_plugin_action_links ( $links) {
    $links[] = '<a href="' . admin_url( 'admin.php?page=baiduseo' ) . '">设置</a>';
    return $links;
}

//seo首页
add_action( 'wp', 'baiduseo_mainpage' );
//js自动推送
add_filter('wp_footer','baiduseo_jszdts');
//加载layui
wp_enqueue_style( 'layui',  plugin_dir_url( __FILE__ ). 'layui/css/layui.css',false,'','all');
wp_enqueue_script( 'script', plugin_dir_url( __FILE__ ).'/layui/layui.js', '', '', false);
//添加菜单栏
add_action('admin_menu', 'baiduseo_addpages');
function baiduseo_addpages() {
	add_menu_page(__('seo合集','seo_title_baidu_html'), __('seo合集','seo_title_baidu_html'), 'manage_options', 'baiduseo', 'baiduseo_toplevelpage' );
	
	function baiduseo_toplevelpage() {
		global $wpdb;
		//初始化seo首页
		$seo = get_option('seo_init');
		if($seo){
			$seo = json_decode($seo,true);
		}else{
			$seo =['istrue'=>0,'keywords'=>'','description'=>''];
		}
		//初始化百度&熊掌号
		$seo_baidu_xzh = get_option('seo_baidu_xzh');
		if($seo_baidu_xzh){
			$seo_baidu_xzh = json_decode($seo_baidu_xzh,true);
		}else{
			$seo_baidu_xzh = ['appid'=>'','token'=>'','zz_url'=>'','tokens'=>'','js_zd'=>'','auto'=>0];
		}
		//初始化sitemap
		$sitemap = get_option('seo_baidu_sitemap');
		
		if($sitemap){
			$sitemap = json_decode($sitemap,true);
		}else{
			$sitemap = ['site_auto'=>0];
		}
		//初始化robot
		$robot = get_option('seo_robots_sc');
		if($robot){
			$robot = json_decode($robot,true);
		}else{
			$robot =[];
		}
		//初始化alt属性
		$alt = get_option('seo_alt_auto');
		// 初始化301和404
		$seo_301_404_url = get_option('seo_301_404_url');
		if($seo_301_404_url){
			$seo_301_404_url = json_decode($seo_301_404_url,true);
		}else{
			$seo_301_404_url = ['301_url'=>'','404_url'=>''];
		}
		//初始化批量提交数据
		$zhou_baidu = $wpdb->get_results('select * from '.$wpdb->prefix . 'baidu_seo_day where type=2',ARRAY_A);
    	$zhou_baidu = count($zhou_baidu);
    	$zz_baidu = $wpdb->get_results('select * from '.$wpdb->prefix . 'baidu_seo_day where type=3',ARRAY_A);
    	$zz_baidu = count($zz_baidu);
    	$xzh_yjts = get_option('seo_baidu_xzh_yjts');
	    $xzh_yjts = json_decode($xzh_yjts,true);
	    $xzh_yjts['time'] = isset($xzh_yjts['time'])?$xzh_yjts['time']:'暂未推送';
	    $xzh_yjts['xzh_tsts'] = isset($xzh_yjts['xzh_tsts'])?$xzh_yjts['xzh_tsts']:0;
    	$xzh_yjts['xzh_kts'] = isset($xzh_yjts['xzh_kts'])?$xzh_yjts['xzh_kts']:0;
    	$zz_yjts = get_option('seo_baidu_zz_yjts');
	    $zz_yjts = json_decode($zz_yjts,true);
	    $zz_yjts['time'] = isset($zz_yjts['time'])?$zz_yjts['time']:'暂未推送';
	    $zz_yjts['time'] = isset($zz_yjts['zz_tsts'])?$zz_yjts['zz_tsts']:0;
    	$zz_yjts['time'] = isset($zz_yjts['zz_kts'])?$zz_yjts['zz_kts']:'暂未推送';
		require plugin_dir_path( __FILE__ ) . 'seo_title_baidu_html.php';	   
	}
}

//文章列表添加天级提交
add_filter( 'manage_posts_columns', 'seo_mrtpcolumns' );
function seo_mrtpcolumns($aioseopc){
    $aioseopc['seotitle'] = '天级推送';
    return $aioseopc;
}
function  seo_ratingcolumncontent($column_name,$post_id){ 
    global $wpdb;

    $var = $wpdb -> get_var("SELECT id FROM ".$wpdb->prefix."baidu_seo_day where post_id={$post_id} and type=1");
    if($column_name=='seotitle'){
        if($var){
            echo '已提交';
        }else{
            echo '<a style="background:#009688;padding:5px 10px;color:#fff" href="admin.php?page=baiduseo&day=1&post_id='.$post_id.'">提交</a>';
        }

    } 
}
add_action('manage_posts_custom_column','seo_ratingcolumncontent',10,2);
if(isset($_GET['day']) && isset($_GET['post_id']) && ($_GET['day']==1)){
	$url = get_permalink($_GET['post_id']);
	$urls =explode(',',$url);
	$back = $_SERVER["HTTP_REFERER"];
	baiduseo_bddayts($urls,$_GET['post_id'],$back);
}

//301跳转
$seo_301_404_url = get_option('seo_301_404_url');
if($seo_301_404_url && (json_decode($seo_301_404_url,true)['301_url']==1)){
    $http_type = ((isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] == 'on') || (isset($_SERVER['HTTP_X_FORWARDED_PROTO']) && $_SERVER['HTTP_X_FORWARDED_PROTO'] == 'https')) ? 'https://' : 'http://';
    if(!strstr($_SERVER['SERVER_NAME'],'www')){
        if($_SERVER['SERVER_NAME']!='localhost'){
            header("location:".$http_type ."www.".$_SERVER['SERVER_NAME'].$_SERVER['REQUEST_URI']);exit;
        }
    }
}

//文章发布时调用
add_action('publish_post','baiduseo_articlepublish');

//插件激活时调用
register_activation_hook(__FILE__, 'baiduseo_pluginaction');





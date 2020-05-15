<?php  
/*
Plugin Name: seo合集
Description: SEO优化等功能
Version: 0.0.1

*/
/* 插件更新 */
require 'plugin-updates/plugin-update-checker.php';
$ExampleUpdateChecker = Puc_v4_Factory::buildUpdateChecker(
	'http://wp.seohnzz.com/files/info.json',
	__FILE__
);
// 声明全局变量$wpdb 和 数据表名常量
global $wpdb;

//站长推送
function baidu_zhanzhang_tuisong($urls,$type=0){
    global $wpdb;
    $baidu = get_option('seo_baidu_xzh');
    $baidu = json_decode($baidu,true);
    $api = "http://data.zz.baidu.com/urls?site={$baidu['zz_url']}&token={$baidu['tokens']}";
    $ch = curl_init();
    $options =  array(
        CURLOPT_URL => $api,
        CURLOPT_POST => true,
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_POSTFIELDS => implode("\n", $urls),
        CURLOPT_HTTPHEADER => array('Content-Type: text/plain'),
    );
    curl_setopt_array($ch, $options);
    $result = curl_exec($ch);
    $res = json_decode($result,true);
    if(isset($res['error'])){
        echo "<script>alert('推送失败，原因是{$res['message']}');</script>";
    }elseif(isset($res['success'])){
        if(isset($res['not_same_site'])){
            $not_same_site = implode('\n',$res['not_same_site']);
            echo "<script>alert('推送失败，原因是存在不是本站url:{$not_same_site}');</script>";
        }elseif(isset($res['not_valid'])){
            $not_valid = implode('\n',$res['not_valid']);
            echo "<script>alert('推送失败，原因是不合法的url:{$not_valid}');</script>";
        }else{
            foreach($urls as $key=>$val){
                $data_array=[
                    'time' => date('Y-m-d H:i:s',time()),
                    'post_id'=>0,
                    'link' => $val,
                    'type' =>3
                ];
                $wpdb->insert($wpdb->prefix."baidu_seo_day",$data_array);
            }
            if($type==1){
                $data['zz_tsts']=$res['success'];
                $data['zz_kts']=$res['remain'];
                $data['time']= date('Y/m/d H:i',time());
                $baidu = get_option('seo_baidu_zz_yjts');

                if($baidu){
                  update_option('seo_baidu_zz_yjts',json_encode($data));
                }else{
                  add_option('seo_baidu_zz_yjts',json_encode($data));
                }
            }
             echo "<script>alert('推送成功，推送了{$res['success']}条,剩余配额{$res['remain']}条');</script>";
        }
    }
}
$seo_301_404_url = get_option('seo_301_404_url');
if($seo_301_404_url && (json_decode($seo_301_404_url,true)['404_url']==1)){
    $http_type = ((isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] == 'on') || (isset($_SERVER['HTTP_X_FORWARDED_PROTO']) && $_SERVER['HTTP_X_FORWARDED_PROTO'] == 'https')) ? 'https://' : 'http://';
    if(!strstr($_SERVER['SERVER_NAME'],'www')){
        if($_SERVER['SERVER_NAME']!='localhost'){
            header("location:".$http_type ."www.".$_SERVER['SERVER_NAME'].$_SERVER['REQUEST_URI']);exit;
        }
    }
}

function seo_js_zdts(){

     $baidu = get_option('seo_baidu_xzh');
     $baidu = json_decode($baidu,true);
     $content ='';
     if(isset($baidu['js_zd'])){
        $content .= $baidu['js_zd'];
     }
     echo  $content;
}
add_filter('wp_footer','seo_js_zdts');
define('MY_NEW_TABLE', $wpdb->prefix . 'baidu_seo_day');
function  seo_article_publish($post_ID){
    global $wpdb;
    //周级推送
    $url = get_permalink($_GET['post_id']);
    $urls =explode(',',$url);
    baidu_zhou_tuisong($urls);
    // //站长自动推送
    baidu_zhanzhang_tuisong($urls);
    seo_sitemap_sc();
}
function  seo_sitemap_sc(){
    global $wpdb;
      //sitemap生成
    $sitemap = get_option('seo_baidu_sitemap');
    $sitemap = json_decode($sitemap,true);
    if(isset($sitemap['site_auto']) && ($sitemap['site_auto'][0]==1)){
        $data = [
            'site_auto'=>$sitemap['site_auto'],
            'sitemap_url'=>get_option('siteurl').'/sitemap.xml',
            'sitemap_htmlurl'=>get_option('siteurl').'/sitemap.html',
            'time'=>date('Y-m-d H:i:s')
        ];
        $article = $wpdb->get_results('select * from '.$wpdb->prefix . 'posts where post_status="publish" and post_type="post"',ARRAY_A);
        $xml = "<?xml version=\"1.0\" encoding=\"utf-8\"?>\n";
         $xml .= "<urlset>\n";
           $html = "<!DOCTYPE html>\n<html>\n<head>\n<meta charset='utf-8'>\n</head>\n<body>\n<ol>";
        foreach($article as $key=>$val){
            
            if(($key+1)==count($article)){
             
                $xml .= "<url>\n";
                $xml .= "<loc>".get_permalink($val["ID"])."</loc>\n";
                $xml .= "<lastmod>'{$val['post_date_gmt']}'</lastmod>\n";
                $xml .= "<changefreq>daily</changefreq>\n";
                $xml .= "<priority>1.0</priority>\n";
                $xml .= "</url>\n";
            }elseif(strtotime(date('Y-m-d 00:00:00'))<strtotime($val['post_date_gmt'])){
              
                $xml .= "<url>\n";
                $xml .= "<loc>".get_permalink($val["ID"])."</loc>\n";
                $xml .= "<lastmod>'{$val['post_date_gmt']}'</lastmod>\n";
                $xml .= "<changefreq>monthly</changefreq>\n";
                $xml .= "<priority>0.9</priority>\n";
                $xml .= "</url>\n";
            }else{
               
                $xml .= "<url>\n";
                $xml .= "<loc>".get_permalink($val["ID"])."</loc>\n";
                $xml .= "<lastmod>'{$val['post_date_gmt']}'</lastmod>\n";
                $xml .= "<changefreq>monthly</changefreq>\n";
                $xml .= "<priority>0.5</priority>\n";
                $xml .= "</url>\n";
              
            } 
            $html .="<li><a href='".get_permalink($val["ID"])."'>{$val['post_title']}</a></li>\n";
           
        }
        $xml .='</urlset>';
        $html .="</ol>\n</body>\n</html>";
        file_put_contents('../sitemap.xml',$xml);
        file_put_contents('../sitemap.html',$html);
      
        update_option('seo_baidu_sitemap',json_encode($data));
    }
}
// seo_article_publish(1);exit;
add_action('publish_post','seo_article_publish');

// 插件激活时
register_activation_hook(__FILE__, 'seo_plugin_activation_cretable');
function seo_plugin_activation_cretable() {
    global $wpdb;
    $charset_collate = '';

    if (!empty($wpdb->charset)) {
      $charset_collate = "DEFAULT CHARACTER SET {$wpdb->charset}";
    }

    if (!empty( $wpdb->collate)) {
      $charset_collate .= " COLLATE {$wpdb->collate}";
    }

    $sql = "CREATE TABLE " . MY_NEW_TABLE . " (
        id int(10) NOT NULL AUTO_INCREMENT,
        time timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
        post_id int(10) NOT NULL,
        link text NOT NULL,
        type int NOT NULL DEFAULT 1,
        UNIQUE KEY id (id)
    ) $charset_collate;";

    require_once( ABSPATH . 'wp-admin/includes/upgrade.php' );
    dbDelta( $sql );
}


add_filter( 'plugin_action_links_seo/seo_title_baidu.php', 'add_seo_action_links');
function add_seo_action_links ( $links) {
    $links[] = '<a href="' . admin_url( 'admin.php?page=seo' ) . '">设置</a>';
    return $links;
} 
add_filter( 'manage_posts_columns', 'seo_mrt_pcolumns' );
function seo_mrt_pcolumns($aioseopc){
    $aioseopc['seotitle'] = '天级推送';
    return $aioseopc;
}
function  seo_rating_column_content($column_name,$post_id){ 
    global $wpdb;

    $var = $wpdb -> get_var("SELECT id FROM ".$wpdb->prefix."baidu_seo_day where post_id={$post_id} and type=1");
    if($column_name=='seotitle'){
        if($var){
            echo '已提交';
        }else{
            echo '<a style="border 1px solid #ccc;padding:5px 10px;" href="admin.php?page=seo&post_id='.$post_id.'">提交</a>';
        }

    } 
}
add_action('manage_posts_custom_column','seo_rating_column_content',10,2);



function seo_optionsframework_init() {

    $option_name = 'seo';
    //  If user can't edit theme options, exit
    if ( !current_user_can( 'edit_plugins' ) )
        return;

    // Load translation files
    load_plugin_textdomain( 'options-framework', false, dirname( plugin_basename( __FILE__ ) ) . 'inc/languages/' );

    // Loads the required Options Framework classes.
    require plugin_dir_path( __FILE__ ) . 'inc/includes/seo-options-framework.php';
    require plugin_dir_path( __FILE__ ) . 'inc/includes/seo-options-framework-admin.php';
    require plugin_dir_path( __FILE__ ) . 'inc/includes/seo-options-interface.php';
    require plugin_dir_path( __FILE__ ) . 'inc/includes/seo-options-media-uploader.php';
    require plugin_dir_path( __FILE__ ) . 'inc/includes/seo-options-sanitization.php';

    // Instantiate the main plugin class.
    //$options_framework = new QQOQ_Options_Framework;
    //$options_framework->init();

    // Instantiate the options page.
    $options_framework_admin = new seo_Options_Framework_Admin($option_name);

    $options_framework_admin->init();

   
    // Instantiate the media uploader class
    $options_framework_media_uploader = new seo_Options_Framework_Media_Uploader;
    $options_framework_media_uploader->init();
}
add_action( 'init', 'seo_optionsframework_init', 20 );

function seo_init(){
    //var_dump($_POST);exit;
    $pay = pay_money();
    if(isset($_POST['seo']) ){
		
	
        //seo首页
        if(isset($_POST['istrue'])){

            $data = [
              'istrue'=>$_POST['istrue'][0],
              // 'title'=>$_POST['seo']['title'],
              'keywords'=>$_POST['seo']['keywords'],
              'description'=>$_POST['seo']['description']
            ];
            $seo = get_option('seo_init');
            if($seo){
              update_option('seo_init',json_encode($data));
            }else{
              add_option('seo_init',json_encode($data));
            }

        }elseif(isset($_POST['auto'])){//百度熊掌号
			if(!$pay){
				echo "<script>
				var boo =confirm('该功能,点击‘确定’后登录官网进行授权');
				if(boo){window.location.href='http://wp.seohnzz.com/mch/login/index#enroll';}else{window.location.href ='". admin_url( 'admin.php?page=seo' )."';};
</script>";exit;
			} 
            $data =[
                'appid'=>$_POST['seo']['appid'],
                'token'=>$_POST['seo']['token'],
                'zz_url'=>$_POST['seo']['zz_url'],
                'auto'=>$_POST['auto'][0],
                'tokens'=>$_POST['seo']['tokens'],
                'js_zd'=>$_POST['seo']['js_zd'],
            ];
            $baidu = get_option('seo_baidu_xzh');

            if($baidu){
              update_option('seo_baidu_xzh',json_encode($data));
            }else{
              add_option('seo_baidu_xzh',json_encode($data));
            }
                
        }elseif(isset($_POST['seo']['url_zhou'])){
        	if(!$pay){
				echo "<script>
				var boo =confirm('该功能,点击‘确定’后登录官网进行授权');
				if(boo){window.location.href='http://wp.seohnzz.com/mch/login/index#enroll';}else{window.location.href ='". admin_url( 'admin.php?page=seo' )."';};
</script>";exit;
			} 
            $urls = explode("\n",$_POST['seo']['url_zhou']);
            baidu_zhou_tuisong($urls);
        }elseif(isset($_POST['seo']['url_zhan'])){
        	if(!$pay){
					echo "<script>
				var boo =confirm('该功能,点击‘确定’后登录官网进行授权');
				if(boo){window.location.href='http://wp.seohnzz.com/mch/login/index#enroll';}else{window.location.href ='". admin_url( 'admin.php?page=seo' )."';};
</script>";exit;
			} 
            $urls = explode("\n",$_POST['seo']['url_zhan']);
            baidu_zhanzhang_tuisong($urls);
        }elseif(isset($_POST['seo']['robot'])){
        	if(!$pay){
					echo "<script>
				var boo =confirm('该功能,点击‘确定’后登录官网进行授权');
				if(boo){window.location.href='http://wp.seohnzz.com/mch/login/index#enroll';}else{window.location.href ='". admin_url( 'admin.php?page=seo' )."';};
</script>";exit;
			} 
            $rootbot = get_option('seo_robots_sc');
            if($_POST['robot_auto'][0]==1){
                $url =get_option('siteurl').'/robots.txt';
                 $data = [
                    'robot'=>$_POST['seo']['robot'],
                    'time'=>date('Y/m/d H:i',time()),
                    'url'=>$url,
                    'robot_auto'=>$_POST['robot_auto'][0]
                ];
            }else{
                $data = [
                    'robot'=>$_POST['seo']['robot'],
                    'time'=>date('Y/m/d H:i',time()),
                    'robot_auto'=>$_POST['robot_auto'][0]
                ]; 
            }
            if($rootbot){
               update_option('seo_robots_sc',json_encode($data)); 
            }else{
                add_option('seo_robots_sc',json_encode($data));
            }
            if($_POST['robot_auto'][0]==1){
                file_put_contents('../robots.txt',$_POST['seo']['robot']);
            }else{
                unlink('../robots.txt');
            }
        }
        
        // elseif(isset($_POST['seo']['key_url'])){
        //     seo_key_add_url($_POST['seo']['keys'],$_POST['seo']['key_url']);
        // }
    }elseif( ($_GET['page']=='seo') &&(isset($_GET['post_id'])) ){//天级提交
    	if(!$pay){
					echo "<script>
				var boo =confirm('该功能,点击‘确定’后登录官网进行授权');
				if(boo){window.location.href='http://wp.seohnzz.com/mch/login/index#enroll';}else{window.location.href ='". admin_url( 'admin.php?page=seo' )."';};
</script>";exit;
			} 
        $url = get_permalink($_GET['post_id']);
        $urls =explode(',',$url);
        $back = $_SERVER["HTTP_REFERER"];
        
        baidu_day_tuisong($urls,$_GET['post_id'],$back);
       
    }elseif(($_GET['page']=='seo') && isset($_POST['site_auto'])){
    	if(!$pay){
				echo "<script>
				var boo =confirm('该功能,点击‘确定’后登录官网进行授权');
				if(boo){window.location.href='http://wp.seohnzz.com/mch/login/index#enroll';}else{window.location.href ='". admin_url( 'admin.php?page=seo' )."';};
</script>";exit;
			} 
        $sitemap = get_option('seo_baidu_sitemap');
        if($sitemap){
            $data = json_decode( $sitemap,true);
            $data['site_auto'] = $_POST['site_auto'];
            update_option('seo_baidu_sitemap',json_encode($data));
        }else{
            $data = [
                'site_auto'=>$_POST['site_auto']
            ];
            add_option('seo_baidu_sitemap',json_encode($data));
        }
        seo_sitemap_sc();
    }elseif(($_GET['page']=='seo') && ($_GET['plts']==1)){
    	if(!$pay){
					echo "<script>
				var boo =confirm('该功能,点击‘确定’后登录官网进行授权');
				if(boo){window.location.href='http://wp.seohnzz.com/mch/login/index#enroll';}else{window.location.href ='". admin_url( 'admin.php?page=seo' )."';};
</script>";exit;
			} 
	
        if($_GET['type']=='xzh'){
        	if($_GET['wsl']){
        		seo_plts_xzh_zz(0,1);	
        	}else{
        		seo_plts_xzh_zz(0);	
        	}
            
        }elseif($_GET['type']=='zz'){
        	if($_GET['wsl']){
        		seo_plts_xzh_zz(1,1);	
        	}else{
        		seo_plts_xzh_zz(1);	
        	}
            
        }
    }elseif(($_GET['page']=='seo') && (isset($_POST['seo_alt_auto']))){
    	if(!$pay){
				echo "<script>
				var boo =confirm('该功能,点击‘确定’后登录官网进行授权');
				if(boo){window.location.href='http://wp.seohnzz.com/mch/login/index#enroll';}else{window.location.href ='". admin_url( 'admin.php?page=seo' )."';};
</script>";exit;
			} 
        seo_alt_article_change($_POST['seo_alt_auto'][0]);
    }elseif(($_GET['page']=='seo') && isset($_POST['301_url'])){
    	if(!$pay){
					echo "<script>
				var boo =confirm('该功能,点击‘确定’后登录官网进行授权');
				if(boo){window.location.href='http://wp.seohnzz.com/mch/login/index#enroll';}else{window.location.href ='". admin_url( 'admin.php?page=seo' )."';};
</script>";exit;
			} 
        $url = get_option('seo_301_404_url');
        $data = [
            '301_url'=>$_POST['301_url'][0],
            '404_url'=>$_POST['404_url'][0],
        ];
        if($url){
           update_option('seo_301_404_url',json_encode($data)); 
        }else{
            add_option('seo_301_404_url',json_encode($data));
        }
        if($_POST['404_url'][0]==1){
            file_put_contents('../404.html','<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title>System Error404</title>
<meta name="robots" content="noindex,nofollow" />
<meta name="viewport" content="width=device-width, initial-scale=1, user-scalable=no">
<style>
        /* Base */
        body {
            color: #333;
            font: 14px Verdana, "Helvetica Neue", helvetica, Arial, "Microsoft YaHei", sans-serif;
            margin: 0;
            padding: 0 20px 20px;
            word-break: break-word;
        }
        h1{
            margin: 10px 0 0;
            font-size: 28px;
            font-weight: 500;
            line-height: 32px;
        }
        h2{
            color: #4288ce;
            font-weight: 400;
            padding: 6px 0;
            margin: 6px 0 0;
            font-size: 18px;
            border-bottom: 1px solid #eee;
        }
        h3.subheading {
            color: #4288ce;
            margin: 6px 0 0;
            font-weight: 400;
        }
        h3{
            margin: 12px;
            font-size: 16px;
            font-weight: bold;
        }
        abbr{
            cursor: help;
            text-decoration: underline;
            text-decoration-style: dotted;
        }
        a{
            color: #868686;
            cursor: pointer;
        }
        a:hover{
            text-decoration: underline;
        }
        .line-error{
            background: #f8cbcb;
        }

        .echo table {
            width: 100%;
        }

        .echo pre {
            padding: 16px;
            overflow: auto;
            font-size: 85%;
            line-height: 1.45;
            background-color: #f7f7f7;
            border: 0;
            border-radius: 3px;
            font-family: Consolas, "Liberation Mono", Menlo, Courier, monospace;
        }

        .echo pre > pre {
            padding: 0;
            margin: 0;
        }
        /* Layout */
        .col-md-3 {
            width: 25%;
        }
        .col-md-9 {
            width: 75%;
        }
        [class^="col-md-"] {
            float: left;
        }
        .clearfix {
            clear:both;
        }
        @media only screen 
        and (min-device-width : 375px) 
        and (max-device-width : 667px) { 
            .col-md-3,
            .col-md-9 {
                width: 100%;
            }
        }
        /* Exception Info */
        .exception {
            margin-top: 20px;
        }
        .exception .message{
            padding: 12px;
            border: 1px solid #ddd;
            border-bottom: 0 none;
            line-height: 18px;
            font-size:16px;
            border-top-left-radius: 4px;
            border-top-right-radius: 4px;
            font-family: Consolas,"Liberation Mono",Courier,Verdana,"微软雅黑";
        }

        .exception .code{
            float: left;
            text-align: center;
            color: #fff;
            margin-right: 12px;
            padding: 16px;
            border-radius: 4px;
            background: #999;
        }
        .exception .source-code{
            padding: 6px;
            border: 1px solid #ddd;

            background: #f9f9f9;
            overflow-x: auto;

        }
        .exception .source-code pre{
            margin: 0;
        }
        .exception .source-code pre ol{
            margin: 0;
            color: #4288ce;
            display: inline-block;
            min-width: 100%;
            box-sizing: border-box;
        font-size:14px;
            font-family: "Century Gothic",Consolas,"Liberation Mono",Courier,Verdana;
            padding-left: 40px;
        }
        .exception .source-code pre li{
            border-left: 1px solid #ddd;
            height: 18px;
            line-height: 18px;
        }
        .exception .source-code pre code{
            color: #333;
            height: 100%;
            display: inline-block;
            border-left: 1px solid #fff;
        font-size:14px;
            font-family: Consolas,"Liberation Mono",Courier,Verdana,"微软雅黑";
        }
        .exception .trace{
            padding: 6px;
            border: 1px solid #ddd;
            border-top: 0 none;
            line-height: 16px;
        font-size:14px;
            font-family: Consolas,"Liberation Mono",Courier,Verdana,"微软雅黑";
        }
        .exception .trace ol{
            margin: 12px;
        }
        .exception .trace ol li{
            padding: 2px 4px;
        }
        .exception div:last-child{
            border-bottom-left-radius: 4px;
            border-bottom-right-radius: 4px;
        }

        /* Exception Variables */
        .exception-var table{
            width: 100%;
            margin: 12px 0;
            box-sizing: border-box;
            table-layout:fixed;
            word-wrap:break-word;            
        }
        .exception-var table caption{
            text-align: left;
            font-size: 16px;
            font-weight: bold;
            padding: 6px 0;
        }
        .exception-var table caption small{
            font-weight: 300;
            display: inline-block;
            margin-left: 10px;
            color: #ccc;
        }
        .exception-var table tbody{
            font-size: 13px;
            font-family: Consolas,"Liberation Mono",Courier,"微软雅黑";
        }
        .exception-var table td{
            padding: 0 6px;
            vertical-align: top;
            word-break: break-all;
        }
        .exception-var table td:first-child{
            width: 28%;
            font-weight: bold;
            white-space: nowrap;
        }
        .exception-var table td pre{
            margin: 0;
        }

        /* Copyright Info */
        .copyright{
            margin-top: 24px;
            padding: 12px 0;
            border-top: 1px solid #eee;
        }

        /* SPAN elements with the classes below are added by prettyprint. */
        pre.prettyprint .pln { color: #000 }  /* plain text */
        pre.prettyprint .str { color: #080 }  /* string content */
        pre.prettyprint .kwd { color: #008 }  /* a keyword */
        pre.prettyprint .com { color: #800 }  /* a comment */
        pre.prettyprint .typ { color: #606 }  /* a type name */
        pre.prettyprint .lit { color: #066 }  /* a literal value */
        /* punctuation, lisp open bracket, lisp close bracket */
        pre.prettyprint .pun, pre.prettyprint .opn, pre.prettyprint .clo { color: #660 }
        pre.prettyprint .tag { color: #008 }  /* a markup tag name */
        pre.prettyprint .atn { color: #606 }  /* a markup attribute name */
        pre.prettyprint .atv { color: #080 }  /* a markup attribute value */
        pre.prettyprint .dec, pre.prettyprint .var { color: #606 }  /* a declaration; a variable name */
        pre.prettyprint .fun { color: red }  /* a function name */
    </style>
</head>
<body>
<div class="echo">
<script>setTimeout(function (){location.href="/";},2000);</script> </div>
<div class="exception">
<div class="info"><h1>404页面提醒您，该页面不存在！</h1></div>
</div>
<div class="copyright">
</div>
</body>
</html>' );
        }
    }
}
//给文章内容添加内链
// function seo_key_add_url($key,$url){
//     global $wpdb;
//     $article = $wpdb->get_results('select * from '.$wpdb->prefix . 'posts where post_status="publish" and post_type="post"',ARRAY_A);
//     $num = 0;
//      $keys = explode(',',$key);
//     foreach($article as $key=>$val){
//         foreach($keys as $v){
            
//             $val['post_content'] = preg_match_all('/\>([<>]+|.*?)'.$v.'([<>]+|.*?)</',$val['post_content'],$match);
//             // var_dump($match);
//             if(!empty($match[0])){
//                 var_dump($match[1][0]);
//                 var_dump($match[2][0]);
//                 //$num +=$count; 
//                 //$wpdb->update($wpdb->prefix . 'posts',['post_content'=>$val['post_content']],['ID'=>$val['ID']]);
//             }
            
//         }
//     }
//     echo '<script>alert("替换成功，本次替换了'.$num.'次")</script>';

// }
//授权
function pay_money(){
	$data =  $_SERVER['SERVER_NAME'];
	$url = "http://wp.seohnzz.com/api/index/pay_money?url={$data}";
	$ch = curl_init();
	$params[CURLOPT_URL] = $url; //请求url地址
	$params[CURLOPT_HEADER] = false; //是否返回响应头信息
	$params[CURLOPT_RETURNTRANSFER] = true; //是否将结果返回
	$params[CURLOPT_FOLLOWLOCATION] = true; //是否重定向
	$params[CURLOPT_TIMEOUT] = 30; //超时时间

	$params[CURLOPT_SSL_VERIFYPEER] = false;//请求https时设置,还有其他解决方案
	$params[CURLOPT_SSL_VERIFYHOST] = false;//请求https时,其他方案查看其他博文
	curl_setopt_array($ch, $params); //传入curl参数
	$content = curl_exec($ch); //执行
	curl_close($ch); //关闭连接
	return $content;
}
	//百度收录查询
	function seo_baidu_query($url,$post_title,$in_cron = false){


        $siteurl = get_option('siteurl');
        if(!$siteurl){
            $siteurl = home_url();
        }

        $host = parse_url($siteurl,PHP_URL_HOST);

        $defaults = array(
            'timeout' => 3,
            'redirection' => 3,
            'user-agent' => 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_12_4) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/57.0.2987.133 Safari/537.36',
            'sslverify' => FALSE,
        );
        $search_url2 = null;

        if($host && $post_title){
            $post_title = mb_substr($post_title,0,20);

            $search_url = 'https://www.baidu.com/s?q1=&q2='.urlencode($post_title).'&q3=&q4=&gpc=stf&ft=&q5=1&q6='.$host.'&tn=baiduadv';
            $search_url2 = 'http://www.baidu.com/s?ie=utf-8&f=8&rsv_bp=1&ch=&tn=baiduerr&bar=&wd='.urlencode($url);
        }else{
            $search_url = 'http://www.baidu.com/s?ie=utf-8&f=8&rsv_bp=1&ch=&tn=baiduerr&bar=&wd='.urlencode($url);
        }

        do{

            $http = wp_remote_get($search_url,$defaults);

            if(200 == $http['response']['code'] && preg_match('#<title>百度安全验证</title>#is',$http['body'])){
                break;
            }

            if(!is_wp_error($http) && 200 == $http['response']['code'] && !preg_match('#没有找到#is',$http['body'])){
                return true;
            }
        }while(false);

        if($search_url2 && !$in_cron){

            sleep(1);
            $http = wp_remote_get($search_url2,$defaults);

            if(preg_match('#<title>百度安全验证</title>#is',$http['body'])){
                return false;
            }

            if(!is_wp_error($http) && 200 == $http['response']['code'] && !preg_match('#没有找到#is',$http['body'])){
                return true;
            }
        }

        return false;

    }
//所有文章添加img标签添加alt属性
function seo_alt_article_change($type){
    global $wpdb;
    $alt = get_option('seo_alt_auto');
    if($alt){
        update_option('seo_alt_auto',$type);
    }else{
        add_option('seo_alt_auto',$type);
    }
    $article = $wpdb->get_results('select * from '.$wpdb->prefix . 'posts where post_status="publish" and post_type="post"',ARRAY_A);
    foreach($article as $key=>$val){
        if($type == 1){
             $wpdb->update($wpdb->prefix . 'posts',['post_content'=>str_replace('<img','<img alt="'.$val['post_title'].'"',$val['post_content'])],['ID'=>$val['ID']]);
         }else{
             $wpdb->update($wpdb->prefix . 'posts',['post_content'=>preg_replace('/alt=\".*?\"/','',$val['post_content'])],['ID'=>$val['ID']]);
         }
      
    }
    echo '<script>alert("操作成功")</script>';
}
//一键推送&熊掌号
function seo_plts_xzh_zz($type,$wsl=0){
    global $wpdb;
    if($wsl==1){
    	$article = $wpdb->get_results('select * from '.$wpdb->prefix . 'posts where post_status="publish" and post_type="post" and  seo_baidu_sl=0',ARRAY_A);
    }else{
    	$article = $wpdb->get_results('select * from '.$wpdb->prefix . 'posts where post_status="publish" and post_type="post"',ARRAY_A);
    }
    
    $urls = [];
    foreach($article as $key=>$val){
        $urls[] = get_permalink($val["ID"]);
    }
    if($type==0){
        baidu_zhou_tuisong($urls,1);
    }elseif($type==1){
        baidu_zhanzhang_tuisong($urls,1);
    }
}
// var_dump(seo_init());exit;
add_action( 'init', 'seo_init', 10 );
//天级推送提交
function baidu_day_tuisong($urls,$post_id,$back){
    global $wpdb;
   
    $baidu = get_option('seo_baidu_xzh');
    $baidu = json_decode($baidu,true);
    $api = 'http://data.zz.baidu.com/urls?appid='.$baidu['appid'].'&token='.$baidu['token'].'&type=realtime';
    $ch = curl_init();
    $options =  array(
        CURLOPT_URL => $api,
        CURLOPT_POST => true,
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_POSTFIELDS => implode("\n", $urls),
        CURLOPT_HTTPHEADER => array('Content-Type: text/plain'),
    );
    curl_setopt_array($ch, $options);
    $result = curl_exec($ch);
    $res = json_decode($result,true);
    if(isset($res['error'])){
        echo "<script>alert('推送失败，原因是{$res['message']}');</script>";
    }elseif(isset($res['success'])){
        if(isset($res['not_same_site'])){
            $not_same_site = implode('\n',$res['not_same_site']);
            echo "<script>alert('推送失败，原因是存在不是本站url:{$not_same_site}');</script>";
        }elseif(isset($res['not_valid'])){
            $not_valid = implode('\n',$res['not_valid']);
            echo "<script>alert('推送失败，原因是不合法的url:{$not_valid}');</script>";
        }else{
            $data_array=[
                'time' => date('Y-m-d H:i:s',time()),
                'post_id'=>intval($_GET['post_id']),
                'link' => $urls[0]
            ];
			if($res['remain_realtime']==0){
				echo "<script>alert('天级配额超出，请勿重复提交！');window.location.href='{$back}';</script>";
			}else{
				$wpdb->insert($wpdb->prefix."baidu_seo_day",$data_array);

            	echo "<script>alert('推送成功,剩余配额：{$res['remain_realtime']}条');window.location.href='{$back}';</script>";
			}
            
        }
    }
  
}



//周级提交
function baidu_zhou_tuisong($urls,$type=0){
     global $wpdb;
    $baidu = get_option('seo_baidu_xzh');
    $baidu = json_decode($baidu,true);
    $api = 'http://data.zz.baidu.com/urls?appid='.$baidu['appid'].'&token='.$baidu['token'].'&type=batch';
    $ch = curl_init();
    $options =  array(
        CURLOPT_URL => $api,
        CURLOPT_POST => true,
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_POSTFIELDS => implode("\n", $urls),
        CURLOPT_HTTPHEADER => array('Content-Type: text/plain'),
    );
    curl_setopt_array($ch, $options);
    $result = curl_exec($ch);
    $res = json_decode($result,true);
    if(isset($res['error'])){
        echo "<script>alert('推送失败，原因是{$res['message']}');</script>";
    }elseif(isset($res['success'])){
        if(isset($res['not_same_site'])){
            $not_same_site = implode('\n',$res['not_same_site']);
            echo "<script>alert('推送失败，原因是存在不是本站url:{$not_same_site}');</script>";
        }elseif(isset($res['not_valid'])){
            $not_valid = implode('\n',$res['not_valid']);
            echo "<script>alert('推送失败，原因是不合法的url:{$not_valid}');</script>";
        }else{
            foreach($urls as $key=>$val){
                $data_array=[
                    'time' => date('Y-m-d H:i:s',time()),
                    'post_id'=>0,
                    'link' => $val,
                    'type' =>2
                ];
                $wpdb->insert($wpdb->prefix."baidu_seo_day",$data_array);
            }
            if($type==1){
                $data['xzh_tsts']=$res['success_batch'];
                $data['xzh_kts']=$res['remain_batch'];
                $data['time']= date('Y/m/d H:i',time());
                $baidu = get_option('seo_baidu_xzh_yjts');

                if($baidu){
                  update_option('seo_baidu_xzh_yjts',json_encode($data));
                }else{
                  add_option('seo_baidu_xzh_yjts',json_encode($data));
                }
            }
            echo "<script>alert('推送成功，推送成功：{$res['success_batch']}条，剩余配额：{$res['remain_batch']}条');</script>";
        }
    }
}
// remove_action( 'wp_head', '_wp_render_title_tag', 1 );
//设置首页seo
function  seo_main_page(){
    if(is_home() || is_front_page()){

        //首页seo加载
        function seo_change(){
          $seo = get_option('seo_init');
          if($seo){
            
             $seo = json_decode($seo,true);
             if($seo['istrue']==1){

                 echo '
<meta name="keywords" content="'.$seo['keywords'].'">
<meta name="description" content="'.$seo['description'].'">';
             }
            
          }
         
        }
       add_action( 'wp_head', 'seo_change' );
    }
    
}
add_action( 'wp', 'seo_main_page' );

//调用自制模板
function seo_single_template(){
    if(is_singular() && isset($_GET['seo'])){
        require plugin_dir_path( __FILE__ ) . '/template/single.php';
        exit;
    }
}

add_action("wp", "seo_single_template", 10, 1);

//ajax请求
add_action('wp_ajax_seo_url_sl_cat','seo_url_sl_cat_callback');
function seo_url_sl_cat_callback(){
	global $wpdb;

	if(isset($_POST['seo_url_sl']) && isset($_POST['seo'])){
		
		$row = $wpdb -> get_row('select * from '.$wpdb->prefix . 'posts where post_status="publish" and post_type="post"',ARRAY_A);
		if($row){
			
			if(!isset($row['seo_baidu_sl'])){
				$wpdb->query('ALTER TABLE wp_posts ADD COLUMN `seo_baidu_sl` int(10) DEFAULT 0');
			}
			$num = 2*($_POST['num']-1);
			
			$article = $wpdb->get_results('select * from '.$wpdb->prefix . 'posts where post_status="publish" and post_type="post" and seo_baidu_sl=0 limit '.$num.', 2',ARRAY_A);
			
			if($article){
					
				foreach($article as $key=>$val){
				
		    		$post = get_post($val['ID']);
		            $url = get_permalink($post);
		            
					if(seo_baidu_query($url,$post->post_title)){
							
						$res = $wpdb->query('UPDATE '.$wpdb->prefix . 'posts SET seo_baidu_sl=1 where ID='.$val['ID']);	
						
					}
				
		    	}
		    	
		    	echo json_encode(['msg'=>1,'num'=>$_POST['num']]);exit;
			}else{
				echo json_encode(['msg'=>0]);exit;
			}
			
		}else{
			echo json_encode(['msg'=>0]);exit;
		}
	}
}
function seo_optionsframework_options(){
    global $wpdb;
    $page = isset($_GET['day_page'])?$_GET['day_page']:0;
    $start = $page*35;
    $count = $wpdb->get_results('select * from '.$wpdb->prefix . 'baidu_seo_day where type=1 ',ARRAY_A);
    $log = $wpdb->get_results('select * from '.$wpdb->prefix . 'baidu_seo_day where type=1 limit '.$start.',35',ARRAY_A);
    $zhou_baidu = $wpdb->get_results('select * from '.$wpdb->prefix . 'baidu_seo_day where type=2',ARRAY_A);
    $zhou_baidu = count($zhou_baidu);
    $zz_baidu = $wpdb->get_results('select * from '.$wpdb->prefix . 'baidu_seo_day where type=3',ARRAY_A);
    $zz_baidu = count($zz_baidu);
    /*菜单一*/
    $seo = get_option('seo_init');
    $seo = json_decode($seo,'true');
    if($seo){
        $options[] = array(
            'name' => 'SEO首页',
            'type' => 'heading');
         $options[] = array(
            'name' => '是否开启',
            'desc' => '',
            'id' => '',
            'std' => $seo['istrue'],
            'class' => '',
            'att'=>'istrue',
            'type' => 'radio',
              'options' => [
                '0'=>'否',
                '1'=>'是'
              ],   
        );
         
        // $options[] = array(
        //     'name' => '标题',
        //     'desc' => '请输入标题',
        //     'id' => 'title',
        //     'std' => $seo['title'],
        //     'class' => '',
        //     'type' => 'text'
        // );
        $options[] = array(
            'name' => '关键词',
            'desc' => '请输入关键词',
            'id' => 'keywords',
            'std' => $seo['keywords'],
            'class' => '',
            'type' => 'text'
        );
        $options[] = array(
            'name' => '首页描述',
            'desc' => '请输入首页描述',
            'id' => 'description',
            'std' => $seo['description'],
            'class' => '',
            'type' => 'text',
            'form'=>'end'
        );
    }else{
         $options[] = array(
            'name' => 'SEO首页',
            'type' => 'heading');
         $options[] = array(
            'name' => '是否开启',
            'desc' => '',
            'id' => '',
            'std' => '0',
            'class' => '',
            'att'=>'istrue',
            'type' => 'radio',
              'options' => [
                '0'=>'否',
                '1'=>'是'
              ],
                
            
        );
         
        // $options[] = array(
        //     'name' => '标题',
        //     'desc' => '请输入标题',
        //     'id' => 'title',
        //     'std' => '',
        //     'class' => '',
        //     'type' => 'text'
        // );
        $options[] = array(
            'name' => '关键词',
            'desc' => '请输入关键词',
            'id' => 'keywords',
            'std' => '',
            'class' => '',
            'type' => 'text'
        );
        $options[] = array(
            'name' => '首页描述',
            'desc' => '请输入首页描述',
            'id' => 'description',
            'std' => '',
            'class' => '',
            'type' => 'text',
            'form'=>'end'
        );
    }
    
    
    /*菜单二*/
    $baidu = get_option('seo_baidu_xzh');
    $baidu = json_decode($baidu,'true');
    if($baidu){
        $options[] = array(
            'name' => '百度&熊掌号',
            'type' => 'heading');
        $options[] = array(
            'name' => '熊掌号信息',
            'type' => 'info');
        $options[] = array(
            'name' => 'appid',
            'desc' => '请输入appid',
            'id' => 'appid',
            'std' => $baidu['appid'],
            'class' => '',
            'type' => 'text'
        );
        $options[] = array(
            'name' => 'token',
            'desc' => '请输入token',
            'id' => 'token',
            'std' => $baidu['token'],
            'class' => '',
            'type' => 'text'
        );
        $options[] = array(
            'name' => '站长信息',
            'type' => 'info');
        $options[] = array(
            'name' => '域名',
            'desc' => '请输入域名',
            'id' => 'zz_url',
            'std' => $baidu['zz_url'],
            'class' => '',
            'type' => 'text'
        );
        $options[] = array(
            'name' => 'token',
            'desc' => '请输入token',
            'id' => 'tokens',
            'std' => $baidu['tokens'],
            'class' => '',
            'type' => 'text'
        );
          $options[] = array(
            'name' => '自动推送',
            'desc' => '当发布新文章时自动提交链接到百度官方熊掌号（若关闭则必须在本插件中手动提交）',
            'id' => '',
            'std' => $baidu['auto'],
            'class' => '',
            'att'=>'auto',
            'type' => 'radio',
              'options' => [
                '1'=>'是',
                '0'=>'否'
              ], 
           
        );
        $options[] = array(
            'name' => '自动推送的JS代码',
            'desc' => '出现在网站底部 body 前，主要用于站长统计代码/自动推送代码',
            'id' => 'js_zd',
            'std' => $baidu['js_zd'],
            'class' => '',
            'type' => 'textarea',
            
        );
        $options[] = array(
            'name' => "注：熊掌号自动提交： {$zhou_baidu}条 失败0条",
            'desc'=>"站长自动提交：{$zz_baidu}条 失败0条",
            'type' => 'info',
        );
        $options[] = array(
            'name' => "注：熊掌号推送自动提交开启以后，每当您发布文章是周级推送，天级推送需要在“所有文章”列表界面点击提交，选择您需要推送天级的文章。",
            'type' => 'info',
            'form'=>'end',
        );
       
    }else{
         $options[] = array(
            'name' => '百度&熊掌号',
            'type' => 'heading');
        $options[] = array(
            'name' => '熊掌号信息',
            'type' => 'info');
        $options[] = array(
            'name' => 'appid',
            'desc' => '请输入appid',
            'id' => 'appid',
            'std' => '',
            'class' => '',
            'type' => 'text'
        );
        $options[] = array(
            'name' => 'token',
            'desc' => '请输入token',
            'id' => 'token',
            'std' => '',
            'class' => '',
            'type' => 'text'
        );
        $options[] = array(
            'name' => '站长信息',
            'type' => 'info');
        $options[] = array(
            'name' => '域名',
            'desc' => '请输入域名',
            'id' => 'zz_url',
            'std' => '',
            'class' => '',
            'type' => 'text'
        );
        $options[] = array(
            'name' => 'token',
            'desc' => '请输入token',
            'id' => 'tokens',
            'std' => '',
            'class' => '',
            'type' => 'text'
        );
          $options[] = array(
            'name' => '自动推送',
            'desc' => '当发布新文章时自动提交链接到百度官方熊掌号（若关闭则必须在本插件中手动提交）',
            'id' => '',
            'std' => 0,
            'class' => '',
            'att'=>'auto',
            'type' => 'radio',
              'options' => [
                '1'=>'是',
                '0'=>'否'
              ], 
           
        );
        $options[] = array(
            'name' => '自动推送的JS代码',
            'desc' => '出现在网站底部 body 前，主要用于站长统计代码/自动推送代码',
            'id' => 'js_zd',
            'std' => '',
            'class' => '',
            'type' => 'textarea',
            
        );
        $options[] = array(
            'name' => "注：熊掌号自动提交：0条 失败0条",
            'desc'=>'站长自动提交：0条 失败0条',
            'type' => 'info',
        );
         $options[] = array(
            'name' => "注：熊掌号推送自动提交开启以后，每当您发布文章是周级推送，天级推送需要在“所有文章”列表界面点击提交，选择您需要推送天级的文章。",
            'type' => 'info',
            'form'=>'end',
        );
    }
   
    /*菜单三*/
    $options[] = array(
        'name' => '熊掌号批量推送',
        'type' => 'heading');

    $options[] = array(
        'name' => '站点域名，例如：www.baidu.com',
        'desc' => '一行一条URL',
        'id' => 'url_zhou',
        'std' => '',
        'class' => '',
        'type' => 'textarea',
        'form'=>'end'
    );
    $options[] = array(
        'name' => '',
        'desc' => '请在“百度&熊掌号”绑定信息后使用一键推送所有html(文章、目录、分页)页面',
        'std' => '一键推送',
        'class' => '',
        'href'  => admin_url( 'admin.php?page=seo&plts=1&type=xzh' ),
        'type' => 'btn',
    );
    $xzh_yjts = get_option('seo_baidu_xzh_yjts');
    $xzh_yjts = json_decode($xzh_yjts,true);
    $xzh_yjts['time'] = isset($xzh_yjts['time'])?$xzh_yjts['time']:'暂未推送';
    $options[] = array(
        'name' => "最后一次批量推送时间：{$xzh_yjts['time']}",
        'type' => 'info',
    );
    $xzh_yjts['xzh_tsts'] = isset($xzh_yjts['xzh_tsts'])?$xzh_yjts['xzh_tsts']:0;
    $xzh_yjts['xzh_kts'] = isset($xzh_yjts['xzh_kts'])?$xzh_yjts['xzh_kts']:0;

    $options[] = array(
        'name' => "推送条数：".$xzh_yjts['xzh_tsts']."条，剩余配额：".$xzh_yjts['xzh_kts']."条",
        'type' => 'info',
    );
    /*菜单四*/
    $options[] = array(
        'name' => '百度站长批量推送',
        'type' => 'heading');

    $options[] = array(
        'name' => '站点域名，例如：www.baidu.com',
        'desc' => '一行一条URL',
        'id' => 'url_zhan',
        'std' => '',
        'class' => '',
        'type' => 'textarea',
        'form'=>'end'
    );
    $options[] = array(
        'name' => '',
        'desc' => '请在“百度&熊掌号”绑定信息后使用一键推送所有html(文章、目录、分页)页面',
        'std' => '一键推送',
        'class' => '',
        'href' => admin_url( 'admin.php?page=seo&plts=1&type=zz' ),
        'type' => 'btn',
    );
    $zz_yjts = get_option('seo_baidu_zz_yjts');
    $zz_yjts = json_decode($zz_yjts,true);
    $zz_yjts['time'] = isset($zz_yjts['time'])?$zz_yjts['time']:'暂未推送';
    $options[] = array(
        'name' => "最后一次批量推送时间：{$zz_yjts['time']}",
        'type' => 'info',
    );
     $zz_yjts['time'] = isset($zz_yjts['zz_tsts'])?$zz_yjts['zz_tsts']:0;
       $zz_yjts['time'] = isset($zz_yjts['zz_kts'])?$zz_yjts['zz_kts']:'暂未推送';
     $options[] = array(
        'name' => "推送条数：".$zz_yjts['zz_tsts']."条，剩余配额：".$zz_yjts['zz_kts']."条",
        'type' => 'info',
    );
     /*菜单五*/
    $options[] = array(
        'name' => '天级记录',
        'type' => 'heading');
    $options[] = array(
        'name' => '天级提交记录',
        'key'=>$log,
        'type' => 'table',
        'page'=>$page+1,
        'count'=>ceil(count($count)/35),
        'form'=>'end'
    );
    $sitemap = get_option('seo_baidu_sitemap');
    $sitemap = json_decode($sitemap,true);
    /*菜单六：sitemap*/
    if($sitemap){
        $options[] = array(
        'name' => 'sitemap',
        'type' => 'heading');
        $options[] = array(
            'name' => '是否开启',
            'desc' => '如果开启当发布新文章时自动生成链接',
            'id' => '',
            'std' => $sitemap['site_auto'][0],
            'class' => '',
            'att'=>'site_auto',
            'type' => 'radio',
              'options' => [
                '1'=>'是',
                '0'=>'否'
              ], 
           
        );
        if(isset($sitemap['sitemap_url'])){
            $options[] = array(
                'name' => "sitemap的XML地址:<a href='{$sitemap['sitemap_url']}' target='_blank'>{$sitemap['sitemap_url']}</a>",
                'a_add'=>'1',
                'type' => 'info',
            );
        }
        if(isset($sitemap['sitemap_htmlurl'])){
            $options[] = array(
                'name' => "sitemap的HTML地址:<a href='{$sitemap['sitemap_htmlurl']}' target='_blank'>{$sitemap['sitemap_htmlurl']}</a>",
                 'a_add'=>'1',
                'type' => 'info',
            );
        }
        if(isset($sitemap['time'])){
        $options[] = array(
            'name' => "生成时间:{$sitemap['time']}",
            'type' => 'info',
            'form'=>'end'
        );
        }else{
           $options[] = array(
            'name' => "生成时间:暂未生成",
            'type' => 'info',
            'form'=>'end'
        ); 
        }
    }else{
        $options[] = array(
        'name' => 'sitemap',
        'type' => 'heading');
        $options[] = array(
            'name' => '是否开启',
            'desc' => '如果开启当发布新文章时自动生成链接',
            'id' => '',
            'std' => 0,
            'class' => '',
            'att'=>'site_auto',
            'type' => 'radio',
              'options' => [
                '1'=>'是',
                '0'=>'否'
              ], 
            'form'=>'end'
           
        );
    }
    $rootbot = get_option('seo_robots_sc');
    $rootbot = json_decode($rootbot,true);
    /*菜单七*/
    $options[] = array(
        'name' => 'robots生成',
        'type' => 'heading');
    if($rootbot){
        $options[] = array(
            'name' => '是否开启',
            'desc' => '开启会生成robots,关闭会删除robots',
            'id' => '',
            'std' => $rootbot['robot_auto'],
            'class' => '',
            'att'=>'robot_auto',
            'type' => 'radio',
              'options' => [
                '1'=>'是',
                '0'=>'否'
              ], 
        );
        $options[] = array(
            'name' => '',
            'desc' => '',
            'id' => 'robot',
            'std' => $rootbot['robot'],
            'class' => '',
            'type' => 'textarea',
            
        );
        if(isset($rootbot['url'])){
             $options[] = array(
                'name' => "地址：<a href='{$rootbot['url']}' target='_blank'>{$rootbot['url']}</a>",
                'a_add'=>'1',
                'type' => 'info',
            );
        }
        if(isset($rootbot['time'])){
             $options[] = array(
                'name' => "生成/删除时间：{$rootbot['time']}",
                'type' => 'info',
                'form'=>'end'
            );
         }else{
            $options[] = array(
                'name' => "生成/删除时间：暂无",
                'type' => 'info',
                'form'=>'end'
            );
         } 
    }else{
        $options[] = array(
            'name' => '是否开启',
            'desc' => '开启会生成robots,关闭会删除robots',
            'id' => '',
            'std' => 0,
            'class' => '',
            'att'=>'robot_auto',
            'type' => 'radio',
              'options' => [
                '1'=>'是',
                '0'=>'否'
              ], 
        );
        $options[] = array(
            'name' => '',
            'desc' => '',
            'id' => 'robot',
            'std' => 'User-agent: *
    Disallow: ',
            'class' => '',
            'type' => 'textarea',
            'form'=>'end'
        );
    }
     /*菜单八*/
    $alt = get_option('seo_alt_auto');
    $options[] = array(
        'name' => 'alt属性',
        'type' => 'heading');
     $options[] = array(
        'name' => '是否开启',
        'desc' => '主要是利于网站优化的一种，因为图片没有Alt标签会被搜索引擎对网站减分降低权重，因为我们不可能每个图片都可以去添加Alt标签，所以该功能可以大大降低人工成本，将Alt标签自动读取标题及相关的关键词，可以批量优化，减少人工添加的烦恼，从而提升网站权重。',
        'id' => '',
        'std' => $alt?$alt:0,
        'class' => '',
        'att'=>'seo_alt_auto',
        'type' => 'radio',
          'options' => [
            '1'=>'是',
            '0'=>'否'
          ], 
        'form'=>'end'
    );
    /*菜单九*/
    // $options[] = array(
    //     'name' => '内链关键词',
    //     'type' => 'heading');
    // $options[] = array(
    //     'name' => '内链关键词',
    //     'desc' => '多个用英文逗号隔开',
    //     'id' => 'keys',
    //     'std' => '',
    //     'class' => '',
    //     'type' => 'text'
    // );
    // $options[] = array(
    //     'name' => '链接地址',
    //     'desc' => '不要填写http(s)://,只需要填写内链的权重域名即可。',
    //     'id' => 'key_url',
    //     'std' => '',
    //     'class' => '',
    //     'type' => 'text',
    //     'form' =>'end'

    // );
    /*菜单十*/
    $seo_301_404_url = get_option('seo_301_404_url');
    $seo_301_404_url = json_decode($seo_301_404_url,true);
    $options[] = array(
        'name' => '301重向&404页面',
        'type' => 'heading');
   $options[] = array(
        'name' => "301重向",
        'type' => 'info',
    );
    $options[] = array(
        'name' => '是否开启',
        'desc' => '',
        'id' => '',
        'std' => isset($seo_301_404_url['301_url'])?$seo_301_404_url['301_url']:0,
        'class' => '',
        'att'=>'301_url',
        'type' => 'radio',
          'options' => [
            '1'=>'是',
            '0'=>'否'
          ], 
    );
     $options[] = array(
        'name' => "404页面",
        'type' => 'info',
    );
    $options[] = array(
        'name' => '是否开启',
        'desc' => '该配置需要服务器环境配置的配合使用，目前绝大部分wordpress主题都自带404页面',
        'id' => '',
        'std' => isset($seo_301_404_url['404_url'])?$seo_301_404_url['404_url']:0,
        'class' => '',
        'att'=>'404_url',
        'type' => 'radio',
          'options' => [
            '1'=>'是',
            '0'=>'否'
          ], 
        'form'=>'end'
    );
    /*菜单十一*/
	$options[] = array(
        'name' => '百度收录查询',
        'type' => 'heading');
    $options[] = array(
        'name' => '',
        'desc' => '',
        'id' => 'seo_url_sl',
        'std' => '',
        'class' => '',
        'type' => 'hidden'
    );
    $options[] = array(
        'name' => "查询所有文章的收录情况",
        'type' => 'info',
    );
    $options[] = array(
        'script' => "<script>
        	jQuery(document).ready(function($){
	        	function seo_sl_cat(num){
	        	
	        		$.ajax({
		        		url:ajaxurl,
		        		type:'post',
		        		data:{'action':'seo_url_sl_cat',seo:1,seo_url_sl:1,num:num},
		        		dataType: 'json',
		        		success:function(data){
		        			var clock='';
		        				
		        			if(data.msg){
		        				var no=++data.num;
		        				$('.box_solid').append('<div>正在执行中，已检索'+2*no+'条...</div>');
		        				var clock = setInterval(seo_sl_cat(no), 10); 
		        			}else{
		        				if(typeof(clock) == undefined ){
									
		        				}else{
		        					clearInterval(clock);
		        				}
		        				$('.box_solid').css('display','none');
								alert('执行完成');
								location.reload();
		        			}
		        			
		        		}
		        	})
	        	}
				$('.seo_url_sl').click(function(){
					$('.box_solid').css('display','block');
					$('.box_solid').append('<div>正在执行中，已检索1条...</div>');
					seo_sl_cat(1);
				})
        	});
        </script>",
        'type' => 'js',
        
    );

     $options[] = array(
        'name' => "",
        'width'=>'50%',
        'min-height'=>'200px',
        'border'=>'1px solid #ccc',
        'display'=>'none',
        'class_name'=>'box_solid',
        'type' => 'div',
        
    );
    $options[] = array(
        'name' => "",
        'class_name'=>['seo_url_sl','',''],
        'std'=>['查询','一键推送未收录到熊掌号','一键推送未收录到百度站长'],
        'href'=>['javascript:;',admin_url( 'admin.php?page=seo&plts=1&type=xzh&wsl=1' ),admin_url( 'admin.php?page=seo&plts=1&type=zz&wsl=1' )],
        'type' => 'btn1',
        
    );
    $ysl_page = isset($_GET['ysl_page'])?$_GET['ysl_page']:0;
    $ysl_start = $ysl_page*35;
    
    $wsl_page = isset($_GET['wsl_page'])?$_GET['wsl_page']:0;
    $wsl_start = 35*$wsl_page;
    $ysl_total = count($wpdb->get_results('select * from '.$wpdb->prefix . 'posts where post_status="publish" and post_type="post" and seo_baidu_sl=1 ',ARRAY_A));
    $ysl = $wpdb->get_results('select * from '.$wpdb->prefix . 'posts where post_status="publish" and post_type="post" and seo_baidu_sl=1 limit '.$ysl_start.', 35',ARRAY_A);
    $wsl_total = count($wpdb->get_results('select * from '.$wpdb->prefix . 'posts where post_status="publish" and post_type="post" and seo_baidu_sl=0 ',ARRAY_A));
    $wsl = $wpdb->get_results('select * from '.$wpdb->prefix . 'posts where post_status="publish" and post_type="post" and seo_baidu_sl=0 limit '.$wsl_start.', 35',ARRAY_A);
    if($ysl_total){
	    $options[] = array(
	        'name' => '',
	        'key'=>$ysl,
	        'keys'=>$wsl,
	        'type' => 'table_two',
	        'page'=>$ysl_page+1,
	        'page_wsl'=>$wsl_page+1,
	        'count'=>ceil($ysl_total/35),
	        'count_wsl'=>ceil($wsl_total/35),
	       
	    );
    }
    return $options;
}

?>
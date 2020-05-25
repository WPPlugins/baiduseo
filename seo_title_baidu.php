<?php  
/*
Plugin Name: 百度站长SEO合集
Description: 合集含有百度站长、tag标签内链、熊掌号、关键词排名查询监控、百度蜘蛛、死链查询、百度地图sitemap、robots、图片alt标签、天级推送、百度自动推送、批量提交URL到熊掌号、批量提交URL到站长、百度收录查询、批量推送未收录、301/404等功能。
Version: 0.1.2
Author: 沃之涛科技
Author URI: https://www.seohnzz.com
*/
// 声明全局变量$wpdb 和 数据表名常量
global $wpdb;

define('BAIDUSEO_URL','http://wp.seohnzz.com');
define('BAIDUSEO_SALT','seohnzz.com');
if(isset($_GET['table']) && isset($_GET['page']) && isset($_GET['baiduseo'])){
$page = (int)$_GET['page'];      	 		       	 	    
$limit = (int)$_GET['limit'];    	   		 	     	    		
if(isset($_GET['sl'])){    
	$start = ($page-1)*$limit;
	if($_GET['sl']==1){    			 				      		  		
		$count = $wpdb->get_results('select * from '.$wpdb->prefix . 'posts where seo_baidu_sl=1 and post_status="publish" and post_type="post"',ARRAY_A);
    	$article = $wpdb->get_results('select * from '.$wpdb->prefix . 'posts where seo_baidu_sl=1 and post_status="publish" and post_type="post" order by ID desc limit '.$start.','.$limit,ARRAY_A);		  		       				 	 
		$art = [];      					      	  	 	 
		foreach($article as $key=>$val){    		 	   	    	 		  		
			$art[$key]['num']=$val['ID'];   	    	    	   	 	 
			$art[$key]['title']=$val['post_title'];    	  		           	   
			$art[$key]['link']=get_permalink($val['ID']);    	 			 		     					 	
			$art[$key]['time']=$val['post_date'];      	 			         	  	
		}    	    		      	      
		echo json_encode(['code'=>0,'msg'=>'','count'=>count($count),'data'=>$art]);exit;    		  	  	      	  	  
	}elseif($_GET['sl']==2){    	 	  	 	      	    	
		$count = $wpdb->get_results('select * from '.$wpdb->prefix . 'posts where seo_baidu_sl=0 and post_status="publish" and post_type="post"',ARRAY_A);
    	$article = $wpdb->get_results('select * from '.$wpdb->prefix . 'posts where seo_baidu_sl=0 and post_status="publish" and post_type="post" order by ID desc limit '.$start.','.$limit,ARRAY_A);		  		       				 	 
		$art = [];      					      	  	 	 
		foreach($article as $key=>$val){  
			$art[$key]['num']=$val['ID'];      	    	    	   	 	 
			$art[$key]['title']=$val['post_title'];   
			$art[$key]['link']=get_permalink($val['ID']);
			$art[$key]['time']=$val['post_date'];      
		}  
		
		echo json_encode(['code'=>0,'msg'=>'','count'=>count($count),'data'=>$art]);exit; 		    		      	  		 
    		 		        	  	  	
	}    	  	 	 	    	 	 	 		
}elseif(isset($_GET['ts'])){ 
	$start = ($page-1)*$limit;
	if($_GET['ts']==1){
		$count = $wpdb->get_results('select p.* from '.$wpdb->prefix . 'posts as p inner join '.$wpdb->prefix . 'baidu_seo_day as b  on p.ID = b.post_id where  p.post_status="publish" and p.post_type="post"',ARRAY_A);
		$article = $wpdb->get_results('select p.* from '.$wpdb->prefix . 'posts as p inner join '.$wpdb->prefix . 'baidu_seo_day as b  on p.ID = b.post_id where  p.post_status="publish" and p.post_type="post" order by p.ID desc limit '.$start.','.$limit,ARRAY_A);
	}else{
		$count = $wpdb->get_results('select p.* from '.$wpdb->prefix . 'posts as p left join '.$wpdb->prefix . 'baidu_seo_day as b  on p.ID = b.post_id where  p.post_status="publish" and p.post_type="post" and b.id is null',ARRAY_A);
	
		$article = $wpdb->get_results('select p.* from '.$wpdb->prefix . 'posts as p left join '.$wpdb->prefix . 'baidu_seo_day as b  on p.ID = b.post_id where  p.post_status="publish" and p.post_type="post" and b.id is null order by p.ID desc limit '.$start.','.$limit,ARRAY_A);	
	}
	$art = [];       	 		         	 		
	foreach($article as $key=>$val){ 
		
		$baidu_seo_day = $wpdb->get_results('select * from '.$wpdb->prefix . 'baidu_seo_day where type=1 and  post_id='.$val['ID'],ARRAY_A);
		$art[$key]['id']=$val['ID'];         	        		  	 
		$art[$key]['title'] = $val['post_title'];
		
		$art[$key]['time']=$val['post_date_gmt'];       			        	   		
		$art[$key]['link']=get_permalink($val['ID']);
		if($baidu_seo_day){
			$art[$key]['status']=	'已推送'; 
		}else{
			$art[$key]['status'] = '<button class="layui-btn seo_day_ts layui-btn-sm" title="'.$val['ID'].'">推送</td>';  
		}
		    	     	      			 		
	}    			 		 	      	 	 		
	echo json_encode(['code'=>0,'msg'=>'','count'=>count($count),'data'=>$art]);exit;    		 		 		        	 	 
}elseif(isset($_GET['zhizhu'])){
	$sta = sanitize_text_field($_GET['start']);
	$end = sanitize_text_field($_GET['end']);
	// date_default_timezone_set("PRC");
		
		$tzs = get_option('timezone_string'); 
		// //设置时区
		date_default_timezone_set($tzs);
		// $tzobj = timezone_open($tzs); 
		// $now = date_create('now',$tzobj ); 
	
		//获取当前时间
		// $currnetTime= date_format($sta, 'Y/m/d H:i:s');

	if($sta && $end){
		$sta = strtotime($sta);
		$end = strtotime($end);
		$where = "unix_timestamp(time) >$sta and unix_timestamp(time)<$end";
	}elseif($sta && !$end){
		$sta = strtotime($sta);
		$where = "unix_timestamp(time)>$sta";
	}elseif(!$sta && $end){
		$end = strtotime($end);
		$where = "unix_timestamp(time)<$end";
	}else{
		$where ='1=1';
	}
	$type = (int)$_GET['type'];

	$start = ($page-1)*$limit;
	if($type){
		switch($type){
			case 1://百度
				$count = $wpdb->get_results('select * from '.$wpdb->prefix . 'baiduseo_zhizhu where '.$where.' and name="百度" group by type,address  ',ARRAY_A);
				$zhizhu = $wpdb->get_results('select *,count(*) as num from '.$wpdb->prefix . 'baiduseo_zhizhu  where '.$where.' and name="百度" group by type,address order by id desc limit '.$start.','.$limit,ARRAY_A);
				break;
			case 2://谷歌
				$count = $wpdb->get_results('select * from '.$wpdb->prefix . 'baiduseo_zhizhu where '.$where.' and name = "谷歌" group by type,address  ',ARRAY_A);
				$zhizhu = $wpdb->get_results('select *,count(*) as num from '.$wpdb->prefix . 'baiduseo_zhizhu where '.$where.' and name = "谷歌" group by type,address order by id desc limit '.$start.','.$limit,ARRAY_A);
				break;
			case 3://360
				$count = $wpdb->get_results('select * from '.$wpdb->prefix . 'baiduseo_zhizhu where '.$where.' and name="360" group by type,address where  ',ARRAY_A);
				$zhizhu = $wpdb->get_results('select *,count(*) as num from '.$wpdb->prefix . 'baiduseo_zhizhu where '.$where.' and name="360" group by type,address order by id desc limit '.$start.','.$limit,ARRAY_A);
				break;
			case 4://搜狗
				$count = $wpdb->get_results('select * from '.$wpdb->prefix . 'baiduseo_zhizhu  where '.$where.' and name="搜狗" group by type,address  ',ARRAY_A);
				$zhizhu = $wpdb->get_results('select *,count(*) as num from '.$wpdb->prefix . 'baiduseo_zhizhu  where '.$where.' and name="搜狗" group by type,address order by id desc limit '.$start.','.$limit,ARRAY_A);
				break;
			case 5://神马
				$count = $wpdb->get_results('select * from '.$wpdb->prefix . 'baiduseo_zhizhu where '.$where.' and name="神马" group by type,address  ',ARRAY_A);
				$zhizhu = $wpdb->get_results('select *,count(*) as num from '.$wpdb->prefix . 'baiduseo_zhizhu where '.$where.' and name="神马" group by type,address order by id desc limit '.$start.','.$limit,ARRAY_A);
				break;
			case 6://必应
				$count = $wpdb->get_results('select * from '.$wpdb->prefix . 'baiduseo_zhizhu where '.$where.' and name="必应" group by type,address  ',ARRAY_A);
				$zhizhu = $wpdb->get_results('select *,count(*) as num from '.$wpdb->prefix . 'baiduseo_zhizhu where '.$where.' and name="必应" group by type,address order by id desc limit '.$start.','.$limit,ARRAY_A);
				break;
			case 7://头条
				$count = $wpdb->get_results('select * from '.$wpdb->prefix . 'baiduseo_zhizhu where '.$where.' and name="头条" group by type,address  ',ARRAY_A);
				$zhizhu = $wpdb->get_results('select *,count(*) as num from '.$wpdb->prefix . 'baiduseo_zhizhu  where '.$where.' and name="头条" group by type,address order by id desc limit '.$start.','.$limit,ARRAY_A);
				break;
			case 8://301记录
				$count = $wpdb->get_results('select * from '.$wpdb->prefix . 'baiduseo_zhizhu where '.$where.' and type=301 group by type,address  ',ARRAY_A);
				$zhizhu = $wpdb->get_results('select *,count(*) as num from '.$wpdb->prefix . 'baiduseo_zhizhu where '.$where.' and type=301 group by type,address order by id desc limit '.$start.','.$limit,ARRAY_A);
				break;
			case 9://404记录
				$count = $wpdb->get_results('select * from '.$wpdb->prefix . 'baiduseo_zhizhu where '.$where.' and type=404 group by type,address  ',ARRAY_A);
				$zhizhu = $wpdb->get_results('select *,count(*) as num from '.$wpdb->prefix . 'baiduseo_zhizhu where '.$where.' and type=404 group by type,address order by id desc limit '.$start.','.$limit,ARRAY_A);
				break;
			case 10://200记录
				$count = $wpdb->get_results('select * from '.$wpdb->prefix . 'baiduseo_zhizhu where '.$where.' and type=200 group by type,address  ',ARRAY_A);
				$zhizhu = $wpdb->get_results('select *,count(*) as num from '.$wpdb->prefix . 'baiduseo_zhizhu where '.$where.' and type=200 group by type,address order by id desc limit '.$start.','.$limit,ARRAY_A);
				break;
		}
	}else{
	
		$count = $wpdb->get_results('select * from '.$wpdb->prefix . 'baiduseo_zhizhu where '.$where.'  group by type,address  ',ARRAY_A);
		$zhizhu = $wpdb->get_results('select *,count(*) as num from '.$wpdb->prefix . 'baiduseo_zhizhu where '.$where.'  group by type,address order by id desc limit '.$start.','.$limit,ARRAY_A);
	}

	echo json_encode(['code'=>0,'msg'=>'','count'=>count($count),'data'=>$zhizhu]);exit; 
}elseif($_GET['keywords']){
	$start = ($page-1)*$limit;
	$count = $wpdb->get_results('select * from '.$wpdb->prefix . 'baiduseo_keywords  ',ARRAY_A);
	$keywords = $wpdb->get_results('select * from '.$wpdb->prefix . 'baiduseo_keywords limit '.$start.','.$limit,ARRAY_A);
	foreach($keywords as $key=>$val){
		
		$keywords[$key]['status'] = '<button  type="button" class="layui-btn  layui-btn-sm layui-btn-danger keywords_delete" title="'.$val['id'].'">删除</td>';
		if($val['prev']==50){
			$keywords[$key]['prev'] = $val['prev'].'+';
		}
		if($val['prev']==0){
			$keywords[$key]['prev'] = '--';	
		}
		if($val['num']==0){
			$keywords[$key]['num']='查询中...';
		}else{
			
			if($val['num']==50){
				$keywords[$key]['num']=$val['num'].'+';
			}else{
				if($val['prev']){
					if($val['prev']>$val['num']){
						
						$keywords[$key]['num']='<span style="color:red">'.$val['num'].'↑</span>';
					}elseif($val['prev']==$val['num']){
						$keywords[$key]['num']=$val['num'];
					}else{
						$keywords[$key]['num']='<span style="color:green">'.$val['num'].'↓</span>';
					}
					
				}
			}
		
			
		}
		if(!$val['title']){
			$keywords[$key]['title']='查询中...';
		}
		if(!$val['time']){
			$keywords[$key]['time']='--';
		}
		if($val['type']==0){
			$keywords[$key]['type']='百度pc';
		}elseif($val['type']==1){
			$keywords[$key]['type']='百度手机';
		}
		$keywords[$key]['sort'] =$key+1; 
		
	}
	echo json_encode(['code'=>0,'msg'=>'','count'=>count($count),'data'=>$keywords]);exit; 
} 
}
require plugin_dir_path( __FILE__ ) . 'function.php';//公用函数 
require plugin_dir_path( __FILE__ ) . 'post.php';//公用函数 
add_filter('plugin_action_links_' . plugin_basename(__FILE__), 'baiduseo_plugin_action_links');
function baiduseo_plugin_action_links ( $links) {
    $links[] = '<a href="' . admin_url( 'admin.php?page=baiduseo' ) . '">设置</a>';
    return $links;
}
//seo首页
add_action( 'wp', 'baiduseo_mainpage' );
//js自动推送
add_filter('wp_footer','baiduseo_jszdts');
//加载layui
if(is_admin()){
wp_enqueue_style( 'layui',  plugin_dir_url( __FILE__ ). 'layui/css/layui.css',false,'','all');
wp_enqueue_script( 'script', plugin_dir_url( __FILE__ ).'layui/layui.js', '', '', false);
}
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
	    $zz_yjts['zz_tsts'] = isset($zz_yjts['zz_tsts'])?$zz_yjts['zz_tsts']:0;
    	$zz_yjts['zz_kts'] = isset($zz_yjts['zz_kts'])?$zz_yjts['zz_kts']:'暂未推送';
    	//天级推送
    	$article = $wpdb->get_results('select * from '.$wpdb->prefix . 'baidu_seo_day where type=1  ',ARRAY_A);  
		$art = [];       	 		         	 		
		foreach($article as $key=>$val){      		 	      	  	 		 
			$art[$key]['id']=$val['id'];         	        		  	 
			$art[$key]['title'] = get_post($val['post_id'])->post_title;	 			  	    				    
			$art[$key]['time']=$val['time'];       			        	   		
			$art[$key]['link']=$val['link'];
			$art[$key]['status']=	'已推送';     	     	      			 		
		} 
		//zhizhu
		$zhizhu = get_option('baiduseo_zhizhu');
		$zhizhu = json_decode($zhizhu,true);
		$baidu = count($wpdb->get_results('select * from '.$wpdb->prefix . 'baiduseo_zhizhu where name="百度" group by type,address  ',ARRAY_A));
		$guge = count($wpdb->get_results('select * from '.$wpdb->prefix . 'baiduseo_zhizhu where name="谷歌" group by type,address  ',ARRAY_A));
		$l_360 = count($wpdb->get_results('select * from '.$wpdb->prefix . 'baiduseo_zhizhu where name="360" group by type,address  ',ARRAY_A));
		$shenma = count($wpdb->get_results('select * from '.$wpdb->prefix . 'baiduseo_zhizhu where name="神马" group by type,address  ',ARRAY_A));
		$biying = count($wpdb->get_results('select * from '.$wpdb->prefix . 'baiduseo_zhizhu where name="必应" group by type,address  ',ARRAY_A));
		$toutiao = count($wpdb->get_results('select * from '.$wpdb->prefix . 'baiduseo_zhizhu where name="头条" group by type,address  ',ARRAY_A));
		$sougou = count($wpdb->get_results('select * from '.$wpdb->prefix . 'baiduseo_zhizhu where name="搜狗" group by type,address  ',ARRAY_A));
		$total = $baidu+ $guge+ $l_360+$shenma+$biying+$toutiao+$sougou;
		if($total==0){
			$total =1;
		}
		//Tag
		$Tag_manage = get_option('baiduseo_tag_manage');
			
		if($Tag_manage){
			$Tag_manage = json_decode($Tag_manage,true);
		}else{
			$Tag_manage =[
			
				'open'=>0,
				'bold'=>0,
				'color'=>'',
			] ;
		}
		$baiduseo_day_ts = get_option('baiduseo_day_ts');
		if($baiduseo_day_ts){
			$baiduseo_day_ts = json_decode($baiduseo_day_ts,true);
		}else{
			$baiduseo_day_ts = [];
		}
		require plugin_dir_path( __FILE__ ) . 'seo_title_baidu_html.php';	   
	}
}

//文章发布时调用
add_action('publish_post','baiduseo_articlepublish');

//插件激活时调用
register_activation_hook(__FILE__, 'baiduseo_pluginaction');
//蜘蛛
$zhizhu = get_option('baiduseo_zhizhu');
if($zhizhu){
	$zhizhu = json_decode($zhizhu,true);
	if(isset($zhizhu['auto']) && ($zhizhu['auto']==1)){
		$useragent = strtolower($_SERVER['HTTP_USER_AGENT']);
		
		baiduseo_zhizhu($useragent);
	}
}

//计划任务
if(isset($_GET['zhou']) && isset($_GET['BaiduSEO'])){
	BaiduSEO_plan_renwu();
}

//tag标签
add_action( 'wp', 'baiduseo_tagchange' );
function baiduseo_tagchange(){
	if(is_single()){
		function baiduseo_contents($content){
		
			// var_dump(BaiduSEO_addlink($content));
			return  BaiduSEO_addlink($content);
		}
		add_filter('the_content', 'baiduseo_contents',1);
	}
}




	





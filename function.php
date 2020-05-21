<?php
//站长推送
function baiduseo_bdzzts($urls,$type=0,$datatype=1,$tishi=1,$count=0){
    global $wpdb;
    $baidu = get_option('seo_baidu_xzh');
    $baidu = json_decode($baidu,true);
    $api = "http://data.zz.baidu.com/urls?site={$baidu['zz_url']}&token={$baidu['tokens']}";
    $result = wp_remote_post($api,['body'=>implode("\n", $urls)]);
    $result = wp_remote_retrieve_body($result);
    $res = json_decode($result,true);
     if($datatype){
        if(isset($res['error'])){
        	if($tishi){
            echo json_encode(['msg'=>"推送失败，原因是{$res['message']}",'status'=>0]);exit;
        	}
        }elseif(isset($res['success'])){
            if(isset($res['not_same_site'])){
                $not_same_site = implode('\n',$res['not_same_site']);
                if($tishi){
                echo json_encode(['msg'=>"推送失败，原因是存在不是本站url:{$not_same_site}",'status'=>0]);exit;
                }
            }elseif(isset($res['not_valid'])){
                $not_valid = implode('\n',$res['not_valid']);
                if($tishi){
                echo json_encode(['msg'=>"推送失败，原因是不合法的url:{$not_valid}",'status'=>0]);exit;
                }
            }else{
            	$tzs = get_option('timezone_string'); 
				//设置时区
				$tzobj = timezone_open($tzs); 
				$now = date_create('now',$tzobj ); 
				//获取当前时间
				$currnetTime= date_format($now, 'Y/m/d H:i:s');
				
                foreach($urls as $key=>$val){
	                $data_array=[
	                    'time' => $currnetTime,
	                    'post_id'=>0,
	                    'link' => $val,
	                    'type' =>3
	                ];
	                $wpdb->insert($wpdb->prefix."baidu_seo_day",$data_array);
	            }
                if($type==1){
                	if($count>0){
                		$data['zz_tsts']=$count;
                	}else{
                		$data['zz_tsts']=$res['success'];
                	}
	               
	                $data['zz_kts']=$res['remain'];
	                $data['time']= $currnetTime;
	                $baidu = get_option('seo_baidu_zz_yjts');
	
	                if($baidu){
	                  update_option('seo_baidu_zz_yjts',json_encode($data));
	                }else{
	                  add_option('seo_baidu_zz_yjts',json_encode($data));
	                }
	            }
	            if($tishi){
                	if($count>0){
                		echo json_encode(['msg'=>"推送成功，推送了{$count}条,剩余配额{$res['remain']}条",'status'=>1]);exit;
                	}else{
                		echo json_encode(['msg'=>"推送成功，推送了{$res['success']}条,剩余配额{$res['remain']}条",'status'=>1]);exit;
                	}
                }
            }
        }
    }
   
}
//死链查询
function baiduseo_siliansc($page,$num,$silian_num=0){
	global $wpdb;    	   	  	    	 	 		  
    $seo_baidu_silian = get_option('seo_baidu_silian');  	 	 		 	    		 	 	  
    $silian = json_decode($seo_baidu_silian,true);
    $tzs = get_option('timezone_string'); 
	//设置时区
	$tzobj = timezone_open($tzs); 
	$now = date_create('now',$tzobj ); 
	//获取当前时间
	$currnetTime= date_format($now, 'Y/m/d H:i:s');
	 $defaults = array(
        'timeout' => 3,
        'redirection' => 3,
        'user-agent' => 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_12_4) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/57.0.2987.133 Safari/537.36',
        'sslverify' => FALSE,
    );
    if(isset($silian['site_auto']) && ($silian['site_auto']==1)){     	   	       	  	 	 
          	   			      	     
        $data = [      	 	 		    		 	 			
            'site_auto'=>$silian['site_auto'],     	 		 		    		 		 		
            'silian_url'=>get_option('siteurl'). '/silian.xml',      	 		      							 
            'silian_htmlurl'=>get_option('siteurl').'/silian.html',     	 			 	     		 	   
            'time'=>$currnetTime    	 	 		     	 	   	 
        ];
       
        $count = $wpdb->get_results('select * from '.$wpdb->prefix . 'posts where post_status="publish" and post_type="post" ',ARRAY_A);
        $percent = round(100*$page*$num/count($count),2).'%';
        $start = ($page-1)*$num;
        $article=$wpdb->get_results('select * from '.$wpdb->prefix . 'posts where post_status="publish" and post_type="post" limit '.$start.' , '.$num,ARRAY_A); 
    	if($page==1){
    		$xml = "<?xml version=\"1.0\" encoding=\"utf-8\"?>\n";
	        $xml .= "<urlset>\n";
	        $html = "<!DOCTYPE html>\n<html>\n<head>\n<meta charset='utf-8'>\n</head>\n<body>\n<ol>";
	        file_put_contents('../silian.xml',$xml);
	        file_put_contents('../silian.html',$html);
    	}
       
	    $xml1= '';
	    $html1 ='';
	   
	    if($article){
	    	foreach($article as $key=>$val){
	        	$result = wp_remote_get(get_permalink($val["ID"]),$defaults);
	        	$code =  $result['response']['code'];
	        	
	            if($code=="404"){
	            	$silian_num = 1;
		            if(strtotime(date('Y-m-d 00:00:00'))<strtotime($val['post_date_gmt'])){
		              
		                $xml1 .= "<url>\n";
		                $xml1 .= "<loc>".get_permalink($val["ID"])."</loc>\n";
		                $xml1 .= "<lastmod>{$val['post_date_gmt']}</lastmod>\n";
		                $xml1 .= "<changefreq>monthly</changefreq>\n";
		                $xml1 .= "<priority>0.9</priority>\n";
		                $xml1 .= "</url>\n";
		            }else{
		               
		                $xml1 .= "<url>\n";
		                $xml1 .= "<loc>".get_permalink($val["ID"])."</loc>\n";
		                $xml1 .= "<lastmod>{$val['post_date_gmt']}</lastmod>\n";
		                $xml1 .= "<changefreq>monthly</changefreq>\n";
		                $xml1 .= "<priority>0.5</priority>\n";
		                $xml1 .= "</url>\n";
		              
		            } 
		            $html1 .="<li><a href='".get_permalink($val["ID"])."'>{$val['post_title']}</a></li>\n";
	            }
	           
	        }
	        if($xml1){
	        	 file_put_contents('../silian.xml',$xml1,FILE_APPEND);
	        }
	        if($html1){
	        	file_put_contents('../silian.html',$html1,FILE_APPEND);
	        }
	        echo json_encode(['msg'=>4,'silian_num'=>$silian_num,'silian'=>$num,'page'=>$page,'percent'=>$percent]);exit;
	    }else{
	    
	    	if($silian_num==1){
	    		 $xml2 ='</urlset>';
        		 $html2 ="</ol>\n</body>\n</html>";
        		 file_put_contents('../silian.xml',$xml2,FILE_APPEND);
        		 file_put_contents('../silian.html',$html2,FILE_APPEND);
        		 update_option('seo_baidu_silian',json_encode($data));
        		 echo json_encode(['msg'=>1]);exit;
	    	}else{
	    		$data = [];
	        	update_option('seo_baidu_silian',json_encode($data));
		        echo json_encode(['msg'=>2]);exit;
	    	}
	    }
    }
    echo json_encode(['msg'=>1]);exit;
}
//seo js自动推送
function baiduseo_jszdts(){

     $baidu = get_option('seo_baidu_xzh');
     $baidu = json_decode($baidu,true);
     $content ='';
     if(isset($baidu['js_zd'])){
        $content .= $baidu['js_zd'];
     }
     echo  $content;
}
//文章发布时的调用
function  baiduseo_articlepublish($post_ID){
    global $wpdb;
    //周级推送
    $url = get_permalink($post_ID);
    $urls =explode(',',$url);
    $day = get_option('baiduseo_day_ts');
	if($day){
		$day = json_decode($day,true);
		if(isset($day['auto']) && ($day['auto']==1)){
			 baiduseo_bddayts($urls,$post_ID,0);	
		}	
	}
	$baidu = get_option('seo_baidu_xzh');
    $baidu = json_decode($baidu,true);
    if(isset($baidu['auto']) && ($baidu['auto']==1)){
    	baiduseo_bdzhouts($urls,0,1,0);
	    // //站长自动推送
	    baiduseo_bdzzts($urls,0,1,0);
    }
    
    $seo_baidu_sitemap = get_option('seo_baidu_sitemap');
    $sitemap = json_decode($seo_baidu_sitemap,true); 
    if(isset($sitemap['open']) && ($sitemap['open']==1)){
    	baiduseo_sitemapsc_1();
    }
}
//文章生成是sitemap自动生成
function baiduseo_sitemapsc_1(){
	global $wpdb;
      //sitemap生成
    $sitemap = get_option('seo_baidu_sitemap');
    $sitemap = json_decode($sitemap,true);
    $tzs = get_option('timezone_string'); 
	//设置时区
	$tzobj = timezone_open($tzs); 
	$now = date_create('now',$tzobj ); 
	//获取当前时间
	$currnetTime= date_format($now, 'Y/m/d H:i:s');
    if(isset($sitemap['site_auto']) && ($sitemap['site_auto']==1)){
    	$data = [    						      			  	 	
            'site_auto'=>$sitemap['site_auto'],      		 		     			 	  	
            'open'=>  $sitemap['open'],         	 	  	  
            'time'=>$currnetTime,  	   			    	 				  
        ];    
    	
        $article = $wpdb->get_results('select * from '.$wpdb->prefix . 'posts where post_status="publish" and post_type="post" order by post_date_gmt desc',ARRAY_A);
        for($i=1;$i<=ceil(count($article)/5000);$i++){
        	if($i>1){
				$j = $i-1;
				$data['sitemap_url'][]=get_option('siteurl').'/sitemap'.$j.'.xml';      			  	        	 		
	            $data['sitemap_htmlurl'][]=get_option('siteurl').'/sitemap'.$j.'.html';
			}else{
				$data['sitemap_url'][]=get_option('siteurl').'/sitemap.xml';      			  	        	 		
	            $data['sitemap_htmlurl'][]=get_option('siteurl').'/sitemap.html';
	            
			}
			 $xml = "<?xml version=\"1.0\" encoding=\"utf-8\"?>\n";
	         $xml .= "<urlset>\n";
	         $html = "<!DOCTYPE html>\n<html>\n<head>\n<meta charset='utf-8'>\n</head>\n<body>\n<ol>";
	         $article2 = array_slice($article,($i-1)*5000,5000);
	         if($i==1){
	         	$xml .= "<url>\n";
                $xml .= "<loc>".get_option('siteurl')."</loc>\n";
                $xml .= "<lastmod>{$currnetTime}</lastmod>\n";
                $xml .= "<changefreq>daily</changefreq>\n";
                $xml .= "<priority>1.0</priority>\n";
                $xml .= "</url>\n";
                $html .="<li><a href='".get_option('siteurl')."'>首页</a></li>\n";
	         }
	         foreach($article2 as $key=>$val){
	            
	            if(strtotime(date('Y-m-d 00:00:00'))<strtotime($val['post_date_gmt'])){
	              
	                $xml .= "<url>\n";
	                $xml .= "<loc>".get_permalink($val["ID"])."</loc>\n";
	                $xml .= "<lastmod>{$val['post_date_gmt']}</lastmod>\n";
	                $xml .= "<changefreq>monthly</changefreq>\n";
	                $xml .= "<priority>0.7</priority>\n";
	                $xml .= "</url>\n";
	            }else{
	               
	                $xml .= "<url>\n";
	                $xml .= "<loc>".get_permalink($val["ID"])."</loc>\n";
	                $xml .= "<lastmod>{$val['post_date_gmt']}</lastmod>\n";
	                $xml .= "<changefreq>monthly</changefreq>\n";
	                $xml .= "<priority>0.5</priority>\n";
	                $xml .= "</url>\n";
	              
	            } 
	            $html .="<li><a href='".get_permalink($val["ID"])."'>{$val['post_title']}</a></li>\n";
	           
	        }
	        $xml .='</urlset>';
	        $html .="</ol>\n</body>\n</html>";
	        if($i>1){
	        	$j= $i-1;
	        	 file_put_contents('../sitemap'.$j.'.xml',$xml);
	        	file_put_contents('../sitemap'.$j.'.html',$html);
	        }else{
	        	 file_put_contents('../sitemap.xml',$xml);
	        
	        	file_put_contents('../sitemap.html',$html);
	        }
	        
        }
	    update_option('seo_baidu_sitemap',json_encode($data));
    }    
}
//sitamap自动生成
function  baiduseo_sitemapsc($page=1){
    global $wpdb;
      //sitemap生成
    $sitemap = get_option('seo_baidu_sitemap');
    $sitemap = json_decode($sitemap,true);
    
    $tzs = get_option('timezone_string'); 
	//设置时区
	$tzobj = timezone_open($tzs); 
	$now = date_create('now',$tzobj ); 
	//获取当前时间
	$currnetTime= date_format($now, 'Y/m/d H:i:s');
    if(isset($sitemap['site_auto']) && ($sitemap['site_auto']==1)){
    	$data = $sitemap;
    	$data['time'] = $currnetTime;
    	if($page == 1){
        	$data['sitemap_url'] = [];
        	$data['sitemap_htmlurl'] = [];
        }
        if($page>1){
        	$page1 = $page-1;
	        $data['sitemap_url'][] = get_option('siteurl'). '/sitemap'.$page1.'.xml';
	        $data['sitemap_htmlurl'][] = get_option('siteurl').'/sitemap'.$page1.'.html';
        }else{
        	 $data['sitemap_url'][] = get_option('siteurl'). '/sitemap.xml';
	        $data['sitemap_htmlurl'][] = get_option('siteurl').'/sitemap.html';
        }
        $start = 5000*($page-1);
        $article = $wpdb->get_results('select * from '.$wpdb->prefix . 'posts where post_status="publish" and post_type="post" order by post_date_gmt desc limit '.$start.', 5000',ARRAY_A);
        
        if($article){
        
	        $xml = "<?xml version=\"1.0\" encoding=\"utf-8\"?>\n";
	         $xml .= "<urlset>\n";
	           $html = "<!DOCTYPE html>\n<html>\n<head>\n<meta charset='utf-8'>\n</head>\n<body>\n<ol>";
	           if($page==1){
	        		$xml .= "<url>\n";
	                $xml .= "<loc>".get_option('siteurl')."</loc>\n";
	                $xml .= "<lastmod>{$currnetTime}</lastmod>\n";
	                $xml .= "<changefreq>daily</changefreq>\n";
	                $xml .= "<priority>1.0</priority>\n";
	                $xml .= "</url>\n";
	                $html .="<li><a href='".get_option('siteurl')."'>首页</a></li>\n";
	           }
	        foreach($article as $key=>$val){
	            if(strtotime(date('Y-m-d 00:00:00'))<strtotime($val['post_date_gmt'])){
	              
	                $xml .= "<url>\n";
	                $xml .= "<loc>".get_permalink($val["ID"])."</loc>\n";
	                $xml .= "<lastmod>{$val['post_date_gmt']}</lastmod>\n";
	                $xml .= "<changefreq>monthly</changefreq>\n";
	                $xml .= "<priority>0.7</priority>\n";
	                $xml .= "</url>\n";
	            }else{
	               
	                $xml .= "<url>\n";
	                $xml .= "<loc>".get_permalink($val["ID"])."</loc>\n";
	                $xml .= "<lastmod>{$val['post_date_gmt']}</lastmod>\n";
	                $xml .= "<changefreq>monthly</changefreq>\n";
	                $xml .= "<priority>0.5</priority>\n";
	                $xml .= "</url>\n";
	              
	            } 
	            $html .="<li><a href='".get_permalink($val["ID"])."'>{$val['post_title']}</a></li>\n";
	           
	        }
	        $xml .='</urlset>';
	        $html .="</ol>\n</body>\n</html>";
	        if($page>1){
        		$page1 = $page-1;
        		 file_put_contents('../sitemap'.$page1.'.xml',$xml);
	        	 file_put_contents('../sitemap'.$page1.'.html',$html);
        		
	        }else{
	        	file_put_contents('../sitemap.xml',$xml);
	        	file_put_contents('../sitemap.html',$html);
	        }
	        update_option('seo_baidu_sitemap',json_encode($data));
	        echo json_encode(['msg'=>1,'num'=>$page,'open'=>$data['open']]);exit; 
        }else{
        	echo json_encode(['msg'=>0]);exit;  
        }
    }else{
    	echo json_encode(['msg'=>0]);exit;
    }
  
   
}

//插件激活时创建数据表
function baiduseo_pluginaction() {
    global $wpdb;
    $charset_collate = '';

    if (!empty($wpdb->charset)) {
      $charset_collate = "DEFAULT CHARACTER SET {$wpdb->charset}";
    }

    if (!empty( $wpdb->collate)) {
      $charset_collate .= " COLLATE {$wpdb->collate}";
    }

    $sql = "CREATE TABLE " . $wpdb->prefix . "baidu_seo_day (
        id int(10) NOT NULL AUTO_INCREMENT,
        time timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
        post_id int(10) NOT NULL,
        link text NOT NULL,
        type int NOT NULL DEFAULT 1,
        UNIQUE KEY id (id)
    ) $charset_collate;";
	$sql1 = "CREATE TABLE " . $wpdb->prefix . "baiduseo_zhizhu   (
        id int(10) NOT NULL AUTO_INCREMENT,
        name varchar(100) NOT NULL ,
        ip varchar(100) NOT NULL,
        time timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
        address text NOT NULL,
        type int NOT NULL DEFAULT 200,
        UNIQUE KEY id (id)
    ) $charset_collate;";
    $sql2 = "CREATE TABLE " . $wpdb->prefix . "baiduseo_keywords   (
        id int(10) NOT NULL AUTO_INCREMENT,
        keywords varchar(255) ,
        title varchar(255) ,
        post_time timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
    	time timestamp ,
        num int  NOT NULL DEFAULT 0,
        prev int  NOT NULL DEFAULT 0,
        type int NOT NULL DEFAULT 0,
        UNIQUE KEY id (id)
    ) $charset_collate;";
    require_once( ABSPATH . 'wp-admin/includes/upgrade.php' );
    dbDelta($sql);
    dbDelta($sql1);
    dbDelta($sql2);
    $wpdb->query(' ALTER TABLE '.$wpdb->prefix.'posts ADD COLUMN `seo_baidu_sl` int(10) DEFAULT 0');
    $wpdb->query(' ALTER TABLE '.$wpdb->prefix.'terms ADD COLUMN `tag_link` varchar(255) DEFAULT ""');
    $wpdb->query(' ALTER TABLE '.$wpdb->prefix.'baiduseo_keywords ADD COLUMN `type` int(10) DEFAULT 0');
}

//文章页添加天级推送
function baiduseo_dayts($aioseopc){
    $aioseopc['seotitle'] = '天级推送';
    return $aioseopc;
}
function  baiduseo_articledayset($column_name,$post_id){ 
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

//授权
function baiduseo_paymoney($root){
	$data =  $_SERVER['SERVER_NAME'];
	$url = BAIDUSEO_URL.$root."?url={$data}&type=1&url1=".md5($data.BAIDUSEO_SALT);
	$result = wp_remote_get($url);
    $content = wp_remote_retrieve_body($result);
	$content = json_decode($content,true);
	if($content['status']==1){
		return $content;
	}

}

//百度收录查询
function baiduseo_baiduquery($url,$post_title,$in_cron = false){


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
	// $search_url = 'http://www.baidu.com/s?ie=utf-8&f=8&rsv_bp=1&ch=&tn=baiduerr&bar=&wd='.urlencode($url);
    if($host && $post_title){
        $post_title = mb_substr($post_title,0,20);

        $search_url = 'https://www.baidu.com/s?q1=&q2='.urlencode($post_title).'&q3=&q4=&gpc=stf&ft=&q5=1&q6='.$host.'&tn=baiduadv';
        $search_url2 = 'http://www.baidu.com/s?ie=utf-8&f=8&rsv_bp=1&ch=&tn=baiduerr&bar=&wd='.urlencode($url);
    }else{
        $search_url = 'http://www.baidu.com/s?ie=utf-8&f=8&rsv_bp=1&ch=&tn=baiduerr&bar=&wd='.urlencode($url);
    }
	 //do{
        
  //      $http = wp_remote_get($search_url,$defaults);

  //      if(wp_remote_retrieve_response_code($http)!=200){
  //          return -1;
  //          break;
  //      }
  //      $body = wp_remote_retrieve_body($http);
  //      if(!$body){
  //          return 0;
  //          break;
  //      }
  //      if(preg_match('#提交网址.+?给我们#is',$body)){
  //          break;
  //      }
  //      if(preg_match('#没有找到该URL#is',$body)){
           
  //          break;
  //      }


  //      if(preg_match('#<title>百度安全验证</title>#is',$body)){
           
  //          return 0;
  //          break;
  //      }

  //      if(preg_match('#没有找到与#i',$body)){
            
  //          break;
  //      }
  //      return 1;

  //  }while(false);

    do{

        $http = wp_remote_get($search_url,$defaults);

        if(200 == $http['response']['code'] && preg_match('#<title>百度安全验证</title>#is',$http['body'])){
            break;
        }

      if(!is_wp_error($http) && 200 == $http['response']['code'] && !preg_match('#没有找到#is',$http['body']) && preg_match('#百度快照#is',$http['body'])){
            return true;
        }
    }while(false);

    if($search_url2 && !$in_cron){

        sleep(1);
        $http = wp_remote_get($search_url2,$defaults);

        if(preg_match('#<title>百度安全验证</title>#is',$http['body'])){
            return false;
        }

        if(!is_wp_error($http) && 200 == $http['response']['code'] && !preg_match('#没有找到#is',$http['body']) && preg_match('#百度快照#is',$http['body'])){
            return true;
        }
    }

    return 0;
}

//所有文章添加img标签添加alt属性
function baiduseo_altarticlechange($type){
    global $wpdb;
    $alt = get_option('seo_alt_auto');
    if($alt!=null){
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
    echo json_encode(['msg'=>1]);exit;
}

//一键推送&熊掌号
function baiduseo_pltsxzhzz($type,$wsl=0){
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
    	$count = count($urls);
    	if($count<2000){
    		baiduseo_bdzhouts($urls,1);exit;
    	}
    	for( $i=0;$i<ceil($count/1500);$i++){
    		$start = $i*1500;
    		$url = array_slice($urls,$start,1500);
    		if($i+1==ceil($count/1500)){
    			baiduseo_bdzhouts($url,1,1,1,$count);
    		}else{
    			baiduseo_bdzhouts($url,1,1,0);	
    		}
    	}
    }elseif($type==1){
    	$count = count($urls);
    
    	if($count<2000){
    		baiduseo_bdzzts($urls,1);exit;
    	}
    	for( $i=0;$i<ceil($count/1500);$i++){
    		$start = $i*1500;
    		$url = array_slice($urls,$start,1500);
    		
    		if($i+1==ceil($count/1500)){
    			baiduseo_bdzzts($url,1,1,1,$count);
    		}else{
    			baiduseo_bdzzts($url,1,1,0);	
    		}
    	}
    }
}
function baiduseo_pltsxzhzz_1($type,$wsl=0,$num,$page,$shyu=0){
	global $wpdb;

	$no = $page*($num-1); 
	 if($wsl==1){
	 	
    	$count = $wpdb->get_results('select * from '.$wpdb->prefix . 'posts where post_status="publish" and post_type="post" and  seo_baidu_sl=0',ARRAY_A);
    	$article =  $wpdb->get_results('select * from '.$wpdb->prefix . 'posts where post_status="publish" and post_type="post" and  seo_baidu_sl=0 limit '.$no.' ,'.$page,ARRAY_A);
    }else{
    
    	$count = $wpdb->get_results('select * from '.$wpdb->prefix . 'posts where post_status="publish" and post_type="post"',ARRAY_A);
    	$article = $wpdb->get_results('select * from '.$wpdb->prefix . 'posts where post_status="publish" and post_type="post" limit '.$no.' ,'.$page,ARRAY_A);
    	
    }
    $count = count($count);
    $urls = [];
    foreach($article as $key=>$val){
        $urls[] = get_permalink($val["ID"]);
    }
    $baidu = get_option('seo_baidu_xzh');
    $baidu = json_decode($baidu,true);
    
    if($type==0){
    	
    	if($article){
		    $api = 'http://data.zz.baidu.com/urls?appid='.$baidu['appid'].'&token='.$baidu['token'].'&type=batch';
		    $result = wp_remote_post($api,['body'=>implode("\n", $urls)]);
		    $result = wp_remote_retrieve_body($result);
		    $res = json_decode($result,true);
		    if(isset($res['error'])){
	            echo json_encode(['msg'=>"推送失败，原因是{$res['message']}",'status'=>0]);exit;
	        }elseif(isset($res['success'])){
	            if(isset($res['not_same_site'])){
	                $not_same_site = implode('\n',$res['not_same_site']);
	                echo json_encode(['msg'=>"推送失败，原因是存在不是本站url:{$not_same_site}",'status'=>0]);exit;
	            }elseif(isset($res['not_valid'])){
	                $not_valid = implode('\n',$res['not_valid']);
	                echo json_encode(['msg'=>"推送失败，原因是不合法的url:{$not_valid}",'status'=>0]);exit;
	            }else{
	            	$tzs = get_option('timezone_string'); 
					//设置时区
					$tzobj = timezone_open($tzs); 
					$now = date_create('now',$tzobj ); 
					//获取当前时间
					$currnetTime= date_format($now, 'Y/m/d H:i:s');
	                foreach($urls as $key=>$val){
		                $data_array=[
		                    'time' =>$currnetTime,
		                    'post_id'=>0,
		                    'link' => $val,
		                    'type' =>2
		                ];
		                $wpdb->insert($wpdb->prefix."baidu_seo_day",$data_array);
		            }
	                if($wsl==0){
	                	if($count>0){
	                		$data['xzh_tsts']=$count;
	                	}else{
	                		$data['xzh_tsts']=$res['success_batch'];
	                	}
		                $data['xzh_kts']=$res['remain_batch'];
		                $data['time']= $currnetTime;
		                $baidu = get_option('seo_baidu_xzh_yjts');
		
		                if($baidu){
		                  update_option('seo_baidu_xzh_yjts',json_encode($data));
		                }else{
		                  add_option('seo_baidu_xzh_yjts',json_encode($data));
		                }
		            }
		           
		            echo json_encode(['msg'=>1,'num'=>$num,'percent'=>round(100*($no+count($article))/$count,2).'%','status'=>1,'shyu'=>$res['remain_batch']]);exit; 
		            
	            
	            }
	        }
    	}else{
    		echo json_encode(['msg'=>"推送成功，推送成功：{$count}条，剩余配额：{$shyu}条",'status'=>0]);exit;
    	}
    }elseif($type==1){
    	
    	if($article){
	    	$baidu = get_option('seo_baidu_xzh');
		    $baidu = json_decode($baidu,true);
		    $api = "http://data.zz.baidu.com/urls?site={$baidu['zz_url']}&token={$baidu['tokens']}";
		    $result = wp_remote_post($api,['body'=>implode("\n", $urls)]);
		    $result = wp_remote_retrieve_body($result);
		    $res = json_decode($result,true);
	        if(isset($res['error'])){
	            echo json_encode(['msg'=>"推送失败，原因是{$res['message']}",'status'=>0]);exit;
	        }elseif(isset($res['success'])){
	            if(isset($res['not_same_site'])){
	                $not_same_site = implode('\n',$res['not_same_site']);
	                echo json_encode(['msg'=>"推送失败，原因是存在不是本站url:{$not_same_site}",'status'=>0]);exit;
	            }elseif(isset($res['not_valid'])){
	                $not_valid = implode('\n',$res['not_valid']);
	                echo json_encode(['msg'=>"推送失败，原因是不合法的url:{$not_valid}",'status'=>0]);exit;
	            }else{
	            	$tzs = get_option('timezone_string'); 
					//设置时区
					$tzobj = timezone_open($tzs); 
					$now = date_create('now',$tzobj ); 
					//获取当前时间
					$currnetTime= date_format($now, 'Y/m/d H:i:s');
					
	                foreach($urls as $key=>$val){
		                $data_array=[
		                    'time' => $currnetTime,
		                    'post_id'=>0,
		                    'link' => $val,
		                    'type' =>3
		                ];
		                $wpdb->insert($wpdb->prefix."baidu_seo_day",$data_array);
		            }
	                if($wsl==0){
	                	if($count>0){
	                		$data['zz_tsts']=$count;
	                	}else{
	                		$data['zz_tsts']=$res['success'];
	                	}
		               
		                $data['zz_kts']=$res['remain'];
		                $data['time']= $currnetTime;
		                $baidu = get_option('seo_baidu_zz_yjts');
		
		                if($baidu){
		                  update_option('seo_baidu_zz_yjts',json_encode($data));
		                }else{
		                  add_option('seo_baidu_zz_yjts',json_encode($data));
		                }
		            }
	            	echo json_encode(['msg'=>1,'num'=>$num,'percent'=>round(100*($no+count($article))/$count,2).'%','shyu'=>$res['remain'],'status'=>1]);exit; 
	            }
	        }
        }else{
        	echo json_encode(['msg'=>"推送成功，推送成功：{$count}条，剩余配额：{$shyu}条",'status'=>0]);exit;
        }
    }
    
}
//天级推送提交
function baiduseo_bddayts($urls,$post_id,$tishi=1){
    global $wpdb;
    $baidu = get_option('seo_baidu_xzh');
    $baidu = json_decode($baidu,true);
    $api = 'http://data.zz.baidu.com/urls?appid='.$baidu['appid'].'&token='.$baidu['token'].'&type=realtime';
    $result = wp_remote_post($api,['body'=>implode("\n", $urls)]);
    $result = wp_remote_retrieve_body($result);
    $res = json_decode($result,true);
    if(isset($res['error'])){
    	$api = "http://data.zz.baidu.com/urls?site={$baidu['zz_url']}&token={$baidu['tokens']}&type=daily";
    	$result = wp_remote_post($api,['body'=>implode("\n", $urls)]);
    	$result = wp_remote_retrieve_body($result);
        $res = json_decode($result,true);
        if(isset($res['error'])){
        	if($tishi==1){
        		echo json_encode(['msg'=>"推送失败，请检查您的熊掌号信息及站长信息是否正确，如有疑问可联系客服。",'status'=>0]);exit;
        	}
        }elseif(isset($res['success'])){
	        if(isset($res['not_same_site'])){
	            $not_same_site = implode('\n',$res['not_same_site']);
	            if($tishi==1){
	            	echo "<script>alert('推送失败，原因是存在不是本站url:{$not_same_site}');</script>";
	            }
	        }elseif(isset($res['not_valid'])){
	            $not_valid = implode('\n',$res['not_valid']);
	             if($tishi==1){
	            	echo json_encode(['msg'=>"推送失败，原因是不合法的url:{$not_valid}",'status'=>0]);exit;
	             }
	        }else{
	        	 $tzs = get_option('timezone_string'); 
				//设置时区
				$tzobj = timezone_open($tzs); 
				$now = date_create('now',$tzobj ); 
				//获取当前时间
				$currnetTime= date_format($now, 'Y/m/d H:i:s');
	            $data_array=[
	                'time' => $currnetTime,
	                'post_id'=>intval($post_id),
	                'link' => $urls[0]
	            ];
				if($res['remain_daily']==0){
					 if($tishi==1){
						echo json_encode(['msg'=>"配额超出，请勿重复提交！",'status'=>1]);exit;
					 }
				}else{
					$wpdb->insert($wpdb->prefix."baidu_seo_day",$data_array);
					if($tishi==1){
	            		echo json_encode(['msg'=>"推送成功,剩余配额：{$res['remain_daily']}条",'status'=>1]);exit;
					}
				}
	            
	        }
	    }
    }elseif(isset($res['success'])){
        if(isset($res['not_same_site'])){
            $not_same_site = implode('\n',$res['not_same_site']);
            if($tishi==1){
            	echo "<script>alert('推送失败，原因是存在不是本站url:{$not_same_site}');</script>";
            }
        }elseif(isset($res['not_valid'])){
            $not_valid = implode('\n',$res['not_valid']);
            if($tishi==1){
            	echo json_encode(['msg'=>"推送失败，原因是不合法的url:{$not_valid}",'status'=>0]);exit;
            }
        }else{
        	 $tzs = get_option('timezone_string'); 
			//设置时区
			$tzobj = timezone_open($tzs); 
			$now = date_create('now',$tzobj ); 
			//获取当前时间
			$currnetTime= date_format($now, 'Y/m/d H:i:s');
            $data_array=[
                'time' => $currnetTime,
                'post_id'=>intval($post_id),
                'link' => $urls[0]
            ];
			if($res['remain_realtime']==0){
				$api = "http://data.zz.baidu.com/urls?site={$baidu['zz_url']}&token={$baidu['tokens']}&type=daily";
		    	$result = wp_remote_post($api,['body'=>implode("\n", $urls)]);
		    	$result = wp_remote_retrieve_body($result);
		        $res = json_decode($result,true);
		        if(isset($res['error'])){
		        	if($tishi==1){
		        	echo json_encode(['msg'=>"推送失败，请检查您的熊掌号信息及站长信息是否正确，如有疑问可联系客服。",'status'=>0]);exit;
		        	}
		        }elseif(isset($res['success'])){
			        if(isset($res['not_same_site'])){
			            $not_same_site = implode('\n',$res['not_same_site']);
			            if($tishi==1){
			            echo "<script>alert('推送失败，原因是存在不是本站url:{$not_same_site}');</script>";
			            }
			        }elseif(isset($res['not_valid'])){
			            $not_valid = implode('\n',$res['not_valid']);
			            if($tishi==1){
			            echo json_encode(['msg'=>"推送失败，原因是不合法的url:{$not_valid}",'status'=>0]);exit;
			            }
			        }else{
			        	 $tzs = get_option('timezone_string'); 
						//设置时区
						$tzobj = timezone_open($tzs); 
						$now = date_create('now',$tzobj ); 
						//获取当前时间
						$currnetTime= date_format($now, 'Y/m/d H:i:s');
			            $data_array=[
			                'time' => $currnetTime,
			                'post_id'=>intval($post_id),
			                'link' => $urls[0]
			            ];
						if($res['remain_daily']==0){
							if($tishi==1){
							echo json_encode(['msg'=>"配额超出，请勿重复提交！",'status'=>1]);exit;
							}
						}else{
							$wpdb->insert($wpdb->prefix."baidu_seo_day",$data_array);
							if($tishi==1){
			            	echo json_encode(['msg'=>"推送成功,剩余配额：{$res['remain_daily']}条",'status'=>1]);exit;
							}
						}
			            
			        }
			    }
			}else{
				$wpdb->insert($wpdb->prefix."baidu_seo_day",$data_array);

            	echo json_encode(['msg'=>"推送成功,剩余配额：{$res['remain_realtime']}条",'status'=>1]);exit;
			}
            
        }
    }
  
}

//周级提交
function baiduseo_bdzhouts($urls,$type=0,$datatype=1,$tishi=1,$count=0){
     global $wpdb;
    $baidu = get_option('seo_baidu_xzh');
    $baidu = json_decode($baidu,true);
    $api = 'http://data.zz.baidu.com/urls?appid='.$baidu['appid'].'&token='.$baidu['token'].'&type=batch';
    $result = wp_remote_post($api,['body'=>implode("\n", $urls)]);
    $result = wp_remote_retrieve_body($result);
    $res = json_decode($result,true);
    if($datatype){

        if(isset($res['error'])){
        	if($tishi){
            echo json_encode(['msg'=>"推送失败，原因是{$res['message']}",'status'=>0]);exit;
        	}
        }elseif(isset($res['success'])){
            if(isset($res['not_same_site'])){
                $not_same_site = implode('\n',$res['not_same_site']);
                if($tishi){
                echo json_encode(['msg'=>"推送失败，原因是存在不是本站url:{$not_same_site}",'status'=>0]);exit;
                }
            }elseif(isset($res['not_valid'])){
                $not_valid = implode('\n',$res['not_valid']);
                if($tishi){
                echo json_encode(['msg'=>"推送失败，原因是不合法的url:{$not_valid}",'status'=>0]);exit;
                }
            }else{
            	$tzs = get_option('timezone_string'); 
				//设置时区
				$tzobj = timezone_open($tzs); 
				$now = date_create('now',$tzobj ); 
				//获取当前时间
				$currnetTime= date_format($now, 'Y/m/d H:i:s');
                foreach($urls as $key=>$val){
	                $data_array=[
	                    'time' =>$currnetTime,
	                    'post_id'=>0,
	                    'link' => $val,
	                    'type' =>2
	                ];
	                $wpdb->insert($wpdb->prefix."baidu_seo_day",$data_array);
	            }
                if($type==1){
                	if($count>0){
                		$data['xzh_tsts']=$count;
                	}else{
                		$data['xzh_tsts']=$res['success_batch'];
                	}
	                $data['xzh_kts']=$res['remain_batch'];
	                $data['time']= $currnetTime;
	                $baidu = get_option('seo_baidu_xzh_yjts');
	
	                if($baidu){
	                  update_option('seo_baidu_xzh_yjts',json_encode($data));
	                }else{
	                  add_option('seo_baidu_xzh_yjts',json_encode($data));
	                }
	            }
	            if($tishi){
		            if($count>0){
		            	echo json_encode(['msg'=>"推送成功，推送成功：{$count}条，剩余配额：{$res['remain_batch']}条",'status'=>1]);exit;
		            }else{
		            	echo json_encode(['msg'=>"推送成功，推送成功：{$res['success_batch']}条，剩余配额：{$res['remain_batch']}条",'status'=>1]);exit;
		            }
	            }
                
            }
        }
    }
    
}

//设置首页seo
function  baiduseo_mainpage(){
    if(is_home() || is_front_page()){

        //首页seo加载
        function baiduseo_seo_change(){
          $seo = get_option('seo_init');
          if($seo){
            
             $seo = json_decode($seo,true);
             if($seo['istrue']==1){

                 echo '
<meta name="keywords" content="'.$seo['keywords'].'">
<meta name="description" content="'.$seo['description'].'">'."\n\r";
             }
            
          }
         
        }
       add_action( 'wp_head', 'baiduseo_seo_change' );
    }
    
}

function baiduseo_zhizhu($type){

	global $wpdb;
	if (strpos($type, 'googlebot') !== false){
		$data_array['name'] ='谷歌';
	}
	if (strpos($type, 'baiduspider') !== false){
		$data_array['name'] ='百度';
	}
	if (strpos($type, '360spider') !== false){
		$data_array['name'] ='360';
	}
	if (strpos($type, 'sogou') !== false){
		$data_array['name'] ='搜狗';
	}
	if (strpos($type, 'yisouspider') !== false){
		$data_array['name'] ='神马';
	}
	if (strpos($type, 'bingbot') !== false){
		$data_array['name'] ='必应';
	}
	if (strpos($type, 'bytespider;bytespider@bytedance.com') !== false){
		$data_array['name'] ='头条';
	}
	if(isset($data_array['name'])){
		
		$tzs = get_option('timezone_string'); 
		//设置时区
		$tzobj = timezone_open($tzs); 
		$now = date_create('now',$tzobj ); 
		//获取当前时间
		$currnetTime= date_format($now, 'Y/m/d H:i:s');
		$http_type = ((isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] == 'on') || (isset($_SERVER['HTTP_X_FORWARDED_PROTO']) && $_SERVER['HTTP_X_FORWARDED_PROTO'] == 'https')) ? 'https://' : 'http://';
		$data_array['address'] = $http_type.$_SERVER['HTTP_HOST'].$_SERVER['REQUEST_URI'];
		$defaults = array(
	        'timeout' => 3,
	        'redirection' => 3,
	        'user-agent' => 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_12_4) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/57.0.2987.133 Safari/537.36',
	        'sslverify' => FALSE,
	    );
		$result = wp_remote_get($data_array['address'],$defaults);
		$data_array['ip'] =$_SERVER['HTTP_X_FORWARDED_FOR']?$_SERVER['HTTP_X_FORWARDED_FOR']:$_SERVER['REMOTE_ADDR'];
		$data_array['time'] = $currnetTime;
		$data_array['type'] = $result['response']['code'];
		$res = $wpdb->insert($wpdb->prefix."baiduseo_zhizhu",$data_array);
	}
}
//计划任务
function BaiduSEO_plan_renwu(){
	if(isset($_GET['xzh'])){
		baiduseo_pltsxzhzz(0);
	}elseif($_GET['zz']){
		baiduseo_pltsxzhzz(1);
	}
}
//关键词排名
function BaiduSEO_keywords($keywords){
	global $wpdb;

	
	$keywords = json_decode($keywords,true);
	$type = isset($keywords[0]['type'])?$keywords[0]['type']:0;
	$res = $wpdb->get_results(' select * from  '.$wpdb->prefix.'baiduseo_keywords where keywords="'.$keywords[0]['keywords'].'" and type="'.$type.'"',ARRAY_A);
	$wpdb->update($wpdb->prefix . 'baiduseo_keywords',['time'=>$keywords[0]['time'],'title'=>$keywords[0]['title'],'num'=>$keywords[0]['num'],'prev'=>$res[0]['num']],['id'=>$res[0]['id']]);
}
function BaiduSEO_addlink($content){
	global $wpdb;
	$Tag_manage = get_option('baiduseo_tag_manage');
    if($Tag_manage){
    	$Tag_manage = json_decode($Tag_manage,true);
    	if(isset($Tag_manage['open']) && ($Tag_manage['open']==1)){
	       
			$tags=$wpdb->get_results('select * from '.$wpdb->prefix . 'terms',ARRAY_A);
	        if(is_array($tags)||is_object($tags))
	        {
	            foreach ($tags as $val)
	            {
					
					$val['url'] =get_tag_link($val['term_id']);
	                if(preg_match('{(?!((<.*?)|(<a.*?)))('.BaiduSEO_preg($val['tag_Name']).')(?!(([^<>]*?)>)|([^>]*?<\/a>))}i',$content,$matches))
	                { 
	                	if($val['tag_link']){
		                	if(isset($Tag_manage['bold']) &&isset($Tag_manage['color'])){
		                		if($Tag_manage['bold']==1){
		                			$content=preg_replace('{(?!((<.*?)|(<a.*?)))('.BaiduSEO_preg($val['name']).')(?!(([^<>]*?)>)|([^>]*?<\/a>))}i','<a href="'.$val['tag_link'].'"><b style="color:'.$Tag_manage['color'].'">'.$val['name'].'</b></a>',$content,1);
		                		}else{
		                			$content=preg_replace('{(?!((<.*?)|(<a.*?)))('.BaiduSEO_preg($val['name']).')(?!(([^<>]*?)>)|([^>]*?<\/a>))}i','<a href="'.$val['tag_link'].'" style="color:'.$Tag_manage['color'].'">'.$val['name'].'</a>',$content,1);
		                		}
		                		
		                	}elseif(isset($Tag_manage['bold']) && !isset($Tag_manage['color'])){
		                		if($Tag_manage['bold']==1){
		                			$content=preg_replace('{(?!((<.*?)|(<a.*?)))('.BaiduSEO_preg($val['name']).')(?!(([^<>]*?)>)|([^>]*?<\/a>))}i','<a href="'.$val['tag_link'].'"><b>'.$val['name'].'</b></a>',$content,1);
		                		}else{
		                			$content=preg_replace('{(?!((<.*?)|(<a.*?)))('.BaiduSEO_preg($val['name']).')(?!(([^<>]*?)>)|([^>]*?<\/a>))}i','<a href="'.$val['tag_link'].'">'.$val['name'].'</a>',$content,1);
		                		}
		                	}elseif(!isset($Tag_manage['bold']) && isset($Tag_manage['color'])){
		                		$content=preg_replace('{(?!((<.*?)|(<a.*?)))('.BaiduSEO_preg($val['name']).')(?!(([^<>]*?)>)|([^>]*?<\/a>))}i','<a href="'.$val['tag_link'].'" style="color:'.$Tag_manage['color'].'">'.$val['name'].'</a>',$content,1);
		                	}else{
		                		$content=preg_replace('{(?!((<.*?)|(<a.*?)))('.BaiduSEO_preg($val['name']).')(?!(([^<>]*?)>)|([^>]*?<\/a>))}i','<a href="'.$val['tag_link'].'">'.$val['name'].'</a>',$content,1);
		                	}
	                	}else{
	                		if(isset($Tag_manage['bold']) &&isset($Tag_manage['color'])){
		                		if($Tag_manage['bold']==1){
		                			$content=preg_replace('{(?!((<.*?)|(<a.*?)))('.BaiduSEO_preg($val['name']).')(?!(([^<>]*?)>)|([^>]*?<\/a>))}i','<a href="'.$val['url'].'"><b style="color:'.$Tag_manage['color'].'">'.$val['name'].'</b></a>',$content,1);
		                		}else{
		                			$content=preg_replace('{(?!((<.*?)|(<a.*?)))('.BaiduSEO_preg($val['name']).')(?!(([^<>]*?)>)|([^>]*?<\/a>))}i','<a href="'.$val['url'].'" style="color:'.$Tag_manage['color'].'">'.$val['name'].'</a>',$content,1);
		                		}
		                		
		                	}elseif(isset($Tag_manage['bold']) && !isset($Tag_manage['color'])){
		                		if($Tag_manage['bold']==1){
		                			$content=preg_replace('{(?!((<.*?)|(<a.*?)))('.BaiduSEO_preg($val['name']).')(?!(([^<>]*?)>)|([^>]*?<\/a>))}i','<a href="'.$val['url'].'"><b>'.$val['name'].'</b></a>',$content,1);
		                		}else{
		                			$content=preg_replace('{(?!((<.*?)|(<a.*?)))('.BaiduSEO_preg($val['name']).')(?!(([^<>]*?)>)|([^>]*?<\/a>))}i','<a href="'.$val['url'].'">'.$val['name'].'</a>',$content,1);
		                		}
		                	}elseif(!isset($Tag_manage['bold']) && isset($Tag_manage['color'])){
		                		$content=preg_replace('{(?!((<.*?)|(<a.*?)))('.BaiduSEO_preg($val['name']).')(?!(([^<>]*?)>)|([^>]*?<\/a>))}i','<a href="'.$val['url'].'" style="color:'.$Tag_manage['color'].'">'.$val['name'].'</a>',$content,1);
		                	}else{
		                		$content=preg_replace('{(?!((<.*?)|(<a.*?)))('.BaiduSEO_preg($val['name']).')(?!(([^<>]*?)>)|([^>]*?<\/a>))}i','<a href="'.$val['url'].'">'.$val['name'].'</a>',$content,1);
		                	}
	                	}
	                }
	            }
	
	        }
	    	return $content;
    	}else{
	    	$tags=$wpdb->get_results('select * from '.$wpdb->prefix . 'terms',ARRAY_A);
	        if(is_array($tags)||is_object($tags))
	        {
	            foreach ($tags as $val)
	            {
			
	                if(preg_match('{(?!((<.*?)|(<a.*?)))('.BaiduSEO_preg($val['name']).')(?!(([^<>]*?)>)|([^>]*?<\/a>))}i',$content,$matches))
	                { 
	                	if(isset($Tag_manage['bold']) &&isset($Tag_manage['color'])){
	                		if($Tag_manage['bold']==1){
	                			$content=preg_replace('{(?!((<.*?)|(<a.*?)))('.BaiduSEO_preg($val['name']).')(?!(([^<>]*?)>)|([^>]*?<\/a>))}i','<b style="color:'.$Tag_manage['color'].'">'.$val['name'].'</b>',$content,1);
	                		}else{
	                			$content=preg_replace('{(?!((<.*?)|(<a.*?)))('.BaiduSEO_preg($val['name']).')(?!(([^<>]*?)>)|([^>]*?<\/a>))}i','<a  style="color:'.$Tag_manage['color'].'">'.$val['name'].'</a>',$content,1);
	                		}
	                		
	                	}elseif(isset($Tag_manage['bold']) && !isset($Tag_manage['color'])){
	                		if($Tag_manage['bold']==1){
	                			$content=preg_replace('{(?!((<.*?)|(<a.*?)))('.BaiduSEO_preg($val['name']).')(?!(([^<>]*?)>)|([^>]*?<\/a>))}i','<a ><b>'.$val['name'].'</b></a>',$content,1);
	                		}else{
	                			$content=preg_replace('{(?!((<.*?)|(<a.*?)))('.BaiduSEO_preg($val['name']).')(?!(([^<>]*?)>)|([^>]*?<\/a>))}i','<a >'.$val['name'].'</a>',$content,1);
	                		}
	                	}elseif(!isset($Tag_manage['bold']) && isset($Tag_manage['color'])){
	                		$content=preg_replace('{(?!((<.*?)|(<a.*?)))('.BaiduSEO_preg($val['name']).')(?!(([^<>]*?)>)|([^>]*?<\/a>))}i','<a  style="color:'.$Tag_manage['color'].'">'.$val['name'].'</a>',$content,1);
	                	}else{
	                		$content=preg_replace('{(?!((<.*?)|(<a.*?)))('.BaiduSEO_preg($val['name']).')(?!(([^<>]*?)>)|([^>]*?<\/a>))}i','<a >'.$val['name'].'</a>',$content,1);
	                	}
	                    
	                }
	            }
	
	        }
	        return $content;	
    	}
    }
    return $content;
}
function BaiduSEO_preg($str)
{
	$str=strtolower(trim($str));
	$replace=array('\\','+','*','?','[','^',']','$','(',')','{','}','=','!','<','>','|',':','-',';','\'','\"','/','%','&','_','`');
    return str_replace($replace,"",$str);;
}
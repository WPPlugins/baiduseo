<?php     	  	 	     		 		  
define('PATH', dirname(dirname(__FILE__)).'/');

require_once(PATH . '../../wp-blog-header.php');
global $wpdb;
$page = (int)$_GET['page'];      	 		       	 	    
$limit = (int)$_GET['limit'];    	   		 	     	    		
if(isset($_GET['sl'])){    
	$start = ($page-1)*$limit;
	if($_GET['sl']==1){    			 				      		  		
		$count = $wpdb->get_results('select * from '.$wpdb->prefix . 'posts where seo_baidu_sl=1 ',ARRAY_A);
    	$article = $wpdb->get_results('select * from '.$wpdb->prefix . 'posts where seo_baidu_sl=1 limit '.$start.','.$limit,ARRAY_A);		  		       				 	 
      		  	     		 		 	 
		$art = [];      					      	  	 	 
		foreach($article as $key=>$val){    		 	   	    	 		  		
			$art[$key]['num']=$key+1;      	    	    	   	 	 
			$art[$key]['title']=$val['post_title'];    	  		           	   
			$art[$key]['link']=get_permalink($val['ID']);    	 			 		     					 	
			$art[$key]['time']=$val['post_date'];      	 			         	  	
		}    	    		      	      
		echo json_encode(['code'=>0,'msg'=>'','count'=>count($count),'data'=>$art]);exit;    		  	  	      	  	  
	}elseif($_GET['sl']==2){    	 	  	 	      	    	
		$count = $wpdb->get_results('select * from '.$wpdb->prefix . 'posts where seo_baidu_sl=0 ',ARRAY_A);
    	$article = $wpdb->get_results('select * from '.$wpdb->prefix . 'posts where seo_baidu_sl=0 limit '.$start.','.$limit,ARRAY_A);		  		       				 	 
      		  	     		 		 	 
		$art = [];      					      	  	 	 
		foreach($article as $key=>$val){    		 	   	    	 		  		
			$art[$key]['num']=$key+1;      	    	    	   	 	 
			$art[$key]['title']=$val['post_title'];    	  		           	   
			$art[$key]['link']=get_permalink($val['ID']);    	 			 		     					 	
			$art[$key]['time']=$val['post_date'];      	 			         	  	
		}    	    		      	      
		echo json_encode(['code'=>0,'msg'=>'','count'=>count($count),'data'=>$art]);exit; 		    		      	  		 
    		 		        	  	  	
	}    	  	 	 	    	 	 	 		
}else{  
	$start = ($page-1)*$limit;
	$count = $wpdb->get_results('select * from '.$wpdb->prefix . 'baidu_seo_day where type=1 ',ARRAY_A);
    $article = $wpdb->get_results('select * from '.$wpdb->prefix . 'baidu_seo_day where type=1 limit '.$start.','.$limit,ARRAY_A);  
	$art = [];       	 		         	 		
	foreach($article as $key=>$val){      		 	      	  	 		 
		$art[$key]['id']=$val['id'];         	        		  	 
		$art[$key]['title'] = get_post($val['post_id'])->post_title;	 			  	    				    
		$art[$key]['time']=$val['time'];       			        	   		
		$art[$key]['link']=$val['link'];
		$art[$key]['status']=	'已推送';     	     	      			 		
	}    			 		 	      	 	 		
	echo json_encode(['code'=>0,'msg'=>'','count'=>count($count),'data'=>$art]);exit;    		 		 		        	 	 
}     	 	  		    								
    	 			 	     		   		 
     		 	 	     			 		  
        	 		      		  	 
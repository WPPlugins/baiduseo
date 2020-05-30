<?php
if(isset($_POST['data'])){
    $pay = baiduseo_paymoney('/api/index/pay_money');
    
	$data = json_decode(sanitize_text_field($_POST['data']),true);
	if(isset($data['BaiduSEO'])){  
	
		switch($data['BaiduSEO']){    		 		 		    		   	  
			case 1://seo首页 
				if(isset($data['close'])){    				 	 	    	 		 		 
					$seo = json_encode(['istrue'=>1,'keywords'=>$data['keywords'],'description'=>$data['description']]);     		  	       	 	  	 
				}else{    				 	      	     		
					$seo = json_encode(['istrue'=>0,'keywords'=>$data['keywords'],'description'=>$data['description']]);       		       					 		
				}    	 			 		      	 		  
				$seo_init = get_option('seo_init');
	            if($seo_init){
	            	update_option('seo_init',$seo);
	            }else{
	            	add_option('seo_init',$seo);
            	}   				  	       	   	
				echo json_encode(['msg'=>1]);exit;       	 		     	   			 
				break;    			 				     	  	 	 
			case 2://站长保存 
				
				if(isset($data['close'])){    				  		      					 
					 $seo_baidu_xzh =[     		         	      	
		                'zz_url'=>$data['zz_url'],     	 		           		  
		                'auto'=>1,      		 	 	     	 		  	
		                'tokens'=>$data['tokens'],    		   		     			    	
		                'js_zd'=>$data['js_zd'],  	    		     	  		  	
		            ];     	 	  		     	     	
				}else{    	  	 			    				 		 
					 $seo_baidu_xzh =[    	 		  		    			    	
		                'zz_url'=>$data['zz_url'],     	 			      	   	  	
		                'auto'=>0,    	 					       		  	 
		                'tokens'=>$data['tokens'],    			  		        				 
		                'js_zd'=>$data['js_zd'],    			  			    	   		 	
		            ];     	  		      	  	   	
				}     	 				     	   				
				$baidu = get_option('seo_baidu_xzh');
	
	            if($baidu){
	              update_option('seo_baidu_xzh',json_encode($seo_baidu_xzh));
	            }else{
	              add_option('seo_baidu_xzh',json_encode($seo_baidu_xzh));
	            }  			   	       				  
                echo json_encode(['msg'=>1]);exit;      	    	      			 	 
				break;     				 	       		 	  
			case 4: 
			
				$urls = explode("\n",$data['url_zhan']);     			 	       		 				
				baiduseo_bdzzts($urls);exit;    			 	     	 	 				
				break;     		    	     		 		  
			case 5: 
				if($pay){
					if($pay['msg']==1 && $pay['url']= md5($_SERVER['SERVER_NAME'].SALT)){
						$sitemap = get_option('seo_baidu_sitemap');
				
						$sitemap = json_decode($sitemap,true);
						if(isset($data['close'])){  
							if(is_array($sitemap)){
								$seo_baidu_sitemap =$sitemap;
							}
							if(isset($data['open'])){
								$seo_baidu_sitemap['open'] =1;
							}else{
								$seo_baidu_sitemap['open'] =0;
							}
							
				            $seo_baidu_sitemap['site_auto'] = 1;
				            if($sitemap){
					            update_option('seo_baidu_sitemap',json_encode($seo_baidu_sitemap));
					        }else{
					            add_option('seo_baidu_sitemap',json_encode($seo_baidu_sitemap));     
					        }
				           	 	  	      		 	 	 	
						}else{    		  				    		  	   
				            $seo_baidu_sitemap['site_auto'] = 0;
				            if($sitemap){
					            update_option('seo_baidu_sitemap',json_encode($seo_baidu_sitemap));
					        }else{
					            add_option('seo_baidu_sitemap',json_encode($seo_baidu_sitemap));     
					        }		 	     	 			 	 
						}     
						
				        baiduseo_sitemapsc($data['page']);exit; 
					}else{
						echo json_encode(['msg'=>3]);exit; 
					}
						
					 
				}else{
					echo json_encode(['msg'=>3]);exit; 	
				} 
			
				    		 	      	  	    
				break;    						 	       			  
			case 6: 
		
				$tzs = get_option('timezone_string'); 
				//设置时区
				$tzobj = timezone_open($tzs); 
				$now = date_create('now',$tzobj ); 
				//获取当前时间
				$currnetTime= date_format($now, 'Y/m/d H:i:s');
				if(isset($data['close'])){     	 	 			    	  	  	 
					$url =get_option('siteurl').'/robots.txt';   
					

	                $robot = [        				     		 	  	
	                    'robot'=>$data['robot'],     			   	     							
	                    'time'=>$currnetTime,    	 	 			       			 	 
	                    'url'=>$url,      	   	     			 		 	
	                    'robot_auto'=>1    	     		       	 	  
	                ];         	 	      	 	  	
	                 file_put_contents('../robots.txt',$data['robot']); 		 				      			 	 	
				}else{      				       	  		  
					$robot = [    	 	  			    			  	  
	                    'robot'=>$data['robot'],    	 	  			    	 		 		 
	                    'time'=>$currnetTime,    	 	    	    		     	
	                    'robot_auto'=>0        	 	     			 	   
	                ];     		  		       				 	 
                    if(file_exists('../robots.txt')){    							      	 			 	
                       unlink('../robots.txt');     		   	     	 		  	
                    }    	  	 	 	    	 	  	  
	                     			  	      						 
				}    	   			     			 	   
			    $rootbot = get_option('seo_robots_sc');
			    if($rootbot){
	               update_option('seo_robots_sc',json_encode($robot)); 
	            }else{
	                add_option('seo_robots_sc',json_encode($robot));
	            }
                echo json_encode(['msg'=>1]);exit;    	    		      						 
				break;      			 	       	 	   
			case 7: 
				if(isset($data['close'])){     	 	 	      	  		 	 
					baiduseo_altarticlechange(1);exit;    		    		       	   	
				}else{      						    			 		 	
					baiduseo_altarticlechange(0);exit;       			      							 
				}    		 			 	    		 	 		 
				break;     		  	        	 				
			case 8:     	    	     	 		  	 
				   			    	 	 	 	 
				if(isset($data['close'])){     	 				      	    		
					$url_301 =1;       			 	     	  	 	 
				}else{     	 		 	     			  	 	
					$url_301 =0;    	     	       					 
				}      	    	    			  			
				if(isset($data['open'])){    	 					     	  		   
					$url_404=1;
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
				}else{     	 		 		    	 	 	 		
					$url_404=0;       			 	     	  			 
				}
				$seo_301_404_url = get_option('seo_301_404_url');
				if($seo_301_404_url){
					update_option('seo_301_404_url',json_encode(['301_url'=>$url_301,'404_url'=>$url_404]));
				}else{
					add_option('seo_301_404_url',json_encode(['301_url'=>$url_301,'404_url'=>$url_404]));
				}
                echo json_encode(['msg'=>1]);exit;     		  	 	    				 		 
				break;    	  	 	 	     	 		 		
			case 9:  
				if($pay){
					if($pay['msg']==1 && $pay['url']= md5($_SERVER['SERVER_NAME'].SALT)){
						if(isset($data['seo_url_sl']) && isset($data['seo'])){    						      								
							$num = $data['page']*($data['num']-1); 
							
		                	$post = $wpdb->get_results('select * from '.$wpdb->prefix . 'posts where seo_baidu_sl=0 and post_status="publish" and post_type="post"',ARRAY_A);
							$count = count($post);
							
							$article = $wpdb->get_results('select * from '.$wpdb->prefix . 'posts where seo_baidu_sl=0 and post_status="publish" and post_type="post"  limit '.$num.' ,'.$data['page'],ARRAY_A);
							if($article){    	 	   		       	  	 
									     	  		 	     		     
								foreach($article as $key=>$val){    		 			        						
								    		 	  	        	 		 
						    		$url = get_permalink($avl['ID']);    	  		          	 	  
						                	  	 	       	  			
						                		  	 	      	 				 
									if(baiduseo_baiduquery($url,$val['post_title'])){    		  		 	    	   	 		
								        $wpdb->update($wpdb->prefix . 'posts',['seo_baidu_sl'=>1],['ID'=>$val['ID']]);
									}    	 		 			    	     		
								    	    			         			
						    	}     	 			       		  	 	
						    	     		 		 	    	  		 		
						    	echo json_encode(['msg'=>1,'num'=>$data['num'],'percent'=>round(100*($num+count($article))/$count,2).'%']);exit;    		   			    	    	  
							}else{     					 	     				 		
								echo json_encode(['msg'=>0]);exit;    	 					     	  	    
							}     	 				     	 			 		
						}     		 
					}else{
						echo json_encode(['msg'=>3]);exit; 
					}
				}else{
					echo json_encode(['msg'=>3]);exit; 	
				} 
			
				 	 	    	 	 	 		
				break;    	 		  	        					
            case 10: 
            	if($pay){
					if($pay['msg']==1 && $pay['url']= md5($_SERVER['SERVER_NAME'].SALT)){
						
						
						if($data['plts']==1){    	 	 			     	 		 			
		                    if($data['type']=='zz'){    		     	     	 	 	  
		                        if(isset($data['wsl']) && $data['wsl']){    			    	    			 			 
		                            echo baiduseo_pltsxzhzz_1(1,1,$data['num'],$data['page'],$data['shyu']); exit;     		  	      			 	 		
		                        }else{    	  					       	   	
		                            echo baiduseo_pltsxzhzz_1(1,0,$data['num'],$data['page'],$data['shyu']); exit;         	 	    				  	 
		                        }        				       	 		 
		                             	   		      			  		
		                    }    	 	   	     			  			
		                } 
					}else{
						echo json_encode(['msg'=>3]);exit; 
					}
            	}else{
					echo json_encode(['msg'=>3]);exit; 	
				}   	       		 		
                       	        				 		
                break;    		 	           					
             case 11:
            	
                $url = get_permalink($data['id']);
		        $urls =explode(',',$url);
		        baiduseo_bddayts($urls,$data['id']);exit;  	 	 	 		     	    		
    		 					    		 	    
                break;
            case 12:
            	if($pay){
					if($pay['msg']==1 && $pay['url']= md5($_SERVER['SERVER_NAME'].SALT)){
						$zhizhu = get_option('baiduseo_zhizhu');
						if(isset($data['close'])){
							$baiduseo_zhizhu['auto'] = 1;
						}else{
							$baiduseo_zhizhu['auto'] = 0;
						}
						if($zhizhu){
							update_option('baiduseo_zhizhu',json_encode($baiduseo_zhizhu));
						}else{
							add_option('baiduseo_zhizhu',json_encode($baiduseo_zhizhu));
						}
						echo json_encode(['msg'=>1]);exit; 
					}else{
						echo json_encode(['msg'=>3]);exit; 
					}
            	}else{
					echo json_encode(['msg'=>3]);exit; 	
				} 
			 
				break;
			case 13:
				if($pay){
					if($pay['msg']==1 && $pay['url']= md5($_SERVER['SERVER_NAME'].SALT)){
						$res = $wpdb->query( "DELETE FROM " . $wpdb->prefix . "baiduseo_zhizhu  " );  

						echo json_encode(['msg'=>1]);exit; 
					}else{
						echo json_encode(['msg'=>3]);exit; 
					}
				}else{
					echo json_encode(['msg'=>3]);exit; 	
				} 
			
				break;
			case 14:
				if($pay){
					if($pay['msg']==1 && $pay['url']= md5($_SERVER['SERVER_NAME'].SALT)){
						$silian = get_option('seo_baidu_silian');
						if(isset($data['close'])){ 
							if($silian){
								update_option('seo_baidu_silian',json_encode(['site_auto'=>1]));
								
							}else{
								add_option('seo_baidu_silian',json_encode(['site_auto'=>1]));	
							}
						}else{    		  				    		  	   
							if($silian){
								update_option('seo_baidu_silian',json_encode(['site_auto'=>0]));
							}else{
								add_option('seo_baidu_silian',json_encode(['site_auto'=>0]));
							
							}       		 	     	 			 	 
						}
						baiduseo_siliansc($data['page'],$data['silian'],$data['silian_num']);exit;
					}else{
						echo json_encode(['msg'=>3]);exit; 
					}
				}else{
					echo json_encode(['msg'=>3]);exit; 	
				} 
				  
				break;
			case 15:
				$defaults = array(
			        'timeout' => 3,
			        'redirection' => 3,
			        'user-agent' => 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_12_4) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/57.0.2987.133 Safari/537.36',
			        'sslverify' => FALSE,
			    );
			    
			    // $http = get_headers(get_option('siteurl'));
			   
			    $search_url =str_replace('www.','', get_option('siteurl'));
			    
			    $http = wp_remote_get($search_url,$defaults);
			    if(isset($http['headers']['link']) && $http['headers']['link']){
			    	 echo json_encode(['msg'=>'恭喜您，您的301状态正常，无需设置！','status'=>1]);exit; 
			    }else{
			    	 echo json_encode(['msg'=>0]);exit; 
			    }
				break;
			case 16:
				if($pay){
					if($pay['msg']==1 && $pay['url']= md5($_SERVER['SERVER_NAME'].SALT)){
						$keywords = $data['keywords'];
						$list = $wpdb->query(' select * from  '.$wpdb->prefix.'baiduseo_keywords where type="'.$data['type'].'"');
							$defaults = array(
					        'timeout' => 100,
					        'redirection' => 3,
					        'user-agent' => 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_12_4) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/57.0.2987.133 Safari/537.36',
					        'sslverify' => FALSE,
					    );
						if($list>9){
							$url = 'http://wp.seohnzz.com/api/keywords/num';
							$result = wp_remote_get($url,$defaults);
							$content = wp_remote_retrieve_body($result);
							if($list>$content-1){
								echo json_encode(['msg'=>4]);exit;
							}
						}
						$re = $wpdb->query(' select * from  '.$wpdb->prefix.'baiduseo_keywords where keywords="'.$keywords.'" and type="'.$data['type'].'"');
						if($re>=1){
							echo json_encode(['msg'=>5]);exit;
						}
						 $tzs = get_option('timezone_string'); 
						//设置时区
						$tzobj = timezone_open($tzs); 
						$now = date_create('now',$tzobj ); 
						//获取当前时间
						$currnetTime= date_format($now, 'Y-m-d H:i:s');
						$res = $wpdb->insert($wpdb->prefix."baiduseo_keywords",['post_time'=>$currnetTime,'keywords'=>$keywords,'type'=>$data['type']]);
						
						$ids = $wpdb->get_results(' select * from  '.$wpdb->prefix.'baiduseo_keywords order by ID desc');
						$id = $ids[0]->id;
						if(!$res){
							echo  json_encode(['msg'=>0]);exit;
						}
					
					    $url = 'http://wp.seohnzz.com/api/keywords/log?url='.get_option('siteurl').'&keywords='.$keywords.'&type='.$data['type'];
					    
						$result = wp_remote_get($url,$defaults);
						if(is_wp_error($result)){
							$wpdb->query( "DELETE FROM " . $wpdb->prefix . "baiduseo_keywords where id=  ".$id );  
							echo  json_encode(['msg'=>0]);exit;
						}
						$content = wp_remote_retrieve_body($result);
						
						if($content){
							echo  json_encode(['msg'=>1]);exit;
						}else{
							$wpdb->query( "DELETE FROM " . $wpdb->prefix . "baiduseo_keywords where id=  ".$id );  
							echo  json_encode(['msg'=>0]);exit;
						}
					}else{
						echo json_encode(['msg'=>3]);exit; 
					}
				}else{
					echo json_encode(['msg'=>3]);exit; 	
				} 
				
				break;
			case 17:
				BaiduSEO_keywords(sanitize_text_field($data['keywords']));
				break;
			case 18:
				if($pay){
					if($pay['msg']==1 && $pay['url']= md5($_SERVER['SERVER_NAME'].SALT)){
						$id = $data['id'];
						$list = $wpdb->get_results(' select * from  '.$wpdb->prefix.'baiduseo_keywords where id='.$id,ARRAY_A);
						$res = $wpdb->query( "DELETE FROM " . $wpdb->prefix . "baiduseo_keywords where id=  ".$id );
						if($res){
							$defaults = array(
						        'timeout' => 100,
						        'redirection' => 3,
						        'user-agent' => 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_12_4) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/57.0.2987.133 Safari/537.36',
						        'sslverify' => FALSE,
						    );
							$url = 'http://wp.seohnzz.com/api/keywords/delete?url='.get_option('siteurl').'&keywords='.$list[0]['keywords'].'&type='.$list[0]['type'];
							wp_remote_get($url,$defaults);
							echo  json_encode(['msg'=>'删除成功','status'=>1]);exit;
						}else{
							echo  json_encode(['msg'=>'删除失败,请稍后重试','status'=>0]);exit;
						}
					}else{
						echo json_encode(['msg'=>3]);exit; 
					}
				}else{
					echo json_encode(['msg'=>3]);exit; 	
				} 
					
				break;
			case 19:
				if($pay){     	 	    
					if($pay['msg']==1 && $pay['url']= md5($_SERVER['SERVER_NAME'].SALT)){ 
						if(isset($data['open'])){  
							$tag['open']=1;   	
						}else{
							$tag['open']=0;   
						}
						$tag['bold'] = $data['bold'];
						$tag['color'] = $data['color'];
						if(isset($data['auto'])){
						   $tag['auto']=1;   
						}else{
						   $tag['auto']=0;  
						}
						if(!$pay){
							echo json_encode(['msg'=>3]);exit; 
						}
						
						if($pay['msg']==1 && $pay['url']= md5($_SERVER['SERVER_NAME'].SALT)){
						}else{
							echo json_encode(['msg'=>3]);exit;	
						}
						$baiduseo_tag_manage = get_option('baiduseo_tag_manage');
						if($baiduseo_tag_manage){
							update_option('baiduseo_tag_manage',json_encode($tag));
						}else{
							add_option('baiduseo_tag_manage',json_encode($tag));
						}
					  			   	     					 		
						echo json_encode(['msg'=>1]);exit;  
					}else{
						echo json_encode(['msg'=>3]);exit;	
					}
				}else{
					echo json_encode(['msg'=>3]);exit;	
				}
				break;
			case 20:
				if(!$pay){
					echo json_encode(['msg'=>3]);exit; 
				}
                if($pay['msg']==1 && $pay['url']= md5($_SERVER['SERVER_NAME'].SALT)){
				}else{
					echo json_encode(['msg'=>3]);exit;	
				}
				$res = $wpdb->insert($wpdb->prefix."terms",['name'=>$data['tag'],'tag_link'=>$data['url']]);
                if($res){ 
                	$id = $wpdb->insert_id;
                	$wpdb->update($wpdb->prefix . 'terms',['slug'=>$id],['term_id'=>$id]);
                	$wpdb->insert($wpdb->prefix."term_taxonomy",['term_id'=>$id,'taxonomy'=>'post_tag']);
                	$id_1 = $wpdb->insert_id;
                	$baiduseo_tag_manage = get_option('baiduseo_tag_manage');
                	if($baiduseo_tag_manage){
                	    $baiduseo_tag_manage = json_decode($baiduseo_tag_manage,true);
                	    if(isset($baiduseo_tag_manage['auto']) && $baiduseo_tag_manage['auto']){
                	        $article = $wpdb->get_results('select * from '.$wpdb->prefix . 'posts where  post_status="publish" and post_type="post" order by ID desc limit 10000',ARRAY_A);
                	
                        	foreach($article as $k=>$v){
                        		if(preg_match('{(?!((<.*?)|(<a.*?)))('.BaiduSEO_preg($data['tag']).')(?!(([^<>]*?)>)|([^>]*?<\/a>))}i',$v['post_content'],$matches))
        	                	{
        	                		$wpdb->insert($wpdb->prefix."term_relationships",['object_id'=>$v['ID'],'term_taxonomy_id'=>$id_1]);	
        	                		$term_taxonomy = $wpdb->get_results('select * from '.$wpdb->prefix . 'term_taxonomy where  term_taxonomy_id='.$id_1 ,ARRAY_A);
        	                		
        	                		$count = $term_taxonomy[0]['count']+1;
        	                		
        	                		$res = $wpdb->update($wpdb->prefix . 'term_taxonomy',['count'=>$count],['term_taxonomy_id'=>$id_1]);
        	                		
        	                	}
                        	}
                	    }
                	}
                	
                	
                	echo json_encode(['msg'=>1,'tag'=>$data['tag'],'url'=>$data['url']]);exit;	 
                }else{    	  	 	      	  	 	  
                	echo json_encode(['msg'=>0]);exit;    		 	 		     	 	    	
                }     		 
				break;
			case 21:
				if(!$pay){
					echo json_encode(['msg'=>3]);exit; 
				}
				if(isset($data['close'])){     	 	 	      	  		 	     	 	 	 	     	   		  
					   	$list['auto'] = 1;	    		       	   	          	     							 
				}else{      						    			 		 	     	 			       				 		
					$list['auto'] = 0;	        			      							     			   	     			  		 
				} 
				if($pay['msg']==1 && $pay['url']= md5($_SERVER['SERVER_NAME'].SALT)){
				}else{
					echo json_encode(['msg'=>3]);exit;	
				}
				$baiduseo_day_ts = get_option('baiduseo_day_ts');
				if($baiduseo_day_ts){
					update_option('baiduseo_day_ts',json_encode($list));
				}else{
					add_option('baiduseo_day_ts',json_encode($list));
				}
				echo json_encode(['msg'=>1]);exit;
				break;
			
		}     		   		     		 	   
	}        				    	 					 
}    			  			 

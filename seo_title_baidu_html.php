<?php if(!defined('ABSPATH'))exit;?>
<div id="divMain">
  <div class="SubMenu">
  </div>
  <style>
  	input[readonly]{
		background:#fff!important;
	}
  </style>
  <div id="divMain2">
  	<!--插件开始-->
		<blockquote class="layui-elem-quote layui-text">
  			官网：<a href="https://www.seohnzz.com">www.seohnzz.com(可接定制开发、网站、小程序、公众号、seo/sem优化)</a> 交流QQ群：1077537009 客服QQ：1500351892
		</blockquote>
		<div class="layui-tab">
		  <ul class="layui-tab-title tab_main">
		    <li class="layui-this">SEO首页/分类</li>
		    <li>百度站长</li>
		    <li>批量推送</li>
		    <li>快速收录</li>
		    <li>sitemap</li>
		    <li>rotbots生成</li>
		    <li>alt/tag内链</li>
		    <li>301&404&category</li>
		    <li>百度收录查询</li>
		    <li>网站蜘蛛</li>
		    <li>网站死链</li>
		    <li>关键词排名</li>
		    <li>功能授权</li>
		  </ul>
		  <div class="layui-tab-content">
		    <div class="layui-tab-item layui-show main_list">
				<fieldset class="layui-elem-field layui-field-title" style="margin-top: 20px;">
				  <legend>SEO首页</legend>
				</fieldset>
				<form class="layui-form" action="" method="post" onsubmit="return false">
				  <div class="layui-form-item">
				    <label class="layui-form-label">关键词</label>
				    <div class="layui-input-block">
				      <input type="text" name="keywords" autocomplete="off" placeholder="请输入关键词" class="layui-input" value="<?php echo $seo['keywords']; ?>">
				      <span style="color:red">注意：如果您开启了主题内设置的关键词，请不要重复该功能否则会出现重复情况。</span>
				    </div>
				     
				  </div>
				  
				  <div class="layui-form-item layui-form-text">
				    <label class="layui-form-label">首页描述</label>
				    <div class="layui-input-block">
				      <textarea placeholder="请输入首页描述" class="layui-textarea" name="description"><?php echo esc_textarea($seo['description']); ?></textarea>
				    </div>
				  </div>
				  <div class="layui-form-item">
				  	<input type="hidden" name="BaiduSEO" value="1">
				  	<input type="hidden" name="action" value="BaiduSEO">
				  	<input type="hidden" name="nonce" value="<?php echo wp_create_nonce('BaiduSEO');?>">
				    <div class="layui-input-block">
				      <button type="submit" class="layui-btn" lay-submit="" lay-filter="demo1">保存</button>
				    </div>
				  </div>
				</form>
				<fieldset class="layui-elem-field layui-field-title" style="margin-top: 20px;">
				  <legend>分类</legend>
				</fieldset>
                	<form class="layui-form cate_seo" action="" method="post" onsubmit="return false">
                        <div class="layui-form-item">
                          <label class="layui-form-label">请选择分类</label>
                          <div class="layui-input-inline">
                            <select  lay-verify="required" lay-search="" name="cate" lay-filter="cate">
                                <?php
                                    foreach($cate as $key=>$val){
                                        echo '<option value="'.$val['term_id'].'">'.$val['name'].'</option>';
                                    }
                                
                                ?>
                              
                            </select>
                          </div>
                        </div>
                        <div class="layui-form-item">
    				    <label class="layui-form-label">标题</label>
    				    <div class="layui-input-block">
    				      <input type="text" name="title"   autocomplete="off" placeholder="请输入标题" class="layui-input" value="">
    				    </div>
    				     
    				  </div>
    				  <div class="layui-form-item">
    				    <label class="layui-form-label">关键词</label>
    				    <div class="layui-input-block">
    				      <input type="text" name="keywords"   autocomplete="off" placeholder="请输入关键词" class="layui-input" value="">
    				      <span style="color:red">注意：如果您开启了主题内设置的关键词，请不要重复该功能否则会出现重复情况。</span>
    				    </div>
    				     
    				  </div>
    				  
    				  <div class="layui-form-item layui-form-text">
    				    <label class="layui-form-label">描述</label>
    				    <div class="layui-input-block">
    				      <textarea placeholder="请输入描述"  class="layui-textarea" name="description"></textarea>
    				    </div>
    				  </div>
    				  <div class="layui-form-item">
    				  	<input type="hidden" name="BaiduSEO" value="25">
    				  	<input type="hidden" name="action" value="BaiduSEO">
    				  	<input type="hidden" name="nonce" value="<?php echo wp_create_nonce('BaiduSEO');?>">
    				    <div class="layui-input-block">
    				      <button type="submit" class="layui-btn" lay-submit="" lay-filter="demo25">保存</button>
    				    </div>
    				  </div>
    				</form>
				
		    </div>
		    <div class="layui-tab-item main_list" >
				<form class="layui-form" action="" onsubmit="return false">
				  	<fieldset class="layui-elem-field layui-field-title" style="margin-top: 20px;">
					  <legend>站长信息</legend>
					</fieldset>
					<div class="layui-form-item">
				    <label class="layui-form-label">域名</label>
				    <div class="layui-input-block">
				      <input type="text" name="zz_url"   autocomplete="off" placeholder="请输入域名" class="layui-input" value="<?php echo $seo_baidu_xzh['zz_url'] ?>">
				    </div>
				  </div>
				  <div class="layui-form-item">
				    <label class="layui-form-label">token</label>
				    <div class="layui-input-block">
				      <input type="text" name="tokens"   autocomplete="off" placeholder="请输入token" class="layui-input" value="<?php echo $seo_baidu_xzh['tokens'] ?>">
				    </div>
				  </div>
				  <div class="layui-form-item" >
				    <label class="layui-form-label">自动推送</label>
				    <div class="layui-input-block">
				    	<?php 
				    		if(isset($seo_baidu_xzh['auto']) && ($seo_baidu_xzh['auto']==0)){    		 	 		       				  
				    			echo '<input type="checkbox" name="close" lay-skin="switch" lay-text="ON|OFF">';    			 	 		       		  	
				    		}else{     		  	 	       		   
				    			echo '<input type="checkbox" name="close" lay-skin="switch" lay-text="ON|OFF" checked="">';    	  			 	     	  	   
				    		}      	         	       
				    	?>
				      
				    </div>
				  </div>
				  <div class="layui-form-item layui-form-text">
				    <div class="layui-input-block">站长自动提交：<?php echo $zz_baidu; ?>条 失败0条</div>
				  </div>
				  <div class="layui-form-item">
				  	<input type="hidden" name="BaiduSEO" value="2">
				  	<input type="hidden" name="action" value="BaiduSEO">
				  	<input type="hidden" name="nonce" value="<?php echo wp_create_nonce('BaiduSEO');?>">
				    <div class="layui-input-block">
				      <button type="submit" class="layui-btn" lay-submit="" lay-filter="demo2">保存</button>
				    </div>
				  </div>
				</form>
		    </div>
		    <div class="layui-tab-item main_list" >
				<fieldset class="layui-elem-field layui-field-title" style="margin-top: 20px;">
				  <legend>百度站长批量推送</legend>
				</fieldset>
				<form class="layui-form" action="">
				  <div class="layui-form-item layui-form-text">
				    <label class="layui-form-label">站点域名</label>
				    <div class="layui-input-block">
				      <textarea placeholder="请输入站点域名（例如：www.baidu.com）" class="layui-textarea" name="url_zhan"></textarea>
				      <span>一行一条URL</span>
				    </div>

				  </div>
				  <div class="layui-form-item">
				    <div class="layui-input-block">
				    	<input type="hidden" name="BaiduSEO" value="4">
				    	<input type="hidden" name="action" value="BaiduSEO">
				    	<input type="hidden" name="nonce" value="<?php echo wp_create_nonce('BaiduSEO');?>">
				      <button type="submit" class="layui-btn" lay-submit="" lay-filter="demo4">提交</button>
				    </div>
				  </div>
				</form>
				<div class="layui-form-item layui-form-text" style='border-top:1px solid #000;padding:20px 0px;border-bottom:1px solid #000;'>
					<form class="layui-form" action="" onsubmit="return false">
					<div class="layui-form-item" pane="">
					    <label class="layui-form-label">每秒推送条数</label>
					    <div class="layui-input-block">
					      <input type="radio" name="zz_num" value="200" title="200条" checked="">
					      <input type="radio" name="zz_num" value="300" title="300条">
					      <input type="radio" name="zz_num" value="500" title="500条" >
					    </div>
					  </div>
					 </form>
					 <div class="layui-progress layui-progress-big zz_solid" lay-showpercent="true" style="display:none">
				  
						 <div class="layui-progress layui-progress-big" lay-showpercent="true" lay-filter="demo">
						  <div class="layui-progress-bar layui-bg-red" lay-percent="1%"></div>
						</div>
					</div>
			  		<div class="layui-input-block"><button type="button" class="layui-btn plts_zz">一键推送</button></div>
			  	</div>
			    <div class="layui-form-item layui-form-text">
				    <div class="layui-input-block">注：请在“百度站长”绑定信息后使用一键推送所有html(文章、目录、分页)页面</div>
				    <div class="layui-input-block">最后一次批量推送时间：<?php echo $zz_yjts['time'];?> 推送条数：<?php echo $zz_yjts['zz_tsts'];?>条，剩余配额：<?php echo $zz_yjts['zz_kts'];?>条</div>
				    	<div class="layui-input-block">计划任务URL：<?php echo get_option('siteurl').'?BaiduSEO=1&zz=1&zhou=1'?></div>
					<div class="layui-input-block">计划任务需要配合宝塔定时触发：<a href="https://www.seohnzz.com/archives/135.html" target="_blank" >详细点击阅读</a></div>

				  </div>
		    </div>
		    <div class="layui-tab-item main_list" >
		    	<fieldset class="layui-elem-field layui-field-title" style="margin-top: 20px;">
				  <legend>快速收录</legend>
				  
				</fieldset>
						<form class="layui-form" action="">
				  <div class="layui-form-item">
				    <label class="layui-form-label">自动推送</label>
				    <div class="layui-input-block">
				     <?php 
				    		if(isset($baiduseo_day_ts) && ($baiduseo_day_ts['auto']==1)){    	 	    	      				 	    					 	      		 				
				    			 echo '<input type="checkbox" name="close" lay-skin="switch" lay-text="ON|OFF" checked="">';    	   			     	 	  	 	      	 		 	       					
				    		}else{    	  	         		  	      				          	 				
				    			echo '<input type="checkbox" name="close" lay-skin="switch" lay-text="ON|OFF">';     				  	      	 		 	    	   		 	     			 		 
				    		}     	 		 	     		 	 		      		  	 	     	     	
				    	?>
				     
				    </div>
				     <p>开启以后，每发布文章修改文章都会自动推送。</p>
				  </div>
			       
				  <div class="layui-form-item">
				    <div class="layui-input-block">
				    	<input type="hidden" name="BaiduSEO" value="21">
				    	<input type="hidden" name="action" value="BaiduSEO">
				    	<input type="hidden" name="nonce" value="<?php echo wp_create_nonce('BaiduSEO');?>">
				      <button type="submit" class="layui-btn" lay-submit="" lay-filter="demo21">保存</button>
				      
				    </div>
				  </div>
				</form>
				 <div class="layui-input-block" style="margin-top:20px;padding:20px 0px;border-top:1px solid #ccc"><button type="button" class="layui-btn plcz">一键重置</button>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<span>一键重置，会还原已经推送成功的链接。可以重新在推送！</span></div>
				  <div class="layui-input-block" style="padding:20px 0px;border-top:1px solid #ccc"><button type="button" class="layui-btn plts_day">一键推送</button>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</div>
				    <div class="layui-input-block" style="margin-top:20px">最后一次批量推送时间：<?php if(isset($baiduseo_pltsdayts['time'])){echo $baiduseo_pltsdayts['time'];}else{echo '暂无记录';}?>,推送条数：<?php if($baiduseo_pltsdayts['count']){echo $baiduseo_pltsdayts['count'];}else{echo 0;}?>条,共推送<?php echo $baiduseo_dayts_num;?>条</div>
				  	<div class="layui-input-block">计划任务URL：<?php echo get_option('siteurl').'?BaiduSEO=1&dayts=1&zhou=1'?></div>
				  	<div class="layui-input-block">计划任务需要配合宝塔定时触发：<a href="https://www.seohnzz.com/archives/135.html" target="_blank" >详细点击阅读</a></div>
				<div class="layui-form">
				 
					<div class="layui-tab">
				  <ul class="layui-tab-title">
				    <li class="layui-this">未推送</li>
				    <li>已推送</li>
				  
				  </ul>
				
				
				  <div class="layui-tab-content">
				    <div class="layui-tab-item layui-show">
				      <div class="layui-form">
							
								<table class="layui-hide" id="test4"></table>
							  
							
						 
						</div>
						
				    </div>
				    <div class="layui-tab-item">
						 <div class="layui-form">
							<table class="layui-hide" id="test5"></table>
						</div>
					
				    </div>
				    
				  </div>
				  
				</div>
				  
				</div>
		    </div>
		    <div class="layui-tab-item main_list" >
				<fieldset class="layui-elem-field layui-field-title" style="margin-top: 20px;">
				  <legend>sitemap</legend>
				</fieldset>
				 
				<form class="layui-form" action="">
				  <div class="layui-form-item">
				    <label class="layui-form-label">是否开启</label>
				    <div class="layui-input-block">
				    	<?php if(isset($sitemap['site_auto']) && $sitemap['site_auto']==1){
				    		echo '<input type="checkbox" name="close" lay-skin="switch" lay-filter="switchTest" lay-text="ON|OFF" checked="">';       	 			    			  			
				    	}else{    		 	        	   			 
				    		echo '<input type="checkbox" name="close" lay-skin="switch" lay-filter="switchTest" lay-text="ON|OFF">';     	  	 		    	  	  		
				    	}     			  	     	 	  		 
				    	?>
				      	
				    	
				      
				    </div>
				  </div>
				  <div class="layui-form-item auto_sc" <?php if(isset($sitemap['site_auto']) && $sitemap['site_auto']==1){ echo 'style="display:block"';}else{echo 'style="display:none"';}?>style="display:none">
				    <label class="layui-form-label">自动生成</label>
				    <div class="layui-input-block">
				    	<?php if(isset($sitemap['open']) && ($sitemap['open']==1)){
				    		echo '<input type="checkbox" name="open" lay-skin="switch" lay-text="ON|OFF" checked="">';       	 			    			  			
				    	}else{    		 	        	   			 
				    		echo '<input type="checkbox" name="open" lay-skin="switch" lay-text="ON|OFF">';     	  	 		    	  	  		
				    	}     			  	     	 	  		 
				    	?>
				      	
				    	
				      
				    </div>
				    <span>如果开启当发布新文章时自动生成链接</span>
				  </div>
				  <div class="layui-form-item">
				  		<?php 
				  			if(isset($sitemap['sitemap_url']) && is_array($sitemap['sitemap_url'])){
				  				echo '<div class="layui-input-block">sitemap的XML地址:';
				  				foreach($sitemap['sitemap_url'] as $key=>$val){
				  					echo '<div style="margin-left:50px"><a href="'. $val.'" target="_blank">'.$val.'</a></div>';
				  				}
				  				echo '</div>';
				  			}    	   	 	       	 		 	
				   		?>
				   		<?php 
				  			if(isset($sitemap['sitemap_htmlurl']) && is_array($sitemap['sitemap_htmlurl'])){   
				  				echo '<div class="layui-input-block">sitemap的HTML地址:';
				  				foreach($sitemap['sitemap_htmlurl'] as $key=>$val){
				  					echo '<div style="margin-left:50px"><a href="'. $val.'" target="_blank">'.$val.'</a></div>';
				  				}
				  				echo '</div>';
				  			}       	   	      	  			
				   		?>
				   		<?php 
				  			if(isset($sitemap['time'])){    	 	    	     	 	  		
				   		 		echo '<div class="layui-input-block">生成时间:<a href="'. $sitemap['time'].'">'.$sitemap['time'].'</a></div>';     	 					     		   		
				  			}     	   	 	    	 		 		 
				   		?>
				  </div>
				  <div class="layui-form-item">
				    <div class="layui-input-block">
				    	<input type="hidden" name="BaiduSEO" value="5">
				    	<input type="hidden" name="action" value="BaiduSEO">
				    	<input type="hidden" name="nonce" value="<?php echo wp_create_nonce('BaiduSEO');?>">
				      <button type="submit" class="layui-btn" lay-submit="" lay-filter="demo5">保存</button>
				    </div>
				  </div>
				</form>
		    </div>
		     <div class="layui-tab-item main_list" >
		     	<fieldset class="layui-elem-field layui-field-title" style="margin-top: 20px;">
				  <legend>robots生成</legend>
				</fieldset>
		     	<form class="layui-form" action="">
				  <div class="layui-form-item">
				    <label class="layui-form-label">是否开启</label>
				    <div class="layui-input-block">
				    	<?php if(isset($robot['robot_auto'])&&($robot['robot_auto']==1)){
				    		echo '<input type="checkbox" name="close" lay-skin="switch" lay-text="ON|OFF" checked="">';     	  				    	 	 		 	
				    	}else{      		 	 	    		   		 
				    		echo '<input type="checkbox" name="close" lay-skin="switch" lay-text="ON|OFF">';    	 	   		    	   	  	
				    	}    	  		  	      		 	  
				    	?>
				      
				     
				    </div>
				     <span>开启会生成robots,关闭会删除robots</span>
				  </div>
				  <div class="layui-form-item layui-form-text">
				    
				    <div class="layui-input-block">
				    	<?php if(isset($robot['robot'])){
				    		echo '<textarea  class="layui-textarea" name="robot">'.$robot['robot'].'</textarea>';     		   		     		 				
				    	}else{
				    		echo ' <textarea  class="layui-textarea" name="robot">User-agent: *
Disallow: /wp-admin/
Sitemap: </textarea>';
				    	}     			         		 	 	 
				    	?>
				     
				    </div>
				  </div>
				  <div class="layui-form-item">
				  		<?php  if(isset($robot['url'])){
				  			echo '<div class="layui-input-block">地址：<a href="'.$robot['url'].'" target="_blank">'.$robot['url'].'</a></div>';    	  					        	   
				  		}     		  		     	       
				   		      			 	        	  		
				   		?>
				   		<?php 
				   		if(isset($robot['time'])){    	 			 	     	    	 	
				   			echo '<div class="layui-input-block">生成/删除时间：'.$robot['time'].'</div>';      	 				    			 			 
				   		}    		 	  	      			    
				   		?>
				  </div>
				  <div class="layui-form-item">
				    <div class="layui-input-block">
				    	<input type="hidden" name="BaiduSEO" value="6">
				    	<input type="hidden" name="action" value="BaiduSEO">
				    	<input type="hidden" name="nonce" value="<?php echo wp_create_nonce('BaiduSEO');?>">
				      <button type="submit" class="layui-btn" lay-submit="" lay-filter="demo6">保存</button>
				    </div>
				  </div>
				</form>
		    </div>
		    <div class="layui-tab-item main_list" >
		    	<fieldset class="layui-elem-field layui-field-title" style="margin-top: 20px;">
				  <legend>alt/title属性</legend>
				</fieldset>
				<form class="layui-form" action="">
				 <div class="layui-form-item">
                    <label class="layui-form-label">alt属性</label>
                    <div class="layui-input-block">
                      <input type="radio" name="alt" value="0" title="关闭" <?php if((isset($alt['alt']) && ($alt['alt']==0))|| !isset($alt['alt'])){ echo 'checked=""';}?>>
                      <input type="radio" name="alt" value="1" title="文章标题" <?php if(isset($alt['alt']) && ($alt['alt']==1)){ echo 'checked=""';}?>>
                      <input type="radio" name="alt" value="2" title="图片名称" <?php if(isset($alt['alt']) && ($alt['alt']==2)){ echo 'checked=""';}?>>
                    </div>
                  </div>
			      <div class="layui-form-item">
                    <label class="layui-form-label">title属性</label>
                    <div class="layui-input-block">
                      <input type="radio" name="title" value="0" title="关闭" <?php if((isset($alt['title']) && ($alt['title']==0))|| !isset($alt['title'])){ echo 'checked=""';}?>>
                      <input type="radio" name="title" value="1" title="文章标题" <?php if(isset($alt['title']) && ($alt['title']==1)){ echo 'checked=""';}?>>
                      <input type="radio" name="title" value="2" title="图片名称" <?php if(isset($alt['title']) && ($alt['title']==2)){ echo 'checked=""';}?> >
                    </div>
                  </div>
				  <div class="layui-form-item">
				   		<div class="layui-input-block">主要是利于网站优化的一种，因为图片没有Alt标签会被搜索引擎对网站减分降低权重，因为我们不可能每个图片都可以去添加Alt标签，所以该功能可以大大降低人工成本，将Alt标签自动读取标题及相关的关键词，可以批量优化，减少人工添加的烦恼，从而提升网站权重。</div>
				   		<div class="layui-input-block" style="color:red">（注意：atl标签开启后改变的是文章内img图片,缩略图是因主题影响无法添加alt标签，如果您有特殊要求可以联系客服人工处理。）</div>
				   		
				  </div>
				  <div class="layui-form-item">
				    <div class="layui-input-block">
				    	<input type="hidden" name="BaiduSEO" value="7">
				    	<input type="hidden" name="action" value="BaiduSEO">
				    	<input type="hidden" name="nonce" value="<?php echo wp_create_nonce('BaiduSEO');?>">
				      <button type="submit" class="layui-btn" lay-submit="" lay-filter="demo7">提交</button>
				    </div>
				  </div>
				</form>
					<fieldset class="layui-elem-field layui-field-title" style="margin-top: 20px;">
				  <legend>tag标签内链</legend>
				</fieldset>
				<form class="layui-form" action="">
				  <div class="layui-form-item">
				    <label class="layui-form-label">内链</label>
				    <div class="layui-input-block">
				    	<?php 
				    		if(isset($Tag_manage['open'])&& ($Tag_manage['open']==1)){      		   	    				 		echo '<input type="checkbox" name="open" lay-skin="switch" lay-text="ON|OFF" checked="">';		    				  	 
				      		}else{    	   		      	 	    	    			 		 	
				      			 echo '<input type="checkbox" name="open" lay-skin="switch" lay-text="ON|OFF" >';		
				      		}        	     
				      	?>	        		 	  
				      		
				      	<span style="color:red;vertical-align:middle">提示：请开启该功能以后，在进行关键词添加。否则无法关联URL！</span>
				    </div>
				    
				  </div>
				  <div class="layui-form-item">
				    <label class="layui-form-label">自动添加</label>
				    <div class="layui-input-block">
				    	<?php 
				    		if(isset($Tag_manage['auto'])&& ($Tag_manage['auto']==1)){      		   	    				 		echo '<input type="checkbox" name="auto" lay-skin="switch" lay-text="ON|OFF" checked="">';		    				  	 
				      		}else{    	   		      	 	    	    			 		 	
				      			 echo '<input type="checkbox" name="auto" lay-skin="switch" lay-text="ON|OFF" >';		
				      		}            	     
				      	?>	        		 	  
				      		
				      	<span style="color:red;vertical-align:middle">提示：开启后添加标签、发布文章、修改文章、文章与标签会自动关联</span>
				    </div>
				    
				  </div>
				   <div class="layui-form-item">
				    <label class="layui-form-label">是否加粗</label>
				    <div class="layui-input-block">
				      <input type="radio" name="bold" value="0" title="否" <?php if($Tag_manage['bold']==0){echo 'checked=""';}?>>
				      <input type="radio" name="bold" value="1" title="是" <?php if($Tag_manage['bold']==1){echo 'checked=""';}?>>
				    </div>
				  </div>
				  <div >
				  	<label class="layui-form-label">改变颜色</label>
				    <div class="layui-input-block">
				      <div class="layui-input-inline" style="width: 120px;">
				        <input type="text" value="<?php echo $Tag_manage['color']; ?>" name="color" placeholder="请选择颜色" class="layui-input" id="test-form-input">
				      </div>
				      <div class="layui-inline" style="left: -4px;">
				        <div id="test-form"></div>
				      </div>
				</div>
				</div>
				<div class="layui-form-item" style="margin-top:50px">
				  	<input type="hidden" name="BaiduSEO" value="19">
				  	<input type="hidden" name="action" value="BaiduSEO">
				  	<input type="hidden" name="nonce" value="<?php echo wp_create_nonce('BaiduSEO');?>">
				    <div class="layui-input-block">
				      <button type="submit" class="layui-btn" lay-submit="" lay-filter="demo19">保存</button>
				      <a class="layui-btn layui-btn-normal" href="/wp-admin/edit-tags.php?taxonomy=post_tag" style="color:#fff">标签列表</a>
				    </div>
				</div>
				</form>
			
					<div class="list_key1">
					<div class="layui-block list" style="overflow:hidden;margin-top:20px;margin-left:80px">
					
						<div class="layui-input-inline">
					        <input type="text" name="tag"  placeholder="标签" autocomplete="off" class="layui-input" >
					    </div>
					    <div class="layui-input-inline">
					        <input type="text" name="url"  placeholder="跳转链接URL" autocomplete="off" class="layui-input" >
					    </div>
					    <div class="layui-input-inline jiahao1"><img src="<?php echo  plugin_dir_url( __FILE__ );?>image/jiahao.png" style="width:30px;height:30px;"></div>
					    
					</div>
					</div>
					<div style="border-top:1px solid #ccc;border-bottom:1px solid #ccc;min-height:200px;margin-top:20px">
					    <form class="layui-form" action="">
            				 <div class="layui-form-item" pane="">
            				    <label class="layui-form-label">每秒添加文章数</label>
            				    <div class="layui-input-block">
            				      <input type="radio" name="tag_num" value="20" title="20条" checked="">
            				      <input type="radio" name="tag_num" value="50" title="50条">
            				      <input type="radio" name="tag_num" value="100" title="100条" >
            				    </div>
            				  </div>
            				   <div class="layui-form-item">
                				    <label class="layui-form-label">每篇文章限制标签数</label>
                				    <div class="layui-input-inline">
                				      <input type="text" name="article_tag_num"  lay-verify="required" autocomplete="off" placeholder="请输入" class="layui-input" >
                				    </div>
                				      <label class="layui-form-label" style="width:10px;padding:9px 0px" >个</label>
                				  </div>
            			 </form>
            			 <div class="layui-progress layui-progress-big tag_solid" lay-showpercent="true" style="display:none">
				  
    						 <div class="layui-progress layui-progress-big" lay-showpercent="true" lay-filter="demo">
    						  <div class="layui-progress-bar layui-bg-red" lay-percent="1%"></div>
    						</div>
    					</div>
            			 <button type="button" class="layui-btn layui-btn-normal pltj_tag" style="margin-top:30px">一键添加标签</button>
            			 <p style="color:red">提示：该功能会批量修改文章所有关联的标签，请谨慎使用</p>
					</div>
		    </div>
		    <div class="layui-tab-item main_list" >
				<fieldset class="layui-elem-field layui-field-title" style="margin-top: 20px;">
				  <legend>301重向<button class="layui-btn url_301">301检测</button></legend>
				</fieldset>
				
				<form class="layui-form" action="">
				 
				<fieldset class="layui-elem-field layui-field-title" style="margin-top: 20px;">
				  <legend>404页面</legend>
				</fieldset>
				 <div class="layui-form-item">
				    <label class="layui-form-label">是否开启</label>
				    <div class="layui-input-block">
				    		<?php if(isset($seo_301_404_url['404_url'])&&($seo_301_404_url['404_url']==1)){
					    		echo '<input type="checkbox" name="open" lay-skin="switch" lay-text="ON|OFF" checked="">';     	  				    	 	 		 	
					    	}else{      		 	 	    		   		 
					    		echo '<input type="checkbox" name="open" lay-skin="switch" lay-text="ON|OFF">';    	 	   		    	   	  	
					    	}    	  		  	      		 	  
				    	?>
				      
				     
				    </div>
				     
				  </div>
				  <div class="layui-form-item">
				   		<div class="layui-input-block">该配置需要服务器环境配置的配合使用</div>
				   		
				  </div>
				  <div class="layui-form-item">
				    <div class="layui-input-block">
				    	<input type="hidden" name="BaiduSEO" value="8">
				    	<input type="hidden" name="action" value="BaiduSEO">
				    	<input type="hidden" name="nonce" value="<?php echo wp_create_nonce('BaiduSEO');?>">
				      <button type="submit" class="layui-btn" lay-submit="" lay-filter="demo8">提交</button>
				    </div>
				  </div>
				</form>
					<fieldset class="layui-elem-field layui-field-title" style="margin-top: 20px;">
				  <legend>category</legend>
				</fieldset>
				<form class="layui-form" action="">
				 <div class="layui-form-item">
				    <label class="layui-form-label">是否开启</label>
				    <div class="layui-input-block">
				    		<?php if(isset($category['istrue'])&&($category['istrue']==1)){
					    		echo '<input type="checkbox" name="open" lay-skin="switch" lay-text="ON|OFF" checked="">';     	  				    	 	 		 	
					    	}else{      		 	 	    		   		 
					    		echo '<input type="checkbox" name="open" lay-skin="switch" lay-text="ON|OFF">';    	 	   		    	   	  	
					    	}    	  		  	      		 	  
				    	?>
				      
				     
				    </div>
				     
				  </div>
				  <div class="layui-form-item">
				   		<div class="layui-input-block">去除分类页面链接中的"category"等字段</div>
				   		
				  </div>
				  <div class="layui-form-item">
				    <div class="layui-input-block">
				    	<input type="hidden" name="BaiduSEO" value="26">
				    	<input type="hidden" name="action" value="BaiduSEO">
				    	<input type="hidden" name="nonce" value="<?php echo wp_create_nonce('BaiduSEO');?>">
				      <button type="submit" class="layui-btn" lay-submit="" lay-filter="demo26">提交</button>
				    </div>
				  </div>
				</form>
		    </div>
		     <div class="layui-tab-item main_list" >
		     	<fieldset class="layui-elem-field layui-field-title" style="margin-top: 20px;">
				  <legend>百度收录查询</legend>
				</fieldset>
				<blockquote class="layui-elem-quote layui-text">
  					注：百度收录查询，算法是根据文章链接及标题在服务器所在IP区域是否收录，并非本地IP，所以各个地区查询及收录不会一致。
				</blockquote>
				<form class="layui-form" action="">
				 <div class="layui-form-item" pane="">
				    <label class="layui-form-label">每秒查询条数</label>
				    <div class="layui-input-block">
				      <input type="radio" name="num" value="2" title="2条" checked="">
				      <input type="radio" name="num" value="5" title="5条">
				      <input type="radio" name="num" value="10" title="10条" >
				    </div>
				  </div>
				</form>
				<div class="layui-progress layui-progress-big box_solid" lay-showpercent="true" style="display:none">
				  
					 <div class="layui-progress layui-progress-big" lay-showpercent="true" lay-filter="demo">
					  <div class="layui-progress-bar layui-bg-red" lay-percent="1%"></div>
					</div>
				</div>
				<blockquote class="layui-elem-quote layui-text">
  					<button type="button" class="layui-btn seo_sl_cat">查询</button>
				    <form class="layui-form" action="" onsubmit="return false">
					<div class="layui-form-item" pane="">
					    <label class="layui-form-label">每秒推送条数</label>
					    <div class="layui-input-block">
					      <input type="radio" name="wsl_zz_num" value="200" title="200条" checked="">
					      <input type="radio" name="wsl_zz_num" value="300" title="300条">
					      <input type="radio" name="wsl_zz_num" value="500" title="500条" >
					    </div>
					  </div>
					 </form>
					 <div class="layui-progress layui-progress-big wsl_zz_solid" lay-showpercent="true" style="display:none">
				  
						 <div class="layui-progress layui-progress-big" lay-showpercent="true" lay-filter="demo">
						  <div class="layui-progress-bar layui-bg-red" lay-percent="1%"></div>
						</div>
					</div>
				    <button type="button" class="layui-btn layui-btn-warm wsl_plts_zz">一键推送未收录到百度站长</button>
				</blockquote>
				<div class="layui-tab">
				  <ul class="layui-tab-title">
				    <li class="layui-this">未收录</li>
				    <li>已收录</li>
				  
				  </ul>
				
				
				  <div class="layui-tab-content">
				    <div class="layui-tab-item layui-show">
				      <div class="layui-form">
							
								<table class="layui-hide" id="test1"></table>
							  
							
						 
						</div>
						
				    </div>
				    <div class="layui-tab-item">
						<div class="layui-form">

							<table class="layui-hide" id="test2"></table>
						</div>
					
				    </div>
				    
				  </div>
				</div>
		    </div>
		    <div class="layui-tab-item main_list" >
		    	<fieldset class="layui-elem-field layui-field-title" style="margin-top: 20px;">
				  <legend>网站蜘蛛</legend>
				</fieldset>
				<form class="layui-form" action="">
				  <div class="layui-form-item">
				    <label class="layui-form-label">是否开启</label>
				    <div class="layui-input-block">
				    	<?php 
				    		if(isset($zhizhu['auto']) && ($zhizhu['auto']==1)){
				    			 echo '<input type="checkbox" name="close" lay-skin="switch" lay-text="ON|OFF" checked="">';
				    		}else{
				    			echo '<input type="checkbox" name="close" lay-skin="switch" lay-text="ON|OFF">';
				    		}
				    	?>
				    </div>
				  </div>
				  <div class="layui-form-item">
				   		<div class="layui-input-block">网站蜘蛛，是根据蜘蛛IP定位访问本网站哪个URL，可以根据该信息及时修改Robots.txt引导蜘蛛读取质量高的URL。
								代码：200，正常
								代码：301，跳转重向
								代码：404，无该页面
								（建议多注意404/301信息，出现太多相应蜘蛛可以在Robots.txt设置屏蔽目录）。</div>
				   		<div class="layui-input-block">开启网站蜘蛛以后会增加服务器负荷，如果觉得网站卡顿可关闭监控网站蜘蛛。</div>
				  </div>
				  <div class="layui-form-item">
				    <div class="layui-input-block">
				    	<input type="hidden" name="BaiduSEO" value="12">
				    	<input type="hidden" name="action" value="BaiduSEO">
				    	<input type="hidden" name="nonce" value="<?php echo wp_create_nonce('BaiduSEO');?>">
				      <button type="submit" class="layui-btn" lay-submit="" lay-filter="demo12">提交</button>
				    </div>
				  </div>
				</form>
				
				<div style="clear:both;line-height:40px">
					<div style="width:8%;float:left;vertical-align:middle;">百度(<?php echo $baidu; ?>):</div>
					<div class="layui-progress" style="width:92%;float:left;top:17px">
					  <div class="layui-progress-bar layui-bg-red" lay-percent="<?php echo 100*$baidu/$total.'%';?>"></div>
					</div>
				</div>
				<div style="clear:both;line-height:40px">
					<div style="width:8%;float:left;vertical-align:middle;">谷歌(<?php echo $guge; ?>):</div>
					<div class="layui-progress" style="width:92%;float:left;top:17px">
					  <div class="layui-progress-bar layui-bg-orange" lay-percent="<?php echo 100*$guge/$total.'%';?>"></div>
					</div>
				</div>
				<div style="clear:both;line-height:40px">
					<div style="width:8%;float:left;vertical-align:middle;">360(<?php echo $l_360; ?>):</div>
					<div class="layui-progress" style="width:92%;float:left;top:17px">
					  <div class="layui-progress-bar layui-bg-green" lay-percent="<?php echo 100*$l_360/$total.'%';?>"></div>
					</div>
				</div>
			
				 <div style="clear:both;line-height:40px">
					<div style="width:8%;float:left;vertical-align:middle;">搜狗(<?php echo $sougou; ?>):</div>
					<div class="layui-progress" style="width:92%;float:left;top:17px">
					  <div class="layui-progress-bar layui-bg-blue" lay-percent="<?php echo 100*$sougou/$total.'%';?>"></div>
					</div>
				</div>
				<div style="clear:both;line-height:40px">
					<div style="width:8%;float:left;vertical-align:middle;">神马(<?php echo $shenma; ?>):</div>
					<div class="layui-progress" style="width:92%;float:left;top:17px">
					  <div class="layui-progress-bar layui-bg-cyan" lay-percent="<?php echo 100*$shenma/$total.'%';?>"></div>
					</div>
				</div>
				<div style="clear:both;line-height:40px">
					<div style="width:8%;float:left;vertical-align:middle;">必应(<?php echo $biying; ?>):</div>
					<div class="layui-progress" style="width:92%;float:left;top:17px">
					  <div class="layui-progress-bar layui-bg-cyan" lay-percent="<?php echo 100*$biying/$total.'%';?>"></div>
					</div>
				</div>
				
				<div style="clear:both;line-height:40px">
					<div style="width:8%;float:left;vertical-align:middle;">头条(<?php echo $toutiao; ?>):</div>
					<div class="layui-progress" style="width:92%;float:left;top:17px">
					  <div class="layui-progress-bar layui-bg-cyan" lay-percent="<?php echo 100*$toutiao/$total.'%';?>"></div>
					</div>
				</div>
				<div style="clear:both;"></div>
				<div class="layui-form" style="margin:20px 0px">
				 <div class="layui-inline">
				      <label class="layui-form-label">开始日期</label>
				      <div class="layui-input-inline">
				        <input type="text" class="layui-input" name="start" id="test7" placeholder="yyyy-MM-dd">
				      </div>
			    </div>
			     <div class="layui-inline">
			      <label class="layui-form-label">结束日期</label>
			      <div class="layui-input-inline">
			        <input type="text" class="layui-input" name="end" id="test8" placeholder="yyyy-MM-dd">
			      </div>
			    </div>
			    </div>
				<div class="layui-form">
					<button type="button" class="layui-btn layui-btn-sm zhizhu" data-type="0">所有记录</button>
					<button type="button" class="layui-btn layui-btn-sm zhizhu layui-btn-primary" data-type="1">百度</button>
					<button type="button" class="layui-btn layui-btn-sm zhizhu layui-btn-primary" data-type="2">谷歌</button>
					<button type="button" class="layui-btn layui-btn-sm zhizhu layui-btn-primary" data-type="3">360</button>
					<button type="button" class="layui-btn layui-btn-sm zhizhu layui-btn-primary" data-type="4">搜狗</button>
					<button type="button" class="layui-btn layui-btn-sm zhizhu layui-btn-primary" data-type="5">神马</button>
					<button type="button" class="layui-btn layui-btn-sm zhizhu layui-btn-primary" data-type="6">必应</button>
					<button type="button" class="layui-btn layui-btn-sm zhizhu layui-btn-primary" data-type="7">头条</button>
					<button type="button" class="layui-btn layui-btn-sm zhizhu layui-btn-primary" data-type="8">301记录</button>
					<button type="button" class="layui-btn layui-btn-sm zhizhu layui-btn-primary" data-type="9">404记录</button>
					<button type="button" class="layui-btn layui-btn-sm zhizhu layui-btn-primary" data-type="10">200记录</button>
					<button type="button" class="layui-btn layui-btn-sm clear_log layui-btn-danger" >清除记录</button>
					<table class="layui-hide" id="test3"></table>
				</div>
		    </div>
		    <div class="layui-tab-item main_list">
				<fieldset class="layui-elem-field layui-field-title" style="margin-top: 20px;">
				  <legend>网站死链</legend>
				</fieldset>
				 
				<form class="layui-form" action="" >

				  <div class="layui-progress layui-progress-big silian_solid" lay-showpercent="true" style="display:none">
				  
						 <div class="layui-progress layui-progress-big" lay-showpercent="true" lay-filter="demo1">
						  <div class="layui-progress-bar layui-bg-red" lay-percent="1%"></div>
						</div>
					</div>
				  <div class="layui-form-item">
				  		<?php 
				  			if(isset($silian['silian_url'])){    	  	 		      		 				
				   		 		echo '<div class="layui-input-block">死链的XML地址:<a href="'. $silian['silian_url'].'" target="_blank">'.$silian['silian_url'].'</a></div>';     	     	    	       
				  			}    	   	 	       	 		 	
				   		?>
				   		<?php 
				  			if(isset($silian['silian_htmlurl'])){   
				  			    
				   		 		echo '<div class="layui-input-block">死链的txt地址:<a href="'. $silian['silian_htmlurl'].'" target="_blank">'.$silian['silian_htmlurl'].'</a></div>';     		           	  	  
				  			}       	   	      	  			
				   		?>
				   		<?php 
				  			if(isset($silian['time'])){    	 	    	     	 	  		
				   		 		echo '<div class="layui-input-block">生成时间:<a href="'. $silian['time'].'">'.$silian['time'].'</a></div>';     	 					     		   		
				  			}     	   	 	    	 		 		 
				   		?>
				  </div>
				  <div class="layui-form-item">
				    <div class="layui-input-block">
				    	<input type="hidden" name="BaiduSEO" value="14">
				    	<input type="hidden" name="action" value="BaiduSEO">
				    	<input type="hidden" name="nonce" value="<?php echo wp_create_nonce('BaiduSEO');?>">
				      <button type="submit" class="layui-btn" lay-submit="" lay-filter="demo14">生成</button>
				       <button type="submit" class="layui-btn" lay-submit="" lay-filter="demo14">一键更新</button>
				    </div>
				  </div>
				</form>
				<div class="layui-input-block">计划任务:<?php echo get_option('siteurl').'?BaiduSEO=1&silian=1&zhou=1'?></div>
				<div class="layui-input-block">注：死链是根据“网站蜘蛛”读取到的404页面所生成的死链，避免了每日查看网站日志去手动添加死链的烦恼，将生成的死链提交给百度站长。</div>
				<div class="layui-input-block">（死链可以自动生成或手动生成）</div>
				<div class="layui-input-block">计划任务需要配合宝塔定时触发：<a href="https://www.seohnzz.com/archives/135.html" target="_blank" >详细点击阅读</a></div>
		    </div>
		     <div class="layui-tab-item main_list" >
				<fieldset class="layui-elem-field layui-field-title" style="margin-top: 20px;">
				  <legend>关键词排名</legend>
				</fieldset>
				
				<form class="layui-form" action="">
					<div class="layui-form-item keywords_add">
						<div class="layui-block" >
						     <label class="layui-form-label">关键词</label>
						     <div class="layui-input-inline">
						    	<input type="text" name="keyword"  autocomplete="off" class="layui-input" placeholder="输入需要监控排名的关键词">
						     </div>
						     <div class="layui-inline">
    							
							      	
							        <select name="type" lay-verify="required">
							         	<option value="0">百度pc</option>
										<option value="1">百度手机</option>
							        </select>
							      </div>
						     <div class="layui-inline jiahao" style="margin-top:4px"><img src="<?php echo  plugin_dir_url( __FILE__ );?>image/jiahao.png" style="width:30px;height:30px"></div>
						</div>
						
					</div>
				
					<div class="layui-form-item">
					    <div class="layui-input-block">
					      <p style="margin-top:20px">关键词排名监控，请提交你需要查询及监控的关键词。（只能查询及监控前50名的关键词，关键词添加以后需要等待5-15分钟后查看排名）</p>
					      <p>目前只能监控电脑版，手机版及其他搜索引擎正在逐步开发中。</p>
					      <p style="color:red">提示：关键词每次添加一个</p>
					    </div>
					 </div>
				
						<div class="layui-form">
							<table class="layui-hide" id="test6"></table>
						</div>
				    
				</form>
		    </div>
		    <div class="layui-tab-item main_list">
		          <table class="layui-table">
                <colgroup>
                  <col width="33%">
                  <col width="33%">
                  <col>
                </colgroup>
                <thead>
                  <tr>
                    <th>功能对比</th>
                    <th>免费版</th>
                    <th>授权版</th>
                  </tr> 
                </thead>
                <tbody>
                  <tr>
                    <td>SEO首页</td>
                    <td><img src="<?php echo  plugin_dir_url( __FILE__ );?>image/duihao.png"></td>
                    <td><img src="<?php echo  plugin_dir_url( __FILE__ );?>image/duihao.png"></td>
                    
                  </tr>
                  <tr>
                    <td>SEO分栏页</td>
                    <td><img src="<?php echo  plugin_dir_url( __FILE__ );?>image/duihao.png"></td>
                    <td><img src="<?php echo  plugin_dir_url( __FILE__ );?>image/duihao.png"></td>
                    
                  </tr>
                  <tr>
                    <td>百度站长信息</td>
                    <td><img src="<?php echo  plugin_dir_url( __FILE__ );?>image/duihao.png"></td>
                    <td><img src="<?php echo  plugin_dir_url( __FILE__ );?>image/duihao.png"></td>
                    
                  </tr>
                  <tr>
                    <td>百度站长批量推送</td>
                    <td><img src="<?php echo  plugin_dir_url( __FILE__ );?>image/duihao.png"></td>
                    <td><img src="<?php echo  plugin_dir_url( __FILE__ );?>image/duihao.png"></td>
                    
                  </tr>
                  <tr>
                    <td>快速收录手动提交</td>
                    <td><img src="<?php echo  plugin_dir_url( __FILE__ );?>image/duihao.png"></td>
                    <td><img src="<?php echo  plugin_dir_url( __FILE__ );?>image/duihao.png"></td>
                    
                  </tr>
                  
                  <tr>
                    <td>sitemap开启</td>
                    <td><img src="<?php echo  plugin_dir_url( __FILE__ );?>image/duihao.png"></td>
                    <td><img src="<?php echo  plugin_dir_url( __FILE__ );?>image/duihao.png"></td>
                    
                  </tr>
                  <tr>
                    <td>robots生成</td>
                    <td><img src="<?php echo  plugin_dir_url( __FILE__ );?>image/duihao.png"></td>
                    <td><img src="<?php echo  plugin_dir_url( __FILE__ );?>image/duihao.png"></td>
                    
                  </tr>
                  <tr>
                    <td>图片alt属性</td>
                    <td><img src="<?php echo  plugin_dir_url( __FILE__ );?>image/duihao.png"></td>
                    <td><img src="<?php echo  plugin_dir_url( __FILE__ );?>image/duihao.png"></td>
                    
                  </tr>
                  <tr>
                    <td>图片title属性</td>
                    <td><img src="<?php echo  plugin_dir_url( __FILE__ );?>image/duihao.png"></td>
                    <td><img src="<?php echo  plugin_dir_url( __FILE__ );?>image/duihao.png"></td>
                    
                  </tr>
                  <tr>
                    <td>301重向检测</td>
                    <td><img src="<?php echo  plugin_dir_url( __FILE__ );?>image/duihao.png"></td>
                    <td><img src="<?php echo  plugin_dir_url( __FILE__ );?>image/duihao.png"></td>
                    
                  </tr>
                  <tr>
                    <td>404页面</td>
                    <td><img src="<?php echo  plugin_dir_url( __FILE__ );?>image/duihao.png"></td>
                    <td><img src="<?php echo  plugin_dir_url( __FILE__ );?>image/duihao.png"></td>
                    
                  </tr>
                  <tr>
                    <td>百度收录查询</td>
                    <td><img src="<?php echo  plugin_dir_url( __FILE__ );?>image/duihao.png"></td>
                    <td><img src="<?php echo  plugin_dir_url( __FILE__ );?>image/duihao.png"></td>
                    
                  </tr>
                  <tr>
                    <td>网站蜘蛛开启</td>
                    <td><img src="<?php echo  plugin_dir_url( __FILE__ );?>image/duihao.png"></td>
                    <td><img src="<?php echo  plugin_dir_url( __FILE__ );?>image/duihao.png"></td>
                    
                  </tr>
                  <tr>
                    <td>网站蜘蛛分类查询</td>
                    <td><img src="<?php echo  plugin_dir_url( __FILE__ );?>image/duihao.png"></td>
                    <td><img src="<?php echo  plugin_dir_url( __FILE__ );?>image/duihao.png"></td>
                    
                  </tr>
                  <tr>
                    <td>网站蜘蛛按时间查询</td>
                    <td><img src="<?php echo  plugin_dir_url( __FILE__ );?>image/duihao.png"></td>
                    <td><img src="<?php echo  plugin_dir_url( __FILE__ );?>image/duihao.png"></td>
                    
                  </tr><tr>
                    <td>网站蜘蛛抓取地址</td>
                    <td><img src="<?php echo  plugin_dir_url( __FILE__ );?>image/duihao.png"></td>
                    <td><img src="<?php echo  plugin_dir_url( __FILE__ );?>image/duihao.png"></td>
                    
                  </tr>
                  <tr>
                    <td>网站蜘蛛抓取状态</td>
                    <td><img src="<?php echo  plugin_dir_url( __FILE__ );?>image/duihao.png"></td>
                    <td><img src="<?php echo  plugin_dir_url( __FILE__ );?>image/duihao.png"></td>
                    
                  </tr>
                  
                  <tr>
                    <td>百度站长自动推送</td>
                    <td>无</td>
                    <td><img src="<?php echo  plugin_dir_url( __FILE__ );?>image/duihao.png"></td>
                  </tr>
                  <tr>
                    <td>百度站长一键推送</td>
                    <td>无</td>
                    <td><img src="<?php echo  plugin_dir_url( __FILE__ );?>image/duihao.png"></td>
                  </tr>
                  <tr>
                    <td>百度站长定时推送</td>
                    <td>无</td>
                    <td><img src="<?php echo  plugin_dir_url( __FILE__ );?>image/duihao.png"></td>
                  </tr>
                  <tr>
                    <td>快速收录自动推送</td>
                    <td>无</td>
                    <td><img src="<?php echo  plugin_dir_url( __FILE__ );?>image/duihao.png"></td>
                  </tr>
                  
                  <tr>
                    <td>快速收录一键推送</td>
                    <td>无</td>
                    <td><img src="<?php echo  plugin_dir_url( __FILE__ );?>image/duihao.png"></td>
                  </tr>
                  <tr>
                    <td>快速收录定时推送</td>
                    <td>无</td>
                    <td><img src="<?php echo  plugin_dir_url( __FILE__ );?>image/duihao.png"></td>
                  </tr>
                  <tr>
                    <td>百度快速收录一键重置</td>
                    <td>无</td>
                    <td><img src="<?php echo  plugin_dir_url( __FILE__ );?>image/duihao.png"></td>
                    
                  </tr>
                  <tr>
                    <td>sitemap自动生成</td>
                    <td>无</td>
                    <td><img src="<?php echo  plugin_dir_url( __FILE__ );?>image/duihao.png"></td>
                  </tr>
                  <tr>
                    <td>tag标签内链</td>
                    <td>无</td>
                    <td><img src="<?php echo  plugin_dir_url( __FILE__ );?>image/duihao.png"></td>
                  </tr>
                  <tr>
                    <td>关键词加粗</td>
                    <td>无</td>
                    <td><img src="<?php echo  plugin_dir_url( __FILE__ );?>image/duihao.png"></td>
                  </tr>
                  <tr>
                    <td>关键词变色</td>
                    <td>无</td>
                    <td><img src="<?php echo  plugin_dir_url( __FILE__ );?>image/duihao.png"></td>
                  </tr>
                  <tr>
                    <td>关键词带超链</td>
                    <td>无</td>
                    <td><img src="<?php echo  plugin_dir_url( __FILE__ );?>image/duihao.png"></td>
                  </tr>
                  <tr>
                    <td>添加tag</td>
                    <td>无</td>
                    <td><img src="<?php echo  plugin_dir_url( __FILE__ );?>image/duihao.png"></td>
                  </tr>
                  <tr>
                    <td>文章一键打标签</td>
                    <td>无</td>
                    <td><img src="<?php echo  plugin_dir_url( __FILE__ );?>image/duihao.png"></td>
                  </tr>
                   <tr>
                    <td>分栏页链接去category</td>
                    <td>无</td>
                    <td><img src="<?php echo  plugin_dir_url( __FILE__ );?>image/duihao.png"></td>
                  </tr>
                  <tr>
                    <td>批量推送未收录文章到百度</td>
                    <td>无</td>
                    <td><img src="<?php echo  plugin_dir_url( __FILE__ );?>image/duihao.png"></td>
                  </tr>
                 
                  <tr>
                    <td>百度蜘蛛清除记录</td>
                    <td>无</td>
                    <td><img src="<?php echo  plugin_dir_url( __FILE__ );?>image/duihao.png"></td>
                  </tr>
                  <tr>
                    <td>死链生成</td>
                    <td>无</td>
                    <td><img src="<?php echo  plugin_dir_url( __FILE__ );?>image/duihao.png"></td>
                  </tr>
                  <tr>
                    <td>死链一键更新</td>
                    <td>无</td>
                    <td><img src="<?php echo  plugin_dir_url( __FILE__ );?>image/duihao.png"></td>
                  </tr>
                  <tr>
                    <td>死链定时更新</td>
                    <td>无</td>
                    <td><img src="<?php echo  plugin_dir_url( __FILE__ );?>image/duihao.png"></td>
                  </tr>
                  <tr>
                    <td>关键词排名(pc版)</td>
                    <td>无</td>
                    <td><img src="<?php echo  plugin_dir_url( __FILE__ );?>image/duihao.png"></td>
                  </tr>
                   <tr>
                    <td>关键词排名(手机版)</td>
                    <td>无</td>
                    <td><img src="<?php echo  plugin_dir_url( __FILE__ );?>image/duihao.png"></td>
                  </tr>
                </tbody>
              </table>
              <style>
                    .connect>div{
                      margin-left:20px;
                      line-height:30px;
                    }
              </style>
              <div style="border:2px solid #ccc;overflow:hidden" class="connect">
                <div style="float:left">
		        <div>百度站长SEO合集插件视频讲解（第一部）：<a href="https://www.seohnzz.com/archives/226.html" target="_blank">https://www.seohnzz.com/archives/226.html</a></div>
		        <div>TAG标签使用方法视频讲解(第二部)：<a href="https://www.seohnzz.com/archives/276.html" target="_blank">https://www.seohnzz.com/archives/276.html</a></div>
		        <div>交流QQ群：1077537009</div>
		        <div>客服QQ：1500351892</div>
		        <div>上述部分功能，都为初始版本如果出现BUG问题请及时联系我们网址：<a href="https://www.seohnzz.com" target="_blank">www.seohnzz.com</a></div>
		        <div>需要注意本插件需要依赖于第三方授权才可以正常使用授权地址：<a href="https://www.seohnzz.com" target="_blank">wp.seohnzz.com</a></div>
		        <div>在使用我们插件的同时请阅读我们的第三方用户服务协议条款：<a href="http://wp.seohnzz.com/mch/index/server" target="_blank">第三方用户服务协议条款</a></div>
		        <div><a href="https://www.seohnzz.com">www.seohnzz.com(可接定制开发、网站、小程序、公众号、seo/sem优化)</a></div>
		        </div>
		        <div style="float:right">
    		        <div style="float:left"><img src="<?php echo  plugin_dir_url( __FILE__ );?>image/zfb.png" style="width:234px"></div>
    		        <div style="float:right"><img src="<?php echo  plugin_dir_url( __FILE__ );?>image/wx.png" style="width:230px"></div>
		        </div>
		    </div>
		    </div>
		    
		  </div>
		</div>
		<script>
		jQuery(document).ready(function($){
		layui.use('element', function(){
		  var $ = layui.jquery
		  ,element = layui.element; //Tab的切换功能，切换事件监听等，需要依赖element模块
		  
		  //触发事件
		  var active = {
		    tabAdd: function(){
		      //新增一个Tab项
		      element.tabAdd('demo', {
		        title: '新选项'+ (Math.random()*1000|0) //用于演示
		        ,content: '内容'+ (Math.random()*1000|0)
		        ,id: new Date().getTime() //实际使用一般是规定好的id，这里以时间戳模拟下
		      })
		    }
		    ,tabDelete: function(othis){
		      //删除指定Tab项
		      element.tabDelete('demo', '44'); //删除：“商品管理”
		      
		      
		      othis.addClass('layui-btn-disabled');
		    }
		    ,tabChange: function(){
		      //切换到指定Tab项
		      element.tabChange('demo', '22'); //切换到：用户管理
		    }
		  };
		  
		  $('.site-demo-active').on('click', function(){
		    var othis = $(this), type = othis.data('type');
		    active[type] ? active[type].call(this, othis) : '';
		  });
		  
		  //Hash地址的定位
		  var layid = location.hash.replace(/^#test=/, '');
		  element.tabChange('test', layid);
		  
		  element.on('tab(test)', function(elem){
		    location.hash = 'test='+ $(this).attr('lay-id');
		  });

	  	$('.seo_sl_cat').click(function(){
	  		var page = $('input[name="num"]:checked').val();
		  	$('.box_solid').css('display','block');
			 var DISABLED = 'layui-btn-disabled';
		      if($(this).hasClass(DISABLED)) return;
		    $(this).addClass(DISABLED);
			seo_sl_cat(1,element,page);
		  })
		 	function seo_sl_cat(num,element,page){
	        	
        		$.ajax({
	        		url:'',
	        		type:'post',
	        		data:{data:'{"seo":"1","BaiduSEO":"9","seo_url_sl":"1","num":"'+num+'","page":"'+page+'","nonce":"<?php echo wp_create_nonce('BaiduSEO');?>","action":"BaiduSEO"}'},
	        		dataType: 'json',
	        		success:function(data){
	        			var clock='';
	        			if(data.msg==3){
				  				layer.confirm('该功能,点击‘确定’后登录官网进行授权', {
								  btn: ['确定','取消'] //按钮
								}, function(){
								  window.location.href='http://wp.seohnzz.com/mch/login/index#enroll';
								}, function(){
								  
								});	
	        			}else if(data.msg){
	        				var no=++data.num;
	        			
						 	element.progress('demo', data.percent);
	        				var clock = setInterval(seo_sl_cat(no,element,page), 10); 
	        			}else{
	        				if(typeof(clock) == undefined ){
								
	        				}else{
	        					clearInterval(clock);
	        				}
	        				$('.box_solid').css('display','none');
							layer.alert('执行完成');
							location.reload();
	        			}
	        			
	        		}
	        	})
        	} 
		});
	});
		</script>
		<script>
		jQuery(document).ready(function($){
			layui.use(['form', 'layedit', 'laydate','laypage','layer','table','element','colorpicker'], function(){
			  var form = layui.form
			  ,layer = layui.layer
			  ,laypage = layui.laypage
			  ,table = layui.table
			  ,colorpicker = layui.colorpicker
			  ,element= layui.element;
			  var laydate = layui.laydate;
			 form.on('select(cate)', function(data){
             	$.ajax({
	        		url:'',
	        		type:'post',
	        		data:{data:'{"BaiduSEO":"27","id":'+data.value+',"nonce":"<?php echo wp_create_nonce('BaiduSEO');?>","action":"BaiduSEO"}'},
	        		dataType: 'json',
	        		success:function(data){
	        			if(data.msg){
	        			    if(data.cate.description!=undefined){
	        			       $('.cate_seo').find('textarea[name="description"]').val(data.cate.description); 
	        			    }else{
	        			        $('.cate_seo').find('textarea[name="description"]').val('');
	        			    }
	        			    if(data.cate.title!=undefined){
	        			        $('.cate_seo').find('input[name="title"]').val(data.cate.title); 
	        			    }else{
	        			        $('.cate_seo').find('input[name="title"]').val('');
	        			    }
	        			    if(data.cate.keywords!=undefined){
	        			        $('.cate_seo').find('input[name="keywords"]').val(data.cate.keywords); 
	        			    }else{
	        			        $('.cate_seo').find('input[name="keywords"]').val('');
	        			    }
	        			}else{
	        			     $('.cate_seo').find('textarea[name="description"]').val('');
	        			     $('.cate_seo').find('input[name="title"]').val('');
	        			     $('.cate_seo').find('input[name="keywords"]').val('');
	        			}
	        			
	        		}
	        	})
			    return false;
            });
				var color = "<?php echo $Tag_manage['color']; ?>";
			   //表单赋值
				  colorpicker.render({
				    elem: '#test-form'
				    ,color: color
				    ,done: function(color){
				      $('#test-form-input').val(color);
				    }
				  });
			  //常规用法
			  laydate.render({
			    elem: '#test7'
			     ,type: 'datetime'
			  });
			   laydate.render({
			    elem: '#test8'
			     ,type: 'datetime'
			     ,done: function(value, date, endDate){
			     	console.log(value);
			     	
						$('.zhizhu').each(function(){
							var str =$(this).attr('class');
							
							if(str.indexOf('layui-btn-primary')=='-1'){
								
								var type = $(this).attr('data-type');
								var start = $('input[name="start"]').val();
					  			var end = value;
					  
					  	table.render({
					    elem: '#test3'
					    ,url:"<?php echo  admin_url( 'admin.php?page=baiduseo&zhizhu=1&table=1&baiduseo=1' );?>&type="+type+'&start='+start+'&end='+end
					    ,cols: [[
					       {field:'id', width:100, title: 'ID', sort: true}
					      ,{field:'name',width:250, title: '蜘蛛名称'}
					      ,{field:'time', width:250,title: '抓取时间'}
					      ,{field:'address', title: '抓取地址',width:250}
					      ,{field:'num', title: '抓取次数',width:250}
					      ,{field:'type', title: '状态码',width:250}
					    ]]
					    ,page: { //支持传入 laypage 组件的所有参数（某些参数除外，如：jump/elem） - 详见文档
					      layout: [  'prev', 'page', 'next', 'skip','count'] //自定义分页布局
					      //,curr: 5 //设定初始在第 5 页
					      ,groups: 10 //只显示 1 个连续页码
					      ,first: false //不显示首页
					      ,last: false //不显示尾页  
					      ,limit:35
					    }
					     ,request:{
        			        pageName:'pages',
        			    },
					    
					  });
							}
								
							
						})
					
					  	
				}
			  });
				var jia =0;
				$('.jiahao').click(function(){
					var type = $('select[name="type"]').val();
					var keywords = $('input[name="keyword"]').val();
					if(!keywords){
						layer.msg('请输入关键词');return;
					}
					var index=layer.msg('加载中...', {
						icon: 16,
						time : false,
						shade: 0.01
					});
					$.ajax({
				  		url:'',
				  		data:{data:'{"BaiduSEO":"16","keywords":"'+keywords+'","type":"'+type+'","nonce":"<?php echo wp_create_nonce('BaiduSEO');?>","action":"BaiduSEO"}'},
				  		type:'post',
				  		dataType:'json',
				  		success:function(data){
				  			if(data.msg==1){
				  				layer.close(index);
				  				layer.msg('添加成功');
				  				
				  				location.reload()
				  			}else if(data.msg==3){
				  				layer.close(index);
				  				layer.confirm('该功能,点击‘确定’后登录官网进行授权', {
								  btn: ['确定','取消'] //按钮
								}, function(){
								  window.location.href='http://wp.seohnzz.com/mch/login/index#enroll';
								}, function(){
								  
								});	
				  			}else if(data.msg==4){
				  				layer.close(index);
				  				layer.msg('超出关键词限制个数');
				  			}else if(data.msg==5){
				  				layer.close(index);
				  				layer.msg('您已添加了该关键字');
				  			}else{
				  				layer.close(index);
				  				layer.msg('添加失败，请刷新后重试');
				  			}
				  		}
				  		});
				})
			
				
				$(".tab_main li").click(function(){
				  	var picTabNum = $(this).index();
				  	sessionStorage.setItem("picTabNum",picTabNum);
				  });
				  $(function(){
				  	var getPicTabNum = sessionStorage.getItem("picTabNum");
				  	$(".tab_main li").eq(getPicTabNum).addClass("layui-this").siblings().removeClass("layui-this");
				  	$(".layui-tab-content>div.main_list").eq(getPicTabNum).addClass("layui-show").siblings().removeClass("layui-show");
				  })
				  
				   //监听指定开关
			  form.on('switch(switchTest)', function(data){
			  	if(this.checked){
			  		$('.auto_sc').css('display','block');	
			  	}else{
			  		$('.auto_sc').css('display','none');
			  	}
			  })

			   table.render({
			    elem: '#test4'
			    ,url:'<?php echo  admin_url( 'admin.php?page=baiduseo&ts=0&table=1&baiduseo=1' );?>'
			    ,cols: [[
			      {field:'id', width:200, title: 'ID', sort: true}
			      ,{field:'title', width:200, title: '标题'}
			      ,{field:'time', width:200, title: '时间', sort: true}
			      ,{field:'link', width:200, title: '链接'}
			      ,{field:'status', title: '操作', minWidth: 150}
			    ]]
			    ,page: { //支持传入 laypage 组件的所有参数（某些参数除外，如：jump/elem） - 详见文档
			      layout: [  'prev', 'page', 'next', 'skip','count'] //自定义分页布局
			      //,curr: 5 //设定初始在第 5 页
			      ,groups: 10 //只显示 1 个连续页码
			      ,first: false //不显示首页
			      ,last: false //不显示尾页  
			      ,limit:35
			      
			    }
			    ,request:{
			        pageName:'pages',
			    },
			  });
			  table.render({
			    elem: '#test5'
			    ,url:'<?php echo  admin_url( 'admin.php?page=baiduseo&ts=1&table=1&baiduseo=1' );?>'
			    ,cols: [[
			      {field:'id', width:200, title: 'ID', sort: true}
			      ,{field:'title', width:200, title: '标题'}
			      ,{field:'time', width:200, title: '时间', sort: true}
			      ,{field:'link', width:200, title: '链接'}
			      ,{field:'status', title: '操作', minWidth: 150}
			    ]]
			    ,page: { //支持传入 laypage 组件的所有参数（某些参数除外，如：jump/elem） - 详见文档
			      layout: [  'prev', 'page', 'next', 'skip','count'] //自定义分页布局
			      //,curr: 5 //设定初始在第 5 页
			      ,groups: 10 //只显示 1 个连续页码
			      ,first: false //不显示首页
			      ,last: false //不显示尾页  
			      ,limit:35
			      
			    }
			    ,request:{
			        pageName:'pages',
			    },
			  });
			 
			   table.render({
			    elem: '#test6'
			    ,url:'<?php echo  admin_url( 'admin.php?page=baiduseo&keywords=1&table=1&baiduseo=1' );?>'
			    ,cols: [[
			      {field:'sort', width:80, title: '序号', sort: true}
			      ,{field:'post_time', width:200, title: '提交时间'}
			      ,{field:'time', width:200, title: '查询时间', sort: true}
			      ,{field:'keywords', width:200, title: '关键词'}
			       ,{field:'type', width:200, title: '类型'}
			       ,{field:'num', width:100, title: '最新排名'}
			        ,{field:'prev', width:100, title: '历史排名'}
			       ,{field:'title', min_width:200, title: '网页标题'}
			      ,{field:'status', title: '操作', width: 80}
			    ]]
			    ,page: { //支持传入 laypage 组件的所有参数（某些参数除外，如：jump/elem） - 详见文档
			      layout: [  'prev', 'page', 'next', 'skip','count'] //自定义分页布局
			      //,curr: 5 //设定初始在第 5 页
			      ,groups: 10 //只显示 1 个连续页码
			      ,first: false //不显示首页
			      ,last: false //不显示尾页  
			      ,limit:200
			      
			    }
			    ,request:{
			        pageName:'pages',
			    },
			  });
			 
			  table.render({
			    elem: '#test1'
			    ,url:"<?php echo  admin_url( 'admin.php?page=baiduseo&table=1&sl=2&baiduseo=1' );?>"
			    ,cols: [[
			      {field:'num', width:100, title: 'ID', sort: true}
			       ,{field:'title', width:250, title: '标题'}
			      ,{field:'link',width:250,  title: '链接'}
			      ,{field:'time',width:250,  title: '时间'}
			    
			    ]]
			    ,page: { //支持传入 laypage 组件的所有参数（某些参数除外，如：jump/elem） - 详见文档
			      layout: [  'prev', 'page', 'next', 'skip','count'] //自定义分页布局
			      //,curr: 5 //设定初始在第 5 页
			      ,groups: 10 //只显示 10个连续页码
			      ,first: false //不显示首页
			      ,last: false //不显示尾页  
			      ,limit:35
			    }
			    ,request:{
			        pageName:'pages',
			    },
			    
			  });
				  table.render({
				    elem: '#test2'
				    ,url:"<?php echo  admin_url( 'admin.php?page=baiduseo&table=1&sl=1&baiduseo=1' );?>"
				    ,cols: [[
				       {field:'num', width:100, title: 'ID', sort: true}
				      ,{field:'title',width:250, title: '标题'}
				      ,{field:'link', width:250,title: '链接'}
				      ,{field:'time', title: '时间',width:250}
				    ]]
				    ,page: { //支持传入 laypage 组件的所有参数（某些参数除外，如：jump/elem） - 详见文档
				      layout: [  'prev', 'page', 'next', 'skip','count'] //自定义分页布局
				      //,curr: 5 //设定初始在第 5 页
				      ,groups: 10 //只显示 1 个连续页码
				      ,first: false //不显示首页
				      ,last: false //不显示尾页  
				      ,limit:35
				      
				    }
				    ,request:{
    			        pageName:'pages',
    			    },
				     
			  });
			  table.render({
			    elem: '#test3'
			    ,url:"<?php echo  admin_url( 'admin.php?page=baiduseo&zhizhu=1&table=1&baiduseo=1' );?>"
			    ,cols: [[
			       {field:'id', width:100, title: 'ID', sort: true}
			      ,{field:'name',width:250, title: '蜘蛛名称'}
			      ,{field:'time', width:250,title: '抓取时间'}
			      ,{field:'address', title: '抓取地址',width:250}
			      ,{field:'num', title: '抓取次数',width:250}
			      ,{field:'type', title: '状态码',width:250}
			    ]]
			    ,page: { //支持传入 laypage 组件的所有参数（某些参数除外，如：jump/elem） - 详见文档
			      layout: [  'prev', 'page', 'next', 'skip','count'] //自定义分页布局
			      //,curr: 5 //设定初始在第 5 页
			      ,groups: 10 //只显示 1 个连续页码
			      ,first: false //不显示首页
			      ,last: false //不显示尾页  
			      ,limit:35
			    }
			    ,request:{
			        pageName:'pages',
			    },
			  });
			  

			  
			  $('.zhizhu').click(function(){
			  	$(this).removeClass('layui-btn-primary');
			  	$(this).siblings('button').addClass('layui-btn-primary');
			  	var start = $('input[name="start"]').val();
			  	var end = $('input[name="end"]').val();
			  	var type = $(this).attr('data-type');
			  	 table.render({
			    elem: '#test3'
			    ,url:"<?php echo  admin_url( 'admin.php?page=baiduseo&zhizhu=1&table=1&baiduseo=1' );?>&type="+type+'&start='+start+'&end='+end
			    ,cols: [[
			       {field:'id', width:100, title: 'ID', sort: true}
			      ,{field:'name',width:250, title: '蜘蛛名称'}
			      ,{field:'time', width:250,title: '抓取时间'}
			      ,{field:'address', title: '抓取地址',width:250}
			      ,{field:'num', title: '抓取次数',width:250}
			      ,{field:'type', title: '状态码',width:250}
			    ]]
			    ,page: { //支持传入 laypage 组件的所有参数（某些参数除外，如：jump/elem） - 详见文档
			      layout: [  'prev', 'page', 'next', 'skip','count'] //自定义分页布局
			      //,curr: 5 //设定初始在第 5 页
			      ,groups: 10 //只显示 1 个连续页码
			      ,first: false //不显示首页
			      ,last: false //不显示尾页  
			      ,limit:35
			    }
			    ,request:{
			        pageName:'pages',
			    },
			  });
			  })
			  $('.clear_log').click(function(){
			  	layer.confirm('您确定清除所有记录吗？', {
				  btn: ['确定','取消'] //按钮
				}, function(){
				   	$.ajax({
				  		url:'',
				  		data:{data:'{"BaiduSEO":"13","nonce":"<?php echo wp_create_nonce('BaiduSEO');?>","action":"BaiduSEO"}'},
				  		type:'post',
				  		dataType:'json',
				  		success:function(data){
				  			if(data.msg==1){
				  				layer.alert('清除成功');
				  				location.reload()
				  			}else if(data.msg==3){
				  				layer.confirm('该功能,点击‘确定’后登录官网进行授权', {
								  btn: ['确定','取消'] //按钮
								}, function(){
								  window.location.href='http://wp.seohnzz.com/mch/login/index#enroll';
								}, function(){
								  
								});	
				  			}else{
				  				layer.msg('清除失败，请刷新后重试');
				  			}
				  		}
				  		});
				}, function(){
				 
				});
			 
			  	
			  })

			  
			  //监听提交
			  form.on('submit(demo1)', function(data){
			  	
			  	$.ajax({
			  		url:'',
			  		data:{data:JSON.stringify(data.field)},
			  		type:'post',
			  		dataType:'json',
			  		success:function(data){
			  			if(data.msg==1){
			  				layer.alert('保存成功');
			  				
			  			}else{
			  				layer.msg('保存失败，请刷新后重试');
			  			}
			  		}
			  	})
			    return false;
			  });
			  form.on('submit(demo2)', function(data){
			  	$.ajax({
			  		url:'',
			  		data:{data:JSON.stringify(data.field)},
			  		type:'post',
			  		dataType:'json',
			  		success:function(data){
			  			if(data.msg==1){
			  				layer.alert('保存成功');
			  			}else if(data.msg==3){
			  				layer.confirm('该功能,点击‘确定’后登录官网进行授权', {
							  btn: ['确定','取消'] //按钮
							}, function(){
							  window.location.href='http://wp.seohnzz.com/mch/login/index#enroll';
							}, function(){
							  
							});	
			  			}else{
			  				layer.msg('保存失败，请刷新后重试');
			  			}
			  		}
			  	})
			    return false;
			  });
			  form.on('submit(demo3)', function(data){
			  	$.ajax({
			  		url:'',
			  		data:{data:JSON.stringify(data.field)},
			  		type:'post',
			  		dataType:'json',
			  		success:function(data){
			  			if(data.msg==3){
			  				layer.confirm('该功能,点击‘确定’后登录官网进行授权', {
							  btn: ['确定','取消'] //按钮
							}, function(){
							  window.location.href='http://wp.seohnzz.com/mch/login/index#enroll';
							}, function(){
							  
							});	
			  			}else{
			  				layer.alert(data.msg);
			  			}
			  		
			  		}
			  	})
			    return false;
			  });
			  form.on('submit(demo4)', function(data){
			  	$.ajax({
			  		url:'',
			  		data:{data:JSON.stringify(data.field)},
			  		type:'post',
			  		dataType:'json',
			  		success:function(data){

			  			if(data.msg==3){
			  				layer.confirm('该功能,点击‘确定’后登录官网进行授权', {
							  btn: ['确定','取消'] //按钮
							}, function(){
							  window.location.href='http://wp.seohnzz.com/mch/login/index#enroll';
							}, function(){
							  
							});	
			  			}else{
			  				layer.alert(data.msg);
			  			}
			  		}
			  	})
			    return false;
			  });
			  form.on('submit(demo5)', function(data){
			  		
			  		if(data.field.close==undefined){
			  			if(data.field.open==undefined){
			  				sitemap_cat(0,1,0);
			  			}else{
			  				sitemap_cat(0,1,1);
			  			}
			  		
			  		}else{
			  			if(data.field.open==undefined){
			  				
			  				sitemap_cat(1,1,0);
			  			}else{
			  			
			  				sitemap_cat(1,1,1);
			  			}
			  			
			  		}
				    return false;
			  });
			  function sitemap_cat(data_list,num,open){
			  
			  	if(data_list){
			  		if(open){
			  			var data_local = '{"BaiduSEO":"5","close":1,"page":'+num+',"open":'+open+',"nonce":"<?php echo wp_create_nonce('BaiduSEO');?>","action":"BaiduSEO"}' ;
			  		}else{
			  			var data_local = '{"BaiduSEO":"5","close":1,"page":'+num+',"nonce":"<?php echo wp_create_nonce('BaiduSEO');?>","action":"BaiduSEO"}' ;
			  		}
			  	}else{
			  		var data_local = '{"BaiduSEO":"5","page":'+num+',"nonce":"<?php echo wp_create_nonce('BaiduSEO');?>","action":"BaiduSEO"}';
			  	}
        		$.ajax({
	        		url:'',
	        		type:'post',
	        		data:{data:data_local},
	        		dataType: 'json',
	        		success:function(data){
	        			var clock1='';
	        			if(data.msg==3){
			  				layer.confirm('该功能,点击‘确定’后登录官网进行授权', {
							  btn: ['确定','取消'] //按钮
							}, function(){
							  window.location.href='http://wp.seohnzz.com/mch/login/index#enroll';
							}, function(){
							  
							});	
	        			}else if(data.msg==1){
	        				var no=++data.num;
						
	        				var clock1 = setInterval(sitemap_cat(1,no,data.open), 10); 
	        			}else{
	        				if(typeof(clock1) == undefined ){
								
	        				}else{
	        					clearInterval(clock1);
	        				}
							layer.msg('操作成功');
							location.reload();
	        			}
	        			
	        		}
	        	})
			  }
			  form.on('submit(demo6)', function(data){
			  	$.ajax({
			  		url:'',
			  		data:{data:JSON.stringify(data.field)},
			  		type:'post',
			  		dataType:'json',
			  		success:function(data){
			  			if(data.msg==1){
			  				layer.msg('操作成功');
			  				location.reload();
			  			}else if(data.msg==3){
			  				layer.confirm('该功能,点击‘确定’后登录官网进行授权', {
							  btn: ['确定','取消'] //按钮
							}, function(){
							  window.location.href='http://wp.seohnzz.com/mch/login/index#enroll';
							}, function(){
							  
							});	
			  			
			  			}else{
			  				layer.msg('操作失败，请刷新后重试');
			  			}
			  		}
			  	})
			    return false;
			  });
			  form.on('submit(demo7)', function(data){
			  	$.ajax({
			  		url:'',
			  		data:{data:JSON.stringify(data.field)},
			  		type:'post',
			  		dataType:'json',
			  		success:function(data){
			  			if(data.msg==3){
			  				layer.confirm('该功能,点击‘确定’后登录官网进行授权', {
							  btn: ['确定','取消'] //按钮
							}, function(){
							  window.location.href='http://wp.seohnzz.com/mch/login/index#enroll';
							}, function(){
							  
							});	
						
			  			}else{
			  				layer.alert('操作成功');
			  			}
			  		}
			  	})
			    return false;
			  });
			  form.on('submit(demo8)', function(data){
			  	if(data.field.close!=undefined){
				  	layer.confirm('警告：请谨慎该操作，301重向是将不含WWW的地址转向WWW，如果服务器环境已经配置请勿开启该功能，会造成多重跳转。', {
					  btn: ['确定','取消'] //按钮
					}, function(){
						$.ajax({
					  		url:'',
					  		data:{data:JSON.stringify(data.field)},
					  		type:'post',
					  		dataType:'json',
					  		success:function(data){
					  			if(data.msg==1){
					  				layer.alert('操作成功');
					  			}else{
					  				layer.msg('操作失败，请刷新后重试');
					  			}
					  		}
					  	})
					}, function(){
					  	location.reload()
					});
			  	}else{
			  			$.ajax({
					  		url:'',
					  		data:{data:JSON.stringify(data.field)},
					  		type:'post',
					  		dataType:'json',
					  		success:function(data){
					  			if(data.msg==1){
					  				layer.alert('操作成功');
					  			}else{
					  				layer.msg('操作失败，请刷新后重试');
					  			}
					  		}
					  	})
			  	}
			  	
			    return false;
			  });
			  form.on('submit(demo12)', function(data){
			  	$.ajax({
			  		url:'',
			  		data:{data:JSON.stringify(data.field)},
			  		type:'post',
			  		dataType:'json',
			  		success:function(data){
			  			if(data.msg==1){
			  				layer.alert('操作成功');
			  			}else if(data.msg==3){
			  				layer.confirm('该功能,点击‘确定’后登录官网进行授权', {
							  btn: ['确定','取消'] //按钮
							}, function(){
							  window.location.href='http://wp.seohnzz.com/mch/login/index#enroll';
							}, function(){
							  
							});
			  			}else{
			  				layer.msg('操作失败，请刷新后重试');
			  			}
			  		}
			  	})
			    return false;
			  });
			  form.on('submit(demo19)', function(data){
			  	$.ajax({
			  		url:'',
			  		data:{data:JSON.stringify(data.field)},
			  		type:'post',
			  		dataType:'json',
			  		success:function(data){
			  			if(data.msg==3){
			  				layer.confirm('该功能,点击‘确定’后登录官网进行授权', {
							  btn: ['确定','取消'] //按钮
							}, function(){
							  window.location.href='http://wp.seohnzz.com/mch/login/index#enroll';
							}, function(){
						  
							});
			  			}else if(data.msg==1){
			  				layer.alert('保存成功');
			  			}else{
			  				layer.msg('保存失败，请刷新后重试');
			  			}
			  		}
			  	})
			    return false;
			});
			form.on('submit(demo21)', function(data){
			  	$.ajax({
			  		url:'',
			  		data:{data:JSON.stringify(data.field)},
			  		type:'post',
			  		dataType:'json',
			  		success:function(data){
			  			if(data.msg==3){
			  				layer.confirm('该功能,点击‘确定’后登录官网进行授权', {
							  btn: ['确定','取消'] //按钮
							}, function(){
							  window.location.href='http://wp.seohnzz.com/mch/login/index#enroll';
							}, function(){
						  
							});
			  			}else if(data.msg==1){
			  				layer.alert('保存成功');
			  			}else{
			  				layer.msg('保存失败，请刷新后重试');
			  			}
			  		}
			  	})
			    return false;
			});
			form.on('submit(demo25)', function(data){
			  	$.ajax({
			  		url:'',
			  		data:{data:JSON.stringify(data.field)},
			  		type:'post',
			  		dataType:'json',
			  		success:function(data){
			  			if(data.msg==3){
			  				layer.confirm('该功能,点击‘确定’后登录官网进行授权', {
							  btn: ['确定','取消'] //按钮
							}, function(){
							  window.location.href='http://wp.seohnzz.com/mch/login/index#enroll';
							}, function(){
						  
							});
			  			}else if(data.msg==1){
			  				layer.alert('保存成功');
			  			}else{
			  				layer.msg('保存失败，请刷新后重试');
			  			}
			  		}
			  	})
			    return false;
			});
			form.on('submit(demo26)', function(data){
			  	$.ajax({
			  		url:'',
			  		data:{data:JSON.stringify(data.field)},
			  		type:'post',
			  		dataType:'json',
			  		success:function(data){
			  			if(data.msg==3){
			  				layer.confirm('该功能,点击‘确定’后登录官网进行授权', {
							  btn: ['确定','取消'] //按钮
							}, function(){
							  window.location.href='http://wp.seohnzz.com/mch/login/index#enroll';
							}, function(){
						  
							});
			  			}else if(data.msg==1){
			  				layer.alert('保存成功');
			  			}else{
			  				layer.msg('保存失败，请刷新后重试');
			  			}
			  		}
			  	})
			    return false;
			});
			$('.jiahao1').click(function(){
				  	
				  	var tag = $(this).prev('.layui-input-inline').prev('.layui-input-inline').find('input[name="tag"]').val();
				  	if(!tag){
				  		layer.msg('请填写标签');return;
				  	}
				  	var url = $(this).prev('.layui-input-inline').find('input[name="url"]').val();
				  
				  	$.ajax({
				  		url:'',
				  		data:{data:'{"BaiduSEO":20,"tag":"'+tag+'","url":"'+url+'","nonce":"<?php echo wp_create_nonce('BaiduSEO');?>","action":"BaiduSEO"}'},
				  		type:'post',
				  		dataType:'json',
				  		success:function(data){
				  			if(data.msg==3){
				  				layer.confirm('该功能,点击‘确定’后登录官网进行授权', {
								  btn: ['确定','取消'] //按钮
								}, function(){
								  window.location.href='http://wp.seohnzz.com/mch/login/index#enroll';
								}, function(){
							  
								});
				  			}else if(data.msg==1){
				  				layer.alert('添加成功');
				  				$('input[name="tag"]').val('');
				  				$('input[name="url"]').val('');
				  				$('.list_key1').append('<div class="layui-block list" style="overflow:hidden;margin-top:20px;margin-left:80px"><div class="layui-input-inline"><input type="text"  value="'+data.tag+'" placeholder="标签" autocomplete="off" class="layui-input" disabled></div><div class="layui-input-inline"><input type="text"  value="'+data.url+'" placeholder="链接" autocomplete="off" class="layui-input" disabled></div></div>');
				  			}else{
				  				layer.msg('添加失败，请刷新后重试');
				  			}
				  		}
				  	})
			})
				
			  
			  form.on('submit(demo14)', function(data){
			 
			    $.ajax({
	        		url:'',
	        		type:'post',
	        		data:{data:JSON.stringify(data.field)},
	        		dataType: 'json',
	        		success:function(data){
                        if(data.msg==3){
			  				layer.confirm('该功能,点击‘确定’后登录官网进行授权', {
							  btn: ['确定','取消'] //按钮
							}, function(){
							  window.location.href='http://wp.seohnzz.com/mch/login/index#enroll';
							}, function(){
						  
							});
			  			}else if(data.msg==1){
			  				layer.msg('操作成功');
			  			    location.reload()
			  			}else{
			  				layer.msg('操作失败，未开启网站蜘蛛，或未查询到死链');
			  			}
	        		}
	        	})
			    return false;
			  });
			  $('.pltj_tag').click(function(){
			    layer.confirm('免责声明：该功能一单使用就会批量改变tag标签库，将无法还原。如果您对该功能很了解，可点击“确定”继续操作。如果对该功能不熟悉，请点击“取消”后再群内或联系作者咨询。（建议自行测试后在做决定）', {
                  btn: ['确定','取消'] //按钮
                }, function(){
                  layer.closeAll('dialog');
                  var page = $('input[name="tag_num"]:checked').val();
			      var tag_num = $('input[name="article_tag_num"]').val();
			      if(!tag_num){
			          layer.msg('请输入要添加标签数');return false;
			      }
		      	  $('.tag_solid').css('display','block');
			      pltj_tag(1,element,page,tag_num);
                }, function(){
                    
                });
			      
			  })
			  	function pltj_tag(num,element,page,tag_num){
		        	$.ajax({
		        		url:'',
		        		type:'post',
		        		data:{data:'{"BaiduSEO":"24","num":"'+num+'","page":"'+page+'","tag_num":"'+tag_num+'","nonce":"<?php echo wp_create_nonce('BaiduSEO');?>","action":"BaiduSEO"}'},
		        		dataType: 'json',
		        		success:function(data){
		        			var cl_tag='';
		        			if(data.msg==3){
				  				layer.confirm('该功能,点击‘确定’后登录官网进行授权', {
								  btn: ['确定','取消'] //按钮
								}, function(){
								  window.location.href='http://wp.seohnzz.com/mch/login/index#enroll';
								}, function(){
								  
								});
		        			}else if(data.status){
		        					var no=++data.num;
	        			
						 			element.progress('demo', data.percent);
	        						var cl_tag = setInterval(pltj_tag(no,element,page,data.tag_num), 10); 
		        				
		        			}else{
		        				if(data.msg){
		        					layer.alert(data.msg,function(){
		        						location.reload()
		        					});
		        				}
		        			}
		        			
		        		}
		        	
		        	})
     
        		} 
			  
        	$('.plts_zz').click(function(){
				var page = $('input[name="zz_num"]:checked').val();
				$('.zz_solid').css('display','block');
				zz_plts(1,element,page);
			  	
			  })
			  	function zz_plts(num,element,page,shyu=0,wsl=0){
		        	$.ajax({
		        		url:'',
		        		type:'post',
		        		data:{data:'{"plts":"1","type":"zz","BaiduSEO":"10","num":"'+num+'","page":"'+page+'","shyu":"'+shyu+'","wsl":"'+wsl+'","nonce":"<?php echo wp_create_nonce('BaiduSEO');?>","action":"BaiduSEO"}'},
		        		dataType: 'json',
		        		success:function(data){
		        			var clo='';
		        			if(data.msg==3){
				  				layer.confirm('该功能,点击‘确定’后登录官网进行授权', {
								  btn: ['确定','取消'] //按钮
								}, function(){
								  window.location.href='http://wp.seohnzz.com/mch/login/index#enroll';
								}, function(){
								  
								});
		        			}else if(data.status){
		        					var no=++data.num;
	        			
						 			element.progress('demo', data.percent);
	        						var clo = setInterval(zz_plts(no,element,page,data.shyu,wsl), 10); 
		        				
		        			}else{
		        				if(data.msg){
		        					layer.alert(data.msg,function(){
		        						location.reload()
		        					});
		        				}
		        			}
		        			
		        		}
		        	
		        	})
     
        		} 
			  
			  	$('body').on('click','.seo_day_ts',function(){
			  		var id=$(this).attr('title');
				  	$.ajax({
		        		url:'',
		        		type:'post',
		        		data:{data:'{"id":"'+id+'","BaiduSEO":"11","nonce":"<?php echo wp_create_nonce('BaiduSEO');?>","action":"BaiduSEO"}'},
		        		dataType: 'json',
		        		success:function(data){
		        			if(data.msg==3){
				  				layer.confirm('该功能,点击‘确定’后登录官网进行授权', {
								  btn: ['确定','取消'] //按钮
								}, function(){
								  window.location.href='http://wp.seohnzz.com/mch/login/index#enroll';
								}, function(){
								  
								});
		        			}else if(data.status){
		        				if(data.msg){
		        					layer.msg(data.msg);
		        				}
		        				location.reload()
		        			}else{
		        				if(data.msg){
		        					layer.msg(data.msg);
		        				}
		        			}
		        			
		        		}
		        	})
			  	})
			  	$('body').on('click','.plcz',function(){
			  	
				  	$.ajax({
		        		url:'',
		        		type:'post',
		        		data:{data:'{"BaiduSEO":"22","nonce":"<?php echo wp_create_nonce('BaiduSEO');?>","action":"BaiduSEO"}'},
		        		dataType: 'json',
		        		success:function(data){
		        			if(data.msg==3){
				  				layer.confirm('该功能,点击‘确定’后登录官网进行授权', {
								  btn: ['确定','取消'] //按钮
								}, function(){
								  window.location.href='http://wp.seohnzz.com/mch/login/index#enroll';
								}, function(){
								  
								});
		        			}else if(data.msg==1){
		        				
		        				layer.msg('重置成功');
		        				
		        				location.reload()
		        			}
		        			
		        		}
		        	})
			  	})
			  	$('body').on('click','.plts_day',function(){
			  	
				  	$.ajax({
		        		url:'',
		        		type:'post',
		        		data:{data:'{"BaiduSEO":"23","nonce":"<?php echo wp_create_nonce('BaiduSEO');?>","action":"BaiduSEO"}'},
		        		dataType: 'json',
		        		success:function(data){
		        			if(data.msg==3){
				  				layer.confirm('该功能,点击‘确定’后登录官网进行授权', {
								  btn: ['确定','取消'] //按钮
								}, function(){
								  window.location.href='http://wp.seohnzz.com/mch/login/index#enroll';
								}, function(){
								  
								});
		        			}else if(data.status){
		        				
		        				if(data.msg){
			        				layer.msg(data.msg);
			        			}
		        				
		        				location.reload()
		        			}else{
		        			    if(data.msg){
			        				layer.msg(data.msg);
			        			}
		        			}
		        			
		        		}
		        	})
			  	})
			  	$('.wsl_plts_xzh').click(function(){
		  			var page = $('input[name="wsl_xzh_num"]:checked').val();
					$('.wsl_xzh_solid').css('display','block');
					xzh_plts(1,element,page,0,1);
			  	})
	        	$('.wsl_plts_zz').click(function(){
			  		var page = $('input[name="wsl_zz_num"]:checked').val();
					$('.wsl_zz_solid').css('display','block');
					zz_plts(1,element,page,0,1);
			  	})
			  	$('.url_301').click(function(){
			  			$.ajax({
		        		url:'',
		        		type:'post',
		        		data:{data:'{"BaiduSEO":"15","nonce":"<?php echo wp_create_nonce('BaiduSEO');?>","action":"BaiduSEO"}'},
		        		dataType: 'json',
		        		success:function(data){
		        			if(data.msg==3){
				  				layer.confirm('该功能,点击‘确定’后登录官网进行授权', {
								  btn: ['确定','取消'] //按钮
								}, function(){
								  window.location.href='http://wp.seohnzz.com/mch/login/index#enroll';
								}, function(){
								  
								});
		        			}else if(data.status){
			        				if(data.msg){
			        					layer.alert(data.msg);
			        				}
			        				
		        			}else{
		        				layer.confirm('很抱歉，您的301状态不正确，需要配置服务器环境进行改善。可联登陆我们官网联系客服协助处理。官网：www.seohnzz.com', {
								  btn: ['确定','取消'] //按钮
								}, function(){
								  window.location.href="http://www.seohnzz.com"
								}, function(){
								  
								});
		        			}
		        			
		        		}
		        	})
			  	})
			  $('body').on('click','.keywords_delete',function(){
			  		var id = $(this).attr('title');
			  		$.ajax({
		        		url:'',
		        		type:'post',
		        		data:{data:'{"BaiduSEO":"18","id":'+id+',"nonce":"<?php echo wp_create_nonce('BaiduSEO');?>","action":"BaiduSEO"}'},
		        		dataType: 'json',
		        		success:function(data){
		        			if(data.msg==3){
				  				layer.confirm('该功能,点击‘确定’后登录官网进行授权', {
								  btn: ['确定','取消'] //按钮
								}, function(){
								  window.location.href='http://wp.seohnzz.com/mch/login/index#enroll';
								}, function(){
								  
								});
		        			}else if(data.status){
			        				if(data.msg){
			        					layer.msg(data.msg);
			        				}
			        				location.reload()
		        			}else{
		        				if(data.msg){
		        					layer.msg(data.msg);
		        				}
		        			}
		        			
		        		}
		        	})
			  })
			});
		
		});
			</script>
  	<!--插件结束-->
<!--代码-->
  </div>
</div>
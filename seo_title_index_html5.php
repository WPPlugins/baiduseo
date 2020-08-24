<?php if(!defined('ABSPATH'))exit;?>
<div id="divMain">
  <div class="SubMenu">
  </div>
 <style>
  	input[readonly]{
		background:#fff!important;
	}
	#wpwrap{
		background-color:#fff;
	}
	.layui-input-block{
	    margin-left:30px;
	}
  </style>
  <div id="divMain2">
  	<!--插件开始-->
		<blockquote class="layui-elem-quote layui-text">
  			官网：<a href="https://www.seohnzz.com">www.seohnzz.com(可接定制开发、网站、小程序、公众号、seo/sem优化)</a> 交流QQ群：1077537009 客服QQ：1500351892
		</blockquote>
		<div class=" wyy_shouye1">
			<ul>
				<li><a href="/wp-admin/admin.php?page=baiduseo&book=1">SEO首页/分类</a></li>
				<li><a href="/wp-admin/admin.php?page=baiduseo&book=2">百度站长</a></li>
				<li><a href="/wp-admin/admin.php?page=baiduseo&book=3">批量推送</a></li>
				<li><a href="/wp-admin/admin.php?page=baiduseo&book=4">快速收录</a></li>
				<li class="admin"><a href="/wp-admin/admin.php?page=baiduseo&book=5">sitemap</a></li>
				<li><a href="/wp-admin/admin.php?page=baiduseo&book=6">rotbots</a></li>
				<li><a href="/wp-admin/admin.php?page=baiduseo&book=7">alt/tag内链</a></li>
				<li><a href="/wp-admin/admin.php?page=baiduseo&book=8">301/404/category</a></li>
				<li><a href="/wp-admin/admin.php?page=baiduseo&book=9">百度收录查询</a></li>
				<li><a href="/wp-admin/admin.php?page=baiduseo&book=10">网站蜘蛛</a></li>
				<li><a href="/wp-admin/admin.php?page=baiduseo&book=11">网站死链</a></li>
				<li><a href="/wp-admin/admin.php?page=baiduseo&book=12">关键词排名</a></li>
				<li><a href="/wp-admin/admin.php?page=baiduseo&book=13">功能授权</a></li>
			</ul>
		</div>
		<div class="wyy_shouye2">
			<a href="/wp-admin/admin.php?page=baiduseo" style="margin-left: 12px;display: inline-block;padding: 8px 15px;background-color: #009688;border-radius:4px;color:#fff;">返回目录</a>
		</div>
		<div class="news" style="width: 1000px;float: left;">
		
		<div class="layui-tab-content">

			<div class="main_list" >
				<fieldset class="layui-elem-field layui-field-title" style="margin-top: 20px;">
				  <legend>sitemap</legend>
				</fieldset>
				 
				<form class="layui-form" action="" onsubmit="return false">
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
				    <span style="margin-left:-78px;">开启自动后，每当发布文章就会自动更新sitemap。如果使用采集器会发生大负荷问题，建议采集器用户不要开启该选项，建议使用宝塔定时任务更新。</span>
				  </div>
				  <div class="layui-form-item layui-form-text">
    				   <div class="layui-input-block wenti">计划任务URL：<input class="fuzhji neirong" type="text" value="<?php echo get_option('siteurl').'?BaiduSEO=1&sitemap=1&zhou=1'?>"><span onclick="copy(this)">点击复制</span></div>
    					<div class="layui-input-block">计划任务需要配合宝塔定时触发：<a href="https://www.seohnzz.com/archives/135.html" target="_blank" style="color:#01AAED;" >详细点击阅读</a></div>
				  </div>
				  <div class="wyykuang">
				      <ul>
				          <li>名称</li>
				          <li>别名</li>
				          <li>优先</li>
				          <li>变更频率</li>
				          <li>开关</li>
				      </ul>
				      <ul>
				          <li>文章</li>
				          <li>post</li>
				          <li>
				              <div id="slideTest1" class="demo-slider"></div>
				          </li>
				          <li>
				              <div class="layui-form-item">
                                    <div class="layui-input-block" style="width:90px;margin-left:50px;margin-top:12px;">
                                      <select name="post_time" lay-filter="aihao">
                                        <option value="always" <?php if(isset($sitemap['post_time']) && ($sitemap['post_time']=='always')){echo 'selected';}?>>总是</option>
                                        <option value="hourly" <?php if(isset($sitemap['post_time']) && ($sitemap['post_time']=='hourly')){echo 'selected';}?>>每小时</option>
                                        <option value="daily"  <?php if(isset($sitemap['post_time']) && ($sitemap['post_time']=='daily')){echo 'selected';}?>>每天</option>
                                        <option value="weekly" <?php if(isset($sitemap['post_time']) && ($sitemap['post_time']=='weekly')){echo 'selected';}?>>每周</option>
                                        <option value="monthly" <?php if(isset($sitemap['post_time']) && ($sitemap['post_time']=='monthly')){echo 'selected';}?>>每月</option>
                                        <option value="yearly" <?php if(isset($sitemap['post_time']) && ($sitemap['post_time']=='yearly')){echo 'selected';}?>>每年</option>
                                        <option value="never" <?php if(isset($sitemap['post_time']) && ($sitemap['post_time']=='never')){echo 'selected';}?>>从不</option>
                                      </select>
                                    </div>
                                  </div>
				          </li>
				          <li>
				               <div class="layui-form-item">
                                   <div class="layui-input-block" style="width:90px;margin-left:50px;margin-top:-4px;">
                                       	<?php if(isset($sitemap['type1']) && ($sitemap['type1']==1)){
                				    		echo '<input type="checkbox" name="type1" lay-skin="switch" lay-text="ON|OFF" checked="">';       	 			    			  			
                				    	}else{    		 	        	   			 
                				    		echo '<input type="checkbox" name="type1" lay-skin="switch" lay-text="ON|OFF">';     	  	 		    	  	  		
                				    	}     			  	     	 	  		 
                				    	?>
                                      
                                    </div>
                                  </div>
				          </li>
				      </ul>
				      <ul>
				          <li>页面</li>
				          <li>page</li>
				          <li>
				              <div id="slideTest2" class="demo-slider"></div>
				          </li>
				          <li>
				             <div class="layui-form-item">
                                    <div class="layui-input-block" style="width:90px;margin-left:50px;margin-top:12px;">
                                      <select name="page_time" lay-filter="aihao">
                                         <option value="always" <?php if(isset($sitemap['page_time']) && ($sitemap['page_time']=='always')){echo 'selected';}?>>总是</option>
                                        <option value="hourly" <?php if(isset($sitemap['page_time']) && ($sitemap['page_time']=='hourly')){echo 'selected';}?>>每小时</option>
                                        <option value="daily"  <?php if(isset($sitemap['page_time']) && ($sitemap['page_time']=='daily')){echo 'selected';}?>>每天</option>
                                        <option value="weekly" <?php if(isset($sitemap['page_time']) && ($sitemap['page_time']=='weekly')){echo 'selected';}?>>每周</option>
                                        <option value="monthly" <?php if(isset($sitemap['page_time']) && ($sitemap['page_time']=='monthly')){echo 'selected';}?>>每月</option>
                                        <option value="yearly" <?php if(isset($sitemap['page_time']) && ($sitemap['page_time']=='yearly')){echo 'selected';}?>>每年</option>
                                        <option value="never" <?php if(isset($sitemap['page_time']) && ($sitemap['page_time']=='never')){echo 'selected';}?>>从不</option>
                                      </select>
                                    </div>
                                  </div>
				          </li>
				          <li>
				               <div class="layui-form-item">
                                   <div class="layui-input-block" style="width:90px;margin-left:50px;margin-top:-4px;">
                                      <?php if(isset($sitemap['type2']) && ($sitemap['type2']==1)){
                				    		echo '<input type="checkbox" name="type2" lay-skin="switch" lay-text="ON|OFF" checked="">';       	 			    			  			
                				    	}else{    		 	        	   			 
                				    		echo '<input type="checkbox" name="type2" lay-skin="switch" lay-text="ON|OFF">';     	  	 		    	  	  		
                				    	}     			  	     	 	  		 
                				    	?>
                                    </div>
                                  </div>
				          </li>
				      </ul>
				      <ul>
				          <li>标签</li>
				          <li>tag</li>
				          <li>
				              <div id="slideTest3" class="demo-slider"></div>
				          </li>
				          <li>
				              <div class="layui-form-item">
                                    <div class="layui-input-block" style="width:90px;margin-left:50px;margin-top:12px;">
                                      <select name="tag_time" lay-filter="aihao">
                                        <option value="always" <?php if(isset($sitemap['tag_time']) && ($sitemap['tag_time']=='always')){echo 'selected';}?>>总是</option>
                                        <option value="hourly" <?php if(isset($sitemap['tag_time']) && ($sitemap['tag_time']=='hourly')){echo 'selected';}?>>每小时</option>
                                        <option value="daily"  <?php if(isset($sitemap['tag_time']) && ($sitemap['tag_time']=='daily')){echo 'selected';}?>>每天</option>
                                        <option value="weekly" <?php if(isset($sitemap['tag_time']) && ($sitemap['tag_time']=='weekly')){echo 'selected';}?>>每周</option>
                                        <option value="monthly" <?php if(isset($sitemap['tag_time']) && ($sitemap['tag_time']=='monthly')){echo 'selected';}?>>每月</option>
                                        <option value="yearly" <?php if(isset($sitemap['tag_time']) && ($sitemap['tag_time']=='yearly')){echo 'selected';}?>>每年</option>
                                        <option value="never" <?php if(isset($sitemap['tag_time']) && ($sitemap['tag_time']=='never')){echo 'selected';}?>>从不</option>
                                      </select>
                                    </div>
                                  </div>
				          </li>
				          <li>
				               <div class="layui-form-item">
                                   <div class="layui-input-block" style="width:90px;margin-left:50px;margin-top:-4px;">
                                      <?php if(isset($sitemap['type3']) && ($sitemap['type3']==1)){
                				    		echo '<input type="checkbox" name="type3" lay-skin="switch" lay-text="ON|OFF" checked="">';       	 			    			  			
                				    	}else{    		 	        	   			 
                				    		echo '<input type="checkbox" name="type3" lay-skin="switch" lay-text="ON|OFF">';     	  	 		    	  	  		
                				    	}     			  	     	 	  		 
                				    	?>
                                    </div>
                                  </div>
				          </li>
				      </ul>
				  </div>
				  <div class="biaoge" style="margin-top:50px;">
					  <ul class="biaoge1">
					      <li>sitemap的XML地址</li>
					       <?php 
				  			if(isset($sitemap['sitemap_url']) && is_array($sitemap['sitemap_url'])){
				  			
				  				foreach($sitemap['sitemap_url'] as $key=>$val){
				  				    echo '<li><input type="text" value="'.$val.'" class="neirong"><span onclick="copy(this)">点击复制</span></li>';
				  				
				  				}
				  			}    
						  ?>
					  </ul>
					  <ul class="biaoge1">
					      <li>sitemap的HTML地址</li>
						  <?php 
				  			if(isset($sitemap['sitemap_htmlurl']) && is_array($sitemap['sitemap_htmlurl'])){   
				  				
				  				foreach($sitemap['sitemap_htmlurl'] as $key=>$val){
				  					echo ' <li><input type="text" value="'.$val.'" class="neirong"><span onclick="copy(this)">点击复制</span></li>';
				  				}
				  			}     
				  		?>
					  </ul>
					  <ul class="biaoge1">
					      <li>生成时间</li>
						  <?php 
				  			if(isset($sitemap['time'])){    
				  			    echo '<li>'. $sitemap['time'].'</li>';
				  			}     	   	 	    	 		 		 
				   		  ?>
					  </ul>
				  </div>
				<!-- 手机样式 -->
				  <div class="biaoge2">
					  <ul class="biaoge2-1">
						  <li>sitemap的XML地址</li>
						  <?php 
				  			if(isset($sitemap['sitemap_url']) && is_array($sitemap['sitemap_url'])){
				  			
				  				foreach($sitemap['sitemap_url'] as $key=>$val){
				  				    echo '<li><input type="text" value="'.$val.'" class="neirong"><span onclick="copy(this)">点击复制</span></li>';
				  				
				  				}
				  			}    	   	 	       	 		 	
				   		?>
					  </ul>
					  <ul class="biaoge2-1">
						  <li>sitemap的HTML地址</li>
						  	<?php 
				  			if(isset($sitemap['sitemap_htmlurl']) && is_array($sitemap['sitemap_htmlurl'])){   
				  				
				  				foreach($sitemap['sitemap_htmlurl'] as $key=>$val){
				  					echo ' <li><input type="text" value="'.$val.'" class="neirong"><span onclick="copy(this)">点击复制</span></li>';
				  				}
				  			}       	   	      	  			
				   		?>
					  </ul>
					  <ul class="biaoge2-1">
						  <li>生成时间</li>
						  <?php 
				  			if(isset($sitemap['time'])){    
				  			    echo '<li>'. $sitemap['time'].'</li>';
				  			}     	   	 	    	 		 		 
				   		  ?>
					  </ul>
				  </div>
				  <!-- 结束 -->
				  <div class="layui-form-item" style="margin-top:30px;">
				    <div class="layui-input-block">
				    	<input type="hidden" name="BaiduSEO" value="5">
				    	<input type="hidden" name="action" value="BaiduSEO">
				        <input type="hidden" name="level1" <?php if(isset($sitemap['level1'])){ echo 'value="'.$sitemap['level1'].'"';}else{echo 'value="70"';} ?>>
				        <input type="hidden" name="level2" <?php if(isset($sitemap['level2'])){ echo 'value="'.$sitemap['level2'].'"';}else{echo 'value="70"';} ?>>
				        <input type="hidden" name="level3" <?php if(isset($sitemap['level3'])){ echo 'value="'.$sitemap['level3'].'"';}else{echo 'value="70"';} ?>>
				    	<input type="hidden" name="nonce" value="<?php echo wp_create_nonce('BaiduSEO');?>">
				      <button type="button" class="layui-btn" lay-submit="" lay-filter="demo5">保存</button>
				    </div>
				  </div>
				</form>
		    </div>
		     
		  </div>
		</div>
		<script>
			// 点击复制
			function copy(e) {
		        var Url2 = document.getElementsByClassName("neirong");
				for(var i=0;i<Url2.length;i++){
					if(Url2[i]==e.previousSibling){
						var Url3 = Url2[i];
					}
				}
		        Url3.select(); 
		        document.execCommand("Copy"); 
		        layer.msg("已复制好，可贴粘。");
			}
		</script>
		<script>
		jQuery(document).ready(function($){

			layui.use(['form', 'layer','element','slider'], function(){
			  var form = layui.form
			  ,layer = layui.layer
			  ,slider = layui.slider
			  ,element= layui.element;
			  var level1 = <?php if(isset($sitemap['level1'])){ echo $sitemap['level1'];}else{echo 70;} ?>;
			  var level2 = <?php if(isset($sitemap['level2'])){ echo $sitemap['level2'];}else{echo 70;} ?>;
			  var level3 = <?php if(isset($sitemap['level3'])){ echo $sitemap['level3'];}else{echo 70;} ?>;
    			 slider.render({
                    elem: '#slideTest1',
                    step:10,
                    value:level1,
                    change: function(vals){
                        $('input[name="level1"]').val(vals);
                        
                    }
                });
                slider.render({
                    elem: '#slideTest2',
                    step:10,
                    value:level2,
                    change: function(vals){
                         $('input[name="level2"]').val(vals);
                    }
                });
                slider.render({
                    elem: '#slideTest3',
                    step:10,
                    value:level3,
                    change: function(vals){
                        $('input[name="level3"]').val(vals);
                    }
                });
			  form.on('submit(demo5)', function(data){
			        if(!data.field.type1 && !data.field.type2 && !data.field.type3){
			            layer.msg('请打开生成的开关');return;
			        }
			        data.field.page =1;
			  		sitemap_cat(data.field);
				    return false;
			  });
			  function sitemap_cat(data_list){
        		$.ajax({
	        		url:'',
	        		type:'post',
	        		data:{data:JSON.stringify(data_list)},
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
						    data_list.page=no;
	        				var clock1 = setInterval(sitemap_cat(data_list), 10); 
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
			 
			  	
			});
		
		});
			</script>
  	<!--插件结束-->
<!--代码-->
  </div>
</div>
<?php if(!defined('ABSPATH'))exit;?>
<div id="divMain">
  <div class="SubMenu">
  </div>
 <style>
	#wpwrap{
		background-color:#fff;
	}
	
  </style>
  <div id="divMain2">
  	<!--插件开始-->
		<blockquote class="layui-elem-quote layui-text">
  			官网：<a href="https://www.seohnzz.com">www.seohnzz.com(可接定制开发、网站、小程序、公众号、seo/sem优化)</a> 交流QQ群：1077537009 客服QQ：1500351892
		</blockquote>
		<div class=" wyy_shouye1">
			<ul>
				<li ><a href="/wp-admin/admin.php?page=baiduseo&book=1">SEO首页/分类</a></li>
				<li><a href="/wp-admin/admin.php?page=baiduseo&book=2">百度站长</a></li>
				<li><a href="/wp-admin/admin.php?page=baiduseo&book=3">批量推送</a></li>
				<li><a href="/wp-admin/admin.php?page=baiduseo&book=4">快速收录</a></li>
				<li><a href="/wp-admin/admin.php?page=baiduseo&book=5">sitemap</a></li>
				<li><a href="/wp-admin/admin.php?page=baiduseo&book=6">rotbots</a></li>
				<li><a href="/wp-admin/admin.php?page=baiduseo&book=7">alt/tag内链</a></li>
				<li><a href="/wp-admin/admin.php?page=baiduseo&book=8">301/404/category</a></li>
				<li><a href="/wp-admin/admin.php?page=baiduseo&book=9">百度收录查询</a></li>
				<li><a href="/wp-admin/admin.php?page=baiduseo&book=10">网站蜘蛛</a></li>
				<li class="admin"><a href="/wp-admin/admin.php?page=baiduseo&book=11">网站死链</a></li>
				<li><a href="/wp-admin/admin.php?page=baiduseo&book=12">关键词排名</a></li>
				<li><a href="/wp-admin/admin.php?page=baiduseo&book=13">功能授权</a></li>
			</ul>
		</div>
		<div class="wyy_shouye2">
			<a href="/wp-admin/admin.php?page=baiduseo" style="margin-left: 12px;display: inline-block;padding: 8px 15px;background-color: #009688;border-radius:4px;color:#fff;">返回目录</a>
		</div>
		<div class="news" style="width: 1000px;float: left;">
		<div class="layui-tab-content">    

			<div class="main_list">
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
				    <div class="layui-input-block">
				    	<input type="hidden" name="BaiduSEO" value="14">
				    	<input type="hidden" name="action" value="BaiduSEO">
				    	<input type="hidden" name="nonce" value="<?php echo wp_create_nonce('BaiduSEO');?>">
				      <button type="submit" class="layui-btn" lay-submit="" lay-filter="demo14">生成</button>
				       <button type="submit" class="layui-btn xin" lay-submit="" lay-filter="demo14">一键更新</button>
				    </div>
				  </div>
				</form>
				<div class="biaoge" style="width: 83%;margin-left:11%;">
				  <ul class="biaoge1">
					  <li>sitemap的XML地址</li>
                     <?php 
				  			if(isset($silian['silian_url'])){  
				  			    echo '<li><input type="text" value="'.$silian['silian_url'].'" class="neirong"><span onclick="copy(this)">点击复制</span></li>';
				  			}    	   	 	       	 		 	
				   		?>
				  </ul>
				  <ul class="biaoge1">
				       <li>sitemap的HTML地址</li>
				       <?php 
				  			if(isset($silian['silian_htmlurl'])){   
				  			    echo '<li><input type="text" value="'.$silian['silian_htmlurl'].'" class="neirong"><span onclick="copy(this)">点击复制</span></li>';
				  			}       	   	      	  			
				   		?>
				  </ul>
				  <ul class="biaoge1">
				       <li>生成时间</li>
				       	<?php 
				  			if(isset($silian['time'])){    
				  			    echo '<li>'.$silian['time'].'</li>';
				  			}     	   	 	    	 		 		 
				   		?>
				      
				  </ul>
				  
				</div>
				<!-- 手机样式 -->
				  <div class="biaoge2">
					  <ul class="biaoge2-1">
						  <li>sitemap的XML地址</li>
						  <?php 
				  			if(isset($silian['silian_url'])){  
				  			    echo '<li><input type="text" value="'.$silian['silian_url'].'" class="neirong"><span onclick="copy(this)">点击复制</span></li>';
				  			}    	   	 	       	 		 	
				   		?>
						  
					  </ul>
					  <ul class="biaoge2-1">
						  <li>sitemap的HTML地址</li>
						  <?php 
				  			if(isset($silian['silian_htmlurl'])){   
				  			    echo '<li><input type="text" value="'.$silian['silian_htmlurl'].'" class="neirong"><span onclick="copy(this)">点击复制</span></li>';
				   		 		           	  	  
				  			}       	   	      	  			
				   		?>
					  
					  </ul>
					  <ul class="biaoge2-1">
						  <li>生成时间</li>
						  	<?php 
				  			if(isset($silian['time'])){    
				  			    echo '<li>'.$silian['time'].'</li>';
				  			}     	   	 	    	 		 		 
				   		?>
					  </ul>
				  </div>
				  <!-- 结束 -->
				<div class="layui-input-block wyy_left">计划任务:<?php echo get_option('siteurl').'?BaiduSEO=1&silian=1&zhou=1'?></div>
				<div class="layui-input-block  wyy_left">注：死链是根据“网站蜘蛛”读取到的404页面所生成的死链，避免了每日查看网站日志去手动添加死链的烦恼，将生成的死链提交给百度站长。</div>
				<div class="layui-input-block  wyy_left">（死链可以自动生成或手动生成）</div>
				<div class="layui-input-block  wyy_left">计划任务需要配合宝塔定时触发：<a href="https://www.seohnzz.com/archives/135.html" target="_blank" >详细点击阅读</a></div>
		    </div>
		    
		  </div>
		</div>
		<script>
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
			layui.use(['form', 'layer',], function(){
			  var form = layui.form
			  ,layer = layui.layer;
			 
			 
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
			});  
		
		});
			</script>
  	<!--插件结束-->
<!--代码-->
  </div>
</div>
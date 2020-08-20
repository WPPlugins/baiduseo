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
				<li><a href="/wp-admin/admin.php?page=baiduseo&book=5">sitemap</a></li>
				<li><a href="/wp-admin/admin.php?page=baiduseo&book=6">rotbots</a></li>
				<li><a href="/wp-admin/admin.php?page=baiduseo&book=7">alt/tag内链</a></li>
				<li class="admin"><a href="/wp-admin/admin.php?page=baiduseo&book=8">301/404/category</a></li>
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
		<div class="news" style="float: left;">
		
		<div class="layui-tab-content">
			<div class="main_list" >
				<fieldset class="layui-elem-field layui-field-title" style="margin-top: 20px;">
				  <legend>301重向</legend>
				</fieldset>
				<div style="margin-left:110px;">
				    <button class="layui-btn url_301" style="padding: 0px 37px;">301检测</button>
				</div>
				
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
		     
			
		  </div>
		</div>
	
		<script>
		jQuery(document).ready(function($){
			layui.use(['form', 'layedit', 'laydate','laypage','layer','table','element','colorpicker'], function(){
			  var form = layui.form
			  ,layer = layui.layer
			  ,laypage = layui.laypage
			  ,table = layui.table
			  ,colorpicker = layui.colorpicker
			  ,element= layui.element;
			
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
			  
			});
		
		});
			</script>
  	<!--插件结束-->
<!--代码-->
  </div>
</div>
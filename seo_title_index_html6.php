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
				<li><a href="/wp-admin/admin.php?page=baiduseo&book=1">SEO首页/分类</a></li>
				<li><a href="/wp-admin/admin.php?page=baiduseo&book=2">百度站长</a></li>
				<li><a href="/wp-admin/admin.php?page=baiduseo&book=3">批量推送</a></li>
				<li><a href="/wp-admin/admin.php?page=baiduseo&book=4">快速收录</a></li>
				<li><a href="/wp-admin/admin.php?page=baiduseo&book=5">sitemap</a></li>
				<li class="admin"><a href="/wp-admin/admin.php?page=baiduseo&book=6">rotbots</a></li>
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
		<div class="news" style="float: left;">
		
		<div class="layui-tab-content">

			 <div class="main_list" >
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
			  
			});
		
		});
			</script>
  	<!--插件结束-->
<!--代码-->
  </div>
</div>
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
		<div class=" wyy_shouye">
			<div class=" wyy_shouye1">
				<ul>
					<li><a href="/wp-admin/admin.php?page=baiduseo&book=1">SEO首页/分类</a></li>
					<li class="admin"><a href="/wp-admin/admin.php?page=baiduseo&book=2">百度站长</a></li>
					<li><a href="/wp-admin/admin.php?page=baiduseo&book=3">批量推送</a></li>
					<li><a href="/wp-admin/admin.php?page=baiduseo&book=4">快速收录</a></li>
					<li><a href="/wp-admin/admin.php?page=baiduseo&book=5">sitemap</a></li>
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
		<div class="layui-tab-content wyy_shouye" style="width: 800px;">
			<div class="main_list" >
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
		    
		  </div>
		</div>
	<script>
		jQuery(document).ready(function($){
			layui.use(['form', 'layer',], function(){
			  var form = layui.form
			  ,layer = layui.layer;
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
		});
	});
</script>
  	<!--插件结束-->
<!--代码-->
  </div>
</div>
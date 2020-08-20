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
				<li  class="admin"><a href="/wp-admin/admin.php?page=baiduseo&book=3">批量推送</a></li>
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
		<div class="news" style="float: left;">
		
		<div class="layui-tab-content">

			<div class="main_list" >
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
				   <div class="layui-input-block wenti">计划任务URL：<input class="fuzhji neirong" type="text" value="<?php echo get_option('siteurl').'?BaiduSEO=1&dayts=1&zhou=1'?>"><span onclick="copy(this)">点击复制</span></div>
					<div class="layui-input-block">计划任务需要配合宝塔定时触发：<a href="https://www.seohnzz.com/archives/135.html" target="_blank" style="color:#01AAED;" >详细点击阅读</a></div>

				  </div>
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
			layui.use(['form', 'layer','element'], function(){
			  var form = layui.form
			  ,layer = layui.layer
			  ,element = layui.element;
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
			  
			  
			  	
			});
		
		});
			</script>
  	<!--插件结束-->
<!--代码-->
  </div>
</div>
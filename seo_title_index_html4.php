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
	.layui-table-cell {
        height: 30px;
        line-height: 30px;
        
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
				<li  class="admin"><a href="/wp-admin/admin.php?page=baiduseo&book=4">快速收录</a></li>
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
		<div class="">
		
		<div class="layui-tab-content">
			
			<div class="main_list" >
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
			       
				  <div class="layui-form-item wyy_he">
				    <div class="layui-input-block">
				    	<input type="hidden" name="BaiduSEO" value="21">
				    	<input type="hidden" name="action" value="BaiduSEO">
				    	<input type="hidden" name="nonce" value="<?php echo wp_create_nonce('BaiduSEO');?>">
				      <button type="submit" class="layui-btn" lay-submit="" lay-filter="demo21">保存</button>
					  <!-- 原本两块合并为一块 -->
				      <div class="layui-input-block wyy_chong" style="margin-top:20px;padding:20px 0px;position: absolute;top: -40px;left: 48px;">
				      	 <button type="button" class="layui-btn plcz" title="一键重置，会还原已经推送成功的链接。可以重新在推送！">一键重置</button>
				      </div>
					  <div class="layui-input-block wyy_yijian" style="padding:20px 0px;position: absolute;top: -20px;left:230px;">
					  	  <button type="button" class="layui-btn plts_day">一键推送</button>
					   </div>
				    </div>
				  </div>
				</form>
				    <div class="layui-input-block wenti" style="margin-top:20px">最后一次批量推送时间：<?php if(isset($baiduseo_pltsdayts['time'])){echo $baiduseo_pltsdayts['time'];}else{echo '暂无记录';}?>,推送条数：<?php if($baiduseo_pltsdayts['count']){echo $baiduseo_pltsdayts['count'];}else{echo 0;}?>条,共推送<?php echo $baiduseo_dayts_num;?>条</div>
				  	<!-- <div class="layui-input-block wenti">计划任务URL：<?php echo get_option('siteurl').'?BaiduSEO=1&dayts=1&zhou=1'?></div> -->
					<div class="layui-input-block wenti">计划任务URL：<input class="fuzhji neirong" type="text" value="<?php echo get_option('siteurl').'?BaiduSEO=1&dayts=1&zhou=1'?>"><span onclick="copy(this)">点击复制</span></div>
				  	<div class="layui-input-block wenti">计划任务需要配合宝塔定时触发：<a href="https://www.seohnzz.com/archives/135.html" target="_blank" style="color:#01AAED;">详细点击阅读</a></div>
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
			layui.use(['form', 'laypage','layer','table','element'], function(){
			  var form = layui.form
			  ,layer = layui.layer
			  ,laypage = layui.laypage
			  ,table = layui.table
			  ,element=layui.element;
			   table.render({
			    elem: '#test4'
			    ,url:'<?php echo  admin_url( 'admin.php?page=baiduseo&ts=0&table=1&baiduseo=1' );?>'
			    ,cols: [[
			      {field:'id', width:78, title: 'ID', sort: true}
			      ,{field:'title', width:366, title: '标题'}
			      ,{field:'time', width:166, title: '时间', sort: true}
			      ,{field:'link', width:306, title: '链接'}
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
			  
			  
			});
		
		});
			</script>
  	<!--插件结束-->
<!--代码-->
  </div>
</div>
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
				<li><a href="/wp-admin/admin.php?page=baiduseo&book=6">rotbots</a></li>
				<li><a href="/wp-admin/admin.php?page=baiduseo&book=7">alt/tag内链</a></li>
				<li><a href="/wp-admin/admin.php?page=baiduseo&book=8">301/404/category</a></li>
				<li class="admin"><a href="/wp-admin/admin.php?page=baiduseo&book=9">百度收录查询</a></li>
				<li><a href="/wp-admin/admin.php?page=baiduseo&book=10">网站蜘蛛</a></li>
				<li><a href="/wp-admin/admin.php?page=baiduseo&book=11">网站死链</a></li>
				<li><a href="/wp-admin/admin.php?page=baiduseo&book=12">关键词排名</a></li>
				<li><a href="/wp-admin/admin.php?page=baiduseo&book=13">功能授权</a></li>
			</ul>
		</div>
		<div class="wyy_shouye2">
			<a href="/wp-admin/admin.php?page=baiduseo" style="margin-left: 12px;display: inline-block;padding: 8px 15px;background-color: #009688;border-radius:4px;color:#fff;">返回目录</a>
		</div>
		<div class="news" style="width: 1100px; float: left;">
		
		<div class="layui-tab-content">
			<div class=" main_list" >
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

		
		  </div>
		</div>
		<script>
		jQuery(document).ready(function($){
			layui.use(['form', 'layedit', 'laydate','laypage','layer','table','element'], function(){
			  var form = layui.form
			  ,layer = layui.layer
			  ,laypage = layui.laypage
			  ,table = layui.table
			  ,element= layui.element;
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
	        	$('.wsl_plts_zz').click(function(){
			  		var page = $('input[name="wsl_zz_num"]:checked').val();
					$('.wsl_zz_solid').css('display','block');
					zz_plts(1,element,page,0,1);
			  	})
			  
			});
		
		});
			</script>
  	<!--插件结束-->
<!--代码-->
  </div>
</div>
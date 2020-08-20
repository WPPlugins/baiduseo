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
				<li><a href="/wp-admin/admin.php?page=baiduseo&book=11">网站死链</a></li>
				<li class="admin"><a href="/wp-admin/admin.php?page=baiduseo&book=12">关键词排名</a></li>
				<li><a href="/wp-admin/admin.php?page=baiduseo&book=13">功能授权</a></li>
			</ul>
		</div>
		<div class="wyy_shouye2">
			<a href="/wp-admin/admin.php?page=baiduseo" style="margin-left: 12px;display: inline-block;padding: 8px 15px;background-color: #009688;border-radius:4px;color:#fff;">返回目录</a>
		</div>
		<div class="news" style="width:1000px; float: left;">
		
		<div class="layui-tab-content">
			<div class="main_list" >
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
						     <div class="layui-inline jiahao" style="margin-top:4px">
								 <button type="button" class="layui-btn" lay-submit=""  style="margin-top: -5px;">添加</button>
			
							</div>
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
			  var laydate = layui.laydate;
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
			
			
			   table.render({
			    elem: '#test6'
			    ,url:'<?php echo  admin_url( 'admin.php?page=baiduseo&keywords=1&table=1&baiduseo=1' );?>'
			    ,cols: [[
			      {field:'sort', width:80, title: '序号', sort: true}
			      ,{field:'post_time', width:200, title: '提交时间'}
			      ,{field:'time', width:200, title: '查询时间', sort: true}
			      ,{field:'keywords', width:100, title: '关键词'}
			       ,{field:'type', width:100, title: '类型'}
			       ,{field:'num', width:80, title: '最新排名'}
			        ,{field:'prev', width:80, title: '历史排名'}
			       ,{field:'title', width:200, title: '网页标题'}
			      ,{field:'status', title: '操作', width: 200}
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
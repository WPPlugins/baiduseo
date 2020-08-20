<?php if(!defined('ABSPATH'))exit;?>
<div id="divMain">
  <div class="SubMenu">
  </div>
 
 <style>
	#wpwrap{
		background-color:#fff;
	}
	.zhizhu,.clear_log,#test3{
	        padding: 0 17px;
	        /*color:#fff;*/
	}
	.laytable-cell-1-0-1 {
      width: 100px !important;
    }
    .laytable-cell-1-0-2 {
        width: 170px !important;
    }
   .laytable-cell-1-0-3 {
        width: 315px !important;
     }
   .laytable-cell-1-0-4 {
        width: 100px !important;
    }
   .laytable-cell-1-0-5 {
        width: 250px !important;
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
				<li><a href="/wp-admin/admin.php?page=baiduseo&book=9">百度收录查询</a></li>
				<li class="admin"><a href="/wp-admin/admin.php?page=baiduseo&book=10">网站蜘蛛</a></li>
				<li><a href="/wp-admin/admin.php?page=baiduseo&book=11">网站死链</a></li>
				<li><a href="/wp-admin/admin.php?page=baiduseo&book=12">关键词排名</a></li>
				<li><a href="/wp-admin/admin.php?page=baiduseo&book=13">功能授权</a></li>
			</ul>
		</div>
		<div class="wyy_shouye2">
			<a href="/wp-admin/admin.php?page=baiduseo" style="margin-left: 12px;display: inline-block;padding: 8px 15px;background-color: #009688;border-radius:4px;color:#fff;">返回目录</a>
		</div>
		<div class="news" style="float: left;width: 1000px;">
		
		<div class="layui-tab-content">
			<div class=" main_list" >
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
				
				
				<div id="chartmain" style="width:1000px;height: 500px;"></div>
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
		    
		  </div>
		</div>
		<script>
          jQuery(document).ready(function($){
              function fun_date(num) { 
                var date1 = new Date();
                //今天时间
                var time1 = date1.getFullYear() + "-" + (date1.getMonth() + 1) + "-" + date1.getDate()
                console.log(time1);
                var date2 = new Date(date1);
                 date2.setDate(date1.getDate() + num);
                 //num是正数表示之后的时间，num负数表示之前的时间，0表示今天
                 var time2 = date2.getFullYear() + "-" + (date2.getMonth() + 1) + "-" + date2.getDate(); 
                console.log(time2);
                return time2;
                }
			option = {
			    title: {
			        text: '堆叠区域图'
			    },
			    tooltip: {
			        trigger: 'axis',
			        axisPointer: {
			            type: 'cross',
			            label: {
			                backgroundColor: '#6a7985'
			            }
			        }
			    },
			    legend: {
			        data: ['百度', '谷歌', '360', '搜狗', '必应','神马','头条']
			    },
			    toolbox: {
			        feature: {
			            saveAsImage: {}
			        }
			    },
			    grid: {
			        left: '3%',
			        right: '4%',
			        bottom: '3%',
			        containLabel: true
			    },
			    xAxis: [
			        {
			            type: 'category',
			            boundaryGap: false,
			            data: [fun_date(-6), fun_date(-5), fun_date(-4), fun_date(-3), fun_date(-2), fun_date(-1), fun_date(0)]
			        }
			    ],
			    yAxis: [
			        {
			            type: 'value'
			        }
			    ],
			    series: [
			        {
			            name: '百度',
			            type: 'line',
			            stack: '总量',
			            areaStyle: {},
			            data: [<?php echo $baidu;?>]
			        },
			        {
			            name: '谷歌',
			            type: 'line',
			            stack: '总量',
			            areaStyle: {},
			            data: [<?php echo $guge;?>]
			        },
			        {
			            name: '360',
			            type: 'line',
			            stack: '总量',
			            areaStyle: {},
			            data: [<?php echo $a360;?>]
			        },
			        {
			            name: '搜狗',
			            type: 'line',
			            stack: '总量',
			            areaStyle: {},
			            data: [<?php echo $sougou;?>]
			        },
			        {
			            name: '必应',
			            type: 'line',
			            stack: '总量',
			            label: {
			                normal: {
			                    show: true,
			                    position: 'top'
			                }
			            },
			            areaStyle: {},
			            data: [<?php echo $biying;?>]
			        },
			        {
			            name: '神马',
			            type: 'line',
			            stack: '总量',
			            label: {
			                normal: {
			                    show: true,
			                    position: 'top'
			                }
			            },
			            areaStyle: {},
			            data: [<?php echo $shenma;?>]
			        },
			        {
			            name: '头条',
			            type: 'line',
			            stack: '总量',
			            label: {
			                normal: {
			                    show: true,
			                    position: 'top'
			                }
			            },
			            areaStyle: {},
			            data: [<?php echo $toutiao;?>]
			        },
			        
			    ],

			};
			var myChart = echarts.init(document.getElementById('chartmain'));
			
			myChart.setOption(option);
          });
		</script>
		<script>
		jQuery(document).ready(function($){
			layui.use(['form', 'laydate','laypage','layer','table','element'], function(){
			  var form = layui.form
			  ,layer = layui.layer
			  ,laypage = layui.laypage
			  ,table = layui.table
			  ,element= layui.element;
			  var laydate = layui.laydate;
			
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
			
			});
		
		});
			</script>
  	<!--插件结束-->
<!--代码-->
  </div>
</div>
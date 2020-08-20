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
				<li class="admin"><a href="/wp-admin/admin.php?page=baiduseo&book=7">alt/tag内链</a></li>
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
		<div class="news" style="float: left;width: 1000px;">
		
		<div class="layui-tab-content">

			<div class="main_list" >
		    	<fieldset class="layui-elem-field layui-field-title" style="margin-top: 20px;">
				  <legend>alt/title属性</legend>
				</fieldset>
				<form class="layui-form" action="">
				 <div class="layui-form-item">
                    <label class="layui-form-label">alt属性</label>
                    <div class="layui-input-block">
                      <input type="radio" name="alt" value="0" title="关闭" <?php if((isset($alt['alt']) && ($alt['alt']==0))|| !isset($alt['alt'])){ echo 'checked=""';}?>>
                      <input type="radio" name="alt" value="1" title="文章标题" <?php if(isset($alt['alt']) && ($alt['alt']==1)){ echo 'checked=""';}?>>
                      <input type="radio" name="alt" value="2" title="图片名称" <?php if(isset($alt['alt']) && ($alt['alt']==2)){ echo 'checked=""';}?>>
                    </div>
                  </div>
			      <div class="layui-form-item">
                    <label class="layui-form-label">title属性</label>
                    <div class="layui-input-block">
                      <input type="radio" name="title" value="0" title="关闭" <?php if((isset($alt['title']) && ($alt['title']==0))|| !isset($alt['title'])){ echo 'checked=""';}?>>
                      <input type="radio" name="title" value="1" title="文章标题" <?php if(isset($alt['title']) && ($alt['title']==1)){ echo 'checked=""';}?>>
                      <input type="radio" name="title" value="2" title="图片名称" <?php if(isset($alt['title']) && ($alt['title']==2)){ echo 'checked=""';}?> >
                    </div>
                  </div>
				  <div class="layui-form-item">
				   		<div class="layui-input-block">主要是利于网站优化的一种，因为图片没有Alt标签会被搜索引擎对网站减分降低权重，因为我们不可能每个图片都可以去添加Alt标签，所以该功能可以大大降低人工成本，将Alt标签自动读取标题及相关的关键词，可以批量优化，减少人工添加的烦恼，从而提升网站权重。</div>
				   		<div class="layui-input-block" style="color:red">（注意：atl标签开启后改变的是文章内img图片,缩略图是因主题影响无法添加alt标签，如果您有特殊要求可以联系客服人工处理。）</div>
				   		
				  </div>
				  <div class="layui-form-item">
				    <div class="layui-input-block">
				    	<input type="hidden" name="BaiduSEO" value="7">
				    	<input type="hidden" name="action" value="BaiduSEO">
				    	<input type="hidden" name="nonce" value="<?php echo wp_create_nonce('BaiduSEO');?>">
				      <button type="submit" class="layui-btn" lay-submit="" lay-filter="demo7">提交</button>
				    </div>
				  </div>
				</form>
					<fieldset class="layui-elem-field layui-field-title" style="margin-top: 20px;">
				  <legend>tag标签内链</legend>
				</fieldset>
				<form class="layui-form" action="">
				  <div class="layui-form-item">
				    <label class="layui-form-label">内链</label>
				    <div class="layui-input-block dianji">
				    	<?php 
				    		if(isset($Tag_manage['open'])&& ($Tag_manage['open']==1)){
								echo '<input type="checkbox" name="open" lay-skin="switch" lay-text="ON|OFF" checked="">';		    				  	 
				      		}else{    	   		      	 	    	    			 		 	
				      			echo '<input type="checkbox" name="open" lay-skin="switch" lay-text="ON|OFF" >';		
				      		}        	     
				      	?>	        		 	  
				      	<span style="color:red;vertical-align:middle" class="right">提示：请开启该功能以后，在进行关键词添加。否则无法关联URL！</span>
				    </div>
				  </div>
				
					  <div class="layui-form-item">
					      <label class="layui-form-label">自动添加</label>
					      <div class="layui-input-block dianji">
					      	<?php 
					      		if(isset($Tag_manage['auto'])&& ($Tag_manage['auto']==1)){
					  				echo '<input type="checkbox" name="auto" lay-skin="switch" lay-text="ON|OFF" checked="">';		    				  	 
					        		}else{    	   		      	 	    	    			 		 	
					        			 echo '<input type="checkbox" name="auto" lay-skin="switch" lay-text="ON|OFF" >';		
					        		}            	     
					        	?>	        		 	  
					        	<span style="color:red;vertical-align:middle" class="right">提示：开启后添加标签、发布文章、修改文章、文章与标签会自动关联</span>
					      </div>
					    </div>
					     <div class="layui-form-item">
					      <label class="layui-form-label">是否加粗</label>
					      <div class="layui-input-block">
					        <input type="radio" name="bold" value="0" title="否" <?php if($Tag_manage['bold']==0){echo 'checked=""';}?>>
					        <input type="radio" name="bold" value="1" title="是" <?php if($Tag_manage['bold']==1){echo 'checked=""';}?>>
					      </div>
					    </div>
					    <div >
					    	<label class="layui-form-label">改变颜色</label>
					      <div class="layui-input-block">
					        <div class="layui-input-inline" style="width: 120px;">
					          <input type="text" value="<?php echo $Tag_manage['color']; ?>" name="color" placeholder="请选择颜色" class="layui-input" id="test-form-input">
					        </div>
					        <div class="layui-inline" style="left: -4px;">
					          <div id="test-form"></div>
					        </div>
					  </div>
					  </div>
					  <div class="layui-form-item" style="margin-top:50px">
					    	<input type="hidden" name="BaiduSEO" value="19">
					    	<input type="hidden" name="action" value="BaiduSEO">
					    	<input type="hidden" name="nonce" value="<?php echo wp_create_nonce('BaiduSEO');?>">
					      <div class="layui-input-block">
					        <button type="submit" class="layui-btn" lay-submit="" lay-filter="demo19">保存</button>
					        <a class="layui-btn layui-btn-normal ass" href="/wp-admin/edit-tags.php?taxonomy=post_tag" style="color:#fff;padding:0 36px;margin-left: 0;">标签列表</a>
					      </div>
					  </div>
					  </form>
					  			
					  	<div class="list_key1">
					  	<form class="layui-form" action="" onsubmit="return false">
					  	<div class="layui-block list" style="overflow: hidden;">
					  		<label class="layui-form-label" style="float: left;">关键词/标签</label>
					  		<textarea placeholder="tag标签:关键词 &#13;&#10超链关键词:关键词,www.baidu.com" style="width: 298px;height: 200px;float: left;margin-right:15px;" class="wenben" name="content"></textarea>
					  		 <div class="layui-form-item" style="margin-top:50px">
    					    	<input type="hidden" name="BaiduSEO" value="28">
    					    	<input type="hidden" name="action" value="BaiduSEO">
    					    	<input type="hidden" name="nonce" value="<?php echo wp_create_nonce('BaiduSEO');?>">
    					      <div class="layui-input-block">
    					        <button type="submit" class="layui-btn" lay-submit="" lay-filter="demo28" style="margin-top:30px;">保存</button>
    					      </div>
					        </div>
					  		<div style="float: left;color: red;">
					  			<p>1、tag标签添加方法，只需要添加需要的tag关键词，一行一个提交即可。</p>
					  			<p>2、添加超链关键词，需要“关键词”“（英文逗号）“超链ULR”</p>
					  			<p>3、tag标签，是会生成tag标签列表页面，超链关键词则直接指向添加的超链URL地址。</p>
					  			<p>4、批量添加TAG标签会自动检测重复的tag标签，避免重复。</p>
					  		</div>
					  		
					  	</div>
					  	</form>
					  	</div>
				
					<div style="border-top:1px solid #ccc;border-bottom:1px solid #ccc;min-height:200px;margin-top:20px">
					    <form class="layui-form" action="">
            				 <div class="layui-form-item" pane="">
            				    <label class="layui-form-label">每秒添加文章数</label>
            				    <div class="layui-input-block">
            				      <input type="radio" name="tag_num" value="20" title="20条" checked="">
            				      <input type="radio" name="tag_num" value="50" title="50条">
            				      <input type="radio" name="tag_num" value="100" title="100条" >
            				    </div>
            				  </div>
            				   <div class="layui-form-item">
                				    <label class="layui-form-label">每篇文章限制标签数</label>
                				    <div class="layui-input-inline">
                				      <input type="text" name="article_tag_num"  lay-verify="required" autocomplete="off" placeholder="请输入" class="layui-input" >
                				    </div>
                				      <label class="layui-form-label" style="width:10px;padding:9px 0px" ></label>
                				  </div>
            			 </form>
            			 <div class="layui-progress layui-progress-big tag_solid" lay-showpercent="true" style="display:none">
				  
    						 <div class="layui-progress layui-progress-big" lay-showpercent="true" lay-filter="demo">
    						  <div class="layui-progress-bar layui-bg-red" lay-percent="1%"></div>
    						</div>
    					</div>
						<div style="text-align: center;">
							<button type="button" class="layui-btn layui-btn-normal pltj_tag" style="margin-top:30px;">一键添加标签</button>
						</div>
            			 
            			 <p style="color:red; text-align: center;">提示：该功能会批量修改文章所有关联的标签，请谨慎使用</p>
					</div>
		    </div>
		  </div>
		</div>
		
		<script>
		jQuery(document).ready(function($){
			layui.use(['form', 'layer','element','colorpicker'], function(){
			  var form = layui.form
			  ,layer = layui.layer
			  ,colorpicker = layui.colorpicker
			  ,element= layui.element;
			 
				var color = "<?php echo $Tag_manage['color']; ?>";
			   //表单赋值
				  colorpicker.render({
				    elem: '#test-form'
				    ,color: color
				    ,done: function(color){
				      $('#test-form-input').val(color);
				    }
				  });
			 
			
			

			  form.on('submit(demo7)', function(data){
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
			  				layer.alert('操作成功');
			  			}
			  		}
			  	})
			    return false;
			  });
			   form.on('submit(demo28)', function(data){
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
			  			    location.reload()
			  				layer.msg('操作成功');
			  			}else{
			  			    layer.msg('操作失败');
			  			}
			  		}
			  	})
			    return false;
			  });
			  form.on('submit(demo19)', function(data){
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
			  			    layer.msg('保存成功');
			  			    location.reload()
			  				
			  			}else{
			  				layer.msg('保存失败，请刷新后重试');
			  			}
			  		}
			  	})
			    return false;
			});
			
			  $('.pltj_tag').click(function(){
			    layer.confirm('免责声明：该功能一单使用就会批量改变tag标签库，将无法还原。如果您对该功能很了解，可点击“确定”继续操作。如果对该功能不熟悉，请点击“取消”后再群内或联系作者咨询。（建议自行测试后在做决定）', {
                  btn: ['确定','取消'] //按钮
                }, function(){
                  layer.closeAll('dialog');
                  var page = $('input[name="tag_num"]:checked').val();
			      var tag_num = $('input[name="article_tag_num"]').val();
			      if(!tag_num){
			          layer.msg('请输入要添加标签数');return false;
			      }
		      	  $('.tag_solid').css('display','block');
			      pltj_tag(1,element,page,tag_num);
                }, function(){
                    
                });
			      
			  })
			  	function pltj_tag(num,element,page,tag_num){
		        	$.ajax({
		        		url:'',
		        		type:'post',
		        		data:{data:'{"BaiduSEO":"24","num":"'+num+'","page":"'+page+'","tag_num":"'+tag_num+'","nonce":"<?php echo wp_create_nonce('BaiduSEO');?>","action":"BaiduSEO"}'},
		        		dataType: 'json',
		        		success:function(data){
		        			var cl_tag='';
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
	        						var cl_tag = setInterval(pltj_tag(no,element,page,data.tag_num), 10); 
		        				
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
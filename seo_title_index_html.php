<?php if(!defined('ABSPATH'))exit;?>
<div id="divMain">
  <div class="SubMenu">
  </div>
 <style>
	#wpwrap{
		background-color:#fff;
	}
	.layui-btn{
		background-color:#01AAED;
	}
	
  </style>
  <div id="divMain2">
  	<!--插件开始-->
		<blockquote class="layui-elem-quote layui-text">
  			官网：<a href="https://www.seohnzz.com">www.seohnzz.com(可接定制开发、网站、小程序、公众号、seo/sem优化)</a> 交流QQ群：1077537009 客服QQ：1500351892
		</blockquote>
		<div class=" wyy_shouye1">
			<ul>
				<li class="admin"><a href="/wp-admin/admin.php?page=baiduseo&book=1">SEO首页/分类</a></li>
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
				<li><a href="/wp-admin/admin.php?page=baiduseo&book=12">关键词排名</a></li>
				<li><a href="/wp-admin/admin.php?page=baiduseo&book=13">功能授权</a></li>
			</ul>
		</div>
		<div class="wyy_shouye2">
			<a href="/wp-admin/admin.php?page=baiduseo" style="margin-left: 12px;display: inline-block;padding: 8px 15px;background-color: #009688;border-radius:4px;color:#fff;">返回目录</a>
		</div>
		    <div class="layui-show main_list wyy_shouye" style="width: 800px;">
				<fieldset class="layui-elem-field layui-field-title" style="margin-top: 20px;">
				  <legend>SEO首页</legend>
				</fieldset>
				<form class="layui-form" action="" method="post" onsubmit="return false">
				  <div class="layui-form-item">
				    <label class="layui-form-label">关键词</label>
				    <div class="layui-input-block">
				      <input type="text" name="keywords" autocomplete="off" placeholder="请输入关键词" class="layui-input" value="<?php echo $seo['keywords']; ?>">
				      <span style="color:red">注意：如果您开启了主题内设置的关键词，请不要重复该功能否则会出现重复情况。</span>
				    </div>
				     
				  </div>
				  
				  <div class="layui-form-item layui-form-text">
				    <label class="layui-form-label">首页描述</label>
				    <div class="layui-input-block">
				      <textarea placeholder="请输入首页描述" class="layui-textarea" name="description"><?php echo esc_textarea($seo['description']); ?></textarea>
				    </div>
				  </div>
				  <div class="layui-form-item">
				  	<input type="hidden" name="BaiduSEO" value="1">
				  	<input type="hidden" name="action" value="BaiduSEO">
				  	<input type="hidden" name="nonce" value="<?php echo wp_create_nonce('BaiduSEO');?>">
				    <div class="layui-input-block">
				      <button type="submit" class="layui-btn" lay-submit="" lay-filter="demo1">保存</button>
				    </div>
				  </div>
				</form>
				<fieldset class="layui-elem-field layui-field-title" style="margin-top: 20px;">
				  <legend>分类</legend>
				</fieldset>
                	<form class="layui-form cate_seo" action="" method="post" onsubmit="return false">
                        <div class="layui-form-item">
                          <label class="layui-form-label">请选择分类</label>
                          <div class="layui-input-inline">
                            <select  lay-verify="required" lay-search="" name="cate" lay-filter="cate">
                                <?php
                                    foreach($cate as $key=>$val){
                                        echo '<option value="'.$val['term_id'].'">'.$val['name'].'</option>';
                                    }     
                                ?> 
                            </select>
                          </div>
                        </div>
                        <div class="layui-form-item">
    				    <label class="layui-form-label">标题</label>
    				    <div class="layui-input-block">
    				      <input type="text" name="title"   autocomplete="off" placeholder="请输入标题" class="layui-input" value="">
    				    </div>
    				     
    				  </div>
    				  <div class="layui-form-item">
    				    <label class="layui-form-label">关键词</label>
    				    <div class="layui-input-block">
    				      <input type="text" name="keywords"   autocomplete="off" placeholder="请输入关键词" class="layui-input" value="">
    				      <span style="color:red">注意：如果您开启了主题内设置的关键词，请不要重复该功能否则会出现重复情况。</span>
    				    </div>
    				     
    				  </div>
    				  
    				  <div class="layui-form-item layui-form-text">
    				    <label class="layui-form-label">描述</label>
    				    <div class="layui-input-block">
    				      <textarea placeholder="请输入描述"  class="layui-textarea" name="description"></textarea>
    				    </div>
    				  </div>
    				  <div class="layui-form-item">
    				  	<input type="hidden" name="BaiduSEO" value="25">
    				  	<input type="hidden" name="action" value="BaiduSEO">
    				  	<input type="hidden" name="nonce" value="<?php echo wp_create_nonce('BaiduSEO');?>">
    				    <div class="layui-input-block">
    				      <button type="submit" class="layui-btn" lay-submit="" lay-filter="demo25">保存</button>
    				    </div>
    				  </div>
    				</form>
		    </div>
		<script>
		jQuery(document).ready(function($){
			layui.use(['form','layer'], function(){
			  var form = layui.form
			  ,layer = layui.layer;
			 
			 form.on('select(cate)', function(data){
             	$.ajax({
	        		url:'',
	        		type:'post',
	        		data:{data:'{"BaiduSEO":"27","id":'+data.value+',"nonce":"<?php echo wp_create_nonce('BaiduSEO');?>","action":"BaiduSEO"}'},
	        		dataType: 'json',
	        		success:function(data){
	        			if(data.msg){
	        			    if(data.cate.description!=undefined){
	        			       $('.cate_seo').find('textarea[name="description"]').val(data.cate.description); 
	        			    }else{
	        			        $('.cate_seo').find('textarea[name="description"]').val('');
	        			    }
	        			    if(data.cate.title!=undefined){
	        			        $('.cate_seo').find('input[name="title"]').val(data.cate.title); 
	        			    }else{
	        			        $('.cate_seo').find('input[name="title"]').val('');
	        			    }
	        			    if(data.cate.keywords!=undefined){
	        			        $('.cate_seo').find('input[name="keywords"]').val(data.cate.keywords); 
	        			    }else{
	        			        $('.cate_seo').find('input[name="keywords"]').val('');
	        			    }
	        			}else{
	        			     $('.cate_seo').find('textarea[name="description"]').val('');
	        			     $('.cate_seo').find('input[name="title"]').val('');
	        			     $('.cate_seo').find('input[name="keywords"]').val('');
	        			}
	        			
	        		}
	        	})
			    return false;
            });
			  //监听提交
			  form.on('submit(demo1)', function(data){
			  	
			  	$.ajax({
			  		url:'',
			  		data:{data:JSON.stringify(data.field)},
			  		type:'post',
			  		dataType:'json',
			  		success:function(data){
			  			if(data.msg==1){
			  				layer.alert('保存成功');
			  				
			  			}else{
			  				layer.msg('保存失败，请刷新后重试');
			  			}
			  		}
			  	})
			    return false;
			  });
			  
			form.on('submit(demo25)', function(data){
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
		})
	})
	</script>
  	<!--插件结束-->
<!--代码-->
  </div>
</div>
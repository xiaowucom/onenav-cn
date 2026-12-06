<?php include_once('header.php'); ?>
<?php include_once('left.php'); ?>
  
  
  <div class="layui-body place-holder">
    <!-- 内容主体区域 -->
    <div style="padding: 15px;">
      <div class="layui-container" style="margin-top: 2em; margin-bottom: 1em;">
        <blockquote class="layui-elem-quote" style="border-left-color: #2E6B4F; font-size: 15px; line-height: 1.8;">
          <strong>小吾导航</strong>：基于 OneNav 二次开发的简约导航/书签管理器，正在持续更新中。
        </blockquote>
      </div>
      <div class="layui-container" style = "margin-top:2em;">
        <div class="layui-row layui-col-space18">

          <div class="layui-col-lg3">
            <div class = "admin-msg">
              <h2>当前版本</h2>
              <p class="text">
                <span id = "current_version">
                <?php echo file_get_contents('version.txt'); ?></span>
                <span id = "update_msg" style = "display:none;">（<a style = "color: #FF5722;" href = "https://github.com/xiaowucom/onenav-cn/releases" title = "下载最新版小吾导航" target = "_blank" id="current_version">有可用更新</a>）</span>
              </p>
            </div>
            </div>

            <div class="layui-col-lg3">
                <div class = "admin-msg">
                  <h2>最新版本</h2>
                  <p class="text" id = "new_version">
                    <i class="layui-icon layui-icon-loading-1 layui-anim layui-anim-rotate layui-anim-loop"></i> 
                  </p>
                </div>
            </div>

            <div class="layui-col-lg3">
                <div class = "admin-msg">
                  <h2>分类数量</h2>
                  <p class="text">
                    <a href="/index.php?c=admin&page=category_list"><span id="cat_num"></span></a>
                  </p>
                </div>
            </div>

            <div class="layui-col-lg3">
                <div class = "admin-msg">
                  <h2>链接数量</h2>
                  <p class="text">
                    <a href="/index.php?c=admin&page=link_list"><span id="link_num"></span></a>
                  </p>
                </div>
            </div>

            <div class="layui-col-lg3">
                <div class = "admin-msg">
                  <h2>PHP版本</h2>
                  <p class="text">
                    <span id="php_version"></span>
                  </p>
                </div>
            </div>

          <div class="layui-col-lg3">
            <div class = "admin-msg">
              <h2>项目地址</h2>
              <p class="text"><a href="https://github.com/xiaowucom/onenav-cn" rel = "nofollow" target="_blank">https://github.com/xiaowucom/onenav-cn</a></p>
            </div>
          </div>

          <div class="layui-col-lg3">
            <div class = "admin-msg">
              <h2>数据备份</h2>
              <p class="text">
                <a href="/index.php?c=admin&page=setting/backup">备份 / 恢复数据库</a>
              </p>
            </div>
          </div>

          <div class="layui-col-lg3">
            <div class = "admin-msg">
              <h2>上游项目</h2>
              <p class="text"><a href="https://github.com/helloxz/onenav" rel = "nofollow" target="_blank">helloxz/onenav（Apache 2.0）</a></p>
            </div>
          </div>

          <div class="layui-col-lg3">
            <div class = "admin-msg">
              <h2>使用说明</h2>
              <p class="text"><a href="https://github.com/xiaowucom/onenav-cn#readme" rel = "nofollow" target="_blank">仓库 README（功能 / 部署 / 协议）</a></p>
            </div>
          </div>

          <div class="layui-col-lg3">
            <div class = "admin-msg">
              <h2>主题设置</h2>
              <p class="text">
                <a href="/index.php?c=admin&page=setting/theme">切换 minima / default2 主题</a>
              </p>
            </div>
          </div>

          <div class="layui-col-lg3">
            <div class = "admin-msg">
              <h2>导入导出</h2>
              <p class="text">
                <a href="/index.php?c=admin&page=imp_link">导入浏览器书签</a> / <a href="/index.php?c=admin&page=link_list">导出 HTML / JSON</a>
              </p>
            </div>
          </div>

          <div class="layui-col-lg3">
              <div class = "admin-msg">
                <h2>前台首页</h2>
                <p class="text">
                  <a href="/" target="_blank">打开前台导航页</a>
                </p>
              </div>
          </div>

          <!-- 日志输出窗口 -->
          <div class="layui-col-lg12">
            <p><h3 style = "padding-bottom:1em;">日志输出：</h3></p>
            <blockquote class="layui-elem-quote" id = "console_log">
              
            </blockquote>
            <!-- <textarea id = "console_log" name="desc" rows="20" placeholder="日志输出控制台" class="layui-textarea" readonly="readonly"></textarea> -->
          </div>
          <!-- 日志输出窗口END -->

        </div>
      </div>
    </div>
  </div>
  
<?php include_once('footer.php'); ?>
<script>
  check_db_down();
  check_weak_password();
  get_sql_update_list();
  get_latest_version();
  app_info();
  // 获取app_info
  function app_info(){
    //alert("dsdfd");
    let api_url = "/index.php?c=api&method=app_info";
    console.log(api_url);
    $.get(api_url,function(data,status){
      data = data.data;
      $("#php_version").html(data.php_version);
      $("#cat_num").html(data.cat_num);
      $("#link_num").html(data.link_num);
    });
  }
  
</script>

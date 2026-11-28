<?php
if(!defined('ABSPATH'))exit;
class baiduseo_common
{
    public function init()
    {
        add_action('wp', [$this, 'baiduseo_init_session']);
        $baiduseo_zz = get_option('baiduseo_zz');
        // //兼容所有文章类型的推送,推送全部计划任务
        if (isset($baiduseo_zz['status']) && is_string($baiduseo_zz['status']) && strpos($baiduseo_zz['status'], '1') !== false) {
            $tuisong = explode(',', $baiduseo_zz['post_type']);

            if (is_array($tuisong) && !empty($tuisong)) {
                foreach ($tuisong as $k => $v) {
                    add_action('save_post_' . $v, [$this, 'baiduseo_articlepublish_ts'], 10, 3);
                }
            }
        }
        add_action('init', [$this, 'baiduseo_register_publish_hooks'], 20);


        if (is_admin()) {
            add_filter('post_row_actions', [$this, 'baiduseo_geo_article_actions'], 10, 2);
            add_action('admin_enqueue_scripts', [$this, 'baiduseo_enqueue']);
            add_filter('plugin_action_links_' . BAIDUSEO_NAME, [$this, 'baiduseo_plugin_action_links']);
            add_action('admin_menu', [$this, 'baiduseo_addpages']);
        } else {
            add_action('wp_head', [$this, 'baiduseo_mainpage'], 1);
        }
        add_action('wp_footer', [$this, 'baiduseo_wztkjseo']);
        add_shortcode('baiduseofriends', [$this, 'baiduseo_get_shortcode']);
        add_action('manage_posts_custom_column', [$this, 'baiduseo_yuanchuang_column_content'], 10, 2);
        add_filter('manage_posts_columns', [$this, 'baiduseo_yuanchuang_column']);
        add_action('wp_ajax_baiduseo_liuliang_log', [$this, 'baiduseo_liuliang_log']);
        add_action('wp_ajax_nopriv_baiduseo_liuliang_log', [$this, 'baiduseo_liuliang_log']);
        add_filter('cron_schedules', [$this,'baiduseo_cron_ts_verey']);
       
    }
    public function baiduseo_cron_ts_verey($schedules){
         // 添加每分钟执行的间隔
        if (!isset($schedules['baiduseo_every_minute'])) {
            $schedules['baiduseo_every_minute'] = array(
                'interval' => 60, // 间隔时间（秒）
                'display'  => __('Every Minute', 'baiduseo')
            );
        }
        if (!isset($schedules['baiduseo_every_five_minute'])) {
            $schedules['baiduseo_every_five_minute'] = array(
                'interval' => 300,
                'display'  => __('Every five Minute', 'baiduseo')
            );
        }
        return $schedules;
    }
    public function baiduseo_register_publish_hooks()
    {
        $seo_init = get_option('baiduseo_tag');
        if (isset($seo_init['name'])) {
            $post_types = explode(',', $seo_init['name']);
            if (!empty($post_types)) {
                foreach ($post_types as $k => $v) {

                    add_action('publish_' . $v, [$this, 'baiduseo_articlepublish']);
                    add_action('publish_future_' . $v, [$this, 'baiduseo_articlepublish']);
                }
            }
        }
    }
    public function baiduseo_init_session()
    {
        if (!session_id()) {
            ob_start();
            session_start();
            ob_end_flush();
        }
    }
    public function baiduseo_liuliang_log()
    {
        if (isset($_POST['nonce']) && wp_verify_nonce(sanitize_text_field(wp_unslash($_POST['nonce'])), 'baiduseo_front')) {
            
            $userAgent = '';
            if (isset($_SERVER['HTTP_USER_AGENT'])) {
                $userAgent = sanitize_text_field(wp_unslash($_SERVER['HTTP_USER_AGENT']));
                $userAgent = strtolower($userAgent);
            }
            
            if (empty($userAgent)) {
                return;
            }

            $botKeywords = [
                'bot',
                'crawl',
                'spider',
                'slurp',
                'search',
                'fetch',
                'index',
                'googlebot',
                'bingbot',
                'yandexbot',
                'baiduspider',
                'sogou',
                'exabot',
                'msnbot',
                'mj12bot',
                'ahrefs',
                'semrush',
                'duckduckbot',
                'facebot',
                'ia_archiver',
                'python-requests',
                'curl',
                'wget',
                'postmanruntime',
                'httpclient'
            ];
            $isBot = false;
            foreach ($botKeywords as $keyword) {
                if (strpos($userAgent, $keyword) !== false) {
                    $isBot = true;
                    break;
                }
            }
           
            if ($isBot) {
                return;
            }
            global $wpdb;
            $currnetTime = current_time('Y-m-d H:i:s');
            
            $params = [
                'userAgent' => isset($_POST['userAgent']) ? sanitize_text_field(wp_unslash($_POST['userAgent'])) : '',
                
                'ip' => isset($_POST['ip']) ? sanitize_text_field(wp_unslash($_POST['ip'])) : '',
                'currentUrl' => isset($_POST['currentUrl']) ? sanitize_url(wp_unslash($_POST['currentUrl'])) : '',
                'referrer' => isset($_POST['referrer']) ? sanitize_url(wp_unslash($_POST['referrer'])) : '',
                'baiduseo_time' => isset($_POST['baiduseo_time']) ? sanitize_text_field(wp_unslash($_POST['baiduseo_time'])) : '',

                'baiduseo_language' => isset($_POST['baiduseo_language']) ? sanitize_text_field(wp_unslash($_POST['baiduseo_language'])) : '',
                'baiduseo_pla' => isset($_POST['baiduseo_pla']) ? sanitize_text_field(wp_unslash($_POST['baiduseo_pla'])) : '',
                'baiduseo_liulanqi' => isset($_POST['baiduseo_liulanqi']) ? sanitize_text_field(wp_unslash($_POST['baiduseo_liulanqi'])) : '',
                'baiduseo_type' => isset($_POST['baiduseo_type']) ? (int)$_POST['baiduseo_type'] : 0,
                'baiduseo_detail' => isset($_POST['baiduseo_detail']) ? sanitize_text_field(wp_unslash($_POST['baiduseo_detail'])) : '',
                'session'=>isset($_POST['baiduseo_liulan']) ? sanitize_text_field(wp_unslash($_POST['baiduseo_liulan'])) : '',
            ];
            
            $params['session'] = md5(
                $params['userAgent'] .
                    $params['ip'] .
                    $params['session'].
                    $params['currentUrl'] .
                    $params['referrer'] .
                    $params['baiduseo_time']
            );
            
           
            $shibie = md5($params['userAgent'] . $params['baiduseo_pla'] . $params['ip']);
            
            $existing_record = $wpdb->get_row($wpdb->prepare(
                "SELECT id FROM {$wpdb->prefix}baiduseo_liuliang 
                 WHERE session = %s",
                $params['session']
            ), ARRAY_A);
           
            if ($existing_record) {
                $wpdb->update(
                    $wpdb->prefix . 'baiduseo_liuliang',
                    ['updatetime' => $currnetTime],
                    ['id' => $existing_record['id']]
                );
                return;
            }
            
            $now = current_datetime();
            $today_start = $now->format('Y-m-d 00:00:00');
            $tomorrow_start = $now->modify('+1 day')->format('Y-m-d 00:00:00');
            $ip_exists = $wpdb->get_var($wpdb->prepare(
                "SELECT 1 FROM {$wpdb->prefix}baiduseo_liuliang
                 WHERE ip = %s AND time < %s LIMIT 1",
                $params['ip'],
                $today_start
            ));
            $is_new = $ip_exists > 0 ? 1 : 0;
            
            $today_pinci = (int)$wpdb->get_var($wpdb->prepare(
                "SELECT COUNT(*) FROM {$wpdb->prefix}baiduseo_liuliang
                 WHERE shibie = %s AND time >= %s AND time < %s",
                $shibie,
                $today_start,
                $tomorrow_start
            ));
            $status = $today_pinci === 0 ? 1 : 0;
            $pinci = $today_pinci + 1;

            $first_record = $status === 0 ? $wpdb->get_row($wpdb->prepare(
                "SELECT id FROM {$wpdb->prefix}baiduseo_liuliang 
                 WHERE shibie = %s AND time >= %s AND time < %s AND status = 1
                 ORDER BY id ASC LIMIT 1",
                $shibie,
                $today_start,
                $tomorrow_start
            ), ARRAY_A) : null;
           

            $insert_data = [
                'source' => $params['referrer'] ? $params['referrer'] : '隐匿来源',
                'url' => $params['currentUrl'],
                'time' => $currnetTime,
                'ip' => $params['ip'] === 'unknown' ? '' : $params['ip'],
                'shibie' => $shibie,
                'session' => $params['session'],
                'type' => $params['baiduseo_type'],
                'status' => $status,
                'lan' => $params['baiduseo_language'],
                'pla' => $params['baiduseo_pla'],
                'liulanqi' => $params['baiduseo_liulanqi'],
                'is_new' => $is_new,
                'pinci' => $pinci,
                'pid' => $first_record ? $first_record['id'] : 0,
                'baiduseo_detail' => $params['baiduseo_detail']
            ];
            $res = $wpdb->insert($wpdb->prefix . 'baiduseo_liuliang', $insert_data);
            
            if ($first_record) {
                $wpdb->update(
                    $wpdb->prefix . 'baiduseo_liuliang',
                    ['shendu' => $pinci], // 总条数 = 当前pinci（已+1）
                    ['id' => $first_record['id']]
                );
            }
        }
    }
    public function baiduseo_wztkjseo()
    {

        
        $baiduseo_liuliang = get_option('baiduseo_liuliang');

        if (isset($baiduseo_liuliang['open']) && $baiduseo_liuliang['open']) {
            if (isset($_SERVER['HTTP_X_FORWARDED_FOR'])) {
                $baiduseo_ip = sanitize_text_field(wp_unslash($_SERVER['HTTP_X_FORWARDED_FOR']));
            } elseif (isset($_SERVER['REMOTE_ADDR'])) {
                $baiduseo_ip = sanitize_text_field(wp_unslash($_SERVER['REMOTE_ADDR']));
            } else {
                $baiduseo_ip = '';
            }
            $baiduseo_time = time();
            if (!isset($_SESSION['baiduseo_liulan'])) {
                $_SESSION['baiduseo_liulan'] = md5($baiduseo_ip . wp_rand(1000000, 999999));
            }

?>
            <script>
                function baiduseo_getBrowserType() {
                    const ua = (navigator.userAgent || "").toLowerCase();


                    // 一、爬虫检测


                    const botKeywords = [
                        'bot', 'crawl', 'spider', 'slurp', 'search', 'fetch', 'index',
                        'googlebot', 'bingbot', 'yandexbot', 'baiduspider', 'sogou', 'exabot',
                        'duckduckbot', 'facebot', 'ia_archiver', 'semrush', 'ahrefsbot',
                        'python-requests', 'curl', 'wget', 'postmanruntime', 'httpclient'
                    ];

                    let isBot = false;
                    if (!ua || ua.trim() === "") {
                        isBot = true; // UA为空
                    } else {
                        isBot = botKeywords.some(keyword => ua.includes(keyword));
                    }

                    // 如果是爬虫访问，直接返回结果
                    if (isBot) {
                        return
                    }

                    // 二、浏览器识别逻辑
                    let browser = 'Other';
                    let version = '';

                    // Opera
                    if (ua.includes('opera') || ua.includes('opr/')) {
                        browser = 'Opera';
                    }
                    // IE系列
                    else if (ua.includes('trident') && ua.includes('rv:11.0')) {
                        browser = 'IE11';
                    } else if (ua.includes('compatible') && ua.includes('msie') && !ua.includes('opera')) {
                        const match = ua.match(/msie (\d+\.\d+)/);
                        if (match) {
                            const ver = parseFloat(match[1]);
                            if (ver === 7) browser = 'IE7';
                            else if (ver === 8) browser = 'IE8';
                            else if (ver === 9) browser = 'IE9';
                            else if (ver === 10) browser = 'IE10';
                            else browser = 'IE';
                            version = ver;
                        }
                    }
                    // Edge（新版/旧版）
                    else if (ua.includes('edg/') || ua.includes('edge/')) {
                        browser = 'Edge';
                    }
                    // Firefox
                    else if (ua.includes('firefox')) {
                        browser = 'Firefox';
                    }
                    // UC 浏览器
                    else if (ua.includes('ubrowser')) {
                        browser = 'UC';
                    }
                    // QQ 浏览器
                    else if (ua.includes('qqbrowser')) {
                        browser = 'QQ';
                    }
                    // Safari（排除 Chrome/Edge/Opera）
                    else if (ua.includes('safari') && !ua.includes('chrome') && !ua.includes('edg') && !ua.includes('opr')) {
                        browser = 'Safari';
                    }
                    // Chrome（排除 Edge/Opera/UC）
                    else if (ua.includes('chrome') && !ua.includes('edg') && !ua.includes('opr') && !ua.includes('ubrowser')) {
                        browser = 'Chrome';
                    }

                    // -------------------------
                    // 三、返回结果
                    // -------------------------
                    return {
                        browser,
                        version,
                        isBot: false
                    };
                }

window.BaiduSeo = window.BaiduSeo || {};

(function(ns) {
    /* 配置常量 */
    var STORAGE_KEY = 'baiduseo_traffic_source';
    var EXPIRY_DAYS = 30;

    /* 核心逻辑 */
    ns.detectTrafficSource = function() {
        var siteDomain = window.location.hostname;
        var ref = document.referrer || '';
        var params = new URLSearchParams(window.location.search);
        var now = Date.now();

        var adParams = ['utm_medium', 'utm_source', 'utm_campaign', 'gclid', 'fbclid', 'ttclid', 'msclkid'];
        var searchEngines = ['google.', 'bing.', 'yahoo.', 'baidu.', 'sogou.', 'so.com', 'duckduckgo.', 'yandex.', 'sm.cn', 'ecosia.'];
        var aiSources = ['chatgpt.com', 'chat.openai.com', 'openai.com', 'perplexity.ai', 'pplx.ai', 'claude.ai', 'poe.com', 'you.com', 'gemini.google.com', 'bard.google.com', 'copilot.microsoft.com', 'bing.com/chat', 'metaso.cn', 'kimi.moonshot.cn', 'kimi.com', 'doubao.com', 'link.wttur.cn', 'yuanbao.tencent.com', 'ima.qq.com', 'tongyi.aliyun.com', 'qianwen.aliyun.com', 'yiyan.baidu.com', 'chat.baidu.com', 'deepseek.com', 'deepseek.ai', 'chatglm.cn', 'zhipuai.cn', 'coze.cn', 'grok.com', 'x.ai'];
        var traffic = { type: 'direct', referrer: null, detail: '直接访问', timestamp: now };
        var baiduseoSource = (params.get('baiduseo_source') || '').toLowerCase();

        if (baiduseoSource === 'ai') {
            traffic = { type: 'ai', referrer: ref || null, detail: 'AI来源', timestamp: now };
        }

        /* 检测广告 */
        if (traffic.type === 'direct') {
            for (var i = 0; i < adParams.length; i++) {
                if (params.has(adParams[i])) {
                    traffic = { type: 'paid', referrer: ref || null, detail: '付费访问', timestamp: now };
                    break;
                }
            }
        }

        /* 检测 AI 来源 */
        if (traffic.type === 'direct') {
            if (ref) {
                var aiRefLower = ref.toLowerCase();
                for (var aiIndex = 0; aiIndex < aiSources.length; aiIndex++) {
                    if (aiRefLower.indexOf(aiSources[aiIndex]) !== -1) {
                        traffic = { type: 'ai', referrer: ref, detail: 'AI来源', timestamp: now };
                        break;
                    }
                }
            }
        }

        /* 检测搜索 */
        if (traffic.type === 'direct' && ref) {
            var refLower = ref.toLowerCase();
            for (var j = 0; j < searchEngines.length; j++) {
                if (refLower.indexOf(searchEngines[j]) !== -1 || refLower.indexOf('/search?') !== -1) {
                    traffic = { type: 'organic', referrer: ref, detail: '自然流量', timestamp: now };
                    break;
                }
            }
        }

        /* 检测外链 */
        if (traffic.type === 'direct' && ref && ref.indexOf(siteDomain) === -1) {
            traffic = { type: 'referral', referrer: ref, detail: '外部链接', timestamp: now };
        }

        if (traffic.type === 'direct') {
            var saved = localStorage.getItem(STORAGE_KEY);
            if (saved) {
                try {
                    var parsed = JSON.parse(saved);
                    if (parsed && parsed.type && parsed.timestamp) {
                        var ageDays = (now - parsed.timestamp) / (86400000);
                        if (ageDays < EXPIRY_DAYS) {
                            return parsed;
                        } else {
                            localStorage.removeItem(STORAGE_KEY);
                        }
                    }
                } catch (e) {
                    localStorage.removeItem(STORAGE_KEY);
                }
            }
        }

        try { localStorage.setItem(STORAGE_KEY, JSON.stringify(traffic)); } catch (e) {}
        return traffic;
    };

    ns.baiduseo_sendRequest = function() {
        /* 安全地获取 PHP 变量，如果变量不存在则返回空字符串 */
        var baiduseo_ip = <?php echo json_encode(isset($baiduseo_ip) ? $baiduseo_ip : ''); ?>;
        var baiduseo_nonce = <?php echo json_encode(function_exists('wp_create_nonce') ? wp_create_nonce('baiduseo_front') : ''); ?>;
        var baiduseo_time = <?php echo json_encode(isset($baiduseo_time) ? $baiduseo_time : ''); ?>;
        
        /* 复杂的 Session 获取逻辑，增加防御 */
        var baiduseo_session = <?php 
            $safe_session = '';
            if (isset($_SESSION['baiduseo_liulan'])) {
                $safe_session = sanitize_text_field(wp_unslash($_SESSION['baiduseo_liulan']));
            }
            echo json_encode($safe_session); 
        ?>;

        var baiduseo_action = 'baiduseo_liuliang_log';
        var baiduseo_userAgent = navigator.userAgent;
        var baiduseo_language = navigator.language || navigator.userLanguage || '';
        var trafficData = ns.detectTrafficSource();
        var browserInfo = baiduseo_getBrowserType();
        var baiduseo_liulanqi = (browserInfo && browserInfo.browser) ? browserInfo.browser : '';
        var baiduseo_type = /mobile/i.test(baiduseo_userAgent) ? 2 : 1;
        var baiduseo_pla = (function() {
            var userAgent = navigator.userAgent;
            if (userAgent.indexOf("Windows NT 10.0") !== -1) return "Windows 10";
            if (userAgent.indexOf("Windows NT 6.2") !== -1) return "Windows 8";
            if (userAgent.indexOf("Windows NT 6.1") !== -1) return "Windows 7";
            if (userAgent.indexOf("Windows NT 6.0") !== -1) return "Windows Vista";
            if (userAgent.indexOf("Windows NT 5.1") !== -1) return "Windows XP";
            if (userAgent.indexOf("Windows NT 5.0") !== -1) return "Windows 2000";
            if (userAgent.indexOf("Mac") !== -1) return "Mac/iOS";
            if (userAgent.indexOf("X11") !== -1) return "UNIX";
            if (userAgent.indexOf("Linux") !== -1) return "Linux";
            return "Other";
        })();
        
        var requestData = [
            'ip=' + encodeURIComponent(baiduseo_ip),
            'userAgent=' + encodeURIComponent(baiduseo_userAgent),
            'referrer=' + encodeURIComponent(trafficData.referrer || ""),
            'currentUrl=' + encodeURIComponent(window.location.href),
            'nonce=' + encodeURIComponent(baiduseo_nonce),
            'action=' + encodeURIComponent(baiduseo_action),
            'baiduseo_time=' + encodeURIComponent(baiduseo_time),
            'session=' + encodeURIComponent(baiduseo_session),
            'baiduseo_liulan=' + encodeURIComponent(baiduseo_session),
            'baiduseo_language=' + encodeURIComponent(baiduseo_language),
            'baiduseo_pla=' + encodeURIComponent(baiduseo_pla),
            'baiduseo_liulanqi=' + encodeURIComponent(baiduseo_liulanqi),
            'baiduseo_type=' + encodeURIComponent(baiduseo_type),
            'baiduseo_detail=' + encodeURIComponent(trafficData.detail)
        ].join('&');

        var xhr = new XMLHttpRequest();
        xhr.open('POST', '<?php echo esc_url(admin_url("admin-ajax.php")); ?>', true);
        xhr.setRequestHeader('Content-Type', 'application/x-www-form-urlencoded');
        xhr.send(requestData);
    };

    /* 获取定时时间，默认为 6000 毫秒 */
    var requestInterval = <?php 
        $interval = 6000;
        if (isset($baiduseo_liuliang) && is_array($baiduseo_liuliang) && isset($baiduseo_liuliang['pinci'])) {
            $val = intval($baiduseo_liuliang['pinci']);
            if ($val > 0) $interval = $val * 1000;
        }
        echo json_encode($interval); 
    ?>;

    /* 执行发送 */
    ns.baiduseo_sendRequest();
    if (requestInterval > 0) {
        ns.requestTimer = setInterval(ns.baiduseo_sendRequest, requestInterval);
        window.addEventListener('beforeunload', function() {
            clearInterval(ns.requestTimer);
        });
    }

})(window.BaiduSeo);
            </script>
<?php
        }
    }
    public function baiduseo_yuanchuang_column($columns)
    {
        $baiduseo_youhua = get_option('baiduseo_youhua');
        if (!isset($baiduseo_youhua['listbtn']) || !$baiduseo_youhua['listbtn']) {
            // if(1){
            $columns['yuanchuang'] = 'seo合集';
            // $columns['gaixie'] = '智能改写';
            // $columns['kuaisu'] = '快速推送';
            echo "
            <style>
                .wzt_mask {
                    position: fixed;
                    width: 100%;
                    height: 100%;
                    top: 50%;
                    left: 50%;
                    transform: translate(-50%, -50%);
                    overflow: hidden;
                    background-color: rgba(0, 0, 0, 0.8);
                    z-index: 9999;
                    opacity: 0.7;
                }
                .wzt_loading{
                    width: 80px;
                    height: 40px;
                    position: absolute;
                    top: 50%;
                    left: 50%;
                    transform: translate(-50%, -50%);
                }
                .wzt_loading span{
                    display: inline-block;
                    width: 8px;
                    height: 100%;
                    border-radius: 4px;
                    background: #99CCFF;
                    -webkit-animation: load 1s ease infinite;
                    animation: load 1s ease infinite;
                }
                @-webkit-keyframes load{
                    0%,100%{
                        height: 40px;
                        background: #99CCFF;
                    }
                    50%{
                        height: 70px;
                        margin: -15px 0;
                        background: #0099FF;
                    }
                }
                .wzt_loading span:nth-child(2){
                    -webkit-animation-delay:0.2s;
                    animation-delay:0.2s;
                }
                .wzt_loading span:nth-child(3){
                    -webkit-animation-delay:0.4s;
                    animation-delay:0.4s;
                }
                .wzt_loading span:nth-child(4){
                    -webkit-animation-delay:0.6s;
                    animation-delay:0.6s;
                }
                .wzt_loading span:nth-child(5){
                    -webkit-animation-delay:0.8s;
                    animation-delay:0.8s;
                }
            </style>
            
            
            <script>
                jQuery(document).ready(function($){
                    function popupInformation(msg) {
                        $('body').append(`<div class='wzt_popupInfo' 
                            style='position: fixed;
                            top: 50%;
                            left: 50%;
                            transform: translate(-50%, -50%);
                            padding: 10px 20px;
                            color: #FFF;
                            background-color: rgba(0, 0, 0, .4);
                            border-radius: 5px;
                            z-index: 10000;'><span>`+ msg +`</span></div>`
                        );
                            
                        setTimeout(() => {
                            $('.wzt_popupInfo').remove();
                        }, 3000);
                    }
                
                    $('.baiduseo_yuanchuangwzt').click(function() {
                        $('body').append(`
                        <!-- 加载遮罩层 -->
                        <div class='wzt_mask'>
                            <div class='wzt_loading'>
                                <span></span>
                                <span></span>
                                <span></span>
                                <span></span>
                                <span></span>
                            </div>
                        </div>
                        `)
                        var id = $(this).attr('data-id');
                        $.ajax({
                            url: '" . esc_url(admin_url('admin-ajax.php')) . "',
                            data: {
                                \"id\": id ,\"nonce\":\"" . esc_attr(wp_create_nonce('baiduseo')) . "\",\"action\":\"baiduseo_yuanchuang\"
                            },
                            type: 'post',
                            dataType: 'json',
                            success: function(res) {
                                if(res.msg!='0'){
                                    popupInformation('提交成功，请等待处理');
                                    location.reload();
                                }else{
                                    if(res.data){
                                        popupInformation(res.data);
                                        $('.wzt_mask').remove()
                                    }else{
                                        popupInformation('提交失败,失败的原因可能为：1.网络波动，请刷新后重试。2.远端服务器压力过大，请稍后重试。'); 
                                        $('.wzt_mask').remove()
                                    }
                                }
                            }
                        })
                        return false;
                    })
                    $('.kuaisuwzt').click(function() {
                        $('body').append(`
                        <!-- 加载遮罩层 -->
                        <div class='wzt_mask'>
                            <div class='wzt_loading'>
                                <span></span>
                                <span></span>
                                <span></span>
                                <span></span>
                                <span></span>
                            </div>
                        </div>
                        
                        `)
                        var id = $(this).attr('data-id');
                        $.ajax({
                            url: '" . esc_url(admin_url('admin-ajax.php')) . "',
                            data: {
                                \"id\": id ,\"nonce\":\"" . esc_attr(wp_create_nonce('baiduseo_kuaisu')) . "\",\"action\":\"baiduseo_kuaisu\"
                            },
                            type: 'post',
                            dataType: 'json',
                            success: function(res) {
                                if(res.msg!='0'){
                                    $('.wzt_mask').remove()
                                    popupInformation('提交成功');
                                    location.reload();
                                }else{
                                    popupInformation('提交失败,失败原因可能为：1.可能你的网站没有快速推送的权限。2.你的快速推送配额不足。3.站长信息填写的api链接不正确。');
                                    $('.wzt_mask').remove()
                                }
                            }
                        })
                        return false;
                    });
                    
                    $('.baiduseo_gaixiewzt').click(function() {
                        $('body').append(`
                        <!-- 加载遮罩层 -->
                        <div class='wzt_mask'>
                            <div class='wzt_loading'>
                                <span></span>
                                <span></span>
                                <span></span>
                                <span></span>
                                <span></span>
                            </div>
                        </div>
                        
                        `)
                        var id = $(this).attr('data-id');
                        $.ajax({
                            url: '" . esc_url(admin_url('admin-ajax.php')) . "',
                            data: {
                                \"id\": id ,\"nonce\":\"" . esc_attr(wp_create_nonce('baiduseo')) . "\",\"action\":\"baiduseo_gaixie\"
                            },
                            type: 'post',
                            dataType: 'json',
                            success: function(res) {
                               
                                if(res.msg=='1'){
                                    $('.wzt_mask').remove()
                                    popupInformation('提交成功');
                                    location.reload();
                                }else if(res.msg=='2'){
                                     $('.wzt_mask').remove();
                                    popupInformation('通道维护中，请等待更新');
                                }else{
                                    $('.wzt_mask').remove()
                                    popupInformation('提交失败,积分不足');
                                }
                            }
                        })
                        return false;
                    });
                    $('.putongwzt').click(function(){
                        $('body').append(`
                        <!-- 加载遮罩层 -->
                        <div class='wzt_mask'>
                            <div class='wzt_loading'>
                                <span></span>
                                <span></span>
                                <span></span>
                                <span></span>
                                <span></span>
                            </div>
                        </div>`)
                         var id = $(this).attr('data-id');
                        $.ajax({
                            url: '" . esc_url(admin_url('admin-ajax.php')) . "',
                            data: {
                                \"id\": id ,\"nonce\":\"" . esc_attr(wp_create_nonce('baiduseo')) . "\",\"action\":\"baiduseo_ptts\"
                            },
                            type: 'post',
                            dataType: 'json',
                            success: function(res) {
                                if(res.msg!='0'){
                                    $('.wzt_mask').remove()
                                    let remind = '提交成功';
                                    popupInformation(remind);
                                    location.reload();
                                }else{
                                    $('.wzt_mask').remove()
                                    popupInformation(res.data);
                                }
                            }
                        })
                        return false;
                    })
                })
            </script>";
        }
        return $columns;
    }
    public static function baiduseo_dssdd($value)
    {
       
        $url = baiduseo_common::baiduseo_url(0);
        $log = baiduseo_kp::baiduseo_wzt_log();
        if($log){
            $type = 1;
            $arr = [
                md5($url),
                md5($log),
                md5($type),
                md5($url . $log),
                md5($url . $type),
                md5($log . $url),
                md5($log . $type),
                md5($type . $url),
                md5($type . $log),
                md5($url . $log . $type),
                md5($url . $type . $log),
                md5($log . $url . $type),
                md5($log . $type . $url),
                md5($type . $url . $log),
                md5($type . $log . $url),
            ];
            return $arr;
        }else{
            return 0;
        }
    }
    public function baiduseo_yuanchuang_column_content($column_name, $post_id)
    {
        if (current_user_can('manage_options')) {
            $post_extend = get_post_meta($post_id, 'baiduseo', true);
            if ($column_name == 'yuanchuang') {
                if (isset($post_extend['status']) && $post_extend['status'] == 2) {
                    echo '检测中...<br />';
                } elseif (isset($post_extend['status']) && $post_extend['status'] == 1) {
                    if (isset($post_extend['hyc']) && $post_extend['hyc']) {
                        if ($post_extend['hyc'] == '102') {
                            echo '无效内容';
                        } elseif ($post_extend['hyc'] == '101') {
                            echo '无效内容';
                        } else {
                            echo '原创率：' . esc_attr($post_extend['hyc']) . '% <br/>';
                        }
                    } else {
                        if ($post_extend['yc'] == '102') {
                            echo '无效内容';
                        } elseif ($post_extend['yc'] == '101') {
                            echo '无效内容';
                        } else {
                            echo '原创率：' . esc_attr($post_extend['yc']) . '% <br />';
                        }
                    }
                } elseif (isset($post_extend['status']) && $post_extend['status'] == 3) {
                    if (isset($post_extend['yc'])) {
                        if ($post_extend['yc'] == '102') {
                            echo '无效内容';
                        } elseif ($post_extend['yc'] == '101') {
                            echo '无效内容';
                        } else {
                            echo '原创率：' . esc_attr($post_extend['yc']) . '% <br />';
                        }
                    } else {
                        echo '检测中...<br />';
                    }
                } else {
                    echo "
                    <style>
                        .baiduseo_yuanchuangwzt {
                            padding:0px 8px;
                            display: block;
                            margin: 5px 0;
                        }
                    </style>
                    <button class='baiduseo_yuanchuangwzt' data-id=" . (int)$post_id . " type='button'>原创检测</button>
                    ";
                }

                if (isset($post_extend['status']) && $post_extend['status'] == 3) {
                    echo '智能改写中...<br />';
                } elseif (isset($post_extend['yc']) && $post_extend['yc'] && (!isset($post_extend['hyc']) || !$post_extend['hyc'])) {
                    echo "<style>
                        .baiduseo_gaixiewzt {
                            padding:0px 8px;
                            display: block;
                            margin: 5px 0;
                        }
                    </style>
                    <button class='baiduseo_gaixiewzt' data-id=" . esc_attr($post_id) . " type='button'>智能改写</button>
                    ";
                } else {

                    if (isset($post_extend['hyc']) && $post_extend['hyc']) {
                        echo '改写后：' . esc_attr($post_extend['yc']) . '%';
                    } else {
                        echo "<style>
                        .baiduseo_gaixiewzt {
                            padding:0px 8px;
                            display: block;
                        }
                        </style>
                        <button class='baiduseo_gaixiewzt' data-id=" . (int)$post_id . " type='button'>智能改写</button>
                    ";
                    }
                }
                $link = get_permalink($post_id);
                global $wpdb;
                // $post1 = $wpdb->get_results($wpdb->prepare("SELECT * FROM ".$wpdb->prefix ."baiduseo_zz  where type=2 and link=%s order by id desc ",$link),ARRAY_A);
                // if(!empty($post1)){
                //     echo '已推送';
                // }else{
                //     echo "<style>
                //     .kuaisuwzt,
                //     .putongwzt {
                //         display: block;
                //         padding:0px 8px;
                //         margin: 5px 0;
                //     }
                // </style><button class='kuaisuwzt' data-id=".(int)$post_id." type='button'>快速推送</button>";
                // }
                echo '<button class="putongwzt" data-id="' . (int)$post_id . '" type="button">一键推送</button>';
            }
        }
    }
    public function baiduseo_get_shortcode($atts, $content = null)
    {

        return  baiduseo_seo::baiduseo_friends_hh(md5(baiduseo_common::baiduseo_url(0)));
    }
    public function baiduseo_mainpage()
    {

        $baiduseo_zz = get_option('baiduseo_zz');
        if (isset($baiduseo_zz['toutiao_key']) && $baiduseo_zz['toutiao_key'] &&  isset($baiduseo_zz['pingtai']) && is_string($baiduseo_zz['pingtai'])  && strpos($baiduseo_zz['pingtai'], '3') !== false) {
            echo '<script>
                  /*seo合集头条推送*/
                (function(){
                var el = document.createElement("script");
                el.src = "https://sf1-scmcdn-tos.pstatp.com/goofy/ttzz/push.js?' . esc_attr($baiduseo_zz['toutiao_key']) . '";
                el.id = "ttzz";
                var s = document.getElementsByTagName("script")[0];
                s.parentNode.insertBefore(el, s);
                })(window)
                </script>';
        }
        if (apply_filters('baiduseo_custom_geo_owns_output', false)) {
            if (is_single()) add_action('the_content', [$this, 'BaiduSEO_addlink']);
            return;
        }
        if (!isset($_SERVER['REQUEST_URI'])) {
            $_SERVER['REQUEST_URI'] = '';
        }
        $shouye = sanitize_text_field(wp_unslash($_SERVER['REQUEST_URI']));
        if ($shouye == '/' || $shouye == '') {

            if (is_front_page() && is_home()) {
                $seo = get_option('seo_init');
                if ($seo) {
                    if (isset($seo['keywords']) && $seo['keywords']) {
                        echo '<meta name="keywords" content="' . esc_attr($seo['keywords']) . '">' . "\n\r";
                    }
                    if (isset($seo['description']) && $seo['description']) {
                        echo '<meta name="description" content="' . esc_attr($seo['description']) . '">' . "\n\r";
                    }
                }
            } elseif (is_front_page()) {
                $seo = get_option('seo_init');
                if ($seo) {
                    if (isset($seo['keywords']) && $seo['keywords']) {
                        echo '<meta name="keywords" content="' . esc_attr($seo['keywords']) . '">' . "\n\r";
                    }
                    if (isset($seo['description']) && $seo['description']) {
                        echo '<meta name="description" content="' . esc_attr($seo['description']) . '">' . "\n\r";
                    }
                }
            } elseif (is_home()) {
                $seo = get_option('seo_init');
                if ($seo) {
                    if (isset($seo['keywords']) && $seo['keywords']) {
                        echo '<meta name="keywords" content="' . esc_attr($seo['keywords']) . '">' . "\n\r";
                    }
                    if (isset($seo['description']) && $seo['description']) {
                        echo '<meta name="description" content="' . esc_attr($seo['description']) . '">' . "\n\r";
                    }
                }
            }
        }
        if (is_category()) {
            $cate = get_the_category();

            if (isset($cate[0]->cat_ID)) {
                $seo = get_option('baiduseo_cate_' . $cate[0]->cat_ID);

                if (!empty($seo)) {
                    if (isset($seo['keywords']) && $seo['keywords']) {

                        echo sprintf('<meta name="keywords" content="%s" />' . "\n", esc_attr($seo['keywords']));
                    }
                    if (isset($seo['description']) && $seo['description']) {
                        echo sprintf('<meta name="description" content="%s" />' . "\n", esc_attr($seo['description']));
                    }
                }
            }
        } elseif (is_single()) {
            add_action('the_content', [$this, 'BaiduSEO_addlink']);
        } elseif (is_page()) {


            global $post;

            $baiduseo_page = get_post_meta($post->ID, 'baiduseo_page', true);
            if (isset($baiduseo_page['keywords']) && $baiduseo_page['keywords']) {

                echo sprintf('<meta name="keywords" content="%s" />' . "\n", esc_attr($baiduseo_page['keywords']));
            }
            if (isset($baiduseo_page['description']) && $baiduseo_page['description']) {
                echo sprintf('<meta name="description" content="%s" />' . "\n", esc_attr($baiduseo_page['description']));
            }
        }
        $this->baiduseo_geo_output();
    }
    public function baiduseo_geo_article_actions($actions, $article)
    {
        if ($article->post_type !== 'post' || in_array($article->post_status, ['trash', 'auto-draft'], true) || !current_user_can('manage_options') || !current_user_can('edit_post', $article->ID)) return $actions;
        $url = admin_url('admin.php?page=baiduseo') . '#/geo-optimization?geoArticle=' . (int) $article->ID;
        $actions['baiduseo_geo'] = '<a href="' . esc_url($url) . '">设置 GEO</a>';
        return $actions;
    }

    public static function baiduseo_geo_article_image_fallback()
    {
        $common = self::baiduseo_geo_common_config();
        return $common['form']['companyImage'] !== '' ? $common['form']['companyImage'] : plugins_url('images/default-article.png', BAIDUSEO_FILE);
    }
    public static function baiduseo_geo_default_article_image($form = [])
    {
        $template = get_option('baiduseo_geo_posts', []);
        $candidates = [$form['defaultArticleImage'] ?? '', $template['form']['defaultArticleImage'] ?? '', self::baiduseo_geo_article_image_fallback()];
        foreach ($candidates as $candidate) {
            if (!is_string($candidate) || trim($candidate) === '') continue;
            $url = esc_url_raw($candidate, ['http', 'https']);
            $parts = wp_parse_url($url);
            if ($parts && !empty($parts['host']) && in_array($parts['scheme'] ?? '', ['http', 'https'], true)) return $url;
        }
        return '';
    }
    public static function baiduseo_geo_article_config($config, $article = false)
    {
        $config = is_array($config) ? $config : [];
        $form = isset($config['form']) && is_array($config['form']) ? $config['form'] : [];
        $sources = isset($config['schemaSource']) && is_array($config['schemaSource']) ? $config['schemaSource'] : [];
        $previous_image = isset($form['shareImage']) && is_string($form['shareImage']) ? trim($form['shareImage']) : '';
        $previous_default = isset($form['defaultArticleImageResolved']) && is_string($form['defaultArticleImageResolved']) ? $form['defaultArticleImageResolved'] : '';
        if ($article) unset($form['defaultArticleImage']);
        if (($sources['image'] ?? '') === 'manual' && $previous_image === '') $sources['image'] = 'auto';
        if ($article && !isset($sources['keywords']) && !empty($form['seoKeywords'])) $sources['keywords'] = 'manual';
        if(!$article){
            foreach(['title','url','desc','image','author','published','modified','keywords'] as $key) $sources[$key] = 'auto';
            foreach(['shareImageId','ogImage','ogImageId','twitterImage','twitterImageId'] as $field) $form[$field] = '';
            $config['schemaSource'] = $sources;
        }
        $image = $article ? (new baiduseo_custom_geo())->record_image($article) : '';
        if ($article && $image === '') $image = self::baiduseo_geo_default_article_image($form);
        $seo = $article ? get_post_meta($article->ID, 'baiduseo_page', true) : [];
        $seo = is_array($seo) ? $seo : [];
        $description = $article ? wp_strip_all_tags($article->post_excerpt) : '';
        if ($article && trim($description) === '') $description = wp_html_excerpt(wp_strip_all_tags(strip_shortcodes($article->post_content)), 160, '…');
        $values = [
            'seoTitle' => !empty($seo['title']) ? wp_strip_all_tags($seo['title']) : ($article ? get_post_field('post_title', $article->ID, 'raw') : ''),
            'pageUrl' => $article ? get_permalink($article->ID) : '',
            'seoDesc' => !empty($seo['description']) ? wp_strip_all_tags($seo['description']) : $description,
            'seoKeywords' => !empty($seo['keywords']) ? wp_strip_all_tags($seo['keywords']) : '',
            'shareImage' => $image ? $image : '',
            'author' => $article ? get_the_author_meta('display_name', $article->post_author) : '',
            'published' => $article ? get_the_date('c', $article->ID) : '',
            'modified' => $article ? get_the_modified_date('c', $article->ID) : '',
        ];
        if ($article) $values = array_merge($values, (array) apply_filters('baiduseo_geo_article_source', $values, $article));
        // Author links are opt-in: discard legacy automatically generated archive URLs.
        $author_url = isset($sources['authorUrl']) && $sources['authorUrl'] === 'manual' && isset($form['authorUrl']) && is_string($form['authorUrl']) ? esc_url_raw($form['authorUrl'], ['http', 'https']) : '';
        $author_url_parts = wp_parse_url($author_url);
        $form['authorUrl'] = $author_url_parts && !empty($author_url_parts['host']) && in_array($author_url_parts['scheme'] ?? '', ['http', 'https'], true) ? $author_url : '';
        $sources['authorUrl'] = isset($sources['authorUrl']) && $sources['authorUrl'] === 'none' ? 'none' : 'manual';
        $config['schemaSource'] = $sources;
        foreach(['title'=>'seoTitle','url'=>'pageUrl','desc'=>'seoDesc','image'=>'shareImage','author'=>'author','published'=>'published','modified'=>'modified','keywords'=>'seoKeywords'] as $key=>$field){
            $source = isset($sources[$key]) ? $sources[$key] : 'auto';
            if($source !== 'manual') $form[$field] = $source === 'none' ? '' : $values[$field];
        }
        if(!isset($sources['image']) || $sources['image'] !== 'manual') $form['shareImageId'] = '';
        foreach (['ogImage', 'twitterImage'] as $key) {
            $mode_key = $key . 'Mode';
            $saved_image = isset($form[$key]) && is_string($form[$key]) ? trim($form[$key]) : '';
            $mode = $form[$mode_key] ?? '';
            if (!in_array($mode, ['auto', 'manual', 'none'], true)) {
                // Media IDs identify explicit selections in configs saved before modes existed.
                $mode = !empty($form[$key . 'Id']) || ($saved_image !== '' && $saved_image !== $previous_image && $saved_image !== $previous_default) ? 'manual' : 'auto';
            }
            if (!$article) $mode = 'auto';
            $form[$mode_key] = $mode;
            if ($mode !== 'manual' || $saved_image === '') {
                $form[$key] = $mode === 'none' ? '' : ($form['shareImage'] ?? '');
                $form[$key . 'Id'] = '';
                if ($mode === 'manual') $form[$mode_key] = 'auto';
            }
        }
        $config['form'] = array_merge(['pageType'=>'article','schemaType'=>'Article'], $form);
        $config['form']['defaultArticleImageResolved'] = self::baiduseo_geo_default_article_image($form);
        $config['form']['defaultArticleImageFallback'] = self::baiduseo_geo_article_image_fallback();
        $config['form']['articleImageAuto'] = $article ? $values['shareImage'] : '';
        return $config;
    }
    public static function baiduseo_geo_common_fields()
    {
        return ['wechat','weibo','zhihu','bili','xurl','linkedin','facebook','youtube','companyName','companyAddress','companyImage','postalCode','addressLocality','phone','email','soVerify','sogouVerify','shenmaVerify'];
    }
    public static function baiduseo_geo_organization_fields()
    {
        return ['companyName','companyAddress','companyImage','postalCode','addressLocality','phone','email'];
    }
    public static function baiduseo_geo_resolve_organization($form)
    {
        $common = self::baiduseo_geo_common_config();
        $organization = array_intersect_key($common['form'], array_flip(self::baiduseo_geo_organization_fields()));
        return array_merge(is_array($form) ? $form : [], $organization);
    }
    public static function baiduseo_geo_common_config($config = null)
    {
        if ($config === null) $config = get_option('baiduseo_geo_common');
        $config = is_array($config) ? $config : [];
        $form = isset($config['form']) && is_array($config['form']) ? $config['form'] : [];
        $switches = isset($config['switchState']) && is_array($config['switchState']) ? $config['switchState'] : [];
        $result = ['form'=>[], 'switchState'=>[]];
        foreach (self::baiduseo_geo_common_fields() as $key) {
            $result['form'][$key] = isset($form[$key]) && is_string($form[$key]) ? sanitize_text_field($form[$key]) : '';
        }
        $result['form']['companyImage'] = self::baiduseo_geo_company_image($result['form']);
        foreach (['socialMaster','og','twitter','cn','verify','schema'] as $key) {
            $result['switchState'][$key] = array_key_exists($key, $switches) ? (int)!empty($switches[$key]) : 1;
        }
        return $result;
    }
    public static function baiduseo_geo_company_image($form)
    {
        $value = isset($form['companyImage']) && is_string($form['companyImage']) ? esc_url_raw($form['companyImage'], ['http', 'https']) : '';
        $parts = wp_parse_url($value);
        return $parts && !empty($parts['host']) && in_array($parts['scheme'] ?? '', ['http', 'https'], true) ? $value : '';
    }
    public static function baiduseo_geo_uses_common($config)
    {
        return true;
    }
    public static function baiduseo_geo_resolve_common($config, $uses_common = null)
    {
        $config = is_array($config) ? $config : [];
        $common = self::baiduseo_geo_common_config();
        $form = isset($config['form']) && is_array($config['form']) ? $config['form'] : [];
        $config['form'] = array_merge($form, $common['form']);
        $config['switchState'] = $common['switchState'];
        $config['useCommon'] = true;
        return $config;
    }
    public static function baiduseo_geo_restore_common($config)
    {
        $config = is_array($config) ? $config : [];
        unset($config['switchState']);
        if (isset($config['form']) && is_array($config['form'])) {
            foreach (self::baiduseo_geo_common_fields() as $key) unset($config['form'][$key]);
        }
        $config['useCommon'] = true;
        return $config;
    }
    private function baiduseo_geo_target_config($config)
    {
        $common = get_option('baiduseo_geo_common');
        if ((!is_array($config) || !$config) && (!is_array($common) || !$common)) return [];
        $uses_common = self::baiduseo_geo_uses_common($config);
        $config = is_array($config) ? $config : [];
        $form = isset($config['form']) && is_array($config['form']) ? $config['form'] : [];
        $source = $this->baiduseo_geo_source_form();
        if (!$source) return [];
        $config['form'] = array_merge($source, $form);
        return self::baiduseo_geo_resolve_common($config, $uses_common);
    }
    private function baiduseo_geo_current_config()
    {
        if (apply_filters('baiduseo_custom_geo_owns_geo', false)) return [];
        if (is_front_page() || is_home()) {
            return $this->baiduseo_geo_target_config(get_option('baiduseo_geo_home'));
        }
        if (is_category()) {
            $term_id = get_queried_object_id();
            return $term_id ? $this->baiduseo_geo_target_config(get_option('baiduseo_geo_cate_' . $term_id)) : [];
        }
        if (is_singular('post')) {
            $article = get_post(get_queried_object_id());
            if (!$article || $article->post_status !== 'publish' || $article->post_password !== '') return [];
            $config = get_post_meta($article->ID, 'baiduseo_geo_post', true);
            if(!is_array($config) || !$config){
                $defaults = get_option('baiduseo_geo_posts');
                if (!is_array($defaults) || empty($defaults['autoEnabled'])) return [];
                $config = is_array($defaults) && $defaults ? self::baiduseo_geo_article_config($defaults) : [];
                $config = self::baiduseo_geo_resolve_common($config, self::baiduseo_geo_uses_common($defaults));
                if ((!is_array($defaults) || !$defaults) && !get_option('baiduseo_geo_common')) return [];
            }
            return self::baiduseo_geo_article_config(self::baiduseo_geo_resolve_common($config), $article);
        }
        if (is_page()) {
            global $post;
            return isset($post->ID) ? $this->baiduseo_geo_target_config(get_post_meta($post->ID, 'baiduseo_geo_page', true)) : [];
        }
        return [];
    }
    private function baiduseo_geo_source_form()
    {
        if (is_front_page() || is_home()) {
            $seo = get_option('seo_init');
            $front_page_id = (int)get_option('page_on_front');
            $title = get_bloginfo('name');
            $image = '';
            $author = '';
            $published = '';
            $modified = '';
            if ($front_page_id) {
                $front_page = get_post($front_page_id);
                if ($front_page && $front_page->post_type === 'page') {
                    $title = get_post_field('post_title', $front_page_id, 'raw');
                    $image = get_the_post_thumbnail_url($front_page_id, 'full');
                    $author = get_the_author_meta('display_name', $front_page->post_author);
                    $published = get_the_date('c', $front_page_id);
                    $modified = get_the_modified_date('c', $front_page_id);
                }
            }
            if (!$image) {
                $custom_logo_id = get_theme_mod('custom_logo');
                if ($custom_logo_id) $image = wp_get_attachment_image_url($custom_logo_id, 'full');
            }
            return [
                'pageType' => 'website',
                'pageUrl' => home_url('/'),
                'seoTitle' => $title ? $title : '',
                'seoKeywords' => is_array($seo) && isset($seo['keywords']) ? $seo['keywords'] : '',
                'seoDesc' => is_array($seo) && isset($seo['description']) ? $seo['description'] : '',
                'shareImage' => $image ? $image : '',
                'author' => $author ? $author : '',
                'published' => $published ? $published : '',
                'modified' => $modified ? $modified : ''
            ];
        }
        if (is_category()) {
            $term_id = get_queried_object_id();
            $term = $term_id ? get_term($term_id) : false;
            if (!$term || is_wp_error($term)) return [];
            $seo = get_option('baiduseo_cate_' . $term_id);
            $description = is_array($seo) && isset($seo['description']) ? $seo['description'] : '';
            if (!$description) {
                $description = term_description($term_id);
                $description = $description ? wp_strip_all_tags($description) : '';
            }
            return [
                'pageType' => 'category',
                'pageUrl' => get_term_link($term),
                'seoTitle' => $term->name,
                'seoKeywords' => is_array($seo) && isset($seo['keywords']) ? $seo['keywords'] : '',
                'seoDesc' => $description ? $description : '',
                'shareImage' => '',
                'author' => '',
                'published' => '',
                'modified' => ''
            ];
        }
        if (is_page()) {
            global $post;
            if (!isset($post->ID)) return [];
            $seo = get_post_meta($post->ID, 'baiduseo_page', true);
            $description = is_array($seo) && isset($seo['description']) ? $seo['description'] : '';
            if (!$description && $post->post_excerpt) $description = wp_strip_all_tags($post->post_excerpt);
            return [
                'pageType' => 'page',
                'pageUrl' => get_permalink($post->ID),
                'seoTitle' => get_post_field('post_title', $post->ID, 'raw'),
                'seoKeywords' => is_array($seo) && isset($seo['keywords']) ? $seo['keywords'] : '',
                'seoDesc' => $description ? $description : '',
                'shareImage' => get_the_post_thumbnail_url($post->ID, 'full'),
                'author' => get_the_author_meta('display_name', $post->post_author),
                'published' => get_the_date('c', $post->ID),
                'modified' => get_the_modified_date('c', $post->ID)
            ];
        }
        return [];
    }
    private function baiduseo_geo_form_value($form, $key)
    {
        return isset($form[$key]) && is_scalar($form[$key]) ? trim((string)$form[$key]) : '';
    }
    private function baiduseo_geo_switch_open($switch, $key)
    {
        return isset($switch[$key]) && $switch[$key];
    }
    private function baiduseo_geo_meta($name, $value, $type = 'name')
    {
        $value = trim((string)$value);
        if ($value === '') return '';
        $attr = $type === 'property' ? 'property' : 'name';
        return '<meta ' . $attr . '="' . esc_attr($name) . '" content="' . esc_attr($value) . '">' . "\n";
    }
    private function baiduseo_geo_verify_content($value)
    {
        $value = trim((string)$value);
        if ($value === '') return '';
        $value = sanitize_text_field(html_entity_decode($value, ENT_QUOTES, get_bloginfo('charset')));
        if ($value === '' || strlen($value) > 256) return '';
        if (!preg_match('/^[A-Za-z0-9._:-]+$/', $value)) return '';
        return $value;
    }
    private function baiduseo_geo_webmaster_verify_meta()
    {
        $baiduseo_zz = [];
        if (class_exists('baiduseo_set') && class_exists('baiduseo_kp')) {
            $baiduseo_zz = baiduseo_set::baiduseo_get_option(baiduseo_kp::baiduseo_wzt_log(), 'baiduseo_zz');
        }
        if (empty($baiduseo_zz)) $baiduseo_zz = get_option('baiduseo_zz');
        if (!is_array($baiduseo_zz)) return '';
        $html = '';
        $zz_link = isset($baiduseo_zz['zz_link']) ? trim((string)$baiduseo_zz['zz_link']) : '';
        if ($zz_link !== '') {
            $query = wp_parse_url(str_replace('&#038;', '&', $zz_link), PHP_URL_QUERY);
            if ($query) {
                parse_str($query, $params);
                $baidu_token = isset($params['token']) ? $this->baiduseo_geo_verify_content($params['token']) : '';
                $html .= $this->baiduseo_geo_meta('baidu-site-verification', $baidu_token);
            }
        }
        $bing_key = isset($baiduseo_zz['bing_key']) ? $this->baiduseo_geo_verify_content($baiduseo_zz['bing_key']) : '';
        $html .= $this->baiduseo_geo_meta('msvalidate.01', $bing_key);
        return $html;
    }
    private function baiduseo_geo_itemprop($name, $value)
    {
        $value = trim((string)$value);
        if ($value === '') return '';
        return '<meta itemprop="' . esc_attr($name) . '" content="' . esc_attr($value) . '">' . "\n";
    }
    private function baiduseo_geo_same_as($form)
    {
        $same_as = [];
        foreach (['wechat', 'weibo', 'zhihu', 'bili', 'xurl', 'linkedin', 'facebook', 'youtube'] as $key) {
            $value = $this->baiduseo_geo_form_value($form, $key);
            if ($value !== '') $same_as[] = $value;
        }
        return $same_as;
    }
    private function baiduseo_geo_current_value($key, $form)
    {
        $field_map = [
            'title' => 'seoTitle',
            'desc' => 'seoDesc',
            'url' => 'pageUrl',
            'image' => 'shareImage',
            'author' => 'author',
            'authorUrl' => 'authorUrl',
            'published' => 'published',
            'modified' => 'modified'
        ];
        if (!isset($field_map[$key])) return '';
        return $this->baiduseo_geo_form_value($form, $field_map[$key]);
    }
    private function baiduseo_geo_output_value($key, $form, $schema_source, $source_form = [])
    {
        $source = isset($schema_source[$key]) ? $schema_source[$key] : 'auto';
        if ($key === 'authorUrl' && $source !== 'manual') return '';
        if ($source === 'none') return '';
        if ($source === 'auto') return $this->baiduseo_geo_current_value($key, $source_form);
        return $this->baiduseo_geo_current_value($key, $form);
    }
    private function baiduseo_geo_schema_type($form)
    {
        $schema_type = $this->baiduseo_geo_form_value($form, 'schemaType');
        $page_type = $this->baiduseo_geo_form_value($form, 'pageType');
        if ($schema_type === 'CollectionPage' || $page_type === 'category') return 'CollectionPage';
        if ($schema_type === 'FAQPage') return 'FAQPage';
        if ($schema_type === 'Article' || $page_type === 'article') return ['Article', 'BlogPosting'];
        return 'WebPage';
    }
    private function baiduseo_geo_strip_empty($value)
    {
        if (is_array($value)) {
            $out = [];
            foreach ($value as $key => $item) {
                $item = $this->baiduseo_geo_strip_empty($item);
                if ($item !== '' && $item !== null && $item !== []) $out[$key] = $item;
            }
            return $out;
        }
        return $value;
    }
    private function baiduseo_geo_faq_items($faq_text)
    {
        $faq_text = trim((string)$faq_text);
        if ($faq_text === '') return [];
        $items = [];
        $lines = preg_split('/\r\n|\r|\n/', $faq_text);
        foreach ($lines as $line) {
            $line = trim((string)$line);
            if ($line === '' || strpos($line, '|') === false) continue;
            $parts = explode('|', $line, 2);
            $question = trim($parts[0]);
            $answer = isset($parts[1]) ? trim($parts[1]) : '';
            if ($question === '' || $answer === '') continue;
            $items[] = [
                '@type' => 'Question',
                'name' => $question,
                'acceptedAnswer' => [
                    '@type' => 'Answer',
                    'text' => $answer
                ]
            ];
        }
        return $items;
    }
    private function baiduseo_geo_is_article_schema($type)
    {
        return is_array($type) ? in_array('Article', $type, true) : $type === 'Article';
    }
    private function baiduseo_geo_schema($form, $schema_source, $active_schema_mode, $source_form = [])
    {
        if ($active_schema_mode === 'custom') {
            $custom_schema_json = $this->baiduseo_geo_form_value($form, 'customSchemaJson');
            $custom_schema = json_decode($custom_schema_json, true);
            if (!is_array($custom_schema)) return '';
            return '<script type="application/ld+json">' . "\n" . wp_json_encode($custom_schema, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_PRETTY_PRINT) . "\n" . '</script>' . "\n";
        }
        $url = $this->baiduseo_geo_output_value('url', $form, $schema_source, $source_form);
        $title = $this->baiduseo_geo_output_value('title', $form, $schema_source, $source_form);
        $desc = $this->baiduseo_geo_output_value('desc', $form, $schema_source, $source_form);
        $image = $this->baiduseo_geo_output_value('image', $form, $schema_source, $source_form);
        $author = $this->baiduseo_geo_output_value('author', $form, $schema_source, $source_form);
        $published = $this->baiduseo_geo_output_value('published', $form, $schema_source, $source_form);
        $modified = $this->baiduseo_geo_output_value('modified', $form, $schema_source, $source_form);
        $schema_type = $this->baiduseo_geo_form_value($form, 'schemaType');
        $company_address = $this->baiduseo_geo_form_value($form, 'companyAddress');
        $org_type = $schema_type === 'LocalBusiness' ? ['Organization', 'LocalBusiness'] : 'Organization';
        $org = [
            '@type' => $org_type,
            '@id' => $url ? $url . '#organization' : '',
            'name' => $this->baiduseo_geo_form_value($form, 'companyName'),
            'url' => $url,
            'logo' => $image,
            'image' => self::baiduseo_geo_company_image($form),
            'description' => $desc,
            'telephone' => $this->baiduseo_geo_form_value($form, 'phone'),
            'email' => $this->baiduseo_geo_form_value($form, 'email'),
            'address' => [
                '@type' => 'PostalAddress',
                'streetAddress' => $company_address,
                'addressCountry' => 'CN'
            ],
            'sameAs' => $this->baiduseo_geo_same_as($form)
        ];
        foreach (['postalCode', 'addressLocality'] as $key) {
            $address_value = $this->baiduseo_geo_form_value($form, $key);
            if ($address_value !== '') $org['address'][$key] = $address_value;
        }
        $website = [
            '@type' => 'WebSite',
            '@id' => $url ? $url . '#website' : '',
            'url' => $url,
            'name' => $title,
            'publisher' => ['@id' => $url ? $url . '#organization' : '']
        ];
        $page = [
            '@type' => $this->baiduseo_geo_schema_type($form),
            '@id' => $url ? $url . '#webpage' : '',
            'url' => $url,
            'name' => $title,
            'description' => $desc,
            'image' => $image,
            'isPartOf' => ['@id' => $url ? $url . '#website' : '']
        ];
        if ($this->baiduseo_geo_is_article_schema($page['@type'])) {
            $page['headline'] = $title;
            $page['author'] = ['@type' => 'Person', 'name' => $author];
            $author_url = esc_url_raw($this->baiduseo_geo_output_value('authorUrl', $form, $schema_source, $source_form), ['http', 'https']);
            $author_url_parts = wp_parse_url($author_url);
            if ($author !== '' && $author_url_parts && !empty($author_url_parts['host']) && in_array($author_url_parts['scheme'] ?? '', ['http', 'https'], true)) $page['author']['url'] = $author_url;
            $page['datePublished'] = $published;
            $page['dateModified'] = $modified;
            $page['publisher'] = ['@id' => $url ? $url . '#organization' : ''];
            $page['mainEntityOfPage'] = ['@type' => 'WebPage', '@id' => $url];
            $page['keywords'] = $this->baiduseo_geo_form_value($form, 'seoKeywords');
        }
        if ($page['@type'] === 'FAQPage') {
            $page['mainEntity'] = $this->baiduseo_geo_faq_items($this->baiduseo_geo_form_value($form, 'faqText'));
        }
        $graph = [$org, $website, $page];
        if ($schema_type === 'Service') {
            $graph[] = [
                '@type' => 'Service',
                '@id' => $url ? $url . '#service' : '',
                'name' => $this->baiduseo_geo_form_value($form, 'serviceName') ?: $title,
                'description' => $desc,
                'provider' => ['@id' => $url ? $url . '#organization' : ''],
                'areaServed' => $this->baiduseo_geo_form_value($form, 'areaServed'),
                'url' => $url
            ];
        }
        // Keep the complete JSON-LD shape even when individual values are blank.
        $schema = [
            '@context' => 'https://schema.org',
            '@graph' => $graph
        ];
        return '<script type="application/ld+json">' . "\n" . wp_json_encode($schema, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_PRETTY_PRINT) . "\n" . '</script>' . "\n";
    }
    private function baiduseo_geo_output()
    {
        $config = $this->baiduseo_geo_current_config();
        if (empty($config) || !is_array($config)) return;
        if (array_key_exists('enabled', $config) && !$config['enabled']) return;
        $form = isset($config['form']) && is_array($config['form']) ? $config['form'] : [];
        $switch = isset($config['switchState']) && is_array($config['switchState']) ? $config['switchState'] : [];
        $schema_source = isset($config['schemaSource']) && is_array($config['schemaSource']) ? $config['schemaSource'] : [];
        $active_schema_mode = isset($config['activeSchemaMode']) ? $config['activeSchemaMode'] : 'builder';
        $url = $this->baiduseo_geo_output_value('url', $form, $schema_source, $form);
        $title = $this->baiduseo_geo_output_value('title', $form, $schema_source, $form);
        $desc = $this->baiduseo_geo_output_value('desc', $form, $schema_source, $form);
        $image = $this->baiduseo_geo_output_value('image', $form, $schema_source, $form);
        $og_image = $this->baiduseo_geo_form_value($form, 'ogImage');
        $twitter_image = $this->baiduseo_geo_form_value($form, 'twitterImage');
        $html = '';
        if ($this->baiduseo_geo_switch_open($switch, 'socialMaster')) {
            if ($this->baiduseo_geo_switch_open($switch, 'og')) {
                $html .= $this->baiduseo_geo_meta('og:type', $this->baiduseo_geo_form_value($form, 'pageType') === 'article' ? 'article' : 'website', 'property');
                $html .= $this->baiduseo_geo_meta('og:url', $url, 'property');
                $html .= $this->baiduseo_geo_meta('og:title', $title, 'property');
                $html .= $this->baiduseo_geo_meta('og:description', $desc, 'property');
                $html .= $this->baiduseo_geo_meta('og:image', $og_image, 'property');
            }
            if ($this->baiduseo_geo_switch_open($switch, 'twitter')) {
                $html .= '<meta name="twitter:card" content="summary_large_image">' . "\n";
                $html .= $this->baiduseo_geo_meta('twitter:title', $title);
                $html .= $this->baiduseo_geo_meta('twitter:description', $desc);
                $html .= $this->baiduseo_geo_meta('twitter:image', $twitter_image);
            }
            if ($this->baiduseo_geo_switch_open($switch, 'cn')) {
                $html .= $this->baiduseo_geo_itemprop('name', $title);
                $html .= $this->baiduseo_geo_itemprop('description', $desc);
                $html .= $this->baiduseo_geo_itemprop('image', $image);
            }
            if ($this->baiduseo_geo_switch_open($switch, 'verify')) {
                $html .= $this->baiduseo_geo_webmaster_verify_meta();
                $html .= $this->baiduseo_geo_meta('360-site-verification', $this->baiduseo_geo_verify_content($this->baiduseo_geo_form_value($form, 'soVerify')));
                $html .= $this->baiduseo_geo_meta('sogou_site_verification', $this->baiduseo_geo_verify_content($this->baiduseo_geo_form_value($form, 'sogouVerify')));
                $html .= $this->baiduseo_geo_meta('shenma-site-verification', $this->baiduseo_geo_verify_content($this->baiduseo_geo_form_value($form, 'shenmaVerify')));
            }
        }
        if ($this->baiduseo_geo_switch_open($switch, 'schema')) {
            $html .= $this->baiduseo_geo_schema($form, $schema_source, $active_schema_mode, $form);
        }
        // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Meta tags and JSON-LD are assembled by helper methods that escape attributes or encode JSON.
        if ($html) echo $html;
    }
    public function BaiduSEO_addlink($content)
    {

        global $wpdb;
        $baiduseo_wzt_log = baiduseo_kp::baiduseo_wzt_log();
        $alt = get_option('seo_alt_auto');

        $post_title = get_the_title();
        if ((isset($alt['alt']) && $alt['alt']) || (isset($alt['title']) && $alt['title'])) {
            if (preg_match_all('#<img([^>]+)>#is', $content, $match)) {
                $img_seo = array();
                $img_idx = -1;
                foreach ($match[0] as $k => $img) {
                    if (!preg_match('#src=.+#', $img)) {
                        continue;
                    }
                    $src_img = $img;

                    $img = str_replace(array('alt=""', "alt=''", 'title=""', "title=''"), '', $img);

                    $img_key = md5($img);
                    if (!isset($img_seo[$img_key])) {
                        $img_idx++;
                        $img_seo[$img_key] = $img_idx;
                    }
                    $img_k = $img_seo[$img_key];
                    $add_html = '';

                    if (isset($alt['title']) && $alt['title']) {

                        if ($alt['title'] == '2') {
                            if (preg_match('#/.+?\.(jpg|jpeg|gif|webp|png|bmp)#is', $img, $name_match)) {
                                $add_html .= ' title="' . esc_attr(basename($name_match[0])) . '"';
                            }
                        } else if ($post_title) {

                            $add_html .= ' title="' . esc_attr($post_title) . '"';
                        }
                    }

                    if (isset($alt['alt']) && $alt['alt']) {

                        if ($alt['alt'] == '2') {
                            if (preg_match('#/.+?\.(jpg|jpeg|gif|webp|png|bmp)#is', $img, $name_match)) {
                                $add_html .= ' alt="' . esc_attr(basename($name_match[0])) . '"';
                            }
                        } else if ($post_title) {
                            $add_html .= ' alt="' . esc_attr($post_title) . '"';
                        }
                    }
                    if (!$add_html) {
                        continue;
                    }
                    $original = str_replace(array('alt=""', "alt=''", 'title=""', "title=''"), '', $match[1][$k]);

                    $new_img = '<img' . $add_html . ' ' . $original . '>';
                    $content = str_replace($src_img, $new_img, $content);
                }
            }
        }
        $seo_init = get_option('baiduseo_tag');
        $post_types = [];
        if (isset($seo_init['name'])) {
            $post_types = explode(',', $seo_init['name']);
        }

        $id = get_the_ID();
        if ($baiduseo_wzt_log) {
            $log = 1; // 原代码中支付逻辑注释，暂保留1
            if ($log) {
                $Tag_manage = get_option('baiduseo_tag');
                if (!empty($Tag_manage)) {
                    $current_post_type = get_post_type($id);
                    if (empty($post_types) || !in_array($current_post_type, $post_types)) {
                        return $content;
                    }
                    $current_tag_taxonomy = '';


                    $supported_taxonomies = get_object_taxonomies($current_post_type, 'objects');

                    foreach ($supported_taxonomies as $tax) {
                        if (!$tax->hierarchical) {
                            $current_tag_taxonomy = $tax->name;
                            break;
                        }
                    }



                    if (empty($current_tag_taxonomy)) {
                        return $content;
                    }


                    if ((isset($Tag_manage['bqgl']) && is_string($Tag_manage['bqgl']) && strpos($Tag_manage['bqgl'], '2') !== false)) {

                        if (isset($Tag_manage['link']) && ($Tag_manage['link'] == 1)) {

                            $tags = $wpdb->get_results(
                                $wpdb->prepare(
                                    'select a.* from (
                                    ' . $wpdb->prefix . 'terms as a 
                                    left join ' . $wpdb->prefix . 'term_taxonomy as b on a.term_id=b.term_id
                                ) left join ' . $wpdb->prefix . 'term_relationships as c on b.term_taxonomy_id =c.term_taxonomy_id  
                                where b.taxonomy=%s and c.object_id=%d group by a.name',
                                    $current_tag_taxonomy, // 动态标签分类法
                                    $id
                                ),
                                ARRAY_A
                            );

                            if (!empty($tags)) {
                                foreach ($tags as $val) {


                                    $term = get_term($val['term_id'], $current_tag_taxonomy); // 先获取术语对象

                                    // 修改2：获取标签链接时指定分类法，适配自定义标签
                                    $val['url'] = get_term_link($term);

                                    if (is_wp_error($val['url'])) {
                                        $val['url'] = '';
                                    }
                                    // 以下为原逻辑（标签匹配、加粗、变色），保持不变
                                    if (isset($Tag_manage['hremove']) && $Tag_manage['hremove'] == 1) {

                                        if (preg_match('{(?!((<.*?)|(<a.*?)|(<h[1-6].*?>)))(' . baiduseo_tag::BaiduSEO_preg($val['name']) . ')(?!(([^<>]*?)>)|([^>]*?<\/a>)|([^>]*?<\/h[1-6]>))}i', $content, $matches)) {

                                            if (isset($Tag_manage['bold']) && isset($Tag_manage['color']) && $Tag_manage['color']) {
                                                if ($Tag_manage['bold'] == 1) {

                                                    $content = preg_replace('{(?!((<.*?)|(<a.*?)|(<h[1-6].*?>)))(' . baiduseo_tag::BaiduSEO_preg($val['name']) . ')(?!(([^<>]*?)>)|([^>]*?<\/a>)|([^>]*?<\/h[1-6]>))}i', '<a href="' . $val['url'] . '"><b style="color:' . $Tag_manage['color'] . '">' . $val['name'] . '</b></a>', $content, 1);
                                                } else {
                                                    $content = preg_replace('{(?!((<.*?)|(<a.*?)|(<h[1-6].*?>)))(' . baiduseo_tag::BaiduSEO_preg($val['name']) . ')(?!(([^<>]*?)>)|([^>]*?<\/a>)|([^>]*?<\/h[1-6]>))}i', '<a href="' . $val['url'] . '" style="color:' . $Tag_manage['color'] . '">' . $val['name'] . '</a>', $content, 1);
                                                }
                                            } elseif (isset($Tag_manage['bold']) && (!isset($Tag_manage['color']) || (!$Tag_manage['color']))) {
                                                if ($Tag_manage['bold'] == 1) {
                                                    $content = preg_replace('{(?!((<.*?)|(<a.*?)|(<h[1-6].*?>)))(' . baiduseo_tag::BaiduSEO_preg($val['name']) . ')(?!(([^<>]*?)>)|([^>]*?<\/a>)|([^>]*?<\/h[1-6]>))}i', '<a href="' . $val['url'] . '"><b>' . $val['name'] . '</b></a>', $content, 1);
                                                } else {
                                                    $content = preg_replace('{(?!((<.*?)|(<a.*?)|(<h[1-6].*?>)))(' . baiduseo_tag::BaiduSEO_preg($val['name']) . ')(?!(([^<>]*?)>)|([^>]*?<\/a>)|([^>]*?<\/h[1-6]>))}i', '<a href="' . $val['url'] . '">' . $val['name'] . '</a>', $content, 1);
                                                }
                                            } elseif (!isset($Tag_manage['bold']) && isset($Tag_manage['color']) && $Tag_manage['color']) {
                                                $content = preg_replace('{(?!((<.*?)|(<a.*?)|(<h[1-6].*?>)))(' . baiduseo_tag::BaiduSEO_preg($val['name']) . ')(?!(([^<>]*?)>)|([^>]*?<\/a>)|([^>]*?<\/h[1-6]>))}i', '<a href="' . $val['url'] . '" style="color:' . $Tag_manage['color'] . '">' . $val['name'] . '</a>', $content, 1);
                                            } else {
                                                $content = preg_replace('{(?!((<.*?)|(<a.*?)|(<h[1-6].*?>)))(' . baiduseo_tag::BaiduSEO_preg($val['name']) . ')(?!(([^<>]*?)>)|([^>]*?<\/a>)|([^>]*?<\/h[1-6]>))}i', '<a href="' . $val['url'] . '">' . $val['name'] . '</a>', $content, 1);
                                            }
                                        }
                                    } else {

                                        if (preg_match('{(?!((<.*?)|(<a.*?)))(' . baiduseo_tag::BaiduSEO_preg($val['name']) . ')(?!(([^<>]*?)>)|([^>]*?<\/a>))}i', $content, $matches)) {
                                            if (isset($Tag_manage['bold']) && isset($Tag_manage['color']) && $Tag_manage['color']) {

                                                if ($Tag_manage['bold'] == 1) {

                                                    $content = preg_replace('{(?!((<.*?)|(<a.*?)))(' . baiduseo_tag::BaiduSEO_preg($val['name']) . ')(?!(([^<>]*?)>)|([^>]*?<\/a>))}i', '<a href="' . $val['url'] . '"><b style="color:' . $Tag_manage['color'] . '">' . $val['name'] . '</b></a>', $content, 1);
                                                } else {
                                                    $content = preg_replace('{(?!((<.*?)|(<a.*?)))(' . baiduseo_tag::BaiduSEO_preg($val['name']) . ')(?!(([^<>]*?)>)|([^>]*?<\/a>))}i', '<a href="' . $val['url'] . '" style="color:' . $Tag_manage['color'] . '">' . $val['name'] . '</a>', $content, 1);
                                                }
                                            } elseif (isset($Tag_manage['bold']) && (!isset($Tag_manage['color']) || (!$Tag_manage['color']))) {
                                                if ($Tag_manage['bold'] == 1) {
                                                    $content = preg_replace('{(?!((<.*?)|(<a.*?)))(' . baiduseo_tag::BaiduSEO_preg($val['name']) . ')(?!(([^<>]*?)>)|([^>]*?<\/a>))}i', '<a href="' . $val['url'] . '"><b>' . $val['name'] . '</b></a>', $content, 1);
                                                } else {
                                                    $content = preg_replace('{(?!((<.*?)|(<a.*?)))(' . baiduseo_tag::BaiduSEO_preg($val['name']) . ')(?!(([^<>]*?)>)|([^>]*?<\/a>))}i', '<a href="' . $val['url'] . '">' . $val['name'] . '</a>', $content, 1);
                                                }
                                            } elseif (!isset($Tag_manage['bold']) && isset($Tag_manage['color']) && $Tag_manage['color']) {
                                                $content = preg_replace('{(?!((<.*?)|(<a.*?)))(' . baiduseo_tag::BaiduSEO_preg($val['name']) . ')(?!(([^<>]*?)>)|([^>]*?<\/a>))}i', '<a href="' . $val['url'] . '" style="color:' . $Tag_manage['color'] . '">' . $val['name'] . '</a>', $content, 1);
                                            } else {
                                                $content = preg_replace('{(?!((<.*?)|(<a.*?)))(' . baiduseo_tag::BaiduSEO_preg($val['name']) . ')(?!(([^<>]*?)>)|([^>]*?<\/a>))}i', '<a href="' . $val['url'] . '">' . $val['name'] . '</a>', $content, 1);
                                            }
                                        }
                                    }
                                }
                            }
                        } else {

                            // 子场景：标签不加链接（仅加粗/变色）
                            // 修改3：同样替换为动态标签分类法
                            $tags = $wpdb->get_results(
                                $wpdb->prepare(
                                    'select a.* from (
                                    ' . $wpdb->prefix . 'terms as a 
                                    left join ' . $wpdb->prefix . 'term_taxonomy as b on a.term_id=b.term_id
                                ) left join ' . $wpdb->prefix . 'term_relationships as c on b.term_taxonomy_id =c.term_taxonomy_id  
                                where b.taxonomy=%s and c.object_id=%d group by a.name',
                                    $current_tag_taxonomy, // 动态标签分类法
                                    $id
                                ),
                                ARRAY_A
                            );

                            if (!empty($tags)) {
                                foreach ($tags as $val) {
                                    // 以下为原逻辑（标签匹配、加粗、变色），保持不变
                                    if (isset($Tag_manage['hremove']) && $Tag_manage['hremove'] == 1) {
                                        if (preg_match('{(?!((<.*?)|(<a.*?)|(<h[1-6].*?>)))(' . baiduseo_tag::BaiduSEO_preg($val['name']) . ')(?!(([^<>]*?)>)|([^>]*?<\/a>)|([^>]*?<\/h[1-6]>))}i', $content, $matches)) {
                                            if (isset($Tag_manage['bold']) && isset($Tag_manage['color']) && $Tag_manage['color']) {
                                                if ($Tag_manage['bold'] == 1) {
                                                    $content = preg_replace('{(?!((<.*?)|(<a.*?)|(<h[1-6].*?>)))(' . baiduseo_tag::BaiduSEO_preg($val['name']) . ')(?!(([^<>]*?)>)|([^>]*?<\/a>)|([^>]*?<\/h[1-6]>))}i', '<b style="color:' . $Tag_manage['color'] . '">' . $val['name'] . '</b>', $content, 1);
                                                } else {
                                                    if ($val['tag_target'] && $val['tag_nofollow']) {
                                                        $content = preg_replace('{(?!((<.*?)|(<a.*?)|(<h[1-6].*?>)))(' . baiduseo_tag::BaiduSEO_preg($val['name']) . ')(?!(([^<>]*?)>)|([^>]*?<\/a>)|([^>]*?<\/h[1-6]>))}i', '<a  style="color:' . $Tag_manage['color'] . '" target="_blank" rel="nofollow">' . $val['name'] . '</a>', $content, 1);
                                                    } elseif ($val['tag_target'] && !$val['tag_nofollow']) {
                                                        $content = preg_replace('{(?!((<.*?)|(<a.*?)|(<h[1-6].*?>)))(' . baiduseo_tag::BaiduSEO_preg($val['name']) . ')(?!(([^<>]*?)>)|([^>]*?<\/a>)|([^>]*?<\/h[1-6]>))}i', '<a  style="color:' . $Tag_manage['color'] . '" target="_blank">' . $val['name'] . '</a>', $content, 1);
                                                    } elseif (!$val['tag_target'] && $val['tag_nofollow']) {
                                                        $content = preg_replace('{(?!((<.*?)|(<a.*?)|(<h[1-6].*?>)))(' . baiduseo_tag::BaiduSEO_preg($val['name']) . ')(?!(([^<>]*?)>)|([^>]*?<\/a>)|([^>]*?<\/h[1-6]>))}i', '<a  style="color:' . $Tag_manage['color'] . '"  rel="nofollow">' . $val['name'] . '</a>', $content, 1);
                                                    } else {
                                                        $content = preg_replace('{(?!((<.*?)|(<a.*?)|(<h[1-6].*?>)))(' . baiduseo_tag::BaiduSEO_preg($val['name']) . ')(?!(([^<>]*?)>)|([^>]*?<\/a>)|([^>]*?<\/h[1-6]>))}i', '<a  style="color:' . $Tag_manage['color'] . '">' . $val['name'] . '</a>', $content, 1);
                                                    }
                                                }
                                            } elseif (isset($Tag_manage['bold']) && (!isset($Tag_manage['color']) || !$Tag_manage['color'])) {
                                                if ($Tag_manage['bold'] == 1) {
                                                    $content = preg_replace('{(?!((<.*?)|(<a.*?)|(<h[1-6].*?>)))(' . baiduseo_tag::BaiduSEO_preg($val['name']) . ')(?!(([^<>]*?)>)|([^>]*?<\/a>)|([^>]*?<\/h[1-6]>))}i', '<b>' . $val['name'] . '</b>', $content, 1);
                                                }
                                            } elseif (!isset($Tag_manage['bold']) && isset($Tag_manage['color']) && $Tag_manage['color']) {
                                                if ($val['tag_target'] && $val['tag_nofollow']) {
                                                    $content = preg_replace('{(?!((<.*?)|(<a.*?)|(<h[1-6].*?>)))(' . baiduseo_tag::BaiduSEO_preg($val['name']) . ')(?!(([^<>]*?)>)|([^>]*?<\/a>)|([^>]*?<\/h[1-6]>))}i', '<a  style="color:' . $Tag_manage['color'] . '" target="_blank" rel="nofollow">' . $val['name'] . '</a>', $content, 1);
                                                } elseif ($val['tag_target'] && !$val['tag_nofollow']) {
                                                    $content = preg_replace('{(?!((<.*?)|(<a.*?)|(<h[1-6].*?>)))(' . baiduseo_tag::BaiduSEO_preg($val['name']) . ')(?!(([^<>]*?)>)|([^>]*?<\/a>)|([^>]*?<\/h[1-6]>))}i', '<a  style="color:' . $Tag_manage['color'] . '" target="_blank" >' . $val['name'] . '</a>', $content, 1);
                                                } elseif (!$val['tag_target'] && $val['tag_nofollow']) {
                                                    $content = preg_replace('{(?!((<.*?)|(<a.*?)|(<h[1-6].*?>)))(' . baiduseo_tag::BaiduSEO_preg($val['name']) . ')(?!(([^<>]*?)>)|([^>]*?<\/a>)|([^>]*?<\/h[1-6]>))}i', '<a  style="color:' . $Tag_manage['color'] . '" rel="nofollow">' . $val['name'] . '</a>', $content, 1);
                                                } else {
                                                    $content = preg_replace('{(?!((<.*?)|(<a.*?)|(<h[1-6].*?>)))(' . baiduseo_tag::BaiduSEO_preg($val['name']) . ')(?!(([^<>]*?)>)|([^>]*?<\/a>)|([^>]*?<\/h[1-6]>))}i', '<a  style="color:' . $Tag_manage['color'] . '">' . $val['name'] . '</a>', $content, 1);
                                                }
                                            }
                                        }
                                    } else {
                                        if (preg_match('{(?!((<.*?)|(<a.*?)))(' . baiduseo_tag::BaiduSEO_preg($val['name']) . ')(?!(([^<>]*?)>)|([^>]*?<\/a>))}i', $content, $matches)) {
                                            if (isset($Tag_manage['bold']) && isset($Tag_manage['color']) && $Tag_manage['color']) {
                                                if ($Tag_manage['bold'] == 1) {
                                                    $content = preg_replace('{(?!((<.*?)|(<a.*?)))(' . baiduseo_tag::BaiduSEO_preg($val['name']) . ')(?!(([^<>]*?)>)|([^>]*?<\/a>))}i', '<b style="color:' . $Tag_manage['color'] . '">' . $val['name'] . '</b>', $content, 1);
                                                } else {
                                                    if ($val['tag_target'] && $val['tag_nofollow']) {
                                                        $content = preg_replace('{(?!((<.*?)|(<a.*?)))(' . baiduseo_tag::BaiduSEO_preg($val['name']) . ')(?!(([^<>]*?)>)|([^>]*?<\/a>))}i', '<a  style="color:' . $Tag_manage['color'] . '" target="_blank" rel="nofollow">' . $val['name'] . '</a>', $content, 1);
                                                    } elseif ($val['tag_target'] && !$val['tag_nofollow']) {
                                                        $content = preg_replace('{(?!((<.*?)|(<a.*?)))(' . baiduseo_tag::BaiduSEO_preg($val['name']) . ')(?!(([^<>]*?)>)|([^>]*?<\/a>))}i', '<a  style="color:' . $Tag_manage['color'] . '" target="_blank">' . $val['name'] . '</a>', $content, 1);
                                                    } elseif (!$val['tag_target'] && $val['tag_nofollow']) {
                                                        $content = preg_replace('{(?!((<.*?)|(<a.*?)))(' . baiduseo_tag::BaiduSEO_preg($val['name']) . ')(?!(([^<>]*?)>)|([^>]*?<\/a>))}i', '<a  style="color:' . $Tag_manage['color'] . '"  rel="nofollow">' . $val['name'] . '</a>', $content, 1);
                                                    } else {
                                                        $content = preg_replace('{(?!((<.*?)|(<a.*?)))(' . baiduseo_tag::BaiduSEO_preg($val['name']) . ')(?!(([^<>]*?)>)|([^>]*?<\/a>))}i', '<a  style="color:' . $Tag_manage['color'] . '">' . $val['name'] . '</a>', $content, 1);
                                                    }
                                                }
                                            } elseif (isset($Tag_manage['bold']) && (!isset($Tag_manage['color']) || !$Tag_manage['color'])) {
                                                if ($Tag_manage['bold'] == 1) {
                                                    $content = preg_replace('{(?!((<.*?)|(<a.*?)))(' . baiduseo_tag::BaiduSEO_preg($val['name']) . ')(?!(([^<>]*?)>)|([^>]*?<\/a>))}i', '<b>' . $val['name'] . '</b>', $content, 1);
                                                }
                                            } elseif (!isset($Tag_manage['bold']) && isset($Tag_manage['color']) && $Tag_manage['color']) {
                                                if ($val['tag_target'] && $val['tag_nofollow']) {
                                                    $content = preg_replace('{(?!((<.*?)|(<a.*?)))(' . baiduseo_tag::BaiduSEO_preg($val['name']) . ')(?!(([^<>]*?)>)|([^>]*?<\/a>))}i', '<a  style="color:' . $Tag_manage['color'] . '" target="_blank" rel="nofollow">' . $val['name'] . '</a>', $content, 1);
                                                } elseif ($val['tag_target'] && !$val['tag_nofollow']) {
                                                    $content = preg_replace('{(?!((<.*?)|(<a.*?)))(' . baiduseo_tag::BaiduSEO_preg($val['name']) . ')(?!(([^<>]*?)>)|([^>]*?<\/a>))}i', '<a  style="color:' . $Tag_manage['color'] . '" target="_blank" >' . $val['name'] . '</a>', $content, 1);
                                                } elseif (!$val['tag_target'] && $val['tag_nofollow']) {
                                                    $content = preg_replace('{(?!((<.*?)|(<a.*?)))(' . baiduseo_tag::BaiduSEO_preg($val['name']) . ')(?!(([^<>]*?)>)|([^>]*?<\/a>))}i', '<a  style="color:' . $Tag_manage['color'] . '" rel="nofollow">' . $val['name'] . '</a>', $content, 1);
                                                } else {
                                                    $content = preg_replace('{(?!((<.*?)|(<a.*?)))(' . baiduseo_tag::BaiduSEO_preg($val['name']) . ')(?!(([^<>]*?)>)|([^>]*?<\/a>))}i', '<a  style="color:' . $Tag_manage['color'] . '">' . $val['name'] . '</a>', $content, 1);
                                                }
                                            }
                                        }
                                    }
                                }
                            }
                        }
                    }
                    //内链
                    if ((isset($Tag_manage['bqgl']) && is_string($Tag_manage['bqgl']) && strpos($Tag_manage['bqgl'], '1') !== false) || !isset($Tag_manage['bqgl'])) {

                        //定义自增数量
                        $nladdnum = 0;
                        //处理优先级
                        if (isset($Tag_manage['bqgl']) && is_string($Tag_manage['bqgl']) && strpos($Tag_manage['bqgl'], '2') !== false) {
                            if (!empty($tags)) {
                                $placeholders = array_fill(0, count($tags), '%s');
                                $placeholder_string = implode(',', $placeholders);
                                $tag_names = wp_list_pluck($tags, 'name');

                                $post1 = $wpdb->get_results(
                                    $wpdb->prepare("SELECT * FROM {$wpdb->prefix}baiduseo_neilian WHERE keywords NOT IN({$placeholder_string}) AND sort > 0 ORDER BY sort DESC", $tag_names),
                                    ARRAY_A
                                );
                            } else {
                                $post1 = $wpdb->get_results("SELECT * FROM " . $wpdb->prefix . "baiduseo_neilian where sort>0   order by sort desc ", ARRAY_A);
                            }
                        } else {
                            $post1 = $wpdb->get_results("SELECT * FROM " . $wpdb->prefix . "baiduseo_neilian where sort>0 order by sort desc ", ARRAY_A);
                        }

                        if (!empty($post1)) {
                            foreach ($post1 as $key => $val) {

                                if ($val['target'] == 1) {
                                    $target = 'target=_blank';
                                } else {
                                    $target = '';
                                }
                                if ($val['nofollow'] == 1) {
                                    $nofollow = 'rel="nofollow"';
                                } else {
                                    $nofollow = '';
                                }
                                if (isset($Tag_manage['hremove']) && $Tag_manage['hremove'] == 1) {
                                    if (preg_match('{(?!((<.*?)|(<a.*?)|(<h[1-6].*?>)))(' . baiduseo_tag::BaiduSEO_preg($val['keywords']) . ')(?!(([^<>]*?)>)|([^>]*?<\/a>)|([^>]*?<\/h[1-6]>))}i', $content, $matches)) {
                                        $nladdnum++;
                                        if (isset($Tag_manage['bold']) && isset($Tag_manage['color']) && $Tag_manage['color']) {

                                            if ($Tag_manage['bold'] == 1) {

                                                $content = preg_replace('{(?!((<.*?)|(<a.*?)|(<h[1-6].*?>)))(' . baiduseo_tag::BaiduSEO_preg($val['keywords']) . ')(?!(([^<>]*?)>)|([^>]*?<\/a>)|([^>]*?<\/h[1-6]>))}i', '<a href="' . $val['link'] . '" ' . $target . ' ' . $nofollow . '><b style="color:' . $Tag_manage['color'] . '">' . $val['keywords'] . '</b></a>', $content, 1);
                                            } else {

                                                $content = preg_replace('{(?!((<.*?)|(<a.*?)|(<h[1-6].*?>)))(' . baiduseo_tag::BaiduSEO_preg($val['keywords']) . ')(?!(([^<>]*?)>)|([^>]*?<\/a>)|([^>]*?<\/h[1-6]>))}i', '<a href="' . $val['link'] . '" style="color:' . $Tag_manage['color'] . '" ' . $target . ' ' . $nofollow . '>' . $val['keywords'] . '</a>', $content, 1);
                                            }
                                        } elseif (isset($Tag_manage['bold']) && (!isset($Tag_manage['color']) || (!$Tag_manage['color']))) {
                                            if ($Tag_manage['bold'] == 1) {

                                                $content = preg_replace('{(?!((<.*?)|(<a.*?)|(<h[1-6].*?>)))(' . baiduseo_tag::BaiduSEO_preg($val['keywords']) . ')(?!(([^<>]*?)>)|([^>]*?<\/a>)|([^>]*?<\/h[1-6]>))}i', '<a href="' . $val['link'] . '" ' . $target . ' ' . $nofollow . '><b>' . $val['keywords'] . '</b></a>', $content, 1);
                                            } else {

                                                $content = preg_replace('{(?!((<.*?)|(<a.*?)|(<h[1-6].*?>)))(' . baiduseo_tag::BaiduSEO_preg($val['keywords']) . ')(?!(([^<>]*?)>)|([^>]*?<\/a>)|([^>]*?<\/h[1-6]>))}i', '<a href="' . $val['link'] . '" ' . $target . ' ' . $nofollow . '>' . $val['keywords'] . '</a>', $content, 1);
                                            }
                                        } elseif (!isset($Tag_manage['bold']) && isset($Tag_manage['color']) && $Tag_manage['color']) {
                                            $content = preg_replace('{(?!((<.*?)|(<a.*?)|(<h[1-6].*?>)))(' . baiduseo_tag::BaiduSEO_preg($val['keywords']) . ')(?!(([^<>]*?)>)|([^>]*?<\/a>)|([^>]*?<\/h[1-6]>))}i', '<a href="' . $val['link'] . '" style="color:' . $Tag_manage['color'] . '" ' . $target . ' ' . $nofollow . '>' . $val['keywords'] . '</a>', $content, 1);
                                        } else {
                                            $content = preg_replace('{(?!((<.*?)|(<a.*?)|(<h[1-6].*?>)))(' . baiduseo_tag::BaiduSEO_preg($val['keywords']) . ')(?!(([^<>]*?)>)|([^>]*?<\/a>)|([^>]*?<\/h[1-6]>))}i', '<a href="' . $val['link'] . '" ' . $target . ' ' . $nofollow . '>' . $val['keywords'] . '</a>', $content, 1);
                                        }
                                        if (isset($Tag_manage['nlnum']) && $Tag_manage['nlnum'] != 11 && $nladdnum >= $Tag_manage['nlnum']) {
                                            break;
                                        }
                                    }
                                } else {
                                    if (preg_match('{(?!((<.*?)|(<a.*?)))(' . baiduseo_tag::BaiduSEO_preg($val['keywords']) . ')(?!(([^<>]*?)>)|([^>]*?<\/a>))}i', $content, $matches)) {
                                        $nladdnum++;
                                        if (isset($Tag_manage['bold']) && isset($Tag_manage['color']) && $Tag_manage['color']) {

                                            if ($Tag_manage['bold'] == 1) {

                                                $content = preg_replace('{(?!((<.*?)|(<a.*?)))(' . baiduseo_tag::BaiduSEO_preg($val['keywords']) . ')(?!(([^<>]*?)>)|([^>]*?<\/a>))}i', '<a href="' . $val['link'] . '" ' . $target . ' ' . $nofollow . '><b style="color:' . $Tag_manage['color'] . '">' . $val['keywords'] . '</b></a>', $content, 1);
                                            } else {

                                                $content = preg_replace('{(?!((<.*?)|(<a.*?)))(' . baiduseo_tag::BaiduSEO_preg($val['keywords']) . ')(?!(([^<>]*?)>)|([^>]*?<\/a>))}i', '<a href="' . $val['link'] . '" style="color:' . $Tag_manage['color'] . '" ' . $target . ' ' . $nofollow . '>' . $val['keywords'] . '</a>', $content, 1);
                                            }
                                        } elseif (isset($Tag_manage['bold']) && (!isset($Tag_manage['color']) || (!$Tag_manage['color']))) {
                                            if ($Tag_manage['bold'] == 1) {

                                                $content = preg_replace('{(?!((<.*?)|(<a.*?)))(' . baiduseo_tag::BaiduSEO_preg($val['keywords']) . ')(?!(([^<>]*?)>)|([^>]*?<\/a>))}i', '<a href="' . $val['link'] . '" ' . $target . ' ' . $nofollow . '><b>' . $val['keywords'] . '</b></a>', $content, 1);
                                            } else {

                                                $content = preg_replace('{(?!((<.*?)|(<a.*?)))(' . baiduseo_tag::BaiduSEO_preg($val['keywords']) . ')(?!(([^<>]*?)>)|([^>]*?<\/a>))}i', '<a href="' . $val['link'] . '" ' . $target . ' ' . $nofollow . '>' . $val['keywords'] . '</a>', $content, 1);
                                            }
                                        } elseif (!isset($Tag_manage['bold']) && isset($Tag_manage['color']) && $Tag_manage['color']) {
                                            $content = preg_replace('{(?!((<.*?)|(<a.*?)))(' . baiduseo_tag::BaiduSEO_preg($val['keywords']) . ')(?!(([^<>]*?)>)|([^>]*?<\/a>))}i', '<a href="' . $val['link'] . '" style="color:' . $Tag_manage['color'] . '" ' . $target . ' ' . $nofollow . '>' . $val['keywords'] . '</a>', $content, 1);
                                        } else {
                                            $content = preg_replace('{(?!((<.*?)|(<a.*?)))(' . baiduseo_tag::BaiduSEO_preg($val['keywords']) . ')(?!(([^<>]*?)>)|([^>]*?<\/a>))}i', '<a href="' . $val['link'] . '" ' . $target . ' ' . $nofollow . '>' . $val['keywords'] . '</a>', $content, 1);
                                        }
                                        if (isset($Tag_manage['nlnum']) && $Tag_manage['nlnum'] != 11 && $nladdnum >= $Tag_manage['nlnum']) {
                                            break;
                                        }
                                    }
                                }
                            }
                        }
                        if (isset($Tag_manage['nlnum']) && ($nladdnum < $Tag_manage['nlnum'] || $Tag_manage['nlnum'] == 11)) {
                            if (isset($Tag_manage['pp']) && $Tag_manage['pp'] == 1) {
                                if (isset($Tag_manage['bqgl']) && is_string($Tag_manage['bqgl']) && strpos($Tag_manage['bqgl'], '2') !== false) {
                                    if (!empty($tags)) {
                                        $placeholders = array_fill(0, count($tags), '%s');
                                        $placeholder_string = implode(',', $placeholders);
                                        $tag_names = wp_list_pluck($tags, 'name');

                                        $post1 = $wpdb->get_results(
                                            $wpdb->prepare("SELECT * FROM {$wpdb->prefix}baiduseo_neilian 
                                                    WHERE keywords NOT IN({$placeholder_string}) 
                                                    AND sort = 0 
                                                    ORDER BY LENGTH(keywords) DESC", $tag_names),
                                            ARRAY_A
                                        );
                                    } else {
                                        $post1 = $wpdb->get_results("SELECT * FROM " . $wpdb->prefix . "baiduseo_neilian where sort=0    order by LENGTH(keywords) desc", ARRAY_A);
                                    }
                                } else {
                                    $post1 = $wpdb->get_results("SELECT * FROM " . $wpdb->prefix . "baiduseo_neilian where sort=0    order by LENGTH(keywords) desc", ARRAY_A);
                                }
                            } elseif (isset($Tag_manage['pp']) && $Tag_manage['pp'] == 2) {
                                if (isset($Tag_manage['bqgl']) && is_string($Tag_manage['bqgl']) && strpos($Tag_manage['bqgl'], '2') !== false) {
                                    if (!empty($tags)) {
                                        $placeholders = array_fill(0, count($tags), '%s');
                                        $placeholder_string = implode(',', $placeholders);
                                        $tag_names = wp_list_pluck($tags, 'name');

                                       

                                        $post1 = $wpdb->get_results(
                                            $wpdb->prepare("SELECT * FROM {$wpdb->prefix}baiduseo_neilian 
                                                    WHERE keywords NOT IN({$placeholder_string}) 
                                                    AND sort = 0 
                                                    ORDER BY LENGTH(keywords) ASC", $tag_names),
                                            ARRAY_A
                                        );
                                    } else {
                                        $post1 = $wpdb->get_results("SELECT * FROM " . $wpdb->prefix . "baiduseo_neilian where sort=0   order by LENGTH(keywords) asc", ARRAY_A);
                                    }
                                } else {
                                    $post1 = $wpdb->get_results("SELECT * FROM " . $wpdb->prefix . "baiduseo_neilian where sort=0   order by LENGTH(keywords) asc", ARRAY_A);
                                }
                            } else {
                                if (isset($Tag_manage['bqgl']) && is_string($Tag_manage['bqgl']) && strpos($Tag_manage['bqgl'], '2') !== false) {
                                    if (!empty($tags)) {
                                        $placeholders = array_fill(0, count($tags), '%s');
                                        $placeholder_string = implode(',', $placeholders);
                                        $tag_names = wp_list_pluck($tags, 'name');

                                        $post1 = $wpdb->get_results(
                                            $wpdb->prepare("SELECT * FROM {$wpdb->prefix}baiduseo_neilian 
                                                    WHERE keywords NOT IN({$placeholder_string}) 
                                                    AND sort = 0 
                                                    ORDER BY id DESC", $tag_names),
                                            ARRAY_A
                                        );
                                    } else {
                                        $post1 = $wpdb->get_results("SELECT * FROM " . $wpdb->prefix . "baiduseo_neilian where sort=0  order by id desc", ARRAY_A);
                                    }
                                } else {
                                    $post1 = $wpdb->get_results("SELECT * FROM " . $wpdb->prefix . "baiduseo_neilian where sort=0  order by id desc", ARRAY_A);
                                }
                            }

                            if (!empty($post1)) {
                                foreach ($post1 as $key => $val) {
                                    if ($val['target'] == 1) {
                                        $target = 'target=_blank';
                                    } else {
                                        $target = '';
                                    }
                                    if ($val['nofollow'] == 1) {
                                        $nofollow = 'rel="nofollow"';
                                    } else {
                                        $nofollow = '';
                                    }
                                    if (isset($Tag_manage['hremove']) && $Tag_manage['hremove'] == 1) {
                                        if (preg_match('{(?!((<.*?)|(<a.*?)|(<h[1-6].*?>)))(' . baiduseo_tag::BaiduSEO_preg($val['keywords']) . ')(?!(([^<>]*?)>)|([^>]*?<\/a>)|([^>]*?<\/h[1-6]>))}i', $content, $matches)) {
                                            $nladdnum++;
                                            if (isset($Tag_manage['bold']) && isset($Tag_manage['color']) && $Tag_manage['color']) {

                                                if ($Tag_manage['bold'] == 1) {

                                                    $content = preg_replace('{(?!((<.*?)|(<a.*?)|(<h[1-6].*?>)))(' . baiduseo_tag::BaiduSEO_preg($val['keywords']) . ')(?!(([^<>]*?)>)|([^>]*?<\/a>)|([^>]*?<\/h[1-6]>))}i', '<a href="' . $val['link'] . '" ' . $target . ' ' . $nofollow . '><b style="color:' . $Tag_manage['color'] . '">' . $val['keywords'] . '</b></a>', $content, 1);
                                                } else {

                                                    $content = preg_replace('{(?!((<.*?)|(<a.*?)|(<h[1-6].*?>)))(' . baiduseo_tag::BaiduSEO_preg($val['keywords']) . ')(?!(([^<>]*?)>)|([^>]*?<\/a>)|([^>]*?<\/h[1-6]>))}i', '<a href="' . $val['link'] . '" style="color:' . $Tag_manage['color'] . '" ' . $target . ' ' . $nofollow . '>' . $val['keywords'] . '</a>', $content, 1);
                                                }
                                            } elseif (isset($Tag_manage['bold']) && (!isset($Tag_manage['color']) || (!$Tag_manage['color']))) {
                                                if ($Tag_manage['bold'] == 1) {

                                                    $content = preg_replace('{(?!((<.*?)|(<a.*?)|(<h[1-6].*?>)))(' . baiduseo_tag::BaiduSEO_preg($val['keywords']) . ')(?!(([^<>]*?)>)|([^>]*?<\/a>)|([^>]*?<\/h[1-6]>))}i', '<a href="' . $val['link'] . '" ' . $target . ' ' . $nofollow . '><b>' . $val['keywords'] . '</b></a>', $content, 1);
                                                } else {

                                                    $content = preg_replace('{(?!((<.*?)|(<a.*?)|(<h[1-6].*?>)))(' . baiduseo_tag::BaiduSEO_preg($val['keywords']) . ')(?!(([^<>]*?)>)|([^>]*?<\/a>)|([^>]*?<\/h[1-6]>))}i', '<a href="' . $val['link'] . '" ' . $target . ' ' . $nofollow . '>' . $val['keywords'] . '</a>', $content, 1);
                                                }
                                            } elseif (!isset($Tag_manage['bold']) && isset($Tag_manage['color']) && $Tag_manage['color']) {
                                                $content = preg_replace('{(?!((<.*?)|(<a.*?)|(<h[1-6].*?>)))(' . baiduseo_tag::BaiduSEO_preg($val['keywords']) . ')(?!(([^<>]*?)>)|([^>]*?<\/a>)|([^>]*?<\/h[1-6]>))}i', '<a href="' . $val['link'] . '" style="color:' . $Tag_manage['color'] . '" ' . $target . ' ' . $nofollow . '>' . $val['keywords'] . '</a>', $content, 1);
                                            } else {
                                                $content = preg_replace('{(?!((<.*?)|(<a.*?)|(<h[1-6].*?>)))(' . baiduseo_tag::BaiduSEO_preg($val['keywords']) . ')(?!(([^<>]*?)>)|([^>]*?<\/a>)|([^>]*?<\/h[1-6]>))}i', '<a href="' . $val['link'] . '" ' . $target . ' ' . $nofollow . '>' . $val['keywords'] . '</a>', $content, 1);
                                            }
                                        }
                                    } else {
                                        if (preg_match('{(?!((<.*?)|(<a.*?)))(' . baiduseo_tag::BaiduSEO_preg($val['keywords']) . ')(?!(([^<>]*?)>)|([^>]*?<\/a>))}i', $content, $matches)) {
                                            $nladdnum++;
                                            if (isset($Tag_manage['bold']) && isset($Tag_manage['color']) && $Tag_manage['color']) {

                                                if ($Tag_manage['bold'] == 1) {

                                                    $content = preg_replace('{(?!((<.*?)|(<a.*?)))(' . baiduseo_tag::BaiduSEO_preg($val['keywords']) . ')(?!(([^<>]*?)>)|([^>]*?<\/a>))}i', '<a href="' . $val['link'] . '" ' . $target . ' ' . $nofollow . '><b style="color:' . $Tag_manage['color'] . '">' . $val['keywords'] . '</b></a>', $content, 1);
                                                } else {

                                                    $content = preg_replace('{(?!((<.*?)|(<a.*?)))(' . baiduseo_tag::BaiduSEO_preg($val['keywords']) . ')(?!(([^<>]*?)>)|([^>]*?<\/a>))}i', '<a href="' . $val['link'] . '" style="color:' . $Tag_manage['color'] . '" ' . $target . ' ' . $nofollow . '>' . $val['keywords'] . '</a>', $content, 1);
                                                }
                                            } elseif (isset($Tag_manage['bold']) && (!isset($Tag_manage['color']) || (!$Tag_manage['color']))) {
                                                if ($Tag_manage['bold'] == 1) {

                                                    $content = preg_replace('{(?!((<.*?)|(<a.*?)))(' . baiduseo_tag::BaiduSEO_preg($val['keywords']) . ')(?!(([^<>]*?)>)|([^>]*?<\/a>))}i', '<a href="' . $val['link'] . '" ' . $target . ' ' . $nofollow . '><b>' . $val['keywords'] . '</b></a>', $content, 1);
                                                } else {

                                                    $content = preg_replace('{(?!((<.*?)|(<a.*?)))(' . baiduseo_tag::BaiduSEO_preg($val['keywords']) . ')(?!(([^<>]*?)>)|([^>]*?<\/a>))}i', '<a href="' . $val['link'] . '" ' . $target . ' ' . $nofollow . '>' . $val['keywords'] . '</a>', $content, 1);
                                                }
                                            } elseif (!isset($Tag_manage['bold']) && isset($Tag_manage['color']) && $Tag_manage['color']) {
                                                $content = preg_replace('{(?!((<.*?)|(<a.*?)))(' . baiduseo_tag::BaiduSEO_preg($val['keywords']) . ')(?!(([^<>]*?)>)|([^>]*?<\/a>))}i', '<a href="' . $val['link'] . '" style="color:' . $Tag_manage['color'] . '" ' . $target . ' ' . $nofollow . '>' . $val['keywords'] . '</a>', $content, 1);
                                            } else {
                                                $content = preg_replace('{(?!((<.*?)|(<a.*?)))(' . baiduseo_tag::BaiduSEO_preg($val['keywords']) . ')(?!(([^<>]*?)>)|([^>]*?<\/a>))}i', '<a href="' . $val['link'] . '" ' . $target . ' ' . $nofollow . '>' . $val['keywords'] . '</a>', $content, 1);
                                            }
                                        }
                                    }
                                    if (isset($Tag_manage['nlnum']) && $Tag_manage['nlnum'] != 11 && $nladdnum >= $Tag_manage['nlnum']) {
                                        break;
                                    }
                                }
                            }
                        }
                    }
                }
            }
        }
        return $content;
    }
    public  function baiduseo_addpages()
    {
        add_menu_page(__('SEO合集', 'baiduseo'), __('SEO合集', 'baiduseo'), 'manage_options', 'baiduseo', [$this, 'baiduseo_toplevelpage']);
    }
    public function baiduseo_toplevelpage()
    {
        echo "<div id='baiduseo_wztkj-app'></div>";
    }
    public  function baiduseo_enqueue($hook)
    {
        if ('toplevel_page_baiduseo' == $hook) {
            // Elementor's editor introduction enqueues wp-pointer too late in the footer.
            // Load the WordPress dependency before its inline introduction runs.
            if (defined('ELEMENTOR_VERSION')) {
                wp_enqueue_script('wp-pointer');
                wp_enqueue_style('wp-pointer');
            }
            wp_enqueue_media();
            require plugin_dir_path(BAIDUSEO_FILE) . 'inc/admin/assets.php';
            foreach ($baiduseo_assets as $key => $val) {
                if ($val['type'] == 'css') {
                    wp_enqueue_style($val['name'],  plugin_dir_url(BAIDUSEO_FILE) . 'inc/admin/' . $val['url'], array(), BAIDUSEO_VERSION, 'all');
                } elseif ($val['type'] == 'js') {
                    wp_enqueue_script($val['name'], plugin_dir_url(BAIDUSEO_FILE) . 'inc/admin/' . $val['url'], array(), BAIDUSEO_VERSION, true);
                }
            }
            wp_register_script('baiduseo.js', false, array(), BAIDUSEO_VERSION, false);
            wp_enqueue_script('baiduseo.js');
            $url1 = baiduseo_common::baiduseo_url(0);
            $baiduseo_yindao = get_option('baiduseo_yindao');
            $baiduseo_yindao = $baiduseo_yindao ? $baiduseo_yindao : 0;
            $baiduseo_version  = esc_url_raw(admin_url('plugin-install.php?tab=plugin-information&plugin=baiduseo'));
            $baiduseo_indexnow = md5(esc_url(baiduseo_common::baiduseo_url(1)));
            $baiduseo_aiarticle =  esc_url_raw(admin_url('plugin-install.php?tab=plugin-information&plugin=aiarticle'));
            $baiduseo_google = baiduseo_common::baiduseo_url(1) . '/wp-sitemap.xml';
            wp_add_inline_script('baiduseo.js', 'var baiduseo_wztkj_url="' . esc_js(plugins_url('', BAIDUSEO_FILE)) . '/inc/admin",baiduseo_nonce="' . esc_attr(wp_create_nonce('baiduseo')) . '",baiduseo_ajax="' . esc_url(admin_url('admin-ajax.php')) . '",baiduseo_tag ="' . esc_url(admin_url('edit-tags.php?taxonomy=post_tag')) . '",baiduseo_url="' . esc_url($url1) . '",baiduseo_yindao=' . (int)$baiduseo_yindao . ',baiduseo_v="' . esc_url($baiduseo_version) . '",baiduseo_indexnow="' . esc_attr($baiduseo_indexnow) . '",baiduseo_google="' . esc_url($baiduseo_google) . '",baiduseo_aiarticle="'.esc_url($baiduseo_aiarticle).'",baiduseo_page_on_front=' . (int)get_option('page_on_front') . ';', 'before');
            return;
        }
        if (!in_array($hook, ['post.php', 'post-new.php'], true)) return;
        $baiduseo_tag = get_option('baiduseo_tag');
        if (!isset($baiduseo_tag['auto']) || (int)$baiduseo_tag['auto'] !== 0) return;
        $post_id = isset($_GET['post']) ? (int)$_GET['post'] : 0;
        if (!$post_id) return;
        $post = get_post($post_id);
        if (!$post) return;
        $taxonomy = self::baiduseo_get_post_tag_taxonomy($post->post_type);
        if (!$taxonomy) return;
        $taxonomy_object = get_taxonomy($taxonomy);
        wp_enqueue_script('baiduseo-post-tag-recommend', plugin_dir_url(BAIDUSEO_FILE) . 'inc/admin/assets/baiduseo-post-tag-recommend.js', array(), BAIDUSEO_VERSION, true);
        wp_add_inline_script('baiduseo-post-tag-recommend', 'window.baiduseoPostTagRecommend=' . wp_json_encode([
            'ajaxUrl' => admin_url('admin-ajax.php'),
            'nonce' => wp_create_nonce('baiduseo'),
            'postId' => $post_id,
            'taxonomy' => $taxonomy,
            'restBase' => $taxonomy_object && !empty($taxonomy_object->rest_base) ? $taxonomy_object->rest_base : $taxonomy,
            'label' => $taxonomy_object && !empty($taxonomy_object->labels->name) ? $taxonomy_object->labels->name : '标签',
            'tagLimit' => self::baiduseo_get_tag_limit($baiduseo_tag),
        ]) . ';', 'before');
    }
    public  function baiduseo_plugin_action_links($links)
    {
        $links[] = '<a href="' . admin_url('admin.php?page=baiduseo&nonce=' . esc_attr(wp_create_nonce('baiduseo'))) . '">设置</a>';
        return $links;
    }
    public function baiduseo_articlepublish_ts($post_ID, $post, $update)
    {
        $baiduseo_wzt_log = baiduseo_kp::baiduseo_wzt_log();
        if (!$baiduseo_wzt_log) {
            return;
        }
        if (wp_is_post_autosave($post_ID) || wp_is_post_revision($post_ID)) {
            return;
        }

        if ($post->post_status !== 'publish') {
            return;
        }

        baiduseo_cron_ts::enqueue($post_ID);
    }
    private static function baiduseo_get_tag_limit($tag_config)
    {
        if (!is_array($tag_config) || !isset($tag_config['num'])) {
            return 0;
        }
        $limit = (int)$tag_config['num'];
        return $limit > 0 && $limit != 11 ? $limit : 0;
    }
    public static function baiduseo_get_post_tag_taxonomy($post_type)
    {
        $taxonomies = get_object_taxonomies($post_type, 'names');
        foreach ($taxonomies as $tax) {
            if (!is_taxonomy_hierarchical($tax)) {
                return $tax;
            }
        }
        return '';
    }
    public static function baiduseo_get_post_tag_recommendations($post_ID, $ignored_ids = [], $content_override = [])
    {
        global $wpdb;
        $post = get_post($post_ID);
        if (!$post) {
            return [];
        }
        $current_taxonomy = self::baiduseo_get_post_tag_taxonomy($post->post_type);
        if (!$current_taxonomy) {
            return [];
        }
        $tags = $wpdb->get_results($wpdb->prepare(
            "SELECT a.term_id,a.name,b.term_taxonomy_id,b.taxonomy,b.count FROM {$wpdb->terms} as a LEFT JOIN {$wpdb->term_taxonomy} as b ON a.term_id=b.term_id WHERE b.taxonomy=%s",
            $current_taxonomy
        ), ARRAY_A);
        if (!$tags) {
            return [];
        }
        $existing_ids = wp_get_object_terms($post_ID, $current_taxonomy, ['fields' => 'ids']);
        $existing_ids = is_array($existing_ids) ? array_map('intval', $existing_ids) : [];
        $tag_limit = self::baiduseo_get_tag_limit(get_option('baiduseo_tag'));
        $remaining_limit = $tag_limit ? $tag_limit - count($existing_ids) : 0;
        if ($tag_limit && $remaining_limit <= 0) {
            return [];
        }
        $ignored_ids = is_array($ignored_ids) ? array_map('intval', $ignored_ids) : [];
        $title = isset($content_override['title']) ? sanitize_text_field(wp_unslash($content_override['title'])) : $post->post_title;
        $content = isset($content_override['content']) ? wp_kses_post(wp_unslash($content_override['content'])) : $post->post_content;
        $plain_content = wp_strip_all_tags(strip_shortcodes($content));
        $plain_length = mb_strlen($plain_content, 'UTF-8');
        $front_content = $plain_length ? mb_substr($plain_content, 0, (int)ceil($plain_length * 0.3), 'UTF-8') : '';
        $headings = self::baiduseo_get_post_tag_heading_text($content);
        $recent_terms = self::baiduseo_get_recent_post_tag_usage(array_column($tags, 'term_taxonomy_id'));
        usort($tags, function ($a, $b) {
            return (int)$b['count'] <=> (int)$a['count'];
        });
        $total_tags = count($tags);
        $top_limit = (int)ceil($total_tags * 0.2);
        $middle_limit = (int)ceil($total_tags * 0.5);
        $normalized_seen = [];
        $recommendations = [];
        foreach ($tags as $index => $tag) {
            $term_id = (int)$tag['term_id'];
            if (in_array($term_id, $existing_ids, true) || in_array($term_id, $ignored_ids, true)) {
                continue;
            }
            $name = isset($tag['name']) ? trim((string)$tag['name']) : '';
            if (!self::baiduseo_is_valid_post_tag_candidate($name)) {
                continue;
            }
            $normalized_name = self::baiduseo_normalize_post_tag_name($name);
            if (!$normalized_name || isset($normalized_seen[$normalized_name])) {
                continue;
            }
            $content_score = 0;
            $reasons = [];
            if (self::baiduseo_post_tag_text_contains($title, $name)) {
                $content_score += 60;
                $reasons[] = '标题命中';
            }
            if (self::baiduseo_post_tag_text_contains($front_content, $name)) {
                $content_score += 30;
                $reasons[] = '正文前段命中';
            }
            if (self::baiduseo_post_tag_text_contains($headings, $name)) {
                $content_score += 20;
                $reasons[] = '正文标题命中';
            }
            if (!$content_score && !self::baiduseo_post_tag_text_contains($plain_content, $name)) {
                continue;
            }
            $length_score = self::baiduseo_get_post_tag_length_score($name);
            $activity_score = 0;
            if ($index < $top_limit) {
                $activity_score = 10;
                $reasons[] = '热门标签';
            } elseif ($index < $middle_limit) {
                $activity_score = 5;
                $reasons[] = '活跃标签';
            }
            $count = (int)$tag['count'];
            if ($count <= 1 && empty($recent_terms[(int)$tag['term_taxonomy_id']])) {
                $activity_score -= 5;
                $reasons[] = '低活跃降权';
            }
            $score = $content_score + $length_score + $activity_score;
            $normalized_seen[$normalized_name] = true;
            $recommendations[] = [
                'term_id' => $term_id,
                'term_taxonomy_id' => (int)$tag['term_taxonomy_id'],
                'name' => $name,
                'taxonomy' => $tag['taxonomy'],
                'score' => $score,
                'content_score' => $content_score,
                'count' => $count,
                'length' => mb_strlen($name, 'UTF-8'),
                'reasons' => $reasons
            ];
        }
        usort($recommendations, function ($a, $b) {
            if ($a['score'] !== $b['score']) return $b['score'] <=> $a['score'];
            if ($a['content_score'] !== $b['content_score']) return $b['content_score'] <=> $a['content_score'];
            if ($a['count'] !== $b['count']) return $b['count'] <=> $a['count'];
            if ($a['length'] !== $b['length']) return $b['length'] <=> $a['length'];
            return $a['term_id'] <=> $b['term_id'];
        });
        $recommendations = array_map(function ($tag) {
            unset($tag['content_score'], $tag['count'], $tag['length']);
            return $tag;
        }, $recommendations);
        return array_slice($recommendations, 0, $tag_limit ? $remaining_limit : 15);
    }
    private static function baiduseo_normalize_post_tag_name($name)
    {
        $name = trim(wp_strip_all_tags((string)$name));
        $name = preg_replace('/\s+/u', ' ', $name);
        return function_exists('mb_strtolower') ? mb_strtolower($name, 'UTF-8') : strtolower($name);
    }
    private static function baiduseo_is_valid_post_tag_candidate($name)
    {
        $name = trim((string)$name);
        if ($name === '' || mb_strlen($name, 'UTF-8') > 80) {
            return false;
        }
        if ($name !== wp_strip_all_tags($name) || preg_match('/[\x00-\x1F\x7F]/u', $name)) {
            return false;
        }
        $text = preg_replace('/[\p{Han}\p{L}\p{N}]/u', '', $name);
        return mb_strlen($text, 'UTF-8') < mb_strlen($name, 'UTF-8');
    }
    private static function baiduseo_post_tag_text_contains($text, $term)
    {
        $text = self::baiduseo_normalize_post_tag_name($text);
        $term = self::baiduseo_normalize_post_tag_name($term);
        if ($text === '' || $term === '') {
            return false;
        }
        return mb_strpos($text, $term, 0, 'UTF-8') !== false;
    }
    private static function baiduseo_get_post_tag_length_score($name)
    {
        $length = mb_strlen($name, 'UTF-8');
        if ($length >= 9) return 15;
        if ($length >= 5) return 10;
        if ($length >= 3) return 5;
        return 0;
    }
    private static function baiduseo_get_post_tag_heading_text($content)
    {
        if (!preg_match_all('/<h[23][^>]*>(.*?)<\/h[23]>/is', $content, $matches)) {
            return '';
        }
        return wp_strip_all_tags(implode(' ', $matches[1]));
    }
    private static function baiduseo_get_recent_post_tag_usage($term_taxonomy_ids)
    {
        global $wpdb;
        $term_taxonomy_ids = array_values(array_filter(array_map('intval', $term_taxonomy_ids)));
        if (!$term_taxonomy_ids) {
            return [];
        }
        $placeholders = implode(',', array_fill(0, count($term_taxonomy_ids), '%d'));
        $since = gmdate('Y-m-d H:i:s', current_time('timestamp') - 90 * DAY_IN_SECONDS);
        $rows = $wpdb->get_results($wpdb->prepare(
            "SELECT tr.term_taxonomy_id,COUNT(*) as total FROM {$wpdb->term_relationships} tr INNER JOIN {$wpdb->posts} p ON tr.object_id=p.ID WHERE tr.term_taxonomy_id IN ($placeholders) AND p.post_status='publish' AND p.post_date >= %s GROUP BY tr.term_taxonomy_id",
            array_merge($term_taxonomy_ids, [$since])
        ), ARRAY_A);
        $usage = [];
        foreach ($rows as $row) {
            $usage[(int)$row['term_taxonomy_id']] = (int)$row['total'];
        }
        return $usage;
    }
    public function baiduseo_articlepublish($post_ID)
    {
        $baiduseo_wzt_log = baiduseo_kp::baiduseo_wzt_log();
        if (!$baiduseo_wzt_log) {
            return;
        }
        $baiduseo_tag = get_option('baiduseo_tag');
        if (!isset($baiduseo_tag['auto']) || (int)$baiduseo_tag['auto'] !== 1) {
            return;
        }
        $post = get_post($post_ID);
        if (!$post) {
            return;
        }
        $current_taxonomy = self::baiduseo_get_post_tag_taxonomy($post->post_type);
        if (!$current_taxonomy) {
            return;
        }
        global $wpdb;
        if (isset($baiduseo_tag['pp']) && $baiduseo_tag['pp'] == 1) {
            $tags = $wpdb->get_results(
                $wpdb->prepare(
                    'SELECT a.term_id,a.name,b.term_taxonomy_id,b.taxonomy FROM ' . $wpdb->prefix . 'terms as a left join ' . $wpdb->prefix . 'term_taxonomy as b on a.term_id=b.term_id where b.taxonomy=%s ORDER BY LENGTH(a.name) DESC',
                    $current_taxonomy
                ),
                ARRAY_A
            );
        } elseif (isset($baiduseo_tag['pp']) && $baiduseo_tag['pp'] == 2) {
            $tags = $wpdb->get_results(
                $wpdb->prepare(
                    'SELECT a.term_id,a.name,b.term_taxonomy_id,b.taxonomy FROM ' . $wpdb->prefix . 'terms as a left join ' . $wpdb->prefix . 'term_taxonomy as b on a.term_id=b.term_id where b.taxonomy=%s ORDER BY LENGTH(a.name) ASC',
                    $current_taxonomy
                ),
                ARRAY_A
            );
        } else {
            $tags = $wpdb->get_results(
                $wpdb->prepare(
                    'SELECT a.term_id,a.name,b.term_taxonomy_id,b.taxonomy FROM ' . $wpdb->prefix . 'terms as a left join ' . $wpdb->prefix . 'term_taxonomy as b on a.term_id=b.term_id where b.taxonomy=%s',
                    $current_taxonomy
                ),
                ARRAY_A
            );
        }
        if (!$tags) {
            return;
        }
        $hremove_regex = isset($baiduseo_tag['hremove']) && $baiduseo_tag['hremove'] == 1;
        $max_tags = self::baiduseo_get_tag_limit($baiduseo_tag);
        if ($max_tags) {
            $current_count = (int)$wpdb->get_var($wpdb->prepare(
                "SELECT COUNT(*) FROM {$wpdb->prefix}term_relationships tr INNER JOIN {$wpdb->prefix}term_taxonomy tt ON tr.term_taxonomy_id=tt.term_taxonomy_id WHERE tr.object_id=%d AND tt.taxonomy=%s",
                $post_ID,
                $current_taxonomy
            ));
            if ($current_count >= $max_tags) {
                return;
            }
        }
        foreach ($tags as $tag) {
            $term_regex = baiduseo_tag::BaiduSEO_preg($tag['name']);
            if ($hremove_regex) {
                $pattern = '{(?!((<.*?)|(<a.*?)|(<h[1-6].*?>)))(' . $term_regex . ')(?!(([^<>]*?)>)|([^>]*?</a>)|([^>]*?</h[1-6]>))}i';
            } else {
                $pattern = '{(?!((<.*?)|(<a.*?)))(' . $term_regex . ')(?!(([^<>]*?)>)|([^>]*?</a>))}i';
            }
            if (preg_match($pattern, $post->post_content)) {
                $is_attached = $wpdb->get_var($wpdb->prepare(
                    "SELECT COUNT(*) FROM {$wpdb->prefix}term_relationships WHERE object_id = %d AND term_taxonomy_id = %d",
                    $post_ID,
                    $tag['term_taxonomy_id']
                ));
                if (!$is_attached) {
                    $wpdb->insert($wpdb->prefix . "term_relationships", [
                        'object_id' => $post_ID,
                        'term_taxonomy_id' => $tag['term_taxonomy_id']
                    ]);
                    $wpdb->query($wpdb->prepare(
                        "UPDATE {$wpdb->prefix}term_taxonomy SET count = count + 1 WHERE term_taxonomy_id = %d",
                        $tag['term_taxonomy_id']
                    ));
                    if ($max_tags) {
                        $current_count++;
                        if ($current_count >= $max_tags) {
                            break;
                        }
                    }
                }
            }
        }
    }
    public static function baiduseo_url($type = 0)
    {
        if ($type == 1) {
            $url1 = get_option('siteurl');
            $url1 = wp_parse_url($url1);
            $url1 = $url1['scheme'] . '://' . $url1['host'];
            return $url1;
        } else {
            $url1 = get_option('siteurl');
            $url1 = str_replace('https://', '', $url1);
            $url1 = str_replace('http://', '', $url1);
            $url1 = trim($url1, '/');
            $url1 = explode('/', $url1);
            return $url1[0];
        }
    }
    public static function baiduseo_get_token()
    {
        $baiduseo_wzt_token1 = get_option('baiduseo_wzt_token1');
        $baiduseo_wzt_token2 = get_option('baiduseo_wzt_token2');
        $baiduseo_wzt_token3 = get_option('baiduseo_wzt_token3');
        return [$baiduseo_wzt_token1, $baiduseo_wzt_token2, $baiduseo_wzt_token3];
    }
    public static function baiduseo_tongxun()
    {
        $baiduseo_tongxun = get_option('baiduseo_tongxun');
        if ($baiduseo_tongxun !== false) {
            return $baiduseo_tongxun;
        } else {
            $siteurl = get_option('siteurl');
            $code = time() . wp_rand(1, 999999) . $siteurl;
            $code = md5($code);
            add_option('baiduseo_tongxun', $code);
            return $code;
        }
    }
}

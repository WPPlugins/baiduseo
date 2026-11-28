<?php
if (!defined('ABSPATH')) exit;

/** Server-side SEO task credentials and report persistence. Never expose control_token to Vue. */
class baiduseo_seo_task {
    private static function meta() {
        $meta = get_option('baiduseo_wzjc_task');
        return is_array($meta) ? $meta : [];
    }

    private static function locked(callable $work) {
        global $wpdb;
        $key = 'baiduseo-scan:'.sha1(($wpdb->dbname ?? '').'|'.$wpdb->prefix.'|'.baiduseo_common::baiduseo_url(1));
        if ((int)$wpdb->get_var($wpdb->prepare('SELECT GET_LOCK(%s, 0)', $key)) !== 1) {
            throw new RuntimeException('检测任务状态正在更新，请稍后重试。');
        }
        try {
            // Another request may have changed these options before this lock was acquired.
            wp_cache_delete('alloptions', 'options');
            wp_cache_delete('notoptions', 'options');
            foreach (['baiduseo_wzjc_task','baiduseo_wzjc','baiduseo_wzjc_num','baiduseo_wzjc_count'] as $name) {
                wp_cache_delete($name, 'options');
            }
            return $work();
        }
        finally { $wpdb->get_var($wpdb->prepare('SELECT RELEASE_LOCK(%s)', $key)); }
    }

    private static function request($action, array $body) {
        $response = wp_remote_post('https://api.seoceo.cn/api/Wzjc/'.$action, [
            'timeout'=>20, 'body'=>$body
        ]);
        if (is_wp_error($response)) throw new RuntimeException('检测服务暂时无法连接，请稍后重试。');
        $result = json_decode(wp_remote_retrieve_body($response), true);
        $http = wp_remote_retrieve_response_code($response);
        if ($http < 200 || $http >= 300 || !is_array($result) || (int)($result['code'] ?? 0) !== 1) {
            $message = is_array($result) && is_string($result['msg'] ?? null)
                ? sanitize_text_field($result['msg']) : '检测服务返回异常，请稍后重试。';
            throw new RuntimeException(esc_html($message));
        }
        return $result;
    }

    private static function same_task(array $left, array $right) {
        return (string)($left['task_id'] ?? '') === (string)($right['task_id'] ?? '')
            && (string)($left['generation'] ?? '') === (string)($right['generation'] ?? '');
    }

    private static function can_stop(array $meta) {
        return !empty($meta['task_id']) && !empty($meta['generation'])
            && !empty($meta['control_confirmed'])
            && !empty($meta['control_token'])
            && ($meta['url'] ?? '') === baiduseo_common::baiduseo_url(1);
    }

    private static function public_meta(array $meta) {
        return ['task_id'=>$meta['task_id'] ?? '', 'generation'=>$meta['generation'] ?? '',
            'status'=>$meta['status'] ?? '', 'can_stop'=>self::can_stop($meta)];
    }

    public static function start($num) {
        return self::locked(function () use ($num) {
            $meta = self::meta();
            $url = baiduseo_common::baiduseo_url(1);
            // Keep an unacknowledged submission's token, so a timeout can safely be retried.
            if (($meta['url'] ?? '') !== $url) $meta = [];
            $token = $meta['control_token'] ?? bin2hex(random_bytes(32));
            $recover = isset($meta['pending_submission']);
            $pending = $meta['pending_submission'] ?? ['num'=>$num, 'time'=>current_time('Y-m-d H:i:s')];
            $controlled = !empty($meta['control_confirmed']);
            $body = ['url'=>$url, 'num'=>$pending['num'], 'task_id'=>$controlled ? ($meta['task_id'] ?? 0) : 0,
                'generation'=>$controlled ? ($meta['generation'] ?? '') : '', 'control_token'=>$token];
            $meta['url'] = $url;
            $meta['control_token'] = $token;
            $meta['pending_submission'] = $pending;
            update_option('baiduseo_wzjc_task', $meta, false);
            $result = null;
            if ($recover && !empty($meta['control_confirmed'])) {
                // A restart reply may have been lost after the server created a NEW task ID.
                // Present the same private token in the API's idempotent recovery format first.
                $recovered = self::request('add_renwu', array_merge($body, ['task_id'=>0, 'generation'=>'']));
                $found = array_merge(is_array($recovered['data'] ?? null) ? $recovered['data'] : [], $recovered);
                if (!self::same_task($found, $meta) || in_array($found['status'] ?? '', ['running','queued','stopping'], true)) {
                    $result = $recovered;
                }
            }
            if ($result === null) $result = self::request('add_renwu', $body);
            $identity = array_merge(is_array($result['data'] ?? null) ? $result['data'] : [], $result);
            $next = ['url'=>$url, 'control_token'=>$token, 'task_id'=>$identity['task_id'] ?? '',
                'generation'=>$identity['generation'] ?? '', 'status'=>$identity['status'] ?? 'running',
                'control_confirmed'=>!empty($identity['task_id']) && !empty($identity['generation'])];
            $previous = get_option('baiduseo_wzjc_num');
            $reused = !empty($next['task_id']) && self::same_task($next, $meta) && is_array($previous);
            update_option('baiduseo_wzjc_task', $next, false);
            update_option('baiduseo_wzjc_num', $reused ? $previous : $pending);
            update_option('baiduseo_wzjc', 0);
            return array_merge(['code'=>1, 'msg'=>'提交成功'], self::public_meta($next));
        });
    }

    public static function read() {
        global $wpdb;
        $state = get_option('baiduseo_wzjc');
        if ($state === false) return ['code'=>0, 'msg'=>'未进行检测过'];
        $meta = self::meta();
        if ((int)$state === 1) {
            return self::locked(function () use ($wpdb) {
                // Recheck after acquiring the lock: another admin may have restarted the scan.
                if ((int)get_option('baiduseo_wzjc') !== 1) {
                    throw new RuntimeException('检测任务已更新，请重新读取。');
                }
                $meta = self::meta();
                if (empty($meta['status'])) $meta['status'] = 'completed';
                return array_merge((array)get_option('baiduseo_wzjc_count'),
                    (array)get_option('baiduseo_wzjc_num'), self::public_meta($meta),
                    ['code'=>1, 'list'=>$wpdb->get_results('SELECT * FROM '.$wpdb->prefix.'baiduseo_wzjc', ARRAY_A)]);
            });
        }
        $body = ['url'=>baiduseo_common::baiduseo_url(1)];
        if (!empty($meta['task_id'])) {
            $body['task_id'] = $meta['task_id'];
            $body['generation'] = $meta['generation'] ?? '';
        }
        $result = self::request('get_wzjc', $body);
        if (!is_array($result['data'] ?? null)) throw new RuntimeException('未返回有效检测报告。');
        $data = $result['data'];
        foreach (['task_id', 'generation', 'status'] as $key) {
            if (isset($result[$key])) $data[$key] = $result[$key];
        }
        if (!empty($meta['task_id']) && !self::same_task($data, $meta)) {
            throw new RuntimeException('检测任务已变化，请刷新后重试。');
        }
        return self::locked(function () use ($data, $meta) {
            $current = self::meta();
            if (!self::same_task($current, $meta) || ($current['status'] ?? '') !== ($meta['status'] ?? '')) {
                throw new RuntimeException('检测任务已更新，请重新读取。');
            }
            return self::save_report($data, $current);
        });
    }

    private static function save_report(array $data, array $meta) {
        global $wpdb;
        $status = $data['status'] ?? (isset($data['list']) ? 'completed' : 'running');
        if (!in_array($status, ['running','queued','stopping','stopped','completed','failed'], true)) {
            throw new RuntimeException('检测状态不正确，请重新读取。');
        }
        $terminal = in_array($status, ['stopped','completed','failed'], true);
        if ($terminal && !is_array($data['list'] ?? null)) throw new RuntimeException('检测报告尚未返回，请重新读取。');
        $counts = [];
        foreach (['url_count','error_count','error_leixing'] as $key) $counts[$key] = max(0, (int)($data[$key] ?? 0));
        $meta['status'] = $status;
        // Discover legacy identity for display only; a public report cannot grant control rights.
        foreach (['task_id','generation'] as $key) if (isset($data[$key])) $meta[$key] = $data[$key];
        if ($terminal) {
            if ($wpdb->query('START TRANSACTION') === false) throw new RuntimeException('检测结果保存失败。');
            try {
                if ($wpdb->query('DELETE FROM '.$wpdb->prefix.'baiduseo_wzjc') === false) throw new RuntimeException('检测结果保存失败。');
                foreach ($data['list'] as $row) {
                    if (!is_array($row) || $wpdb->insert($wpdb->prefix.'baiduseo_wzjc', [
                        'url'=>sanitize_url($row['url'] ?? ''), 'content'=>sanitize_text_field($row['content'] ?? ''),
                        'level'=>(int)($row['level'] ?? 0), 'txt'=>sanitize_text_field($row['txt'] ?? ''),
                        'url1'=>sanitize_url($row['url1'] ?? '')
                    ]) === false) throw new RuntimeException('检测结果保存失败。');
                }
                if ($wpdb->query('COMMIT') === false) throw new RuntimeException('检测结果保存失败。');
            } catch (Throwable $error) { $wpdb->query('ROLLBACK'); throw $error; }
        }
        update_option('baiduseo_wzjc_count', $counts);
        update_option('baiduseo_wzjc_task', $meta, false);
        if ($terminal) update_option('baiduseo_wzjc', 1);
        $out = array_merge($counts, (array)get_option('baiduseo_wzjc_num'), self::public_meta($meta),
            ['code'=>$terminal ? 1 : 2]);
        if (isset($data['num'])) $out['num'] = max(1, (int)$data['num']);
        if ($terminal) $out['list'] = $data['list'];
        return $out;
    }

    public static function stop($task_id, $generation) {
        $ack = self::locked(function () use ($task_id, $generation) {
            $meta = self::meta();
            if (!self::can_stop($meta)) throw new RuntimeException('该任务由旧版创建，暂不支持停止；新建检测任务后即可使用。');
            if (!self::same_task($meta, ['task_id'=>$task_id, 'generation'=>$generation])) {
                throw new RuntimeException('检测任务已变化，请刷新后重试。');
            }
            $result = self::request('stop_renwu', ['url'=>$meta['url'], 'task_id'=>$meta['task_id'],
                'generation'=>$meta['generation'], 'control_token'=>$meta['control_token']]);
            $identity = array_merge(is_array($result['data'] ?? null) ? $result['data'] : [], $result);
            if (!self::same_task($identity, $meta) || !in_array($identity['status'] ?? '', ['stopping','stopped','completed'], true)) {
                throw new RuntimeException('停止未确认，请重新读取检测状态。');
            }
            $meta['status'] = $identity['status'];
            update_option('baiduseo_wzjc_task', $meta, false);
            update_option('baiduseo_wzjc', 0);
            return self::public_meta($meta);
        });
        try { return self::read(); }
        catch (RuntimeException $error) {
            // Stop was acknowledged, but never invent an empty final report if its read fails.
            return array_merge((array)get_option('baiduseo_wzjc_count'), (array)get_option('baiduseo_wzjc_num'),
                $ack, ['code'=>1, 'status'=>'stopping', 'msg'=>'停止请求已受理，正在读取检测结果。']);
        }
    }
}

<?php
if (!defined('ABSPATH')) exit;

class baiduseo_original {
    private const API = 'https://api.seoceo.cn/api/wyc/';
    private const REQUEST_WINDOW = 3600;
    private const RESULT_WINDOW = 86400;
    private const SYNC_BATCH_SIZE = 50;

    public static function submit($post_id, $content, $manual, $settings = [], $free = false) {
        $message = baiduseo_cron::with_lock('original_post_' . $post_id, function () use ($post_id, $content, $manual, $settings, $free) {
            $previous = get_post_meta($post_id, 'baiduseo', true);
            $previous = is_array($previous) ? $previous : [];
            if (self::waiting($previous)) {
                return '这篇文章已有原创检测任务，请等待结果';
            }
            // Automatic detection only submits articles with no history. Manual requests
            // can retry expired tasks and preserve the last successful report.
            if (!$manual && $previous) {
                return '这篇文章已提交过原创检测';
            }
            if ($free && !self::adjust_free_quota(-1)) {
                return '当日服务器压力大，请明天再试';
            }
            $submitted = time();
            $body = [
                'id' => $post_id,
                'content' => $content,
                'url' => get_option('siteurl'),
                'like' => $manual ? 9 : 0,
                'tongxun' => baiduseo_common::baiduseo_tongxun(),
            ];
            if (!$manual) {
                $body += ['auto' => (int)!empty($settings['gx']), 'wyc_nums' => (int)($settings['wyc_min'] ?? 0)];
            }
            // Record the attempt before sending it, so a worker killed after transmission
            // still gives the sync task a chance to recover the response.
            $attempt = array_merge($previous, [
                'status' => 4,
                'tjtime' => current_time('Y/m/d H:i:s'),
                'submitted_at' => $submitted,
                'content_hash' => self::fingerprint($content),
            ]);
            unset($attempt['rewrite_at']);
            if (!update_post_meta($post_id, 'baiduseo', wp_slash($attempt))) {
                if ($free) {
                    self::adjust_free_quota(1, $submitted);
                }
                return '无法保存检测请求，请稍后重试';
            }
            $response = wp_remote_post(self::API . 'wp_wyc', [
                'timeout' => $manual ? 12 : 6,
                'redirection' => 0,
                'body' => $body,
            ]);
            if (!is_wp_error($response) && wp_remote_retrieve_response_code($response) === 200) {
                $body = trim(wp_remote_retrieve_body($response));
                if ($body === '1') {
                    $attempt['status'] = 2;
                    if (update_post_meta($post_id, 'baiduseo', wp_slash($attempt))) {
                        return '';
                    }
                    // The uncertain state can still be reconciled with the remote result.
                }
                if ($body === '0') {
                    if ($previous) {
                        update_post_meta($post_id, 'baiduseo', wp_slash($previous));
                    } else {
                        delete_post_meta($post_id, 'baiduseo');
                    }
                    if ($free) {
                        self::adjust_free_quota(1, $submitted);
                    }
                    return '原创检测服务暂未接受请求，请稍后再试';
                }
            }
            return '暂未确认提交结果，系统会继续同步，请稍后查看';
        });
        return $message ?? '这篇文章正在提交，请稍后查看';
    }

    private static function adjust_free_quota($change, $reservation_time = 0) {
        return baiduseo_cron::with_lock('original_quota', static function () use ($change, $reservation_time) {
            $quota = get_option('baiduseo_jifen');
            $today = current_datetime()->setTime(0, 0)->getTimestamp();
            if ($reservation_time && $reservation_time < $today) {
                return true;
            }
            if (!is_array($quota) || (int)($quota['addtime'] ?? 0) < $today) {
                $quota = ['sy' => 3, 'kc_total' => 0];
            }
            if ((int)($quota['sy'] ?? 0) + $change < 0) {
                return false;
            }
            $quota['sy'] = min(3, (int)$quota['sy'] + $change);
            $quota['kc_total'] = max(0, (int)($quota['kc_total'] ?? 0) - $change);
            $quota['addtime'] = time();
            return update_option('baiduseo_jifen', $quota);
        }) === true;
    }

    public static function rewrite($post_id, $content) {
        $message = baiduseo_cron::with_lock('original_post_' . $post_id, function () use ($post_id, $content) {
            $meta = get_post_meta($post_id, 'baiduseo', true);
            $meta = is_array($meta) ? $meta : [];
            if (self::waiting($meta)) {
                return '这篇文章已有原创检测或智改任务';
            }
            $meta['status'] = 3;
            $meta['rewrite_at'] = time();
            $meta['tjtime'] = current_time('Y/m/d H:i:s');
            unset($meta['submitted_at'], $meta['content_hash']);
            if (!update_post_meta($post_id, 'baiduseo', wp_slash($meta))) {
                return '无法保存智改请求，请稍后重试';
            }
            $response = wp_remote_post('https://wyc.seoceo.cn/api/wyc/wyc_50', [
                'timeout' => 12,
                'redirection' => 0,
                'body' => [
                    'ID' => $post_id,
                    'post_content' => $content,
                    'url' => get_option('siteurl'),
                    'tongxun' => baiduseo_common::baiduseo_tongxun(),
                ],
            ]);
            $result = !is_wp_error($response) && wp_remote_retrieve_response_code($response) === 200
                ? json_decode(wp_remote_retrieve_body($response), true) : null;
            if ((int)($result['wp_id'] ?? 0) === $post_id && is_string($result['content'] ?? null) && $result['content'] !== '') {
                // A late rewrite must not replace edits made while the service was working.
                global $wpdb;
                $saved = $wpdb->query($wpdb->prepare(
                    "UPDATE {$wpdb->posts} SET post_content = %s WHERE ID = %d AND BINARY post_content = BINARY %s",
                    wp_kses_post($result['content']),
                    $post_id,
                    $content
                ));
                if ($saved > 0) {
                    clean_post_cache($post_id);
                    return '';
                }
                return '已收到智改结果，文章内容未自动覆盖，请查看检测报告';
            }
            return '暂未确认智改结果，系统会继续同步，请稍后查看';
        });
        return $message ?? '这篇文章正在提交，请稍后查看';
    }

    public static function waiting($meta) {
        $status = (int)($meta['status'] ?? 0);
        if (!in_array($status, [2, 3, 4], true)) {
            return false;
        }
        $time = (int)($meta['submitted_at'] ?? $meta['rewrite_at'] ?? 0);
        if (!$time && !empty($meta['tjtime'])) {
            $time = self::timestamp($meta['tjtime'], wp_timezone());
        }
        $window = $status === 4 ? self::REQUEST_WINDOW : self::RESULT_WINDOW;
        return $time > 0 && time() - $time < $window;
    }

    public static function sync() {
        global $wpdb;
        baiduseo_cron::with_lock('original_sync', function () use ($wpdb) {
            if (get_transient('baiduseo_wyc_sync_lock')) {
                return;
            }
            $pending = [];
            foreach ([2, 3, 4] as $status) {
                $pending[] = '%' . $wpdb->esc_like('s:6:"status";i:' . $status . ';') . '%';
                $pending[] = '%' . $wpdb->esc_like('s:6:"status";s:1:"' . $status . '";') . '%';
            }
            $post_ids = $wpdb->get_col($wpdb->prepare(
                "SELECT DISTINCT post_id FROM {$wpdb->postmeta} WHERE meta_key = 'baiduseo' AND
                 (meta_value LIKE %s OR meta_value LIKE %s OR meta_value LIKE %s OR
                  meta_value LIKE %s OR meta_value LIKE %s OR meta_value LIKE %s)",
                $pending
            ));
            if (!$post_ids) {
                return;
            }
            set_transient('baiduseo_wyc_sync_lock', 1, 30);
            $site_url = get_option('siteurl');
            foreach (array_chunk($post_ids, self::SYNC_BATCH_SIZE) as $batch) {
                if (!self::sync_batch($site_url, $batch)) {
                    update_option('baiduseo_original_sync_error', time(), false);
                    return;
                }
            }
            delete_option('baiduseo_original_sync_error');
        });
    }

    private static function sync_batch($site_url, array $post_ids) {
        $response = wp_remote_post(self::API . 'wyc_tongbu_pending', [
            'timeout' => 10,
            'redirection' => 0,
            'body' => ['url' => $site_url, 'wp_ids' => implode(',', $post_ids)],
        ]);
        if (is_wp_error($response) || wp_remote_retrieve_response_code($response) !== 200) {
            return false;
        }
        $results = json_decode(wp_remote_retrieve_body($response), true);
        if (!is_array($results) || array_values($results) !== $results) {
            return false;
        }

        $pending = array_fill_keys($post_ids, true);
        foreach ($results as $result) {
            if (!is_array($result)) {
                continue;
            }
            $id = (int)($result['wp_id'] ?? 0);
            if (!isset($pending[$id]) || empty($result['endtime'])
                || !is_numeric($result['yc'] ?? null) || !is_numeric($result['num'] ?? null)) {
                continue;
            }
            if (self::save_result($id, $result) === true) {
                unset($pending[$id]);
            }
        }
        return true;
    }

    private static function save_result($id, $result) {
        return baiduseo_cron::with_lock('original_post_' . $id, function () use ($id, $result) {
            $meta = get_post_meta($id, 'baiduseo', true);
            if (!is_array($meta) || !in_array((int)($meta['status'] ?? 0), [2, 3, 4], true)) {
                return false;
            }
            $remote_id = (int)($result['id'] ?? 0);
            $previous_id = (int)($meta['remote_id'] ?? 0);
            $rewriting = (int)$meta['status'] === 3;
            if ($remote_id && ($remote_id < $previous_id || (!$rewriting && $remote_id === $previous_id))) {
                return false;
            }
            $remote_timezone = new DateTimeZone('Asia/Shanghai');
            $started = self::timestamp($result['addtime'] ?? '', $remote_timezone);
            $finished = self::timestamp($result['endtime'], $remote_timezone);
            $submitted = (int)($meta['submitted_at'] ?? 0);
            $rewrite_at = (int)($meta['rewrite_at'] ?? 0);
            if (!$finished || ($submitted && (!$started || $started < $submitted
                || !is_string($result['content'] ?? null)
                || !hash_equals($meta['content_hash'] ?? '', self::fingerprint($result['content']))))) {
                return false;
            }
            if ($rewrite_at && $finished < $rewrite_at) {
                return false;
            }
            if (!$submitted && !$rewrite_at && !empty($meta['tjtime'])
                && ($started ?: $finished) < self::timestamp($meta['tjtime'], wp_timezone())) {
                return false;
            }
            if (!empty($meta['addtime']) && $finished <= self::timestamp($meta['addtime'], $remote_timezone)) {
                return false;
            }
            $updated = array_merge($meta, [
                'content_edit' => wp_kses_post($result['content_edit'] ?? ''),
                'status' => 1,
                'yc' => (int)$result['yc'],
                'num' => (int)$result['num'],
                'addtime' => sanitize_text_field($result['endtime']),
                'hyc' => (int)($result['hyc'] ?? 0),
                'gx_status' => (int)($result['gx_status'] ?? 0),
                'kouchu' => sanitize_text_field($result['kouchu'] ?? 0),
            ]);
            if ($remote_id) {
                $updated['remote_id'] = $remote_id;
            }
            unset($updated['submitted_at'], $updated['content_hash'], $updated['rewrite_at']);
            return update_post_meta($id, 'baiduseo', wp_slash($updated), $meta);
        });
    }

    private static function timestamp($value, DateTimeZone $timezone) {
        if (!is_string($value) || $value === '') {
            return 0;
        }
        $date = DateTimeImmutable::createFromFormat('!Y-m-d H:i:s', str_replace('/', '-', $value), $timezone);
        return $date ? $date->getTimestamp() : 0;
    }

    private static function fingerprint($content) {
        // The current API removes supplementary Unicode characters before storing content.
        return hash('sha256', preg_replace('/[\x{10000}-\x{10FFFF}]/u', '', $content) ?? $content);
    }
}

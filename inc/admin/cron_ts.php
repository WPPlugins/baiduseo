<?php
if(!defined('ABSPATH'))exit;

class baiduseo_cron_ts{
    private const QUEUE_OPTION = 'baiduseo_my_minute_task';

    public function init(){
        if (!wp_next_scheduled('baiduseo_my_minute_task_hook')) {
            wp_schedule_event(current_time('timestamp',1), 'baiduseo_every_minute', 'baiduseo_my_minute_task_hook');
        }
        add_action('baiduseo_my_minute_task_hook', [$this,'baiduseo_my_minute_task']);
    }

    private static function read_queue() {
        global $wpdb;
        return $wpdb->get_row($wpdb->prepare(
            "SELECT option_id, option_value FROM {$wpdb->options} WHERE option_name = %s",
            self::QUEUE_OPTION
        ), ARRAY_A);
    }

    private static function decode_queue($snapshot) {
        $tasks = json_decode((string) $snapshot, true);
        if (!is_array($tasks) && is_serialized($snapshot)) {
            $tasks = @unserialize($snapshot, ['allowed_classes' => false]);
        }
        return is_array($tasks) ? $tasks : [];
    }

    public static function enqueue($post_id) {
        global $wpdb;
        $post_id = (int) $post_id;
        for ($attempt = 0; $attempt < 3; $attempt++) {
            $snapshot = self::read_queue();
            $tasks = self::decode_queue($snapshot['option_value'] ?? '');
            if (in_array($post_id, $tasks)) {
                return;
            }
            $tasks[] = $post_id;
            if ($snapshot === null) {
                $written = $wpdb->query($wpdb->prepare(
                    "INSERT INTO {$wpdb->options} (option_name, option_value, autoload)
                     VALUES (%s, %s, 'no') ON DUPLICATE KEY UPDATE option_name = option_name",
                    self::QUEUE_OPTION,
                    serialize($tasks)
                ));
            } else {
                $written = $wpdb->query($wpdb->prepare(
                    "UPDATE {$wpdb->options} SET option_value = %s, autoload = 'no'
                     WHERE option_id = %d AND option_name = %s AND BINARY option_value = %s",
                    serialize($tasks),
                    $snapshot['option_id'],
                    self::QUEUE_OPTION,
                    $snapshot['option_value']
                ));
            }
            if ($written !== 0) {
                return;
            }
        }
    }

    public function baiduseo_my_minute_task() {
        global $wpdb;

        $snapshot = self::read_queue();
        if ($snapshot === null) {
            return;
        }
        // Deleting the exact snapshot claims it before any outbound request.
        $claimed = $wpdb->query($wpdb->prepare(
            "DELETE FROM {$wpdb->options} WHERE option_id = %d AND option_name = %s AND BINARY option_value = %s",
            $snapshot['option_id'],
            self::QUEUE_OPTION,
            $snapshot['option_value']
        ));
        if ($claimed !== 1) {
            return;
        }
        wp_cache_delete(self::QUEUE_OPTION, 'options');
        wp_cache_delete('alloptions', 'options');

        $tasks = self::decode_queue($snapshot['option_value']);
        $settings = get_option('baiduseo_zz');
        if (!$tasks || !isset($settings['status']) || !is_string($settings['status'])
            || strpos($settings['status'], '1') === false
            || !baiduseo_kp::baiduseo_wzt_log()) {
            return;
        }

        if (empty($settings['pingtai']) || !is_string($settings['pingtai'])) {
            return;
        }
        $platforms = array_unique(array_map('trim', explode(',', $settings['pingtai'])));
        $seen_urls = [];
        foreach ($tasks as $post_id) {
            if ((!is_int($post_id) && !is_string($post_id)) || (int) $post_id <= 0) {
                continue;
            }
            $url = get_permalink((int) $post_id);
            if (!$url || isset($seen_urls[$url])) {
                continue;
            }
            $seen_urls[$url] = true;
            $urls = [$url];

            foreach ($platforms as $platform) {
                if (in_array($platform, ['5', '6', '7', '8', '9', '10'], true)) {
                    baiduseo_zz::indexnow($urls, 0, 0, $platform);
                }
            }
            if (in_array('1', $platforms, true)) {
                baiduseo_zz::bdts($urls);
            }
            if (in_array('2', $platforms, true)) {
                baiduseo_zz::bing($urls);
            }
            if (in_array('4', $platforms, true)) {
                baiduseo_zz::google($url);
            }
        }
    }
}

<?php
if (!defined('ABSPATH')) exit;

class baiduseo_media_cleanup {
    private const REPORT_ARG = 'baiduseo_media_cleanup';

    private $candidates = [];
    private $pending = [];
    private $report = ['deleted' => 0, 'shared' => 0, 'failed' => 0, 'bytes' => 0];

    public function init() {
        if (is_admin()) {
            add_action('admin_notices', [$this, 'show_report']);
        }
        if (empty(get_option('baiduseo_youhua')['post_thumb'])) {
            return;
        }
        add_action('before_delete_post', [$this, 'collect']);
        add_action('after_delete_post', [$this, 'after_delete']);
        if (is_admin()) {
            add_filter('wp_redirect', [$this, 'report_on_redirect']);
            add_action('shutdown', [$this, 'flush']);
        }
    }

    public function collect($post_id) {
        global $wpdb;
        $post = get_post($post_id);
        if (!$post || in_array($post->post_type, ['attachment', 'revision'], true)) {
            return;
        }
        $ids = $wpdb->get_col($wpdb->prepare(
            "SELECT ID FROM {$wpdb->posts} WHERE post_parent = %d
             AND post_type = 'attachment' AND post_mime_type LIKE %s",
            $post_id,
            'image/%'
        ));
        $this->candidates[get_current_blog_id()][$post_id] = $wpdb->last_error !== '' ? null :
            array_filter(array_map('intval', array_merge($ids, [get_post_thumbnail_id($post_id)])));
    }

    public function after_delete($post_id) {
        global $pagenow;
        $site_id = get_current_blog_id();
        if (!array_key_exists($post_id, $this->candidates[$site_id] ?? [])) {
            return;
        }
        $ids = $this->candidates[$site_id][$post_id];
        unset($this->candidates[$site_id][$post_id]);
        if ($ids === null) {
            $this->report['failed']++;
            return;
        }
        foreach ($ids as $id) {
            $this->pending[$site_id][$id] = $id;
        }
        // edit.php redirects after processing the whole bulk selection.
        if (!is_admin() || $pagenow !== 'edit.php') {
            $this->flush();
        }
    }

    public function flush() {
        $site_id = get_current_blog_id();
        $ids = $this->pending[$site_id] ?? [];
        unset($this->pending[$site_id]);
        foreach (array_chunk($ids, 20) as $batch) {
            $this->clean_batch($batch);
        }
    }

    private function clean_batch($ids) {
        $images = [];
        update_meta_cache('post', $ids);
        foreach ($ids as $id) {
            $attachment = get_post($id);
            if (!$attachment || !wp_attachment_is_image($id)) {
                continue;
            }
            if ($attachment->post_parent && get_post($attachment->post_parent)) {
                $this->report['shared']++;
                continue;
            }
            $files = $this->attachment_files($id);
            if ($files === null) {
                $this->report['failed']++;
                continue;
            }
            $images[$id] = $files;
        }
        if (!$images) {
            return;
        }
        $protected = $this->protected_images($images);
        if ($protected === null) {
            $this->report['failed'] += count($images);
            return;
        }
        foreach ($images as $id => $files) {
            if (isset($protected[$id])) {
                $this->report['shared']++;
                continue;
            }
            $deleted = wp_delete_attachment($id, true);
            $remaining = false;
            foreach ($files as $file) {
                clearstatcache(true, $file['path']);
                if (file_exists($file['path']) || is_link($file['path'])) {
                    $remaining = true;
                } else {
                    $this->report['bytes'] += $file['bytes'];
                }
            }
            $this->report[$deleted && !is_wp_error($deleted) && !$remaining ? 'deleted' : 'failed']++;
        }
    }

    private function attachment_files($id) {
        $uploads = wp_get_upload_dir();
        $base = realpath($uploads['basedir']);
        $main = get_attached_file($id, true);
        if (!$base || !is_string($main) || !$main) {
            return null;
        }
        $base = trailingslashit(wp_normalize_path($base));
        $main = wp_normalize_path($main);
        if (strpos($main, $base) !== 0 || preg_match('~(?:^|/)\.\.?(?:/|$)~', $main)) {
            return null;
        }
        $directory = trailingslashit(dirname($main));
        $meta = wp_get_attachment_metadata($id);
        $backups = get_post_meta($id, '_wp_attachment_backup_sizes', true);
        $files = [$main];
        foreach ($meta['sizes'] ?? [] as $size) {
            if (!empty($size['file'])) {
                $files[] = $directory . wp_basename($size['file']);
            }
        }
        foreach (['thumb', 'original_image', 'source_image', 'animated_video', 'animated_video_poster'] as $key) {
            if (!empty($meta[$key]) && is_string($meta[$key])) {
                $files[] = $directory . wp_basename($meta[$key]);
            }
        }
        foreach (is_array($backups) ? $backups : [] as $size) {
            if (!empty($size['file'])) {
                $files[] = $directory . wp_basename($size['file']);
            }
        }
        $result = [];
        foreach (array_unique($files) as $file) {
            clearstatcache(true, $file);
            $path = realpath($file);
            if (is_link($file) || ($path !== false && strpos(wp_normalize_path($path), $base) !== 0)) {
                return null;
            }
            $size = is_file($file) ? filesize($file) : 0;
            if ($size === false || ($path !== false && !is_file($file))) {
                return null;
            }
            $result[] = ['relative' => substr($file, strlen($base)), 'path' => $file, 'bytes' => $size];
        }
        return $result;
    }

    private function protected_images($images) {
        global $wpdb;
        $ids = array_keys($images);
        $slots = implode(',', array_fill(0, count($ids), '%s'));
        $featured = $wpdb->get_col($wpdb->prepare(
            "SELECT DISTINCT m.meta_value FROM {$wpdb->postmeta} m
             JOIN {$wpdb->posts} p ON p.ID = m.post_id
             WHERE m.meta_key = '_thumbnail_id' AND m.meta_value IN ({$slots})",
            $ids
        ));
        if ($wpdb->last_error !== '') {
            return null;
        }
        $protected = array_fill_keys(array_map('intval', $featured), true);
        foreach ([get_option('site_icon'), get_theme_mod('custom_logo'), get_option('woocommerce_placeholder_image')] as $id) {
            $protected[(int)$id] = true;
        }
        $alternatives = implode('|', $ids);
        $gallery = $wpdb->get_col($wpdb->prepare(
            "SELECT DISTINCT m.meta_value FROM {$wpdb->postmeta} m
             JOIN {$wpdb->posts} p ON p.ID = m.post_id
             WHERE m.meta_key = '_product_image_gallery' AND m.meta_value REGEXP %s",
            '(^|,)[[:space:]]*(' . $alternatives . ')[[:space:]]*(,|$)'
        ));
        if ($wpdb->last_error !== '') {
            return null;
        }
        foreach ($gallery as $list) {
            foreach (explode(',', $list) as $id) {
                $protected[(int)$id] = true;
            }
        }
        $images = array_diff_key($images, $protected);
        if (!$images) {
            return $protected;
        }
        $files = [];
        $patterns = ['content' => [], 'builder' => []];
        foreach ($images as $id => $names) {
            $paths = [];
            foreach ($names as $file) {
                foreach ([$file['relative'], $file['path']] as $path) {
                    $files[$path][$id] = true;
                }
                $paths[] = $file['relative'];
                $paths[] = implode('/', array_map('rawurlencode', explode('/', $file['relative'])));
            }
            $path_pattern = implode('|', array_map(static fn ($path) => preg_quote($path, '~'), array_unique($paths)));
            $json_id = '"id"[[:space:]]*:[[:space:]]*"?';
            $serialized_id = 's:2:"id";(i:|s:[0-9]+:")';
            $boundary = '([^0-9]|$)';
            $shortcode = "\\[gallery[^]]*(ids|include)[[:space:]]*=[[:space:]]*[\"']?([[:space:]]*[0-9]+[[:space:]]*,)*[[:space:]]*";
            $patterns['content'][$id] = "(wp-image-|attachment_|{$json_id}|{$shortcode}){$id}{$boundary}|{$path_pattern}";
            $patterns['builder'][$id] = "({$json_id}|{$serialized_id}){$id}{$boundary}|{$path_pattern}";
        }
        $paths = array_keys($files);
        $slots = implode(',', array_fill(0, count($paths), '%s'));
        $aliases = $wpdb->get_results($wpdb->prepare(
            "SELECT m.post_id, m.meta_value FROM {$wpdb->postmeta} m
             JOIN {$wpdb->posts} p ON p.ID = m.post_id
             WHERE m.meta_key = '_wp_attached_file' AND REPLACE(m.meta_value, %s, '/') IN ({$slots})",
            array_merge(['\\'], $paths)
        ), ARRAY_A);
        if ($wpdb->last_error !== '') {
            return null;
        }
        foreach ($aliases as $alias) {
            $path = wp_normalize_path($alias['meta_value']);
            foreach ($files[$path] ?? [] as $id => $present) {
                if ($id !== (int)$alias['post_id']) {
                    $protected[$id] = true;
                }
            }
        }
        foreach ($patterns as $source => $matches) {
            if (!$this->find_references($source, $matches, $protected)) {
                return null;
            }
        }
        return $protected;
    }

    private function find_references($source, $patterns, &$protected) {
        global $wpdb;
        $cursor = 0;
        while ($patterns = array_diff_key($patterns, $protected)) {
            $combined = implode('|', array_values($patterns));
            if ($source === 'content') {
                $rows = $wpdb->get_results($wpdb->prepare(
                    "SELECT ID AS row_id, CONCAT_WS(' ', post_content, post_excerpt) AS value FROM {$wpdb->posts}
                   WHERE ID > %d AND post_type NOT IN ('attachment', 'revision')
                   AND (post_content REGEXP %s OR post_excerpt REGEXP %s) ORDER BY ID LIMIT 25",
                    $cursor, $combined, $combined
                ), ARRAY_A);
            } else {
                $rows = $wpdb->get_results($wpdb->prepare(
                    "SELECT m.meta_id AS row_id, m.meta_value AS value FROM {$wpdb->postmeta} m
                   JOIN {$wpdb->posts} p ON p.ID = m.post_id WHERE m.meta_id > %d
                   AND m.meta_key IN ('_elementor_data', '_elementor_page_settings', '_menu_item_url')
                   AND p.post_type <> 'revision' AND REPLACE(m.meta_value, %s, '/') REGEXP %s
                   ORDER BY m.meta_id LIMIT 25",
                    $cursor, '\\/', $combined
                ), ARRAY_A);
            }
            if ($wpdb->last_error !== '') {
                return false;
            }
            foreach ($rows as $row) {
                $cursor = (int)$row['row_id'];
                $content = str_replace('\\/', '/', $row['value']);
                foreach ($patterns as $id => $pattern) {
                    $matched = preg_match('~' . $pattern . '~i', $content);
                    if ($matched === false) {
                        return false;
                    }
                    if ($matched === 1) {
                        $protected[$id] = true;
                    }
                }
            }
            if (count($rows) < 25) {
                break;
            }
        }
        return true;
    }

    public function report_on_redirect($location) {
        global $pagenow;
        if (!in_array($pagenow, ['edit.php', 'post.php'], true)) {
            return $location;
        }
        $this->flush();
        if (!$location || !get_current_user_id() || !array_sum($this->report)) {
            return $location;
        }
        $token = wp_generate_uuid4();
        set_transient(self::REPORT_ARG . '_' . get_current_user_id() . '_' . $token, $this->report, 5 * MINUTE_IN_SECONDS);
        return add_query_arg(self::REPORT_ARG, $token, $location);
    }

    public function show_report() {
        $token = $_GET[self::REPORT_ARG] ?? '';
        if (!is_string($token) || !wp_is_uuid($token) || !get_current_user_id()) {
            return;
        }
        $key = self::REPORT_ARG . '_' . get_current_user_id() . '_' . $token;
        $report = get_transient($key);
        if (!is_array($report)) {
            return;
        }
        delete_transient($key);
        $message = sprintf(
            '附件清理已完成。删除 %1$s 张图片，释放 %2$s，保留 %3$s 张共享图片。',
            number_format_i18n($report['deleted']),
            $report['bytes'] ? size_format($report['bytes'], 2) : '0 B',
            number_format_i18n($report['shared'])
        );
        if ($report['failed']) {
            $message .= sprintf(' 有 %s 项清理未完成。', number_format_i18n($report['failed']));
        }
        $type = $report['failed'] ? 'notice-warning' : 'notice-success';
        echo '<div class="notice ' . esc_attr($type) . ' is-dismissible"><p>' . esc_html($message) . '</p></div>';
    }
}

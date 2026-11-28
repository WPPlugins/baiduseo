<?php
if (!defined('ABSPATH')) exit;

class baiduseo_traffic {
    private const SCHEMA_VERSION = 1;
    private const SCHEMA_OPTION = 'baiduseo_traffic_schema';
    private const INDEXES = [
        'baiduseo_visit_session' => 'session(64), status, id',
        'baiduseo_visit_pid' => 'pid, id',
        'baiduseo_visit_time' => 'time',
        'baiduseo_visit_status_id' => 'status, id',
        'baiduseo_visit_identity_time' => 'shibie(64), time',
        'baiduseo_visit_ip_time' => 'ip(45), time',
        'baiduseo_visit_duration' => 'shichang, id',
    ];

    public static function has_indexes() {
        return (int)get_option(self::SCHEMA_OPTION) >= self::SCHEMA_VERSION;
    }

    public static function upgrade() {
        if (self::has_indexes()) {
            return true;
        }
        return baiduseo_cron::with_lock('traffic_schema', function () {
            global $wpdb;
            $table = $wpdb->prefix . 'baiduseo_liuliang';
            if (!preg_match('/^[A-Za-z0-9_]+$/D', $table)) {
                return false;
            }
            if (self::has_indexes()) {
                return true;
            }
            $existing = $wpdb->get_var($wpdb->prepare('SHOW TABLES LIKE %s', $wpdb->esc_like($table)));
            if ($wpdb->last_error !== '') {
                return false;
            }
            if ($existing !== $table && !self::create($table)) {
                return false;
            }

            $columns = $wpdb->get_col("SHOW COLUMNS FROM {$table}");
            if ($wpdb->last_error !== '') {
                return false;
            }
            $indexes = $wpdb->get_results("SHOW INDEX FROM {$table}", ARRAY_A);
            if ($wpdb->last_error !== '') {
                return false;
            }
            $changes = [];
            if (!in_array('baiduseo_detail', $columns, true)) {
                $changes[] = 'ADD COLUMN baiduseo_detail varchar(255) NULL';
            }
            $present = array_fill_keys(array_column($indexes, 'Key_name'), true);
            foreach (self::INDEXES as $name => $columns_sql) {
                if (!isset($present[$name])) {
                    $changes[] = "ADD INDEX {$name} ({$columns_sql})";
                }
            }
            if ($changes) {
                $lock_timeout = $wpdb->get_var('SELECT @@SESSION.lock_wait_timeout');
                if ($lock_timeout === null || $wpdb->query('SET SESSION lock_wait_timeout = 5') === false) {
                    return false;
                }
                try {
                    $sql = "ALTER TABLE {$table} " . implode(', ', $changes);
                    // Allow concurrent traffic writes on InnoDB. On engines without online
                    // DDL, the background worker still uses a bounded metadata lock wait.
                    $engine = $wpdb->get_var($wpdb->prepare(
                        'SELECT ENGINE FROM information_schema.TABLES WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = %s',
                        $table
                    ));
                    if ($wpdb->last_error !== '') {
                        return false;
                    }
                    if (strcasecmp((string)$engine, 'InnoDB') === 0) {
                        $sql .= ', ALGORITHM=INPLACE, LOCK=NONE';
                    }
                    // phpcs:ignore WordPress.DB.PreparedSQL.NotPrepared,PluginCheck.Security.DirectDB.UnescapedDBParameter -- DDL uses the validated WordPress table name and fixed column, index, and engine clauses.
                    if ($wpdb->query($sql) === false) {
                        return false;
                    }
                } finally {
                    $wpdb->query($wpdb->prepare('SET SESSION lock_wait_timeout = %d', $lock_timeout));
                }
            }
            update_option(self::SCHEMA_OPTION, self::SCHEMA_VERSION, false);
            return true;
        }) === true;
    }

    private static function create($table) {
        global $wpdb;
        $keys = [];
        foreach (self::INDEXES as $name => $columns) {
            $keys[] = "KEY {$name} ({$columns})";
        }
        $keys_sql = implode(",\n", $keys);
        $collation = $wpdb->get_charset_collate();
        return $wpdb->query("CREATE TABLE IF NOT EXISTS {$table} (
            id bigint NOT NULL AUTO_INCREMENT,
            source varchar(255) NULL,
            url varchar(255) NULL,
            time timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
            sheng varchar(255) NULL,
            ip varchar(255) NULL,
            updatetime timestamp NULL,
            shibie varchar(255) NULL,
            session varchar(255) NULL,
            type int DEFAULT 0,
            status int DEFAULT 0,
            pid bigint DEFAULT 0,
            lan varchar(255) NULL,
            pla varchar(100) NULL,
            liulanqi varchar(100) NULL,
            shendu int DEFAULT 0,
            shichang int DEFAULT 0,
            pinci int DEFAULT 1,
            is_new int DEFAULT 0,
            baiduseo_detail varchar(255) NULL,
            PRIMARY KEY (id),
            {$keys_sql}
        ) {$collation}") !== false;
    }

    public static function maintain() {
        if (!self::upgrade() || !baiduseo_kp::baiduseo_wzt_log()) {
            return;
        }
        baiduseo_cron::with_lock('traffic_maintenance', function () {
            global $wpdb;
            $table = $wpdb->prefix . 'baiduseo_liuliang';
            $settings = get_option('baiduseo_liuliang');
            $now = current_datetime();
            $days = [1 => 30, 2 => 90, 3 => 180, 4 => 3, 5 => 7, 6 => 15][(int)($settings['log'] ?? 0)] ?? 0;
            if ($days) {
                $cutoff = $now->modify("-{$days} days")->format('Y-m-d H:i:s');
                for ($batch = 0; $batch < 5; $batch++) {
                    $deleted = $wpdb->query($wpdb->prepare(
                        "DELETE FROM {$table} WHERE time < %s ORDER BY time LIMIT 1000",
                        $cutoff
                    ));
                    if ($deleted > 0) {
                        baiduseo_get::invalidate_liuliang_statistics();
                    }
                    if ($deleted !== 1000) {
                        break;
                    }
                }
            }
            if (empty($settings['open']) || !isset(baiduseo_kp::baiduseo_get_key()[2])) {
                return;
            }
            self::finish_sessions($table, $now->modify('-5 minutes')->format('Y-m-d H:i:s'));
        });
    }

    private static function finish_sessions($table, $cutoff) {
        global $wpdb;
        if ($wpdb->query($wpdb->prepare(
            "UPDATE {$table} SET shichang = GREATEST(1, COALESCE(TIMESTAMPDIFF(SECOND, time, updatetime), 1))
             WHERE shichang = 0 AND status = 0 AND COALESCE(updatetime, time) < %s
             ORDER BY id LIMIT 500",
            $cutoff
        )) === false) {
            return;
        }
        $visitors = $wpdb->get_results($wpdb->prepare(
            "SELECT id, updatetime, GREATEST(1, COALESCE(TIMESTAMPDIFF(SECOND, time, updatetime), 1)) AS duration
             FROM {$table} WHERE shichang = 0 AND status = 1 AND COALESCE(updatetime, time) < %s
             ORDER BY id LIMIT 500",
            $cutoff
        ), ARRAY_A);
        if (!$visitors || $wpdb->last_error !== '') {
            return;
        }
        $ids = array_column($visitors, 'id');
        $placeholders = implode(',', array_fill(0, count($ids), '%d'));
        $children = $wpdb->get_results($wpdb->prepare(
            "SELECT pid, COUNT(*) AS pages,
                    SUM(COALESCE(NULLIF(shichang, 0), GREATEST(1, COALESCE(TIMESTAMPDIFF(SECOND, time, updatetime), 1)))) AS seconds
             FROM {$table} FORCE INDEX (baiduseo_visit_pid)
             WHERE pid IN ({$placeholders}) GROUP BY pid",
            $ids
        ), ARRAY_A);
        if ($wpdb->last_error !== '') {
            return;
        }
        $children = array_column($children, null, 'pid');
        $durations = [];
        $depths = [];
        $unchanged = [];
        $args = [];
        foreach ($visitors as $row) {
            $id = (int)$row['id'];
            $durations[] = 'WHEN %d THEN %d';
            array_push($args, $id, (int)$row['duration'] + (int)($children[$id]['seconds'] ?? 0));
            $depths[] = 'WHEN %d THEN %d';
        }
        foreach ($ids as $id) {
            array_push($args, $id, 1 + (int)($children[$id]['pages'] ?? 0));
        }
        foreach ($visitors as $row) {
            if ($row['updatetime'] === null) {
                $unchanged[] = '(id = %d AND updatetime IS NULL)';
                $args[] = $row['id'];
            } else {
                $unchanged[] = '(id = %d AND updatetime = %s)';
                array_push($args, $row['id'], $row['updatetime']);
            }
        }
        $durations_sql = implode(' ', $durations);
        $depths_sql = implode(' ', $depths);
        $unchanged_sql = implode(' OR ', $unchanged);
        $wpdb->query($wpdb->prepare(
            "UPDATE {$table} SET shichang = CASE id {$durations_sql} END,
             shendu = CASE id {$depths_sql} END WHERE shichang = 0 AND ({$unchanged_sql})",
            $args
        ));
    }
}

<?php
if (!defined('ABSPATH')) exit;

class baiduseo_custom_geo
{
    private const DEFAULT_PRODUCT_PRICE = '0.01';
    private const SCHEMA_JSON_FLAGS = JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_PRETTY_PRINT
        | JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT;
    private $current = null;
    private $checked = false;
    private $table_cache = null;
    private $column_cache = [];

    private function text($value, $multiline = false)
    {
        if (!is_scalar($value)) return '';
        $value = wp_strip_all_tags(wp_check_invalid_utf8((string) $value));
        return trim($multiline ? $value : preg_replace('/[\r\n\t ]+/', ' ', $value));
    }

    public function init()
    {
        add_action('wp_ajax_baiduseo_custom_geo', [$this, 'ajax']);
        add_action('wp', [$this, 'prepare_output'], 30);
    }

    private function sources()
    {
        $sources = get_option('baiduseo_custom_geo_sources', []);
        return is_array($sources) ? $sources : [];
    }

    private function store($key, $value)
    {
        if (!update_option($key, $value, false) && get_option($key) !== $value) {
            throw new RuntimeException('保存失败，请重试');
        }
    }

    private function config_key($source_id, $record_id = '')
    {
        return 'baiduseo_custom_geo_' . $source_id . ($record_id === '' ? '_defaults' : '_item_' . hash('sha256', (string) $record_id));
    }

    private function content_types()
    {
        $items = [];
        foreach (get_post_types(['public' => true, 'publicly_queryable' => true, '_builtin' => false], 'objects') as $type) {
            if ($type->name === 'product' && function_exists('wc_get_product')) continue;
            $items[] = ['name' => $type->name, 'label' => $type->labels->name];
        }
        return $items;
    }

    private function post_type_columns()
    {
        return ['id', 'name', 'description', 'image', 'keywords', 'author', 'published', 'modified', 'url'];
    }

    private function post_type_source($post_type)
    {
        $types = array_column($this->content_types(), 'label', 'name');
        if (!isset($types[$post_type])) throw new RuntimeException('内容类型不存在或不支持公开访问');
        $mappings = [];
        foreach (['title' => 'name', 'desc' => 'description', 'image' => 'image', 'keywords' => 'keywords', 'author' => 'author', 'published' => 'published', 'modified' => 'modified'] as $key => $column) {
            $role = $this->field_roles()[$key];
            $mappings[] = ['key' => $key, 'label' => $role['label'], 'mode' => 'field', 'value' => $column, 'type' => $key === 'image' ? 'url' : (in_array($key, ['published', 'modified'], true) ? 'date' : 'text')];
        }
        return ['id' => '', 'name' => $types[$post_type], 'type' => 'post_type', 'postType' => $post_type, 'table' => '', 'key' => 'id', 'statusField' => '', 'statusValue' => '', 'urlTemplate' => '', 'pathMappings' => [], 'mappings' => $mappings];
    }

    private function tables()
    {
        if ($this->table_cache !== null) return $this->table_cache;
        global $wpdb;
        $tables = $wpdb->get_col($wpdb->prepare('SHOW TABLES LIKE %s', $wpdb->esc_like($wpdb->prefix) . '%'));
        $core = array_merge($wpdb->tables('all', true), [$wpdb->users, $wpdb->usermeta]);
        $this->table_cache = array_values(array_filter((array) $tables, function ($table) use ($core) {
            return preg_match('/^[A-Za-z0-9_]+$/D', $table) && !in_array($table, $core, true);
        }));
        return $this->table_cache;
    }

    private function prepare_geo_query($sql, $args)
    {
        global $wpdb;
        if ($wpdb->has_cap('identifier_placeholders')) {
            // phpcs:ignore WordPress.DB.PreparedSQL.NotPrepared -- The callers build SQL templates from fixed clauses and placeholder lists.
            return $wpdb->prepare($sql, $args);
        }

        // WordPress before 6.2 cannot bind identifiers. Keep the existing identifier allowlist.
        $index = 0;
        $values = [];
        $sql = preg_replace_callback('/%[isd]/', static function ($placeholder) use ($args, &$index, &$values) {
            $argument = $args[$index++];
            if ($placeholder[0] !== '%i') {
                $values[] = $argument;
                return $placeholder[0];
            }
            if (!preg_match('/^[A-Za-z0-9_]+$/D', $argument)) {
                throw new RuntimeException('表名或字段名不合法');
            }
            return chr(96) . $argument . chr(96);
        }, $sql);

        // phpcs:ignore WordPress.DB.PreparedSQL.NotPrepared -- Identifiers are allowlisted above and values are bound by wpdb.
        return $values ? $wpdb->prepare($sql, $values) : $sql;
    }

    private function columns($table)
    {
        if (isset($this->column_cache[$table])) return $this->column_cache[$table];
        global $wpdb;
        if (!in_array($table, $this->tables(), true)) throw new RuntimeException('请选择当前站点的自定义业务表，不支持系统表');
        // phpcs:ignore WordPress.DB.PreparedSQL.NotPrepared -- prepare_geo_query() binds the table identifier.
        $columns = $wpdb->get_results($this->prepare_geo_query('SHOW COLUMNS FROM %i', [$table]), ARRAY_A);
        // phpcs:ignore WordPress.DB.PreparedSQL.NotPrepared -- prepare_geo_query() binds the table identifier.
        $indexes = $wpdb->get_results($this->prepare_geo_query('SHOW INDEX FROM %i', [$table]), ARRAY_A);
        if (!$columns || $wpdb->last_error) throw new RuntimeException('无法读取数据表结构');
        $groups = [];
        foreach ((array) $indexes as $index) {
            if ((int) $index['Non_unique'] === 0) $groups[$index['Key_name']][] = $index['Column_name'];
        }
        $unique = [];
        foreach ($groups as $group) if (count($group) === 1) $unique[] = $group[0];
        $this->column_cache[$table] = ['columns' => array_column($columns, 'Field'), 'unique' => array_values(array_unique($unique))];
        return $this->column_cache[$table];
    }

    private function suggest_source($input)
    {
        $table = $this->text($input['table'] ?? '');
        $metadata = $this->columns($table);
        $columns = $metadata['columns'];
        $aliases = [
            'title' => ['product_name', 'goods_name', 'post_title', 'title', 'name'],
            'desc' => ['summary', 'excerpt', 'description', 'intro', 'content', 'desc'],
            'image' => ['cover_url', 'image_url', 'thumbnail', 'cover', 'image', 'thumb'],
            'sku' => ['sku', 'product_sku', 'goods_sn'],
            'price' => ['price', 'sale_price', 'product_price', 'goods_price'],
            'currency' => ['currency', 'currency_code'],
            'brand' => ['brand_name', 'brand'],
            'gtin' => ['gtin', 'ean', 'upc', 'global_unique_id'],
            'mpn' => ['mpn', 'manufacturer_part_number'],
            'author' => ['author_name', 'author'],
            'published' => ['published_at', 'publish_time', 'created_at', 'post_date']
        ];
        $key = '';
        foreach ($metadata['unique'] as $column) if (strtolower($column) === 'id') $key = $column;
        if ($key === '' && count($metadata['unique']) === 1) $key = $metadata['unique'][0];
        if (!empty($input['key'])) {
            if (!in_array($input['key'], $metadata['unique'], true)) throw new RuntimeException('内容编号必须使用单列唯一标识');
            $key = $input['key'];
        }
        $mappings = [];
        $selected = [];
        foreach ($aliases as $role => $names) {
            $matches = array_values(array_filter($columns, function ($column) use ($names) { return in_array(strtolower($column), $names, true); }));
            $column = count($matches) === 1 ? $matches[0] : '';
            if ($column === '' && !in_array($role, ['title', 'desc', 'image'], true)) continue;
            $mappings[] = ['key' => $role, 'label' => $this->field_roles()[$role]['label'], 'mode' => $column === '' ? 'none' : 'field', 'value' => $column, 'type' => $role === 'image' ? 'url' : ($role === 'price' ? 'number' : ($role === 'published' ? 'date' : 'text'))];
            if ($column !== '') $selected[] = $column;
        }
        $path_columns = array_values(array_unique(array_merge($metadata['unique'], array_filter($columns, function ($column) { return in_array(strtolower($column), ['slug', 'fixture_key', 'url_key', 'permalink', 'code', 'product_code', 'goods_code'], true); }))));
        $selected = array_values(array_unique(array_merge($selected, $path_columns)));
        global $wpdb;
        $rows = [];
        if ($selected) {
            $column_placeholders = implode(', ', array_fill(0, count($selected), '%i'));
            $sql = 'SELECT ' . $column_placeholders . ' FROM %i';
            $args = array_merge($selected, [$table]);
            if ($key !== '') {
                $sql .= ' ORDER BY %i';
                $args[] = $key;
            }
            // phpcs:ignore WordPress.DB.PreparedSQL.NotPrepared -- prepare_geo_query() binds all identifiers.
            $rows = $wpdb->get_results($this->prepare_geo_query($sql . ' LIMIT 1', $args), ARRAY_A);
        }
        if ($wpdb->last_error) throw new RuntimeException('无法读取内容样例，请检查数据表权限');
        $sample = $rows[0] ?? [];
        $sample_title = '';
        foreach ($mappings as $mapping) if ($mapping['key'] === 'title' && $mapping['mode'] === 'field') $sample_title = $this->text($sample[$mapping['value']] ?? '');
        $template = '';
        $binding = '';
        $example = $this->text($input['exampleUrl'] ?? '');
        if ($example !== '') {
            $url = wp_parse_url($example);
            $home = wp_parse_url(home_url('/'));
            if (!$url || !in_array($url['scheme'] ?? '', ['http', 'https'], true) || strtolower($url['host'] ?? '') !== strtolower($home['host'] ?? '') || ($url['port'] ?? null) !== ($home['port'] ?? null) || isset($url['user']) || isset($url['pass']) || isset($url['fragment'])) throw new RuntimeException('请粘贴本站已有详情页的完整地址');
            $base = rtrim($home['path'] ?? '', '/');
            $path = $url['path'] ?? '/';
            if ($base !== '' && strpos($path, $base . '/') !== 0) throw new RuntimeException('详情页地址不在本站目录中');
            $relative = substr($path, strlen($base));
            $candidates = [];
            foreach ($path_columns as $column) {
                $value = $sample[$column] ?? '';
                if (!is_scalar($value) || (string) $value === '') continue;
                $segments = explode('/', $relative);
                $hits = [];
                foreach ($segments as $index => $segment) if (rawurldecode($segment) === (string) $value) $hits[] = $index;
                if (count($hits) === 1) {
                    $segments[$hits[0]] = '{record}';
                    $candidates[] = ['column' => $column, 'template' => implode('/', $segments) . (isset($url['query']) ? '?' . $url['query'] : '')];
                }
            }
            if (count($candidates) === 1) { $template = $candidates[0]['template']; $binding = $candidates[0]['column']; }
        }
        return ['columns' => $columns, 'unique' => $metadata['unique'], 'key' => $key, 'mappings' => $mappings, 'sampleTitle' => $sample_title, 'sampleId' => $this->text($sample[$key] ?? ''), 'hasSample' => (bool) $sample, 'urlTemplate' => $template, 'pathMappings' => $binding !== '' ? ['record' => $binding] : []];
    }

    private function woo_columns()
    {
        return ['id', 'name', 'slug', 'description', 'image', 'brand', 'gtin', 'sku', 'price', 'currency', 'availability', 'ratingValue', 'reviewCount', 'reviewAuthor', 'reviewRating', 'reviewBody', 'published', 'modified'];
    }

    private function field_roles()
    {
        return [
            'title' => ['label' => '标题', 'output' => '当前页面、网站 → name；文章 → headline', 'types' => []],
            'desc' => ['label' => '描述', 'output' => '当前页面、组织 → description', 'types' => []],
            'url' => ['label' => '页面 URL', 'output' => '当前页面、组织、网站 → url；相关 @id', 'types' => []],
            'image' => ['label' => '图片', 'output' => '当前页面 → image；组织 → logo', 'types' => []],
            'keywords' => ['label' => '关键词', 'output' => '文章 → keywords', 'types' => ['Article']],
            'author' => ['label' => '作者', 'output' => '文章 → author.name（Person）', 'types' => ['Article']],
            'published' => ['label' => '发布时间', 'output' => '文章 → datePublished', 'types' => ['Article']],
            'modified' => ['label' => '修改时间', 'output' => '文章 → dateModified', 'types' => ['Article']],
            'brand' => ['label' => '品牌', 'output' => '产品 → brand.name（Brand）', 'types' => ['Product']],
            'sku' => ['label' => 'SKU', 'output' => '产品 → sku', 'types' => ['Product']],
            'gtin' => ['label' => 'GTIN / EAN / UPC', 'output' => '产品 → gtin（全球商品编码）', 'types' => ['Product']],
            'mpn' => ['label' => '制造商编号 MPN', 'output' => '产品 → mpn', 'types' => ['Product']],
            'ratingValue' => ['label' => '汇总评分：平均分（1–5）', 'output' => '产品 → aggregateRating.ratingValue', 'types' => ['Product']],
            'reviewCount' => ['label' => '汇总评分：评价数量', 'output' => '产品 → aggregateRating.reviewCount', 'types' => ['Product']],
            'reviewAuthor' => ['label' => '单条评价：评价人', 'output' => '产品 → review.author.name', 'types' => ['Product']],
            'reviewRating' => ['label' => '单条评价：评分（1–5）', 'output' => '产品 → review.reviewRating.ratingValue', 'types' => ['Product']],
            'reviewBody' => ['label' => '单条评价：评价内容', 'output' => '产品 → review.reviewBody', 'types' => ['Product']],
            'price' => ['label' => '价格', 'output' => '产品 → offers.price（Offer）', 'types' => ['Product']],
            'currency' => ['label' => '币种', 'output' => '产品 → offers.priceCurrency（Offer）', 'types' => ['Product']],
            'availability' => ['label' => '库存状态', 'output' => '产品 → offers.availability（Offer）', 'types' => ['Product']]
        ];
    }

    private function field_definitions($source)
    {
        $roles = $this->field_roles();
        $targets = $this->schema_targets();
        $fields = [];
        foreach ($source['mappings'] ?? [] as $mapping) {
            if ($mapping['key'] === 'slug') continue;
            $definition = $roles[$mapping['key']] ?? null;
            if (!$definition) {
                $target = $targets[$mapping['target'] ?? ''] ?? null;
                $definition = ['label' => $mapping['label'] ?? $mapping['key'], 'output' => $target['label'] ?? '尚未指定输出属性，仅保留旧模板取值', 'types' => $target['types'] ?? []];
            }
            $definition['key'] = $mapping['key'];
            $definition['label'] = !empty($mapping['label']) ? $mapping['label'] : $definition['label'];
            $definition['hasTarget'] = isset($roles[$mapping['key']]) || isset($targets[$mapping['target'] ?? '']);
            $fields[$mapping['key']] = $definition;
        }
        foreach (['title', 'desc', 'image', 'url', 'brand', 'sku', 'gtin', 'mpn', 'ratingValue', 'reviewCount', 'reviewAuthor', 'reviewRating', 'reviewBody', 'price', 'currency', 'availability'] as $key) if (!isset($fields[$key])) $fields[$key] = array_merge($roles[$key], ['key' => $key, 'hasTarget' => true]);
        return array_values($fields);
    }

    private function schema_targets()
    {
        return [
            'page.identifier' => ['label' => '当前页面 → identifier（业务标识）', 'types' => []],
            'page.alternateName' => ['label' => '当前页面 → alternateName（别名）', 'types' => []],
            'page.inLanguage' => ['label' => '当前页面 → inLanguage（语言）', 'types' => []],
            'page.category' => ['label' => '产品 → category（分类）', 'types' => ['Product']],
            'page.mpn' => ['label' => '产品 → mpn（制造商编号）', 'types' => ['Product']],
            'page.gtin' => ['label' => '产品 → gtin（商品编码）', 'types' => ['Product']],
            'page.color' => ['label' => '产品 → color（颜色）', 'types' => ['Product']],
            'page.material' => ['label' => '产品 → material（材质）', 'types' => ['Product']],
            'page.manufacturer.name' => ['label' => '产品 → manufacturer.name（制造商名称）', 'types' => ['Product'], 'nestedType' => 'Organization'],
            'organization.legalName' => ['label' => '组织 → legalName（法定名称）', 'types' => []],
            'organization.taxID' => ['label' => '组织 → taxID（税号）', 'types' => []],
            'organization.address.addressLocality' => ['label' => '组织 → address.addressLocality（城市）', 'types' => [], 'nestedType' => 'PostalAddress'],
            'organization.address.postalCode' => ['label' => '组织 → address.postalCode（邮编）', 'types' => [], 'nestedType' => 'PostalAddress'],
            'website.alternateName' => ['label' => '网站 → alternateName（别名）', 'types' => []],
            'website.inLanguage' => ['label' => '网站 → inLanguage（语言）', 'types' => []]
        ];
    }

    private function path_mappings($source)
    {
        if (isset($source['pathMappings']) && is_array($source['pathMappings'])) return $source['pathMappings'];
        $bindings = ['id' => $source['key']];
        foreach ($source['mappings'] ?? [] as $mapping) if ($mapping['key'] === 'slug' && $mapping['mode'] === 'field') $bindings['slug'] = $mapping['value'];
        return $bindings;
    }

    private function validate_source($input)
    {
        if (!is_array($input)) throw new RuntimeException('数据来源格式错误');
        $source = [];
        foreach (['id', 'name', 'type', 'postType', 'table', 'key', 'statusField', 'statusValue', 'urlTemplate'] as $key) {
            $source[$key] = $this->text($input[$key] ?? '');
        }
        if ($source['name'] === '') throw new RuntimeException('请填写数据集名称');
        if (!in_array($source['type'], ['woocommerce', 'post_type', 'table'], true)) throw new RuntimeException('请选择数据来源');
        if ($source['type'] === 'post_type') {
            $this->post_type_source($source['postType']);
            $columns = $this->post_type_columns();
            $source['key'] = 'id';
            $source['table'] = $source['statusField'] = $source['statusValue'] = $source['urlTemplate'] = '';
        } elseif ($source['type'] === 'woocommerce') {
            if (!function_exists('wc_get_product')) throw new RuntimeException('WooCommerce 未启用，请先启用后重试');
            $columns = $this->woo_columns();
            $source['key'] = 'id';
            $source['table'] = $source['statusField'] = $source['statusValue'] = $source['urlTemplate'] = '';
        } else {
            $schema = $this->columns($source['table']);
            $columns = $schema['columns'];
            if (!in_array($source['key'], $schema['unique'], true)) throw new RuntimeException('唯一标识必须是单列主键或唯一索引');
            if ($source['statusField'] === '') {
                $source['statusValue'] = '';
            } else {
                if (!in_array($source['statusField'], $columns, true)) throw new RuntimeException('公开状态字段不存在');
                if ($source['statusValue'] === '') throw new RuntimeException('已选择公开状态字段，请填写对应的公开状态值');
            }
            $template = $source['urlTemplate'];
            if (strlen($template) > 1000 || !preg_match('~^/(?!/)[^#\s]*$~D', $template) || strpos($template, '\\') !== false || preg_match('~(?:^|/)\.{1,2}(?:/|$)~', $template)) {
                throw new RuntimeException('访问路径必须为站点相对路径，不能包含域名、片段、空格或上级目录');
            }
            preg_match_all('/\{([^{}]+)\}/', $template, $tokens);
            if (!$tokens[1] || count($tokens[1]) > 10 || count($tokens[1]) !== count(array_unique($tokens[1]))) throw new RuntimeException('访问路径需包含 1 至 10 个不重复的变量');
            foreach ($tokens[1] as $token) if (!preg_match('/^[a-z][a-z0-9_]{0,39}$/D', $token)) throw new RuntimeException('路径变量使用小写英文、数字和下划线，并以字母开头');
            if (preg_match('/[{}]/', str_replace($tokens[0], '', $template))) throw new RuntimeException('访问路径变量格式错误');
        }
        $mappings = isset($input['mappings']) && is_array($input['mappings']) ? $input['mappings'] : [];
        if (count($mappings) > 50) throw new RuntimeException('最多配置 50 个映射字段');
        $source['mappings'] = [];
        $keys = ['id', 'url', 'site_name'];
        $targets = $this->schema_targets();
        $used_targets = [];
        foreach ($mappings as $mapping) {
            if (!is_array($mapping)) throw new RuntimeException('字段映射格式错误');
            $key = isset($mapping['key']) && is_scalar($mapping['key']) ? (string) $mapping['key'] : '';
            if (!preg_match('/^[a-z][a-z0-9_]{0,39}$/D', $key) || in_array($key, $keys, true)) throw new RuntimeException('映射变量必须为唯一的小写英文标识，不能使用 id、url、site_name');
            $mode = isset($mapping['mode']) ? $mapping['mode'] : 'none';
            if (!in_array($mode, ['field', 'fixed', 'none'], true)) throw new RuntimeException('字段来源无效');
            $value = $this->text($mapping['value'] ?? '', true);
            if ($mode === 'field' && !in_array($value, $columns, true)) {
                throw new RuntimeException('映射字段不存在：' . esc_html($key));
            }
            $type = isset($mapping['type']) ? $mapping['type'] : 'text';
            if (!in_array($type, ['text', 'url', 'number', 'date'], true)) throw new RuntimeException('字段类型无效');
            $source['mappings'][] = ['key' => $key, 'label' => sanitize_text_field($mapping['label'] ?? $key), 'mode' => $mode, 'value' => $value, 'type' => $type];
            if (array_key_exists('target', $mapping)) {
                if (!is_string($mapping['target'])) throw new RuntimeException('输出属性格式错误');
                if ($mapping['target'] === '' && $mode !== 'none') throw new RuntimeException('请为新增信息项选择目标节点和输出属性');
                $source['mappings'][count($source['mappings']) - 1]['target'] = $mapping['target'];
            }
            if (isset($mapping['target']) && $mapping['target'] !== '') {
                $target = is_string($mapping['target']) ? $mapping['target'] : '';
                if (!isset($targets[$target]) || in_array($target, $used_targets, true)) {
                    throw new RuntimeException('输出属性无效或重复');
                }
                if ((isset($this->field_roles()[$key]) || $key === 'slug') && !in_array($key . ':' . $target, ['gtin:page.gtin', 'mpn:page.mpn'], true)) throw new RuntimeException('内置用途不能另设输出属性');
                $source['mappings'][count($source['mappings']) - 1]['target'] = $target;
                $used_targets[] = $target;
            }
            $keys[] = $key;
        }
        $source['pathMappings'] = [];
        if ($source['type'] === 'table') {
            $bindings = $this->path_mappings($input);
            foreach ($tokens[1] as $token) {
                $column = $bindings[$token] ?? '';
                if (!is_string($column) || !in_array($column, $columns, true)) {
                    throw new RuntimeException('请在页面地址映射中选择 {' . esc_html($token) . '} 的来源字段');
                }
                $source['pathMappings'][$token] = $column;
            }
        }
        return $source;
    }

    private function values($source, $raw)
    {
        $values = ['id' => (string) $raw[$source['key']], 'site_name' => get_bloginfo('name')];
        foreach ($source['mappings'] as $mapping) {
            $value = $mapping['mode'] === 'field' ? ($raw[$mapping['value']] ?? '') : ($mapping['mode'] === 'fixed' ? $mapping['value'] : '');
            $value = is_scalar($value) ? trim(wp_strip_all_tags((string) $value)) : '';
            if ($mapping['type'] === 'url') $value = esc_url_raw($value, ['http', 'https']);
            if ($mapping['type'] === 'number' && $value !== '' && !is_numeric($value)) $value = '';
            if ($mapping['type'] === 'date' && $value !== '') {
                $timestamp = strtotime($value);
                $value = $timestamp === false ? '' : gmdate('c', $timestamp);
            }
            $values[$mapping['key']] = $value;
        }
        // Existing WooCommerce sources may predate the newer product mappings.
        if ($source['type'] === 'woocommerce') foreach (['brand', 'gtin', 'ratingValue', 'reviewCount', 'reviewAuthor', 'reviewRating', 'reviewBody', 'availability'] as $key) {
            if (!array_key_exists($key, $values) && isset($raw[$key]) && is_scalar($raw[$key])) $values[$key] = trim(wp_strip_all_tags((string) $raw[$key]));
        }
        if ($source['type'] !== 'table') {
            $values['url'] = $raw['url'];
        } else {
            $replacements = [];
            foreach ($this->path_mappings($source) as $token => $column) {
                $value = $raw[$column] ?? '';
                if (!is_scalar($value) || trim((string) $value) === '') {
                    throw new RuntimeException('当前记录的地址变量 {' . esc_html($token) . '} 无值');
                }
                $replacements['{' . $token . '}'] = rawurlencode((string) $value);
            }
            $values['url'] = home_url(strtr($source['urlTemplate'], $replacements));
        }
        return $values;
    }

    private function image_url($value, $base)
    {
        if (!is_string($value) || trim($value) === '') return '';
        $value = html_entity_decode(trim($value), ENT_QUOTES | ENT_HTML5, 'UTF-8');
        if (substr($value, 0, 1) === '#') return '';
        $url = esc_url_raw(WP_Http::make_absolute_url($value, $base), ['http', 'https']);
        $parts = wp_parse_url($url);
        return $parts && !empty($parts['host']) && in_array($parts['scheme'] ?? '', ['http', 'https'], true) ? $url : '';
    }

    private function content_image($content, $base)
    {
        // Read stored markup without rendering shortcodes or making HTTP requests.
        $content = preg_replace('/<!--.*?-->|<script\b[^>]*>.*?<\/script\s*>|<style\b[^>]*>.*?<\/style\s*>/is', '', (string) $content);
        preg_match_all('/<img\b((?:[^>"\']+|"[^"]*"|\'[^\']*\')*)>/i', $content, $tags, PREG_SET_ORDER);
        foreach ($tags as $tag) {
            preg_match_all('/(?:^|\s)([^\s=\/>"\']+)(?:\s*=\s*(?:"([^"]*)"|\'([^\']*)\'|([^\s"\'>]+)))?/', $tag[1], $matches, PREG_SET_ORDER);
            $attributes = [];
            foreach ($matches as $attribute) {
                $key = strtolower($attribute[1]);
                if (!array_key_exists($key, $attributes)) $attributes[$key] = ($attribute[2] ?? '') !== '' ? $attribute[2] : (($attribute[3] ?? '') !== '' ? $attribute[3] : ($attribute[4] ?? ''));
            }
            foreach (['data-lazy-src', 'data-src', 'data-original', 'src'] as $key) {
                $image = $this->image_url($attributes[$key] ?? '', $base);
                if ($image !== '') return $image;
            }
        }
        preg_match_all('/\[gallery\b[^\]]*\bids\s*=\s*["\']([\d,\s]+)["\']/i', $content, $galleries);
        foreach ($galleries[1] as $ids) {
            foreach (explode(',', $ids) as $id) {
                $image = $this->image_url(wp_get_attachment_image_url((int) trim($id), 'full'), $base);
                if ($image !== '') return $image;
            }
        }
        return '';
    }

    public function record_image($post, $product = null)
    {
        $base = get_permalink($post->ID);
        $primary = $product ? wp_get_attachment_image_url($product->get_image_id(), 'full') : get_the_post_thumbnail_url($post->ID, 'full');
        $image = $this->image_url($primary, $base);
        if ($image !== '') return $image;
        if ($product) {
            foreach ($product->get_gallery_image_ids() as $id) {
                $image = $this->image_url(wp_get_attachment_image_url($id, 'full'), $base);
                if ($image !== '') return $image;
            }
        }
        $image = $this->content_image($post->post_content, $base);
        if ($image === '' && $product) $image = $this->content_image($product->get_description() . "\n" . $product->get_short_description(), $base);
        return $image;
    }

    private function post_type_raw($source, $id)
    {
        $post = get_post($id);
        if (!$post || $post->post_type !== $source['postType'] || $post->post_status !== 'publish' || $post->post_password !== '') return null;
        $seo = get_post_meta($id, 'baiduseo_page', true);
        $seo = is_array($seo) ? $seo : [];
        $description = trim(wp_strip_all_tags($post->post_excerpt));
        if ($description === '') $description = wp_html_excerpt(wp_strip_all_tags(strip_shortcodes($post->post_content)), 160, '…');
        return [
            'id' => (string) $post->ID, 'name' => !empty($seo['title']) ? $seo['title'] : $post->post_title,
            'description' => !empty($seo['description']) ? $seo['description'] : $description,
            'keywords' => $seo['keywords'] ?? '', 'image' => $this->record_image($post),
            'author' => get_the_author_meta('display_name', $post->post_author),
            'published' => get_the_date('c', $id), 'modified' => get_the_modified_date('c', $id), 'url' => get_permalink($id)
        ];
    }

    private function woo_review($id)
    {
        $empty = ['reviewAuthor' => '', 'reviewRating' => '', 'reviewBody' => ''];
        // Only read published product reviews with a real rating, never pending comments.
        $comments = get_comments(['post_id' => $id, 'type' => 'review', 'status' => 'approve', 'number' => 5, 'orderby' => 'comment_date_gmt', 'order' => 'DESC', 'meta_query' => [['key' => 'rating', 'value' => [1, 5], 'compare' => 'BETWEEN', 'type' => 'NUMERIC']]]);
        foreach ($comments as $comment) {
            if ((int) $comment->comment_post_ID !== (int) $id || (string) $comment->comment_approved !== '1') continue;
            $author = trim(wp_strip_all_tags($comment->comment_author));
            $body = trim(wp_strip_all_tags($comment->comment_content));
            $rating = (string) get_comment_meta($comment->comment_ID, 'rating', true);
            if ($author !== '' && $body !== '' && $this->valid_product_rating($rating)) return ['reviewAuthor' => $author, 'reviewRating' => $rating, 'reviewBody' => $body];
        }
        return $empty;
    }

    private function woo_raw($id)
    {
        $product = wc_get_product($id);
        $post = get_post($id);
        if (!$product || !$post || $post->post_type !== 'product' || $post->post_status !== 'publish' || $post->post_password !== '' || !$product->is_visible()) return null;
        $brands = function_exists('taxonomy_exists') && taxonomy_exists('product_brand') ? wp_get_post_terms($id, 'product_brand', ['fields' => 'names']) : [];
        $brand = !is_wp_error($brands) && $brands ? implode(', ', $brands) : '';
        if ($brand === '' && method_exists($product, 'get_attribute')) $brand = $product->get_attribute('pa_brand') ?: $product->get_attribute('brand');
        $description = $product->get_short_description();
        if (trim(wp_strip_all_tags(strip_shortcodes($description))) === '') $description = $product->get_description();
        if (trim(wp_strip_all_tags(strip_shortcodes($description))) === '') $description = $post->post_excerpt ?: $post->post_content;
        $reviews_allowed = !method_exists($product, 'get_reviews_allowed') || $product->get_reviews_allowed();
        $review = $reviews_allowed ? $this->woo_review($id) : ['reviewAuthor' => '', 'reviewRating' => '', 'reviewBody' => ''];
        return array_merge([
            'id' => (string) $id, 'name' => $product->get_name(), 'slug' => $product->get_slug(),
            'description' => trim(wp_strip_all_tags(strip_shortcodes($description))),
            'image' => $this->record_image($post, $product),
            'sku' => $product->get_sku(), 'price' => $product->get_price(), 'currency' => $this->default_product_currency(['type' => 'woocommerce']),
            'brand' => $brand, 'gtin' => method_exists($product, 'get_global_unique_id') ? $product->get_global_unique_id() : '',
            'ratingValue' => $reviews_allowed && method_exists($product, 'get_average_rating') ? $product->get_average_rating() : '',
            'reviewCount' => $reviews_allowed && method_exists($product, 'get_review_count') ? (string) $product->get_review_count() : '',
            'availability' => $product->get_stock_status(), 'published' => $post->post_date_gmt, 'modified' => $post->post_modified_gmt,
            'url' => $product->get_permalink(),
        ], $review);
    }

    private function query_table($source, $search = '', $page = 1, $lookup = [])
    {
        global $wpdb;
        $fields = array_merge([$source['key']], array_values($this->path_mappings($source)));
        if ($source['statusField'] !== '') $fields[] = $source['statusField'];
        foreach ($source['mappings'] as $mapping) if ($mapping['mode'] === 'field') $fields[] = $mapping['value'];
        $fields = array_unique($fields);
        $where = '1 = 1';
        $args = [$source['table']];
        if ($source['statusField'] !== '') {
            $where .= ' AND %i = %s';
            $args[] = $source['statusField'];
            $args[] = $source['statusValue'];
        }
        foreach ($lookup as $column => $value) {
            if (!in_array($column, $fields, true)) throw new RuntimeException('查找字段未映射');
            $where .= ' AND %i = %s';
            $args[] = $column;
            $args[] = $value;
        }
        if ($search !== '') {
            $search_fields = [$source['key']];
            foreach ($source['mappings'] as $mapping) if (in_array($mapping['key'], ['title', 'sku'], true) && $mapping['mode'] === 'field') $search_fields[] = $mapping['value'];
            $parts = [];
            foreach (array_unique($search_fields) as $column) {
                $parts[] = '%i LIKE %s';
                $args[] = $column;
                $args[] = '%' . $wpdb->esc_like($search) . '%';
            }
            $where .= ' AND (' . implode(' OR ', $parts) . ')';
        }
        $from = ' FROM %i WHERE ' . $where;
        // phpcs:ignore WordPress.DB.PreparedSQL.NotPrepared -- prepare_geo_query() binds the table and all filter arguments.
        $total = (int) $wpdb->get_var($this->prepare_geo_query('SELECT COUNT(*)' . $from, $args));
        $column_placeholders = implode(', ', array_fill(0, count($fields), '%i'));
        $sql = 'SELECT ' . $column_placeholders . $from . ' ORDER BY %i LIMIT %d OFFSET %d';
        $args = array_merge($fields, $args, [$source['key'], 20, ($page - 1) * 20]);
        // phpcs:ignore WordPress.DB.PreparedSQL.NotPrepared -- prepare_geo_query() binds all identifiers and values.
        $rows = $wpdb->get_results($this->prepare_geo_query($sql, $args), ARRAY_A);
        if ($wpdb->last_error) throw new RuntimeException('读取数据失败，请检查数据表和映射');
        return ['rows' => $rows ?: [], 'total' => $total];
    }

    private function records($source, $search = '', $page = 1)
    {
        if ($source['type'] === 'table') {
            $result = $this->query_table($source, $search, $page);
        } elseif ($source['type'] === 'post_type') {
            $query = new WP_Query(['post_type' => $source['postType'], 'post_status' => 'publish', 'has_password' => false, 'posts_per_page' => 20, 'paged' => $page, 's' => $search, 'orderby' => 'ID', 'order' => 'DESC', 'fields' => 'ids']);
            $rows = [];
            foreach ($query->posts as $id) {
                $raw = $this->post_type_raw($source, $id);
                if ($raw) $rows[] = $raw;
            }
            $result = ['rows' => $rows, 'total' => (int) $query->found_posts];
        } else {
            add_filter('posts_search', [$this, 'product_search'], 20, 2);
            try {
                $query = new WP_Query(['post_type' => 'product', 'post_status' => 'publish', 'has_password' => false, 'posts_per_page' => 20, 'paged' => $page, 's' => $search, 'baiduseo_custom_geo_search' => $search, 'orderby' => 'ID', 'order' => 'DESC', 'fields' => 'ids', 'tax_query' => [['taxonomy' => 'product_visibility', 'field' => 'name', 'terms' => ['exclude-from-catalog'], 'operator' => 'NOT IN']]]);
            } finally {
                remove_filter('posts_search', [$this, 'product_search'], 20);
            }
            $rows = [];
            foreach ($query->posts as $id) {
                $raw = $this->woo_raw($id);
                if ($raw) $rows[] = $raw;
            }
            $result = ['rows' => $rows, 'total' => (int) $query->found_posts];
        }
        $items = [];
        foreach ($result['rows'] as $raw) {
            $values = $this->values($source, $raw);
            $items[] = ['id' => $values['id'], 'title' => $values['title'] ?? '', 'url' => $values['url'], 'values' => $values, 'hasOverride' => is_array(get_option($this->config_key($source['id'], $values['id']), false))];
        }
        return ['items' => $items, 'total' => $result['total'], 'page' => $page, 'totalPages' => max(1, (int) ceil($result['total'] / 20))];
    }

    public function product_search($sql, $query)
    {
        global $wpdb;
        $search = $query->get('baiduseo_custom_geo_search');
        if (!is_string($search) || $search === '') return $sql;
        $pattern = '%' . $wpdb->esc_like($search) . '%';
        return $wpdb->prepare(
            " AND ({$wpdb->posts}.post_title LIKE %s OR CAST({$wpdb->posts}.ID AS CHAR) = %s
                OR EXISTS (SELECT 1 FROM {$wpdb->postmeta} AS custom_geo_sku
                    WHERE custom_geo_sku.post_id = {$wpdb->posts}.ID
                    AND custom_geo_sku.meta_key = %s AND custom_geo_sku.meta_value LIKE %s))",
            $pattern, $search, '_sku', $pattern
        );
    }

    private function record($source, $id)
    {
        if ($id === '' || strlen($id) > 191) throw new RuntimeException('记录标识无效');
        if ($source['type'] === 'post_type') {
            if (!ctype_digit((string) $id)) throw new RuntimeException('内容标识无效');
            $raw = $this->post_type_raw($source, (int) $id);
        } elseif ($source['type'] === 'woocommerce') {
            if (!ctype_digit((string) $id)) throw new RuntimeException('产品标识无效');
            $raw = $this->woo_raw((int) $id);
        } else {
            $result = $this->query_table($source, '', 1, [$source['key'] => $id]);
            $raw = $result['total'] === 1 ? $result['rows'][0] : null;
        }
        if (!$raw) throw new RuntimeException('记录不存在或不符合当前数据来源的筛选规则');
        $values = $this->values($source, $raw);
        if ($values['id'] !== (string) $id) throw new RuntimeException('记录标识不匹配');
        return $values;
    }

    private function route_record($source, $url)
    {
        if ($source['type'] !== 'table') return null;
        $normalize_path = function ($value) { return preg_replace('~/(?=\?|$)~', '', $value); };
        $pattern = preg_quote($normalize_path(home_url($source['urlTemplate'])), '~');
        $bindings = $this->path_mappings($source);
        foreach ($bindings as $token => $column) $pattern = str_replace(preg_quote('{' . $token . '}', '~'), '(?P<' . $token . '>[^/?&#]+)', $pattern);
        if (!preg_match('~^' . $pattern . '$~D', $normalize_path($url), $matches)) return null;
        $lookup = [];
        foreach ($bindings as $token => $column) {
            if (!isset($matches[$token]) || $matches[$token] === '') continue;
            $value = rawurldecode($matches[$token]);
            if (isset($lookup[$column]) && $lookup[$column] !== $value) return null;
            $lookup[$column] = $value;
        }
        if (!$lookup) return null;
        $result = $this->query_table($source, '', 1, $lookup);
        if ($result['total'] !== 1) return null;
        $values = $this->values($source, $result['rows'][0]);
        if ($normalize_path($values['url']) !== $normalize_path($url)) return null;
        $values['url'] = $url;
        return $values;
    }

    public function default_config($source_type = '')
    {
        $fields = [];
        foreach (array_keys($this->field_roles()) as $field) $fields[$field] = ['mode' => 'auto', 'value' => '', 'literal' => true];
        $form = [];
        foreach (['companyName', 'companyAddress', 'phone', 'email', 'serviceName', 'areaServed', 'faqText', 'wechat', 'weibo', 'zhihu', 'bili', 'xurl', 'linkedin', 'facebook', 'youtube', 'ogImage', 'twitterImage', 'baiduVerify', 'bingVerify', 'soVerify', 'sogouVerify', 'shenmaVerify'] as $key) $form[$key] = '';
        $form['ogImageMode'] = $form['twitterImageMode'] = 'auto';
        $form['defaultProductImage'] = '';
        $form['companyImage'] = '';
        $form['postalCode'] = $form['addressLocality'] = '';
        foreach (['shippingCountry', 'shippingRate', 'handlingMinDays', 'handlingMaxDays', 'transitMinDays', 'transitMaxDays', 'returnCountry', 'returnCategory', 'returnDays', 'returnMethod', 'returnFees'] as $key) $form[$key] = '';
        return ['version' => 2, 'switches' => ['socialMaster' => true, 'og' => true, 'twitter' => true, 'cn' => false, 'verify' => true, 'schema' => true], 'fields' => $fields, 'form' => $form, 'schemaType' => $source_type === 'woocommerce' ? 'Product' : 'OrganizationWebSite', 'schemaMode' => 'builder', 'customJson' => ''];
    }

    private function sanitize_config($input, $source)
    {
        if (!is_array($input)) throw new RuntimeException('配置格式错误');
        if (!isset($input['fields']) || !is_array($input['fields'])) throw new RuntimeException('配置缺少字段来源');
        $config = $this->default_config($source['type']);
        foreach ($this->field_definitions($source) as $definition) {
            if (!isset($config['fields'][$definition['key']])) $config['fields'][$definition['key']] = ['mode' => 'auto', 'value' => '', 'literal' => true];
        }
        $config['version'] = isset($input['version']) && (int) $input['version'] >= 2 ? 2 : 1;
        $switches = isset($input['switches']) && is_array($input['switches']) ? $input['switches'] : [];
        foreach ($config['switches'] as $key => $value) $config['switches'][$key] = array_key_exists($key, $switches) ? !empty($switches[$key]) : $value;
        $variables = array_merge(['id', 'url', 'site_name'], array_column($source['mappings'], 'key'));
        foreach ($config['fields'] as $key => $field) {
            $next = $input['fields'][$key] ?? $field;
            if (!is_array($next) || !in_array($next['mode'] ?? '', ['auto', 'manual', 'none'], true)) {
                throw new RuntimeException('字段来源无效：' . esc_html($key));
            }
            $value = $this->text($next['value'] ?? '', true);
            if (strlen($value) > 4000) {
                throw new RuntimeException('字段内容过长：' . esc_html($key));
            }
            $literal = $config['version'] >= 2 || !empty($next['literal']);
            if (!$literal) {
                preg_match_all('/\{([a-z][a-z0-9_]*)\}/', $value, $tokens);
                if (array_diff($tokens[1], $variables)) {
                    throw new RuntimeException('旧配置中包含未映射的变量：' . esc_html($key));
                }
            }
            $config['fields'][$key] = ['mode' => $next['mode'], 'value' => $value, 'literal' => $literal];
        }
        $input_form = $input['form'] ?? [];
        if (!is_array($input_form)) throw new RuntimeException('配置表单格式错误');
        $url_fields = ['wechat', 'weibo', 'zhihu', 'bili', 'xurl', 'linkedin', 'facebook', 'youtube', 'ogImage', 'twitterImage', 'defaultProductImage', 'companyImage'];
        foreach ($config['form'] as $key => $default) {
            if (substr($key, -4) === 'Mode') {
                $mode = $input_form[$key] ?? 'auto';
                if (!in_array($mode, ['auto', 'manual', 'none'], true)) throw new RuntimeException('图片来源无效');
                $config['form'][$key] = $mode;
                continue;
            }
            $value = $this->text($input_form[$key] ?? '', $key === 'faqText');
            if (strlen($value) > ($key === 'faqText' ? 20000 : 4000)) {
                throw new RuntimeException('配置内容过长：' . esc_html($key));
            }
            if (in_array($key, $url_fields, true)) $value = esc_url_raw($value, ['http', 'https']);
            $config['form'][$key] = $value;
        }
        foreach (['shippingCountry', 'returnCountry'] as $key) $config['form'][$key] = strtoupper(trim($config['form'][$key]));
        $policies = $this->product_policies($config['form'], 'USD');
        if ($policies['warnings'] && ($input['schemaType'] ?? '') === 'Product' && ($input['schemaMode'] ?? '') !== 'custom') {
            throw new RuntimeException(esc_html(implode(' ', $policies['warnings'])));
        }
        if (!in_array($input['schemaType'] ?? '', ['OrganizationWebSite', 'LocalBusiness', 'Article', 'CollectionPage', 'Service', 'FAQPage', 'Product', 'WebPage'], true)) throw new RuntimeException('结构化数据类型无效');
        $config['schemaType'] = $input['schemaType'];
        $config['schemaMode'] = ($input['schemaMode'] ?? '') === 'custom' ? 'custom' : 'builder';
        $json = isset($input['customJson']) && is_string($input['customJson']) ? trim($input['customJson']) : '';
        if (strlen($json) > 50000) throw new RuntimeException('高级 JSON 超过大小限制');
        if ($config['schemaMode'] === 'custom' && (!is_array(json_decode($json, true)) || json_last_error() !== JSON_ERROR_NONE)) throw new RuntimeException('高级 JSON 格式错误，请填写 JSON 对象或数组');
        $config['customJson'] = $json;
        $config['useCommon'] = true;
        $config['enabled'] = !array_key_exists('enabled', $input) || !empty($input['enabled']);
        return $config;
    }

    private function resolve_common($config, $uses_common = null)
    {
        $common = baiduseo_common::baiduseo_geo_common_config();
        foreach (['wechat','weibo','zhihu','bili','xurl','linkedin','facebook','youtube'] as $key) $common['form'][$key] = esc_url_raw($common['form'][$key] ?? '', ['http', 'https']);
        $config['form'] = array_merge($config['form'], $common['form']);
        $config['form']['baiduVerify'] = $config['form']['bingVerify'] = '';
        $config['switches'] = array_merge($config['switches'], array_map('boolval', $common['switchState']));
        $config['useCommon'] = true;
        return $config;
    }

    private function effective_config($config, $source)
    {
        $uses_common = baiduseo_common::baiduseo_geo_uses_common($config);
        $config = $this->sanitize_config(is_array($config) && $config ? $config : $this->default_config($source['type']), $source);
        return $this->resolve_common($config, $uses_common);
    }

    public function ajax()
    {
        if (!current_user_can('manage_options') || !check_ajax_referer('baiduseo', 'nonce', false)) wp_send_json(['code' => 0, 'msg' => '没有权限或会话已过期']);
        try {
            $operation = isset($_POST['operation']) ? sanitize_key(wp_unslash($_POST['operation'])) : '';
            $source_id = isset($_POST['sourceId']) ? sanitize_key(wp_unslash($_POST['sourceId'])) : '';
            $record_id = '';
            if (isset($_POST['recordId'])) {
                if (!is_string($_POST['recordId'])) {
                    throw new RuntimeException('记录标识无效');
                }
                // phpcs:ignore WordPress.Security.ValidatedSanitizedInput.InputNotSanitized -- text() validates UTF-8 and strips tags while preserving literal percent sequences in custom record keys.
                $record_id = $this->text(wp_unslash($_POST['recordId']));
            }
            $payload = '{}';
            if (isset($_POST['payload'])) {
                if (!is_string($_POST['payload'])) {
                    throw new RuntimeException('请求格式错误');
                }
                // phpcs:ignore WordPress.Security.ValidatedSanitizedInput.InputNotSanitized -- Decode size-limited JSON below, then validate and sanitize fields for each operation.
                $payload = wp_unslash($_POST['payload']);
            }
            if (strlen($payload) > 150000) throw new RuntimeException('配置内容过大');
            $input = json_decode($payload, true);
            if (!is_array($input)) throw new RuntimeException('请求格式错误');
            $sources = $this->sources();
            $data = [];
            if ($operation === 'catalog') {
                foreach ($sources as &$item) {
                    try { $this->validate_source($item); $item['error'] = ''; }
                    catch (RuntimeException $failure) { $item['error'] = $failure->getMessage(); }
                }
                unset($item);
                $data = ['sources' => array_values($sources), 'tables' => $this->tables(), 'wooAvailable' => function_exists('wc_get_product'), 'wooColumns' => $this->woo_columns(), 'postTypes' => $this->content_types(), 'postTypeColumns' => $this->post_type_columns(), 'defaultConfig' => $this->default_config(), 'schemaTargets' => $this->schema_targets(), 'fieldRoles' => $this->field_roles()];
            } elseif ($operation === 'suggest_content_type') {
                $data = $this->post_type_source($this->text($input['postType'] ?? ''));
            } elseif ($operation === 'columns') {
                $data = $this->columns(sanitize_text_field($input['table'] ?? ''));
            } elseif ($operation === 'suggest_source') {
                $data = $this->suggest_source($input);
            } elseif (in_array($operation, ['save_source', 'save_simple_source', 'test_source', 'preview_source'], true)) {
                if ($operation === 'save_simple_source' && empty($input['publicConfirmed']) && ($input['type'] ?? '') === 'table' && empty($input['statusField'])) throw new RuntimeException('请确认该表的记录均可公开，或在高级设置中限制公开状态');
                $source = $this->validate_source($input);
                if ($source_id !== '' && !isset($sources[$source_id])) throw new RuntimeException('数据集不存在，请刷新');
                if ($source_id === '' && count($sources) >= 20) throw new RuntimeException('最多创建 20 个数据集');
                if ($source_id !== '') {
                    foreach (['type', 'postType', 'table', 'key'] as $identity) if (($sources[$source_id][$identity] ?? '') !== $source[$identity]) throw new RuntimeException('已保存数据集的来源类型、表和唯一标识不可更换，请新建数据集');
                }
                foreach ($sources as $other_id => $other) {
                    if ($other_id === $source_id) continue;
                    if ($source['type'] === 'woocommerce' && $other['type'] === 'woocommerce') throw new RuntimeException('已存在 WooCommerce 数据集，请使用已有数据集');
                    if ($source['type'] === 'post_type' && $other['type'] === 'post_type' && $source['postType'] === $other['postType']) throw new RuntimeException('该内容类型已接入，请使用已有配置');
                    if ($source['type'] === 'table' && $other['type'] === 'table' && preg_replace('/\{[a-z][a-z0-9_]*\}/', '{}', preg_replace('~/(?=\?|$)~', '', $source['urlTemplate'])) === preg_replace('/\{[a-z][a-z0-9_]*\}/', '{}', preg_replace('~/(?=\?|$)~', '', $other['urlTemplate']))) throw new RuntimeException('访问规则与已有数据集冲突');
                }
                $source['id'] = $source_id ?: str_replace('-', '', wp_generate_uuid4());
                $list = $this->records($source);
                if (!$list['items'] && $source['type'] === 'table') throw new RuntimeException('未找到符合条件的样例记录，请检查数据来源及筛选规则');
                $sample = $list['items'][0]['values'] ?? null;
                if ($sample && ($sample['id'] === '' || strlen($sample['id']) > 191)) throw new RuntimeException('样例的唯一标识无效');
                if ($source['type'] === 'table') {
                    $resolved = $this->route_record($source, $sample['url']);
                    if (!$resolved || $resolved['id'] !== $sample['id']) throw new RuntimeException('访问路径不能唯一反向定位样例记录，请检查地址变量映射、唯一标识和路径规则');
                }
                $sample_config = $sample ? get_option($this->config_key($source['id'], $sample['id']), false) : false;
                if (!is_array($sample_config)) $sample_config = get_option($this->config_key($source['id']), false);
                $data = ['source' => $source, 'sample' => $sample, 'preview' => $sample ? $this->render($this->effective_config($sample_config, $source), $sample, $source) : null];
                if ($operation === 'save_source' || $operation === 'save_simple_source') {
                    $defaults = get_option($this->config_key($source['id']), false);
                    if (is_array($defaults)) $this->sanitize_config($defaults, $source);
                    if ($operation === 'save_simple_source') {
                        $schema_type = $input['simpleSchemaType'] ?? '';
                        if (!in_array($schema_type, ['Product', 'Article', 'WebPage'], true)) throw new RuntimeException('请选择产品、文章或其他内容类型');
                        $simple = $this->effective_config($defaults, $source);
                        $simple['schemaType'] = $schema_type;
                        $simple = $this->sanitize_config($simple, $source);
                    }
                    $sources[$source['id']] = $source;
                    $this->store('baiduseo_custom_geo_sources', $sources);
                    if (isset($simple)) {
                        $stored_simple = baiduseo_common::baiduseo_geo_restore_common($simple);
                        unset($stored_simple['switches']);
                        $this->store($this->config_key($source['id']), $stored_simple);
                        $override = $sample ? get_option($this->config_key($source['id'], $sample['id']), false) : false;
                        $data['preview'] = $sample ? $this->render($this->effective_config(is_array($override) ? $override : $simple, $source), $sample, $source) : null;
                    }
                }
            } else {
                if (!isset($sources[$source_id])) throw new RuntimeException('尚未选择数据来源，请前往选择');
                $source = $this->validate_source($sources[$source_id]);
                $defaults = get_option($this->config_key($source_id), false);
                if ($operation === 'records') {
                    $search = sanitize_text_field($input['search'] ?? '');
                    $page = max(1, min(100000, absint($input['page'] ?? 1)));
                    $data = $this->records($source, $search, $page);
                } elseif ($operation === 'load_config') {
                    $values = $record_id !== '' ? $this->record($source, $record_id) : null;
                    $override = $record_id !== '' ? get_option($this->config_key($source_id, $record_id), false) : false;
                    $config = $this->effective_config(is_array($override) && $override ? $override : $defaults, $source);
                    $data = ['config' => $config, 'usesCommon' => !empty($config['useCommon']), 'hasOverride' => is_array($override), 'hasDefaults' => is_array($defaults), 'values' => $values, 'fieldDefinitions' => $this->field_definitions($source)];
                } elseif ($operation === 'save_config' || $operation === 'save_simple_config') {
                    if ($record_id !== '') $this->record($source, $record_id);
                    $config = $this->sanitize_config($input, $source);
                    $stored = baiduseo_common::baiduseo_geo_restore_common($config);
                    unset($stored['switches']);
                    $this->store($this->config_key($source_id, $record_id), $stored);
                    $data = ['config' => $this->resolve_common($config), 'usesCommon' => !empty($config['useCommon'])];
                } elseif ($operation === 'restore_common') {
                    if ($record_id !== '') $this->record($source, $record_id);
                    $existing = $record_id !== '' ? get_option($this->config_key($source_id, $record_id), false) : $defaults;
                    if (!is_array($existing) || !$existing) $existing = $defaults;
                    $config = $this->effective_config($existing, $source);
                    $config = baiduseo_common::baiduseo_geo_restore_common($config);
                    unset($config['switches']);
                    $this->store($this->config_key($source_id, $record_id), $config);
                    $data = ['usesCommon' => true];
                } elseif ($operation === 'restore') {
                    if ($record_id === '') throw new RuntimeException('请先选择记录');
                    $this->record($source, $record_id);
                    $key = $this->config_key($source_id, $record_id);
                    if (get_option($key, false) !== false && !delete_option($key)) throw new RuntimeException('恢复继承失败，请重试');
                } elseif ($operation === 'preview') {
                    $values = $record_id !== '' ? $this->record($source, $record_id) : [];
                    $data = $this->render($this->sanitize_config($input, $source), $values, $source);
                } else {
                    throw new RuntimeException('不支持的操作');
                }
            }
            wp_send_json(['code' => 1, 'data' => $data]);
        } catch (RuntimeException $failure) {
            wp_send_json(['code' => 0, 'msg' => $failure->getMessage()]);
        }
    }

    private function default_product_currency($source)
    {
        if (($source['type'] ?? '') === 'woocommerce' && function_exists('get_woocommerce_currency')) {
            $currency = strtoupper(trim((string) get_woocommerce_currency()));
            if (preg_match('/^[A-Z]{3}$/D', $currency)) return $currency;
        }
        return 'USD';
    }

    private function has_product_price($price)
    {
        return $price !== '' && is_numeric($price) && is_finite((float) $price) && (float) $price >= 0;
    }

    private function default_product_image($form)
    {
        $configured = esc_url_raw($form['defaultProductImage'] ?? '', ['http', 'https']);
        $parts = wp_parse_url($configured);
        if ($parts && !empty($parts['host']) && in_array($parts['scheme'] ?? '', ['http', 'https'], true)) return $configured;
        return esc_url_raw(plugins_url('images/default-product.png', BAIDUSEO_FILE), ['http', 'https']);
    }

    private function valid_product_rating($value)
    {
        return is_numeric($value) && (float) $value >= 1 && (float) $value <= 5;
    }

    private function product_availability($value)
    {
        $value = strtolower(trim(preg_replace('~^https?://schema\.org/~i', '', trim($value))));
        if ($value === 'onbackorder') $value = 'backorder';
        foreach (['InStock', 'OutOfStock', 'BackOrder', 'PreOrder', 'Discontinued', 'InStoreOnly', 'LimitedAvailability', 'OnlineOnly', 'PreSale', 'SoldOut'] as $state) {
            if (strtolower($state) === $value) return 'https://schema.org/' . $state;
        }
        return '';
    }

    private function valid_gtin($value)
    {
        if (!preg_match('/^(?:\d{8}|\d{12}|\d{13}|\d{14})$/D', $value)) return false;
        $sum = 0;
        $weight = 3;
        for ($index = strlen($value) - 2; $index >= 0; $index--) {
            $sum += (int) $value[$index] * $weight;
            $weight = 4 - $weight;
        }
        return (10 - $sum % 10) % 10 === (int) substr($value, -1);
    }

    private function day_count($value)
    {
        return is_scalar($value) && preg_match('/^\d{1,5}$/D', (string) $value);
    }

    private function product_policies($form, $currency)
    {
        $properties = [];
        $warnings = [];
        $shipping_keys = ['shippingCountry', 'shippingRate', 'handlingMinDays', 'handlingMaxDays', 'transitMinDays', 'transitMaxDays'];
        $has_shipping = false;
        foreach ($shipping_keys as $key) if ($form[$key] !== '') $has_shipping = true;
        if ($has_shipping) {
            $valid = preg_match('/^[A-Z]{2}$/D', $form['shippingCountry']) && $this->has_product_price($form['shippingRate']);
            foreach (array_slice($shipping_keys, 2) as $key) $valid = $valid && $this->day_count($form[$key]);
            $valid = $valid && (int) $form['handlingMinDays'] <= (int) $form['handlingMaxDays'] && (int) $form['transitMinDays'] <= (int) $form['transitMaxDays'];
            if ($valid) $properties['shippingDetails'] = [
                '@type' => 'OfferShippingDetails',
                'shippingDestination' => ['@type' => 'DefinedRegion', 'addressCountry' => $form['shippingCountry']],
                'shippingRate' => ['@type' => 'MonetaryAmount', 'value' => $form['shippingRate'], 'currency' => $currency],
                'deliveryTime' => ['@type' => 'ShippingDeliveryTime',
                    'handlingTime' => ['@type' => 'QuantitativeValue', 'minValue' => (int) $form['handlingMinDays'], 'maxValue' => (int) $form['handlingMaxDays'], 'unitCode' => 'DAY'],
                    'transitTime' => ['@type' => 'QuantitativeValue', 'minValue' => (int) $form['transitMinDays'], 'maxValue' => (int) $form['transitMaxDays'], 'unitCode' => 'DAY']]
            ];
            else $warnings[] = '配送信息不完整或无效，未输出 shippingDetails；请填写两位国家代码、非负运费及完整的备货和运输天数范围。';
        }
        $has_return = false;
        foreach (['returnCountry', 'returnCategory', 'returnDays', 'returnMethod', 'returnFees'] as $key) if ($form[$key] !== '') $has_return = true;
        if ($has_return) {
            $categories = ['MerchantReturnFiniteReturnWindow', 'MerchantReturnNotPermitted', 'MerchantReturnUnlimitedWindow'];
            $valid = preg_match('/^[A-Z]{2}$/D', $form['returnCountry']) && in_array($form['returnCategory'], $categories, true);
            if ($form['returnCategory'] === 'MerchantReturnFiniteReturnWindow') $valid = $valid && $this->day_count($form['returnDays']);
            if ($form['returnMethod'] !== '') $valid = $valid && in_array($form['returnMethod'], ['ReturnByMail', 'ReturnInStore', 'ReturnAtKiosk'], true);
            if ($form['returnFees'] !== '') $valid = $valid && in_array($form['returnFees'], ['FreeReturn', 'ReturnFeesCustomerResponsibility'], true);
            if ($valid) {
                $policy = ['@type' => 'MerchantReturnPolicy', 'applicableCountry' => $form['returnCountry'], 'returnPolicyCategory' => 'https://schema.org/' . $form['returnCategory']];
                if ($form['returnCategory'] === 'MerchantReturnFiniteReturnWindow') $policy['merchantReturnDays'] = (int) $form['returnDays'];
                if ($form['returnCategory'] !== 'MerchantReturnNotPermitted') foreach (['returnMethod', 'returnFees'] as $key) if ($form[$key] !== '') $policy[$key] = 'https://schema.org/' . $form[$key];
                $properties['hasMerchantReturnPolicy'] = $policy;
            } else $warnings[] = '退货信息不完整或无效，未输出 hasMerchantReturnPolicy；请填写适用国家和退货类型，限期退货还需填写天数。';
        }
        return ['properties' => $properties, 'warnings' => $warnings];
    }

    private function schema($config, $resolved, $url, $source = [])
    {
        if (!$config['switches']['schema']) return [];
        if ($config['schemaMode'] === 'custom') return json_decode($config['customJson'], true);
        $form = $config['form'];
        $type = $config['schemaType'];
        $page = ['@type' => $type === 'Article' ? ['Article', 'BlogPosting'] : (in_array($type, ['CollectionPage', 'FAQPage', 'Product'], true) ? $type : 'WebPage'), '@id' => $url !== '' ? $url . '#webpage' : '', 'url' => $url, 'name' => $resolved['title'], 'description' => $resolved['desc'], 'image' => $resolved['image']];
        if ($type === 'Product') {
            if ($resolved['brand'] !== '') $page['brand'] = ['@type' => 'Brand', 'name' => $resolved['brand']];
            if ($resolved['sku'] !== '') $page['sku'] = $resolved['sku'];
            if ($this->valid_gtin($resolved['gtin'])) $page['gtin'] = $resolved['gtin'];
            if ($resolved['mpn'] !== '') $page['mpn'] = $resolved['mpn'];
            if ($this->valid_product_rating($resolved['ratingValue']) && ctype_digit($resolved['reviewCount']) && (int) $resolved['reviewCount'] > 0) {
                $page['aggregateRating'] = ['@type' => 'AggregateRating', 'ratingValue' => $resolved['ratingValue'], 'reviewCount' => (int) $resolved['reviewCount']];
            }
            if (trim($resolved['reviewAuthor']) !== '' && trim($resolved['reviewBody']) !== '' && $this->valid_product_rating($resolved['reviewRating'])) {
                $page['review'] = ['@type' => 'Review', 'author' => ['@type' => 'Person', 'name' => $resolved['reviewAuthor']], 'reviewRating' => ['@type' => 'Rating', 'ratingValue' => $resolved['reviewRating']], 'reviewBody' => $resolved['reviewBody']];
            }
            $offer = ['@type' => 'Offer', 'url' => $url, 'price' => $this->has_product_price($resolved['price']) ? $resolved['price'] : self::DEFAULT_PRODUCT_PRICE, 'priceCurrency' => $resolved['currency']];
            $availability = $this->product_availability($resolved['availability']);
            if ($availability !== '') $offer['availability'] = $availability;
            $page['offers'] = array_merge($offer, $this->product_policies($form, $resolved['currency'])['properties']);
        }
        $links = [];
        foreach (['wechat', 'weibo', 'zhihu', 'bili', 'xurl', 'linkedin', 'facebook', 'youtube'] as $key) if ($form[$key] !== '') $links[] = $form[$key];
        $org_id = $url !== '' ? $url . '#organization' : '';
        $website_id = $url !== '' ? $url . '#website' : '';
        $graph = [];
        $graph[] = ['@type' => $type === 'LocalBusiness' ? ['Organization', 'LocalBusiness'] : 'Organization', '@id' => $org_id, 'name' => $form['companyName'], 'url' => $url, 'logo' => $resolved['image'], 'description' => $resolved['desc'], 'telephone' => $form['phone'], 'email' => $form['email'], 'address' => ['@type' => 'PostalAddress', 'streetAddress' => $form['companyAddress'], 'addressCountry' => 'CN'], 'sameAs' => $links];
        foreach (['postalCode', 'addressLocality'] as $key) {
            if (trim($form[$key]) !== '') $graph[0]['address'][$key] = trim($form[$key]);
        }
        $company_image = esc_url_raw($form['companyImage'], ['http', 'https']);
        $company_image_parts = wp_parse_url($company_image);
        if ($company_image_parts && !empty($company_image_parts['host']) && in_array($company_image_parts['scheme'] ?? '', ['http', 'https'], true)) $graph[0]['image'] = $company_image;
        $graph[] = ['@type' => 'WebSite', '@id' => $website_id, 'url' => $url, 'name' => $resolved['title'], 'publisher' => ['@id' => $org_id]];
        if ($type === 'Product') $page['mainEntityOfPage'] = ['@type' => 'WebPage', '@id' => $url . '#webpage'];
        else $page['isPartOf'] = ['@id' => $website_id];
        if ($type === 'Product') $page['@id'] = $url . '#product';
        if ($type === 'Article') {
            $page['headline'] = $resolved['title'];
            $page['author'] = ['@type' => 'Person', 'name' => $resolved['author']];
            $page['datePublished'] = $resolved['published'];
            $page['dateModified'] = $resolved['modified'];
            $page['publisher'] = ['@id' => $org_id];
            $page['mainEntityOfPage'] = ['@type' => 'WebPage', '@id' => $url];
            $page['keywords'] = $resolved['keywords'];
        }
        if ($type === 'FAQPage') {
            $questions = [];
            foreach (preg_split('/\r\n|\r|\n/', $form['faqText']) as $line) {
                $parts = array_map('trim', explode('|', $line, 2));
                if (count($parts) === 2 && $parts[0] !== '' && $parts[1] !== '') $questions[] = ['@type' => 'Question', 'name' => $parts[0], 'acceptedAnswer' => ['@type' => 'Answer', 'text' => $parts[1]]];
            }
            $page['mainEntity'] = $questions;
        }
        $graph[] = $page;
        if ($type === 'Service') $graph[] = ['@type' => 'Service', '@id' => $url !== '' ? $url . '#service' : '', 'name' => $form['serviceName'] !== '' ? $form['serviceName'] : $resolved['title'], 'description' => $resolved['desc'], 'provider' => ['@id' => $org_id], 'areaServed' => $form['areaServed'], 'url' => $url];
        foreach ($source['mappings'] ?? [] as $mapping) {
            if (empty($mapping['target']) || !array_key_exists($mapping['key'], $resolved) || $resolved[$mapping['key']] === '') continue;
            if ($mapping['target'] === 'page.gtin' && !$this->valid_gtin($resolved[$mapping['key']])) continue;
            $definition = $this->schema_targets()[$mapping['target']] ?? null;
            if (!$definition || ($definition['types'] && !in_array($type, $definition['types'], true))) continue;
            $parts = explode('.', $mapping['target']);
            $node_name = array_shift($parts);
            if ($node_name === 'organization' && in_array($parts[0], ['name', 'image', 'address', 'telephone', 'email', 'sameAs'], true)) continue;
            $index = $node_name === 'organization' ? 0 : ($node_name === 'website' ? 1 : 2);
            if (!isset($graph[$index])) continue;
            if (count($parts) === 2) {
                if (!isset($graph[$index][$parts[0]])) $graph[$index][$parts[0]] = ['@type' => $definition['nestedType']];
                $graph[$index][$parts[0]][$parts[1]] = $resolved[$mapping['key']];
            } else $graph[$index][$parts[0]] = $resolved[$mapping['key']];
        }
        foreach ($graph as &$node) {
            if (isset($node['author']) && ($node['author']['name'] ?? '') === '') unset($node['author']);
            if (isset($node['address']) && count(array_filter($node['address'], function ($value, $key) { return !in_array($key, ['@type', 'addressCountry'], true) && $value !== ''; }, ARRAY_FILTER_USE_BOTH)) === 0) unset($node['address']);
        }
        unset($node);
        return $this->omit_empty_schema_values(['@context' => 'https://schema.org', '@graph' => $graph]);
    }

    private function omit_empty_schema_values($node)
    {
        $is_list = array_keys($node) === array_keys(array_values($node));
        foreach ($node as $key => $value) {
            if (is_array($value)) $value = $this->omit_empty_schema_values($value);
            if ($value === '' || $value === null || $value === []) unset($node[$key]);
            else $node[$key] = $value;
        }
        return $is_list ? array_values($node) : $node;
    }

    private function preserve_product_fields($node)
    {
        if (!is_array($node)) return $node;
        foreach ($node as $key => $value) {
            if (is_array($value)) $node[$key] = $this->preserve_product_fields($value);
        }
        if (in_array('Offer', (array) ($node['@type'] ?? []), true)) {
            if (!$this->has_product_price($node['price'] ?? '') && !$this->has_product_price($node['priceSpecification']['price'] ?? '')) $node['price'] = self::DEFAULT_PRODUCT_PRICE;
            if (!isset($node['priceCurrency']) || $node['priceCurrency'] === '' || $node['priceCurrency'] === []) $node['priceCurrency'] = 'USD';
        }
        if (in_array('Product', (array) ($node['@type'] ?? []), true)) {
            // Use the configured default quote without creating reviews.
            if (!isset($node['offers']) || $node['offers'] === '' || $node['offers'] === []) {
                $node['offers'] = ['@type' => 'Offer', 'price' => self::DEFAULT_PRODUCT_PRICE, 'priceCurrency' => 'USD'];
            }
            foreach (['review', 'aggregateRating'] as $property) {
                if (!array_key_exists($property, $node) || $node[$property] === null || $node[$property] === [] || $node[$property] === '') $node[$property] = $property === 'review' ? [] : (object) [];
            }
        }
        return $node;
    }

    private function has_schema_offer($offers)
    {
        if (!is_array($offers)) return false;
        if (isset($offers['@type'])) {
            $types = (array) $offers['@type'];
            $price = $offers['price'] ?? ($offers['priceSpecification']['price'] ?? '');
            if (in_array('AggregateOffer', $types, true)) $price = $offers['lowPrice'] ?? '';
            return (in_array('Offer', $types, true) || in_array('AggregateOffer', $types, true)) && $this->has_product_price($price);
        }
        foreach ($offers as $offer) if ($this->has_schema_offer($offer)) return true;
        return false;
    }

    private function validate_schema($schema)
    {
        $errors = [];
        $warnings = [];
        $has_type = false;
        $has_text = function ($value) { return is_scalar($value) && trim((string) $value) !== ''; };
        $visit = function ($node) use (&$visit, &$errors, &$warnings, &$has_type, $has_text) {
            if (!is_array($node)) return;
            $types = isset($node['@type']) ? (array) $node['@type'] : [];
            if ($types) $has_type = true;
            if (in_array('Product', $types, true)) {
                if (!$has_text($node['name'] ?? '')) $errors[] = 'Product 缺少产品名称，未输出结构化数据。';
                if (!$this->has_schema_offer($node['offers'] ?? []) && !(array) ($node['review'] ?? []) && !(array) ($node['aggregateRating'] ?? [])) $warnings[] = '当前 Product 没有有效报价、评价或评分，请检查高级 JSON 中的产品信息。';
            }
            if (in_array('LocalBusiness', $types, true)) {
                if (!$has_text($node['name'] ?? '')) $errors[] = 'LocalBusiness 缺少公司 / 组织名称，未输出结构化数据。';
                $address = $node['address'] ?? '';
                if (!(is_array($address) ? $has_text($address['streetAddress'] ?? '') : $has_text($address))) $errors[] = 'LocalBusiness 缺少地址，未输出结构化数据。';
            }
            if (in_array('FAQPage', $types, true)) {
                $questions = $node['mainEntity'] ?? [];
                if (isset($questions['@type'])) $questions = [$questions];
                $valid = is_array($questions) && count($questions) > 0;
                foreach (is_array($questions) ? $questions : [] as $question) {
                    if (!is_array($question) || !in_array('Question', (array) ($question['@type'] ?? []), true) || !$has_text($question['name'] ?? '') || !is_array($question['acceptedAnswer'] ?? null) || !in_array('Answer', (array) ($question['acceptedAnswer']['@type'] ?? []), true) || !$has_text($question['acceptedAnswer']['text'] ?? '')) $valid = false;
                }
                if (!$valid) $errors[] = 'FAQPage 至少需要一组完整的问题与答案，未输出结构化数据。';
            }
            if (in_array('Article', $types, true) || in_array('BlogPosting', $types, true)) {
                foreach (['headline' => '标题', 'image' => '图片', 'author' => '作者', 'datePublished' => '发布时间', 'dateModified' => '修改时间'] as $key => $label) {
                    $value = $node[$key] ?? '';
                    if ($key === 'author' && is_array($value) && isset($value['@type'])) $value = $value['name'] ?? '';
                    if (empty($value)) $warnings[] = 'Article 建议提供' . $label . '；缺失不阻止输出。';
                }
                foreach (['datePublished', 'dateModified'] as $key) {
                    if (!$has_text($node[$key] ?? '')) continue;
                    $date = date_parse((string) $node[$key]);
                    if (!preg_match('/^\d{4}-\d{2}-\d{2}(?:T|$)/D', (string) $node[$key]) || $date['error_count'] || $date['warning_count']) $errors[] = 'Article 的 ' . $key . ' 格式无效，请使用 ISO 8601 日期。';
                }
            }
            if (in_array('Service', $types, true) && !$has_text($node['name'] ?? '')) $errors[] = 'Service 缺少服务名称，未输出结构化数据。';
            if (in_array('Organization', $types, true) && !in_array('LocalBusiness', $types, true) && !$has_text($node['name'] ?? '')) $warnings[] = 'Organization 建议填写公司 / 组织名称。';
            foreach ($node as $value) if (is_array($value)) $visit($value);
        };
        $visit($schema);
        if (!$has_type) $errors[] = '结构化数据未包含有效的 @type 节点。';
        return ['errors' => array_values(array_unique($errors)), 'warnings' => array_values(array_unique($warnings))];
    }

    private function verification($form)
    {
        $settings = [];
        if (class_exists('baiduseo_set') && class_exists('baiduseo_kp')) $settings = baiduseo_set::baiduseo_get_option(baiduseo_kp::baiduseo_wzt_log(), 'baiduseo_zz');
        if (!$settings) $settings = get_option('baiduseo_zz', []);
        if (!is_array($settings)) $settings = [];
        $url = wp_parse_url(str_replace('&#038;', '&', is_scalar($settings['zz_link'] ?? '') ? (string) ($settings['zz_link'] ?? '') : ''));
        $params = [];
        if (is_array($url) && isset($url['query'])) parse_str($url['query'], $params);
        $tokens = ['baidu-site-verification' => $form['baiduVerify'] !== '' ? $form['baiduVerify'] : ($params['token'] ?? ''), 'msvalidate.01' => $form['bingVerify'] !== '' ? $form['bingVerify'] : ($settings['bing_key'] ?? ''), '360-site-verification' => $form['soVerify'], 'sogou_site_verification' => $form['sogouVerify'], 'shenma-site-verification' => $form['shenmaVerify']];
        $html = '';
        foreach ($tokens as $name => $value) if (is_scalar($value) && strlen((string) $value) <= 256 && preg_match('/^[A-Za-z0-9._:-]+$/D', (string) $value)) $html .= '<meta name="' . esc_attr($name) . '" content="' . esc_attr((string) $value) . '">' . "\n";
        return $html;
    }

    public function render($config, $values, $source = [])
    {
        $rendered = $this->render_data($config, $values, $source);
        $rendered['schema'] = $rendered['schema'] ? wp_json_encode($rendered['schema'], self::SCHEMA_JSON_FLAGS) : '';
        return $rendered;
    }

    private function render_data($config, $values, $source)
    {
        $version = $config['version'] ?? 1;
        if ($version < 2) foreach ($config['fields'] ?? [] as $key => $field) { if (!array_key_exists('literal', $field)) $config['fields'][$key]['literal'] = false; }
        $config = array_replace_recursive($this->default_config(), $config);
        foreach ($this->field_definitions($source) as $definition) {
            if (!isset($config['fields'][$definition['key']])) $config['fields'][$definition['key']] = ['mode' => 'auto', 'value' => '', 'literal' => true];
        }
        $config = $this->resolve_common($config);
        if (array_key_exists('enabled', $config) && !$config['enabled']) $config['switches'] = array_fill_keys(array_keys($config['switches']), false);
        foreach (['shippingCountry', 'returnCountry'] as $key) $config['form'][$key] = strtoupper(trim($config['form'][$key]));
        $resolved = [];
        foreach ($config['fields'] as $key => $field) {
            $value = $field['mode'] === 'none' ? '' : ($field['mode'] === 'manual' ? $field['value'] : ($values[$key] ?? ''));
            $resolved[$key] = $field['mode'] === 'manual' && $version < 2 && empty($field['literal']) ? preg_replace_callback('/\{([a-z][a-z0-9_]*)\}/', function ($match) use ($values) { return $values[$match[1]] ?? ''; }, (string) $value) : (string) $value;
        }
        $price_defaulted = false;
        if ($config['schemaType'] === 'Product' && $config['schemaMode'] !== 'custom') {
            if (!$this->has_product_price($resolved['price'])) {
                $resolved['price'] = self::DEFAULT_PRODUCT_PRICE;
                $price_defaulted = true;
            }
            if ($config['fields']['currency']['mode'] === 'auto') {
                $resolved['currency'] = strtoupper(trim($resolved['currency']));
                if ($resolved['currency'] === '') $resolved['currency'] = $this->default_product_currency($source);
            }
            if (!preg_match('/^[A-Z]{3}$/D', $resolved['currency'])) $resolved['currency'] = 'USD';
        }
        foreach (['image', 'url'] as $key) $resolved[$key] = esc_url_raw($resolved[$key], ['http', 'https']);
        $image_defaulted = false;
        if ($config['schemaType'] === 'Product' && $config['schemaMode'] !== 'custom' && $config['fields']['image']['mode'] !== 'none') {
            $image_parts = wp_parse_url($resolved['image']);
            if (!$image_parts || empty($image_parts['host']) || !in_array($image_parts['scheme'] ?? '', ['http', 'https'], true)) {
                $resolved['image'] = $this->default_product_image($config['form']);
                $image_defaulted = true;
            }
        }
        $url = $resolved['url'];
        $form = $config['form'];
        $images = [];
        foreach (['og', 'twitter'] as $key) $images[$key] = $form[$key . 'ImageMode'] === 'none' ? '' : esc_url_raw($form[$key . 'ImageMode'] === 'manual' ? $form[$key . 'Image'] : $resolved['image'], ['http', 'https']);
        $switch = $config['switches'];
        $codes = ['og' => '', 'twitter' => '', 'cn' => '', 'verify' => ''];
        if ($switch['socialMaster']) {
            if ($switch['og']) {
                $codes['og'] .= '<meta property="og:type" content="' . ($config['schemaType'] === 'Article' ? 'article' : 'website') . '">' . "\n";
                foreach (['url' => $url, 'title' => $resolved['title'], 'description' => $resolved['desc'], 'image' => $images['og']] as $key => $value) if ($value !== '') $codes['og'] .= '<meta property="og:' . esc_attr($key) . '" content="' . esc_attr($value) . '">' . "\n";
            }
            if ($switch['twitter']) {
                $codes['twitter'] .= '<meta name="twitter:card" content="summary_large_image">' . "\n";
                foreach (['title' => $resolved['title'], 'description' => $resolved['desc'], 'image' => $images['twitter']] as $key => $value) if ($value !== '') $codes['twitter'] .= '<meta name="twitter:' . esc_attr($key) . '" content="' . esc_attr($value) . '">' . "\n";
            }
            if ($switch['cn']) foreach (['name' => $resolved['title'], 'description' => $resolved['desc'], 'image' => $resolved['image']] as $key => $value) if ($value !== '') $codes['cn'] .= '<meta itemprop="' . esc_attr($key) . '" content="' . esc_attr($value) . '">' . "\n";
            if ($switch['verify']) $codes['verify'] = $this->verification($form);
        }
        $meta = implode('', $codes);
        $schema = $this->preserve_product_fields($this->schema($config, $resolved, $url, $source));
        $errors = [];
        $warnings = [];
        if ($switch['schema']) {
            $validation = $this->validate_schema($schema);
            $errors = $validation['errors'];
            $warnings = $validation['warnings'];
            foreach ($source['mappings'] ?? [] as $mapping) {
                if (empty($mapping['target']) || $mapping['mode'] === 'none') continue;
                $definition = $this->schema_targets()[$mapping['target']] ?? null;
                if ($config['schemaMode'] === 'custom') $warnings[] = '高级 JSON 不自动合并来源中的输出属性。';
                elseif ($definition && $definition['types'] && !in_array($config['schemaType'], $definition['types'], true)) $warnings[] = $definition['label'] . ' 不适用于当前结构化类型，已省略。';
            }
            $warnings = array_values(array_unique($warnings));
            if ($config['schemaMode'] !== 'custom') {
                if ($resolved['title'] === '') $errors[] = '当前记录没有标题，请检查标题映射或单条覆盖，未输出结构化数据。';
                if ($config['schemaType'] === 'Product' && $resolved['image'] === '') $warnings[] = $config['fields']['image']['mode'] === 'none'
                    ? '当前产品图片已关闭，Product 不会输出 image；需要产品图片时请启用图片字段。'
                    : '当前产品未读取到图片，请设置特色图片、产品主图或图库、正文图片，也可在单条设置中手动选择图片；独立数据表请检查图片字段映射。';
                $parsed_url = wp_parse_url($url);
                if (!$parsed_url || empty($parsed_url['host']) || !in_array($parsed_url['scheme'] ?? '', ['http', 'https'], true)) $errors[] = '当前记录没有有效的页面 URL，未输出结构化数据。';
                if ($price_defaulted) $warnings[] = '未读取到有效产品价格，已使用默认价格 0.01；请确认价格与页面展示一致。';
                if ($image_defaulted) $warnings[] = '当前产品没有可用图片，已使用默认产品图；可在默认产品图设置中替换，或为这条产品选择图片。';
                if ($config['schemaType'] === 'Product') {
                    if (($resolved['ratingValue'] !== '' || $resolved['reviewCount'] !== '') && !(array) ($schema['@graph'][2]['aggregateRating'] ?? [])) $warnings[] = '汇总评分 aggregateRating 需要 1–5 的真实平均分和大于 0 的整数评价数量，请补齐后保存。';
                    if (($resolved['reviewAuthor'] !== '' || $resolved['reviewRating'] !== '' || $resolved['reviewBody'] !== '') && empty($schema['@graph'][2]['review'])) $warnings[] = '单条评价 review 需要评价人、1–5 的真实评分及评价内容；不完整时不会生成评价对象。';
                    if ($resolved['desc'] === '') $warnings[] = '当前产品缺少 description，请填写产品简介或正文，或手动配置描述。';
                    if ($resolved['brand'] === '' && !$this->valid_gtin($resolved['gtin']) && $resolved['mpn'] === '') $warnings[] = '当前产品没有品牌、有效 GTIN 或制造商编号，请填写真实品牌或商品标识；SKU 不等同于全球商品编码。';
                    if ($resolved['gtin'] !== '' && !$this->valid_gtin($resolved['gtin'])) $warnings[] = 'GTIN 格式或校验位无效，已省略；请填写真实的 8、12、13 或 14 位商品编码。';
                    $product_node = $schema['@graph'][2] ?? [];
                    if (empty($product_node['offers']['availability'])) $warnings[] = '当前产品缺少有效库存状态，请设置 availability；WooCommerce 自动读取实际库存。';
                    $policy_result = $this->product_policies($config['form'], $resolved['currency']);
                    $warnings = array_merge($warnings, $policy_result['warnings']);
                    if (empty($product_node['offers']['shippingDetails'])) $warnings[] = '尚未配置配送信息 shippingDetails，可在产品配送与退货设置中填写实际运费和时效。';
                    if (empty($product_node['offers']['hasMerchantReturnPolicy'])) $warnings[] = '尚未配置退货政策 hasMerchantReturnPolicy，可在产品配送与退货设置中填写适用国家及实际退货规则。';
                }
            }
        }
        return ['schemaType' => $config['schemaType'], 'schemaMode' => $config['schemaMode'], 'fieldModes' => array_map(function ($field) { return $field['mode']; }, $config['fields']), 'fieldDefinitions' => $this->field_definitions($source), 'title' => $resolved['title'], 'description' => $resolved['desc'], 'url' => $url, 'image' => $resolved['image'], 'ogImage' => $images['og'], 'twitterImage' => $images['twitter'], 'values' => $resolved, 'codes' => $codes, 'meta' => $meta, 'schema' => $errors ? [] : $schema, 'errors' => $errors, 'warnings' => $warnings];
    }

    private function current()
    {
        if ($this->checked) return $this->current;
        $this->checked = true;
        if (is_admin() || is_feed() || is_search() || is_404() || is_preview() || is_archive() || is_front_page() || is_home()) return null;
        $matches = [];
        $request = isset($_SERVER['REQUEST_URI']) ? esc_url_raw(wp_unslash($_SERVER['REQUEST_URI'])) : '';
        $home = wp_parse_url(home_url('/'));
        $origin = $home['scheme'] . '://' . $home['host'] . (isset($home['port']) ? ':' . $home['port'] : '');
        if ($request === '' || substr($request, 0, 1) !== '/' || substr($request, 0, 2) === '//') return null;
        foreach ($this->sources() as $source) {
            try {
                $source = $this->validate_source($source);
                $values = null;
                if ($source['type'] === 'post_type' && is_singular($source['postType'])) {
                    $raw = $this->post_type_raw($source, get_queried_object_id());
                    if ($raw) $values = $this->values($source, $raw);
                } elseif ($source['type'] === 'woocommerce' && is_singular('product')) {
                    $raw = $this->woo_raw(get_queried_object_id());
                    if ($raw) $values = $this->values($source, $raw);
                } elseif ($source['type'] === 'table') {
                    $values = $this->route_record($source, $origin . $request);
                }
                if (!$values) continue;
                $config = get_option($this->config_key($source['id'], $values['id']), false);
                if (!is_array($config)) $config = get_option($this->config_key($source['id']), false);
                $common = get_option('baiduseo_geo_common', false);
                if ((is_array($config) && $config) || (is_array($common) && $common)) $matches[] = ['source' => $source, 'config' => $this->effective_config($config, $source), 'values' => $values];
            } catch (RuntimeException $failure) {
                continue;
            }
        }
        if (count($matches) === 1) $this->current = $matches[0];
        return $this->current;
    }

    public function prepare_output()
    {
        $current = $this->current();
        if (!$current) return;
        add_filter('baiduseo_custom_geo_owns_geo', '__return_true');
        if ($current['source']['type'] === 'woocommerce' && $current['config']['switches']['schema']) {
            $rendered = $this->render_data($current['config'], $current['values'], $current['source']);
            if ($this->contains_product_schema($rendered['schema'])) add_filter('woocommerce_structured_data_product', '__return_empty_array', PHP_INT_MAX);
        }
        add_action('wp_head', [$this, 'output'], 2);
    }

    private function contains_product_schema($node)
    {
        if (!is_array($node)) return false;
        if (in_array('Product', (array) ($node['@type'] ?? []), true)) return true;
        foreach ($node as $value) if (is_array($value) && $this->contains_product_schema($value)) return true;
        return false;
    }


    public function output()
    {
        $rendered = $this->render_data($this->current['config'], $this->current['values'], $this->current['source']);
        echo wp_kses($rendered['meta'], [
            'meta' => ['name' => true, 'property' => true, 'itemprop' => true, 'content' => true],
        ]);
        if ($rendered['schema']) {
            echo '<script type="application/ld+json">';
            echo wp_json_encode($rendered['schema'], self::SCHEMA_JSON_FLAGS);
            echo "</script>\n";
        }
    }
}

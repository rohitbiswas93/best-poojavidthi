<?php

defined('ABSPATH') || exit;

class NewsletterUpgrade {

    public $logger;
    public $old_version;

    public function __construct() {
        $this->logger = new NewsletterLogger('upgrade');
        $this->logger->level = NewsletterLogger::INFO;

        $this->old_version = get_option('newsletter_version', '0.0.0');
    }

    /**
     * Executes a query silently, without logging on the logs table.
     *
     * @global wpdb $wpdb
     * @param string $query
     */
    function silent_query($query) {
        global $wpdb;

        $this->logger->info('Query: ' . $query);
        $suppress_errors = $wpdb->suppress_errors(true);
        $wpdb->query($query);
        if ($wpdb->last_error) {
            $this->logger->info('Logged but ok: ' . $wpdb->last_error);
        }
        $wpdb->suppress_errors($suppress_errors);
    }

    /**
     * Check if an index exists for the given table and name.
     * Internal use only.
     *
     * @global wpdb $wpdb
     * @param string $table
     * @param string $name
     * @return boolean
     */
    function index_exists($table, $name) {
        global $wpdb;

        $query = $wpdb->prepare("SHOW INDEX FROM %i WHERE key_name=%s", $table, $name);
        $this->logger->info($query);
        $r = $wpdb->get_row($query);

        return $r ? true : false;
    }

    function column_exists($table, $name) {
        global $wpdb;

        $query = $wpdb->prepare("SHOW COLUMNS FROM %i LIKE %s", $table, $name);
        $this->logger->info($query);
        $r = $wpdb->get_row($query);

        return $r ? true : false;
    }

    function drop_column($table, $name) {
        global $wpdb;
        if ($this->column_exists($table, $name)) {
            $query = $wpdb->prepare("ALTER TABLE %i DROP COLUMN %i", $table, $name);
            $this->silent_query($query);
        }
    }

    /**
     * Creates an index on the given table with the same name of the given table column.
     * Internal use only.
     *
     * @param string $table
     * @param string $column
     */
    function create_index($table, $column, $name = '') {
        global $wpdb;
        if (!$name) {
            $name = $column;
        }
        if (!$this->index_exists($table, $name)) {
            $query = $wpdb->prepare("ALTER TABLE %i ADD INDEX %i (%i)", $table, $name, $column);
            $this->silent_query($query);
        }
    }

    function drop_index($table, $name) {
        global $wpdb;
        if ($this->index_exists($table, $name)) {
            $query = $wpdb->prepare("ALTER TABLE %i DROP INDEX %i", $table, $name);
            $this->silent_query($query);
        }
    }

    /**
     * Runs a query with suppressed errors but logging them.
     *
     * @global wpdb $wpdb
     * @param string $query
     */
    function upgrade_query($query) {
        global $wpdb;

        $this->logger->info('Query: ' . $query);
        $suppress_errors = $wpdb->suppress_errors(true);
        $wpdb->query($query);
        if ($wpdb->last_error) {
            $this->logger->error($wpdb->last_error);
            Newsletter\Logs::add('upgrade', 'Query error', 0, ['query' => $query, 'message' => $wpdb->last_error]);
        }
        $wpdb->suppress_errors($suppress_errors);
    }

    /**
     * Runs the dbDelta(...) and logs errors setting a WP option to show a notification
     * on the admin side.
     *
     * @global wpdb $wpdb
     * @param string $sql
     */
    function db_delta($sql) {
        global $wpdb;

        $this->logger->info('DB Delta: ' . preg_replace('/\s+/', ' ', trim(substr($sql, 0, 50))) . '...');

        $res = dbDelta($sql);

        $last_error = $wpdb->last_error; // Store the error since the update_option(...) resets it
        if ($last_error) {
            if (stripos($last_error, 'row size too large')) {
                $last_error .= '(try to change the row format from Compact to Dynamic, ask the hosting provider tech support)';
            }
            $this->logger->fatal($last_error);

            update_option('newsletter_upgrade_error', $last_error, false);
            Newsletter\Logs::add('upgrade', 'DB delta error', 0, ['result' => $res, 'message' => $last_error]);
        }
    }

    function run() {
        global $wpdb, $charset_collate;

        $this->logger->info('Start upgrade from ' . $this->old_version . ' to ' . NEWSLETTER_VERSION);

        Newsletter\Logs::add('upgrade', $this->old_version . ' to ' . NEWSLETTER_VERSION);

        require_once NEWSLETTER_DIR . '/admin.php';
        // @phpstan-ignore-next-line
        require_once(ABSPATH . 'wp-admin/includes/upgrade.php');

        wp_cache_flush();

        //update_option('newsletter_engine_heartbeat', 0, false); // to have the autoload set to false once, for optimization
        delete_option('newsletter_lock_engine');
        update_option('newsletter_engine_lock', 0, false); // to have the autoload set to false once, for optimization

        update_option('newsletter_upgrade_error', '', false);

        if (!get_option('newsletter_install_time')) {
            update_option('newsletter_install_time', time(), false);
        }

        $sql = "CREATE TABLE `" . NEWSLETTER_EMAILS_TABLE . "` (
            `id` int(11) NOT NULL AUTO_INCREMENT,
            `language` varchar(10) NOT NULL DEFAULT '',
            `subject` varchar(255) NOT NULL DEFAULT '',
            `message` longtext,
            `created` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
            `status` enum('new','sending','sent','paused','error') NOT NULL DEFAULT 'new',
            `total` int(11) NOT NULL DEFAULT '0',
            `last_id` int(11) NOT NULL DEFAULT '0',
            `sent` int(11) NOT NULL DEFAULT '0',
            `track` int(11) NOT NULL DEFAULT '1',
            `list` int(11) NOT NULL DEFAULT '0',
            `type` varchar(50) NOT NULL DEFAULT '',
            `query` longtext,
            `editor` tinyint(4) NOT NULL DEFAULT '0',
            `sex` varchar(20) NOT NULL DEFAULT '',
            `theme` varchar(50) NOT NULL DEFAULT '',
            `message_text` longtext,
            `preferences` longtext,
            `send_on` int(11) NOT NULL DEFAULT '0',
            `token` varchar(32) NOT NULL DEFAULT '',
            `options` longtext,
            `private` tinyint(1) NOT NULL DEFAULT '0',
            `click_count` int(10) unsigned NOT NULL DEFAULT '0',
            `anon_click_count` int(10) unsigned NOT NULL DEFAULT '0',
            `version` varchar(10) NOT NULL DEFAULT '',
            `open_count` int(10) unsigned NOT NULL DEFAULT '0',
            `anon_open_count` int(10) unsigned NOT NULL DEFAULT '0',
            `unsub_count` int(10) unsigned NOT NULL DEFAULT '0',
            `error_count` int(10) unsigned NOT NULL DEFAULT '0',
            `stats_time` int(10) unsigned NOT NULL DEFAULT '0',
            `updated` int(10) unsigned NOT NULL DEFAULT '0',
            PRIMARY KEY (`id`)
            ) $charset_collate;";

        $this->db_delta($sql);

// WP does not manage composite primary key when it tries to upgrade a table...

        $sql = "CREATE TABLE `" . NEWSLETTER_SENT_TABLE . "` (
            email_id int(10) unsigned NOT NULL DEFAULT '0',
            user_id int(10) unsigned NOT NULL DEFAULT '0',
            status tinyint(1) unsigned NOT NULL DEFAULT '0',
            open tinyint(1) unsigned NOT NULL DEFAULT '0',
            time int(10) unsigned NOT NULL DEFAULT '0',
            error varchar(255) NOT NULL DEFAULT '',
            ip varchar(100) NOT NULL DEFAULT '',
            PRIMARY KEY (email_id,user_id)
            ) $charset_collate;";

        $this->db_delta($sql);

        $this->create_index(NEWSLETTER_SENT_TABLE, 'user_id');
        $this->create_index(NEWSLETTER_SENT_TABLE, 'email_id');

        $sql = "CREATE TABLE `" . NEWSLETTER_USERS_TABLE . "` (
            `id` int(11) NOT NULL AUTO_INCREMENT,
            `email` varchar(200) NOT NULL DEFAULT '',
            `name` varchar(100) NOT NULL DEFAULT '',
            `token` varchar(50) NOT NULL DEFAULT '',
            `language` varchar(5) NOT NULL DEFAULT '',
            `status` varchar(1) NOT NULL DEFAULT 'S',
            `created` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
            `updated` int(11) NOT NULL DEFAULT '0',
            `last_activity` int(11) NOT NULL DEFAULT '0',
            `surname` varchar(100) NOT NULL DEFAULT '',
            `sex` char(1) NOT NULL DEFAULT 'n',
            `track` int(11) NOT NULL DEFAULT '1',
            `referrer` varchar(50) NOT NULL DEFAULT '',
            `ip` varchar(50) NOT NULL DEFAULT '',
            `wp_user_id` int(11) NOT NULL DEFAULT '0',
            `source` varchar(50) NOT NULL DEFAULT '',
            `http_referer` varchar(255) NOT NULL DEFAULT '',
            `geo` tinyint(4) NOT NULL DEFAULT '0',
            `country` varchar(4) NOT NULL DEFAULT '',
            `region` varchar(100) NOT NULL DEFAULT '',
            `city` varchar(100) NOT NULL DEFAULT '',
            `bounce_type` varchar(50) NOT NULL DEFAULT '',
            `bounce_time` int(11) NOT NULL DEFAULT '0',
            `unsub_email_id` int(11) NOT NULL DEFAULT '0',
            `unsub_time` int(11) NOT NULL DEFAULT '0',\n";

        // The "\n" are important!
        for ($i = 1; $i <= NEWSLETTER_LIST_MAX; $i++) {
            $sql .= "`list_$i` tinyint(4) NOT NULL DEFAULT '0',\n";
        }

//        for ($i = 1; $i <= NEWSLETTER_PROFILE_MAX; $i++) {
//            $sql .= "`profile_$i` TEXT,\n";
//        }
//
//        if (defined('NEWSLETTER_PROFILE_USE_TEXT_FIELD') && NEWSLETTER_PROFILE_USE_TEXT_FIELD) {
//            for ($i = 1; $i <= NEWSLETTER_PROFILE_MAX; $i++) {
//                $sql .= "`profile_$i` TEXT,\n";
//            }
//        } else {
            for ($i = 1; $i <= NEWSLETTER_PROFILE_MAX; $i++) {
                $sql .= "`profile_$i` VARCHAR(255) NOT NULL DEFAULT '',\n";
            }
//        }

        $sql .= "`test` tinyint(4) NOT NULL DEFAULT '0',\n";
        $sql .= "PRIMARY KEY (`id`)) $charset_collate;";

        $this->db_delta($sql);

        $this->drop_index(NEWSLETTER_USERS_TABLE, 'email');
        $this->create_index(NEWSLETTER_USERS_TABLE, 'email', 'emailidx');
        $this->create_index(NEWSLETTER_USERS_TABLE, 'wp_user_id');

        $this->drop_column(NEWSLETTER_USERS_TABLE, 'feed');
        $this->drop_column(NEWSLETTER_USERS_TABLE, 'feed_time');

        $sql = "CREATE TABLE `" . $wpdb->prefix . "newsletter_user_logs` (
            `id` int(11) NOT NULL AUTO_INCREMENT,
            `user_id` int(11) NOT NULL DEFAULT 0,
            `ip` varchar(50) NOT NULL DEFAULT '',
            `source` varchar(50) NOT NULL DEFAULT '',
            `data` longtext,
            `created` int(11) NOT NULL DEFAULT 0,
            PRIMARY KEY (`id`)
            ) $charset_collate;";

        $this->db_delta($sql);

        $sql = "CREATE TABLE `" . $wpdb->prefix . "newsletter_user_meta` (
            `id` int(11) NOT NULL AUTO_INCREMENT,
            `user_id` int(11) NOT NULL DEFAULT 0,
            `meta_key` varchar(100) NOT NULL DEFAULT '',
            `value` longtext,
            PRIMARY KEY (`id`)
            ) $charset_collate;";

        $this->db_delta($sql);

        $this->create_index(NEWSLETTER_USERS_META_TABLE, 'user_id');
        $this->drop_index(NEWSLETTER_USERS_META_TABLE, 'user_id_key');

        $sql = "CREATE TABLE `" . NEWSLETTER_STATS_TABLE . "` (
            `id` int(11) NOT NULL AUTO_INCREMENT,
            `created` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
            `url` varchar(255) NOT NULL DEFAULT '',
            `user_id` int(11) NOT NULL DEFAULT '0',
            `email_id` int(11) NOT NULL DEFAULT '0',
            `message_id` int(11) NOT NULL DEFAULT '0',
            `ip` varchar(100) NOT NULL DEFAULT '',
            PRIMARY KEY (`id`)
            ) $charset_collate;";

        $this->db_delta($sql);

        $this->create_index(NEWSLETTER_STATS_TABLE, 'message_id');
        $this->create_index(NEWSLETTER_STATS_TABLE, 'user_id');
        $this->create_index(NEWSLETTER_STATS_TABLE, 'email_id');

        $sql = "CREATE TABLE `" . $wpdb->prefix . "newsletter_logs` (
            `id` int(11) NOT NULL AUTO_INCREMENT,
            `status` int(11) NOT NULL DEFAULT 0,
            `source` varchar(100) NOT NULL DEFAULT '',
            `description` varchar(255) NOT NULL DEFAULT '',
            `data` longtext,
            `created` int(11) NOT NULL DEFAULT 0,
            PRIMARY KEY (`id`)
            ) $charset_collate;";

        $this->db_delta($sql);

        $sql = "CREATE TABLE `" . $wpdb->prefix . "newsletter_customforms` (
            `id` int(11) NOT NULL AUTO_INCREMENT,
            `name` varchar(100) NOT NULL DEFAULT '',
            `type` tinyint(1) NOT NULL DEFAULT 0,
            `editor` tinyint(1) NOT NULL DEFAULT 0,
            `autoresponders` varchar(255) NOT NULL DEFAULT '',
            `lists` varchar(255) NOT NULL DEFAULT '',
            `content` longtext,
            `welcome_email` int(11) NOT NULL DEFAULT 0,
            `welcome_email_id` int(11) NOT NULL DEFAULT 0,
            `welcome_page_id` int(11) NOT NULL DEFAULT 0,
            `confirmation_email` int(11) NOT NULL DEFAULT 0,
            `confirmation_email_id` int(11) NOT NULL DEFAULT 0,
            `confirmation_page_id` int(11) NOT NULL DEFAULT 0,
            `token` varchar(50) NOT NULL DEFAULT '',
            `optin` varchar(50) NOT NULL DEFAULT '',
            PRIMARY KEY (`id`)) $charset_collate;";

        $this->db_delta($sql);

        // Old useless options
        delete_option('newsletter_system_warnings');
        delete_option('newsletter_promotion');
        delete_option('newsletter_main_status');
        delete_option('newsletter_statistics_available_version');
        delete_option('newsletter_statistics_secret');
        delete_option('newsletter_new_token_time');

        // Fix the missing scheduled event
        if (!wp_next_scheduled('newsletter')) {
            wp_schedule_event(time() + 30, 'newsletter', 'newsletter');
        }

        if ($this->old_version === '0.0.0') {
            update_option('newsletter_show_welcome', '1');
        }

        // Delete old backup
        // To be fixed for version 10.x
        $items = $wpdb->get_results("select option_name from {$wpdb->options} where option_name like 'newsletter_backup_%' order by option_name");
        if ($items) {
            for ($i = 0; $i < count($items) - 5; $i++) {
                $this->logger->info('Deleting settings backup ' . $items[$i]->option_name);
                delete_option($items[$i]->option_name);
            }
        }

        // Do not overwrite an existing backup if the upgrade is re-run
        if (!get_option('newsletter_backup_' . $this->old_version)) {
            $this->logger->info('Backing up options of ' . $this->old_version);
            $items = $wpdb->get_results("select option_name from {$wpdb->options} where option_name like 'newsletter%'");

            $backup = [];
            foreach ($items as $item) {
                if (strpos($item->option_name, 'newsletter_backup') === 0) {
                    continue;
                }
                if (strpos($item->option_name, 'newsletter_diagnostic') === 0) {
                    continue;
                }
                $options = get_option($item->option_name);
                $backup[$item->option_name] = $options;
            }

            update_option('newsletter_backup_' . $this->old_version, $backup, false);
        }



        // Signature key for the statistics module
        $opt = $this->get_option_array('newsletter_statistics');
        if (empty($opt['key'])) {
            $opt['key'] = wp_generate_password(32, false, false);
            update_option('newsletter_statistics', $opt, false);
        }

        if ($this->old_version < '8.0.8') {
            $opt = $this->get_option_array('newsletter_subscription');
            if (!empty($opt['confirmed_disabled'])) {
                $opt['welcome_email'] = '2';
                update_option('newsletter_subscription', $opt);
            }
        }

        if ($this->old_version === '7.8.0' || $this->old_version === '7.8.1') {
            $opt = $this->get_option_array('newsletter_forms');
            if ($opt) {
                update_option('newsletter_htmlforms', $opt, false);
            }
        }


        /* Old tags replacement with shortcodes */
        $langs = array_merge([''], array_keys(Newsletter::instance()->get_languages()));
        foreach ($langs as $lang) {
            $postfix = $lang ? ('_' . $lang) : '';

            // Profile page configuration
            $opts = $this->get_option_array('newsletter_profile' . $postfix);
            $opts['text'] = str_replace('{profile_form}', '[newsletter_profile]', $opts['text'] ?? '');
            update_option('newsletter_profile' . $postfix, $opts);

            // Subscription configuration
            $opts = $this->get_option_array('newsletter_subscription' . $postfix);

            foreach (['subscription', 'confirmed', 'confirmation'] as $key) {
                $opts[$key . '_text'] = str_replace('{profile_form}', '[newsletter_profile]', $opts[$key . '_text'] ?? '');
                $opts[$key . '_text'] = str_replace('{subscription_form}', '[newsletter_form]', $opts[$key . '_text'] ?? '');
            }

            for ($i = 1; $i <= 10; $i++) {
                $opts['subscription_text'] = str_replace("{subscription_form_$i}", '[newsletter_form form="' . $i . '"]', $opts['subscription_text'] ?? '');
            }
            update_option('newsletter_subscription' . $postfix, $opts);
        }


        delete_transient('newsletter_license_data');
        delete_transient('tnp_extensions_json');
        touch(NEWSLETTER_LOG_DIR . '/index.html');

        $main_options = $this->get_option_array('newsletter_main');

        if (isset($main_options['max_per_second'])) {
            $max_per_second = intval($main_options['max_per_second']);
            if ($max_per_second) {
                $main_options['send_delay'] = intval(1000.0 / $max_per_second);
                update_option('newsletter_main', $main_options);
            }
        }

        // Scheduler time window conversion
        if (!empty($main_options['schedule']) && !isset($main_options['schedule_hours'])) {

            $schedule_hours = [];
            $start = (int) $main_options['schedule_start'] ?? 0;
            $end = (int) $main_options['schedule_end'] ?? 0;

            if ($start !== $end) {

                if ($end < $start) {
                    $end += 24;
                }
                for ($i = $start; $i < $end; $i++) {
                    $schedule_hours[] = $i % 24;
                }
                $main_options['schedule_hours'] = $schedule_hours;
                update_option('newsletter_main', $main_options);
            }
        }

        $this->logger->info('End');
    }

    /**
     * Returns an option assuring it is an array.
     *
     * @param string $name
     * @return array
     */
    function get_option_array($name) {
        $opt = get_option($name, []);
        if (!is_array($opt)) {
            return [];
        }
        return $opt;
    }
}

(new NewsletterUpgrade())->run();

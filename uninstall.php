<?php
/**
 * @package Likert
 */

if (!defined('WP_UNINSTALL_PLUGIN')) {
    exit;
}

$options = get_option('likert_test_settings');

if (isset($options['delete_on_uninstall']) && $options['delete_on_uninstall']) {
    delete_option('likert_test_settings');

    global $wpdb;
    $table_name = $wpdb->prefix . 'likert_feedback';
    $wpdb->query("DROP TABLE IF EXISTS $table_name");
}
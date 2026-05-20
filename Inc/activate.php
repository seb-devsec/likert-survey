<?php
/**
 * @package Likert
 */
namespace Likert\Inc;

	class Activate_Likert_Plugin {
    
    		/**
		     * Trigger plugin activation tasks.
		     */
		    public function activate() {
		        $this->create_likert_table();
		    }

		    /**
		     * Create the custom feedback database table if it doesn't exist.
		     */
		    public function create_likert_table() {
		        global $wpdb;
		        $table_name = $wpdb->prefix . 'likert_feedback';
		        $table_exists = $wpdb->get_var( 
		            $wpdb->prepare( "SHOW TABLES LIKE %s", $table_name ) 
		        );

		        if ( $table_exists === $table_name ) {
		            return;
		        }

		        $charset_collate = $wpdb->get_charset_collate();

		        $sql = "CREATE TABLE $table_name (
		            id BIGINT(20) UNSIGNED NOT NULL AUTO_INCREMENT,
		            page_id BIGINT(20) UNSIGNED NOT NULL,
		            score TINYINT(1) NOT NULL,
		            comment TEXT NULL,
		            submitted_at DATETIME DEFAULT CURRENT_TIMESTAMP,
		            PRIMARY KEY  (id)
		        ) $charset_collate;";

		        require_once ABSPATH . 'wp-admin/includes/upgrade.php';
		        dbDelta( $sql );
		    }

	}



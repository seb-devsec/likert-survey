<?php
/**
 * @package Likert
 */
namespace Likert\Inc;

class Enqueue_Likert_Scripts {

    public function __construct() {
        add_action( 'wp_enqueue_scripts', [ $this, 'enqueue_frontend_scripts' ] );
        add_action( 'admin_enqueue_scripts', [ $this, 'enqueue_admin_scripts' ] );
    }

    public function enqueue_frontend_scripts() {
      
        if ( is_single() )
            //&& has_shortcode( get_post()->post_content, 'likert_test_shortcode' ) ) 
        {

            wp_enqueue_style( 'likert-style', plugin_dir_url( __DIR__ ) . 'assets/css/styles.css' );
            wp_enqueue_script( 'likert-script', plugin_dir_url( __DIR__ ) . 'assets/js/likert.js', ['jquery'], null, true );

             wp_localize_script('likert-script', 'likert_ajax_object', [
            'ajax_url' => admin_url('admin-ajax.php'),
            'nonce'    => wp_create_nonce('likert_nonce')
        ]);
        }
    }

    public function enqueue_admin_scripts($hook) {

        if ( 'settings_page_likert_test_settings' !== $hook ) {
            return;
        }

        wp_enqueue_style( 'likert-admin-style', plugin_dir_url( __FILE__ ) . 'assets/css/admin-style.css' );
        wp_enqueue_script( 'likert-admin-script', plugin_dir_url( __FILE__ ) . 'assets/js/admin-script.js', ['jquery'], null, true );
    }

}

new \Likert\Inc\Enqueue_Likert_Scripts();
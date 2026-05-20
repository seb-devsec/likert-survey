<?php
/**
 * @package Likert
 */
namespace Likert\View;

if (!defined('ABSPATH')) exit;

class Display_Form {

 /**
     * Constructor.
     */
    public function __construct() {
        add_filter( 'the_content', [ $this, 'maybe_append_form' ], 999999 );
        add_shortcode( 'likert_form', [ $this, 'render_shortcode' ] ); 
    }

    /**
     * Automatically append the Likert form to single blog posts.
     *
     * @param string $content The post content core string.
     * @return string Modified post content.
     */
    public function maybe_append_form( $content ) {
      
        if ( is_single() && in_the_loop() && is_main_query() ) {
            $post_id = get_the_ID();

            $settings = get_option( 'likert_test_settings', [] );
            $is_disabled_globally = isset( $settings['enable_ratings'] ) && (int) $settings['enable_ratings'] === 1;
            $is_enabled_per_post  = get_post_meta( $post_id, '_show_likert_form', true ) === '1';

            if ( ! $is_disabled_globally ) {
                $form_html = $this->get_form_html();
                return $content . $form_html;
            }
        }

        return $content;
    }

    /**
     * Clean and direct shortcode pipeline rendering controller.
     *
     * @return string Form HTML payload string.
     */
    public function render_shortcode() {

        return $this->get_form_html();
    }

    /**
     * Generate the complete HTML structure frame wrapper.
     *
     * @return string Buffered template evaluation data stream.
     */
    private function get_form_html() {
        ob_start();
        ?>
        <div class="likert-form" style="margin-top: 2em; border-top: 1px solid #ccc; padding-top: 1em;">
            <?php 
            $path = plugin_dir_path( __DIR__ ) . 'View/html.php';

            if ( file_exists( $path ) ) {
                include $path; 
            } else {
                echo '<p style="color:red;">Form path not found: ' . esc_html( $path ) . '</p>';
            } 
            ?>
        </div>
        <?php
        return ob_get_clean();
    }
}


 new \Likert\View\Display_Form();
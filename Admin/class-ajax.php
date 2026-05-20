<?php
/**
 * @package Likert
 */

namespace Likert\Admin;

class Ajax_Form {

   public function __construct() {
        add_action('wp_ajax_nopriv_submit_likert', [$this, 'handle_form']);
        add_action('wp_ajax_submit_likert', [$this, 'handle_form']);
        add_action('wp_ajax_nopriv_submit_likert_comment', [$this, 'handle_comment']);
        add_action('wp_ajax_submit_likert_comment', [$this, 'handle_comment']);
    }

    public function handle_form() {
        check_ajax_referer('submit_likert_vote', 'nonce');
        
        $options = get_option('likert_test_settings', []);
        $success_msg = ! empty($options['success_msg']) ? $options['success_msg'] : __('Dziękujemy za opinię!', 'likert-survey');
        $error_msg   = ! empty($options['error_msg']) ? $options['error_msg'] : __('Nieprawidłowe dane.', 'likert-survey');
        
        $rating = isset($_POST['likert']) ? intval($_POST['likert']) : 0;
        $post_id = isset($_POST['post_id']) ? intval($_POST['post_id']) : 0;

        if ($rating >= 1 && $rating <= 5 && $post_id > 0) {
            global $wpdb;
            $table = $wpdb->prefix . 'likert_feedback';

            $inserted = $wpdb->insert(
                $table,
                [
                    'page_id' => $post_id,
                    'score' => $rating,
                    'submitted_at' => current_time('mysql')
                ],
                [
                    '%d',
                    '%d',
                    '%s'
                ]
            );

            if ($inserted) {
                wp_send_json_success([
                    'message' => $success_msg,
                    'vote_id' => $wpdb->insert_id
                ]);
            } else {
                wp_send_json_error($error_msg);
            }
        } else {
            wp_send_json_error($error_msg);
        }
    }

    public function handle_comment() {
        check_ajax_referer('submit_likert_vote', 'nonce');

        $options = get_option('likert_test_settings', []);
        $success_msg = ! empty($options['success_msg']) ? $options['success_msg'] : __('Dziękujemy za opinię!', 'likert-survey');
        $error_msg   = ! empty($options['error_msg']) ? $options['error_msg'] : __('Nieprawidłowe dane.', 'likert-survey');

        $vote_id = isset($_POST['vote_id']) ? intval($_POST['vote_id']) : 0;
        $comment = isset($_POST['comment']) ? sanitize_textarea_field($_POST['comment']) : '';

        if ($vote_id > 0 && ! empty($comment)) {
            global $wpdb;
            $table = $wpdb->prefix . 'likert_feedback';

            $updated = $wpdb->update(
                $table,
                ['comment' => $comment],
                ['id' => $vote_id],
                ['%s'],
                ['%d']
            );

            if ($updated !== false) {
                wp_send_json_success($success_msg);
            } else {
                wp_send_json_error($error_msg);
            }
        } else {
            wp_send_json_error($error_msg);
        }
    }
    }

 new \Likert\Admin\Ajax_Form();


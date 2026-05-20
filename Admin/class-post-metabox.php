<?php
/**
 * @package Likert
 */
namespace Likert\Admin;


class Post_Metabox {

    public function __construct() {

        add_action( 'add_meta_boxes', [ $this, 'add_likert_comments_metabox' ] );
    }

    public function add_likert_comments_metabox() {
        add_meta_box(
            'likert_comments_box',
            __( 'Likert Survey Reader Comments', 'likert-survey' ),
            [ $this, 'render_metabox_content' ],
            'post',     
            'normal',   
            'high'      
        );
    }

    public function render_metabox_content( $post ) {
        global $wpdb;
        $table_name = $wpdb->prefix . 'likert_feedback';

        $comments = $wpdb->get_results( $wpdb->prepare(
            "SELECT score, comment, submitted_at 
             FROM $table_name 
             WHERE page_id = %d AND comment IS NOT NULL AND comment != '' 
             ORDER BY submitted_at DESC",
            $post->ID
        ) );

        if ( empty( $comments ) ) {
            echo '<p>' . esc_html__( 'No comments left for this article yet.', 'likert-survey' ) . '</p>';
            return;
        }

        ?>
        <table class="widefat fixed striped">
            <thead>
                <tr>
                    <th style="width: 15%;"><?php esc_html_e( 'Date', 'likert-survey' ); ?></th>
                    <th style="width: 10%;"><?php esc_html_e( 'Score', 'likert-survey' ); ?></th>
                    <th><?php esc_html_e( 'Comment / Feedback', 'likert-survey' ); ?></th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ( $comments as $item ) : ?>
                    <tr>
                        <td><?php echo esc_html( date( 'Y-m-d H:i', strtotime( $item->submitted_at ) ) ); ?></td>
                        <td>
                            <strong style="color: #edabc2; font-size: 14px;">
                                <?php echo esc_html( $item->score ); ?> / 5
                            </strong>
                        </td>
                        <td><?php echo esc_html( $item->comment ); ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
        <?php
    }
}


if ( is_admin() ) {
   new \Likert\Admin\Post_Metabox();
}

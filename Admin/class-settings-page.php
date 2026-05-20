<?php
/**
 * @package Likert
 */
namespace Likert\Admin;


class Settings_Page {

    /**
     * Constructor.
     */
    public function __construct() {
        add_action( 'admin_menu', [ $this, 'add_settings_page' ] );
        add_action( 'admin_init', [ $this, 'register_settings' ] );
    }

    /**
     * Add settings pages to the admin menu ecosystem.
     */
    public function add_settings_page() {
        add_menu_page(
            __( 'Likert Test Settings', 'likert-survey' ),          
            __( 'Likert Test', 'likert-survey' ),                  
            'manage_options',               
            'likert-test-settings',         
            [ $this, 'display_settings_page' ], 
            'dashicons-star-filled'        
        );

        add_submenu_page(
            'likert-test-settings',          
            __( 'Likert Test Ratings', 'likert-survey' ),          
            __( 'Ratings Summary', 'likert-survey' ),               
            'manage_options',               
            'likert-test-ratings',           
            [ $this, 'display_ratings_summary_page' ] 
        );
    }

    /**
     * Render the main configuration options form.
     */
    public function display_settings_page() {
        ?>
        <div class="wrap">
            <h1><?php esc_html_e( 'Likert Test Plugin Settings', 'likert-survey' ); ?></h1>
            <form method="post" action="options.php">
                <?php 
                settings_fields( 'likert_test_settings_group' );
                do_settings_sections( 'likert-test-settings' );
                ?>
                <p style="margin-top: 20px;">
                    <input type="submit" value="<?php echo esc_attr__( 'Save Settings', 'likert-survey' ); ?>" class="button-primary" />
                </p>
            </form>
        </div>
        <?php
    }

    /**
     * Render the data summary grid table.
     */
    public function display_ratings_summary_page() {
        global $wpdb;
        $table_name = $wpdb->prefix . 'likert_feedback';

        $results = $wpdb->get_results(
            "SELECT page_id, 
                    SUM(score = 1) AS rating_1,
                    SUM(score = 2) AS rating_2,
                    SUM(score = 3) AS rating_3,
                    SUM(score = 4) AS rating_4,
                    SUM(score = 5) AS rating_5
             FROM $table_name
             GROUP BY page_id"
        );
        ?>
        <div class="wrap">
            <h1><?php esc_html_e( 'Likert Test Ratings Summary', 'likert-survey' ); ?></h1>
            <table class="widefat ui-sortable-table">
                <thead>
                    <tr>
                        <th><?php esc_html_e( 'ID', 'likert-survey' ); ?></th>
                        <th><?php esc_html_e( 'Page ID', 'likert-survey' ); ?></th>
                        <th><?php esc_html_e( '1 Star', 'likert-survey' ); ?></th>
                        <th><?php esc_html_e( '2 Stars', 'likert-survey' ); ?></th>
                        <th><?php esc_html_e( '3 Stars', 'likert-survey' ); ?></th>
                        <th><?php esc_html_e( '4 Stars', 'likert-survey' ); ?></th>
                        <th><?php esc_html_e( '5 Stars', 'likert-survey' ); ?></th>
                    </tr>
                </thead>
                <tbody>
                    <?php if ( ! empty( $results ) ) : ?>
                        <?php foreach ( $results as $row ) : ?>
                            <tr>
                                <td><?php echo esc_html( $row->page_id ); ?></td>
                                <td><?php echo esc_html( get_the_title( $row->page_id ) ); ?></td>
                                <td><?php echo esc_html( $row->rating_1 ); ?></td>
                                <td><?php echo esc_html( $row->rating_2 ); ?></td>
                                <td><?php echo esc_html( $row->rating_3 ); ?></td>
                                <td><?php echo esc_html( $row->rating_4 ); ?></td>
                                <td><?php echo esc_html( $row->rating_5 ); ?></td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else : ?>
                        <tr>
                            <td colspan="7"><?php esc_html_e( 'No ratings found.', 'likert-survey' ); ?></td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
        <?php
    }

    /**
     * Register fields and validation schemas via core Settings API.
     */
    public function register_settings() {
        register_setting( 
            'likert_test_settings_group', 
            'likert_test_settings', 
            [ $this, 'sanitize_settings' ] 
        );

        // SECTION 1: Behavioral and Core settings
        add_settings_section(
            'likert_test_section',
            __( 'General Settings', 'likert-survey' ),    
            null,                                  
            'likert-test-settings' 
        );

        add_settings_field(
            'likert_test_field',         
            __( 'Disable Ratings Collection', 'likert-survey' ),
            [ $this, 'display_field' ],  
            'likert-test-settings',      
            'likert_test_section'       
        );

        add_settings_field(
            'likert_delete_on_uninstall',                     
            __( 'Delete data on uninstall', 'likert-survey' ),               
            [ $this, 'display_delete_checkbox' ],            
            'likert-test-settings',                                                   
            'likert_test_section'                                                     
        );

        // SECTION 2: Custom Text Fields Customization
        add_settings_section(
            'likert_text_section',
            __( 'Survey Frontend Text Customization', 'likert-survey' ),    
            null,                                  
            'likert-test-settings' 
        );

        add_settings_field(
            'likert_title_form',         
            __( 'Form Title / Legend', 'likert-survey' ),
            [ $this, 'display_text_field' ],  
            'likert-test-settings',      
            'likert_text_section',
            [ 'key' => 'title_form', 'default' => 'Twoja opinia jest mile widziana' ]
        );

        add_settings_field(
            'likert_question',         
            __( 'Survey Question Text', 'likert-survey' ),
            [ $this, 'display_text_field' ],  
            'likert-test-settings',      
            'likert_text_section',
            [ 'key' => 'question', 'default' => 'Czy ten artykuł okazał się pomocny?' ]
        );

        for ( $i = 1; $i <= 5; $i++ ) {
            $defaults = [
                1 => 'Zdecydowanie nie - muszę szukać dalej',
                2 => 'Raczej nie – potrzebuję czegoś innego',
                3 => 'Nie mam zdania',
                4 => 'Raczej tak - ciekawy i użyteczny',
                5 => 'Zdecydowanie tak - mam wszystko i nie muszę szukać dalej'
            ];

            add_settings_field(
                'likert_label_' . $i,         
                sprintf( __( 'Score %d Radio Label', 'likert-survey' ), $i ),
                [ $this, 'display_text_field' ],  
                'likert-test-settings',      
                'likert_text_section',
                [ 'key' => 'label_' . $i, 'default' => $defaults[$i] ]
            );
        }

        add_settings_field(
            'likert_submit_btn',         
            __( 'Submit Button Text', 'likert-survey' ),
            [ $this, 'display_text_field' ],  
            'likert-test-settings',      
            'likert_text_section',
            [ 'key' => 'submit_btn', 'default' => 'Wyślij' ]
        );

        add_settings_field(
            'likert_success_msg',         
            __( 'Success AJAX Message', 'likert-survey' ),
            [ $this, 'display_text_field' ],  
            'likert-test-settings',      
            'likert_text_section',
            [ 'key' => 'success_msg', 'default' => 'Dziękujemy za opinię!' ]
        );

        add_settings_field(
            'likert_error_msg',         
            __( 'Error AJAX Message', 'likert-survey' ),
            [ $this, 'display_text_field' ],  
            'likert-test-settings',      
            'likert_text_section',
            [ 'key' => 'error_msg', 'default' => 'Nieprawidłowe dane.' ]
        );

        add_settings_field(
            'likert_comment_prompt',         
            __( 'Comment Field Label', 'likert-survey' ),
            [ $this, 'display_text_field' ],  
            'likert-test-settings',      
            'likert_text_section',
            [ 'key' => 'comment_prompt', 'default' => 'Powiedz coś więcej:' ]
        );

        add_settings_field(
            'likert_comment_btn',         
            __( 'Comment Button Text', 'likert-survey' ),
            [ $this, 'display_text_field' ],  
            'likert-test-settings',      
            'likert_text_section',
            [ 'key' => 'comment_btn', 'default' => 'Zapisz komentarz' ]
        );
    }

    /**
     * Sanitize and validate all form fields on save hook execution.
     *
     * @param array $input Raw user inputs.
     * @return array Cleaned values.
     */
    public function sanitize_settings( $input ) {
        $sanitized = [];
        
        // Zapisujemy jako 1 lub 0 w zależności od tego, czy checkbox został kliknięty
        $sanitized['enable_ratings']      = ! empty( $input['enable_ratings'] ) ? 1 : 0;
        $sanitized['delete_on_uninstall'] = ! empty( $input['delete_on_uninstall'] ) ? 1 : 0;

        $text_keys = [ 'title_form', 'question', 'label_1', 'label_2', 'label_3', 'label_4', 'label_5', 'submit_btn', 'success_msg', 'error_msg', 'comment_prompt', 'comment_btn' ];
        foreach ( $text_keys as $key ) {
            if ( isset( $input[$key] ) ) {
                $sanitized[$key] = sanitize_text_field( $input[$key] );
            }
        }

        return $sanitized;
    }

    /**
     * Output callback field input wrapper.
     */
    public function display_field() {
        $options = get_option( 'likert_test_settings', [] );
        // Wyciągamy wartość, domyślnie 0
        $value = isset( $options['enable_ratings'] ) ? (int) $options['enable_ratings'] : 0;
        
        // Używamy natywnego checked(), który porównuje $value z jedynką
        echo '<input type="checkbox" name="likert_test_settings[enable_ratings]" value="1" ' . checked( 1, $value, false ) . ' />';
    }

    /**
     * Output uninstallation toggle clean field wrapper.
     */
    public function display_delete_checkbox() {
        $options = get_option( 'likert_test_settings', [] );
        // Wyciągamy wartość, domyślnie 0
        $value = isset( $options['delete_on_uninstall'] ) ? (int) $options['delete_on_uninstall'] : 0;
        
        echo '<input type="checkbox" name="likert_test_settings[delete_on_uninstall]" value="1" ' . checked( 1, $value, false ) . ' />';
        echo '<p class="description">' . esc_html__( 'If checked, all data (settings and ratings) will be permanently deleted upon plugin uninstallation.', 'likert-survey' ) . '</p>';
    }

    /**
     * Generic output callback generator for input fields.
     * * @param array $args Parameters payload containing context identifiers.
     */
    public function display_text_field( $args ) {
        $options = get_option( 'likert_test_settings' );
        $value   = isset( $options[$args['key']] ) ? $options[$args['key']] : $args['default'];
        
        echo '<input type="text" name="likert_test_settings[' . esc_attr( $args['key'] ) . ']" value="' . esc_attr( $value ) . '" class="regular-text" />';
    }
}

new \Likert\Admin\Settings_Page();
<?php
/**
 * Plugin Name: Likert Survey
 * Description: Easily add interactive Likert scale surveys to your blog posts to gather precise reader insights and boost user engagement.
 * Version: 1.0
 * Author: Sebastian
 * Text Domain: likert-survey
 * Domain Path: /languages
 */
namespace Likert;

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}


define( 'L_NAME', 'likert-survey' );
define( 'L_VERSION', '1.0.0' );
define( 'L_URL', plugin_dir_url( __FILE__ ) );
define( 'L_PATH', plugin_dir_path( __FILE__ ) );
define( 'L_BASE_DIR', plugin_dir_path( __FILE__ ) );
define( 'L_BASE_NAME', plugin_basename( __FILE__ ) );


require_once L_PATH . 'Inc/activate.php';
//require_once L_PATH . 'Inc/deactivate.php';


register_activation_hook(__FILE__, array(new \Likert\Inc\Activate_Likert_Plugin(), 'activate'));
//register_deactivation_hook(__FILE__, array(new \Likert\Inc\Deactivate_Likert_Plugin(), 'deactivate'));


add_action('plugins_loaded', function() {
require_once L_PATH . 'Inc/include.php';

});


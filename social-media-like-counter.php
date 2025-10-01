<?php
/*
Plugin Name: WPEM Social Counter
Plugin URI: https://github.com/ritakikani/social-media-like-counter
Description: Display all social media counters like fans, likes, and followers for your pages.
	
Author: Rita Kikani
Author URI: https://github.com/ritakikani
Text Domain: social-media-like-counter
Domain Path: /languages
Version: 1.0.0
Since: 1.0.0
Requires WordPress Version at least: 5.08.0

Copyright: 2015
License: GNU General Public License v3.0
License URI: http://www.gnu.org/licenses/gpl-3.0.html
*/

// Exit if accessed directly
if ( ! defined( 'ABSPATH' ) )
    exit;

include_once(ABSPATH.'wp-admin/includes/plugin.php');
define('FACEBOOK_SDK_V5_SRC_DIR', __DIR__.'/src/Facebook/');

class SMLC{

	/**
	 * Constructor
	 */
	public function __construct() {
		
		define( 'SMLC_VERSION', '1.0.0' );
		define( 'SMLC_PLUGIN_DIR', untrailingslashit( plugin_dir_path( __FILE__ ) ) );
		define( 'SMLC_PLUGIN_URL', untrailingslashit( plugins_url( basename( plugin_dir_path( __FILE__ ) ), basename( __FILE__ ) ) ) );

		// Add actions
		add_action( 'init', array( $this, 'load_plugin_textdomain' ) );
		add_action( 'wp_enqueue_scripts', array( $this, 'frontend_scripts' ) ); 

		if( is_admin() ){
			include('admin/smlc-admin.php');
		}

		// Shortcodes
		include( 'shortcodes/smlc-shortcodes.php' );
		include( 'shortcodes/smlc-linkedin.php' );
		include( 'shortcodes/smlc-facebook.php' );
		include( 'smlc-functions.php' );

		// Register deactivation hook
		register_deactivation_hook( __FILE__, array( $this, 'plugin_deactivate' ) );

		// Admin cron
		add_action('smlc_linkedin_pages', 'smlc_linkedin_pages_callback');
		add_action('smlc_youtube_channel', 'smlc_youtube_channel_callback');
	}
		
	/**
 * Localisation
 */
public function load_plugin_textdomain() {
    $domain = 'smlc';       
    $locale = apply_filters('plugin_locale', get_locale(), $domain);
    load_textdomain( $domain, WP_LANG_DIR . "/smlc/" . $domain . "-" . $locale . ".mo" );
    load_plugin_textdomain($domain, false, dirname(plugin_basename(__FILE__)) . '/languages/' );
}

/**
 * Filter registration form fields according to the organizer selected fields (attendee information to collect).
 * @param $option
 * @return $organizer_fields
 * @since 1.0.0
 */
public function registration_fields_by_event_information_collected($option){
    global $post;
    if ( ! $post || $post->post_type !== 'event_listing' ) {
        return false;
    }
    $organizer_fields = array();
    $attendee_info_collect = get_post_meta($post->ID, '_attendee_information_fields', true);
    if(is_array($attendee_info_collect)){
        foreach($attendee_info_collect as $field_key) {
            if(array_key_exists($field_key, $option)){
                $organizer_fields[$field_key] = $option[$field_key];
            }
        }
    }
    return $organizer_fields;
}

/**
 * Remove fields of attendee information fields if plugin is deactivated
 * @since 1.0.0
 **/
public function plugin_deactivate() {}

/**
 * frontend_scripts function.
 *
 * @access public
 * @return void
 * @since 1.0.0
 */
public function frontend_scripts() {
    wp_enqueue_style('smlc_frontend_css', SMLC_PLUGIN_URL . '/assets/css/frontend.css');
}

}
$GLOBALS['SMLC'] = new SMLC(); ?>
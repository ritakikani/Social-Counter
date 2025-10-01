<?php
/*
* Main Admin functions class responsible for all admin functionality, scripts, and files.
*
*/
if (!defined('ABSPATH')) {
	exit; // Exit if accessed directly
}

/**
 * SMLC_Admin class.
 */
class SMLC_Admin {
	/**
	 * __construct function.
	 *
	 * @access public
	 * @return void
	 * @since 1.0.0
	 */
	public function __construct() {
		include('smlc-settings.php');
		include('smlc-linkedin.php');
		include('smlc-youtube.php');

		$this->settings_page = new SMLC_Settings();
		$this->linkedin = new SMLC_Linkedin();

		add_action('admin_menu', array($this, 'admin_menu'), 12);
		add_action('admin_enqueue_scripts', array($this, 'admin_enqueue_scripts'));
		add_action('admin_init', array($this, 'get_code'), 12);

		// Ajax for LinkedIn settings
		add_action('wp_ajax_smlc_linkedin_settings', array($this, 'smlc_linkedin_settings'));
	}

	/**
	 * get_code function.
	 *
	 * @access public
	 * @return void
	 * @since 1.0.0
	 */
	public function get_code() {
		if (isset($_GET['code'])) {
			$access_token = $this->linkedin->get_code($_GET['code']);
			if (isset($access_token)) {}
		}
	}

	/**
	 * LinkedIn settings Ajax function.
	 *
	 * @access public
	 * @return void
	 * @since 1.0.0
	 */
	public function smlc_linkedin_settings() {
		check_ajax_referer('_nonce_smlc_linkedin', '_nonce');

		$verification = $this->linkedin->smlc_linkedin_save_settings(
			$_REQUEST['client_id'],
			$_REQUEST['client_secret'],
			$_REQUEST['redirect_url']
		);
	}

	/**
	 * admin_menu function.
	 *
	 * @access public
	 * @return void
	 * @since 1.0.0
	 */
	public function admin_menu() {
		add_menu_page( 
			'Social Media Like Counter', 
			'Social Media Like Counter', 
			'edit_posts', 
			'smlc', 
			array($this->settings_page, 'smlc_settings_page'), 
			'dashicons-media-spreadsheet' 
		);
	}

	/**
	 * admin_enqueue_scripts function.
	 *
	 * @access public
	 * @return void
	 * @since 1.0.0
	 */
	public function admin_enqueue_scripts() {
		$screen = get_current_screen();

		// main admin style
		wp_enqueue_style('smlc_admin_css', SMLC_PLUGIN_URL . '/assets/css/backend.css');

		wp_register_script(
			'smlc-settings',
			SMLC_PLUGIN_URL . '/assets/js/smlc-settings.js',
			array('jquery'),
			SMLC_VERSION,
			true
		);
		wp_enqueue_script('smlc-settings');

		wp_localize_script('smlc-settings', 'smlc_ajax', array(
			'ajax_url' => admin_url('admin-ajax.php'),
			'linkedin_nonce' => wp_create_nonce("_nonce_smlc_linkedin"),
		));
	}
}

new SMLC_Admin();
?>
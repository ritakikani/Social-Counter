<?php
/*
* This file is used for settings at admin site for Social Media Like Counter plugin.
*/
if (!defined('ABSPATH')) {
	exit; // Exit if accessed directly
}

/**
 * SMLC_Settings class.
 */
class SMLC_Settings {

	/**
	 * __construct function.
	 * @access public
	 * @return void
	 * @since 1.0.0
	 */
	public function __construct() {}

	/**
	 * Display and process settings page.
	 * @access public
	 * @return void
	 * @since 1.0.0
	 */
	public function smlc_settings_page() {

		// Facebook settings
		if (!empty($_POST['smlc_facebook_account_settings']) && wp_verify_nonce($_POST['_wpnonce'], 'smlc_facebook_settings')) {
            $facebook_app_key = !empty($_POST['smlc_facebook_app_key']) ? sanitize_text_field($_POST['smlc_facebook_app_key']) : '';
			$facebook_app_secret = !empty($_POST['smlc_facebook_app_secret']) ? sanitize_text_field($_POST['smlc_facebook_app_secret']) : '';
			$fb_temp_access_token = !empty($_POST['fb_temp_access_token']) ? sanitize_text_field($_POST['fb_temp_access_token']) : '';
			
			// Prepare Facebook app settings
			$facebook_app_settings = [
                'facebook_app_key' => $facebook_app_key,
                'facebook_app_secret' => $facebook_app_secret,
                'fb_temp_access_token' => $fb_temp_access_token,
            ];

			// Update Facebook settings
			update_option('smlc_facebook_account_settings', $facebook_app_settings);

			if (!empty($facebook_app_key) && !empty($facebook_app_secret) && !empty($fb_temp_access_token)) {
				$check_connection = $this->smlc_get_facebook_longlived_access_token($facebook_app_key, $facebook_app_secret, $fb_temp_access_token);
			}
        }

		// YouTube settings
		if (!empty($_POST['smlc_youtube_account_settings']) && wp_verify_nonce($_POST['_wpnonce'], 'smlc_youtube_settings')) {
            $youtube_api_key = !empty($_POST['youtube_api_key']) ? sanitize_text_field($_POST['youtube_api_key']) : '';
			$youtube_channel_slug = !empty($_POST['youtube_channel_slug']) ? sanitize_text_field($_POST['youtube_channel_slug']) : '';
			
			// Prepare YouTube settings
			$youtube_settings = [
                'youtube_api_key' => $youtube_api_key,
                'youtube_channel_slug' => $youtube_channel_slug,
            ];

			update_option('smlc_youtube_account_settings', $youtube_settings);

			if (!empty($youtube_api_key) && !empty($youtube_channel_slug)) {
				$youtube_obj = new SMLC_Youtube();
				$check_connection = $youtube_obj->smlc_connect_youtube();
			}
        }

		// Load current settings
		$facebook_settings = get_option('smlc_facebook_account_settings', true);
		$youtube_settings = get_option('smlc_youtube_account_settings', true);
		$linkedin_settings = get_option('smlc_linkedin_account_settings', true);

		// Include settings template
		include('templates/smlc-settings-page.php');
	}

	/**
	 * Generate Facebook long-lived access token
	 * @access public
	 * @return bool
	 * @since 1.0.0
	 */
	public function smlc_get_facebook_longlived_access_token($app_key, $app_secret, $access_token) {
		// Generate long-lived access token
		$url = "https://graph.facebook.com/oauth/access_token?grant_type=fb_exchange_token&client_id=".$app_key."&client_secret=".$app_secret."&fb_exchange_token=".$access_token;
		$response = smlc_get_rest_api_response($url);		
		
		if(isset($response['error'])){
			return false;
		}else{
			// Prepare settings array with long-lived token
			$facebook_app_settings = [
                'facebook_app_key' => $app_key,
                'facebook_app_secret' => $app_secret,
                'fb_temp_access_token' => $access_token,
				'fb_long_lived_access_token' => $response['access_token'],
            ];

			// Update option
			update_option('smlc_facebook_counter_settings', $facebook_app_settings);

			// Fetch page info
			$url = "https://graph.facebook.com/me/accounts?access_token=".$response['access_token'];
			$page_response = smlc_get_rest_api_response($url);
			$pages_array = array();

			if(isset($page_response['data']) && is_array($page_response['data'])) {
				foreach($page_response['data'] as $page_data){
					$page = array();
					$page['access_token'] = $page_data['access_token'];
					$page['name'] = $page_data['name'];
					$page['id'] = $page_data['id'];
					$page['category'] = $page_data['category'];

					$url = "https://graph.facebook.com/".$page_data['id']."?fields=id,name,fan_count,link,picture&access_token=".$page_data['access_token'];
					$likes = smlc_get_rest_api_response($url);
					
					if(!isset($likes['error'])){
						$page['link'] = $likes['link'];
						$page['picture'] = $likes['picture']['data']['url'];
						$page['likes'] = $likes['fan_count'];
					}else{
						$page['link'] = '';
						$page['picture'] = '';
						$page['likes'] = 0;
					}
					$pages_array[] = $page;
				}
			}

			update_option('smlc_facebook_page_data', $pages_array);

			// Fetch group info
			$url = "https://graph.facebook.com/me/groups?fields=id,name,picture&access_token=".$response['access_token'];
			$group_response = smlc_get_rest_api_response($url);
			$groups_array = array();

			if(isset($group_response['data']) && is_array($group_response['data'])) {
				foreach($group_response['data'] as $group_data){
					$group = array();
					$group['name'] = $group_data['name'];
					$group['id'] = $group_data['id'];
					$group['picture'] = $group_data['picture']['data']['url'];

					$url = "https://graph.facebook.com/".$group_data['id']."?fields=id&access_token=".$response['access_token'];
					$members = smlc_get_rest_api_response($url);
					$group_members = 0;
					if(!isset($members['error'])){
						foreach($members as $member){
							$group_members++;
						}
					}
					$group['members'] = $group_members;
					$groups_array[] = $group;
				}
			}

			update_option('smlc_facebook_group_data', $groups_array);
			return true;
		}
	}
}
?>
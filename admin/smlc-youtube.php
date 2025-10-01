<?php
/*
* This file is used for YouTube settings in the Social Media Like Counter plugin.
*/
if (!defined('ABSPATH')) {
	exit; // Exit if accessed directly
}

/**
 * SMLC_Youtube class.
 */
class SMLC_Youtube {

	/**
	 * __construct function.
	 *
	 * @access public
	 * @return void
	 * @since 1.0.0
	 */
	public function __construct() { }

	/**
	 * Connect YouTube channel and schedule cron.
	 *
	 * @access public
	 * @return void
	 * @since 1.0.0
	 */
	public function smlc_connect_youtube() {
		
        $youtube_settings = get_option('smlc_youtube_account_settings', true);
		$youtube_api_key = isset($youtube_settings['youtube_api_key']) ? $youtube_settings['youtube_api_key'] : '';
        $youtube_channel_slug = isset($youtube_settings['youtube_channel_slug']) ? $youtube_settings['youtube_channel_slug'] : '';

        if (!empty($youtube_api_key) && !empty($youtube_channel_slug)) {
            
			$check_connection = smlc_youtube_channel_callback();

			// Schedule hourly cron to update YouTube channel data
			wp_clear_scheduled_hook('smlc_youtube_channel');
            $next = strtotime('+1 minutes');
			wp_schedule_event($next, 'hourly', 'smlc_youtube_channel');

            return $check_connection;
        }
	}

	/**
	 * Get LinkedIn authentication code (if integrated)
	 *
	 * @access public
	 * @return void
	 * @since 1.0.0
	 */
	public function get_code($authentication_code) {

		// Get LinkedIn settings (reused if plugin uses LinkedIn)
		$linkedin_settings = get_option('smlc_linkedin_account_settings', true);
		$client_id = isset($linkedin_settings['linkedin_client_id']) ? $linkedin_settings['linkedin_client_id'] : '';
        $client_secret = isset($linkedin_settings['linkedin_client_secret']) ? $linkedin_settings['linkedin_client_secret'] : '';
        $redirect_url = isset($linkedin_settings['linkedin_redirect_url']) ? $linkedin_settings['linkedin_redirect_url'] : '';

		if (!empty($authentication_code) && !empty($client_id) && !empty($client_secret) && !empty($redirect_url)) {
			$url = "https://www.linkedin.com/oauth/v2/accessToken";
			$data = "grant_type=authorization_code&code=".$authentication_code."&redirect_uri=".$redirect_url."&client_id=".$client_id."&client_secret=".$client_secret;
			$header = array('Content-Type: application/x-www-form-urlencoded');

			$response_token = smlc_get_linkedin_access_token($url, $data, $header);

			$access_token = $response_token['access_token'];
			$expire_time = $response_token['expires_in'] + time();
			$scope = $response_token['scope'];

			$linkedin_account_settings = [
				'linkedin_client_id' => $client_id,
				'linkedin_client_secret' => $client_secret,
				'linkedin_redirect_url' => $redirect_url,
				'linkedin_expire_time' => $expire_time,
				'linkedin_access_token' => $access_token,
				'linkedin_scope' => $scope,
			];

			update_option('smlc_linkedin_account_settings', $linkedin_account_settings);
			
			if (isset($response_token) && !empty($response_token)) {
				echo "<script>window.close();</script>";
				return $access_token;
			}
		}
	}
}
?>
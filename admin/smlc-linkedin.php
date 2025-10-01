<?php
/*
* This file is used for LinkedIn settings in the Social Media Like Counter plugin.
*/
if (!defined('ABSPATH')) {
	exit; // Exit if accessed directly
}

/**
 * SMLC_Linkedin class.
 */
class SMLC_Linkedin {

	/**
	 * __construct function.
	 *
	 * @access public
	 * @return void
	 * @since 1.0.0
	 */
	public function __construct() { }

	/**
	 * Save LinkedIn settings function.
	 *
	 * @access public
	 * @return void
	 * @since 1.0.0
	 */
	public function smlc_linkedin_save_settings($client_id, $client_secret, $redirect_url) {
		
        $client_id = isset($client_id) ? $client_id : '';
        $client_secret = isset($client_secret) ? $client_secret : '';
		$redirect_url = isset($redirect_url) ? $redirect_url : '';

        if (!empty($client_id) && !empty($client_secret) && !empty($redirect_url)) {
            // Prepare LinkedIn settings array
			$linkedin_account_settings = [
				'linkedin_client_id' => $client_id,
				'linkedin_client_secret' => $client_secret,
				'linkedin_redirect_url' => $redirect_url,
			];
			// Update LinkedIn settings option
			update_option('smlc_linkedin_account_settings', $linkedin_account_settings);

			// Set cron to fetch updated LinkedIn page data hourly
			wp_clear_scheduled_hook('smlc_linkedin_pages');
            $next = strtotime('+1 minutes');
			wp_schedule_event($next, 'hourly', 'smlc_linkedin_pages');

            return wp_send_json(array(
                'message' => __('Updated successfully.', 'smlc')
            ));
        }
	}

	/**
	 * Get LinkedIn authentication code function.
	 *
	 * @access public
	 * @return void
	 * @since 1.0.0
	 */
	public function get_code($authentication_code) {

		// Get LinkedIn settings
		$smlc_linkedin_settings = get_option('smlc_linkedin_account_settings', true);
		$client_id = isset($smlc_linkedin_settings['linkedin_client_id']) ? $smlc_linkedin_settings['linkedin_client_id'] : '';
        $client_secret = isset($smlc_linkedin_settings['linkedin_client_secret']) ? $smlc_linkedin_settings['linkedin_client_secret'] : '';
        $redirect_url = isset($smlc_linkedin_settings['linkedin_redirect_url']) ? $smlc_linkedin_settings['linkedin_redirect_url'] : '';

		if (!empty($authentication_code) && !empty($client_id) && !empty($client_secret) && !empty($redirect_url)) {
			// Prepare params to get access token
			$url = "https://www.linkedin.com/oauth/v2/accessToken";
			$data = "grant_type=authorization_code&code=" . $authentication_code . "&redirect_uri=" . $redirect_url . "&client_id=" . $client_id . "&client_secret=" . $client_secret;
			$header = array('Content-Type: application/x-www-form-urlencoded');

			// Request access token
			$response_token = smlc_get_linkedin_access_token($url, $data, $header);

			$access_token = $response_token['access_token'];
			$expire_time = $response_token['expires_in'] + time();
			$scope = $response_token['scope'];

			// Update LinkedIn settings array with token info
			$linkedin_account_settings = [
				'linkedin_client_id' => $client_id,
				'linkedin_client_secret' => $client_secret,
				'linkedin_redirect_url' => $redirect_url,
				'linkedin_expire_time' => $expire_time,
				'linkedin_access_token' => $access_token,
				'linkedin_scope' => $scope,
			];

			// Update settings option
			update_option('smlc_linkedin_account_settings', $linkedin_account_settings);
			
			if (isset($response_token) && !empty($response_token)) {
				// Close child window
				echo "<script>window.close();</script>";
				return $access_token;
			}
		}
	}

}
?>
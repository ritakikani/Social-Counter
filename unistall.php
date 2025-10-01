<?php
if ( ! defined( 'WP_UNINSTALL_PLUGIN' ) ) {
	exit();
}
delete_option('smlc_facebook_data');
delete_option('smlc_facebook_page_data');
delete_option('smlc_facebook_group_data');
delete_option('smlc_twitter_data');
delete_option('smlc_instagram_data');
delete_option('smlc_linkedin_data');
delete_option('smlc_linkedin_page_data');
delete_option('smlc_youtube_data');
delete_option('smlc_pinterest_data');
delete_option('smlc_settings');
?>
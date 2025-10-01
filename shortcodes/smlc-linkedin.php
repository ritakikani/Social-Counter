<?php
/*
* This file is used to create shortcodes for LinkedIn data.
*/
// Exit if accessed directly
if ( ! defined( 'ABSPATH' ) ) 
     exit; 

/**
 * SMLC_Linkedin_Shortcodes class.
 */
class SMLC_Linkedin_Shortcodes {
	
	/**
	 * Constructor
	 * @since 1.0.0
	 */
	public function __construct() {					
		// Shortcodes
		add_shortcode( 'linkedin_followers', array( $this, 'linkedin_followers' ) );
		add_shortcode( 'linkedin_page_followers', array( $this, 'linkedin_page_followers' ) );
		add_shortcode( 'linkedin_page', array( $this, 'linkedin_page' ) );
	}
	
	/**
	 * [linkedin_followers] shortcode
	 * @return total LinkedIn followers of all pages
	 * @since 1.0.0
	 */
	public function linkedin_followers($atts){
		$smlc_linkedin_pages = get_option('smlc_linkedin_page_data', true);
		$total_followers = 0;

		if(isset($smlc_linkedin_pages) && is_array($smlc_linkedin_pages)){
			$smlc_linkedin_pages = array_map("unserialize", array_unique(array_map("serialize", $smlc_linkedin_pages)));
			foreach($smlc_linkedin_pages as $data){
				$total_followers += (int)$data['followers'];
			}
		}

		ob_start();
		include(dirname(__DIR__) .'/templates/smlc-linkedin_followers.php');
		return ob_get_clean();
	}

	/**
	 * [linkedin_page_followers] shortcode
	 * @return all LinkedIn pages with followers
	 * @since 1.0.0
	 */
	public function linkedin_page_followers($atts){
		$smlc_linkedin_pages = get_option('smlc_linkedin_page_data', true);
		$smlc_linkedin_pages = array_map("unserialize", array_unique(array_map("serialize", $smlc_linkedin_pages)));

		ob_start();
		include(dirname(__DIR__) .'/templates/smlc-linkedin_page_followers.php');
		return ob_get_clean();
	}

	/**
	 * [linkedin_page] shortcode
	 * @return specific LinkedIn page followers
	 * @since 1.0.0
	 */
	public function linkedin_page($atts){
		extract(shortcode_atts(array(
			'id' => '',
			'slug' => '',
		), $atts));

		$smlc_linkedin_pages = get_option('smlc_linkedin_page_data', true);
		$smlc_linkedin_pages = array_map("unserialize", array_unique(array_map("serialize", $smlc_linkedin_pages)));

		$page = array();
		foreach($smlc_linkedin_pages as $pages){
			if($pages['id'] == $id || $pages['urn'] == $slug){
				$page = $pages;
			}
		}

		ob_start();
		include(dirname(__DIR__) .'/templates/smlc-linkedin_page.php');
		return ob_get_clean();
	}
}
new SMLC_Linkedin_Shortcodes();

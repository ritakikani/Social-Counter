<?php
/*
* This file is used to create shortcodes for Facebook data.
*/
// Exit if accessed directly
if ( ! defined( 'ABSPATH' ) ) 
     exit; 

/**
 * SMLC_Facebook_Shortcodes class.
 */
class SMLC_Facebook_Shortcodes {
	
	/**
	 * Constructor
	 * @since 1.0.0
	 */
	public function __construct() {					
		// Shortcodes
		add_shortcode( 'facebook_followers', array( $this, 'facebook_followers' ) );
		add_shortcode( 'facebook_page_followers', array( $this, 'facebook_page_followers' ) );
		add_shortcode( 'facebook_page', array( $this, 'facebook_page' ) );
		add_shortcode( 'facebook_group_followers', array( $this, 'facebook_group_followers' ) );
		add_shortcode( 'facebook_group', array( $this, 'facebook_group' ) );
	}
	
	/**
	 * [facebook_followers] shortcode
	 * @return total Facebook followers of user pages
	 * @since 1.0.0
	 */
	public function facebook_followers($atts){
		$smlc_facebook_data = get_option('smlc_facebook_page_data', true);
		$total_likes = 0;
		if(isset($smlc_facebook_data) && is_array($smlc_facebook_data)){
			foreach($smlc_facebook_data as $data){
				$total_likes += (int)$data['likes'];
			}
		}
		ob_start();
		include(dirname(__DIR__) .'/templates/smlc-facebook_followers.php');
		return ob_get_clean();
	}

	/**
	 * [facebook_page_followers] shortcode
	 * @return all pages with followers
	 * @since 1.0.0
	 */
	public function facebook_page_followers($atts){
		$smlc_facebook_pages = get_option('smlc_facebook_page_data', true);
		ob_start();
		include(dirname(__DIR__) .'/templates/smlc-facebook_page_followers.php');
		return ob_get_clean();
	}

	/**
	 * [facebook_page] shortcode
	 * @return given page followers
	 * @since 1.0.0
	 */
	public function facebook_page($atts){
		extract(shortcode_atts(array(
			'page_id' => '',
		), $atts));

		$smlc_facebook_pages = get_option('smlc_facebook_page_data', true);
		$page = array();
		if(is_array($smlc_facebook_pages)){
			foreach($smlc_facebook_pages as $pages){
				if($pages['id'] == $page_id){
					$page = $pages;
				}
			}
		}
		ob_start();
		include(dirname(__DIR__) .'/templates/smlc-facebook_page.php');
		return ob_get_clean();
	}

	/**
	 * [facebook_group_followers] shortcode
	 * @return all groups with followers
	 * @since 1.0.0
	 */
	public function facebook_group_followers($atts){
		$smlc_facebook_groups = get_option('smlc_facebook_group_data', true);
		ob_start();
		include(dirname(__DIR__) .'/templates/smlc-facebook_group_followers.php');
		return ob_get_clean();
	}

	/**
	 * [facebook_group] shortcode
	 * @return specific group followers
	 * @since 1.0.0
	 */
	public function facebook_group($atts){
		extract(shortcode_atts(array(
			'group_id' => '',
		), $atts));
		
		$smlc_facebook_groups = get_option('smlc_facebook_group_data', true);
		$group = array();
		if(is_array($smlc_facebook_groups)){
			foreach($smlc_facebook_groups as $groups){
				if($groups['id'] == $group_id){
					$group = $groups;
				}
			}
		}
		ob_start();
		include(dirname(__DIR__) .'/templates/smlc-facebook_group.php');
		return ob_get_clean();
	}
}
new SMLC_Facebook_Shortcodes();

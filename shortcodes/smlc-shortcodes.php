<?php
/*
* This file is used to create a shortcode for the SMLC Social Counter plugin.
* It includes a shortcode to show YouTube subscribers.
*/

// Exit if accessed directly
if ( ! defined( 'ABSPATH' ) ) 
     exit; 

/**
 * SMLC_Youtube_Shortcodes class.
 */
class SMLC_Youtube_Shortcodes {
	
	/**
	 * Constructor
	 * @since 1.0.0
	 */
	public function __construct() {					
		// Shortcode for YouTube subscribers
		add_shortcode( 'youtube_subscribers', array( $this, 'youtube_subscribers' ) );
	}
	
	/**
	 * [youtube_subscribers] shortcode
	 * @return total YouTube subscribers of the channel
	 * @since 1.0.0
	 */
	public function youtube_subscribers($atts){
		$smlc_youtube_data = get_option('smlc_youtube_data', true);
		
		ob_start();
		include(dirname(__DIR__) .'/templates/smlc-youtube_subscribers.php');
		return ob_get_clean();
	}
}

new SMLC_Youtube_Shortcodes();
<?php
/**
 * Theme config file.
 *
 * @package AUNDRI
 * @author  ThemeKalia
 * @version 1.0
 * changed
 */

if ( ! defined( 'ABSPATH' ) ) {
	die( 'Restricted' );
}

$config = array();

$config['default']['aundri_main_header'][] 	= array( 'aundri_preloader', 98 );
$config['default']['aundri_main_header'][] 	= array( 'aundri_main_header_area', 99 );

$config['default']['aundri_main_footer'][] 	= array( 'aundri_preloader', 98 );
$config['default']['aundri_main_footer'][] 	= array( 'aundri_main_footer_area', 99 );

$config['default']['aundri_sidebar'][] 	    = array( 'aundri_sidebar', 99 );

$config['default']['aundri_banner'][] 	    = array( 'aundri_banner', 99 );


return $config;

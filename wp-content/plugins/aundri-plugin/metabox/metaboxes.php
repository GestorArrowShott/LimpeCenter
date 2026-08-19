<?php
if ( ! function_exists( "aundri_add_metaboxes" ) ) {
	function aundri_add_metaboxes( $metaboxes ) {
		$directories_array = array(
			'post.php',
			'page.php',
			'projects.php',
			'service.php',
			'team.php',
			'testimonials.php',
			'event.php',
            'post.php',
		);
		foreach ( $directories_array as $dir ) {
			$metaboxes[] = require_once( AUNDRIPLUGIN_PLUGIN_PATH . '/metabox/' . $dir );
		}

		return $metaboxes;
	}

	add_action( "redux/metaboxes/aundri_options/boxes", "aundri_add_metaboxes" );
}
<?php
return array(
	'title'      => 'Aundri Setting',
	'id'         => 'aundri_meta',
	'icon'       => 'el el-cogs',
	'position'   => 'normal',
	'priority'   => 'core',
	'post_types' => array( 'page', 'post', 'aundri_project', ),
	'sections'   => array(
		require_once AUNDRIPLUGIN_PLUGIN_PATH . '/metabox/header.php',
		require_once AUNDRIPLUGIN_PLUGIN_PATH . '/metabox/banner.php',
		require_once AUNDRIPLUGIN_PLUGIN_PATH . '/metabox/sidebar.php',
		require_once AUNDRIPLUGIN_PLUGIN_PATH . '/metabox/footer.php',
	),
);
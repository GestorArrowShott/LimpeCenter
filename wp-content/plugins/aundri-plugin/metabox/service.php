<?php
return array(
	'title'      => 'Aundri Service Setting',
	'id'         => 'aundri_meta_service',
	'icon'       => 'el el-cogs',
	'position'   => 'normal',
	'priority'   => 'core',
	'post_types' => array( 'aundri_service' ),
	'sections'   => array(
		array(
			'id'     => 'aundri_service_meta_setting',
			'fields' => array(
				array(
					'id'       => 'service_icon',
					'type'     => 'select',
					'title'    => esc_html__( 'Service Icons', 'aundri' ),
					'options'  => get_fontawesome_icons(),
				),
				array(
					'id'    => 'ext_url',
					'type'  => 'text',
					'title' => esc_html__( 'Enter Read More Link', 'aundri' ),
				),
			),
		),
	),
);
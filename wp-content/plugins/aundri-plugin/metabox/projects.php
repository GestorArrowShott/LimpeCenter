<?php
return array(
	'title'      => 'Aundri Project Setting',
	'id'         => 'aundri_meta_projects',
	'icon'       => 'el el-cogs',
	'position'   => 'normal',
	'priority'   => 'core',
	'post_types' => array( 'aundri_project' ),
	'sections'   => array(
		array(
			'id'     => 'aundri_projects_meta_setting',
			'fields' => array(
				array(
					'id'    => 'project_link',
					'type'  => 'text',
					'title' => esc_html__( 'Read More Link', 'aundri' ),
				),
				array(
					'id'    => 'dimension',
					'type'  => 'select',
					'title' => esc_html__( 'Choose the Extra height', 'aundri' ),
					'options'  => array(
						'extra_height' => esc_html__( 'Extra Height', 'aundri' ),
						'normal_height' => esc_html__( 'Normal Height', 'aundri' ),
					),
					'default'  => 'normal_height',
				),
			),
		),
	),
);
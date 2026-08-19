<?php

return array(
	'title'      => esc_html__( '404 Page Settings', 'aundri' ),
	'id'         => '404_setting',
	'desc'       => '',
	'subsection' => true,
	'fields'     => array(
		array(
			'id'      => '404_source_type',
			'type'    => 'button_set',
			'title'   => esc_html__( '404 Source Type', 'aundri' ),
			'options' => array(
				'd' => esc_html__( 'Default', 'aundri' ),
				'e' => esc_html__( 'Elementor', 'aundri' ),
			),
			'default' => 'd',
		),
		array(
			'id'       => '404_elementor_template',
			'type'     => 'select',
			'title'    => __( 'Template', 'aundri' ),
			'data'     => 'posts',
			'args'     => [
				'post_type' => [ 'elementor_library' ],
			],
			'required' => [ '404_source_type', '=', 'e' ],
		),
		array(
			'id'       => '404_default_st',
			'type'     => 'section',
			'title'    => esc_html__( '404 Default', 'aundri' ),
			'indent'   => true,
			'required' => [ '404_source_type', '=', 'd' ],
		),
		array(
			'id'      => '404_page_banner',
			'type'    => 'switch',
			'title'   => esc_html__( 'Show Banner', 'aundri' ),
			'desc'    => esc_html__( 'Enable to show banner on blog', 'aundri' ),
			'default' => true,
		),
		array(
			'id'       => '404_banner_title',
			'type'     => 'text',
			'title'    => esc_html__( 'Banner Section Title', 'aundri' ),
			'desc'     => esc_html__( 'Enter the title to show in banner section', 'aundri' ),
			'required' => array( '404_page_banner', '=', true ),
		),
		array(
			'id'       => '404_page_background',
			'type'     => 'media',
			'url'      => true,
			'title'    => esc_html__( 'Background Image', 'aundri' ),
			'desc'     => esc_html__( 'Insert background image for banner', 'aundri' ),
			'default'  => '',
			'required' => array( '404_page_banner', '=', true ),
		),
		
		array(
			'id'    => 'error_text_one',
			'type'  => 'text',
			'title' => esc_html__( '404 Page Heading', 'aundri' ),
			'desc'  => esc_html__( 'Enter 404 section Page Heading that you want to show', 'aundri' ),
		),
		array(
			'id'    => 'error_text_two',
			'type'  => 'text',
			'title' => esc_html__( '404 Title', 'aundri' ),
			'desc'  => esc_html__( 'Enter 404 section title that you want to show', 'aundri' ),
		),

		array(
			'id'     => '404_post_settings_end',
			'type'   => 'section',
			'indent' => false,
		),
	),
);
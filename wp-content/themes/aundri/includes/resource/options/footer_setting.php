<?php

return array(
	'title'      => esc_html__( 'Footer Setting', 'aundri' ),
	'id'         => 'footer_setting',
	'desc'       => '',
	'subsection' => false,
	'fields'     => array(
		array(
			'id'      => 'footer_source_type',
			'type'    => 'button_set',
			'title'   => esc_html__( 'Footer Source Type', 'aundri' ),
			'options' => array(
				'd' => esc_html__( 'Default', 'aundri' ),
				'e' => esc_html__( 'Elementor', 'aundri' ),
			),
			'default' => 'd',
		),
		array(
			'id'       => 'footer_elementor_template',
			'type'     => 'select',
			'title'    => __( 'Template', 'aundri' ),
			'data'     => 'posts',
			'args'     => [
				'post_type' => [ 'elementor_library' ],
				'posts_per_page'	=> -1
			],
			'required' => [ 'footer_source_type', '=', 'e' ],
		),
		array(
			'id'       => 'footer_style_section_start',
			'type'     => 'section',
			'indent'      => true,
			'title'    => esc_html__( 'Footer Settings', 'aundri' ),
			'required' => array( 'footer_source_type', '=', 'd' ),
		),
		array(
		    'id'       => 'footer_style_settings',
		    'type'     => 'image_select',
		    'title'    => esc_html__( 'Choose Footer Styles', 'aundri' ),
		    'subtitle' => esc_html__( 'Choose Footer Styles', 'aundri' ),
		    'options'  => array(

			    'footer_v1'  => array(
				    'alt' => esc_html__( 'Footer Style', 'aundri' ),
				    'img' => get_template_directory_uri() . '/assets/images/redux/footer/f1.png',
			    ),
			  
			),
			'required' => array( 'footer_source_type', '=', 'd' ),
			'default' => 'footer_v1',
	    ),
		/***********************************************************************
								Footer Version 1 Start
		************************************************************************/
		array(
			'id'       => 'footer_v1_settings_section_start',
			'type'     => 'section',
			'indent'      => true,
			'title'    => esc_html__( 'Footer LTR Style Settings', 'aundri' ),
			'required' => array( 'footer_style_settings', '=', 'footer_v1' ),
		),
	/*	
		array(
		    'id'       => 'show_news_letter_area_v1',
		    'type'     => 'switch',
		    'title'    => esc_html__( 'Enable New Letter Area', 'aundri' ),
		    'desc'     => esc_html__( 'Enable/Disable New Letter Area.', 'aundri' ),
			'default'  => '',
		    'required' => array( 'footer_style_settings', '=', 'footer_v1' ),
	    ),
		array(
			'id'    => 'footer_v1_social_share',
			'type'  => 'social_media',
			'title' => esc_html__( 'Social Profiles', 'aundri' ),
			'required' => array( 'footer_style_settings', '=', 'footer_v1' ),
		),
		array(
			'id'      => 'newletter_form_title',
			'type'    => 'text',
			'title'   => __( 'News Letter Form Title', 'aundri' ),
			'desc'    => esc_html__( 'Enter the Form Title', 'aundri' ),
			'required' => array( 'footer_style_settings', '=', 'footer_v1' ),
		),
		array(
			'id'      => 'newletter_form_id',
			'type'    => 'text',
			'title'   => __( 'News Letter Form ID', 'aundri' ),
			'desc'    => esc_html__( 'Enter the Form ID', 'aundri' ),
			'required' => array( 'footer_style_settings', '=', 'footer_v1' ),
		),
		*/
		array(
			'id'       => 'footer_shape_one',
			'type'     => 'media',
			'url'      => true,
			'title'    => esc_html__( 'Background  Image', 'aundri' ),
			'required' => array( 'footer_style_settings', '=', 'footer_v1' ),
		),
		array(
			'id'       => 'footer_shape_two',
			'type'     => 'media',
			'url'      => true,
			'title'    => esc_html__( 'Background Image Two', 'aundri' ),
			'required' => array( 'footer_style_settings', '=', 'footer_v1' ),
		),
		array(
			'id'      => 'copyright_text',
			'type'    => 'textarea',
			'title'   => __( 'Copyright Text', 'aundri' ),
			'desc'    => esc_html__( 'Enter the Copyright Text', 'aundri' ),
			'required' => array( 'footer_style_settings', '=', 'footer_v1' ),
		),
		/***********************************************************************
								Footer Version 2 Start
		************************************************************************/
		array(
			'id'       => 'footer_v2_settings_section_start',
			'type'     => 'section',
			'indent'      => true,
			'title'    => esc_html__( 'Footer RTL Style Settings', 'aundri' ),
			'required' => array( 'footer_style_settings', '=', 'footer_v2' ),
		),
		array(
		    'id'       => 'show_news_letter_area_v2',
		    'type'     => 'switch',
		    'title'    => esc_html__( 'Enable New Letter Area', 'aundri' ),
		    'desc'     => esc_html__( 'Enable/Disable New Letter Area.', 'aundri' ),
			'default'  => '',
		    'required' => array( 'footer_style_settings', '=', 'footer_v2' ),
	    ),
		array(
			'id'    => 'footer_v2_social_share',
			'type'  => 'social_media',
			'title' => esc_html__( 'Social Profiles', 'aundri' ),
			'required' => array( 'footer_style_settings', '=', 'footer_v2' ),
		),
		array(
			'id'      => 'newletter_form_title_v2',
			'type'    => 'text',
			'title'   => __( 'News Letter Form Title', 'aundri' ),
			'desc'    => esc_html__( 'Enter the Form Title', 'aundri' ),
			'required' => array( 'footer_style_settings', '=', 'footer_v2' ),
		),
		array(
			'id'      => 'newletter_form_id_v2',
			'type'    => 'text',
			'title'   => __( 'News Letter Form ID', 'aundri' ),
			'desc'    => esc_html__( 'Enter the Form ID', 'aundri' ),
			'required' => array( 'footer_style_settings', '=', 'footer_v2' ),
		),
		array(
			'id'       => 'footer_shape_three',
			'type'     => 'media',
			'url'      => true,
			'title'    => esc_html__( 'Background Shape Image', 'aundri' ),
			'required' => array( 'footer_style_settings', '=', 'footer_v2' ),
		),
		array(
			'id'       => 'footer_shape_four',
			'type'     => 'media',
			'url'      => true,
			'title'    => esc_html__( 'Background Shape Image Two', 'aundri' ),
			'required' => array( 'footer_style_settings', '=', 'footer_v2' ),
		),
		array(
			'id'      => 'copyright_text2',
			'type'    => 'textarea',
			'title'   => __( 'Copyright Text', 'aundri' ),
			'desc'    => esc_html__( 'Enter the Copyright Text', 'aundri' ),
			'required' => array( 'footer_style_settings', '=', 'footer_v2' ),
		),
		array(
			'id'       => 'footer_default_ed',
			'type'     => 'section',
			'indent'   => false,
			'required' => [ 'footer_source_type', '=', 'd' ],
		),
	),
);
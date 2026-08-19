<?php

return array(
	'title'  => esc_html__( 'Blog Page Settings', 'aundri' ),
	'id'     => 'blog_setting',
	'desc'   => '',
	'icon'   => 'el el-indent-left',
	'fields' => array(
		array(
			'id'      => 'blog_source_type',
			'type'    => 'button_set',
			'title'   => esc_html__( 'Blog Source Type', 'aundri' ),
			'options' => array(
				'd' => esc_html__( 'Default', 'aundri' ),
				'e' => esc_html__( 'Elementor', 'aundri' ),
			),
			'default' => 'd',
		),
		array(
			'id'       => 'blog_elementor_template',
			'type'     => 'select',
			'title'    => __( 'Template', 'aundri' ),
			'data'     => 'posts',
			'args'     => [
				'post_type' => [ 'elementor_library' ],
				'posts_per_page'=> -1,
			],
			'required' => [ 'blog_source_type', '=', 'e' ],
		),

		array(
			'id'       => 'blog_default_st',
			'type'     => 'section',
			'title'    => esc_html__( 'Blog Default', 'aundri' ),
			'indent'   => true,
			'required' => [ 'blog_source_type', '=', 'd' ],
		),
/*
		array(
			'id'      => 'blog_page_banner',
			'type'    => 'switch',
			'title'   => esc_html__( 'Show Banner', 'aundri' ),
			'desc'    => esc_html__( 'Enable to show banner on blog', 'aundri' ),
			'default' => true,
		),
		
		array(
			'id'       => 'blog_banner_title',
			'type'     => 'text',
			'title'    => esc_html__( 'Banner Section Title', 'aundri' ),
			'desc'     => esc_html__( 'Enter the title to show in banner section', 'aundri' ),
			'required' => array( 'blog_page_banner', '=', true ),
		),
		array(
			'id'       => 'blog_page_breadcrumb',
			'type'     => 'raw',
			'content'  => "<div style='background-color:#c33328;color:white;padding:20px;'>" . esc_html__( 'Use Yoast SEO plugin for breadcrumb.', 'aundri' ) . "</div>",
			'required' => array( 'blog_page_banner', '=', true ),
		),
		array(
			'id'       => 'blog_page_background',
			'type'     => 'media',
			'url'      => true,
			'title'    => esc_html__( 'Background Image', 'aundri' ),
			'desc'     => esc_html__( 'Insert background image for banner', 'aundri' ),
			'default'  => array(
				'url' => AUNDRI_URI . 'assets/images/top-title-bg.jpg',
			),
			'required' => array( 'blog_page_banner', '=', true ),
		),

		array(
			'id'       => 'blog_sidebar_layout',
			'type'     => 'image_select',
			'title'    => esc_html__( 'Layout', 'aundri' ),
			'subtitle' => esc_html__( 'Select main content and sidebar alignment.', 'aundri' ),
			'options'  => array(

				'left'  => array(
					'alt' => esc_html__( '2 Column Left', 'aundri' ),
					'img' => get_template_directory_uri() . '/assets/images/redux/2cl.png',
				),
				'full'  => array(
					'alt' => esc_html__( '1 Column', 'aundri' ),
					'img' => get_template_directory_uri() . '/assets/images/redux/1col.png',
				),
				'right' => array(
					'alt' => esc_html__( '2 Column Right', 'aundri' ),
					'img' => get_template_directory_uri() . '/assets/images/redux/2cr.png',
				),
			),

			'default' => 'right',
		),

		array(
			'id'       => 'blog_page_sidebar',
			'type'     => 'select',
			'title'    => esc_html__( 'Sidebar', 'aundri' ),
			'desc'     => esc_html__( 'Select sidebar to show at blog listing page', 'aundri' ),
			'required' => array(
				array( 'blog_sidebar_layout', '=', array( 'left', 'right' ) ),
			),
			'options'  => aundri_get_sidebars(),
		),
*/	
		
		array(
			'id'      => 'blog_post_comments',
			'type'    => 'switch',
			'title'   => esc_html__( 'Show Post Comments', 'aundri' ),
			'desc'    => esc_html__( 'Enable to show post comments on posts listing', 'aundri' ),
			'default' => true,
		),
		
		array(
			'id'      => 'blog_post_author',
			'type'    => 'switch',
			'title'   => esc_html__( 'Show Author', 'aundri' ),
			'desc'    => esc_html__( 'Enable to show author on posts listing', 'aundri' ),
			'default' => true,
		),
		array(
			'id'      => 'blog_post_date',
			'type'    => 'switch',
			'title'   => esc_html__( 'Show Post Date', 'aundri' ),
			'desc'    => esc_html__( 'Enable to show post data on posts listing', 'aundri' ),
			'default' => true,
		),
	

		array(
			'id'      => 'blog_post_catgory',
			'type'    => 'switch',
			'title'   => esc_html__( 'Show Post Category', 'aundri' ),
			'desc'    => esc_html__( 'Enable to show post comments on posts listing', 'aundri' ),
			'default' => false,
		),

		array(
			'id'      => 'blog_post_readmore',
			'type'    => 'switch',
			'title'   => esc_html__( 'Show Blog Read More', 'aundri' ),
			'desc'    => esc_html__( 'Enable to show post data on posts listing', 'aundri' ),
			'default' => true,
		),
	
		
		array(
			'id'       => 'blog_default_ed',
			'type'     => 'section',
			'indent'   => false,
			'required' => [ 'blog_source_type', '=', 'd' ],
		),
	),
);






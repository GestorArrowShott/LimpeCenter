<?php

return array(
	'title'      => esc_html__( 'Single Post Settings', 'aundri' ),
	'id'         => 'single_post_setting',
	'desc'       => '',
	'subsection' => true,
	'fields'     => array(
		array(
			'id'      => 'single_source_type',
			'type'    => 'button_set',
			'title'   => esc_html__( 'Single Post Source Type', 'aundri' ),
			'options' => array(
				'd' => esc_html__( 'Default', 'aundri' ),
				'e' => esc_html__( 'Elementor', 'aundri' ),
			),
			'default' => 'd',
		),

		array(
			'id'       => 'single_default_st',
			'type'     => 'section',
			'title'    => esc_html__( 'Post Default', 'aundri' ),
			'indent'   => true,
			'required' => [ 'single_source_type', '=', 'd' ],
		),
		array(
			'id'      => 'single_post_date',
			'type'    => 'switch',
			'title'   => esc_html__( 'Show Date', 'aundri' ),
			'desc'    => esc_html__( 'Enable to show post publish date on posts detail page', 'aundri' ),
			'default' => true,
		),
		array(
			'id'      => 'single_post_author',
			'type'    => 'switch',
			'title'   => esc_html__( 'Show Author', 'aundri' ),
			'desc'    => esc_html__( 'Enable to show author on posts detail page', 'aundri' ),
			'default' => true,
		),

		array(
			'id'      => 'single_post_comments',
			'type'    => 'switch',
			'title'   => esc_html__( 'Show Comments', 'aundri' ),
			'desc'    => esc_html__( 'Enable to show number of comments on posts single page', 'aundri' ),
			'default' => true,
		),
		array(
			'id'      => 'single_post_cat',
			'type'    => 'switch',
			'title'   => esc_html__( 'Show Category', 'aundri' ),
			'desc'    => esc_html__( 'Enable to show post category on posts single page', 'aundri' ),
			'default' => true,
		),

		array(
			'id'      => 'single_post_tag',
			'type'    => 'switch',
			'title'   => esc_html__( 'Show Tags', 'aundri' ),
			'desc'    => esc_html__( 'Enable to show post tags on posts single page', 'aundri' ),
			'default' => true,
		),
		array(
			'id'      => 'single_post_share',
			'type'    => 'switch',
			'title'   => esc_html__( 'Show Social Share', 'aundri' ),
			'desc'    => esc_html__( 'Enable to show social Share options', 'aundri' ),
			'default' => false,
		),
		array(
			'id'       => 'single_social_share',
			'type'     => 'sortable',
			'title'    => esc_html__( 'Post Sharing Icons', 'aundri' ),
			'subtitle' => esc_html__( 'Select icons to activate social sharing icons in post detail page', 'aundri' ),
			'required' => array( 'blog_post_share', '=', true ),
			'mode'     => 'checkbox',
			'required' => array( 'single_post_share', '=', true ),
			'options'  => array(
				'facebook'    => esc_html__( 'Facebook', 'aundri' ),
				'twitter'     => esc_html__( 'Twitter', 'aundri' ),
				'gplus'       => esc_html__( 'Google Plus', 'aundri' ),
				'digg'        => esc_html__( 'Digg Digg', 'aundri' ),
				'reddit'      => esc_html__( 'Reddit', 'aundri' ),
				'linkedin'    => esc_html__( 'Linkedin', 'aundri' ),
				'pinterest'   => esc_html__( 'Pinterest', 'aundri' ),
				'stumbleupon' => esc_html__( 'Sumbleupon', 'aundri' ),
				'tumblr'      => esc_html__( 'Tumblr', 'aundri' ),
				'email'       => esc_html__( 'Email', 'aundri' ),
			),
		),

		array(
			'id'      => 'single_post_author_box',
			'type'    => 'switch',
			'title'   => esc_html__( 'Show Author Box', 'aundri' ),
			'desc'    => esc_html__( 'Enable to show author box on post detail page.', 'aundri' ),
			'default' => false,
		),
		array(
			'id'       => 'single_section_default_ed',
			'type'     => 'section',
			'indent'   => false,
			'required' => [ 'single_source_type', '=', 'd' ],
		),
	),
);






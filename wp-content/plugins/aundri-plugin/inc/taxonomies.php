<?php

namespace AUNDRIPLUGIN\Inc;


use AUNDRIPLUGIN\Inc\Abstracts\Taxonomy;


class Taxonomies extends Taxonomy {


	public static function init() {

		$labels = array(
			'name'              => _x( 'Project Category', 'wpaundri' ),
			'singular_name'     => _x( 'Project Category', 'wpaundri' ),
			'search_items'      => __( 'Search Category', 'wpaundri' ),
			'all_items'         => __( 'All Categories', 'wpaundri' ),
			'parent_item'       => __( 'Parent Category', 'wpaundri' ),
			'parent_item_colon' => __( 'Parent Category:', 'wpaundri' ),
			'edit_item'         => __( 'Edit Category', 'wpaundri' ),
			'update_item'       => __( 'Update Category', 'wpaundri' ),
			'add_new_item'      => __( 'Add New Category', 'wpaundri' ),
			'new_item_name'     => __( 'New Category Name', 'wpaundri' ),
			'menu_name'         => __( 'Project Category', 'wpaundri' ),
		);
		$args   = array(
			'hierarchical'       => true,
			'labels'             => $labels,
			'show_ui'            => true,
			'show_admin_column'  => true,
			'query_var'          => true,
			'public'             => true,
			'publicly_queryable' => true,
			'rewrite'            => array( 'slug' => 'project_cat' ),
		);

		register_taxonomy( 'project_cat', 'aundri_project', $args );
		
		//Services Taxonomy Start
		$labels = array(
			'name'              => _x( 'Service Category', 'wpaundri' ),
			'singular_name'     => _x( 'Service Category', 'wpaundri' ),
			'search_items'      => __( 'Search Category', 'wpaundri' ),
			'all_items'         => __( 'All Categories', 'wpaundri' ),
			'parent_item'       => __( 'Parent Category', 'wpaundri' ),
			'parent_item_colon' => __( 'Parent Category:', 'wpaundri' ),
			'edit_item'         => __( 'Edit Category', 'wpaundri' ),
			'update_item'       => __( 'Update Category', 'wpaundri' ),
			'add_new_item'      => __( 'Add New Category', 'wpaundri' ),
			'new_item_name'     => __( 'New Category Name', 'wpaundri' ),
			'menu_name'         => __( 'Service Category', 'wpaundri' ),
		);
		$args   = array(
			'hierarchical'       => true,
			'labels'             => $labels,
			'show_ui'            => true,
			'show_admin_column'  => true,
			'query_var'          => true,
			'public'             => true,
			'publicly_queryable' => true,
			'rewrite'            => array( 'slug' => 'service_cat' ),
		);


		register_taxonomy( 'service_cat', 'aundri_service', $args );
		
		//Testimonials Taxonomy Start
		$labels = array(
			'name'              => _x( 'Testimonials Category', 'wpaundri' ),
			'singular_name'     => _x( 'Testimonials Category', 'wpaundri' ),
			'search_items'      => __( 'Search Category', 'wpaundri' ),
			'all_items'         => __( 'All Categories', 'wpaundri' ),
			'parent_item'       => __( 'Parent Category', 'wpaundri' ),
			'parent_item_colon' => __( 'Parent Category:', 'wpaundri' ),
			'edit_item'         => __( 'Edit Category', 'wpaundri' ),
			'update_item'       => __( 'Update Category', 'wpaundri' ),
			'add_new_item'      => __( 'Add New Category', 'wpaundri' ),
			'new_item_name'     => __( 'New Category Name', 'wpaundri' ),
			'menu_name'         => __( 'Testimonials Category', 'wpaundri' ),
		);
		$args   = array(
			'hierarchical'       => true,
			'labels'             => $labels,
			'show_ui'            => true,
			'show_admin_column'  => true,
			'query_var'          => true,
			'public'             => true,
			'publicly_queryable' => true,
			'rewrite'            => array( 'slug' => 'testimonials_cat' ),
		);


		register_taxonomy( 'testimonials_cat', 'aundri_testimonials', $args );
		
		
		//Team Taxonomy Start
		$labels = array(
			'name'              => _x( 'Team Category', 'wpaundri' ),
			'singular_name'     => _x( 'Team Category', 'wpaundri' ),
			'search_items'      => __( 'Search Category', 'wpaundri' ),
			'all_items'         => __( 'All Categories', 'wpaundri' ),
			'parent_item'       => __( 'Parent Category', 'wpaundri' ),
			'parent_item_colon' => __( 'Parent Category:', 'wpaundri' ),
			'edit_item'         => __( 'Edit Category', 'wpaundri' ),
			'update_item'       => __( 'Update Category', 'wpaundri' ),
			'add_new_item'      => __( 'Add New Category', 'wpaundri' ),
			'new_item_name'     => __( 'New Category Name', 'wpaundri' ),
			'menu_name'         => __( 'Team Category', 'wpaundri' ),
		);
		$args   = array(
			'hierarchical'       => true,
			'labels'             => $labels,
			'show_ui'            => true,
			'show_admin_column'  => true,
			'query_var'          => true,
			'public'             => true,
			'publicly_queryable' => true,
			'rewrite'            => array( 'slug' => 'team_cat' ),
		);


		register_taxonomy( 'team_cat', 'aundri_team', $args );
		
		//Faqs Taxonomy Start
		$labels = array(
			'name'              => _x( 'Faqs Category', 'wpaundri' ),
			'singular_name'     => _x( 'Faq Category', 'wpaundri' ),
			'search_items'      => __( 'Search Category', 'wpaundri' ),
			'all_items'         => __( 'All Categories', 'wpaundri' ),
			'parent_item'       => __( 'Parent Category', 'wpaundri' ),
			'parent_item_colon' => __( 'Parent Category:', 'wpaundri' ),
			'edit_item'         => __( 'Edit Category', 'wpaundri' ),
			'update_item'       => __( 'Update Category', 'wpaundri' ),
			'add_new_item'      => __( 'Add New Category', 'wpaundri' ),
			'new_item_name'     => __( 'New Category Name', 'wpaundri' ),
			'menu_name'         => __( 'Faq Category', 'wpaundri' ),
		);
		$args   = array(
			'hierarchical'       => true,
			'labels'             => $labels,
			'show_ui'            => true,
			'show_admin_column'  => true,
			'query_var'          => true,
			'public'             => true,
			'publicly_queryable' => true,
			'rewrite'            => array( 'slug' => 'faqs_cat' ),
		);


		register_taxonomy( 'faqs_cat', 'aundri_faqs', $args );
	}
	
}

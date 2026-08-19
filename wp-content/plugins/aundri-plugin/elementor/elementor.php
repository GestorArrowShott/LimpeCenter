<?php

namespace AUNDRIPLUGIN\Element;


class Elementor {
	static $widgets = array(
		'theme_slider',	
		'about',	
		'service_img',
		'funfact',
		'video',
		'pricing',
		'cta',
		'chooseus_left',
		'chooseus_right',
		'gallery',
		'testimonial',
		'blog',
		'clients',
		'footer_top',
		'footer_widget1',
		'footer_widget2',
		'footer_widget3',
		'footer_widget4',
		'footer_bottom',
		'theme_slider2',
		'feature',
		'about_left2',
		'about_right2',
		'cta2',
		'service_img2',
		'solution_left',
		'solution_right',
		'team',
		'download',
		'contact_left',
		'contact_right',
		'about_left3',
		'about_right3',
		'process',
		'faq_left',
		'faq_right',
		'gallery2',
		'wi_menu',
		'wi_support',
		'wi_download',
		'service_details',
		'service_details2',
		'service_details3',
		'service_details4',
		'contact_left2',
		'contact_right2',
		'solution',
		'blog2',
		'appoinment',
		'coupons',
		'video3',
		'services_price',
		'project_details1',
		'project_details2',
		'project_details3',
		'team_details_left',
		'team_details_right',
		'team_details1',
		'team_details2',
		'team_details3',
		'pricing3',
		'h3_slider',
		'h3_about_left',
		'h3_about_right',
		'h3_service_img',
		'h3_chooseus',
		'h3_cta',
		'h3_working',
		'h3_pricing',
		'h3_testimonial',
		'h3_funfact',
		'h3_team',
		'h3_blog',
		'h4_slider',
		'h4_service_icone',
		'h4_about_left',
		'h4_about_right',
		'h4_chooseus',
		'h4_service_img',
		'h4_contact',
		'project_details_new1',
		'project_details_new2',
		'project_details_new3',
		'faq',
        'pricing_calculator',
         'team_new',
	);

	static function init() {
		add_action( 'elementor/init', array( __CLASS__, 'loader' ) );
		add_action( 'elementor/elements/categories_registered', array( __CLASS__, 'register_cats' ) );
	}

	static function loader() {

		foreach ( self::$widgets as $widget ) {

			$file = AUNDRIPLUGIN_PLUGIN_PATH . '/elementor/' . $widget . '.php';
			if ( file_exists( $file ) ) {
				require_once $file;
			}

			add_action( 'elementor/widgets/widgets_registered', array( __CLASS__, 'register' ) );
		}
	}

	static function register( $elemntor ) {
		foreach ( self::$widgets as $widget ) {
			$class = '\\AUNDRIPLUGIN\\Element\\' . ucwords( $widget );

			if ( class_exists( $class ) ) {
				$elemntor->register_widget_type( new $class );
			}
		}
	}

	static function register_cats( $elements_manager ) {

		$elements_manager->add_category(
			'aundri',
			[
				'title' => esc_html__( 'Aundri', 'aundri' ),
				'icon'  => 'fa fa-plug',
			]
		);
		$elements_manager->add_category(
			'templatepath',
			[
				'title' => esc_html__( 'Template Path', 'aundri' ),
				'icon'  => 'fa fa-plug',
			]
		);

	}
}

Elementor::init();
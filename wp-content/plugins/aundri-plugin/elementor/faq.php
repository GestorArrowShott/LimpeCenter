<?php

namespace AUNDRIPLUGIN\Element;

use Elementor\Controls_Manager;
use Elementor\Controls_Stack;
use Elementor\Group_Control_Typography;
use Elementor\Scheme_Typography;
use Elementor\Scheme_Color;
use Elementor\Group_Control_Border;
use Elementor\Repeater;
use Elementor\Widget_Base;
use Elementor\Utils;
use Elementor\Group_Control_Text_Shadow;
use Elementor\Plugin;

/**
 * Elementor button widget.
 * Elementor widget that displays a button with the ability to control every
 * aspect of the button design.
 *
 * @since 1.0.0
 */
class Faq extends Widget_Base {

	/**
	 * Get widget name.
	 * Retrieve button widget name.
	 *
	 * @since  1.0.0
	 * @access public
	 * @return string Widget name.
	 */
	public function get_name() {
		return 'aundri_faq';
	}

	/**
	 * Get widget title.
	 * Retrieve button widget title.
	 *
	 * @since  1.0.0
	 * @access public
	 * @return string Widget title.
	 */
	public function get_title() {
		return esc_html__( 'Faq', 'aundri' );
	}

	/**
	 * Get widget icon.
	 * Retrieve button widget icon.
	 *
	 * @since  1.0.0
	 * @access public
	 * @return string Widget icon.
	 */
	public function get_icon() {
		return 'fa fa-briefcase';
	}

	/**
	 * Get widget categories.
	 * Retrieve the list of categories the button widget belongs to.
	 * Used to determine where to display the widget in the editor.
	 *
	 * @since  2.0.0
	 * @access public
	 * @return array Widget categories.
	 */
	public function get_categories() {
		return [ 'aundri' ];
	}
	
	/**
	 * Register button widget controls.
	 * Adds different input fields to allow the user to change and customize the widget settings.
	 *
	 * @since  1.0.0
	 * @access protected
	 */
	protected function register_controls() {
		$this->start_controls_section(
			'faq',
			[
				'label' => esc_html__( 'Faq', 'aundri' ),
			]
		);
		$this->add_control(
			'sec_class',
			[
				'label'       => __( 'Section Class', 'rashid' ),
				'type'        => Controls_Manager::TEXTAREA,
				'dynamic'     => [
					'active' => true,
				],
				'placeholder' => __( 'Enter Section Class', 'rashid' ),
			]
		);

		$this->end_controls_section();
		
		// New Tab#1

		$this->start_controls_section(
					'content_section',
					[
						'label' => __( 'Faq Block One', 'rashid' ),
						'tab' => \Elementor\Controls_Manager::TAB_CONTENT,
					]
				);
				$this->add_control(
					'bttn',
					[
						'label'       => __( 'Button', 'rashid' ),
						'type'        => Controls_Manager::TEXT,
						'dynamic'     => [
							'active' => true,
						],
						'placeholder' => __( 'Enter your Button Title', 'rashid' ),
					]
				);
				$this->add_control(
					'subtitle',
					[
						'label'       => __( 'Sub Title', 'rashid' ),
						'type'        => Controls_Manager::TEXTAREA,
						'dynamic'     => [
							'active' => true,
						],
						'placeholder' => __( 'Enter your Sub title', 'rashid' ),
					]
				);
				$this->add_control(
					'title',
					[
						'label'       => __( 'Title', 'rashid' ),
						'type'        => Controls_Manager::TEXTAREA,
						'dynamic'     => [
							'active' => true,
						],
						'placeholder' => __( 'Enter your title', 'rashid' ),
					]
				);
				$this->add_control(
				  'repeat', 
					[
						'type' => Controls_Manager::REPEATER,
						'seperator' => 'before',
						'default' => 
							[
								['block_title' => esc_html__('Projects Completed', 'rashid')],
							],
						'fields' => 
							[
								[
									'name' => 'block_title',
									'label' => esc_html__('Title', 'rashid'),
									'type' => Controls_Manager::TEXTAREA,
									'default' => esc_html__('', 'rashid')
								],
								[
									'name' => 'block_text',
									'label' => esc_html__('Text', 'rashid'),
									'type' => Controls_Manager::TEXTAREA,
									'default' => esc_html__('', 'rashid')
								],
							],
						'title_field' => '{{block_title}}',
					 ]
			);
				
				
		$this->end_controls_section();
		
		// New Tab#1

		$this->start_controls_section(
					'content_section1',
					[
						'label' => __( 'Faq Block Two', 'rashid' ),
						'tab' => \Elementor\Controls_Manager::TAB_CONTENT,
					]
				);
				$this->add_control(
					'bttn1',
					[
						'label'       => __( 'Button', 'rashid' ),
						'type'        => Controls_Manager::TEXT,
						'dynamic'     => [
							'active' => true,
						],
						'placeholder' => __( 'Enter your Button Title', 'rashid' ),
					]
				);
				$this->add_control(
					'subtitle1',
					[
						'label'       => __( 'Sub Title', 'rashid' ),
						'type'        => Controls_Manager::TEXTAREA,
						'dynamic'     => [
							'active' => true,
						],
						'placeholder' => __( 'Enter your Sub title', 'rashid' ),
					]
				);
				$this->add_control(
					'title1',
					[
						'label'       => __( 'Title', 'rashid' ),
						'type'        => Controls_Manager::TEXTAREA,
						'dynamic'     => [
							'active' => true,
						],
						'placeholder' => __( 'Enter your title', 'rashid' ),
					]
				);
				$this->add_control(
				  'repeat1', 
					[
						'type' => Controls_Manager::REPEATER,
						'seperator' => 'before',
						'default' => 
							[
								['block_title' => esc_html__('Projects Completed', 'rashid')],
							],
						'fields' => 
							[
								[
									'name' => 'block_title',
									'label' => esc_html__('Title', 'rashid'),
									'type' => Controls_Manager::TEXTAREA,
									'default' => esc_html__('', 'rashid')
								],
								[
									'name' => 'block_text',
									'label' => esc_html__('Text', 'rashid'),
									'type' => Controls_Manager::TEXTAREA,
									'default' => esc_html__('', 'rashid')
								],
							],
						'title_field' => '{{block_title}}',
					 ]
			);
				
				
		$this->end_controls_section();
		
		// New Tab#1

		$this->start_controls_section(
					'content_section2',
					[
						'label' => __( 'Faq Block Three', 'rashid' ),
						'tab' => \Elementor\Controls_Manager::TAB_CONTENT,
					]
				);
				$this->add_control(
					'bttn2',
					[
						'label'       => __( 'Button', 'rashid' ),
						'type'        => Controls_Manager::TEXT,
						'dynamic'     => [
							'active' => true,
						],
						'placeholder' => __( 'Enter your Button Title', 'rashid' ),
					]
				);
				$this->add_control(
					'subtitle2',
					[
						'label'       => __( 'Sub Title', 'rashid' ),
						'type'        => Controls_Manager::TEXTAREA,
						'dynamic'     => [
							'active' => true,
						],
						'placeholder' => __( 'Enter your Sub title', 'rashid' ),
					]
				);
				$this->add_control(
					'title2',
					[
						'label'       => __( 'Title', 'rashid' ),
						'type'        => Controls_Manager::TEXTAREA,
						'dynamic'     => [
							'active' => true,
						],
						'placeholder' => __( 'Enter your title', 'rashid' ),
					]
				);
				$this->add_control(
				  'repeat2', 
					[
						'type' => Controls_Manager::REPEATER,
						'seperator' => 'before',
						'default' => 
							[
								['block_title' => esc_html__('Projects Completed', 'rashid')],
							],
						'fields' => 
							[
								[
									'name' => 'block_title',
									'label' => esc_html__('Title', 'rashid'),
									'type' => Controls_Manager::TEXTAREA,
									'default' => esc_html__('', 'rashid')
								],
								[
									'name' => 'block_text',
									'label' => esc_html__('Text', 'rashid'),
									'type' => Controls_Manager::TEXTAREA,
									'default' => esc_html__('', 'rashid')
								],
							],
						'title_field' => '{{block_title}}',
					 ]
			);
				
				
		$this->end_controls_section();
		
		// New Tab#3

		$this->start_controls_section(
					'content_section3',
					[
						'label' => __( 'Faq Block Four', 'rashid' ),
						'tab' => \Elementor\Controls_Manager::TAB_CONTENT,
					]
				);
				$this->add_control(
					'bttn3',
					[
						'label'       => __( 'Button', 'rashid' ),
						'type'        => Controls_Manager::TEXT,
						'dynamic'     => [
							'active' => true,
						],
						'placeholder' => __( 'Enter your Button Title', 'rashid' ),
					]
				);
				$this->add_control(
					'subtitle3',
					[
						'label'       => __( 'Sub Title', 'rashid' ),
						'type'        => Controls_Manager::TEXTAREA,
						'dynamic'     => [
							'active' => true,
						],
						'placeholder' => __( 'Enter your Sub title', 'rashid' ),
					]
				);
				$this->add_control(
					'title3',
					[
						'label'       => __( 'Title', 'rashid' ),
						'type'        => Controls_Manager::TEXTAREA,
						'dynamic'     => [
							'active' => true,
						],
						'placeholder' => __( 'Enter your title', 'rashid' ),
					]
				);
				$this->add_control(
				  'repeat3', 
					[
						'type' => Controls_Manager::REPEATER,
						'seperator' => 'before',
						'default' => 
							[
								['block_title' => esc_html__('Projects Completed', 'rashid')],
							],
						'fields' => 
							[
								[
									'name' => 'block_title',
									'label' => esc_html__('Title', 'rashid'),
									'type' => Controls_Manager::TEXTAREA,
									'default' => esc_html__('', 'rashid')
								],
								[
									'name' => 'block_text',
									'label' => esc_html__('Text', 'rashid'),
									'type' => Controls_Manager::TEXTAREA,
									'default' => esc_html__('', 'rashid')
								],
							],
						'title_field' => '{{block_title}}',
					 ]
			);
				
				
		$this->end_controls_section();
		
				// New Tab#3

		$this->start_controls_section(
					'content_section4',
					[
						'label' => __( 'Faq Block Five', 'rashid' ),
						'tab' => \Elementor\Controls_Manager::TAB_CONTENT,
					]
				);
				$this->add_control(
					'bttn4',
					[
						'label'       => __( 'Button', 'rashid' ),
						'type'        => Controls_Manager::TEXT,
						'dynamic'     => [
							'active' => true,
						],
						'placeholder' => __( 'Enter your Button Title', 'rashid' ),
					]
				);
				$this->add_control(
					'subtitle4',
					[
						'label'       => __( 'Sub Title', 'rashid' ),
						'type'        => Controls_Manager::TEXTAREA,
						'dynamic'     => [
							'active' => true,
						],
						'placeholder' => __( 'Enter your Sub title', 'rashid' ),
					]
				);
				$this->add_control(
					'title4',
					[
						'label'       => __( 'Title', 'rashid' ),
						'type'        => Controls_Manager::TEXTAREA,
						'dynamic'     => [
							'active' => true,
						],
						'placeholder' => __( 'Enter your title', 'rashid' ),
					]
				);
				$this->add_control(
				  'repeat4', 
					[
						'type' => Controls_Manager::REPEATER,
						'seperator' => 'before',
						'default' => 
							[
								['block_title' => esc_html__('Projects Completed', 'rashid')],
							],
						'fields' => 
							[
								[
									'name' => 'block_title',
									'label' => esc_html__('Title', 'rashid'),
									'type' => Controls_Manager::TEXTAREA,
									'default' => esc_html__('', 'rashid')
								],
								[
									'name' => 'block_text',
									'label' => esc_html__('Text', 'rashid'),
									'type' => Controls_Manager::TEXTAREA,
									'default' => esc_html__('', 'rashid')
								],
							],
						'title_field' => '{{block_title}}',
					 ]
			);
				
				
		$this->end_controls_section();
		
	
	}

	/**
	 * Render button widget output on the frontend.
	 * Written in PHP and used to generate the final HTML.
	 *
	 * @since  1.0.0
	 * @access protected
	 */
	protected function render() {
		$settings = $this->get_settings_for_display();
		$allowed_tags = wp_kses_allowed_html('post');
		?>

        <div class="faq__page <?php echo esc_attr($settings['sec_class']);?>">
            <div class="auto-container">
                <div class="tabs-box">
                    <div class="row">
                        <div class="col-lg-4">
                            <ul class="tab-btns">
                                <li class="tab-btn" data-tab="#cat-1"><?php echo $settings['bttn'];?><i class="fas fa-angle-right"></i></li>
                                <li class="tab-btn active-btn" data-tab="#cat-2"><?php echo $settings['bttn1'];?> <i class="fas fa-angle-right"></i></li>
                                <li class="tab-btn" data-tab="#cat-3"><?php echo $settings['bttn2'];?><i class="fas fa-angle-right"></i></li>
                                <li class="tab-btn" data-tab="#cat-4"><?php echo $settings['bttn3'];?><i class="fas fa-angle-right"></i></li>
                                <li class="tab-btn" data-tab="#cat-5"><?php echo $settings['bttn4'];?><i class="fas fa-angle-right"></i></li>
                            </ul>
                        </div>
                        <div class="col-lg-7 offset-lg-1">
                            <div class="tabs-content">
                                <div class="tab" id="cat-1">
									<?php if($settings['title']): ?>
                                    <div class="sec__title mb-40">
                                        <div class="sub__title"><?php echo $settings['subtitle'];?></div>
                                        <h2><?php echo $settings['title'];?></h2>
                                    </div>
                                    <h3><?php echo $settings['bttn'];?></h3>
									<?php endif; ?>
                                    <ul class="accordion-box">
										<?php foreach($settings['repeat'] as $key =>$item):?>
                                        <li class="accordion block <?php if($key == 1) echo 'active-block';?>">
                                            <div class="acc-btn <?php if($key == 1) echo 'active';?>"><div class="icon-outer"><span class="fal fa-plus"></span></div><?php echo wp_kses($item['block_title'], $allowed_tags);?></div>
                                            <div class="acc-content <?php if($key == 1) echo 'current';?>">
                                                <div class="content">
                                                    <div class="text"><?php echo wp_kses($item['block_text'], $allowed_tags);?>
                                                    </div>
                                                </div>
                                            </div>
                                        </li>
										<?php endforeach; ?>
                                    </ul>
                                </div>
                                <div class="tab active-tab" id="cat-2">
                                    <?php if($settings['title1']): ?>
                                    <div class="sec__title mb-40">
                                        <div class="sub__title"><?php echo $settings['subtitle1'];?></div>
                                        <h2><?php echo $settings['title1'];?></h2>
                                    </div>
                                    <h3><?php echo $settings['bttn1'];?></h3>
									<?php endif; ?>
                                    <ul class="accordion-box">
										<?php foreach($settings['repeat1'] as $key =>$item):?>
                                        <li class="accordion block <?php if($key == 1) echo 'active-block';?>">
                                            <div class="acc-btn <?php if($key == 1) echo 'active';?>"><div class="icon-outer"><span class="fal fa-plus"></span></div><?php echo wp_kses($item['block_title'], $allowed_tags);?></div>
                                            <div class="acc-content <?php if($key == 1) echo 'current';?>">
                                                <div class="content">
                                                    <div class="text"><?php echo wp_kses($item['block_text'], $allowed_tags);?>
                                                    </div>
                                                </div>
                                            </div>
                                        </li>
										<?php endforeach; ?>
                                    </ul>
                                </div>
                                <div class="tab" id="cat-3">
                                    <?php if($settings['title2']): ?>
                                    <div class="sec__title mb-40">
                                        <div class="sub__title"><?php echo $settings['subtitle2'];?></div>
                                        <h2><?php echo $settings['title2'];?></h2>
                                    </div>
                                    <h3><?php echo $settings['bttn2'];?></h3>
									<?php endif; ?>
                                    <ul class="accordion-box">
										<?php foreach($settings['repeat2'] as $key =>$item):?>
                                        <li class="accordion block <?php if($key == 1) echo 'active-block';?>">
                                            <div class="acc-btn <?php if($key == 1) echo 'active';?>"><div class="icon-outer"><span class="fal fa-plus"></span></div><?php echo wp_kses($item['block_title'], $allowed_tags);?></div>
                                            <div class="acc-content <?php if($key == 1) echo 'current';?>">
                                                <div class="content">
                                                    <div class="text"><?php echo wp_kses($item['block_text'], $allowed_tags);?>
                                                    </div>
                                                </div>
                                            </div>
                                        </li>
										<?php endforeach; ?>
                                    </ul>
                                </div>
                                <div class="tab" id="cat-4">
                                    <?php if($settings['title3']): ?>
                                    <div class="sec__title mb-40">
                                        <div class="sub__title"><?php echo $settings['subtitle3'];?></div>
                                        <h2><?php echo $settings['title3'];?></h2>
                                    </div>
                                    <h3><?php echo $settings['bttn3'];?></h3>
									<?php endif; ?>
                                    <ul class="accordion-box">
										<?php foreach($settings['repeat3'] as $key =>$item):?>
                                        <li class="accordion block <?php if($key == 1) echo 'active-block';?>">
                                            <div class="acc-btn <?php if($key == 1) echo 'active';?>"><div class="icon-outer"><span class="fal fa-plus"></span></div><?php echo wp_kses($item['block_title'], $allowed_tags);?></div>
                                            <div class="acc-content <?php if($key == 1) echo 'current';?>">
                                                <div class="content">
                                                    <div class="text"><?php echo wp_kses($item['block_text'], $allowed_tags);?>
                                                    </div>
                                                </div>
                                            </div>
                                        </li>
										<?php endforeach; ?>
                                    </ul>
                                </div>
                                <div class="tab" id="cat-5">
                                    <?php if($settings['title4']): ?>
                                    <div class="sec__title mb-40">
                                        <div class="sub__title"><?php echo $settings['subtitle4'];?></div>
                                        <h2><?php echo $settings['title4'];?></h2>
                                    </div>
                                    <h3><?php echo $settings['bttn4'];?></h3>
									<?php endif; ?>
                                    <ul class="accordion-box">
										<?php foreach($settings['repeat4'] as $key =>$item):?>
                                        <li class="accordion block <?php if($key == 1) echo 'active-block';?>">
                                            <div class="acc-btn <?php if($key == 1) echo 'active';?>"><div class="icon-outer"><span class="fal fa-plus"></span></div><?php echo wp_kses($item['block_title'], $allowed_tags);?></div>
                                            <div class="acc-content <?php if($key == 1) echo 'current';?>">
                                                <div class="content">
                                                    <div class="text"><?php echo wp_kses($item['block_text'], $allowed_tags);?>
                                                    </div>
                                                </div>
                                            </div>
                                        </li>
										<?php endforeach; ?>
                                    </ul>
                                </div>
                            </div>
                        </div>
                    </div>                
                </div>
            </div>
        </div>
            
		<?php 
	}

}
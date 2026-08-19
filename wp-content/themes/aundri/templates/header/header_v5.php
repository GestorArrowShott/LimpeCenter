<?php
$options = aundri_WSH()->option(); 
$allowed_html = wp_kses_allowed_html( 'post' );

//Logo Settings
$image_logo = $options->get( 'image_normal_logo' );
$logo_dimension = $options->get( 'normal_logo_dimension' );

$image_logo2 = $options->get( 'image_normal_logo2' );
$logo_dimension2 = $options->get( 'normal_logo_dimension2' );

$logo_type = '';
$logo_text = '';
$logo_typography = '';
?>

	<header class="main-header style-four <?php echo esc_attr($settings['sec_class']);?>">

		<!-- header-lower -->
		<div class="header-lower">
			<div class="auto-container">
				<div class="outer-box">
					<div class="logo-box">
						<figure class="logo">
							<?php echo aundri_logo( $logo_type, $image_logo, $logo_dimension, $logo_text, $logo_typography ); ?>
						</figure>
					</div>
					<div class="menu-area">
						<!--Mobile Navigation Toggler-->
						<div class="mobile-nav-toggler">
							<i class="icon-bar"></i>
							<i class="icon-bar"></i>
							<i class="icon-bar"></i>
						</div>
						<nav class="main-menu navbar-expand-md navbar-light">
							<div class="collapse navbar-collapse show clearfix" id="navbarSupportedContent">
								<ul class="navigation clearfix">
									<?php wp_nav_menu( array( 'theme_location' => 'main_menu', 'container_id' => 'navbar-collapse-1',
									'container_class'=>'navbar-collapse collapse navbar-right',
									'menu_class'=>'nav navbar-nav',
									'fallback_cb'=>false, 
									'items_wrap' => '%3$s', 
									'container'=>false,
									'depth'=>'3',
									'walker'=> new Bootstrap_walker()  
									) ); ?>
								</ul>
							</div>
						</nav>
					</div>
					<div class="menu-right-content">
						<div class="icon-box"><i class="icon-aundri-4"></i></div>
						<p><?php echo wp_kses( $options->get( 'phone_title_v5'), $allowed_html ); ?></p>
						<h6><a href="<?php echo wp_kses( $options->get( 'phone_link_v5'), $allowed_html ); ?>"><?php echo wp_kses( $options->get( 'phone_v5'), $allowed_html ); ?></a></h6>
					</div>
				</div>
			</div>
			<div class="side-menu sidemenu-nav-toggler"><i class="icon-aundri-18"></i></div>
		</div>

		<!--sticky Header-->
		<div class="sticky-header">
			<div class="auto-container">
				<div class="outer-box">
					<div class="logo-box">
						<figure class="logo">
						<?php echo aundri_logo( $logo_type, $image_logo, $logo_dimension, $logo_text, $logo_typography ); ?>
						</figure>
					</div>
					<div class="menu-area">
						<nav class="main-menu clearfix">
							<!--Keep This Empty / Menu will come through Javascript-->
						</nav>
					</div>
					<div class="menu-right-content">
						<div class="icon-box"><i class="icon-aundri-4"></i></div>
						<p><?php echo wp_kses( $options->get( 'phone_title_v5'), $allowed_html ); ?></p>
						<h6><a href="<?php echo wp_kses( $options->get( 'phone_link_v5'), $allowed_html ); ?>"><?php echo wp_kses( $options->get( 'phone_v5'), $allowed_html ); ?></a></h6>
					</div>
				</div>
			</div>
			<div class="side-menu sidemenu-nav-toggler"><i class="icon-aundri-18"></i></div>
		</div>
	</header>
	
	    <!-- Hidden Sidebar -->
        <section class="hidden-sidebar close-sidebar">
            <div class="wrapper-box">
                <div class="content-wrapper">
                    <div class="hidden-sidebar-close"><span class="far fa-window-close"></span></div>
                    <div class="text-widget">
                        <div class="logo">
						<?php echo aundri_logo( $logo_type, $image_logo, $logo_dimension, $logo_text, $logo_typography ); ?>
						</div>
                        <div class="text"><?php echo wp_kses( $options->get( 'welcome_v5'), $allowed_html ); ?></div>
                    </div>
                    <div class="contact-widget">
                        <div class="widget-title">
                            <h3><?php echo wp_kses( $options->get( 'phone_title_v5'), $allowed_html ); ?></h3>
                        </div>
                        <ul class="info-list clearfix">
                            <li><i class="flaticon-telephone"></i><a href="<?php echo wp_kses( $options->get( 'phone_link_v5'), $allowed_html ); ?>"><?php echo wp_kses( $options->get( 'phone_v5'), $allowed_html ); ?></a></li>
                            <li><i class="flaticon-email"></i><a href="<?php echo wp_kses( $options->get( 'email_link_v5'), $allowed_html ); ?>"><?php echo wp_kses( $options->get( 'email_v5'), $allowed_html ); ?></a></li>
                            <li><i class="flaticon-pin"></i><?php echo wp_kses( $options->get( 'address_v5'), $allowed_html ); ?></li>
                        </ul>
                    </div>            
                    <div class="copyright-text">Copyright © 2021 <a href="#"> Aundri</a> All Rights Reserved.</div>
                </div>
            </div>
        </section>
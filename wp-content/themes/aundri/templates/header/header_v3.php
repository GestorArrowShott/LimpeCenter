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

<div class="boxed_wrapper">
	
	<?php if( $options->get( 'theme_preloader' ) ):?>
    <div class="preloader"></div>
    <?php endif; ?>
    
        <!-- main header -->
        <header class="main-header">
            <?php if( $options->get( 'top_header_show_v1' ) ):?>
            <!-- header-top -->
            <div class="header-top">
                <div class="auto-container">
                    <div class="top-inner clearfix">
                        <ul class="info pull-left">
                            <li><i class="flaticon-email"></i><a href="#"><?php echo wp_kses( $options->get( 'email_v1'), $allowed_html ); ?></a></li>
                            <li><i class="flaticon-clock"></i><?php echo wp_kses( $options->get( 'time_title_v1'), $allowed_html ); ?></li>
                        </ul>
                        <div class="right-column pull-right clearfix">
						<?php echo wp_kses( $options->get( 'social_profile'), $allowed_html ); ?>
                            <div class="btn-box"><a href="<?php echo esc_attr( $options->get( 'button_link_v1' ), $allowed_html ); ?>" class="theme-btn style-one"><?php echo esc_attr( $options->get( 'button_v1' ), $allowed_html ); ?></a></div>
                        </div>
                    </div>
                </div>
            </div>
			<?php endif; ?>
            <!-- header-lower -->
            <div class="header-lower">
                <div class="auto-container">
                    <div class="outer-box clearfix">
                        <div class="logo-box pull-left">
                            <figure class="logo"><?php echo aundri_logo( $logo_type, $image_logo, $logo_dimension, $logo_text, $logo_typography ); ?></figure>
                        </div>
                        <div class="menu-area pull-right">
                            <!--Mobile Navigation Toggler-->
                            <div class="mobile-nav-toggler">
                                <i class="icon-bar"></i>
                                <i class="icon-bar"></i>
                                <i class="icon-bar"></i>
                            </div>
                            <nav class="main-menu navbar-expand-md navbar-light">
                                <div class="collapse navbar-collapse show clearfix" id="navbarSupportedContent">
                                    <ul class="navigation clearfix">
                                        <?php wp_nav_menu( array( 'theme_location' => 'onepage_menu', 'container_id' => 'navbar-collapse-1',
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
                            <div class="menu-right-content">
                                <div class="icon-box"><i class="flaticon-mobile-app"></i></div>
                                <h6><a href="#"><?php echo wp_kses( $options->get( 'phone_v1'), $allowed_html ); ?></a></h6>
                                <p><?php echo wp_kses( $options->get( 'phone_title_v1'), $allowed_html ); ?></p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!--sticky Header-->
            <div class="sticky-header">
                <div class="auto-container">
                    <div class="outer-box clearfix">
                        <div class="info-box pull-left clearfix">
                            <div class="logo-box">
                                <figure class="logo"><?php echo aundri_logo( $logo_type, $image_logo, $logo_dimension, $logo_text, $logo_typography ); ?></figure>
                            </div>
                        </div>
                        <div class="menu-area pull-right">
                            <nav class="main-menu clearfix">
                                <!--Keep This Empty / Menu will come through Javascript-->
                            </nav>
                            <div class="menu-right-content">
                                <div class="icon-box"><i class="flaticon-mobile-app"></i></div>
                                <h6><a href="#"><?php echo wp_kses( $options->get( 'phone_v1'), $allowed_html ); ?></a></h6>
                                <p><?php echo wp_kses( $options->get( 'phone_title_v1'), $allowed_html ); ?></p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </header>
        <!-- main-header end -->
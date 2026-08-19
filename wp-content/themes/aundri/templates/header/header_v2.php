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
        <header class="main-header style-two">
			<?php if( $options->get( 'top_header_show_v2' ) ):?>
            <!-- header-upper -->
            <div class="header-upper">
                <div class="auto-container">
                    <div class="upper-inner clearfix">
                        <div class="logo-box pull-left clearfix">
                            <figure class="logo"><?php echo aundri_logo( $logo_type, $image_logo2, $logo_dimension, $logo_text, $logo_typography ); ?></figure>
                            <div class="btn-box"><a href="<?php echo wp_kses( $options->get( 'quote_link_v2'), $allowed_html ); ?>" class="theme-btn style-one"><?php echo wp_kses( $options->get( 'quote_v2'), $allowed_html ); ?></a></div>
                        </div>
                        <ul class="upper-info pull-right clearfix">
                            <li>
                                <i class="flaticon-email"></i>
                                <p><?php echo wp_kses( $options->get( 'email_title_v2'), $allowed_html ); ?></p>
                                <h6><a href="#"><?php echo wp_kses( $options->get( 'email_v2'), $allowed_html ); ?></a></h6>
                            </li>
                            <li>
                                <i class="flaticon-clock"></i>
                                <p><?php echo wp_kses( $options->get( 'time_title_v2'), $allowed_html ); ?></p>
                                <h6>
								<?php echo wp_kses( $options->get( 'open_time_v2'), $allowed_html ); ?>
								<?php echo wp_kses( $options->get( 'close_time_v2'), $allowed_html ); ?>
								</h6>
                            </li>
                            <li>
                                <i class="flaticon-telephone"></i>
                                <p><?php echo wp_kses( $options->get( 'phone_title_v2'), $allowed_html ); ?></p>
                                <h6><a href="#"><?php echo wp_kses( $options->get( 'phone_v2'), $allowed_html ); ?></a></h6>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
			<?php endif; ?>
            <!-- header-lower -->
            <div class="header-lower">
                <div class="auto-container">
                    <div class="outer-box clearfix">
                        <div class="menu-area pull-left">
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
				<?php echo wp_kses( $options->get( 'social_profile'), $allowed_html ); ?>
                    </div>
                </div>
            </div>

            <!--sticky Header-->
            <div class="sticky-header">
                <div class="auto-container">
                    <div class="outer-box clearfix">
                        <div class="menu-area pull-left">
                            <nav class="main-menu clearfix">
                                <!--Keep This Empty / Menu will come through Javascript-->
                            </nav>
                        </div>
                      <?php echo wp_kses( $options->get( 'social_profile'), $allowed_html ); ?>
                    </div>
                </div>
            </div>
        </header>
        <!-- main-header end -->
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

<!-- main header -->
<header class="main-header style-three">
	<?php if( $options->get( 'top_header_show_v4' ) ):?>
	<!-- header-top -->
	<div class="header-top">
		<div class="auto-container">
			<div class="top-inner clearfix">
				<div class="right-column pull-left clearfix">
					<div class="hint pull-left"><?php echo wp_kses( $options->get( 'socialtitle_v4'), $allowed_html ); ?></div>
					
				<?php echo wp_kses( $options->get( 'social_profile'), $allowed_html ); ?>
				</div>
				<ul class="info pull-right">
					<li><div class="search-toggler"><span class="icon-aundri-1"></span></div></li>
					<li><i class="icon-aundri-2"></i><?php echo wp_kses( $options->get( 'address_title_v4'), $allowed_html ); ?></li>
					<li><i class="icon-aundri-3"></i><a href="<?php echo wp_kses( $options->get( 'email_link_v4'), $allowed_html ); ?>"><?php echo wp_kses( $options->get( 'email_v4'), $allowed_html ); ?></a></li>
				</ul>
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
					<div class="menu-right-content">
						<div class="icon-box"><i class="icon-aundri-4"></i></div>
						<p><?php echo wp_kses( $options->get( 'phone_title_v4'), $allowed_html ); ?></p>
						<h6><a href="<?php echo wp_kses( $options->get( 'phone_link_v4'), $allowed_html ); ?>"><?php echo wp_kses( $options->get( 'phone_v4'), $allowed_html ); ?></a></h6>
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
						<div class="icon-box"><i class="icon-aundri-4"></i></div>
						<p><?php echo wp_kses( $options->get( 'phone_title_v4'), $allowed_html ); ?></p>
						<h6><a href="<?php echo wp_kses( $options->get( 'phone_link_v4'), $allowed_html ); ?>"><?php echo wp_kses( $options->get( 'phone_v4'), $allowed_html ); ?></a></h6>
					</div>
				</div>
			</div>
		</div>
	</div>
</header>
<!-- main-header end -->
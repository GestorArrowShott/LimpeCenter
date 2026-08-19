<?php
/**
 * The header for our theme
 * This is the template that displays all of the <head> section and everything up until <div id="content">
 *
 * @package AUNDRI
 * @since   1.0
 * @version 1.0
 */
$options = aundri_WSH()->option();
$allowed_html = wp_kses_allowed_html( 'post' );
$icon_href = $options->get( 'image_favicon' ); 

//Logo Settings
$image_logo = $options->get( 'image_normal_logo2' );
$logo_dimension = $options->get( 'normal_logo_dimension' );


$logo_type = '';
$logo_text = '';
$logo_typography = '';
?>
<!DOCTYPE html>
<html <?php language_attributes(); ?> class="no-js no-svg">
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<?php if ( ! function_exists( 'has_site_icon' ) || ! has_site_icon() ): ?>
		<?php if( $icon_href ):?>
        <link rel="shortcut icon" href="<?php echo esc_url($icon_href['url']); ?>" type="image/x-icon">
		<link rel="icon" href="<?php echo esc_url($icon_href['url']); ?>" type="image/x-icon">
		<?php endif; ?>
	<?php endif; ?>
	<!-- responsive meta -->
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<!-- For IE -->
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <?php wp_head(); ?>
</head>


<body <?php body_class(); ?>> 

<?php
if ( ! function_exists( 'wp_body_open' ) ) {
		function wp_body_open() {
			do_action( 'wp_body_open' );
		}
}?>
	
<?php if( $options->get( 'theme_preloader' ) ):?>
    <div class="preloader"></div>
<?php endif; ?>
	
<main class="boxed_wrapper <?php if($options->get( 'theme_rtl' ) ): echo esc_attr_e( 'rtl', 'aundri' ); endif;?>">	
	
		<!--Search Popup-->
        <div id="search-popup" class="search-popup">
            <div class="close-search theme-btn"><span class="fal fa-times"></span></div>
            <div class="popup-inner">
                <div class="overlay-layer"></div>
                <div class="search-form">
                    <form method="post" action="<?php echo esc_url( home_url( '/' ) ); ?>">
                        <div class="form-group">
                            <fieldset>
                                <input type="search" class="form-control" name="search-input" value="" placeholder="<?php echo esc_attr__( 'Search Here', 'aundri' ); ?>" required >
                                <input type="submit" value="Search Now!" class="theme-btn">
                            </fieldset>
                        </div>
                    </form>
                </div>
            </div>
        </div>

		<!-- Mobile Menu  -->
        <div class="mobile-menu">
            <div class="menu-backdrop"></div>
            <div class="close-btn"><i class="fas fa-times"></i></div>
            
            <nav class="menu-box">
                <div class="nav-logo"><?php echo aundri_logo( $logo_type, $image_logo, $logo_dimension, $logo_text, $logo_typography ); ?></div>
                <div class="menu-outer"><!--Here Menu Will Come Automatically Via Javascript / Same Menu as in Header--></div>
                <div class="contact-info">
                    <ul>
                        <li><?php echo wp_kses( $options->get( 'time_title_v1'), $allowed_html ); ?></li>
                        <li><a href="#"><?php echo wp_kses( $options->get( 'phone_v1'), $allowed_html ); ?></a></li>
                        <li><a href="#"><?php echo wp_kses( $options->get( 'email_v1'), $allowed_html ); ?></a></li>
                    </ul>
                </div>
               
					<?php
							$icons = $options->get( 'header_social_v1' );
							if ( ! empty( $icons ) ) :
							?>
				 <div class="social-links">
                             <ul class="clearfix">
								<?php
								foreach ( $icons as $h_icon ) :
								$header_social_icons = json_decode( urldecode( aundri_set( $h_icon, 'data' ) ) );
								if ( aundri_set( $header_social_icons, 'enable' ) == '' ) {
									continue;
								}
								$icon_class = explode( '-', aundri_set( $header_social_icons, 'icon' ) );
								?>
                                <li><a href="<?php echo esc_url(aundri_set( $header_social_icons, 'url' )); ?>"><i class="fab <?php echo esc_attr( aundri_set( $header_social_icons, 'icon' ) ); ?>"></i></a></li>
								<?php endforeach; ?>
                            </ul>
					                 </div>
							<?php endif; ?>
            </nav>
        </div><!-- End Mobile Menu -->
    
<?php do_action( 'aundri_main_header' ); ?>	
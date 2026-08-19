<?php
/**
 * Footer Template  File
 *
 * @package AUNDRI
 * @author  Tona Theme
 * @version 1.0
 */

$options = aundri_WSH()->option();

$footer_shape_1    = $options->get( 'footer_shape_one' );
$footer_shape_1    = aundri_set( $footer_shape_1, 'url', AUNDRI_URI . 'assets/images/shape/footer-shape-1.png' );

$footer_shape_2    = $options->get( 'footer_shape_two' );
$footer_shape_2    = aundri_set( $footer_shape_2, 'url', AUNDRI_URI . 'assets/images/shape/footer-shape-2.png' );

$allowed_html = wp_kses_allowed_html( 'post' );
?>

    

<section class="main-footer de_footer">
            <div class="pattern-layer" style="background-image: url(<?php echo esc_url($footer_shape_1);?>);"></div>
            <div class="image-layer" style="background-image: url(<?php echo esc_url($footer_shape_2);?>);"></div>
            <div class="auto-container">
				    <?php if ( is_active_sidebar( 'footer-sidebar' ) ) { ?>
                <div class="widget-section">
                    <div class="row clearfix">       
                    <?php dynamic_sidebar( 'footer-sidebar' ); ?>
    
                    </div>
                </div>
				     <?php } ?> 
            </div>
            <div class="footer-bottom centred">
                <div class="auto-container">
                    <div class="copyright"><?php echo wp_kses( $options->get( 'copyright_text', '&copy; Copyright 2021 by <a href="#">aundri</a>' ), $allowed_html ); ?></div>
                </div>
            </div>
        </section>



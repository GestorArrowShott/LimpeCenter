<?php
/**
 * 404 page file
 *
 * @package    WordPress
 * @subpackage Aundri
 * @author     Tona Theme <admin@tonatheme.com>
 * @version    1.0
 */


$allowed_html = wp_kses_allowed_html( 'post' );
?>
<?php get_header();
$data = \AUNDRI\Includes\Classes\Common::instance()->data( '404' )->get();
do_action( 'aundri_banner', $data );
$options = aundri_WSH()->option();


$title = $options->get( 'error_text_one' );
$page_heading = $options->get( 'error_text_two' );

if ( class_exists( '\Elementor\Plugin' ) AND $data->get( 'tpl-type' ) == 'e' AND $data->get( 'tpl-elementor' ) ) {
	echo Elementor\Plugin::instance()->frontend->get_builder_content_for_display( $data->get( 'tpl-elementor' ) );
} else {
	?>

    <!--End Error Page Area-->
  <section class="error-section centred">
            <div class="auto-container">
                <div class="inner-box">
					
                    <h1><?php if( $title ) echo wp_kses( $title, true ); else esc_html_e( '404', 'aundri' ); ?></h1>
					
                    <h2><?php if( $page_heading ) echo wp_kses( $page_heading, true ); else esc_html_e( 'Something Wrong!', 'aundri' ); ?></h2>
					
										
<a href="<?php echo( home_url( '/' ) ); ?>" class="theme-btn style-one"><?php  esc_html_e( 'Back To Home', 'aundri' ); ?>
</a>
                </div>
            </div>
        </section>
    
<?php
}
get_footer(); ?>

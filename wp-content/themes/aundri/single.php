<?php
/**
 * Blog Post Main File.
 *
 * @package AUNDRI
 * @author  Tona Theme
 * @version 1.0
 */

get_header();
$data    = \AUNDRI\Includes\Classes\Common::instance()->data( 'single' )->get();
$layout = $data->get( 'layout' );
$sidebar = $data->get( 'sidebar' );
if (is_active_sidebar( $sidebar )) {$layout = 'right';} else{$layout = 'full';}
$class = ( !$layout || $layout == 'full' ) ? 'col-xs-12 col-sm-12 col-md-12' : 'col-xl-8 col-lg-7 col-xs-12 col-sm-12';
$options = aundri_WSH()->option();

if ( class_exists( '\Elementor\Plugin' ) && $data->get( 'tpl-type' ) == 'e') {
	
	while(have_posts()) {
	   the_post();
	   the_content();
    }

} else {
	?>

<section class="page-title" style="background-image: url(<?php echo esc_url( $data->get( 'banner' ) ); ?>);">
		<div class="auto-container">
			<div class="content-box">
				<div class="title">
					<h1><?php echo wp_kses( $data->get( 'title' ), true ); ?></h1>
				</div>
				<ul class="bread-crumb clearfix">
					<?php echo aundri_the_breadcrumb(); ?>
				</ul>
			</div>
		</div>
	</section>

        <section class="sidebar-page-container mrsingle">
            <div class="auto-container">
                <div class="row clearfix">
        	<?php
				if ( $data->get( 'layout' ) == 'left' ) {
					do_action( 'aundri_sidebar', $data );
				}
			?>
           
	
		<div class="content-side <?php echo esc_attr( $class ); ?>">
            
				<?php while ( have_posts() ) : the_post(); ?>
				
           <?php aundri_template_load( 'templates/blog-single/single-content.php', compact( 'options', 'data' ) ); ?>
				
				<?php endwhile; ?>
           
            </div>
        	<?php
				if ( $data->get( 'layout' ) == 'right' ) {
					do_action( 'aundri_sidebar', $data );
				}
			?>
        </div>
    </div>
</section> 
<!--End blog area--> 

<?php
}
get_footer();
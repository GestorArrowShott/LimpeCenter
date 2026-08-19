<?php
/**
 * Blog Main File.
 *
 * @package AUNDRI
 * @author  Tona Theme
 * @version 1.0
 */

get_header();
global $wp_query;
$data  = \AUNDRI\Includes\Classes\Common::instance()->data( 'author' )->get();
$layout = $data->get( 'layout' );
$sidebar = $data->get( 'sidebar' );
$layout = ( $layout ) ? $layout : 'right';
$sidebar = ( $sidebar ) ? $sidebar : 'default-sidebar';
if (is_active_sidebar( $sidebar )) {$layout = 'right';} else{$layout = 'full';}
$class = ( !$layout || $layout == 'full' ) ? 'col-xs-12 col-sm-12 col-md-12' : 'col-xl-8 col-lg-7 col-xs-12 col-sm-12';
if ( class_exists( '\Elementor\Plugin' ) AND $data->get( 'tpl-type' ) == 'e' AND $data->get( 'tpl-elementor' ) ) {
	echo Elementor\Plugin::instance()->frontend->get_builder_content_for_display( $data->get( 'tpl-elementor' ) );
} else {
?>
	
    <?php if ( class_exists( '\Elementor\Plugin' )):?>
		<?php do_action( 'aundri_banner', $data );?>
    <?php else:?>
    <!--Start breadcrumb area-->     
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
    <!--End breadcrumb area-->
    <?php endif;?>
    
    <!--Start blog area-->
        <section class="sidebar-page-container mrindex">
            <div class="auto-container">
                <div class="row clearfix">
                
                <!--Sidebar Start-->
                <?php
				if ( $data->get( 'layout' ) == 'left' ) {
					do_action( 'aundri_sidebar', $data );
				}
				?>
                
                <div class="content-side <?php echo esc_attr( $class ); ?>">
                    
                    <div class="blog-standard-content">
                    
                        <?php
                            while ( have_posts() ) :
                                the_post();
                                aundri_template_load( 'templates/blog/blog.php', compact( 'data' ) );
                            endwhile;
                            wp_reset_postdata();
                        ?>
                        
                    </div>
                    
                    <!--Pagination-->
                    <div class="pagination-wrapper text-center">
                        <?php aundri_the_pagination( $wp_query->max_num_pages );?>
                    </div>
                    
                </div>
                
                <!--Sidebar Start-->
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

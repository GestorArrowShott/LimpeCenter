<?php
/**
 * Tag Main File.
 *
 * @package AUNDRI
 * @author  ThemeKalia
 * @version 1.0
 */

get_header();
global $wp_query;
$data  = \AUNDRI\Includes\Classes\Common::instance()->data( 'search' )->get();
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
 <?php if( have_posts() ) : ?>   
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
<?php else : ?>  
<section class="search_area_df">
<div class="container">		 
		<div class="row clearfix">			
			<div class="col-md-4 col-sm-12 col-xs-12">
				<div class="searcg_img">
				  <img src="<?php echo esc_url(get_template_directory_uri().'/assets/images/search.jpg');?>" alt="<?php esc_attr_e('Image', 'aundri');?>">
				</div>
			</div>
			<div class="col-md-8 col-sm-12 col-xs-12">
			<div class="search_tx_box">
		<!-- search Title -->	

				<h1 class="search_title">
				<?php esc_html_e( 'Oops! Search not Found', 'aundri' ); ?>
				</h1>
				<?php echo get_search_form(); ?>			
			<div class="error_btn1 btn-box wow fadeInUp animated" data-wow-delay="300ms">
				<a href="<?php echo esc_url(home_url('/')); ?>" class="btn-one"><i class="fas fa-feather"></i>
				<?php esc_html_e( 'Back To Home', 'aundri' ); ?>
				</a>
			</div>		
			</div>
			</div>
	</div>
</div>
</section>
<?php endif; ?>
<?php
}
get_footer();


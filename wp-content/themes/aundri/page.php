<?php
/**
 * Default Template Main File.
 *
 * @package AUNDRI
 * @author  ThemeKalia
 * @version 1.0
 */

get_header();
$data  = \AUNDRI\Includes\Classes\Common::instance()->data( 'single' )->get();
$layout = $data->get( 'layout' );
$sidebar = $data->get( 'sidebar' );
if (is_active_sidebar( $sidebar )) {$layout = 'right';} else{$layout = 'full';}
$class = ( !$layout || $layout == 'full' ) ? 'col-xs-12 col-sm-12 col-md-12' : 'col-xl-8 col-lg-7 col-xs-12 col-sm-12';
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
 <section class="sidebar-page-container mrsingle">
	 
            <div class="auto-container">
                <div class="row clearfix">
		
        	<?php
				if ( $data->get( 'layout' ) == 'left' ) {
					do_action( 'aundri_sidebar', $data );
				}
            ?>
            <div class="wp-style content-side <?php echo esc_attr( $class ); ?>">                
                    
					<?php while ( have_posts() ): the_post(); ?>
                    <div class="text clearfix">     
				<?php the_content(); ?>
				 </div>
				
                    <?php endwhile; ?>
                    
                    <div class="clearfix"></div>
                    <?php
                    $defaults = array(
                        'before' => '<div class="paginate-links">' . esc_html__( 'Pages:', 'aundri' ),
                        'after'  => '</div>',
    
                    );
                    wp_link_pages( $defaults );
                    ?>
                    <?php comments_template() ?>
                         
            </div>
            
			<?php
				if ( $layout == 'right' ) {
					$data->set('sidebar', 'default-sidebar');
					do_action( 'aundri_sidebar', $data );
				}
            ?>
        
        </div>
	</div>
</section><!-- blog section with pagination -->
<?php get_footer(); ?>

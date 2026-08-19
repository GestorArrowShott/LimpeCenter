<?php
/**
 * Single Post Content Template
 *
 * @package    WordPress
 * @subpackage AUNDRI
 * @author     Tona Theme
 * @version    1.0
 */
?>
<?php global $wp_query;

$options = aundri_WSH()->option();
$allowed_html = wp_kses_allowed_html();


$page_id = ( $wp_query->is_posts_page ) ? $wp_query->queried_object->ID : get_the_ID();

$gallery = get_post_meta( $page_id, 'aundri_gallery_images', true );

$video = get_post_meta( $page_id, 'aundri_video_url', true );


$audio_type = get_post_meta( $page_id, 'aundri_audio_type', true );

?>


  <div class="blog-details-content">
                            <div class="news-block-one">
                                <div class="inner-box"><?php if ( has_post_thumbnail() ) : ?>	
                                    <figure class="image-box"><?php the_post_thumbnail(); ?></figure><?php endif; ?>	
                                    <div class="lower-content">
										<?php if($options->get('single_post_date' ) ): ?>
                                         <span class="post-date"><a href="<?php echo get_day_link( get_the_time( 'Y' ), get_the_time( 'm' ), get_the_time( 'd' ) ); ?>"><?php echo get_the_date(); ?></a></span>
<?php endif; ?>	
										   <ul class="post-info">
						<?php if($options->get('single_post_author' ) ): ?>								   
                <li><i class="far fa-user"></i><a href="<?php echo esc_url(get_author_posts_url( get_the_author_meta('ID') )); ?>"><?php the_author(); ?></a></li><?php endif; ?>	
               	<?php if($options->get('single_post_comments' ) ): ?>
											   <li><i class="far fa-comment"></i><a href="<?php echo esc_url(get_permalink(get_the_id()).'#comments'); ?>"><?php comments_number( wp_kses(__('0 Comments' , 'aundri'), true), wp_kses(__('1 Comment' , 'aundri'), true), wp_kses(__('% Comments' , 'aundri'), true)); ?></a></li><?php endif; ?>	
            </ul>
										
          <div class="text">
			  <h2><?php the_title(); ?></h2>
			<?php the_content(); ?>
			<div class="clearfix"></div>
		<?php wp_link_pages(array('before'=>'<div class="paginate_links">'.esc_html__('Pages: ', 'aundri'), 'after' => '</div>', 'link_before'=>'', 'link_after'=>'')); ?>
		</div>
                                        
							

	<div class="post-share-option clearfix">                                            
		<?php if($options->get('single_post_tag' ) ): ?>
		<div class="tags pull-left">
			<span class="icon sl-icon-tag"></span>
			<?php the_tags(' ', '<span class="commax">,</span>  ', ''); ?>
		</div>
		<?php endif; ?>
		<?php if ( $options->get( 'single_social_share' ) && $options->get( 'single_post_share' ) ) : ?>			
		<ul class="social-links pull-right clearfix">
				<?php foreach ( $options->get( 'single_social_share' ) as $k => $v ) {
			if ( $v == '' ) {
				continue;
			} ?>
				<?php do_action('aundri_social_share_output', $k ); ?>
				<?php } ?>
		</ul>
		<?php endif; ?>
	 </div>										
										
</div>
</div>
</div>
                            
<?php if($options->get('single_post_author_box' ) ): ?>
    <?php aundri_template_load( 'templates/blog-single/author_box.php', compact( 'options', 'data' ) ); ?>	   
<?php endif; ?>	  
	  
	<?php comments_template(); ?> 	
	  
  </div>



<?php
$options = aundri_WSH()->option();
$allowed_html = wp_kses_allowed_html();
/**
 * Blog Content Template
 *
 * @package    WordPress
 * @subpackage AUNDRI
 * @author     Tona Theme
 * @version    1.0
 */

if ( class_exists( 'Aundri_Resizer' ) ) {
	$img_obj = new Aundri_Resizer();
} else {
	$img_obj = array();
}
$allowed_tags = wp_kses_allowed_html('post');
global $post;
?>
<div <?php post_class(); ?>>


	
  <div class="news-block-one">
	  <div class="inner-box">
			<?php if ( has_post_thumbnail() ) : ?>  
		  <figure class="image-box"><a href="<?php echo esc_url( the_permalink( get_the_id() ) );?>"><?php the_post_thumbnail(); ?></a></figure>
		  	<?php endif; ?>	
		  <div class="lower-content">
			  <?php if($options->get('blog_post_date' ) ): ?>	
			  <span class="post-date"><a href="<?php echo get_day_link( get_the_time( 'Y' ), get_the_time( 'm' ), get_the_time( 'd' ) ); ?>"><?php echo get_the_date(); ?></a></span>
			  <?php endif; ?>
			  <h2><a href="<?php echo esc_url( the_permalink( get_the_id() ) );?>"><?php the_title(); ?></a></h2>
			  <?php the_excerpt(); ?>
			 
			     <ul class="post-info">
				
			<?php if($options->get('blog_post_author' ) ): ?>
                <li><i class="far fa-user"></i><a href="<?php echo esc_url(get_author_posts_url( get_the_author_meta('ID') )); ?>"><?php the_author(); ?></a></li>
			<?php endif; ?>
					 <?php if($options->get('blog_post_comments' ) ): ?>			 
                <li><i class="far fa-comment"></i><a href="<?php echo esc_url(get_permalink(get_the_id()).'#comments'); ?>"><?php comments_number( wp_kses(__('0 Comments' , 'aundri'), true), wp_kses(__('1 Comment' , 'aundri'), true), wp_kses(__('% Comments' , 'aundri'), true)); ?></a></li>
			<?php endif; ?>		 
					 
            </ul>
				<?php if($options->get('blog_post_readmore' ) ): ?>
			  <div class="link"><a href="<?php echo esc_url( the_permalink( get_the_id() ) );?>"><i class="fas fa-angle-right"></i></a></div>
			  <?php endif; ?>	
		  </div>
	  </div>
	</div>

    
</div>
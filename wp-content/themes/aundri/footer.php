<?php
/**
 * Footer Main File.
 *
 * @package AUNDRI
 * @author  Tona Theme
 * @version 1.0
 */
global $wp_query;
$page_id = ( $wp_query->is_posts_page ) ? $wp_query->queried_object->ID : get_the_ID();
$options = aundri_WSH()->option(); 
$allowed_html = wp_kses_allowed_html( 'post' );
?>

<div class="clearfix"></div>

	<?php aundri_template_load( 'templates/footer/footer.php', compact( 'page_id' ) );?>

 <?php if( $options->get( 'to_top' ) ):?>
<button class="scroll-top scroll-to-target" data-target="html">
    <span class="fa fa-angle-up"></span>
</button>
<?php endif; ?>


</main>

<?php wp_footer(); ?>
</body>
</html>

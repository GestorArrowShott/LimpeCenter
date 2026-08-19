<?php
/**
 * Search Form template
 *
 * @package AUNDRI
 * @author Tona Theme
 * @version 1.0
 */
if ( ! defined( 'ABSPATH' ) ) {
	die( 'Restricted' );
}
?>

<!--Start single sidebar-->
<div class="wow fadeInUp animated" data-wow-delay="0.1s" data-wow-duration="1200ms">
    <div class="sidebar-search-box">
        <form class="search-form" action="<?php echo esc_url( home_url( '/' ) ); ?>" method="get">
            <input type="text" name="s" value="<?php echo get_search_query(); ?>" placeholder="<?php echo esc_attr__( 'Search....', 'aundri' ); ?>" required="">
            <button type="submit"><i class="fa fa-search" aria-hidden="true"></i></button>
        </form>
    </div>
</div>
<!--End single sidebar-->
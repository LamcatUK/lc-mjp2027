<?php
/**
 * 404 template.
 *
 * @package lc-mjp2027
 */

get_header();
?>

<div class="container">
	<h1><?php esc_html_e( 'Page not found', 'lc-mjp2027' ); ?></h1>
	<p><?php esc_html_e( "The page you're looking for doesn't exist.", 'lc-mjp2027' ); ?></p>
</div>

<?php
get_footer();

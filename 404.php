<?php
/**
 * 404 template.
 *
 * @package lc-mjp2027
 */

get_header();
?>
<div class="container page-404">
	<h1>Page not found</h1>
	<p>Sorry, we couldn’t find that page.</p>
	<p><a class="btn" href="<?php echo esc_url( home_url( '/' ) ); ?>">Back to the home page</a></p>
</div>
<?php
get_footer();

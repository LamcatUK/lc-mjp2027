<?php
/**
 * Page template. Pages are built from blocks, which bring their own
 * containers, so nothing is wrapped here.
 *
 * @package lc-mjp2027
 */

get_header();

while ( have_posts() ) {
	the_post();
	the_content();
}

get_footer();

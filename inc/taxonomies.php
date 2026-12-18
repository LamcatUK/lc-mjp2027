<?php
/**
 * Custom taxonomies.
 *
 * @package lc-mjp2027
 */

defined( 'ABSPATH' ) || exit;

/**
 * Register custom taxonomies for the theme.
 *
 * @return void
 */
function lc_mjp2027_register_taxonomies() {
	register_taxonomy(
		'work_type',
		array( 'casestudy' ),
		array(
			'labels'             => array(
				'name'          => 'Work Types',
				'singular_name' => 'Work Type',
			),
			'public'             => true,
			'publicly_queryable' => true,
			'hierarchical'       => true,
			'show_ui'            => true,
			'show_in_nav_menus'  => true,
			'show_tagcloud'      => false,
			'show_in_quick_edit' => true,
			'show_admin_column'  => true,
			'show_in_rest'       => true,
			'rewrite'            => false,
		)
	);
}
add_action( 'init', 'lc_mjp2027_register_taxonomies' );

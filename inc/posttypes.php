<?php
/**
 * Custom Post Types Registration
 *
 * @package lc-mjp2027
 */

defined( 'ABSPATH' ) || exit;

/**
 * Register custom post types for the theme.
 *
 * The case study post type keeps the legacy `casestudy` slug and /projects/
 * rewrite so existing content and URLs carry straight across.
 *
 * @return void
 */
function lc_mjp2027_register_post_types() {
	register_post_type(
		'casestudy',
		array(
			'labels'             => array(
				'name'               => 'Case Studies',
				'singular_name'      => 'Case Study',
				'add_new_item'       => 'Add New Case Study',
				'edit_item'          => 'Edit Case Study',
				'new_item'           => 'New Case Study',
				'view_item'          => 'View Case Study',
				'search_items'       => 'Search Case Studies',
				'not_found'          => 'No case studies found',
				'not_found_in_trash' => 'No case studies in trash',
			),
			'has_archive'        => false,
			'publicly_queryable' => true,
			'public'             => true,
			'show_ui'            => true,
			'show_in_menu'       => true,
			'show_in_rest'       => true,
			'menu_position'      => 25,
			'menu_icon'          => 'dashicons-portfolio',
			'supports'           => array( 'title', 'thumbnail', 'editor' ),
			'capability_type'    => 'post',
			'map_meta_cap'       => true,
			'rewrite'            => array(
				'slug'       => 'projects',
				'with_front' => false,
			),
		)
	);
}
add_action( 'init', 'lc_mjp2027_register_post_types' );

/**
 * Page subtitle — the one-line description shown under a page's name on the
 * Page Cards block. Editable from the "Page Subtitle" panel (js/page-subtitle.js).
 *
 * @return void
 */
function lc_mjp2027_register_subtitle_meta() {
	register_post_meta(
		'page',
		'subtitle',
		array(
			'type'              => 'string',
			'single'            => true,
			'show_in_rest'      => true,
			'sanitize_callback' => 'sanitize_text_field',
			'auth_callback'     => static function () {
				return current_user_can( 'edit_posts' );
			},
		)
	);
}
add_action( 'init', 'lc_mjp2027_register_subtitle_meta' );

/**
 * Load the Page Subtitle panel in the block editor (plain script, no build step).
 *
 * @return void
 */
function lc_mjp2027_enqueue_subtitle_panel() {
	$rel = '/js/page-subtitle.js';
	wp_enqueue_script(
		'lc-mjp2027-page-subtitle',
		get_template_directory_uri() . $rel,
		array( 'wp-plugins', 'wp-edit-post', 'wp-element', 'wp-components', 'wp-data', 'wp-core-data' ),
		filemtime( get_template_directory() . $rel ),
		true
	);
}
add_action( 'enqueue_block_editor_assets', 'lc_mjp2027_enqueue_subtitle_panel' );

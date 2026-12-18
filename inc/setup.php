<?php
/**
 * Theme setup — supports, nav menus.
 *
 * @package lc-mjp2027
 */

defined( 'ABSPATH' ) || exit;

/**
 * Core theme supports and nav menu locations.
 *
 * @return void
 */
function lc_mjp2027_setup() {
	load_theme_textdomain( 'lc-mjp2027', get_template_directory() . '/languages' );

	add_theme_support( 'title-tag' ); // Site title in <head> — no separate "site title" support needed beyond this.
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'html5', array( 'style', 'script' ) ); // Clean markup for enqueued tags. Not search-form/comment-form/comment-list/gallery/caption — none of those are in use.
	add_theme_support( 'responsive-embeds' );
	add_theme_support( 'align-wide' );
	add_theme_support( 'editor-styles' );
	add_theme_support( 'disable-custom-colors' );

	// Rename/extend per project.
	register_nav_menus(
		array(
			'primary' => __( 'Primary Menu', 'lc-mjp2027' ),
			'footer_services' => __( 'Footer Menu (Services)', 'lc-mjp2027' ),
			'footer_sectors'  => __( 'Footer Menu (Sectors)', 'lc-mjp2027' ),
		)
	);
}
add_action( 'after_setup_theme', 'lc_mjp2027_setup' );

/**
 * Turn off the block editor's Notes feature (WP core's "collaboration"
 * commenting UI — the "Add note" block menu item, Ctrl+Alt+M, and its
 * sidebar). It's on by default for post/page via 'editor' => array( 'notes'
 * => true ) in wp-includes/post.php's core post type registration, run on
 * init at priority 0 — this overrides it on the normal init priority for
 * every registered post type, not just post/page, so it also covers any
 * custom post type that inherits the same 'editor' support default. No
 * project use for it identified so far; re-enable per post type with
 * add_post_type_support( $post_type, 'editor', array( 'notes' => true ) )
 * if one comes up.
 *
 * @return void
 */
function lc_mjp2027_disable_editor_notes() {
	foreach ( get_post_types( array(), 'names' ) as $post_type ) {
		if ( post_type_supports( $post_type, 'editor' ) ) {
			add_post_type_support( $post_type, 'editor', array( 'notes' => false ) );
		}
	}
}
add_action( 'init', 'lc_mjp2027_disable_editor_notes', 20 );

/**
 * Mobile menu: add the email and phone to the end of the primary menu (hidden
 * from the "lg" breakpoint up, where they sit in the header's contact row).
 *
 * @param string   $items Menu items HTML.
 * @param stdClass $args  Menu args.
 * @return string
 */
function lc_mjp2027_primary_menu_contact_items( $items, $args ) {
	if ( 'primary' !== $args->theme_location ) {
		return $items;
	}

	$items .= '<li class="nav-item nav-item--contact">' . lc_mjp2027_svg( 'mail' ) . do_shortcode( '[contact_email]' ) . '</li>';
	$items .= '<li class="nav-item nav-item--contact">' . lc_mjp2027_svg( 'phone' ) . do_shortcode( '[contact_phone]' ) . '</li>';

	return $items;
}
add_filter( 'wp_nav_menu_items', 'lc_mjp2027_primary_menu_contact_items', 10, 2 );

/**
 * A case study is "under" the Projects page even though WordPress doesn't know that:
 * mark the Projects menu item as an ancestor while one is open.
 *
 * @param WP_Post[] $items Menu items.
 * @return WP_Post[]
 */
function lc_mjp2027_projects_menu_ancestor( $items ) {
	if ( ! is_singular( 'casestudy' ) ) {
		return $items;
	}

	$projects = get_page_by_path( 'projects' );
	if ( ! $projects ) {
		return $items;
	}

	foreach ( $items as $item ) {
		if ( 'page' === $item->object && (int) $item->object_id === (int) $projects->ID ) {
			$item->classes[] = 'current-page-ancestor';
		}
	}

	return $items;
}
add_filter( 'wp_nav_menu_objects', 'lc_mjp2027_projects_menu_ancestor' );

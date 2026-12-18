<?php
/**
 * Enqueue theme CSS/JS. filemtime versioning, no dependencies (no jQuery,
 * no Bootstrap JS) — plain vanilla output, loads immediately.
 *
 * @package lc-mjp2027
 */

defined( 'ABSPATH' ) || exit;

/**
 * Enqueue theme.min.css.
 *
 * @return void
 */
function lc_mjp2027_enqueue_styles() {
	$rel = '/css/theme.min.css';
	$abs = get_stylesheet_directory() . $rel;
	if ( file_exists( $abs ) ) {
		wp_enqueue_style( 'lc-skeleton-theme', get_stylesheet_directory_uri() . $rel, array(), filemtime( $abs ) );
		// Lets core print it inline (rewriting the font URLs), so it does not block rendering.
		wp_style_add_data( 'lc-skeleton-theme', 'path', $abs );
	}
}
add_action( 'wp_enqueue_scripts', 'lc_mjp2027_enqueue_styles' );

/**
 * Allow the theme stylesheet (about 90 KB, 19 KB compressed) to be inlined.
 * Core's default limit is 40 KB.
 *
 * @return int
 */
function lc_mjp2027_inline_styles_limit() {
	return 150000;
}
add_filter( 'styles_inline_size_limit', 'lc_mjp2027_inline_styles_limit' );

/**
 * Enqueue a file from js/vendor/, filemtime-versioned like everything else.
 *
 * Third-party libraries a project needs should be vendored into js/vendor/
 * and committed, the same convention the compiled css/ and js/ output
 * already follows, rather than loaded from a CDN — that avoids extra DNS/TLS
 * handshakes and keeps a vendored stylesheet off a third-party origin. Note
 * the file the upstream version came from in a comment near the call site
 * (e.g. gsap.min.js 3.12.7 cdn.jsdelivr.net/npm/gsap) since it's vendored by
 * hand rather than tracked in package.json.
 *
 * @param string   $handle Handle to register under.
 * @param string   $file   Filename within js/vendor/.
 * @param bool     $is_css True to enqueue as a stylesheet rather than a script.
 * @param string[] $deps   Other registered handles this depends on (e.g. a
 *                         gsap plugin depending on the 'gsap' handle itself).
 * @return void
 */
function lc_mjp2027_enqueue_vendor( $handle, $file, $is_css = false, $deps = array() ) {
	$rel = '/js/vendor/' . $file;
	$abs = get_stylesheet_directory() . $rel;
	if ( ! file_exists( $abs ) ) {
		return;
	}
	$url = get_stylesheet_directory_uri() . $rel;
	if ( $is_css ) {
		wp_enqueue_style( $handle, $url, $deps, filemtime( $abs ) );
		wp_style_add_data( $handle, 'path', $abs );
	} else {
		wp_enqueue_script( $handle, $url, $deps, filemtime( $abs ), true );
	}
}

/**
 * Enqueue Adobe Fonts (Typekit) — frontend and block editor alike, so the
 * editor iframe renders the same faces as the frontend. Disabled until a
 * project sets its kit ID: uncomment the body and the two add_action()s.
 *
 * @return void
 */
function lc_mjp2027_enqueue_fonts() {
	// wp_enqueue_style( 'lc-mjp2027-typekit', 'https://use.typekit.net/KIT_ID.css', array(), null );
}
// add_action( 'wp_enqueue_scripts', 'lc_mjp2027_enqueue_fonts' );
// add_action( 'enqueue_block_editor_assets', 'lc_mjp2027_enqueue_fonts' );

/**
 * Enqueue theme.min.js.
 *
 * @return void
 */
function lc_mjp2027_enqueue_scripts() {

	// lc_mjp2027_enqueue_vendor( 'gsap', 'gsap.min.js' );
	lc_mjp2027_enqueue_vendor( 'lenis-style', 'lenis.css', true );
	lc_mjp2027_enqueue_vendor( 'lenis', 'lenis.min.js' );

	$rel = '/js/theme.min.js';
	$abs = get_stylesheet_directory() . $rel;
	if ( file_exists( $abs ) ) {
		wp_enqueue_script( 'lc-skeleton-theme', get_stylesheet_directory_uri() . $rel, array(), filemtime( $abs ), true );
	}
}
add_action( 'wp_enqueue_scripts', 'lc_mjp2027_enqueue_scripts' );

/**
 * Hold back the Trustindex reviews loader until the widget is near the
 * viewport. The plugin enqueues cdn.trustindex.io/loader.js async in the
 * footer, which still downloads and runs during page load even though the
 * widget is far below the fold. Rewriting src to data-lc-src stops the
 * browser fetching it; src/js/lazy-trustindex.js restores it on demand.
 * Runs after the plugin's own script_loader_tag filters (priority 9999999).
 *
 * @param string $tag    Script tag markup.
 * @param string $handle Script handle.
 * @return string
 */
function lc_mjp2027_lazy_trustindex_loader( $tag, $handle ) {
	if ( 'trustindex-loader-js' !== $handle || is_admin() ) {
		return $tag;
	}

	return preg_replace( '/ src=([\'"])/', ' data-lc-src=$1', $tag, 1 );
}
add_filter( 'script_loader_tag', 'lc_mjp2027_lazy_trustindex_loader', 10000000, 2 );

/**
 * Take the Trustindex widget's own loader and stylesheet off the critical path.
 *
 * The widget markup the plugin's shortcode returns carries two things that
 * undo the deferral above: an inline "fallback" script that injects
 * loader.js on DOMContentLoaded, and a plain <link rel="stylesheet"> that
 * Lighthouse counts as render-blocking. The fallback is dropped (the loader
 * is restored by src/js/lazy-trustindex.js), and the stylesheet is switched
 * to the media="print" onload swap, with the original link in <noscript>.
 *
 * @param string $output Shortcode output.
 * @return string
 */
function lc_mjp2027_defer_trustindex_widget( $output ) {
	if ( false === strpos( $output, 'ti-widget' ) ) {
		return $output;
	}

	$output = preg_replace( '#<script[^>]*>\s*\(function \(\) \{ if \(window\.tiLoaderFallback\).*?</script>#s', '', $output );

	return preg_replace_callback(
		'#<link\b(?=[^>]*rel=["\']stylesheet["\'])(?=[^>]*trustindex)[^>]*>#',
		static function ( $m ) {
			$deferred = preg_replace( '/media=(["\'])all\1/', 'media="print" onload="this.onload=null;this.media=\'all\'"', $m[0] );
			return $deferred . '<noscript>' . $m[0] . '</noscript>';
		},
		$output
	);
}
add_filter( 'do_shortcode_tag', 'lc_mjp2027_defer_trustindex_widget' );

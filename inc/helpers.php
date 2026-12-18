<?php
/**
 * Project-specific helpers.
 *
 * Reusable functions that only make sense for this project (unlike
 * inc/utilities.php, which stays project-agnostic). Add to this file rather
 * than scattering one-off functions across templates.
 *
 * @package lc-mjp2027
 */

defined( 'ABSPATH' ) || exit;

/**
 * Excerpt derived from the post's own content, ignoring the manual excerpt
 * field entirely.
 *
 * Unlike get_the_excerpt() (which prefers a hand-written excerpt that may be
 * stale, empty, or auto-filled by an SEO plugin), this always reads
 * post_content: block delimiters, shortcodes and tags are stripped, whitespace
 * collapsed, and the remainder trimmed to $length words. Returns '' when the
 * post has no readable text (e.g. an empty placeholder), so callers can hide
 * the excerpt element altogether.
 *
 * @param int|WP_Post|null $post   Post to excerpt. Defaults to the loop post.
 * @param int               $length Words to keep.
 * @return string Plain-text excerpt (unescaped — escape at output).
 */
function lc_mjp2027_content_excerpt( $post = null, $length = 30 ) {
	$post = get_post( $post );

	if ( ! $post ) {
		return '';
	}

	$text = strip_shortcodes( $post->post_content );
	$text = excerpt_remove_blocks( $text );
	$text = wp_strip_all_tags( $text );
	$text = trim( preg_replace( '/\s+/', ' ', $text ) );

	if ( '' === $text ) {
		return '';
	}

	return wp_trim_words( $text, absint( $length ), '…' );
}

/**
 * Inline SVG icon from the theme's built-in set (stroke icons, currentColor).
 *
 * @param string $name  Icon key — see $icons below.
 * @param string $class Extra class on the <svg>.
 * @return string SVG markup, or '' for an unknown key.
 */
function lc_mjp2027_svg( $name, $class = '' ) {
	static $icons = array(
		'phone'    => '<path d="M5 4h4l2 5-2.5 1.5a11 11 0 0 0 5 5L15 13l5 2v4a2 2 0 0 1-2 2A16 16 0 0 1 3 6a2 2 0 0 1 2-2z"/>',
		'mail'     => '<rect x="3" y="5" width="18" height="14" rx="2"/><path d="m3 7 9 6 9-6"/>',
		'check'    => '<circle cx="12" cy="12" r="9"/><path d="m8 12.5 3 3 5-6"/>',
		'chevron'  => '<path d="m9 5 7 7-7 7"/>',
		'quote'    => '<path d="M10 7H6a2 2 0 0 0-2 2v4a2 2 0 0 0 2 2h2a2 2 0 0 1-2 3m14-11h-4a2 2 0 0 0-2 2v4a2 2 0 0 0 2 2h2a2 2 0 0 1-2 3"/>',
		'award'    => '<circle cx="12" cy="9" r="6"/><path d="m8.5 14-1.5 7 5-3 5 3-1.5-7"/>',
		'handshake' => '<path d="m3 12 4-4 4 1 4-1 6 5-5 5-3-2-2 2-3-1-5-5z"/><path d="m11 14 2 2"/>',
		'shield'   => '<path d="M12 3 5 6v5c0 5 3 8 7 10 4-2 7-5 7-10V6z"/><path d="m9 12 2 2 4-4"/>',
		'bolt'     => '<path d="M13 3 5 14h6l-1 7 8-11h-6z"/>',
		'solar'    => '<circle cx="12" cy="7" r="3"/><path d="M12 1v1m6 5h1M5 7H4m11-4 1-1M8 3 7 2m-3 12h16l-2 7H6z"/><path d="M9 14l-1 7m4-7v7m4-7 1 7"/>',
		'user'     => '<circle cx="9" cy="8" r="4"/><path d="M2 21a7 7 0 0 1 14 0"/><path d="m16 11 2 2 4-4"/>',
		'pin'      => '<path d="M12 21s-7-6.2-7-11.5A7 7 0 0 1 19 9.5C19 14.800 12 21 12 21z"/><circle cx="12" cy="9.500" r="2.500"/>',
		'close'    => '<path d="m6 6 12 12M18 6 6 18"/>',
		'prev'     => '<path d="m15 5-7 7 7 7"/>',
		'next'     => '<path d="m9 5 7 7-7 7"/>',
	);

	if ( ! isset( $icons[ $name ] ) ) {
		return '';
	}

	return '<svg class="' . esc_attr( trim( 'icon ' . $class ) ) . '" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">' . $icons[ $name ] . '</svg>'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- static markup defined above.
}

/**
 * Icon choices for the Icon List block, key => label.
 *
 * @return array
 */
function lc_mjp2027_icon_choices() {
	return array(
		'award'     => 'Award',
		'handshake' => 'Handshake',
		'shield'    => 'Shield',
		'bolt'      => 'Bolt',
		'solar'     => 'Solar panel',
		'user'      => 'Customer',
		'check'     => 'Tick',
	);
}

/**
 * Accreditation badges (NAPIT + Which? Trusted Trader). One place, so the
 * heroes, the Accreditations block and the footer cannot drift apart.
 *
 * @param string $class Wrapper class.
 * @return void
 */
function lc_mjp2027_badges( $class = 'badges' ) {
	?>
	<div class="<?php echo esc_attr( $class ); ?>">
		<img src="<?php echo esc_url( get_theme_file_uri( 'img/napit-logo.png' ) ); ?>" alt="NAPIT Approved Electrician" width="460" height="175" loading="lazy">
		<a href="https://trustedtraders.which.co.uk/businesses/mjp-electrical-contractors-ltd/" target="_blank" rel="noopener noreferrer">
			<img src="<?php echo esc_url( get_theme_file_uri( 'img/which.png' ) ); ?>" alt="Which? Trusted Trader" width="460" height="175" loading="lazy">
		</a>
	</div>
	<?php
}

/**
 * Page title with entities decoded (page titles are stored as e.g. "Testing &amp; Compliance").
 *
 * @param int|WP_Post $post Post.
 * @return string Plain text — escape at output.
 */
function lc_mjp2027_plain_title( $post ) {
	return html_entity_decode( get_the_title( $post ), ENT_QUOTES, 'UTF-8' );
}

/**
 * Short line shown under a page's title on card blocks (the `subtitle` meta
 * set in the editor's Page Subtitle panel).
 *
 * @param int $post_id Post ID.
 * @return string
 */
function lc_mjp2027_get_subtitle( $post_id ) {
	return (string) get_post_meta( $post_id, 'subtitle', true );
}

/**
 * Attachment IDs of a case study's gallery (the first Gallery block in its content).
 *
 * @param int $post_id Case study ID.
 * @return int[]
 */
function lc_mjp2027_get_case_study_gallery( $post_id ) {
	foreach ( parse_blocks( get_post_field( 'post_content', $post_id ) ) as $block ) {
		if ( 'lc-mjp2027/gallery' === $block['blockName'] ) {
			return array_values( array_filter( array_map( 'intval', (array) ( $block['attrs']['imageIds'] ?? array() ) ) ) );
		}
	}
	return array();
}

/**
 * Project facts rows (label/value) from a case study's Project Facts block.
 *
 * @param int $post_id Case study ID.
 * @return array[] Rows of array( 'label' => , 'value' => ).
 */
function lc_mjp2027_get_case_study_facts( $post_id ) {
	foreach ( parse_blocks( get_post_field( 'post_content', $post_id ) ) as $block ) {
		if ( 'lc-mjp2027/project-facts' === $block['blockName'] ) {
			return array_values( array_filter( (array) ( $block['attrs']['rows'] ?? array() ), 'is_array' ) );
		}
	}
	return array();
}

/**
 * Wrapper classes for a block's own colour supports (backgroundColor/textColor slugs).
 * Used where a block builds its own section markup instead of get_block_wrapper_attributes().
 *
 * @param array $attributes Block attributes.
 * @return string[]
 */
function lc_mjp2027_colour_classes( $attributes ) {
	$classes = array();
	if ( ! empty( $attributes['backgroundColor'] ) ) {
		$classes[] = 'has-background';
		$classes[] = 'has-' . sanitize_html_class( $attributes['backgroundColor'] ) . '-background-color';
	}
	if ( ! empty( $attributes['textColor'] ) ) {
		$classes[] = 'has-text-color';
		$classes[] = 'has-' . sanitize_html_class( $attributes['textColor'] ) . '-color';
	}
	return $classes;
}

/**
 * Render a link attribute set (prefix + Text/Url/Target) as a button.
 *
 * @param array  $attributes Block attributes (or a repeater row).
 * @param string $prefix     Attribute prefix, e.g. 'link' for linkText/linkUrl/linkTarget.
 * @param string $class      Extra classes on the <a>.
 * @param string $key_url    Key holding the URL (a repeater row stores it under the bare prefix).
 * @return string Markup, or '' if no URL/text.
 */
function lc_mjp2027_link_button( $attributes, $prefix, $class = 'btn', $key_url = '' ) {
	$url  = $attributes[ $key_url ? $key_url : $prefix . 'Url' ] ?? '';
	$text = $attributes[ $prefix . 'Text' ] ?? '';
	if ( ! $url || ! $text ) {
		return '';
	}
	$target = ! empty( $attributes[ $prefix . 'Target' ] ) ? ' target="_blank" rel="noopener noreferrer"' : '';
	return '<a class="' . esc_attr( $class ) . '" href="' . esc_url( $url ) . '"' . $target . '>' . esc_html( $text ) . '</a>'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- built from esc_*().
}

/**
 * [contact_address] — the address from Site-Wide Settings, newlines as <br>.
 */
add_shortcode(
	'contact_address',
	function () {
		$address = lc_mjp2027_get_setting( 'address' );
		return $address ? nl2br( esc_html( $address ) ) : '';
	}
);

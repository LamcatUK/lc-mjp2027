<?php
/**
 * Block template for Text & Image.
 *
 * @package lc-mjp2027
 */

defined( 'ABSPATH' ) || exit;

$tag     = 'h1' === ( $attributes['headingLevel'] ?? '' ) ? 'h1' : 'h2';
$classes = array( 'text-image' );
if ( 'image-text' === ( $attributes['order'] ?? '' ) ) {
	$classes[] = 'text-image--image-first';
}
if ( '60-40' === ( $attributes['split'] ?? '' ) ) {
	$classes[] = 'text-image--60-40';
}

$wrapper = get_block_wrapper_attributes( array( 'class' => implode( ' ', $classes ) ) );
?>
<section <?php echo $wrapper; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- get_block_wrapper_attributes() already escapes. ?>>
	<div class="container text-image__inner">
		<div class="text-image__text" data-reveal>
			<?php if ( ! empty( $attributes['title'] ) ) { ?>
				<<?php echo esc_attr( $tag ); ?> class="h2"><?php echo wp_kses_post( $attributes['title'] ); ?></<?php echo esc_attr( $tag ); ?>>
			<?php } ?>
			<?php echo $content; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- rendered inner blocks. ?>
			<?php
			$button = lc_mjp2027_link_button( $attributes, 'cta' );
			if ( $button ) {
				?>
				<p class="text-image__cta"><?php echo $button; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></p>
			<?php } ?>
		</div>
		<div class="text-image__media" data-reveal>
			<?php
			if ( ! empty( $attributes['imageId'] ) ) {
				echo wp_get_attachment_image( (int) $attributes['imageId'], 'full', false, array( 'class' => ! empty( $attributes['shadow'] ) ? 'ds-active' : '' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
			}
			?>
		</div>
	</div>
</section>

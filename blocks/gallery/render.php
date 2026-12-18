<?php
/**
 * Block template for Gallery.
 *
 * @package lc-mjp2027
 */

defined( 'ABSPATH' ) || exit;

$ids = array_values( array_filter( array_map( 'intval', (array) ( $attributes['imageIds'] ?? array() ) ) ) );
if ( ! $ids ) {
	return;
}

$wrapper = get_block_wrapper_attributes( array( 'class' => 'gallery' ) );
?>
<section <?php echo $wrapper; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- get_block_wrapper_attributes() already escapes. ?>>
	<div class="container section" data-reveal>
		<ul class="gallery__grid" data-lightbox>
			<?php foreach ( $ids as $id ) { ?>
				<li>
					<a class="image-3x4" href="<?php echo esc_url( wp_get_attachment_image_url( $id, 'full' ) ); ?>" data-lightbox-item data-alt="<?php echo esc_attr( get_post_meta( $id, '_wp_attachment_image_alt', true ) ); ?>">
						<?php echo wp_get_attachment_image( $id, 'large', false, array( 'loading' => 'lazy' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
					</a>
				</li>
			<?php } ?>
		</ul>
	</div>
</section>

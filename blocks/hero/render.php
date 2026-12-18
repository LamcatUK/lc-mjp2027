<?php
/**
 * Block template for Hero.
 *
 * @package lc-mjp2027
 */

defined( 'ABSPATH' ) || exit;

$variant = 'banner' === ( $attributes['variant'] ?? '' ) ? 'banner' : 'split';
$title   = ! empty( $attributes['title'] ) ? $attributes['title'] : lc_mjp2027_plain_title( get_the_ID() );
$phone   = lc_mjp2027_get_setting( 'phone' );
$image   = '';

if ( ! empty( $attributes['imageId'] ) ) {
	$image = wp_get_attachment_image( (int) $attributes['imageId'], 'full', false, array( 'class' => 'hero__image' ) );
} elseif ( 'split' === $variant && has_post_thumbnail() ) {
	$image = get_the_post_thumbnail( get_the_ID(), 'full', array( 'class' => 'hero__image' ) );
}

$show_phone = ! empty( $attributes['showPhone'] ) && $phone && ! is_page( 'contact' );
$wrapper    = get_block_wrapper_attributes( array( 'class' => 'hero hero--' . $variant ) );
?>
<section <?php echo $wrapper; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- get_block_wrapper_attributes() already escapes. ?>>
	<?php if ( 'banner' === $variant ) { ?>
		<?php echo $image; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- core image markup. ?>
		<div class="hero__overlay"></div>
	<?php } ?>
	<div class="container hero__inner">
		<div class="hero__content">
			<?php if ( 'banner' === $variant && ! empty( $attributes['preTitle'] ) ) { ?>
				<div class="hero__pre-title"><?php echo esc_html( $attributes['preTitle'] ); ?></div>
			<?php } ?>
			<h1 class="hero__title"><?php echo esc_html( $title ); ?></h1>
			<?php if ( ! empty( $attributes['intro'] ) ) { ?>
				<p class="hero__intro"><?php echo esc_html( $attributes['intro'] ); ?></p>
			<?php } ?>
			<div class="hero__actions">
				<?php
				echo lc_mjp2027_link_button( $attributes, 'link' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
				if ( $show_phone ) {
					?>
					<a class="btn" href="tel:<?php echo esc_attr( parse_phone( $phone ) ); ?>"><?php echo lc_mjp2027_svg( 'phone' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?> Call <?php echo esc_html( $phone ); ?></a>
				<?php } ?>
			</div>
			<?php
			if ( ! empty( $attributes['showBadges'] ) ) {
				lc_mjp2027_badges();
			}
			?>
		</div>
		<?php if ( 'split' === $variant && $image ) { ?>
			<div class="hero__media"><?php echo $image; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- core image markup. ?></div>
		<?php } ?>
	</div>
</section>

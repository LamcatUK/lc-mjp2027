<?php
/**
 * Block template for CTA Banner.
 *
 * @package lc-mjp2027
 */

defined( 'ABSPATH' ) || exit;

$wrapper = get_block_wrapper_attributes( array( 'class' => 'cta-banner' ) );
?>
<section <?php echo $wrapper; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- get_block_wrapper_attributes() already escapes. ?>>
	<?php
	if ( ! empty( $attributes['imageId'] ) ) {
		echo wp_get_attachment_image( (int) $attributes['imageId'], 'full', false, array( 'class' => 'cta-banner__image' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
	} else {
		?>
		<img class="cta-banner__image" src="<?php echo esc_url( get_theme_file_uri( 'img/cta-bg.jpg' ) ); ?>" alt="" loading="lazy">
	<?php } ?>
	<div class="cta-banner__overlay"></div>
	<div class="container cta-banner__content" data-reveal>
		<div class="cta-banner__text">
			<?php if ( ! empty( $attributes['title'] ) ) { ?>
				<h2 class="h1 cta-banner__title"><?php echo esc_html( $attributes['title'] ); ?></h2>
			<?php } ?>
			<?php if ( ! empty( $attributes['content'] ) ) { ?>
				<p class="cta-banner__description"><?php echo esc_html( $attributes['content'] ); ?></p>
			<?php } ?>
		</div>
		<div class="cta-banner__action">
			<?php
			echo lc_mjp2027_link_button( $attributes, 'link' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
			$phone = lc_mjp2027_get_setting( 'phone' );
			if ( ! empty( $attributes['showPhone'] ) && $phone ) {
				?>
				<a class="btn" href="tel:<?php echo esc_attr( parse_phone( $phone ) ); ?>"><?php echo lc_mjp2027_svg( 'phone' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?> Call <?php echo esc_html( $phone ); ?></a>
			<?php } ?>
		</div>
	</div>
</section>

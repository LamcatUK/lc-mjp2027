<?php
/**
 * Block template for Contact.
 *
 * @package lc-mjp2027
 */

defined( 'ABSPATH' ) || exit;

$wrapper = get_block_wrapper_attributes( array( 'class' => 'contact has-secondary-100-background-color' ) );
?>
<section <?php echo $wrapper; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- get_block_wrapper_attributes() already escapes. ?>>
	<div class="container section contact__inner" data-reveal>
		<div class="contact__details">
			<?php if ( ! empty( $attributes['title'] ) ) { ?>
				<h2><?php echo esc_html( $attributes['title'] ); ?></h2>
			<?php } ?>
			<?php if ( ! empty( $attributes['intro'] ) ) { ?>
				<div class="contact__intro"><?php echo wp_kses_post( wpautop( $attributes['intro'] ) ); ?></div>
			<?php } ?>
			<?php $lc_address = lc_mjp2027_get_setting( 'address' ); ?>
			<?php if ( $lc_address ) { ?>
				<address class="contact__address"><?php echo lc_mjp2027_svg( 'pin' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?><span><?php echo nl2br( esc_html( $lc_address ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span></address>
			<?php } ?>
			<ul class="contact__list">
				<li><?php echo lc_mjp2027_svg( 'phone' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?> <?php echo do_shortcode( '[contact_phone]' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></li>
				<li><?php echo lc_mjp2027_svg( 'mail' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?> <?php echo do_shortcode( '[contact_email]' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></li>
			</ul>
			<p class="h4">Connect with us</p>
			<?php echo do_shortcode( '[social_icons class="d-flex gap-3"]' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
		</div>
		<div class="contact__form">
			<?php
			if ( ! empty( $attributes['formId'] ) ) {
				echo do_shortcode( '[contact-form-7 id="' . esc_attr( $attributes['formId'] ) . '"]' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
			}
			?>
		</div>
	</div>
</section>

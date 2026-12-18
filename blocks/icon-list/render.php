<?php
/**
 * Block template for Icon List.
 *
 * @package lc-mjp2027
 */

defined( 'ABSPATH' ) || exit;

$items   = array_filter( (array) ( $attributes['items'] ?? array() ), 'is_array' );
$wrapper = get_block_wrapper_attributes( array( 'class' => 'icon-list' ) );
?>
<section <?php echo $wrapper; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- get_block_wrapper_attributes() already escapes. ?>>
	<div class="container section icon-list__inner" data-reveal>
		<div class="icon-list__intro">
			<?php if ( ! empty( $attributes['title'] ) ) { ?>
				<h2><?php echo esc_html( $attributes['title'] ); ?></h2>
			<?php } ?>
			<?php if ( ! empty( $attributes['intro'] ) ) { ?>
				<div class="icon-list__text"><?php echo wp_kses_post( wpautop( $attributes['intro'] ) ); ?></div>
			<?php } ?>
			<?php echo lc_mjp2027_link_button( $attributes, 'link' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
		</div>
		<ul class="icon-list__items">
			<?php foreach ( $items as $item ) { ?>
				<li>
					<span class="icon-list__icon"><?php echo lc_mjp2027_svg( $item['icon'] ?? 'check', 'icon-list__svg' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span>
					<span class="icon-list__label"><?php echo esc_html( $item['text'] ?? '' ); ?></span>
				</li>
			<?php } ?>
		</ul>
	</div>
</section>

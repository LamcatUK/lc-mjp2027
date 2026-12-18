<?php
/**
 * Block template for Cards.
 *
 * @package lc-mjp2027
 */

defined( 'ABSPATH' ) || exit;

$variant = $attributes['variant'] ?? 'cards';
$items   = array_filter( (array) ( $attributes['items'] ?? array() ), 'is_array' );
$columns = in_array( $attributes['columns'] ?? '3', array( '2', '3', '4' ), true ) ? $attributes['columns'] : '3';
$centre  = 'center' === ( $attributes['headingAlign'] ?? '' );

if ( ! $items && empty( $attributes['title'] ) ) {
	return;
}

$classes = array( 'cards', 'cards--' . $variant );
if ( 'cards' === $variant ) {
	$classes[] = 'cards--' . $columns;
}
if ( 'panels' === $variant ) {
	$classes[] = 'cards--2';
}

$wrapper = get_block_wrapper_attributes( array( 'class' => implode( ' ', $classes ) ) );
?>
<section <?php echo $wrapper; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- get_block_wrapper_attributes() already escapes. ?>>
	<div class="container section" data-reveal>
		<?php if ( ! empty( $attributes['title'] ) || ! empty( $attributes['intro'] ) ) { ?>
			<div class="section__head<?php echo $centre ? ' text-center' : ''; ?>">
				<?php if ( ! empty( $attributes['title'] ) ) { ?>
					<h2><?php echo wp_kses_post( $attributes['title'] ); ?></h2>
				<?php } ?>
				<?php if ( ! empty( $attributes['intro'] ) ) { ?>
					<p class="lead-in"><?php echo esc_html( $attributes['intro'] ); ?></p>
				<?php } ?>
			</div>
		<?php } ?>
		<div class="cards__grid">
			<?php
			$n = 0;
			foreach ( $items as $item ) {
				++$n;
				$title = $item['title'] ?? '';
				$text  = $item['content'] ?? '';
				$url   = $item['link'] ?? '';

				if ( 'ticks' === $variant ) {
					?>
					<div class="cards__tick"><?php echo lc_mjp2027_svg( 'check', 'cards__tick-icon' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?><span><?php echo esc_html( $title ); ?></span></div>
					<?php
					continue;
				}

				$tag   = $url ? 'a' : 'div';
				$attrs = $url ? ' href="' . esc_url( $url ) . '"' : '';
				$class = 'cards__card' . ( $url ? ' cards__card--linked' : '' );
				?>
				<<?php echo $tag; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?> class="<?php echo esc_attr( $class ); ?>"<?php echo $attrs; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>
					<?php if ( 'numbered' === $variant ) { ?>
						<div class="cards__number"><?php echo esc_html( $n ); ?></div>
					<?php } ?>
					<?php if ( $title ) { ?>
						<h3><?php echo wp_kses_post( $title ); ?></h3>
					<?php } ?>
					<?php if ( $text ) { ?>
						<div class="cards__text"><?php echo wp_kses_post( wpautop( $text ) ); ?></div>
					<?php } ?>
					<?php if ( $url ) { ?>
						<span class="cards__arrow"><?php echo lc_mjp2027_svg( 'chevron' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span>
					<?php } ?>
				</<?php echo $tag; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>
			<?php } ?>
		</div>
	</div>
</section>

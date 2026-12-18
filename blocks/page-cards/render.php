<?php
/**
 * Block template for Page Cards.
 *
 * @package lc-mjp2027
 */

defined( 'ABSPATH' ) || exit;

if ( 'manual' === ( $attributes['source'] ?? 'children' ) ) {
	$pages = array();
	foreach ( array_filter( array_map( 'intval', (array) ( $attributes['pages'] ?? array() ) ) ) as $page_id ) {
		$page = get_post( $page_id );
		if ( $page && 'publish' === $page->post_status ) {
			$pages[] = $page;
		}
	}
} else {
	$parent_id = ! empty( $attributes['parent'] ) ? (int) $attributes['parent'] : (int) get_the_ID();
	$pages     = get_posts(
		array(
			'post_type'      => 'page',
			'post_parent'    => $parent_id,
			'posts_per_page' => -1,
			'orderby'        => 'menu_order',
			'order'          => 'ASC',
			'post_status'    => 'publish',
		)
	);
}

if ( ! $pages ) {
	return;
}

$layout  = in_array( $attributes['layout'] ?? '', array( 'list', 'list-split' ), true ) ? $attributes['layout'] : 'image';
$is_list = 'image' !== $layout;
$tag     = 'h3' === ( $attributes['headingLevel'] ?? '' ) ? 'h3' : 'h2';
$centre  = 'center' === ( $attributes['headingAlign'] ?? 'center' );
$h_class = ! empty( $attributes['smallHeading'] ) ? 'h3' : $tag;
$wrapper = get_block_wrapper_attributes( array( 'class' => 'page-cards page-cards--' . ( $is_list ? 'list' : 'image' ) . ( 'list-split' === $layout ? ' page-cards--split' : '' ) ) );
?>
<section <?php echo $wrapper; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- get_block_wrapper_attributes() already escapes. ?>>
	<div class="container section" data-reveal>
		<div class="page-cards__layout">
		<?php if ( ! empty( $attributes['title'] ) || ! empty( $attributes['intro'] ) ) { ?>
			<div class="section__head<?php echo $centre ? ' text-center' : ''; ?>">
				<?php if ( ! empty( $attributes['title'] ) ) { ?>
					<<?php echo esc_attr( $tag ); ?> class="<?php echo esc_attr( $h_class ); ?>"><?php echo esc_html( $attributes['title'] ); ?></<?php echo esc_attr( $tag ); ?>>
				<?php } ?>
				<?php if ( ! empty( $attributes['intro'] ) ) { ?>
					<p class="lead-in"><?php echo wp_kses_post( nl2br( $attributes['intro'] ) ); ?></p>
				<?php } ?>
			</div>
		<?php } ?>
		<ul class="page-cards__grid">
			<?php foreach ( $pages as $page ) { ?>
				<li>
					<?php if ( $is_list ) { ?>
						<a class="page-cards__link" href="<?php echo esc_url( get_permalink( $page ) ); ?>">
							<h3 class="page-cards__title"><?php echo esc_html( lc_mjp2027_plain_title( $page ) ); ?></h3>
							<span class="page-cards__arrow"><?php echo lc_mjp2027_svg( 'chevron' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span>
						</a>
					<?php } else { ?>
						<a class="page-cards__card" href="<?php echo esc_url( get_permalink( $page ) ); ?>">
							<?php echo get_the_post_thumbnail( $page, 'large', array( 'class' => 'page-cards__image' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
							<span class="page-cards__overlay"></span>
							<span class="page-cards__more" aria-hidden="true"><?php echo lc_mjp2027_svg( 'chevron' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span>
							<span class="page-cards__content">
								<h3 class="page-cards__title"><?php echo esc_html( lc_mjp2027_plain_title( $page ) ); ?></h3>
								<span class="page-cards__subtitle"><?php echo esc_html( lc_mjp2027_get_subtitle( $page->ID ) ); ?></span>
							</span>
						</a>
					<?php } ?>
				</li>
			<?php } ?>
		</ul>
		</div>
	</div>
</section>

<?php
/**
 * Block template for Testimonials.
 *
 * @package lc-mjp2027
 */

defined( 'ABSPATH' ) || exit;

$items        = array_filter( (array) ( $attributes['items'] ?? array() ), 'is_array' );
$show_reviews = ! empty( $attributes['showReviews'] ) && shortcode_exists( 'trustindex' );
$wrapper      = get_block_wrapper_attributes( array( 'class' => 'testimonials' ) );
?>
<section <?php echo $wrapper; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- get_block_wrapper_attributes() already escapes. ?>>
	<div class="container section" data-reveal>
		<?php if ( ! empty( $attributes['title'] ) ) { ?>
			<h2><?php echo esc_html( $attributes['title'] ); ?></h2>
		<?php } ?>
		<?php if ( ! empty( $attributes['intro'] ) ) { ?>
			<p class="lead-in"><?php echo esc_html( $attributes['intro'] ); ?></p>
		<?php } ?>
		<div class="testimonials__layout<?php echo $show_reviews ? ' testimonials__layout--reviews' : ''; ?>">
			<?php if ( $items ) { ?>
				<div class="carousel" data-carousel data-interval="6000" data-dots role="region" aria-roledescription="carousel" aria-label="Testimonials">
					<div class="carousel__track carousel__track--single" data-carousel-track>
						<?php foreach ( $items as $item ) { ?>
							<figure class="testimonial carousel__slide">
								<div class="testimonial__icon"><?php echo lc_mjp2027_svg( 'quote' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></div>
								<blockquote class="testimonial__text"><?php echo wp_kses_post( wpautop( $item['quote'] ?? '' ) ); ?></blockquote>
								<figcaption class="testimonial__author">&mdash; <?php echo esc_html( $item['attribution'] ?? '' ); ?></figcaption>
							</figure>
						<?php } ?>
					</div>
					<div class="carousel__dots" data-carousel-dots></div>
				</div>
			<?php } ?>
			<?php if ( $show_reviews ) { ?>
				<div class="testimonials__reviews">
					<?php echo do_shortcode( '[trustindex no-registration=google]' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
					<?php if ( ! empty( $attributes['reviewUrl'] ) ) { ?>
						<p class="text-center"><a class="btn" href="<?php echo esc_url( $attributes['reviewUrl'] ); ?>" target="_blank" rel="noopener noreferrer">Write a review</a></p>
					<?php } ?>
				</div>
			<?php } ?>
		</div>
	</div>
</section>

<?php
/**
 * Block template for Project Carousel.
 *
 * @package lc-mjp2027
 */

defined( 'ABSPATH' ) || exit;

$studies = get_posts(
	array(
		'post_type'      => 'casestudy',
		'post_status'    => 'publish',
		'posts_per_page' => max( 1, (int) ( $attributes['count'] ?? 12 ) ),
		'orderby'        => 'date',
		'order'          => 'DESC',
	)
);

$sets = array();
foreach ( $studies as $study ) {
	$gallery = lc_mjp2027_get_case_study_gallery( $study->ID );
	if ( $gallery ) {
		$sets[] = array(
			'images' => $gallery,
			'url'    => get_permalink( $study ),
			'title'  => get_the_title( $study ),
		);
	}
}

if ( ! $sets ) {
	return;
}

// Interleave photos across case studies, repeating until there are at least 8 slides.
$slides = array();
$count  = count( $sets );
for ( $i = 0; count( $slides ) < 8 && $i < 8 * $count * 10; $i++ ) {
	$set      = $sets[ $i % $count ];
	$slides[] = array(
		'id'    => $set['images'][ intdiv( $i, $count ) % count( $set['images'] ) ],
		'url'   => $set['url'],
		'title' => $set['title'],
	);
}

$wrapper = get_block_wrapper_attributes( array( 'class' => 'project-carousel' ) );
?>
<section <?php echo $wrapper; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- get_block_wrapper_attributes() already escapes. ?>>
	<div class="container section" data-reveal>
		<?php if ( ! empty( $attributes['title'] ) || ! empty( $attributes['intro'] ) ) { ?>
			<div class="section__head text-center">
				<?php if ( ! empty( $attributes['title'] ) ) { ?>
					<h2><?php echo esc_html( $attributes['title'] ); ?></h2>
				<?php } ?>
				<?php if ( ! empty( $attributes['intro'] ) ) { ?>
					<p class="lead-in"><?php echo esc_html( $attributes['intro'] ); ?></p>
				<?php } ?>
			</div>
		<?php } ?>
		<div class="carousel" data-carousel data-interval="2500" role="region" aria-roledescription="carousel" aria-label="Recent projects">
			<div class="carousel__track" data-carousel-track>
				<?php foreach ( $slides as $slide ) { ?>
					<a class="carousel__slide image-16x9" href="<?php echo esc_url( $slide['url'] ); ?>">
						<?php echo wp_get_attachment_image( $slide['id'], 'medium', false, array( 'loading' => 'lazy', 'alt' => '' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
						<span class="carousel__caption"><?php echo esc_html( $slide['title'] ); ?></span>
					</a>
				<?php } ?>
			</div>
			<div class="carousel__controls">
				<button type="button" class="carousel__btn" data-carousel-prev aria-label="Previous project"><?php echo lc_mjp2027_svg( 'prev' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></button>
				<button type="button" class="carousel__btn" data-carousel-next aria-label="Next project"><?php echo lc_mjp2027_svg( 'next' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></button>
			</div>
		</div>
		<div class="text-center">
			<?php
			$button = lc_mjp2027_link_button(
				array(
					'linkText' => $attributes['linkText'] ?: 'View more projects',
					'linkUrl'  => $attributes['linkUrl'] ?: '/projects/',
				),
				'link'
			);
			echo $button; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
			?>
		</div>
	</div>
</section>

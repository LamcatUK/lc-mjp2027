<?php
/**
 * Block template for Related Projects.
 *
 * Other case studies of the same work type as the current one (falling back to
 * the most recent when it has none), each with its Project Facts rows.
 *
 * @package lc-mjp2027
 */

defined( 'ABSPATH' ) || exit;

$current = (int) get_the_ID();
$args    = array(
	'post_type'      => 'casestudy',
	'post_status'    => 'publish',
	'posts_per_page' => max( 1, (int) ( $attributes['count'] ?? 3 ) ),
	'post__not_in'   => array( $current ),
	'orderby'        => 'date',
	'order'          => 'DESC',
);

$term_ids = wp_get_object_terms( $current, 'work_type', array( 'fields' => 'ids' ) );
if ( $term_ids && ! is_wp_error( $term_ids ) ) {
	$args['tax_query'] = array( // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_tax_query
		array(
			'taxonomy' => 'work_type',
			'field'    => 'term_id',
			'terms'    => $term_ids,
		),
	);
}

$related = get_posts( $args );
if ( ! $related ) {
	return;
}

$wrapper = get_block_wrapper_attributes( array( 'class' => 'related-projects' ) );
?>
<section <?php echo $wrapper; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- get_block_wrapper_attributes() already escapes. ?>>
	<div class="container section" data-reveal>
		<?php if ( ! empty( $attributes['title'] ) ) { ?>
			<h2 class="h3"><?php echo esc_html( $attributes['title'] ); ?></h2>
		<?php } ?>
		<ul class="related-projects__grid">
			<?php
			foreach ( $related as $study ) {
				$facts = array_slice( lc_mjp2027_get_case_study_facts( $study->ID ), 0, 4 );
				?>
				<li>
					<a class="related-projects__item" href="<?php echo esc_url( get_permalink( $study ) ); ?>">
						<span class="related-projects__thumb"><?php echo get_the_post_thumbnail( $study, 'large' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span>
						<span class="related-projects__body">
							<h3 class="h5"><?php echo esc_html( get_the_title( $study ) ); ?></h3>
							<?php foreach ( $facts as $fact ) { ?>
								<span class="related-projects__fact"><strong><?php echo esc_html( $fact['label'] ?? '' ); ?></strong> <?php echo esc_html( $fact['value'] ?? '' ); ?></span>
							<?php } ?>
						</span>
					</a>
				</li>
			<?php } ?>
		</ul>
	</div>
</section>

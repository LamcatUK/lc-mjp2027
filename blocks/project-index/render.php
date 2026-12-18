<?php
/**
 * Block template for Project Index.
 *
 * @package lc-mjp2027
 */

defined( 'ABSPATH' ) || exit;

$studies = get_posts(
	array(
		'post_type'      => 'casestudy',
		'post_status'    => 'publish',
		'posts_per_page' => -1,
		'orderby'        => 'date',
		'order'          => 'DESC',
	)
);
if ( ! $studies ) {
	return;
}

$terms = ! empty( $attributes['showFilter'] ) ? get_terms(
	array(
		'taxonomy'   => 'work_type',
		'hide_empty' => true,
	)
) : array();

$wrapper = get_block_wrapper_attributes( array( 'class' => 'project-index' ) );
?>
<section <?php echo $wrapper; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- get_block_wrapper_attributes() already escapes. ?>>
	<div class="container section" data-reveal data-project-index>
		<?php if ( $terms && ! is_wp_error( $terms ) ) { ?>
			<div class="project-index__filter">
				<label for="workTypeFilter">Filter by Work Type:</label>
				<select id="workTypeFilter" data-project-filter>
					<option value="">All Work Types</option>
					<?php foreach ( $terms as $term ) { ?>
						<option value="<?php echo esc_attr( $term->slug ); ?>"><?php echo esc_html( html_entity_decode( $term->name, ENT_QUOTES, 'UTF-8' ) ); ?></option>
					<?php } ?>
				</select>
			</div>
		<?php } ?>
		<ul class="project-index__grid">
			<?php
			foreach ( $studies as $study ) {
				$slugs = wp_list_pluck( (array) get_the_terms( $study, 'work_type' ), 'slug' );
				?>
				<li data-work-type="<?php echo esc_attr( implode( ' ', array_filter( $slugs ) ) ); ?>">
					<a class="project-index__link" href="<?php echo esc_url( get_permalink( $study ) ); ?>">
						<span class="project-index__thumb"><?php echo get_the_post_thumbnail( $study, 'large' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span>
						<h2 class="project-index__title"><?php echo esc_html( get_the_title( $study ) ); ?></h2>
					</a>
				</li>
			<?php } ?>
		</ul>
	</div>
</section>

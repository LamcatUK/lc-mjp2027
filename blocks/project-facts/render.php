<?php
/**
 * Block template for Project Facts.
 *
 * @package lc-mjp2027
 */

defined( 'ABSPATH' ) || exit;

$rows = array_filter( (array) ( $attributes['rows'] ?? array() ), 'is_array' );
if ( ! $rows ) {
	return;
}

$wrapper = get_block_wrapper_attributes( array( 'class' => 'project-facts' ) );
?>
<section <?php echo $wrapper; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- get_block_wrapper_attributes() already escapes. ?>>
	<?php if ( ! empty( $attributes['title'] ) ) { ?>
		<h2 class="h4"><?php echo esc_html( $attributes['title'] ); ?></h2>
	<?php } ?>
	<dl class="project-facts__list" data-reveal>
		<?php foreach ( $rows as $row ) { ?>
			<div class="project-facts__row">
				<dt><?php echo esc_html( $row['label'] ?? '' ); ?></dt>
				<dd><?php echo esc_html( $row['value'] ?? '' ); ?></dd>
			</div>
		<?php } ?>
	</dl>
</section>

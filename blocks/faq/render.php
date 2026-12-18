<?php
/**
 * Block template for FAQ.
 *
 * Accordion is native <details>/<summary> (src/css/accordion.css). The FAQPage
 * schema is queued in inc/utilities.php and output once in the footer.
 *
 * @package lc-mjp2027
 */

defined( 'ABSPATH' ) || exit;

$items = array_filter(
	(array) ( $attributes['faqItems'] ?? array() ),
	static function ( $item ) {
		return ! empty( $item['question'] ) && ! empty( $item['answer'] );
	}
);

if ( ! $items ) {
	return;
}

queue_faq_schema( $items );

$accordion_name = wp_unique_id( 'faq-' );
$wrapper        = get_block_wrapper_attributes( array( 'class' => 'faq' ) );
?>
<section <?php echo $wrapper; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- get_block_wrapper_attributes() already escapes. ?>>
	<div class="container section" data-reveal>
		<?php if ( ! empty( $attributes['title'] ) ) { ?>
			<h2><?php echo esc_html( $attributes['title'] ); ?></h2>
		<?php } ?>
		<?php if ( ! empty( $attributes['intro'] ) ) { ?>
			<p class="lead-in"><?php echo esc_html( $attributes['intro'] ); ?></p>
		<?php } ?>
		<div class="accordion">
			<?php foreach ( $items as $item ) { ?>
				<details class="accordion-item" name="<?php echo esc_attr( $accordion_name ); ?>">
					<summary class="accordion-header">
						<?php echo esc_html( $item['question'] ); ?>
						<svg class="accordion-icon" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M8 2v12M2 8h12" /></svg>
					</summary>
					<div class="accordion-body">
						<?php echo wp_kses_post( wpautop( $item['answer'] ) ); ?>
					</div>
				</details>
			<?php } ?>
		</div>
	</div>
</section>

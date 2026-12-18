<?php
/**
 * Block template for Accreditations.
 *
 * @package lc-mjp2027
 */

defined( 'ABSPATH' ) || exit;

$points  = array_filter( array_map( 'trim', preg_split( '/\r\n|\r|\n/', (string) ( $attributes['points'] ?? '' ) ) ) );
$wrapper = get_block_wrapper_attributes( array( 'class' => 'accreditations' ) );
?>
<section <?php echo $wrapper; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- get_block_wrapper_attributes() already escapes. ?>>
	<div class="container section" data-reveal>
		<?php if ( ! empty( $attributes['title'] ) ) { ?>
			<p class="accreditations__title"><?php echo esc_html( $attributes['title'] ); ?></p>
		<?php } ?>
		<div class="accreditations__grid">
			<img src="<?php echo esc_url( get_theme_file_uri( 'img/napit-logo.webp' ) ); ?>" alt="NAPIT Approved Electrician" width="230" height="88" loading="lazy">
			<ul class="accreditations__points">
				<?php foreach ( $points as $point ) { ?>
					<li><?php echo esc_html( $point ); ?></li>
				<?php } ?>
			</ul>
			<a href="https://trustedtraders.which.co.uk/businesses/mjp-electrical-contractors-ltd/" target="_blank" rel="noopener noreferrer">
				<img src="<?php echo esc_url( get_theme_file_uri( 'img/which.webp' ) ); ?>" alt="Which? Trusted Trader" width="135" height="107" loading="lazy">
			</a>
		</div>
	</div>
</section>

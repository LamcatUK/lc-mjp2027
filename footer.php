<?php
/**
 * Footer template.
 *
 * @package lc-mjp2027
 */

defined( 'ABSPATH' ) || exit;
?>
</main>

<footer id="footer">
	<div class="container">
		<div class="row">
			<div class="col-12 col-md-6 col-lg-3">
				<img src="<?php echo esc_url( get_theme_file_uri( 'img/mjp-logo.svg' ) ); ?>" alt="<?php echo esc_attr( get_bloginfo( 'name' ) ); ?>" width="100" height="89" class="mb-4">
				<div class="fs-tiny">Registered Address:<br><?php echo do_shortcode( '[contact_address]' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></div>
			</div>
			<div class="col-12 col-md-6 col-lg-3">
				<div class="footer-title"><a href="<?php echo esc_url( home_url( '/services/' ) ); ?>">Services</a></div>
				<?php
				wp_nav_menu(
					array(
						'theme_location' => 'footer_services',
						'menu_class'     => 'footer-menu',
						'container'      => false,
						'fallback_cb'    => false,
					)
				);
				?>
			</div>
			<div class="col-12 col-md-6 col-lg-3">
				<div class="footer-title"><a href="<?php echo esc_url( home_url( '/sectors/' ) ); ?>">Working With</a></div>
				<?php
				wp_nav_menu(
					array(
						'theme_location' => 'footer_sectors',
						'menu_class'     => 'footer-menu',
						'container'      => false,
						'fallback_cb'    => false,
					)
				);
				?>
			</div>
			<div class="col-12 col-md-6 col-lg-3">
				<div class="footer-title">Contact</div>
				<ul class="footer-contact">
					<li><?php echo lc_mjp2027_svg( 'mail' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?><span><?php echo do_shortcode( '[contact_email]' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span></li>
					<li><?php echo lc_mjp2027_svg( 'phone' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?><span><?php echo do_shortcode( '[contact_phone]' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span></li>
				</ul>
				<div class="social-icons-row">
					<span>Connect:</span>
					<?php echo do_shortcode( '[social_icons class="d-flex gap-3"]' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
				</div>
				<?php lc_mjp2027_badges( 'footer-badges' ); ?>
			</div>
		</div>

		<div class="colophon">
			<div>&copy; <?php echo esc_html( gmdate( 'Y' ) ); ?> MJP Electrical Contractors Limited. Registered in England, no. 12802391. VAT No. 362550604.</div>
			<div>
				<a href="<?php echo esc_url( lc_mjp2027_get_setting( 'complaints_policy_url', '/wp-content/uploads/2025/12/which-complaints.policy.pdf' ) ); ?>" target="_blank" rel="noopener">Complaints</a> |
				<a href="<?php echo esc_url( home_url( '/privacy-policy/' ) ); ?>">Privacy</a> &amp; <a href="<?php echo esc_url( home_url( '/cookie-policy/' ) ); ?>">Cookies</a> |
				Site by <a href="https://www.lamcat.co.uk/" rel="nofollow noopener" target="_blank">Lamcat</a>
			</div>
		</div>
	</div>
</footer>

<?php wp_footer(); ?>
</body>
</html>

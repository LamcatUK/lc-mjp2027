<?php
/**
 * Header template.
 *
 * @package lc-mjp2027
 */

?><!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<?php wp_head(); ?>
</head>

<body <?php body_class( is_front_page() ? 'homepage' : '' ); ?>>
<a class="skip-link" href="#main">Skip to content</a>
<?php wp_body_open(); ?>

<!-- HEADER-NAV:START -->
<header id="masthead">
	<div class="navbar container">
		<a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="navbar-brand" aria-label="<?php echo esc_attr( get_bloginfo( 'name' ) ); ?> homepage">
			<img class="navbar-brand__mark" src="<?php echo esc_url( get_theme_file_uri( 'img/mjp-logo.svg' ) ); ?>" alt="" width="56" height="50">
			<img class="navbar-brand__full" src="<?php echo esc_url( get_theme_file_uri( 'img/mjp-logo--full.svg' ) ); ?>" alt="" width="300" height="52">
		</a>

		<?php $lc_phone = lc_mjp2027_get_setting( 'phone' ); ?>
		<?php if ( $lc_phone ) { ?>
			<a class="navbar-call" href="tel:<?php echo esc_attr( parse_phone( $lc_phone ) ); ?>" aria-label="<?php echo esc_attr( 'Call ' . $lc_phone ); ?>"><?php echo lc_mjp2027_svg( 'phone' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></a>
		<?php } ?>

		<button class="navbar-toggler" type="button" aria-expanded="false" aria-controls="primary-menu" aria-label="Toggle navigation">
			<svg width="20" height="20" viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
				<path d="M2 5h16M2 10h16M2 15h16" />
			</svg>
		</button>

		<div class="navbar-collapse" id="primary-menu">
			<div class="navbar-contact">
				<span><?php echo lc_mjp2027_svg( 'mail' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?><?php echo do_shortcode( '[contact_email]' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span>
				<span><?php echo lc_mjp2027_svg( 'phone' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?><?php echo do_shortcode( '[contact_phone]' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span>
			</div>
			<nav aria-label="Primary navigation">
				<?php
				wp_nav_menu(
					array(
						'theme_location' => 'primary',
						'menu_class'     => 'navbar-nav',
						'container'      => false,
						'fallback_cb'    => false,
						'depth'          => 2,
						'walker'         => new LC_MJP_2027_Nav_Walker(),
					)
				);
				?>
			</nav>
		</div>
	</div>
</header>
<!-- HEADER-NAV:END -->

<main id="main">

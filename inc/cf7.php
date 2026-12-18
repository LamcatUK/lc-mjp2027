<?php
/**
 * Contact Form 7 behaviour carried over from the legacy theme: no autop, a
 * [honeypot] form tag (hidden field that must stay empty) and a signed
 * fill-time check that flags submissions made faster than a human could type.
 * The live form markup uses [honeypot your-website], so this must stay.
 *
 * @package lc-mjp2027
 */

defined( 'ABSPATH' ) || exit;

// No <p>/<br> wrapping inside CF7 forms.
add_filter( 'wpcf7_autop_or_not', '__return_false' );

add_action(
	'wpcf7_init',
	function () {
		wpcf7_add_form_tag(
			array( 'honeypot', 'honeypot*' ),
			'lc_mjp2027_cf7_honeypot_handler',
			array(
				'name-attr'    => true,
				'do-not-store' => true,
			)
		);
	}
);

/**
 * Render the honeypot field, visually hidden.
 *
 * @param WPCF7_FormTag $tag Form tag.
 * @return string
 */
function lc_mjp2027_cf7_honeypot_handler( $tag ) {
	if ( empty( $tag->name ) ) {
		return '';
	}

	$validation_error = wpcf7_get_validation_error( $tag->name );
	$class            = wpcf7_form_controls_class( $tag->type );

	if ( $validation_error ) {
		$class .= ' wpcf7-not-valid';
	}

	$message = $tag->get_option( 'message', '', true );

	$atts = wpcf7_format_atts(
		array(
			'class'        => $tag->get_class_option( $class ),
			'id'           => $tag->get_id_option(),
			'name'         => $tag->name,
			'type'         => 'text',
			'autocomplete' => 'off',
		)
	);

	return sprintf(
		'<span class="contact-field" style="position: fixed; top: 0; left: 0; margin: -1px; padding: 0; height: 1px; width: 1px; clip: rect(0 0 0 0); clip-path: inset(50%%); overflow: hidden; white-space: nowrap; border: 0;"><label><span>%1$s</span><input %2$s value="" tabindex="-1"></label>%3$s</span>',
		esc_html( $message ? $message : __( 'If you are human, leave this field blank.', 'lc-mjp2027' ) ),
		$atts, // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- wpcf7_format_atts() escapes.
		$validation_error // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- CF7 markup.
	);
}

add_filter( 'wpcf7_validate_honeypot', 'lc_mjp2027_cf7_honeypot_validate', 10, 2 );
add_filter( 'wpcf7_validate_honeypot*', 'lc_mjp2027_cf7_honeypot_validate', 10, 2 );

/**
 * Reject the submission if the honeypot was filled in.
 *
 * @param WPCF7_Validation $result Validation result.
 * @param WPCF7_FormTag    $tag    Form tag.
 * @return WPCF7_Validation
 */
function lc_mjp2027_cf7_honeypot_validate( $result, $tag ) {
	// CF7 verifies its own nonce before validation runs.
	// phpcs:ignore WordPress.Security.NonceVerification.Missing
	$value = isset( $_POST[ $tag->name ] ) ? sanitize_text_field( wp_unslash( $_POST[ $tag->name ] ) ) : '';

	if ( '' !== $value ) {
		$result->invalidate( $tag, __( 'Spam detected.', 'lc-mjp2027' ) );
	}

	return $result;
}

/**
 * Add a signed "form issued at" timestamp to every CF7 form.
 *
 * @param array $hidden_fields Existing hidden fields.
 * @return array
 */
function lc_mjp2027_cf7_add_timing_fields( $hidden_fields ) {
	$issued_at = (string) time();

	$hidden_fields['_lc_cf7_issued_at']  = $issued_at;
	$hidden_fields['_lc_cf7_issued_sig'] = hash_hmac( 'sha256', $issued_at, wp_salt( 'auth' ) );

	return $hidden_fields;
}
add_filter( 'wpcf7_form_hidden_fields', 'lc_mjp2027_cf7_add_timing_fields' );

/**
 * Flag a submission as spam if the timestamp is missing, forged, or too recent.
 *
 * @param bool $spam Existing spam decision.
 * @return bool
 */
function lc_mjp2027_cf7_fill_time_spam_filter( $spam ) {
	if ( $spam ) {
		return true;
	}

	$minimum_seconds = (int) apply_filters( 'lc_cf7_minimum_fill_seconds', 4 );

	// CF7 verifies its own nonce before this runs.
	// phpcs:ignore WordPress.Security.NonceVerification.Missing
	$issued_at = isset( $_POST['_lc_cf7_issued_at'] ) ? sanitize_text_field( wp_unslash( $_POST['_lc_cf7_issued_at'] ) ) : '';
	// phpcs:ignore WordPress.Security.NonceVerification.Missing
	$issued_sig = isset( $_POST['_lc_cf7_issued_sig'] ) ? sanitize_text_field( wp_unslash( $_POST['_lc_cf7_issued_sig'] ) ) : '';

	if ( '' === $issued_at || '' === $issued_sig || ! ctype_digit( $issued_at ) || ! preg_match( '/^[a-f0-9]{64}$/', $issued_sig ) ) {
		return true;
	}

	if ( ! hash_equals( hash_hmac( 'sha256', $issued_at, wp_salt( 'auth' ) ), $issued_sig ) ) {
		return true;
	}

	return ( time() - (int) $issued_at ) < $minimum_seconds;
}
add_filter( 'wpcf7_spam', 'lc_mjp2027_cf7_fill_time_spam_filter' );

/*
 * Load Contact Form 7's CSS and JS only on pages that actually print a form.
 */
add_filter( 'wpcf7_load_js', '__return_false' );
add_filter( 'wpcf7_load_css', '__return_false' );

/**
 * Enqueue them when the form shortcode runs.
 *
 * @param mixed  $output Short-circuit value, passed through untouched.
 * @param string $tag    Shortcode name.
 * @return mixed
 */
function lc_mjp2027_cf7_assets_on_demand( $output, $tag ) {
	if ( ( 'contact-form-7' === $tag || 'contact-form' === $tag ) && function_exists( 'wpcf7_enqueue_scripts' ) ) {
		wpcf7_enqueue_scripts();
		wpcf7_enqueue_styles();
	}
	return $output;
}
add_filter( 'pre_do_shortcode_tag', 'lc_mjp2027_cf7_assets_on_demand', 10, 2 );

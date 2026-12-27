<?php
/**
 * Built-in newsletter sign-up (no plugin needed): nonce, honeypot, per-IP rate
 * limit, strict email validation. The address is emailed to the site owner.
 * Paste a form-plugin shortcode in Customizer > Footer to replace it.
 *
 * @package PoojaVidhi
 */

defined( 'ABSPATH' ) || exit;

/**
 * Class PV_Newsletter
 */
class PV_Newsletter {

	const ACTION    = 'pv_newsletter';
	const MAX_HOURLY = 5;

	/**
	 * Register hooks.
	 *
	 * @return void
	 */
	public static function init() {
		add_action( 'admin_post_nopriv_' . self::ACTION, array( __CLASS__, 'handle' ) );
		add_action( 'admin_post_' . self::ACTION, array( __CLASS__, 'handle' ) );
	}

	/**
	 * Client IP (validated), '' when unknown.
	 *
	 * @return string
	 */
	private static function ip() {
		$ip = isset( $_SERVER['REMOTE_ADDR'] ) ? sanitize_text_field( wp_unslash( $_SERVER['REMOTE_ADDR'] ) ) : '';
		return filter_var( $ip, FILTER_VALIDATE_IP ) ? $ip : '';
	}

	/**
	 * Redirect back with a status flag and stop.
	 *
	 * @param string $status ok|invalid|error|limit.
	 * @return void
	 */
	private static function done( $status ) {
		$back = wp_get_referer() ? wp_get_referer() : home_url( '/' );
		$back = wp_validate_redirect( remove_query_arg( 'pv_sub', $back ), home_url( '/' ) );
		wp_safe_redirect( add_query_arg( 'pv_sub', $status, $back ) . '#newsletter' );
		exit;
	}

	/**
	 * Handle the form post.
	 *
	 * @return void
	 */
	public static function handle() {
		$nonce = isset( $_POST['pv_nonce'] ) ? sanitize_text_field( wp_unslash( $_POST['pv_nonce'] ) ) : '';
		if ( ! $nonce || ! wp_verify_nonce( $nonce, self::ACTION ) ) {
			self::done( 'error' );
		}
		if ( ! empty( $_POST['pv_website'] ) ) { // Honeypot: pretend success.
			self::done( 'ok' );
		}

		$key   = 'pv_nl_' . md5( self::ip() );
		$count = (int) get_transient( $key );
		if ( $count >= self::MAX_HOURLY ) {
			self::done( 'limit' );
		}
		set_transient( $key, $count + 1, HOUR_IN_SECONDS );

		$email = isset( $_POST['pv_email'] ) ? sanitize_email( wp_unslash( $_POST['pv_email'] ) ) : '';
		if ( ! is_email( $email ) ) {
			self::done( 'invalid' );
		}

		$to = sanitize_email( (string) pv_option( 'newsletter_notify_email' ) );
		if ( ! is_email( $to ) ) {
			$to = get_option( 'admin_email' );
		}
		wp_mail(
			$to,
			sprintf( '[%s] New newsletter subscriber', wp_specialchars_decode( get_bloginfo( 'name' ), ENT_QUOTES ) ),
			"New subscriber:\n" . $email
		);
		self::done( 'ok' );
	}
}

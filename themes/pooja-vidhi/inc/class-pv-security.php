<?php
/**
 * Theme-level WordPress hardening. Every behaviour can be switched off with a
 * filter from a child theme (see each method).
 *
 * @package PoojaVidhi
 */

defined( 'ABSPATH' ) || exit;

/**
 * Class PV_Security
 */
class PV_Security {

	/**
	 * Register hooks.
	 *
	 * @return void
	 */
	public static function init() {
		remove_action( 'wp_head', 'wp_generator' );
		add_filter( 'the_generator', '__return_empty_string' );
		remove_action( 'wp_head', 'wlwmanifest_link' );
		remove_action( 'wp_head', 'rsd_link' );

		add_action( 'send_headers', array( __CLASS__, 'security_headers' ) );
		add_action( 'template_redirect', array( __CLASS__, 'block_author_enumeration' ), 1 );
		add_filter( 'rest_endpoints', array( __CLASS__, 'hide_users_endpoint' ) );
		add_filter( 'xmlrpc_enabled', array( __CLASS__, 'xmlrpc_enabled' ) );
		add_filter( 'login_errors', array( __CLASS__, 'generic_login_error' ) );
		add_filter( 'wp_headers', array( __CLASS__, 'remove_pingback_header' ) );
	}

	/**
	 * Send defensive HTTP headers on front-end responses.
	 * Filter `pv_security_headers` (array) to change or empty the list.
	 *
	 * @return void
	 */
	public static function security_headers() {
		if ( is_admin() || headers_sent() ) {
			return;
		}
		$headers = apply_filters(
			'pv_security_headers',
			array(
				'X-Content-Type-Options' => 'nosniff',
				'X-Frame-Options'        => 'SAMEORIGIN',
				'Referrer-Policy'        => 'strict-origin-when-cross-origin',
				'Permissions-Policy'     => 'camera=(), microphone=(), geolocation=()',
			)
		);
		foreach ( (array) $headers as $name => $value ) {
			header( sanitize_text_field( $name ) . ': ' . sanitize_text_field( $value ) );
		}
	}

	/**
	 * Stop username discovery through /?author=1 and author archives.
	 * Disable with: add_filter( 'pv_block_user_enumeration', '__return_false' );
	 *
	 * @return void
	 */
	public static function block_author_enumeration() {
		if ( ! apply_filters( 'pv_block_user_enumeration', true ) || is_user_logged_in() ) {
			return;
		}
		if ( isset( $_GET['author'] ) || is_author() ) { // phpcs:ignore WordPress.Security.NonceVerification -- read-only check.
			wp_safe_redirect( home_url( '/' ), 301 );
			exit;
		}
	}

	/**
	 * Hide the public REST users list from anonymous visitors.
	 *
	 * @param array $endpoints REST endpoints.
	 * @return array
	 */
	public static function hide_users_endpoint( $endpoints ) {
		if ( apply_filters( 'pv_block_user_enumeration', true ) && ! is_user_logged_in() ) {
			unset( $endpoints['/wp/v2/users'], $endpoints['/wp/v2/users/(?P<id>[\d]+)'] );
		}
		return $endpoints;
	}

	/**
	 * XML-RPC is off by default (a common brute-force target).
	 * Enable with: add_filter( 'pv_enable_xmlrpc', '__return_true' );
	 *
	 * @param bool $enabled Current value.
	 * @return bool
	 */
	public static function xmlrpc_enabled( $enabled ) {
		return (bool) apply_filters( 'pv_enable_xmlrpc', false ) ? $enabled : false;
	}

	/**
	 * Do not reveal whether the username or the password was wrong.
	 *
	 * @return string
	 */
	public static function generic_login_error() {
		return esc_html__( 'Login failed. Please check your details and try again.', 'pooja-vidhi' );
	}

	/**
	 * Remove the X-Pingback header.
	 *
	 * @param array $headers Headers.
	 * @return array
	 */
	public static function remove_pingback_header( $headers ) {
		unset( $headers['X-Pingback'] );
		return $headers;
	}
}

<?php
/**
 * Structured data (schema.org HowTo) for single Pooja Vidhi pages.
 *
 * @package PoojaVidhi
 */

defined( 'ABSPATH' ) || exit;

/**
 * Class PV_Schema
 */
class PV_Schema {

	/**
	 * Register hooks.
	 *
	 * @return void
	 */
	public static function init() {
		add_action( 'wp_head', array( __CLASS__, 'print_howto' ), 30 );
	}

	/**
	 * Print JSON-LD for the current vidhi.
	 *
	 * @return void
	 */
	public static function print_howto() {
		if ( ! is_singular( PV_Post_Type::POST_TYPE ) ) {
			return;
		}
		$d = pv_vidhi_data( get_the_ID() );
		if ( empty( $d['steps'] ) ) {
			return;
		}

		$steps = array();
		foreach ( $d['steps'] as $i => $step ) {
			$steps[] = array(
				'@type'    => 'HowToStep',
				'position' => $i + 1,
				'name'     => (string) $step['title'],
				'text'     => wp_strip_all_tags( (string) $step['details'] ),
			);
		}
		$supplies = array();
		foreach ( pv_lines( $d['samagri'] ) as $line ) {
			$supplies[] = array(
				'@type' => 'HowToSupply',
				'name'  => $line,
			);
		}
		$data = array(
			'@context'    => 'https://schema.org',
			'@type'       => 'HowTo',
			'name'        => get_the_title(),
			'description' => '' !== pv_subtitle( get_the_ID(), 'text' ) ? pv_subtitle( get_the_ID(), 'text' ) : wp_strip_all_tags( get_the_excerpt() ),
			'url'         => get_permalink(),
			'step'        => $steps,
		);
		if ( $supplies ) {
			$data['supply'] = $supplies;
		}
		$minutes = PV_Reading_Time::minutes( get_the_ID() );
		if ( $minutes ) {
			$data['timeRequired'] = 'PT' . $minutes . 'M'; // Estimated time to read the guide.
		}
		if ( has_post_thumbnail() ) {
			$data['image'] = get_the_post_thumbnail_url( get_the_ID(), 'large' );
		}

		echo '<script type="application/ld+json">' . wp_json_encode( apply_filters( 'pv_howto_schema', $data ), JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_HEX_TAG | JSON_HEX_AMP ) . "</script>\n"; // phpcs:ignore WordPress.Security.EscapeOutput -- JSON encoded with HEX_TAG/HEX_AMP.
	}
}

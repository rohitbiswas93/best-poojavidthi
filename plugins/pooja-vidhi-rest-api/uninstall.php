<?php
/**
 * Uninstall: remove the plugin's settings and cached responses.
 *
 * @package PoojaVidhiAPI
 */

defined( 'WP_UNINSTALL_PLUGIN' ) || exit;

delete_option( 'pvapi_settings' );
delete_option( 'pvapi_cache_version' );

global $wpdb;
// phpcs:ignore WordPress.DB.DirectDatabaseQuery
$wpdb->query( "DELETE FROM {$wpdb->options} WHERE option_name LIKE '\_transient\_pvapi\_%' OR option_name LIKE '\_transient\_timeout\_pvapi\_%'" );

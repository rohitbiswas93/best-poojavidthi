<?php
/**
 * Settings: option storage, defaults and the Settings > Pooja Vidhi API screen.
 *
 * @package PoojaVidhiAPI
 */

defined( 'ABSPATH' ) || exit;

/**
 * Class PVAPI_Settings
 *
 * One serialised option (`pvapi_settings`). Read values with PVAPI_Settings::get().
 */
class PVAPI_Settings {

	/** Option name. */
	const OPTION = 'pvapi_settings';

	/** Admin page slug. */
	const PAGE = 'pooja-vidhi-api';

	/**
	 * Default settings.
	 *
	 * @return array<string,mixed>
	 */
	public static function defaults() {
		$groups = array();
		foreach ( array_keys( PVAPI_Plugin::controllers() ) as $group ) {
			$groups[ $group ] = 1;
		}
		return array(
			'groups'       => $groups,
			'require_key'  => 0,
			'api_key'      => '',
			'cors_origins' => '*',
			'cache_ttl'    => 300,
			'per_page'     => 10,
			'max_per_page' => 50,
		);
	}

	/**
	 * Create the default option (and an API key) on activation.
	 *
	 * @return void
	 */
	public static function on_activate() {
		$settings = get_option( self::OPTION );
		if ( ! is_array( $settings ) ) {
			$settings = self::defaults();
		}
		if ( empty( $settings['api_key'] ) ) {
			$settings['api_key'] = self::generate_key();
		}
		update_option( self::OPTION, $settings, false );
	}

	/**
	 * Hook the admin screen.
	 *
	 * @return void
	 */
	public static function init() {
		add_action( 'admin_menu', array( __CLASS__, 'menu' ) );
		add_action( 'admin_post_pvapi_save', array( __CLASS__, 'save' ) );
		add_action( 'admin_post_pvapi_clear_cache', array( __CLASS__, 'clear_cache' ) );
		add_filter( 'plugin_action_links_pooja-vidhi-rest-api/pooja-vidhi-rest-api.php', array( __CLASS__, 'action_links' ) );
	}

	/**
	 * Read a setting (merged with defaults).
	 *
	 * @param string $key Setting key.
	 * @return mixed
	 */
	public static function get( $key ) {
		$settings = wp_parse_args( (array) get_option( self::OPTION, array() ), self::defaults() );
		return isset( $settings[ $key ] ) ? $settings[ $key ] : null;
	}

	/**
	 * A new random API key (32 hex characters).
	 *
	 * @return string
	 */
	public static function generate_key() {
		return bin2hex( random_bytes( 16 ) );
	}

	/**
	 * Add a "Settings" link on the Plugins screen.
	 *
	 * @param string[] $links Existing links.
	 * @return string[]
	 */
	public static function action_links( $links ) {
		array_unshift( $links, '<a href="' . esc_url( admin_url( 'options-general.php?page=' . self::PAGE ) ) . '">' . esc_html__( 'Settings', 'pooja-vidhi-api' ) . '</a>' );
		return $links;
	}

	/**
	 * Add the Settings > Pooja Vidhi API page.
	 *
	 * @return void
	 */
	public static function menu() {
		add_options_page( __( 'Pooja Vidhi API', 'pooja-vidhi-api' ), __( 'Pooja Vidhi API', 'pooja-vidhi-api' ), 'manage_options', self::PAGE, array( __CLASS__, 'render' ) );
	}

	/**
	 * Save the settings form (nonce + capability checked, every value sanitised).
	 *
	 * @return void
	 */
	public static function save() {
		if ( ! current_user_can( 'manage_options' ) ) {
			wp_die( esc_html__( 'You are not allowed to do this.', 'pooja-vidhi-api' ), '', array( 'response' => 403 ) );
		}
		check_admin_referer( 'pvapi_save', 'pvapi_nonce' );

		$current = wp_parse_args( (array) get_option( self::OPTION, array() ), self::defaults() );
		$groups  = array();
		$posted  = isset( $_POST['groups'] ) && is_array( $_POST['groups'] ) ? array_map( 'sanitize_key', array_keys( wp_unslash( $_POST['groups'] ) ) ) : array(); // phpcs:ignore WordPress.Security.ValidatedSanitizedInput
		foreach ( array_keys( PVAPI_Plugin::controllers() ) as $group ) {
			$groups[ $group ] = in_array( $group, $posted, true ) ? 1 : 0;
		}

		$origins = isset( $_POST['cors_origins'] ) ? sanitize_text_field( wp_unslash( $_POST['cors_origins'] ) ) : '*';
		$list    = array();
		foreach ( preg_split( '/[\s,]+/', $origins, -1, PREG_SPLIT_NO_EMPTY ) as $origin ) {
			$origin = '*' === $origin ? '*' : esc_url_raw( rtrim( $origin, '/' ) );
			if ( $origin ) {
				$list[] = $origin;
			}
		}

		$current['groups']       = $groups;
		$current['require_key']  = isset( $_POST['require_key'] ) ? 1 : 0;
		$current['cors_origins'] = $list ? implode( ', ', $list ) : '*';
		$current['cache_ttl']    = isset( $_POST['cache_ttl'] ) ? max( 0, min( 86400, (int) $_POST['cache_ttl'] ) ) : 300;
		$current['max_per_page'] = isset( $_POST['max_per_page'] ) ? max( 5, min( 200, (int) $_POST['max_per_page'] ) ) : 50;
		$current['per_page']     = isset( $_POST['per_page'] ) ? max( 1, min( $current['max_per_page'], (int) $_POST['per_page'] ) ) : 10;
		if ( isset( $_POST['regenerate_key'] ) || empty( $current['api_key'] ) ) {
			$current['api_key'] = self::generate_key();
		}

		update_option( self::OPTION, $current, false );
		PVAPI_Cache::flush();
		wp_safe_redirect( add_query_arg( array( 'page' => self::PAGE, 'saved' => 1 ), admin_url( 'options-general.php' ) ) );
		exit;
	}

	/**
	 * Clear cached API responses.
	 *
	 * @return void
	 */
	public static function clear_cache() {
		if ( ! current_user_can( 'manage_options' ) ) {
			wp_die( esc_html__( 'You are not allowed to do this.', 'pooja-vidhi-api' ), '', array( 'response' => 403 ) );
		}
		check_admin_referer( 'pvapi_clear_cache', 'pvapi_nonce' );
		PVAPI_Cache::flush();
		wp_safe_redirect( add_query_arg( array( 'page' => self::PAGE, 'cleared' => 1 ), admin_url( 'options-general.php' ) ) );
		exit;
	}

	/**
	 * Human labels of the endpoint groups.
	 *
	 * @return array<string,string>
	 */
	private static function group_labels() {
		return array(
			'site'      => __( 'Site info (always on)', 'pooja-vidhi-api' ),
			'vidhis'    => __( 'Pooja vidhis', 'pooja-vidhi-api' ),
			'temples'   => __( 'Temples (+ types, states, nearby search)', 'pooja-vidhi-api' ),
			'ekadashi'  => __( 'Ekadashi (24 Ekadashis, next, guide)', 'pooja-vidhi-api' ),
			'festivals' => __( 'Festival calendar', 'pooja-vidhi-api' ),
			'pages'     => __( 'Page content (about, services, gallery, FAQ...)', 'pooja-vidhi-api' ),
			'menus'     => __( 'Menus', 'pooja-vidhi-api' ),
			'search'    => __( 'Search across everything', 'pooja-vidhi-api' ),
			'openapi'   => __( 'OpenAPI description (always on)', 'pooja-vidhi-api' ),
		);
	}

	/**
	 * Render the settings screen: options, API key, endpoint list and examples.
	 *
	 * @return void
	 */
	public static function render() {
		if ( ! current_user_can( 'manage_options' ) ) {
			return;
		}
		$s    = wp_parse_args( (array) get_option( self::OPTION, array() ), self::defaults() );
		$base = rest_url( PVAPI_NAMESPACE );
		?>
		<div class="wrap">
			<h1><?php esc_html_e( 'Pooja Vidhi REST API', 'pooja-vidhi-api' ); ?></h1>
			<?php if ( isset( $_GET['saved'] ) ) : // phpcs:ignore WordPress.Security.NonceVerification ?>
				<div class="notice notice-success is-dismissible"><p><?php esc_html_e( 'Settings saved and cache cleared.', 'pooja-vidhi-api' ); ?></p></div>
			<?php elseif ( isset( $_GET['cleared'] ) ) : // phpcs:ignore WordPress.Security.NonceVerification ?>
				<div class="notice notice-success is-dismissible"><p><?php esc_html_e( 'Cache cleared.', 'pooja-vidhi-api' ); ?></p></div>
			<?php endif; ?>

			<p><?php esc_html_e( 'Base URL', 'pooja-vidhi-api' ); ?>: <code><?php echo esc_html( $base ); ?></code>
				&middot; <a href="<?php echo esc_url( $base . '/openapi' ); ?>" target="_blank" rel="noopener"><?php esc_html_e( 'OpenAPI JSON', 'pooja-vidhi-api' ); ?></a>
				&middot; <a href="<?php echo esc_url( $base . '/site' ); ?>" target="_blank" rel="noopener"><?php esc_html_e( 'Try /site', 'pooja-vidhi-api' ); ?></a></p>

			<form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
				<input type="hidden" name="action" value="pvapi_save">
				<?php wp_nonce_field( 'pvapi_save', 'pvapi_nonce' ); ?>
				<table class="form-table" role="presentation"><tbody>
					<tr><th scope="row"><?php esc_html_e( 'Endpoint groups', 'pooja-vidhi-api' ); ?></th><td>
						<?php foreach ( self::group_labels() as $group => $label ) : ?>
							<label style="display:block;margin-bottom:4px"><input type="checkbox" name="groups[<?php echo esc_attr( $group ); ?>]" value="1" <?php checked( ! empty( $s['groups'][ $group ] ) || in_array( $group, array( 'site', 'openapi' ), true ) ); ?> <?php disabled( in_array( $group, array( 'site', 'openapi' ), true ) ); ?>> <?php echo esc_html( $label ); ?></label>
						<?php endforeach; ?>
					</td></tr>
					<tr><th scope="row"><?php esc_html_e( 'Require an API key', 'pooja-vidhi-api' ); ?></th><td>
						<label><input type="checkbox" name="require_key" value="1" <?php checked( ! empty( $s['require_key'] ) ); ?>> <?php esc_html_e( 'Only requests that send the key below are answered (recommended for private apps).', 'pooja-vidhi-api' ); ?></label>
						<p><code><?php echo esc_html( $s['api_key'] ); ?></code></p>
						<label><input type="checkbox" name="regenerate_key" value="1"> <?php esc_html_e( 'Generate a new key when saving', 'pooja-vidhi-api' ); ?></label>
						<p class="description"><?php esc_html_e( 'Send it as the header X-PV-API-Key. A key used in a mobile app can be extracted, so treat it as a spam filter, not a secret.', 'pooja-vidhi-api' ); ?></p>
					</td></tr>
					<tr><th scope="row"><label for="cors"><?php esc_html_e( 'Allowed origins (CORS)', 'pooja-vidhi-api' ); ?></label></th><td>
						<input type="text" id="cors" class="regular-text" name="cors_origins" value="<?php echo esc_attr( $s['cors_origins'] ); ?>">
						<p class="description"><?php esc_html_e( 'Use * for any website, or a comma-separated list such as https://app.example.com, https://example.com.', 'pooja-vidhi-api' ); ?></p>
					</td></tr>
					<tr><th scope="row"><label for="ttl"><?php esc_html_e( 'Cache (seconds)', 'pooja-vidhi-api' ); ?></label></th><td>
						<input type="number" id="ttl" class="small-text" name="cache_ttl" min="0" max="86400" value="<?php echo esc_attr( $s['cache_ttl'] ); ?>">
						<p class="description"><?php esc_html_e( '0 turns the cache off. The cache is emptied automatically when you edit content.', 'pooja-vidhi-api' ); ?></p>
					</td></tr>
					<tr><th scope="row"><label for="pp"><?php esc_html_e( 'Items per page', 'pooja-vidhi-api' ); ?></label></th><td>
						<input type="number" id="pp" class="small-text" name="per_page" min="1" max="200" value="<?php echo esc_attr( $s['per_page'] ); ?>"> <?php esc_html_e( 'default,', 'pooja-vidhi-api' ); ?>
						<input type="number" class="small-text" name="max_per_page" min="5" max="200" value="<?php echo esc_attr( $s['max_per_page'] ); ?>"> <?php esc_html_e( 'maximum', 'pooja-vidhi-api' ); ?>
					</td></tr>
				</tbody></table>
				<?php submit_button( __( 'Save settings', 'pooja-vidhi-api' ) ); ?>
			</form>

			<form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>" style="margin-bottom:2rem">
				<input type="hidden" name="action" value="pvapi_clear_cache">
				<?php wp_nonce_field( 'pvapi_clear_cache', 'pvapi_nonce' ); ?>
				<?php submit_button( __( 'Clear cached responses', 'pooja-vidhi-api' ), 'secondary', 'submit', false ); ?>
			</form>

			<h2><?php esc_html_e( 'Endpoints', 'pooja-vidhi-api' ); ?></h2>
			<table class="widefat striped" style="max-width:980px"><thead><tr><th><?php esc_html_e( 'Route', 'pooja-vidhi-api' ); ?></th><th><?php esc_html_e( 'What it returns', 'pooja-vidhi-api' ); ?></th></tr></thead><tbody>
				<?php foreach ( PVAPI_Openapi_Controller::summary() as $route => $text ) : ?>
					<tr><td><code>GET <?php echo esc_html( $route ); ?></code></td><td><?php echo esc_html( $text ); ?></td></tr>
				<?php endforeach; ?>
			</tbody></table>

			<h2><?php esc_html_e( 'Examples', 'pooja-vidhi-api' ); ?></h2>
			<pre style="background:#1d2327;color:#f0f0f1;padding:14px;border-radius:6px;max-width:980px;overflow:auto">curl "<?php echo esc_html( $base ); ?>/temples?type=jyotirlinga&amp;per_page=5"
curl "<?php echo esc_html( $base ); ?>/temples?near=25.31,83.01&amp;radius=300"
curl "<?php echo esc_html( $base ); ?>/ekadashi/next"
curl "<?php echo esc_html( $base ); ?>/search?q=shiva"
curl -H "X-PV-API-Key: <?php echo esc_html( $s['api_key'] ); ?>" "<?php echo esc_html( $base ); ?>/vidhis/ekadashi-vrat-vidhi"</pre>
		</div>
		<?php
	}
}

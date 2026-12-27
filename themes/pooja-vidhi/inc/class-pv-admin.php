<?php
/**
 * Admin helpers: field assets, setup page under Tools, plugin notice.
 *
 * @package PoojaVidhi
 */

defined( 'ABSPATH' ) || exit;

/**
 * Class PV_Admin
 */
class PV_Admin {

	const PAGE_SLUG     = 'pv-setup';
	const SETTINGS_SLUG = 'pv-settings';
	const SAVE_ACTION   = 'pv_save_settings';

	/**
	 * Register hooks.
	 *
	 * @return void
	 */
	public static function init() {
		add_action( 'admin_menu', array( __CLASS__, 'menu' ) );
		add_action( 'admin_enqueue_scripts', array( __CLASS__, 'assets' ) );
		add_action( 'admin_notices', array( __CLASS__, 'notices' ) );
		add_action( 'admin_post_' . self::SAVE_ACTION, array( __CLASS__, 'save_settings' ) );
	}

	/**
	 * Enqueue the field UI (tabs, repeaters, media pickers). Vanilla JS, no jQuery.
	 *
	 * @return void
	 */
	public static function enqueue_field_assets() {
		wp_enqueue_media();
		wp_enqueue_style( 'pv-admin', PV_Assets::uri( 'assets/admin/admin.css' ), array(), PV_Assets::ver( 'assets/admin/admin.css' ) );
		wp_enqueue_script(
			'pv-admin',
			PV_Assets::uri( 'assets/admin/admin.js' ),
			array(),
			PV_Assets::ver( 'assets/admin/admin.js' ),
			array(
				'in_footer' => true,
				'strategy'  => 'defer',
			)
		);
		// Select2 (bundled, no CDN) for the multi-select fields; needs the jQuery WordPress loads in the admin.
		wp_enqueue_style( 'pv-select2', PV_Assets::uri( 'assets/vendor/select2/select2.min.css' ), array(), '4.0.13' );
		wp_enqueue_script( 'pv-select2', PV_Assets::uri( 'assets/vendor/select2/select2.min.js' ), array( 'jquery' ), '4.0.13', true );
		wp_enqueue_script( 'pv-select2-init', PV_Assets::uri( 'assets/admin/select2-init.js' ), array( 'jquery', 'pv-select2' ), PV_Assets::ver( 'assets/admin/select2-init.js' ), true );
		wp_localize_script(
			'pv-admin',
			'pvAdmin',
			array(
				'chooseFile'  => __( 'Choose a file', 'pooja-vidhi' ),
				'chooseImage' => __( 'Choose an image', 'pooja-vidhi' ),
				'use'         => __( 'Use this', 'pooja-vidhi' ),
			)
		);
	}

	/**
	 * Load the field assets on the screens that use them.
	 *
	 * @param string $hook Admin hook.
	 * @return void
	 */
	public static function assets( $hook ) {
		if ( false !== strpos( (string) $hook, self::SETTINGS_SLUG ) ) {
			self::enqueue_field_assets();
			return;
		}
		if ( ! in_array( $hook, array( 'post.php', 'post-new.php' ), true ) ) {
			return;
		}
		$screen = get_current_screen();
		if ( $screen && in_array( $screen->post_type, array( PV_Post_Type::POST_TYPE, 'page' ), true ) ) {
			self::enqueue_field_assets();
		}
	}

	/**
	 * Tools > Pooja Vidhi Setup.
	 *
	 * @return void
	 */
	public static function menu() {
		add_menu_page(
			__( 'Pooja Vidhi Theme Settings', 'pooja-vidhi' ),
			__( 'Pooja Vidhi', 'pooja-vidhi' ),
			'edit_theme_options',
			self::SETTINGS_SLUG,
			array( __CLASS__, 'render_settings' ),
			'dashicons-art',
			3
		);
		add_submenu_page( self::SETTINGS_SLUG, __( 'Theme Settings', 'pooja-vidhi' ), __( 'Theme Settings', 'pooja-vidhi' ), 'edit_theme_options', self::SETTINGS_SLUG, array( __CLASS__, 'render_settings' ) );
		add_submenu_page( self::SETTINGS_SLUG, __( 'Page Content', 'pooja-vidhi' ), __( 'Page Content', 'pooja-vidhi' ), 'edit_pages', 'edit.php?post_type=page' );
		add_submenu_page( self::SETTINGS_SLUG, __( 'Pooja Vidhis', 'pooja-vidhi' ), __( 'Pooja Vidhis', 'pooja-vidhi' ), 'edit_posts', 'edit.php?post_type=' . PV_Post_Type::POST_TYPE );
		add_submenu_page( self::SETTINGS_SLUG, __( 'Menus', 'pooja-vidhi' ), __( 'Menus', 'pooja-vidhi' ), 'edit_theme_options', 'nav-menus.php' );
		add_submenu_page( self::SETTINGS_SLUG, __( 'Demo Content Setup', 'pooja-vidhi' ), __( 'Demo Content Setup', 'pooja-vidhi' ), 'manage_options', 'tools.php?page=' . self::PAGE_SLUG );

		add_management_page(
			__( 'Pooja Vidhi Setup', 'pooja-vidhi' ),
			__( 'Pooja Vidhi Setup', 'pooja-vidhi' ),
			'manage_options',
			self::PAGE_SLUG,
			array( __CLASS__, 'render_page' )
		);
	}

	/**
	 * Setup page.
	 *
	 * @return void
	 */
	public static function render_page() {
		if ( ! current_user_can( 'manage_options' ) ) {
			return;
		}
		$count = (int) wp_count_posts( PV_Post_Type::POST_TYPE )->publish;
		?>
		<div class="wrap">
			<h1><?php esc_html_e( 'Pooja Vidhi Setup', 'pooja-vidhi' ); ?></h1>
			<?php if ( isset( $_GET['pv_done'] ) ) : // phpcs:ignore WordPress.Security.NonceVerification ?>
				<div class="notice notice-success is-dismissible"><p><?php esc_html_e( 'Demo content, pages and menus are in place.', 'pooja-vidhi' ); ?></p></div>
			<?php endif; ?>
			<table class="widefat striped" style="max-width:640px">
				<tbody>
					<tr><td><?php esc_html_e( 'Published pooja vidhis', 'pooja-vidhi' ); ?></td><td><?php echo esc_html( (string) $count ); ?></td></tr>
					<tr><td><?php esc_html_e( 'Theme content version', 'pooja-vidhi' ); ?></td><td><?php echo esc_html( (string) get_option( PV_Installer::OPTION_VERSION, '—' ) ); ?></td></tr>
					<tr><td><?php esc_html_e( 'Contact Form 7', 'pooja-vidhi' ); ?></td><td><?php echo PV_Contact::is_active() ? esc_html__( 'Active', 'pooja-vidhi' ) : esc_html__( 'Not active', 'pooja-vidhi' ); ?></td></tr>
					<tr><td><?php esc_html_e( 'Contact form ID', 'pooja-vidhi' ); ?></td><td><?php echo esc_html( PV_Contact::form_id() ? (string) PV_Contact::form_id() : '—' ); ?></td></tr>
				</tbody>
			</table>
			<p><?php esc_html_e( 'Creates any missing pages, demo vidhis, terms, menus and the contact form. Existing content is never overwritten or duplicated.', 'pooja-vidhi' ); ?></p>
			<form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
				<input type="hidden" name="action" value="<?php echo esc_attr( PV_Installer::ACTION ); ?>">
				<?php wp_nonce_field( PV_Installer::ACTION ); ?>
				<?php submit_button( __( 'Install / complete demo content', 'pooja-vidhi' ) ); ?>
			</form>
		</div>
		<?php
	}

	/* ---------------------------------------------------------------------
	 * Theme Settings page (same options as the Customizer, one screen)
	 * ------------------------------------------------------------------ */

	/**
	 * Render the tabbed settings screen. The field list comes from PV_Customizer::sections(),
	 * so the Customizer and this page always show the same options.
	 *
	 * @return void
	 */
	public static function render_settings() {
		if ( ! current_user_can( 'edit_theme_options' ) ) {
			return;
		}
		$sections = PV_Customizer::sections();
		$defaults = pv_defaults();
		$current  = isset( $_GET['tab'] ) ? sanitize_key( wp_unslash( $_GET['tab'] ) ) : ''; // phpcs:ignore WordPress.Security.NonceVerification
		if ( 'dashboard' !== $current && ! isset( $sections[ $current ] ) ) {
			$current = 'dashboard';
		}
		$base = admin_url( 'admin.php?page=' . self::SETTINGS_SLUG );
		?>
		<div class="wrap pv-settings">
			<h1><?php esc_html_e( 'Pooja Vidhi Theme Settings', 'pooja-vidhi' ); ?></h1>
			<?php if ( isset( $_GET['pv_saved'] ) ) : // phpcs:ignore WordPress.Security.NonceVerification ?>
				<div class="notice notice-success is-dismissible"><p><?php esc_html_e( 'Settings saved.', 'pooja-vidhi' ); ?></p></div>
			<?php elseif ( isset( $_GET['pv_reset'] ) ) : // phpcs:ignore WordPress.Security.NonceVerification ?>
				<div class="notice notice-success is-dismissible"><p><?php esc_html_e( 'This tab was reset to the theme defaults.', 'pooja-vidhi' ); ?></p></div>
			<?php endif; ?>

			<nav class="nav-tab-wrapper">
				<a class="nav-tab<?php echo 'dashboard' === $current ? ' nav-tab-active' : ''; ?>" href="<?php echo esc_url( $base ); ?>"><?php esc_html_e( 'Overview', 'pooja-vidhi' ); ?></a>
				<?php foreach ( $sections as $id => $section ) : ?>
					<a class="nav-tab<?php echo $id === $current ? ' nav-tab-active' : ''; ?>" href="<?php echo esc_url( add_query_arg( 'tab', $id, $base ) ); ?>"><?php echo esc_html( trim( str_replace( 'Pooja Vidhi:', '', $section['title'] ) ) ); ?></a>
				<?php endforeach; ?>
			</nav>

			<?php if ( 'dashboard' === $current ) : ?>
				<?php self::render_overview(); ?>
			<?php else : ?>
				<form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>" class="pv-settings__form">
					<input type="hidden" name="action" value="<?php echo esc_attr( self::SAVE_ACTION ); ?>">
					<input type="hidden" name="pv_tab" value="<?php echo esc_attr( $current ); ?>">
					<?php wp_nonce_field( self::SAVE_ACTION, 'pv_settings_nonce' ); ?>
					<table class="form-table" role="presentation"><tbody>
					<?php foreach ( $sections[ $current ]['controls'] as $key => $def ) : ?>
						<?php
						$type  = $def[0];
						$label = $def[1];
						$extra = isset( $def[2] ) ? $def[2] : array();
						$dflt  = isset( $defaults['options'][ $key ] ) ? $defaults['options'][ $key ] : '';
						$value = get_theme_mod( $key, $dflt );
						$name  = 'pv_opt[' . $key . ']';
						$id    = 'pv-opt-' . $key;
						?>
						<tr>
							<th scope="row"><label for="<?php echo esc_attr( $id ); ?>"><?php echo esc_html( $label ); ?></label></th>
							<td><?php self::render_control( $type, $id, $name, $value, $extra ); ?></td>
						</tr>
					<?php endforeach; ?>
					</tbody></table>
					<p class="submit">
						<?php submit_button( __( 'Save changes', 'pooja-vidhi' ), 'primary', 'submit', false ); ?>
						<?php submit_button( __( 'Reset this tab to defaults', 'pooja-vidhi' ), 'secondary', 'pv_reset', false, array( 'onclick' => "return confirm('" . esc_js( __( 'Reset every option on this tab?', 'pooja-vidhi' ) ) . "');" ) ); ?>
						<a class="button" href="<?php echo esc_url( admin_url( 'customize.php' ) ); ?>"><?php esc_html_e( 'Open live preview (Customizer)', 'pooja-vidhi' ); ?></a>
					</p>
				</form>
			<?php endif; ?>
		</div>
		<?php
	}

	/**
	 * One option control.
	 *
	 * @param string $type  Control type.
	 * @param string $id    Element id.
	 * @param string $name  Input name.
	 * @param mixed  $value Current value.
	 * @param mixed  $extra Choices / min,max.
	 * @return void
	 */
	private static function render_control( $type, $id, $name, $value, $extra ) {
		switch ( $type ) {
			case 'checkbox':
				echo '<input type="hidden" name="' . esc_attr( $name ) . '" value="0"><label><input type="checkbox" id="' . esc_attr( $id ) . '" name="' . esc_attr( $name ) . '" value="1"' . checked( ! empty( $value ), true, false ) . '> ' . esc_html__( 'Enabled', 'pooja-vidhi' ) . '</label>';
				break;
			case 'color':
				echo '<input type="color" id="' . esc_attr( $id ) . '" name="' . esc_attr( $name ) . '" value="' . esc_attr( sanitize_hex_color( (string) $value ) ? $value : '#000000' ) . '"> <code>' . esc_html( (string) $value ) . '</code>';
				break;
			case 'textarea':
				echo '<textarea class="large-text" rows="3" id="' . esc_attr( $id ) . '" name="' . esc_attr( $name ) . '">' . esc_textarea( (string) $value ) . '</textarea>';
				break;
			case 'select':
				echo '<select id="' . esc_attr( $id ) . '" name="' . esc_attr( $name ) . '">';
				foreach ( (array) $extra as $opt => $label ) {
					echo '<option value="' . esc_attr( $opt ) . '"' . selected( (string) $value, (string) $opt, false ) . '>' . esc_html( $label ) . '</option>';
				}
				echo '</select>';
				break;
			case 'number':
				echo '<input type="number" class="small-text" id="' . esc_attr( $id ) . '" name="' . esc_attr( $name ) . '" value="' . esc_attr( (int) $value ) . '" min="' . esc_attr( isset( $extra[0] ) ? $extra[0] : 0 ) . '" max="' . esc_attr( isset( $extra[1] ) ? $extra[1] : 100 ) . '">';
				break;
			case 'image':
				echo '<div class="pv-media"><input type="url" class="regular-text" id="' . esc_attr( $id ) . '" name="' . esc_attr( $name ) . '" value="' . esc_attr( (string) $value ) . '" data-pv-media-input> <button type="button" class="button" data-pv-media-select>' . esc_html__( 'Choose image', 'pooja-vidhi' ) . '</button></div>';
				break;
			default:
				$html_type = in_array( $type, array( 'url', 'email' ), true ) ? $type : 'text';
				echo '<input type="' . esc_attr( $html_type ) . '" class="regular-text" id="' . esc_attr( $id ) . '" name="' . esc_attr( $name ) . '" value="' . esc_attr( (string) $value ) . '">';
		}
	}

	/**
	 * Overview tab: shortcuts to everything an editor can manage.
	 *
	 * @return void
	 */
	private static function render_overview() {
		$cards = array(
			array( __( 'Home page sections', 'pooja-vidhi' ), pv_home_id() ? get_edit_post_link( pv_home_id(), 'raw' ) : admin_url( 'options-reading.php' ), __( 'Hero slider, panchang, steps, mantras and booking banner.', 'pooja-vidhi' ) ),
			array( __( 'Pooja Vidhis', 'pooja-vidhi' ), admin_url( 'edit.php?post_type=' . PV_Post_Type::POST_TYPE ), __( 'Add or edit vidhis, samagri, mantras, aarti, katha and FAQs.', 'pooja-vidhi' ) ),
			array( __( 'Menus', 'pooja-vidhi' ), admin_url( 'nav-menus.php' ), __( 'Primary mega menu and footer menu.', 'pooja-vidhi' ) ),
			array( __( 'Colours, dark mode & scrollbar', 'pooja-vidhi' ), add_query_arg( 'tab', 'pv_appearance', admin_url( 'admin.php?page=' . self::SETTINGS_SLUG ) ), __( 'Brand colours, dark mode default and scrollbar colours.', 'pooja-vidhi' ) ),
			array( __( 'Header & footer', 'pooja-vidhi' ), add_query_arg( 'tab', 'pv_header', admin_url( 'admin.php?page=' . self::SETTINGS_SLUG ) ), __( 'Header button, search, footer text, contact and social links.', 'pooja-vidhi' ) ),
			array( __( 'Site logo & title', 'pooja-vidhi' ), admin_url( 'customize.php?autofocus[section]=title_tagline' ), __( 'Logo, site title and favicon.', 'pooja-vidhi' ) ),
		);
		?>
		<p><a class="button button-primary" href="<?php echo esc_url( get_theme_file_uri( 'docs/USER-GUIDE.html' ) ); ?>" target="_blank" rel="noopener"><?php esc_html_e( 'Open the user guide', 'pooja-vidhi' ); ?></a></p>
		<h2 class="title"><?php esc_html_e( 'Edit page content', 'pooja-vidhi' ); ?></h2>
		<p><?php esc_html_e( 'Each page template has its own content box on the page edit screen (banner, sections, photos, questions, temples, prices...).', 'pooja-vidhi' ); ?></p>
		<?php
		$templates = PV_Pages::templates();
		$pages     = get_posts(
			array(
				'post_type'      => 'page',
				'post_status'    => array( 'publish', 'draft', 'private' ),
				'posts_per_page' => 50,
				'orderby'        => 'title',
				'order'          => 'ASC',
				'no_found_rows'  => true,
			)
		);
		?>
		<table class="widefat striped" style="max-width:820px">
			<thead><tr><th><?php esc_html_e( 'Page', 'pooja-vidhi' ); ?></th><th><?php esc_html_e( 'Template', 'pooja-vidhi' ); ?></th><th></th></tr></thead>
			<tbody>
			<?php foreach ( $pages as $page ) : ?>
				<?php
				$slug  = (string) get_page_template_slug( $page );
				$label = array_search( $slug, $templates, true );
				$is_home = pv_home_id() === (int) $page->ID;
				?>
				<tr>
					<td><strong><?php echo esc_html( get_the_title( $page ) ); ?></strong></td>
					<td><?php echo esc_html( $is_home ? __( 'Home page sections', 'pooja-vidhi' ) : ( $label ? ucfirst( (string) $label ) : ( $slug ? basename( $slug, '.php' ) : __( 'Default', 'pooja-vidhi' ) ) ) ); ?></td>
					<td><a class="button button-small" href="<?php echo esc_url( get_edit_post_link( $page, 'raw' ) ); ?>"><?php esc_html_e( 'Edit content', 'pooja-vidhi' ); ?></a> <a class="button button-small" href="<?php echo esc_url( get_permalink( $page ) ); ?>" target="_blank" rel="noopener"><?php esc_html_e( 'View', 'pooja-vidhi' ); ?></a></td>
				</tr>
			<?php endforeach; ?>
			</tbody>
		</table>

		<h2 class="title" style="margin-top:2rem"><?php esc_html_e( 'Quick links', 'pooja-vidhi' ); ?></h2>
		<div style="display:grid;grid-template-columns:repeat(auto-fill,minmax(260px,1fr));gap:14px;max-width:820px">
			<?php foreach ( $cards as $card ) : ?>
				<a href="<?php echo esc_url( $card[1] ); ?>" class="card" style="padding:14px 16px;text-decoration:none;margin:0">
					<strong><?php echo esc_html( $card[0] ); ?></strong>
					<span style="display:block;color:#50575e;margin-top:4px"><?php echo esc_html( $card[2] ); ?></span>
				</a>
			<?php endforeach; ?>
		</div>
		<?php
	}

	/**
	 * Save (or reset) one settings tab. Capability + nonce checked, every value is
	 * sanitised with the same callback the Customizer uses.
	 *
	 * @return void
	 */
	public static function save_settings() {
		if ( ! current_user_can( 'edit_theme_options' ) ) {
			wp_die( esc_html__( 'You are not allowed to do this.', 'pooja-vidhi' ), '', array( 'response' => 403 ) );
		}
		check_admin_referer( self::SAVE_ACTION, 'pv_settings_nonce' );

		$tab      = isset( $_POST['pv_tab'] ) ? sanitize_key( wp_unslash( $_POST['pv_tab'] ) ) : '';
		$sections = PV_Customizer::sections();
		if ( ! isset( $sections[ $tab ] ) ) {
			wp_safe_redirect( admin_url( 'admin.php?page=' . self::SETTINGS_SLUG ) );
			exit;
		}
		$redirect = add_query_arg( 'tab', $tab, admin_url( 'admin.php?page=' . self::SETTINGS_SLUG ) );

		if ( isset( $_POST['pv_reset'] ) ) {
			foreach ( array_keys( $sections[ $tab ]['controls'] ) as $key ) {
				remove_theme_mod( $key );
			}
			wp_safe_redirect( add_query_arg( 'pv_reset', 1, $redirect ) );
			exit;
		}

		// Unslashed here; each value is sanitised by its control's callback below.
		$input = isset( $_POST['pv_opt'] ) && is_array( $_POST['pv_opt'] ) ? wp_unslash( $_POST['pv_opt'] ) : array(); // phpcs:ignore WordPress.Security.ValidatedSanitizedInput.InputNotSanitized
		foreach ( $sections[ $tab ]['controls'] as $key => $def ) {
			if ( ! array_key_exists( $key, $input ) ) {
				continue;
			}
			$extra = isset( $def[2] ) ? $def[2] : array();
			$clean = call_user_func( PV_Customizer::sanitizer( $def[0], $extra ), $input[ $key ] );
			set_theme_mod( $key, $clean );
		}
		wp_safe_redirect( add_query_arg( 'pv_saved', 1, $redirect ) );
		exit;
	}

	/**
	 * Recommend Contact Form 7 when it is missing.
	 *
	 * @return void
	 */
	public static function notices() {
		if ( PV_Contact::is_active() || ! current_user_can( 'install_plugins' ) ) {
			return;
		}
		$screen = get_current_screen();
		if ( ! $screen || ! in_array( $screen->id, array( 'dashboard', 'themes', 'tools_page_' . self::PAGE_SLUG, 'toplevel_page_' . self::SETTINGS_SLUG ), true ) ) {
			return;
		}
		$url = wp_nonce_url( self_admin_url( 'update.php?action=install-plugin&plugin=contact-form-7' ), 'install-plugin_contact-form-7' );
		printf(
			'<div class="notice notice-warning"><p>%1$s <a href="%2$s">%3$s</a></p></div>',
			esc_html__( 'Pooja Vidhi theme: the Contact Us page uses the Contact Form 7 plugin.', 'pooja-vidhi' ),
			esc_url( $url ),
			esc_html__( 'Install Contact Form 7', 'pooja-vidhi' )
		);
	}
}

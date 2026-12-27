<?php
/**
 * Contact Us integration with the Contact Form 7 plugin.
 *
 *  - Creates a ready-made, Bootstrap-styled form (when CF7 is active).
 *  - Honeypot spam check + extra server-side validation.
 *  - Loads CF7 CSS/JS only on pages that show a form.
 *  - Graceful fallback (email/phone) when CF7 is not installed.
 *
 * @package PoojaVidhi
 */

defined( 'ABSPATH' ) || exit;

/**
 * Class PV_Contact
 */
class PV_Contact {

	const OPTION_FORM_ID = 'pv_cf7_form_id';
	const TEMPLATE_FILE  = 'page-templates/template-contact.php';

	/**
	 * Register hooks.
	 *
	 * @return void
	 */
	public static function init() {
		add_filter( 'wpcf7_load_js', array( __CLASS__, 'load_assets' ) );
		add_filter( 'wpcf7_load_css', array( __CLASS__, 'load_assets' ) );
		add_filter( 'wpcf7_spam', array( __CLASS__, 'honeypot' ), 10, 2 );
		add_filter( 'wpcf7_validate_textarea*', array( __CLASS__, 'validate_message' ), 20, 2 );
		add_action( 'admin_init', array( __CLASS__, 'maybe_create_form' ) );
	}

	/**
	 * Is Contact Form 7 loaded?
	 *
	 * @return bool
	 */
	public static function is_active() {
		return class_exists( 'WPCF7_ContactForm' );
	}

	/**
	 * ID of the theme's form (0 when missing).
	 *
	 * @return int
	 */
	public static function form_id() {
		$id = (int) get_option( self::OPTION_FORM_ID );
		return ( $id && 'wpcf7_contact_form' === get_post_type( $id ) ) ? $id : 0;
	}

	/**
	 * Load CF7 assets only where needed.
	 * Return true from `pv_cf7_assets_everywhere` to restore the plugin default.
	 *
	 * @param bool $load Plugin default.
	 * @return bool
	 */
	public static function load_assets( $load ) {
		if ( apply_filters( 'pv_cf7_assets_everywhere', false ) ) {
			return $load;
		}
		if ( is_page_template( self::TEMPLATE_FILE ) ) {
			return true;
		}
		$post = is_singular() ? get_post() : null;
		return ( $post && has_shortcode( (string) $post->post_content, 'contact-form-7' ) );
	}

	/**
	 * Honeypot: bots fill the hidden "pv-website" field.
	 *
	 * @param bool                 $spam       Current verdict.
	 * @param WPCF7_Submission|null $submission Submission.
	 * @return bool
	 */
	public static function honeypot( $spam, $submission = null ) {
		if ( $spam || ! $submission || ! method_exists( $submission, 'get_posted_data' ) ) {
			return $spam;
		}
		$value = $submission->get_posted_data( 'pv-website' );
		return ! empty( $value );
	}

	/**
	 * Require a meaningful message (min 10 characters).
	 *
	 * @param WPCF7_Validation $result Validation result.
	 * @param WPCF7_FormTag    $tag    Form tag.
	 * @return WPCF7_Validation
	 */
	public static function validate_message( $result, $tag ) {
		if ( 'your-message' !== $tag->name ) {
			return $result;
		}
		// CF7 verifies its own nonce/session before validating.
		$message = isset( $_POST['your-message'] ) ? sanitize_textarea_field( wp_unslash( $_POST['your-message'] ) ) : ''; // phpcs:ignore WordPress.Security.NonceVerification
		if ( '' !== $message && mb_strlen( $message ) < 10 ) {
			$result->invalidate( $tag, __( 'Please write at least 10 characters.', 'pooja-vidhi' ) );
		}
		return $result;
	}

	/**
	 * Create the form once CF7 is active (admin requests only).
	 *
	 * @return void
	 */
	public static function maybe_create_form() {
		if ( self::is_active() && ! self::form_id() && current_user_can( 'manage_options' ) ) {
			self::ensure_form();
		}
	}

	/**
	 * Form markup (Bootstrap 5 classes on the CF7 tags).
	 *
	 * @return string
	 */
	public static function form_template() {
		$tpl  = '<div class="row g-3">' . "\n";
		$tpl .= '<div class="col-md-6"><label class="form-label" for="pv-cf-name">' . esc_html__( 'Your name', 'pooja-vidhi' ) . ' *</label>[text* your-name id:pv-cf-name class:form-control autocomplete:name]</div>' . "\n";
		$tpl .= '<div class="col-md-6"><label class="form-label" for="pv-cf-email">' . esc_html__( 'Email address', 'pooja-vidhi' ) . ' *</label>[email* your-email id:pv-cf-email class:form-control autocomplete:email]</div>' . "\n";
		$tpl .= '<div class="col-md-6"><label class="form-label" for="pv-cf-phone">' . esc_html__( 'Phone', 'pooja-vidhi' ) . '</label>[tel your-phone id:pv-cf-phone class:form-control autocomplete:tel]</div>' . "\n";
		$tpl .= '<div class="col-md-6"><label class="form-label" for="pv-cf-subject">' . esc_html__( 'Subject', 'pooja-vidhi' ) . ' *</label>[select* your-subject id:pv-cf-subject class:form-select "Pooja booking" "Pandit consultation" "Muhurat guidance" "General query"]</div>' . "\n";
		$tpl .= '<div class="col-12"><label class="form-label" for="pv-cf-message">' . esc_html__( 'Message', 'pooja-vidhi' ) . ' *</label>[textarea* your-message id:pv-cf-message class:form-control x6 minlength:10 maxlength:2000]</div>' . "\n";
		$tpl .= '<div class="pv-hp" aria-hidden="true">[text pv-website tabindex:-1 autocomplete:off]</div>' . "\n";
		$tpl .= '<div class="col-12">[acceptance pv-consent] ' . esc_html__( 'I agree that my details may be used to respond to this enquiry.', 'pooja-vidhi' ) . ' [/acceptance]</div>' . "\n";
		$tpl .= '<div class="col-12">[submit class:btn class:btn-saffron class:btn-lg "' . esc_html__( 'Send message', 'pooja-vidhi' ) . '"]</div>' . "\n";
		$tpl .= '</div>';
		return $tpl;
	}

	/**
	 * Create (or return) the theme's contact form.
	 *
	 * @return int Form ID, 0 on failure.
	 */
	public static function ensure_form() {
		if ( ! self::is_active() ) {
			return 0;
		}
		$existing = self::form_id();
		if ( $existing ) {
			return $existing;
		}

		$form  = WPCF7_ContactForm::get_template( array( 'title' => __( 'Contact Us', 'pooja-vidhi' ) ) );
		$props = $form->get_properties();

		$props['form']                    = self::form_template();
		$props['mail']['subject']         = '[_site_title] "[your-subject]"';
		$props['mail']['additional_headers'] = 'Reply-To: [your-email]';
		$props['mail']['body']            = "From: [your-name] <[your-email]>\nPhone: [your-phone]\nSubject: [your-subject]\n\nMessage:\n[your-message]\n\n-- \nSent from the contact form on [_site_title] ([_site_url])";
		$form->set_properties( $props );

		$id = (int) $form->save();
		if ( $id ) {
			update_option( self::OPTION_FORM_ID, $id, false );
		}
		return $id;
	}

	/**
	 * Output the contact form (or a safe fallback).
	 *
	 * @return void
	 */
	public static function render() {
		$id = self::is_active() ? self::form_id() : 0;
		if ( $id ) {
			echo do_shortcode( sprintf( '[contact-form-7 id="%d"]', $id ) ); // phpcs:ignore WordPress.Security.EscapeOutput -- shortcode output is escaped by the plugin.
			return;
		}

		echo '<div class="alert alert-warning" role="alert">';
		esc_html_e( 'The contact form is not available right now.', 'pooja-vidhi' );
		$mail = (string) pv_option( 'contact_email' );
		if ( is_email( $mail ) ) {
			echo ' ' . sprintf(
				/* translators: %s: email link */
				esc_html__( 'Please email us at %s.', 'pooja-vidhi' ),
				'<a href="' . esc_url( 'mailto:' . $mail ) . '">' . esc_html( $mail ) . '</a>'
			); // phpcs:ignore WordPress.Security.EscapeOutput -- built from escaped parts.
		}
		if ( current_user_can( 'install_plugins' ) ) {
			echo '<br><strong>' . esc_html__( 'Admin:', 'pooja-vidhi' ) . '</strong> ' . esc_html__( 'install and activate the "Contact Form 7" plugin; the form is created automatically.', 'pooja-vidhi' );
		}
		echo '</div>';
	}
}

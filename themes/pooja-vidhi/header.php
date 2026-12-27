<?php
/**
 * Site header: preloader, effects, Bootstrap navbar with off-canvas mobile menu.
 *
 * @package PoojaVidhi
 */

defined( 'ABSPATH' ) || exit;

$pv_cta_url = pv_option( 'header_cta_url' );
$pv_cta_url = $pv_cta_url ? $pv_cta_url : pv_contact_url();
?>
<!doctype html>
<html <?php language_attributes(); ?> class="no-js">
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>

<?php if ( pv_option_bool( 'show_preloader' ) ) : ?>
	<div id="preloader" class="preloader" role="status" aria-live="polite">
		<div class="preloader__inner">
			<span class="preloader__om" aria-hidden="true">ॐ</span>
			<p class="preloader__text"><?php echo esc_html( pv_option( 'preloader_text' ) ); ?></p>
		</div>
	</div>
<?php endif; ?>

<?php if ( pv_option_bool( 'show_progress_bar' ) ) : ?>
	<div class="pv-progress" aria-hidden="true"><span id="pv-progress-bar"></span></div>
<?php endif; ?>

<canvas id="pv-particles" class="pv-particles" aria-hidden="true"></canvas>

<a class="skip-link visually-hidden-focusable" href="#content"><?php esc_html_e( 'Skip to content', 'pooja-vidhi' ); ?></a>

<header id="masthead" class="site-header">
	<div class="container">
		<nav class="navbar navbar-expand-lg p-0" aria-label="<?php esc_attr_e( 'Primary', 'pooja-vidhi' ); ?>">

			<?php pv_brand(); ?>

			<div class="site-header__actions order-lg-3 ms-auto ms-lg-3">
				<?php if ( pv_option_bool( 'show_search' ) ) : ?>
					<button class="icon-btn" type="button" data-bs-toggle="modal" data-bs-target="#searchModal" aria-label="<?php esc_attr_e( 'Open search', 'pooja-vidhi' ); ?>">
						<?php echo pv_icon( 'search', '', 20 ); // phpcs:ignore WordPress.Security.EscapeOutput ?>
					</button>
				<?php endif; ?>

				<?php if ( pv_option_bool( 'enable_theme_toggle' ) ) : ?>
					<button class="icon-btn theme-toggle" type="button" data-theme-toggle aria-pressed="false" aria-label="<?php esc_attr_e( 'Switch to dark mode', 'pooja-vidhi' ); ?>">
						<span class="theme-toggle__icon theme-toggle__moon"><?php echo pv_icon( 'moon', '', 20 ); // phpcs:ignore WordPress.Security.EscapeOutput ?></span>
						<span class="theme-toggle__icon theme-toggle__sun"><?php echo pv_icon( 'sun', '', 20 ); // phpcs:ignore WordPress.Security.EscapeOutput ?></span>
					</button>
				<?php endif; ?>

				<?php if ( pv_option_bool( 'show_header_cta' ) ) : ?>
					<?php pv_btn( $pv_cta_url, pv_option( 'header_cta_text' ), 'btn btn-saffron btn-sm  d-md-inline-flex' ); ?>
				<?php endif; ?>

				<button class="navbar-toggler icon-btn d-lg-none" type="button" data-bs-toggle="offcanvas" data-bs-target="#primaryNav" aria-controls="primaryNav" aria-label="<?php esc_attr_e( 'Open menu', 'pooja-vidhi' ); ?>">
					<?php echo pv_icon( 'menu', '', 22 ); // phpcs:ignore WordPress.Security.EscapeOutput ?>
				</button>
			</div>

			<div class="offcanvas-lg offcanvas-end order-lg-2 mx-lg-auto" tabindex="-1" id="primaryNav" aria-labelledby="primaryNavLabel" data-lenis-prevent>
				<div class="offcanvas-header">
					<span class="offcanvas-title brand" id="primaryNavLabel"><span class="brand__om" aria-hidden="true">ॐ</span> <?php echo esc_html( get_bloginfo( 'name' ) ); ?></span>
					<button type="button" class="btn-close btn-close-white" data-bs-dismiss="offcanvas" data-bs-target="#primaryNav" aria-label="<?php esc_attr_e( 'Close menu', 'pooja-vidhi' ); ?>"></button>
				</div>
				<div class="offcanvas-body">
					<?php
					wp_nav_menu(
						array(
							'theme_location' => 'primary',
							'container'      => false,
							'menu_class'     => 'navbar-nav primary-menu',
							'menu_id'        => 'primary-menu',
							'items_wrap'     => '<ul id="%1$s" class="%2$s">%3$s</ul>',
							'depth'          => 3,
							'walker'         => new PV_Mega_Walker(),
							'fallback_cb'    => 'pv_menu_fallback',
						)
					);
					?>
				</div>
			</div>

		</nav>
	</div>
</header>

<main id="content" class="site-main">

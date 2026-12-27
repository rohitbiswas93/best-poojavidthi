<?php
/**
 * Mega menu + dropdown walker (Bootstrap 5 compatible).
 *
 * One menu, one markup:
 *  - Desktop (>= lg): dropdowns / mega panels open on hover or focus (see
 *    assets/js/modules/MegaMenu.js).
 *  - Mobile (< lg): the same markup lives inside a Bootstrap Offcanvas and every
 *    submenu is a Bootstrap Collapse (accordion).
 *
 * Mega menu is enabled per top-level item (Appearance > Menus > "Enable mega
 * menu") or by adding the CSS class "mega-menu". Depth 1 = column headings,
 * depth 2 = column links.
 *
 * @package PoojaVidhi
 */

defined( 'ABSPATH' ) || exit;

/**
 * Class PV_Mega_Walker
 */
class PV_Mega_Walker extends Walker_Nav_Menu {

	/**
	 * Menu item ID per depth (used to link toggles with panels).
	 *
	 * @var int[]
	 */
	private $ids = array();

	/**
	 * Mega settings of the current top-level item (false when disabled).
	 *
	 * @var array|false
	 */
	private $top_mega = false;

	/**
	 * Settings cache.
	 *
	 * @var array
	 */
	private $cache = array();

	/**
	 * Mega settings for a top-level item.
	 *
	 * @param WP_Post $item Menu item.
	 * @return array|false
	 */
	private function mega_settings( $item ) {
		if ( isset( $this->cache[ $item->ID ] ) ) {
			return $this->cache[ $item->ID ];
		}
		$enabled = (bool) get_post_meta( $item->ID, 'pv_mega_enable', true ) || in_array( 'mega-menu', (array) $item->classes, true );
		if ( ! $enabled ) {
			$this->cache[ $item->ID ] = false;
			return false;
		}

		$cols = (int) get_post_meta( $item->ID, 'pv_mega_columns', true );
		$cols = in_array( $cols, array( 2, 3, 4 ), true ) ? $cols : 4;

		$featured = false;
		if ( get_post_meta( $item->ID, 'pv_mega_featured_show', true ) ) {
			$featured = array(
				'image' => (int) get_post_meta( $item->ID, 'pv_mega_featured_image', true ),
				'title' => (string) get_post_meta( $item->ID, 'pv_mega_featured_title', true ),
				'text'  => (string) get_post_meta( $item->ID, 'pv_mega_featured_text', true ),
				'label' => (string) get_post_meta( $item->ID, 'pv_mega_featured_link_text', true ),
				'url'   => (string) get_post_meta( $item->ID, 'pv_mega_featured_url', true ),
			);
		}

		$this->cache[ $item->ID ] = array(
			'cols'     => $cols,
			'width'    => 'full' === get_post_meta( $item->ID, 'pv_mega_width', true ) ? 'full' : 'container',
			'featured' => $featured,
		);
		return $this->cache[ $item->ID ];
	}

	/**
	 * Featured card markup (escaped).
	 *
	 * @param array $settings Mega settings.
	 * @return string
	 */
	private function featured_html( $settings ) {
		$f = $settings['featured'];
		if ( empty( $f ) || ( empty( $f['title'] ) && empty( $f['image'] ) ) ) {
			return '';
		}
		$html = '<aside class="mega-featured' . ( $f['image'] ? ' has-image' : '' ) . '">';
		if ( $f['image'] ) {
			$html .= wp_get_attachment_image( $f['image'], 'pv-mega', false, array( 'class' => 'mega-featured__img', 'loading' => 'lazy' ) );
		}
		$html .= '<div class="mega-featured__body">';
		if ( $f['title'] ) {
			$html .= '<h3 class="mega-featured__title">' . esc_html( $f['title'] ) . '</h3>';
		}
		if ( $f['text'] ) {
			$html .= '<p class="mega-featured__text">' . esc_html( $f['text'] ) . '</p>';
		}
		if ( $f['url'] && $f['label'] ) {
			$html .= '<a class="btn btn-saffron btn-sm" href="' . esc_url( $f['url'] ) . '"><span>' . esc_html( $f['label'] ) . '</span>' . pv_icon( 'arrow-right', 'btn__icon', 16 ) . '</a>';
		}
		return $html . '</div></aside>';
	}

	/**
	 * Start a sub-level.
	 *
	 * @param string   $output Output.
	 * @param int      $depth  Depth of the parent item.
	 * @param stdClass $args   Menu args.
	 * @return void
	 */
	public function start_lvl( &$output, $depth = 0, $args = null ) {
		$panel_id = 'pv-sub-' . ( isset( $this->ids[ $depth ] ) ? (int) $this->ids[ $depth ] : 0 );

		if ( 0 === $depth && ! empty( $this->top_mega ) ) {
			$m       = $this->top_mega;
			$output .= '<div class="mega-panel collapse" id="' . esc_attr( $panel_id ) . '"><div class="mega-panel__inner' . ( $m['featured'] ? ' has-featured' : '' ) . '">';
			$output .= '<ul class="mega-cols mega-cols--' . (int) $m['cols'] . '">';
			return;
		}
		if ( $depth >= 1 && ! empty( $this->top_mega ) ) {
			$output .= '<ul class="mega-links">';
			return;
		}
		$output .= '<ul class="sub-menu sub-menu--depth-' . (int) $depth . ' collapse" id="' . esc_attr( $panel_id ) . '">';
	}

	/**
	 * End a sub-level.
	 *
	 * @param string   $output Output.
	 * @param int      $depth  Depth.
	 * @param stdClass $args   Args.
	 * @return void
	 */
	public function end_lvl( &$output, $depth = 0, $args = null ) {
		if ( 0 === $depth && ! empty( $this->top_mega ) ) {
			$output .= '</ul>' . $this->featured_html( $this->top_mega ) . '</div></div>';
			return;
		}
		$output .= '</ul>';
	}

	/**
	 * Start an element.
	 *
	 * @param string   $output            Output.
	 * @param WP_Post  $data_object       Menu item.
	 * @param int      $depth             Depth.
	 * @param stdClass $args              Args.
	 * @param int      $current_object_id Current object ID.
	 * @return void
	 */
	public function start_el( &$output, $data_object, $depth = 0, $args = null, $current_object_id = 0 ) {
		$item                = $data_object;
		$this->ids[ $depth ] = (int) $item->ID;

		$classes      = empty( $item->classes ) ? array() : (array) $item->classes;
		$has_children = in_array( 'menu-item-has-children', $classes, true );

		if ( 0 === $depth ) {
			$this->top_mega = $has_children ? $this->mega_settings( $item ) : false;
		}

		$in_mega     = ( $depth >= 1 && ! empty( $this->top_mega ) );
		$is_mega_col = ( 1 === $depth && $in_mega );

		$classes[] = 'menu-item-depth-' . (int) $depth;
		if ( 0 === $depth ) {
			$classes[] = 'nav-item';
			if ( $has_children ) {
				$classes[] = ! empty( $this->top_mega ) ? 'has-mega mega-' . $this->top_mega['width'] : 'has-dropdown';
			}
		}
		if ( $is_mega_col ) {
			$classes[] = 'mega-col';
		} elseif ( $in_mega ) {
			$classes[] = 'mega-link-item';
		}

		$classes = apply_filters( 'nav_menu_css_class', array_filter( $classes ), $item, $args, $depth );
		$output .= '<li class="' . esc_attr( implode( ' ', $classes ) ) . '">';

		/* ----- Link attributes ----- */
		$atts           = array();
		$atts['title']  = ! empty( $item->attr_title ) ? $item->attr_title : '';
		$atts['target'] = ! empty( $item->target ) ? $item->target : '';
		$atts['rel']    = '_blank' === $item->target ? 'noopener' : ( isset( $item->xfn ) ? $item->xfn : '' );
		$atts['href']   = ! empty( $item->url ) ? $item->url : '';
		if ( ! empty( $item->current ) ) {
			$atts['aria-current'] = 'page';
		}
		$atts['class'] = $is_mega_col ? 'mega-col__title' : ( $in_mega ? 'mega-link' : ( 0 === $depth ? 'nav-link' : 'menu-link' ) );
		$atts          = apply_filters( 'nav_menu_link_attributes', $atts, $item, $args, $depth );

		$attr_html = '';
		foreach ( $atts as $attr => $value ) {
			if ( '' !== (string) $value && null !== $value ) {
				$value      = 'href' === $attr ? esc_url( $value ) : esc_attr( $value );
				$attr_html .= ' ' . sanitize_key( $attr ) . '="' . $value . '"';
			}
		}

		/* ----- Inner content ----- */
		$title = apply_filters( 'the_title', $item->title, $item->ID );
		$title = apply_filters( 'nav_menu_item_title', $title, $item, $args, $depth );

		$icon  = (string) get_post_meta( $item->ID, 'pv_menu_icon', true );
		$badge = (string) get_post_meta( $item->ID, 'pv_menu_badge', true );
		$desc  = (string) get_post_meta( $item->ID, 'pv_menu_desc', true );
		if ( '' === $desc && ! empty( $item->description ) ) {
			$desc = $item->description;
		}

		$inner = '';
		if ( $icon ) {
			$inner .= '<span class="menu-icon">' . pv_icon( $icon, '', 20 ) . '</span>';
		}
		$inner .= '<span class="menu-text"><span class="menu-label">' . esc_html( $title ) . '</span>';
		if ( $desc && $depth >= 1 ) {
			$inner .= '<span class="menu-desc">' . esc_html( $desc ) . '</span>';
		}
		$inner .= '</span>';
		if ( $badge ) {
			$inner .= '<span class="menu-badge">' . esc_html( $badge ) . '</span>';
		}
		if ( $has_children && ! $is_mega_col ) {
			$inner .= pv_icon( 'chevron-down', 'menu-chevron', 14 );
		}

		// Column headings without a real URL are plain text.
		if ( $is_mega_col && ( empty( $item->url ) || '#' === $item->url ) ) {
			$output .= '<span class="mega-col__title">' . $inner . '</span>';
		} else {
			$output .= '<a' . $attr_html . '>' . $inner . '</a>';
		}

		// Accordion toggle (Bootstrap Collapse). Hidden on desktop by CSS.
		if ( $has_children && ! $is_mega_col ) {
			$output .= sprintf(
				'<button type="button" class="submenu-toggle" data-bs-toggle="collapse" data-bs-target="#%1$s" aria-expanded="false" aria-controls="%1$s" aria-label="%2$s">%3$s</button>',
				esc_attr( 'pv-sub-' . (int) $item->ID ),
				/* translators: %s: menu item title */
				esc_attr( sprintf( __( 'Toggle submenu: %s', 'pooja-vidhi' ), wp_strip_all_tags( $title ) ) ),
				pv_icon( 'chevron-down', '', 18 )
			);
		}
	}

	/**
	 * End an element.
	 *
	 * @param string   $output      Output.
	 * @param WP_Post  $data_object Menu item.
	 * @param int      $depth       Depth.
	 * @param stdClass $args        Args.
	 * @return void
	 */
	public function end_el( &$output, $data_object, $depth = 0, $args = null ) {
		$output .= '</li>';
	}
}

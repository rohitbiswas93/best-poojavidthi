<?php
/**
 * Tiny field engine on top of WordPress core meta (no ACF, no plugins).
 *
 * A field is described by a plain array; the same description is used to:
 *  - register the meta with REST support (register_post_meta),
 *  - render the admin control,
 *  - sanitise and validate the value on save.
 *
 * Supported types: text, textarea, html, number, select, multiselect, toggle, date, url,
 * media (URL + media library button), attachment (ID + preview), repeater.
 *
 * Extra options:
 *  - html: `editor` true = classic WordPress editor (compact), `editor` "inline" = small
 *    editor with bold / italic / link only; `allowed_html` "inline" limits the saved HTML
 *    to those inline tags.
 *  - multiselect: `options` (value => label), `tags` true lets editors type their own
 *    values, `limit` caps the number of values. Rendered with Select2 (bundled, no CDN).
 *  - Any field: `reading` false keeps its text out of the automatic reading-time
 *    calculation, `reading_weight` (default 1) makes slower text (such as Sanskrit)
 *    count for more words. See PV_Reading_Time.
 *
 * @package PoojaVidhi
 */

defined( 'ABSPATH' ) || exit;

/**
 * Class PV_Fields
 */
class PV_Fields {

	/**
	 * Fill in the defaults of a field definition.
	 *
	 * @param array $field Raw definition.
	 * @return array
	 */
	public static function normalize( array $field ) {
		return wp_parse_args(
			$field,
			array(
				'id'          => '',
				'type'        => 'text',
				'label'       => '',
				'desc'        => '',
				'default'     => '',
				'placeholder' => '',
				'options'     => array(),
				'fields'      => array(),
				'tab'         => '',
				'rows'        => 4,
				'min'         => null,
				'max'         => null,
				'step'        => 1,
				'editor'      => false,
				'allowed_html' => '',
				'tags'        => false,
				'limit'       => 0,
				'reading'     => true,
				'reading_weight' => 1,
				'maxlength'   => 0,
				'add_label'   => __( 'Add row', 'pooja-vidhi' ),
			)
		);
	}

	/* ---------------------------------------------------------------------
	 * Sanitisation / validation
	 * ------------------------------------------------------------------ */

	/**
	 * Sanitise a value for a field definition.
	 *
	 * @param mixed $value Raw value.
	 * @param array $field Field definition.
	 * @return mixed Clean value (empty string / empty array when invalid).
	 */
	public static function sanitize( $value, array $field ) {
		$field = self::normalize( $field );

		switch ( $field['type'] ) {
			case 'textarea':
				return sanitize_textarea_field( is_scalar( $value ) ? (string) $value : '' );

			case 'html':
				return self::sanitize_html( $value, $field );

			case 'multiselect':
				return self::sanitize_multiselect( $value, $field );

			case 'number':
				if ( ! is_numeric( $value ) ) {
					return '';
				}
				$number = 0 + $value;
				if ( null !== $field['min'] ) {
					$number = max( $field['min'], $number );
				}
				if ( null !== $field['max'] ) {
					$number = min( $field['max'], $number );
				}
				return $number;

			case 'select':
				$value = is_scalar( $value ) ? (string) $value : '';
				return array_key_exists( $value, (array) $field['options'] ) ? $value : '';

			case 'toggle':
				return ! empty( $value ) ? 1 : 0;

			case 'date':
				return self::sanitize_date( $value );

			case 'url':
			case 'media':
				return is_scalar( $value ) ? esc_url_raw( trim( (string) $value ), array( 'http', 'https' ) ) : '';

			case 'attachment':
				$id = absint( $value );
				return ( $id && 'attachment' === get_post_type( $id ) ) ? $id : 0;

			case 'repeater':
				return self::sanitize_repeater( $value, $field );

			case 'text':
			default:
				$text = sanitize_text_field( is_scalar( $value ) ? (string) $value : '' );
				if ( $field['maxlength'] > 0 ) {
					$text = mb_substr( $text, 0, (int) $field['maxlength'] );
				}
				return $text;
		}
	}

	/**
	 * Tags kept by inline-only HTML fields (see the `allowed_html` option).
	 *
	 * @return array<string,array> Tag => allowed attributes, for wp_kses().
	 */
	public static function inline_html() {
		return array(
			'a'      => array(
				'href'   => true,
				'title'  => true,
				'target' => true,
				'rel'    => true,
			),
			'strong' => array(),
			'b'      => array(),
			'em'     => array(),
			'i'      => array(),
			'mark'   => array(),
			'span'   => array( 'class' => true ),
			'br'     => array(),
		);
	}

	/**
	 * Sanitise an HTML field. Full post HTML by default; inline tags only when the
	 * field sets `allowed_html` => "inline" (paragraph breaks become <br>).
	 *
	 * @param mixed $value Raw value.
	 * @param array $field Field definition.
	 * @return string Clean HTML.
	 */
	private static function sanitize_html( $value, array $field ) {
		$html = is_scalar( $value ) ? (string) $value : '';
		if ( 'inline' !== $field['allowed_html'] ) {
			return wp_kses_post( $html );
		}
		$html = preg_replace( '#</p>\s*<p[^>]*>#i', '<br>', $html );
		$html = wp_kses( (string) $html, self::inline_html() );
		$html = preg_replace( '#(\s*<br\s*/?>\s*)+$#i', '', trim( (string) $html ) );
		return trim( (string) $html );
	}

	/**
	 * Sanitise a multi-select value.
	 *
	 * Accepts an array or a legacy single string (older versions stored one text value,
	 * e.g. "Featured"). A value is kept when it matches an option (by key, slug or label,
	 * case-insensitive) or, for fields with `tags`, when it is a short custom text.
	 * Duplicates and empty values are removed and the `limit` is applied.
	 *
	 * @param mixed $value Raw value.
	 * @param array $field Field definition.
	 * @return string[] Clean values (option keys, or custom tags).
	 */
	public static function sanitize_multiselect( $value, array $field ) {
		$field   = self::normalize( $field );
		$options = (array) $field['options'];
		if ( is_array( $value ) ) {
			$items = $value;
		} elseif ( is_scalar( $value ) && '' !== trim( (string) $value ) ) {
			$items = preg_split( '/\s*,\s*/', (string) $value );
		} else {
			$items = array();
		}

		$clean = array();
		foreach ( $items as $item ) {
			if ( ! is_scalar( $item ) ) {
				continue;
			}
			$item = trim( (string) $item );
			if ( '' === $item ) {
				continue;
			}
			$key = self::match_option( $item, $options );
			if ( null !== $key ) {
				$clean[] = $key;
			} elseif ( $field['tags'] ) {
				$text = mb_substr( sanitize_text_field( $item ), 0, 40 );
				if ( '' !== $text ) {
					$clean[] = $text;
				}
			}
		}
		$clean = array_values( array_unique( $clean ) );
		return $field['limit'] > 0 ? array_slice( $clean, 0, (int) $field['limit'] ) : $clean;
	}

	/**
	 * Find the option key a raw value refers to: exact key, slug of the value, or option
	 * label (case-insensitive).
	 *
	 * @param string $item    Raw value.
	 * @param array  $options Option key => label.
	 * @return string|null Option key, or null when there is no match.
	 */
	private static function match_option( $item, array $options ) {
		if ( array_key_exists( $item, $options ) ) {
			return (string) $item;
		}
		$slug = sanitize_title( $item );
		foreach ( $options as $key => $label ) {
			if ( (string) $key === $slug || 0 === strcasecmp( (string) $label, $item ) || 0 === strcasecmp( (string) $key, $item ) ) {
				return (string) $key;
			}
		}
		return null;
	}

	/**
	 * Validate a Y-m-d date (real calendar date only).
	 *
	 * @param mixed $value Raw value.
	 * @return string Y-m-d or empty string.
	 */
	public static function sanitize_date( $value ) {
		$value = is_scalar( $value ) ? trim( (string) $value ) : '';
		$dt    = DateTimeImmutable::createFromFormat( '!Y-m-d', $value );
		$err   = DateTimeImmutable::getLastErrors();
		if ( ! $dt || ( is_array( $err ) && ( $err['warning_count'] || $err['error_count'] ) ) ) {
			return '';
		}
		return $dt->format( 'Y-m-d' ) === $value ? $value : '';
	}

	/**
	 * Sanitise repeater rows; rows with every sub-field empty are dropped.
	 *
	 * @param mixed $value Raw rows.
	 * @param array $field Field definition.
	 * @return array[]
	 */
	private static function sanitize_repeater( $value, array $field ) {
		if ( ! is_array( $value ) ) {
			return array();
		}
		$limit = $field['max'] ? (int) $field['max'] : 50;
		$rows  = array();
		foreach ( $value as $row ) {
			if ( ! is_array( $row ) ) {
				continue;
			}
			$clean  = array();
			$filled = false;
			foreach ( $field['fields'] as $sub ) {
				$sub               = self::normalize( $sub );
				$raw               = isset( $row[ $sub['id'] ] ) ? $row[ $sub['id'] ] : '';
				$clean[ $sub['id'] ] = self::sanitize( $raw, $sub );
				if ( '' !== $clean[ $sub['id'] ] && 0 !== $clean[ $sub['id'] ] ) {
					$filled = true;
				}
			}
			if ( $filled ) {
				$rows[] = $clean;
			}
			if ( count( $rows ) >= $limit ) {
				break;
			}
		}
		return $rows;
	}

	/* ---------------------------------------------------------------------
	 * REST / meta registration
	 * ------------------------------------------------------------------ */

	/**
	 * JSON-schema for show_in_rest.
	 *
	 * @param array $field Field definition.
	 * @return array
	 */
	public static function rest_schema( array $field ) {
		$field = self::normalize( $field );
		if ( 'repeater' === $field['type'] ) {
			$props = array();
			foreach ( $field['fields'] as $sub ) {
				$sub                   = self::normalize( $sub );
				$props[ $sub['id'] ]   = array( 'type' => self::meta_type( $sub ) );
			}
			return array(
				'schema' => array(
					'type'  => 'array',
					'items' => array(
						'type'                 => 'object',
						'properties'           => $props,
						'additionalProperties' => false,
					),
				),
			);
		}
		if ( 'multiselect' === $field['type'] ) {
			return array(
				'schema' => array(
					'type'  => 'array',
					'items' => array( 'type' => 'string' ),
				),
			);
		}
		return true;
	}

	/**
	 * Meta type for register_post_meta.
	 *
	 * @param array $field Field definition.
	 * @return string
	 */
	public static function meta_type( array $field ) {
		switch ( $field['type'] ) {
			case 'number':
				return 'number';
			case 'toggle':
			case 'attachment':
				return 'integer';
			case 'repeater':
			case 'multiselect':
				return 'array';
			default:
				return 'string';
		}
	}

	/**
	 * Register every field of a box as post meta.
	 *
	 * @param string $post_type Post type.
	 * @param string $prefix    Meta key prefix.
	 * @param array  $fields    Field definitions.
	 * @return void
	 */
	public static function register_meta( $post_type, $prefix, array $fields ) {
		foreach ( $fields as $field ) {
			$field = self::normalize( $field );
			register_post_meta(
				$post_type,
				$prefix . $field['id'],
				array(
					'type'              => self::meta_type( $field ),
					'single'            => true,
					'show_in_rest'      => self::rest_schema( $field ),
					'sanitize_callback' => static function ( $value ) use ( $field ) {
						return PV_Fields::sanitize( $value, $field );
					},
					'auth_callback'     => static function ( $allowed, $meta_key, $post_id ) {
						return current_user_can( 'edit_post', (int) $post_id );
					},
				)
			);
		}
	}

	/* ---------------------------------------------------------------------
	 * Rendering (admin)
	 * ------------------------------------------------------------------ */

	/**
	 * Render a multi-select (Select2 enhances it in the admin).
	 *
	 * A hidden empty value is posted first so that clearing every choice is saved.
	 *
	 * @param array  $field Field definition.
	 * @param mixed  $value Stored value (array, or a legacy string).
	 * @param string $id    Element id.
	 * @param string $name  Input name (without []).
	 * @return void
	 */
	private static function render_multiselect( array $field, $value, $id, $name ) {
		$selected = self::sanitize_multiselect( $value, $field );
		$options  = (array) $field['options'];

		echo '<input type="hidden" name="' . esc_attr( $name ) . '[]" value="">';
		printf(
			'<select class="widefat pv-select2" id="%1$s" name="%2$s[]" multiple data-pv-select2 data-tags="%3$d" data-limit="%4$d" data-placeholder="%5$s">',
			esc_attr( $id ),
			esc_attr( $name ),
			$field['tags'] ? 1 : 0,
			(int) $field['limit'],
			esc_attr( $field['placeholder'] )
		);
		foreach ( $options as $key => $label ) {
			echo '<option value="' . esc_attr( $key ) . '"' . selected( in_array( (string) $key, $selected, true ), true, false ) . '>' . esc_html( $label ) . '</option>';
		}
		// Custom values already saved (not in the option list).
		foreach ( $selected as $custom ) {
			if ( ! array_key_exists( $custom, $options ) ) {
				echo '<option value="' . esc_attr( $custom ) . '" selected>' . esc_html( $custom ) . '</option>';
			}
		}
		echo '</select>';
	}

	/**
	 * Render one field (label + control + help text).
	 *
	 * @param array  $field Field definition.
	 * @param mixed  $value Current value.
	 * @param string $name  Full input name (e.g. pv_meta[_pv_duration]).
	 * @return void
	 */
	public static function render( array $field, $value, $name ) {
		$field = self::normalize( $field );
		$id    = 'pvf-' . sanitize_html_class( str_replace( array( '[', ']' ), '-', $name ) );
		if ( '' === $value || null === $value ) {
			$value = $field['default'];
		}

		echo '<div class="pv-field pv-field--' . esc_attr( $field['type'] ) . '">';

		if ( 'toggle' !== $field['type'] && $field['label'] ) {
			echo '<label class="pv-field__label" for="' . esc_attr( $id ) . '">' . esc_html( $field['label'] ) . '</label>';
		}

		switch ( $field['type'] ) {
			case 'textarea':
			case 'html':
				if ( 'html' === $field['type'] && $field['editor'] ) {
					$settings = array(
						'textarea_name' => $name,
						'textarea_rows' => 'inline' === $field['editor'] ? max( 3, (int) $field['rows'] ) : 12,
						'media_buttons' => false,
						'teeny'         => true,
					);
					if ( 'inline' === $field['editor'] ) {
						// Compact editor: bold, italic, link and undo only.
						$settings['teeny']     = false;
						$settings['wpautop']   = false;
						$settings['tinymce']   = array(
							'toolbar1'      => 'bold,italic,link,unlink,removeformat,undo,redo',
							'toolbar2'      => '',
							'statusbar'     => false,
							'menubar'       => false,
							'paste_as_text' => true,
						);
						$settings['quicktags'] = array( 'buttons' => 'strong,em,link,close' );
					}
					wp_editor( (string) $value, 'pv_editor_' . sanitize_key( $field['id'] ), $settings );
				} else {
					printf(
						'<textarea class="widefat" id="%1$s" name="%2$s" rows="%3$d" placeholder="%4$s">%5$s</textarea>',
						esc_attr( $id ),
						esc_attr( $name ),
						(int) $field['rows'],
						esc_attr( $field['placeholder'] ),
						esc_textarea( (string) $value )
					);
				}
				break;

			case 'select':
				echo '<select class="widefat" id="' . esc_attr( $id ) . '" name="' . esc_attr( $name ) . '">';
				foreach ( (array) $field['options'] as $key => $label ) {
					echo '<option value="' . esc_attr( $key ) . '"' . selected( (string) $value, (string) $key, false ) . '>' . esc_html( $label ) . '</option>';
				}
				echo '</select>';
				break;

			case 'multiselect':
				self::render_multiselect( $field, $value, $id, $name );
				break;

			case 'toggle':
				echo '<input type="hidden" name="' . esc_attr( $name ) . '" value="0">';
				echo '<label class="pv-toggle"><input type="checkbox" id="' . esc_attr( $id ) . '" name="' . esc_attr( $name ) . '" value="1"' . checked( (int) $value, 1, false ) . '> <span>' . esc_html( $field['label'] ) . '</span></label>';
				break;

			case 'attachment':
				$src = $value ? wp_get_attachment_image_url( (int) $value, 'thumbnail' ) : '';
				echo '<div class="pv-attachment" data-pv-attachment>';
				echo '<input type="hidden" id="' . esc_attr( $id ) . '" name="' . esc_attr( $name ) . '" value="' . esc_attr( (int) $value ) . '" data-pv-attachment-input>';
				echo '<img src="' . esc_url( (string) $src ) . '" alt="" class="pv-attachment__preview"' . ( $src ? '' : ' hidden' ) . ' data-pv-attachment-preview>';
				echo '<button type="button" class="button" data-pv-attachment-select>' . esc_html__( 'Select image', 'pooja-vidhi' ) . '</button> ';
				echo '<button type="button" class="button-link-delete" data-pv-attachment-clear>' . esc_html__( 'Remove', 'pooja-vidhi' ) . '</button>';
				echo '</div>';
				break;

			case 'media':
				echo '<div class="pv-media">';
				printf(
					'<input type="url" class="widefat" id="%1$s" name="%2$s" value="%3$s" placeholder="%4$s" data-pv-media-input>',
					esc_attr( $id ),
					esc_attr( $name ),
					esc_attr( (string) $value ),
					esc_attr( 'https://' )
				);
				echo '<button type="button" class="button" data-pv-media-select>' . esc_html__( 'Choose file', 'pooja-vidhi' ) . '</button></div>';
				break;

			case 'repeater':
				self::render_repeater( $field, is_array( $value ) ? $value : array(), $name, $id );
				break;

			case 'number':
				printf(
					'<input type="number" class="small-text" id="%1$s" name="%2$s" value="%3$s"%4$s%5$s step="%6$s">',
					esc_attr( $id ),
					esc_attr( $name ),
					esc_attr( (string) $value ),
					null !== $field['min'] ? ' min="' . esc_attr( $field['min'] ) . '"' : '',
					null !== $field['max'] ? ' max="' . esc_attr( $field['max'] ) . '"' : '',
					esc_attr( $field['step'] )
				);
				break;

			case 'date':
				printf( '<input type="date" id="%1$s" name="%2$s" value="%3$s">', esc_attr( $id ), esc_attr( $name ), esc_attr( (string) $value ) );
				break;

			case 'url':
			case 'text':
			default:
				printf(
					'<input type="%1$s" class="widefat" id="%2$s" name="%3$s" value="%4$s" placeholder="%5$s"%6$s>',
					'url' === $field['type'] ? 'url' : 'text',
					esc_attr( $id ),
					esc_attr( $name ),
					esc_attr( (string) $value ),
					esc_attr( $field['placeholder'] ),
					$field['maxlength'] ? ' maxlength="' . (int) $field['maxlength'] . '"' : ''
				);
		}

		if ( $field['desc'] ) {
			echo '<p class="description">' . esc_html( $field['desc'] ) . '</p>';
		}
		echo '</div>';
	}

	/**
	 * Render a repeater (rows + a <template> used by the admin JS).
	 *
	 * @param array  $field Field definition.
	 * @param array  $rows  Saved rows.
	 * @param string $name  Input name base.
	 * @param string $id    DOM id.
	 * @return void
	 */
	private static function render_repeater( array $field, array $rows, $name, $id ) {
		echo '<div class="pv-repeater" id="' . esc_attr( $id ) . '" data-pv-repeater data-max="' . esc_attr( (int) ( $field['max'] ? $field['max'] : 50 ) ) . '">';
		// Marker so an emptied repeater still posts (and gets cleared).
		echo '<input type="hidden" name="' . esc_attr( $name ) . '" value="">';
		echo '<div class="pv-repeater__rows" data-pv-rows>';
		foreach ( array_values( $rows ) as $index => $row ) {
			self::render_row( $field, is_array( $row ) ? $row : array(), $name, (string) $index );
		}
		echo '</div>';
		echo '<template data-pv-template>';
		self::render_row( $field, array(), $name, '__INDEX__' );
		echo '</template>';
		echo '<button type="button" class="button button-secondary" data-pv-add>' . esc_html( $field['add_label'] ) . '</button>';
		echo '</div>';
	}

	/**
	 * One repeater row.
	 *
	 * @param array  $field Repeater definition.
	 * @param array  $row   Row values.
	 * @param string $name  Input name base.
	 * @param string $index Row index or __INDEX__.
	 * @return void
	 */
	private static function render_row( array $field, array $row, $name, $index ) {
		echo '<div class="pv-row" data-pv-row>';
		echo '<div class="pv-row__tools"><span class="pv-row__handle" aria-hidden="true">&#9776;</span>';
		echo '<button type="button" class="button-link" data-pv-up aria-label="' . esc_attr__( 'Move up', 'pooja-vidhi' ) . '">&uarr;</button>';
		echo '<button type="button" class="button-link" data-pv-down aria-label="' . esc_attr__( 'Move down', 'pooja-vidhi' ) . '">&darr;</button>';
		echo '<button type="button" class="button-link-delete" data-pv-remove>' . esc_html__( 'Remove', 'pooja-vidhi' ) . '</button></div>';
		echo '<div class="pv-row__fields">';
		foreach ( $field['fields'] as $sub ) {
			$sub   = self::normalize( $sub );
			$value = isset( $row[ $sub['id'] ] ) ? $row[ $sub['id'] ] : '';
			self::render( $sub, $value, $name . '[' . $index . '][' . $sub['id'] . ']' );
		}
		echo '</div></div>';
	}
}

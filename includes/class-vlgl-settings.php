<?php
/**
 * Settings storage, defaults, sanitizing and color maths.
 *
 * @package VelvetLeapGladeLogin
 */

defined( 'ABSPATH' ) || exit;

/**
 * Settings helper.
 */
class VLGL_Settings {

	const OPTION = 'vlgl_settings';

	/**
	 * Default values.
	 *
	 * @return array
	 */
	public static function defaults() {
		return array(
			'style'          => 'realistic', // line | filled | realistic.
			'butterflies'    => 1,
			'count'          => 22,
			'vividness'      => 3, // 1 (calm) to 5 (lively).
			'palette'        => 'meadow', // meadow | night | sage | custom.
			'custom'         => array(
				'bg'        => '#F2EFE8',
				'text'      => '#26231F',
				'button'    => '#26231F',
				'link'      => '#7A3E0E',
				'butterfly' => '#2F5D50',
				'accent'    => '#D9654A',
			),
			'logo_id'        => 0,
			'title'          => '',
			'welcome'        => '',
			'footer'         => '',
			'friendly_error' => 0,
			'error_text'     => '',
			'bg_mode'        => 'solid', // solid | gradient | image.
			'bg_image_id'    => 0,
			'bg_overlay'     => 55,
		);
	}

	/**
	 * Allowed style slugs.
	 *
	 * @return string[]
	 */
	public static function styles() {
		return array( 'line', 'filled', 'realistic' );
	}

	/**
	 * The three ready-made color sets.
	 *
	 * @return array
	 */
	public static function palettes() {
		return array(
			'meadow' => array(
				'label'  => __( 'Meadow', 'velvet-leap-glade-login' ),
				'colors' => array(
					'bg'        => '#F2EFE8',
					'text'      => '#26231F',
					'button'    => '#26231F',
					'link'      => '#7A3E0E',
					'butterfly' => '#2F5D50',
					'accent'    => '#D9654A',
				),
			),
			'night'  => array(
				'label'  => __( 'Night', 'velvet-leap-glade-login' ),
				'colors' => array(
					'bg'        => '#101A22',
					'text'      => '#EAF0F2',
					'button'    => '#E9B872',
					'link'      => '#E9B872',
					'butterfly' => '#E9B872',
					'accent'    => '#7FC4BD',
				),
			),
			'sage'   => array(
				'label'  => __( 'Sage', 'velvet-leap-glade-login' ),
				'colors' => array(
					'bg'        => '#F1F4F2',
					'text'      => '#1F2A27',
					'button'    => '#1F2A27',
					'link'      => '#2F5D50',
					'butterfly' => '#2F5D50',
					'accent'    => '#D9654A',
				),
			),
		);
	}

	/**
	 * Labels of the color fields used by the custom palette.
	 *
	 * @return array
	 */
	public static function color_labels() {
		return array(
			'bg'        => __( 'Background', 'velvet-leap-glade-login' ),
			'text'      => __( 'Text', 'velvet-leap-glade-login' ),
			'button'    => __( 'Button', 'velvet-leap-glade-login' ),
			'link'      => __( 'Links', 'velvet-leap-glade-login' ),
			'butterfly' => __( 'Butterflies (main color)', 'velvet-leap-glade-login' ),
			'accent'    => __( 'Butterflies (second color)', 'velvet-leap-glade-login' ),
		);
	}

	/**
	 * Current settings merged with the defaults.
	 *
	 * @return array
	 */
	public static function get() {
		$defaults = self::defaults();
		$saved    = get_option( self::OPTION, array() );
		if ( ! is_array( $saved ) ) {
			$saved = array();
		}
		$settings           = array_merge( $defaults, array_intersect_key( $saved, $defaults ) );
		$custom             = isset( $saved['custom'] ) && is_array( $saved['custom'] ) ? $saved['custom'] : array();
		$settings['custom'] = array_merge( $defaults['custom'], array_intersect_key( $custom, $defaults['custom'] ) );
		foreach ( $settings['custom'] as $key => $value ) {
			$color                      = sanitize_hex_color( (string) $value );
			$settings['custom'][ $key ] = $color ? $color : $defaults['custom'][ $key ];
		}
		return $settings;
	}

	/**
	 * Sanitize the submitted settings.
	 *
	 * @param mixed $input Raw input.
	 * @return array
	 */
	public static function sanitize( $input ) {
		$d     = self::defaults();
		$input = is_array( $input ) ? $input : array();
		$out   = array();

		$style        = isset( $input['style'] ) ? sanitize_key( $input['style'] ) : $d['style'];
		$out['style'] = in_array( $style, self::styles(), true ) ? $style : $d['style'];

		$out['butterflies'] = empty( $input['butterflies'] ) ? 0 : 1;
		$out['count']       = self::clamp_int( isset( $input['count'] ) ? $input['count'] : $d['count'], 6, 40 );
		$out['vividness']   = self::clamp_int( isset( $input['vividness'] ) ? $input['vividness'] : $d['vividness'], 1, 5 );

		$palette        = isset( $input['palette'] ) ? sanitize_key( $input['palette'] ) : $d['palette'];
		$valid          = array_merge( array_keys( self::palettes() ), array( 'custom' ) );
		$out['palette'] = in_array( $palette, $valid, true ) ? $palette : $d['palette'];

		$out['custom'] = array();
		$custom_in     = isset( $input['custom'] ) && is_array( $input['custom'] ) ? $input['custom'] : array();
		foreach ( $d['custom'] as $key => $fallback ) {
			$color                 = isset( $custom_in[ $key ] ) ? sanitize_hex_color( $custom_in[ $key ] ) : null;
			$out['custom'][ $key ] = $color ? strtoupper( $color ) : $fallback;
		}

		$out['logo_id']     = isset( $input['logo_id'] ) ? absint( $input['logo_id'] ) : 0;
		$out['bg_image_id'] = isset( $input['bg_image_id'] ) ? absint( $input['bg_image_id'] ) : 0;

		$out['title']   = isset( $input['title'] ) ? sanitize_text_field( $input['title'] ) : '';
		$out['welcome'] = isset( $input['welcome'] ) ? sanitize_text_field( $input['welcome'] ) : '';
		$out['footer']  = isset( $input['footer'] ) ? sanitize_text_field( $input['footer'] ) : '';

		$out['friendly_error'] = empty( $input['friendly_error'] ) ? 0 : 1;
		$out['error_text']     = isset( $input['error_text'] ) ? sanitize_text_field( $input['error_text'] ) : '';

		$mode           = isset( $input['bg_mode'] ) ? sanitize_key( $input['bg_mode'] ) : $d['bg_mode'];
		$out['bg_mode'] = in_array( $mode, array( 'solid', 'gradient', 'image' ), true ) ? $mode : $d['bg_mode'];

		$out['bg_overlay'] = self::clamp_int( isset( $input['bg_overlay'] ) ? $input['bg_overlay'] : $d['bg_overlay'], 0, 90 );

		return $out;
	}

	/**
	 * Clamp a value to an integer range.
	 *
	 * @param mixed $value Value.
	 * @param int   $min   Minimum.
	 * @param int   $max   Maximum.
	 * @return int
	 */
	public static function clamp_int( $value, $min, $max ) {
		return max( $min, min( $max, (int) $value ) );
	}

	/**
	 * The six base colors for the selected palette.
	 *
	 * @param array $settings Settings.
	 * @return array
	 */
	public static function base_colors( $settings ) {
		$palettes = self::palettes();
		if ( 'custom' !== $settings['palette'] && isset( $palettes[ $settings['palette'] ] ) ) {
			return $palettes[ $settings['palette'] ]['colors'];
		}
		return $settings['custom'];
	}

	/**
	 * Colors derived from the base colors. The same maths lives in assets/js/admin.js
	 * so the live preview matches what visitors see.
	 *
	 * @param array $c Base colors.
	 * @return array
	 */
	public static function derive( $c ) {
		$dark = self::luminance( $c['bg'] ) < 0.18;

		return array(
			'bg'           => $c['bg'],
			'bg2'          => self::mix( $c['bg'], $c['accent'], 0.14 ),
			'text'         => $c['text'],
			'label'        => self::mix( $c['text'], $c['bg'], 0.2 ),
			'muted'        => self::mix( $c['text'], $c['bg'], 0.35 ),
			'link'         => $c['link'],
			'link-hover'   => self::mix( $c['link'], $c['text'], 0.35 ),
			'button'       => $c['button'],
			'button-text'  => self::contrast( $c['button'], '#FFFFFF' ) >= self::contrast( $c['button'], '#111111' ) ? '#FFFFFF' : '#111111',
			'field-bg'     => $dark ? self::mix( $c['bg'], '#FFFFFF', 0.08 ) : '#FFFFFF',
			'field-border' => self::mix( $c['text'], $c['bg'], 0.5 ),
			'butterfly'    => $c['butterfly'],
			'accent'       => $c['accent'],
			'dark'         => $dark ? 1 : 0,
		);
	}

	/**
	 * Hex color to RGB array.
	 *
	 * @param string $hex Hex color (#RGB or #RRGGBB).
	 * @return int[]
	 */
	public static function rgb( $hex ) {
		$hex = ltrim( $hex, '#' );
		if ( 3 === strlen( $hex ) ) {
			$hex = $hex[0] . $hex[0] . $hex[1] . $hex[1] . $hex[2] . $hex[2];
		}
		return array(
			hexdec( substr( $hex, 0, 2 ) ),
			hexdec( substr( $hex, 2, 2 ) ),
			hexdec( substr( $hex, 4, 2 ) ),
		);
	}

	/**
	 * Mix two colors.
	 *
	 * @param string $a First color.
	 * @param string $b Second color.
	 * @param float  $t Amount of the second color (0 to 1).
	 * @return string Hex color.
	 */
	public static function mix( $a, $b, $t ) {
		$ra  = self::rgb( $a );
		$rb  = self::rgb( $b );
		$out = '#';
		for ( $i = 0; $i < 3; $i++ ) {
			$v    = (int) round( $ra[ $i ] * ( 1 - $t ) + $rb[ $i ] * $t );
			$out .= strtoupper( str_pad( dechex( max( 0, min( 255, $v ) ) ), 2, '0', STR_PAD_LEFT ) );
		}
		return $out;
	}

	/**
	 * WCAG relative luminance.
	 *
	 * @param string $hex Hex color.
	 * @return float
	 */
	public static function luminance( $hex ) {
		$rgb = self::rgb( $hex );
		$lin = array();
		foreach ( $rgb as $v ) {
			$v     = $v / 255;
			$lin[] = $v <= 0.03928 ? $v / 12.92 : pow( ( $v + 0.055 ) / 1.055, 2.4 );
		}
		return 0.2126 * $lin[0] + 0.7152 * $lin[1] + 0.0722 * $lin[2];
	}

	/**
	 * WCAG contrast ratio.
	 *
	 * @param string $a First color.
	 * @param string $b Second color.
	 * @return float
	 */
	public static function contrast( $a, $b ) {
		$la = self::luminance( $a );
		$lb = self::luminance( $b );
		return ( max( $la, $lb ) + 0.05 ) / ( min( $la, $lb ) + 0.05 );
	}
}

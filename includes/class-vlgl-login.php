<?php
/**
 * Front end: restyles wp-login.php.
 *
 * @package VelvetLeapGladeLogin
 */

defined( 'ABSPATH' ) || exit;

/**
 * Login page customisation.
 */
class VLGL_Login {

	/**
	 * Hook into the login screens.
	 */
	public function register() {
		add_action( 'login_enqueue_scripts', array( $this, 'enqueue' ) );
		add_filter( 'login_headerurl', array( $this, 'header_url' ) );
		add_filter( 'login_headertext', array( $this, 'header_text' ) );
		add_filter( 'login_body_class', array( $this, 'body_class' ) );
		add_filter( 'login_message', array( $this, 'intro' ) );
		add_action( 'login_footer', array( $this, 'footer' ) );
		add_filter( 'wp_login_errors', array( $this, 'friendly_errors' ) );
	}

	/**
	 * Enqueue styles and, when enabled, the butterflies script.
	 */
	public function enqueue() {
		self::enqueue_assets( VLGL_Settings::get(), false );
	}

	/**
	 * Enqueue the assets for the real login page and for the settings preview.
	 *
	 * @param array $s       Settings.
	 * @param bool  $preview Whether this is the settings preview.
	 */
	public static function enqueue_assets( $s, $preview ) {
		wp_enqueue_style( 'vlgl-login', VLGL_URL . 'assets/css/login.css', array( 'login' ), VLGL_VERSION );
		wp_add_inline_style( 'vlgl-login', self::inline_css( $s ) );

		if ( $s['butterflies'] || $preview ) {
			wp_enqueue_script(
				'vlgl-login',
				VLGL_URL . 'assets/js/login.js',
				array(),
				VLGL_VERSION,
				array(
					'in_footer' => true,
					'strategy'  => 'defer',
				)
			);
			wp_add_inline_script( 'vlgl-login', 'window.vlglConfig = ' . wp_json_encode( self::js_config( $s, $preview ) ) . ';', 'before' );
		}
	}

	/**
	 * CSS variables, background and logo for the current settings.
	 *
	 * @param array $s Settings.
	 * @return string
	 */
	public static function inline_css( $s ) {
		$d    = VLGL_Settings::derive( VLGL_Settings::base_colors( $s ) );
		$vars = '';
		foreach ( $d as $key => $value ) {
			if ( 'dark' === $key ) {
				continue;
			}
			$vars .= '--vlgl-' . $key . ':' . $value . ';';
		}

		$css  = 'body.login{' . $vars . self::background_css( $s, $d ) . '}';
		$logo = self::logo_url( $s );
		if ( $logo ) {
			$css .= 'body.login #login h1.wp-login-logo a{background-image:url("' . esc_url_raw( $logo ) . '")}';
		}
		return $css;
	}

	/**
	 * Background declarations.
	 *
	 * @param array $s Settings.
	 * @param array $d Derived colors.
	 * @return string
	 */
	public static function background_css( $s, $d ) {
		if ( 'gradient' === $s['bg_mode'] ) {
			return 'background:linear-gradient(160deg,var(--vlgl-bg),var(--vlgl-bg2));background-attachment:fixed;';
		}
		if ( 'image' === $s['bg_mode'] && $s['bg_image_id'] ) {
			$url = wp_get_attachment_image_url( (int) $s['bg_image_id'], 'full' );
			if ( $url ) {
				$rgb   = VLGL_Settings::rgb( $d['bg'] );
				$alpha = round( $s['bg_overlay'] / 100, 2 );
				$veil  = 'rgba(' . $rgb[0] . ',' . $rgb[1] . ',' . $rgb[2] . ',' . $alpha . ')';
				return 'background-color:var(--vlgl-bg);background-image:linear-gradient(' . $veil . ',' . $veil . '),url("' . esc_url_raw( $url ) . '");background-size:cover;background-position:center;background-attachment:fixed;';
			}
		}
		return 'background:var(--vlgl-bg);';
	}

	/**
	 * Configuration passed to the butterflies script.
	 *
	 * @param array $s       Settings.
	 * @param bool  $preview Preview flag.
	 * @return array
	 */
	public static function js_config( $s, $preview ) {
		return array(
			'enabled'   => (bool) $s['butterflies'],
			'style'     => $s['style'],
			'count'     => (int) $s['count'],
			'vividness' => (int) $s['vividness'],
			'preview'   => (bool) $preview,
		);
	}

	/**
	 * URL of the logo: the one chosen in the settings, otherwise the theme's custom logo.
	 *
	 * @param array $s Settings.
	 * @return string
	 */
	public static function logo_url( $s ) {
		$id = (int) $s['logo_id'];
		if ( $id ) {
			$url = wp_get_attachment_image_url( $id, 'full' );
			if ( $url ) {
				return $url;
			}
		}
		$theme_logo = (int) get_theme_mod( 'custom_logo' );
		if ( $theme_logo ) {
			$url = wp_get_attachment_image_url( $theme_logo, 'full' );
			if ( $url ) {
				return $url;
			}
		}
		return '';
	}

	/**
	 * Body classes.
	 *
	 * @param array $s Settings.
	 * @return string[]
	 */
	public static function classes_for( $s ) {
		$d       = VLGL_Settings::derive( VLGL_Settings::base_colors( $s ) );
		$classes = array( 'vlgl', 'vlgl-style-' . $s['style'] );
		if ( $d['dark'] ) {
			$classes[] = 'vlgl-dark';
		}
		if ( self::logo_url( $s ) ) {
			$classes[] = 'vlgl-has-logo';
		}
		return $classes;
	}

	/**
	 * Filter: login body classes.
	 *
	 * @param string[] $classes Classes.
	 * @return string[]
	 */
	public function body_class( $classes ) {
		return array_merge( $classes, self::classes_for( VLGL_Settings::get() ) );
	}

	/**
	 * Filter: logo link.
	 *
	 * @return string
	 */
	public function header_url() {
		return home_url( '/' );
	}

	/**
	 * Filter: logo link text (kept for screen readers).
	 *
	 * @return string
	 */
	public function header_text() {
		return get_bloginfo( 'name' );
	}

	/**
	 * Whether the current screen is the plain login form.
	 *
	 * @return bool
	 */
	private static function is_login_screen() {
		global $action;
		return ! isset( $action ) || 'login' === $action;
	}

	/**
	 * Filter: title and welcome text above the form.
	 *
	 * @param string $message Existing message markup.
	 * @return string
	 */
	public function intro( $message ) {
		if ( ! self::is_login_screen() ) {
			return $message;
		}
		return self::intro_html( VLGL_Settings::get() ) . $message;
	}

	/**
	 * Title and welcome markup.
	 *
	 * @param array $s Settings.
	 * @return string
	 */
	public static function intro_html( $s ) {
		$title = '' !== $s['title'] ? $s['title'] : __( 'Log in', 'velvet-leap-glade-login' );
		$html  = '<div class="vlgl-intro"><h2 class="vlgl-title">' . esc_html( $title ) . '</h2>';
		$html .= '<p class="vlgl-welcome"' . ( '' === $s['welcome'] ? ' hidden' : '' ) . '>' . esc_html( $s['welcome'] ) . '</p></div>';
		return $html;
	}

	/**
	 * Action: closing line below the form.
	 */
	public function footer() {
		echo self::footer_html( VLGL_Settings::get() ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Escaped in footer_html().
	}

	/**
	 * Footer line markup.
	 *
	 * @param array $s Settings.
	 * @return string
	 */
	public static function footer_html( $s ) {
		return '<p class="vlgl-footer"' . ( '' === $s['footer'] ? ' hidden' : '' ) . '>' . esc_html( $s['footer'] ) . '</p>';
	}

	/**
	 * Filter: replace the messages that reveal whether an account exists.
	 *
	 * @param WP_Error $errors Login errors.
	 * @return WP_Error
	 */
	public function friendly_errors( $errors ) {
		$s = VLGL_Settings::get();
		if ( empty( $s['friendly_error'] ) || ! is_wp_error( $errors ) || ! self::is_login_screen() ) {
			return $errors;
		}

		$targets = array( 'invalid_username', 'invalid_email', 'incorrect_password' );
		$found   = array_intersect( $targets, $errors->get_error_codes() );
		if ( ! $found ) {
			return $errors;
		}
		foreach ( $found as $code ) {
			$errors->remove( $code );
		}

		$text = '' !== $s['error_text'] ? $s['error_text'] : self::default_error_text();
		$errors->add( 'vlgl_invalid_login', '<strong>' . esc_html__( 'Error:', 'velvet-leap-glade-login' ) . '</strong> ' . esc_html( $text ) );
		return $errors;
	}

	/**
	 * Default friendly error text.
	 *
	 * @return string
	 */
	public static function default_error_text() {
		return __( 'The details you entered are not correct. Please try again.', 'velvet-leap-glade-login' );
	}
}

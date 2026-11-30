<?php
/**
 * Settings page and live preview.
 *
 * @package VelvetLeapGladeLogin
 */

defined( 'ABSPATH' ) || exit;

/**
 * Admin side.
 */
class VLGL_Admin {

	const SLUG = 'velvet-leap-glade-login';

	/**
	 * Hook into the admin.
	 */
	public function register() {
		add_action( 'admin_menu', array( $this, 'menu' ) );
		add_action( 'admin_init', array( $this, 'register_setting' ) );
		add_action( 'admin_enqueue_scripts', array( $this, 'assets' ) );
		add_action( 'admin_post_vlgl_preview', array( $this, 'preview' ) );
	}

	/**
	 * Settings > Glade Login.
	 */
	public function menu() {
		add_options_page(
			__( 'Velvet Leap Glade Login', 'velvet-leap-glade-login' ),
			__( 'Glade Login', 'velvet-leap-glade-login' ),
			'manage_options',
			self::SLUG,
			array( $this, 'page' )
		);
	}

	/**
	 * Register the option.
	 */
	public function register_setting() {
		register_setting(
			'vlgl_group',
			VLGL_Settings::OPTION,
			array(
				'type'              => 'array',
				'sanitize_callback' => array( 'VLGL_Settings', 'sanitize' ),
				'default'           => VLGL_Settings::defaults(),
			)
		);
	}

	/**
	 * Admin assets, only on our page.
	 *
	 * @param string $hook Current admin page.
	 */
	public function assets( $hook ) {
		if ( 'settings_page_' . self::SLUG !== $hook ) {
			return;
		}

		wp_enqueue_media();
		wp_enqueue_style( 'wp-color-picker' );
		wp_enqueue_style( 'vlgl-admin', VLGL_URL . 'assets/css/admin.css', array(), VLGL_VERSION );
		wp_enqueue_script( 'vlgl-admin', VLGL_URL . 'assets/js/admin.js', array( 'jquery', 'wp-color-picker' ), VLGL_VERSION, true );

		$palettes = array();
		foreach ( VLGL_Settings::palettes() as $slug => $palette ) {
			$palettes[ $slug ] = $palette['colors'];
		}

		$theme_logo_id = (int) get_theme_mod( 'custom_logo' );

		wp_localize_script(
			'vlgl-admin',
			'vlglAdmin',
			array(
				'palettes'  => $palettes,
				'themeLogo' => $theme_logo_id ? (string) wp_get_attachment_image_url( $theme_logo_id, 'full' ) : '',
				'i18n'      => array(
					'chooseLogo'   => __( 'Choose a logo', 'velvet-leap-glade-login' ),
					'chooseBg'     => __( 'Choose a background image', 'velvet-leap-glade-login' ),
					'useImage'     => __( 'Use this image', 'velvet-leap-glade-login' ),
					'lowTextBg'    => __( 'The text color has low contrast against the background. Some visitors may find it hard to read.', 'velvet-leap-glade-login' ),
					'lowButton'    => __( 'The button color has low contrast against the background.', 'velvet-leap-glade-login' ),
					'lowLink'      => __( 'The link color has low contrast against the background.', 'velvet-leap-glade-login' ),
					'defaultTitle' => __( 'Log in', 'velvet-leap-glade-login' ),
				),
			)
		);
	}

	/**
	 * Render a radio card.
	 *
	 * @param string $name    Input name.
	 * @param string $value   Value.
	 * @param string $current Current value.
	 * @param string $label   Label.
	 * @param string $desc    Optional description.
	 * @param string $extra   Optional extra HTML (already escaped).
	 */
	private function radio( $name, $value, $current, $label, $desc = '', $extra = '' ) {
		?>
		<label class="vlgl-option">
			<input type="radio" name="<?php echo esc_attr( VLGL_Settings::OPTION . '[' . $name . ']' ); ?>" value="<?php echo esc_attr( $value ); ?>" <?php checked( $current, $value ); ?> />
			<span class="vlgl-option__body">
				<?php echo $extra; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Escaped by the caller. ?>
				<strong><?php echo esc_html( $label ); ?></strong>
				<?php if ( '' !== $desc ) : ?>
					<span class="description"><?php echo esc_html( $desc ); ?></span>
				<?php endif; ?>
			</span>
		</label>
		<?php
	}

	/**
	 * Name attribute helper.
	 *
	 * @param string $key Setting key.
	 * @return string
	 */
	private function name( $key ) {
		return VLGL_Settings::OPTION . '[' . $key . ']';
	}

	/**
	 * Render the settings page.
	 */
	public function page() {
		if ( ! current_user_can( 'manage_options' ) ) {
			return;
		}

		$s          = VLGL_Settings::get();
		$palettes   = VLGL_Settings::palettes();
		$labels     = VLGL_Settings::color_labels();
		$logo_url   = $s['logo_id'] ? wp_get_attachment_image_url( (int) $s['logo_id'], 'medium' ) : '';
		$bg_url     = $s['bg_image_id'] ? wp_get_attachment_image_url( (int) $s['bg_image_id'], 'medium' ) : '';
		$preview    = wp_nonce_url( admin_url( 'admin-post.php?action=vlgl_preview' ), 'vlgl_preview' );
		$theme_logo = (int) get_theme_mod( 'custom_logo' );
		?>
		<div class="wrap vlgl-wrap">
			<h1><?php esc_html_e( 'Velvet Leap Glade Login', 'velvet-leap-glade-login' ); ?></h1>
			<p class="vlgl-lead"><?php esc_html_e( 'A calm, minimalist login page with butterflies that flutter, rest and flee from your mouse or finger.', 'velvet-leap-glade-login' ); ?></p>

			<div class="vlgl-layout">
				<form method="post" action="options.php" class="vlgl-form" id="vlgl-form">
					<?php settings_fields( 'vlgl_group' ); ?>

					<section class="vlgl-section">
						<h2><?php esc_html_e( 'Style', 'velvet-leap-glade-login' ); ?></h2>
						<div class="vlgl-options">
							<?php
							$this->radio( 'style', 'line', $s['style'], __( 'Line', 'velvet-leap-glade-login' ), __( 'Light outlines, very minimal.', 'velvet-leap-glade-login' ) );
							$this->radio( 'style', 'filled', $s['style'], __( 'Filled', 'velvet-leap-glade-login' ), __( 'Solid shapes in your two butterfly colors.', 'velvet-leap-glade-login' ) );
							$this->radio( 'style', 'realistic', $s['style'], __( 'Realistic', 'velvet-leap-glade-login' ), __( 'Four species with natural colors: monarch, swallowtail, blue morpho and red admiral.', 'velvet-leap-glade-login' ) );
							?>
						</div>
					</section>

					<section class="vlgl-section">
						<h2><?php esc_html_e( 'Butterflies', 'velvet-leap-glade-login' ); ?></h2>
						<p>
							<label>
								<input type="checkbox" id="vlgl-butterflies" name="<?php echo esc_attr( $this->name( 'butterflies' ) ); ?>" value="1" <?php checked( $s['butterflies'], 1 ); ?> />
								<?php esc_html_e( 'Show animated butterflies', 'velvet-leap-glade-login' ); ?>
							</label>
						</p>
						<p class="vlgl-field">
							<label for="vlgl-count"><?php esc_html_e( 'How many', 'velvet-leap-glade-login' ); ?></label>
							<input type="number" id="vlgl-count" name="<?php echo esc_attr( $this->name( 'count' ) ); ?>" value="<?php echo esc_attr( $s['count'] ); ?>" min="6" max="40" step="1" class="small-text" />
							<span class="description"><?php esc_html_e( 'Fewer are shown on small screens.', 'velvet-leap-glade-login' ); ?></span>
						</p>
						<p class="vlgl-field">
							<label for="vlgl-vividness"><?php esc_html_e( 'Liveliness', 'velvet-leap-glade-login' ); ?></label>
							<span class="vlgl-range">
								<span class="description"><?php esc_html_e( 'Calm', 'velvet-leap-glade-login' ); ?></span>
								<input type="range" id="vlgl-vividness" name="<?php echo esc_attr( $this->name( 'vividness' ) ); ?>" value="<?php echo esc_attr( $s['vividness'] ); ?>" min="1" max="5" step="1" />
								<span class="description"><?php esc_html_e( 'Lively', 'velvet-leap-glade-login' ); ?></span>
							</span>
						</p>
					</section>

					<section class="vlgl-section">
						<h2><?php esc_html_e( 'Colors', 'velvet-leap-glade-login' ); ?></h2>
						<div class="vlgl-options vlgl-palettes">
							<?php
							foreach ( $palettes as $slug => $palette ) {
								$this->radio( 'palette', $slug, $s['palette'], $palette['label'], '', $this->swatches( $palette['colors'] ) );
							}
							$this->radio( 'palette', 'custom', $s['palette'], __( 'Custom', 'velvet-leap-glade-login' ), '', $this->swatches( $s['custom'], 'vlgl-custom-swatches' ) );
							?>
						</div>
						<div class="vlgl-custom" id="vlgl-custom" <?php echo 'custom' === $s['palette'] ? '' : 'hidden'; ?>>
							<?php foreach ( $labels as $key => $label ) : ?>
								<p class="vlgl-field">
									<label for="vlgl-color-<?php echo esc_attr( $key ); ?>"><?php echo esc_html( $label ); ?></label>
									<input type="text" class="vlgl-color" id="vlgl-color-<?php echo esc_attr( $key ); ?>" data-key="<?php echo esc_attr( $key ); ?>" name="<?php echo esc_attr( VLGL_Settings::OPTION . '[custom][' . $key . ']' ); ?>" value="<?php echo esc_attr( $s['custom'][ $key ] ); ?>" />
								</p>
							<?php endforeach; ?>
						</div>
						<p class="vlgl-warning notice notice-warning inline" id="vlgl-contrast" role="status" hidden></p>
						<p class="description"><?php esc_html_e( 'In the Realistic style the butterflies keep their natural colors; the palette colors the page.', 'velvet-leap-glade-login' ); ?></p>
					</section>

					<section class="vlgl-section">
						<h2><?php esc_html_e( 'Logo', 'velvet-leap-glade-login' ); ?></h2>
						<div class="vlgl-media" data-target="logo">
							<input type="hidden" id="vlgl-logo-id" name="<?php echo esc_attr( $this->name( 'logo_id' ) ); ?>" value="<?php echo esc_attr( $s['logo_id'] ); ?>" />
							<div class="vlgl-media__thumb" id="vlgl-logo-thumb"><?php echo $logo_url ? '<img src="' . esc_url( $logo_url ) . '" alt="" />' : ''; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></div>
							<button type="button" class="button" id="vlgl-logo-pick"><?php esc_html_e( 'Choose logo', 'velvet-leap-glade-login' ); ?></button>
							<button type="button" class="button-link" id="vlgl-logo-remove" <?php echo $logo_url ? '' : 'hidden'; ?>><?php esc_html_e( 'Remove', 'velvet-leap-glade-login' ); ?></button>
						</div>
						<p class="description">
							<?php
							echo esc_html(
								$theme_logo
									? __( 'If you do not choose one, the logo set in your theme is used.', 'velvet-leap-glade-login' )
									: __( 'If you do not choose one, no logo is shown.', 'velvet-leap-glade-login' )
							);
							?>
						</p>
					</section>

					<section class="vlgl-section">
						<h2><?php esc_html_e( 'Texts', 'velvet-leap-glade-login' ); ?></h2>
						<p class="vlgl-field">
							<label for="vlgl-title"><?php esc_html_e( 'Title', 'velvet-leap-glade-login' ); ?></label>
							<input type="text" id="vlgl-title" class="regular-text" name="<?php echo esc_attr( $this->name( 'title' ) ); ?>" value="<?php echo esc_attr( $s['title'] ); ?>" placeholder="<?php echo esc_attr__( 'Log in', 'velvet-leap-glade-login' ); ?>" />
						</p>
						<p class="vlgl-field">
							<label for="vlgl-welcome"><?php esc_html_e( 'Welcome line', 'velvet-leap-glade-login' ); ?></label>
							<input type="text" id="vlgl-welcome" class="regular-text" name="<?php echo esc_attr( $this->name( 'welcome' ) ); ?>" value="<?php echo esc_attr( $s['welcome'] ); ?>" />
						</p>
						<p class="vlgl-field">
							<label for="vlgl-footer"><?php esc_html_e( 'Closing line', 'velvet-leap-glade-login' ); ?></label>
							<input type="text" id="vlgl-footer" class="regular-text" name="<?php echo esc_attr( $this->name( 'footer' ) ); ?>" value="<?php echo esc_attr( $s['footer'] ); ?>" />
						</p>
						<p class="description"><?php esc_html_e( 'The closing line sits at the bottom of the page. Your privacy policy link, if you have one, is kept.', 'velvet-leap-glade-login' ); ?></p>
					</section>

					<section class="vlgl-section">
						<h2><?php esc_html_e( 'Error message', 'velvet-leap-glade-login' ); ?></h2>
						<p>
							<label>
								<input type="checkbox" id="vlgl-friendly" name="<?php echo esc_attr( $this->name( 'friendly_error' ) ); ?>" value="1" <?php checked( $s['friendly_error'], 1 ); ?> />
								<?php esc_html_e( 'Use one friendly message for wrong usernames and passwords', 'velvet-leap-glade-login' ); ?>
							</label>
						</p>
						<p class="description"><?php esc_html_e( 'WordPress normally tells visitors whether a username exists. A single generic message avoids giving that away.', 'velvet-leap-glade-login' ); ?></p>
						<p class="vlgl-field">
							<label for="vlgl-error-text"><?php esc_html_e( 'Message', 'velvet-leap-glade-login' ); ?></label>
							<input type="text" id="vlgl-error-text" class="regular-text" name="<?php echo esc_attr( $this->name( 'error_text' ) ); ?>" value="<?php echo esc_attr( $s['error_text'] ); ?>" placeholder="<?php echo esc_attr( VLGL_Login::default_error_text() ); ?>" />
						</p>
					</section>

					<section class="vlgl-section">
						<h2><?php esc_html_e( 'Background', 'velvet-leap-glade-login' ); ?></h2>
						<div class="vlgl-options">
							<?php
							$this->radio( 'bg_mode', 'solid', $s['bg_mode'], __( 'Plain color', 'velvet-leap-glade-login' ) );
							$this->radio( 'bg_mode', 'gradient', $s['bg_mode'], __( 'Soft gradient', 'velvet-leap-glade-login' ) );
							$this->radio( 'bg_mode', 'image', $s['bg_mode'], __( 'Image', 'velvet-leap-glade-login' ) );
							?>
						</div>
						<div id="vlgl-bg-image" <?php echo 'image' === $s['bg_mode'] ? '' : 'hidden'; ?>>
							<div class="vlgl-media">
								<input type="hidden" id="vlgl-bg-id" name="<?php echo esc_attr( $this->name( 'bg_image_id' ) ); ?>" value="<?php echo esc_attr( $s['bg_image_id'] ); ?>" />
								<div class="vlgl-media__thumb" id="vlgl-bg-thumb"><?php echo $bg_url ? '<img src="' . esc_url( $bg_url ) . '" alt="" />' : ''; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></div>
								<button type="button" class="button" id="vlgl-bg-pick"><?php esc_html_e( 'Choose image', 'velvet-leap-glade-login' ); ?></button>
								<button type="button" class="button-link" id="vlgl-bg-remove" <?php echo $bg_url ? '' : 'hidden'; ?>><?php esc_html_e( 'Remove', 'velvet-leap-glade-login' ); ?></button>
							</div>
							<p class="vlgl-field">
								<label for="vlgl-overlay"><?php esc_html_e( 'Veil over the image', 'velvet-leap-glade-login' ); ?></label>
								<span class="vlgl-range">
									<input type="range" id="vlgl-overlay" name="<?php echo esc_attr( $this->name( 'bg_overlay' ) ); ?>" value="<?php echo esc_attr( $s['bg_overlay'] ); ?>" min="0" max="90" step="5" />
									<output id="vlgl-overlay-out"><?php echo esc_html( $s['bg_overlay'] ); ?>%</output>
								</span>
							</p>
							<p class="description"><?php esc_html_e( 'The veil uses your background color and keeps the form readable.', 'velvet-leap-glade-login' ); ?></p>
						</div>
					</section>

					<?php submit_button(); ?>
				</form>

				<aside class="vlgl-preview" aria-label="<?php esc_attr_e( 'Preview', 'velvet-leap-glade-login' ); ?>">
					<h2><?php esc_html_e( 'Preview', 'velvet-leap-glade-login' ); ?></h2>
					<iframe id="vlgl-preview-frame" title="<?php esc_attr_e( 'Login page preview', 'velvet-leap-glade-login' ); ?>" src="<?php echo esc_url( $preview ); ?>"></iframe>
					<p class="description"><?php esc_html_e( 'Changes appear here as you make them. Move the mouse over the preview to see the butterflies react. Remember to save.', 'velvet-leap-glade-login' ); ?></p>
				</aside>
			</div>
		</div>
		<?php
	}

	/**
	 * Small color swatches for a palette card.
	 *
	 * @param array  $colors Colors.
	 * @param string $extra_class Extra class.
	 * @return string Escaped HTML.
	 */
	private function swatches( $colors, $extra_class = '' ) {
		$html = '<span class="vlgl-swatches ' . esc_attr( $extra_class ) . '" aria-hidden="true">';
		foreach ( array( 'bg', 'text', 'button', 'butterfly', 'accent' ) as $key ) {
			$html .= '<i data-key="' . esc_attr( $key ) . '" style="background:' . esc_attr( $colors[ $key ] ) . '"></i>';
		}
		return $html . '</span>';
	}

	/**
	 * The preview page shown in the settings iframe.
	 */
	public function preview() {
		if ( ! current_user_can( 'manage_options' ) ) {
			wp_die( esc_html__( 'You do not have permission to view this preview.', 'velvet-leap-glade-login' ), '', array( 'response' => 403 ) );
		}
		check_admin_referer( 'vlgl_preview' );

		$s = VLGL_Settings::get();
		wp_enqueue_style( 'login' );
		VLGL_Login::enqueue_assets( $s, true );

		$classes = array_merge( array( 'login', 'login-action-login', 'wp-core-ui', 'js', 'vlgl-preview' ), VLGL_Login::classes_for( $s ) );

		header( 'Content-Type: text/html; charset=' . get_option( 'blog_charset' ) );
		header( 'X-Robots-Tag: noindex' );
		?>
<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>" />
	<meta name="viewport" content="width=device-width, initial-scale=1.0" />
	<meta name="robots" content="noindex, nofollow" />
	<title><?php esc_html_e( 'Preview', 'velvet-leap-glade-login' ); ?></title>
		<?php wp_print_styles(); ?>
</head>
<body class="<?php echo esc_attr( implode( ' ', $classes ) ); ?>">
	<div id="login">
		<h1 role="presentation" class="wp-login-logo"><a href="#" tabindex="-1"><?php echo esc_html( get_bloginfo( 'name' ) ); ?></a></h1>
		<?php echo VLGL_Login::intro_html( $s ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Escaped in intro_html(). ?>
		<form name="loginform" id="loginform" onsubmit="return false;">
			<p>
				<label for="user_login"><?php esc_html_e( 'Username or Email Address', 'velvet-leap-glade-login' ); ?></label>
				<input type="text" id="user_login" class="input ltr" value="" size="20" autocomplete="off" />
			</p>
			<div class="user-pass-wrap">
				<label for="user_pass"><?php esc_html_e( 'Password', 'velvet-leap-glade-login' ); ?></label>
				<div class="wp-pwd">
					<input type="password" id="user_pass" class="input password-input ltr" value="" size="20" autocomplete="off" />
				</div>
			</div>
			<p class="forgetmenot">
				<input type="checkbox" id="rememberme" value="forever" />
				<label for="rememberme"><?php esc_html_e( 'Remember Me', 'velvet-leap-glade-login' ); ?></label>
			</p>
			<p class="submit">
				<input type="submit" id="wp-submit" class="button button-primary button-large" value="<?php echo esc_attr__( 'Log In', 'velvet-leap-glade-login' ); ?>" />
			</p>
		</form>
		<p id="nav"><a href="#" tabindex="-1"><?php esc_html_e( 'Lost your password?', 'velvet-leap-glade-login' ); ?></a></p>
		<p id="backtoblog"><a href="#" tabindex="-1">&larr; <?php echo esc_html( sprintf( /* translators: %s: site name. */ __( 'Go to %s', 'velvet-leap-glade-login' ), get_bloginfo( 'name' ) ) ); ?></a></p>
	</div>
		<?php echo VLGL_Login::footer_html( $s ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Escaped in footer_html(). ?>
		<?php wp_print_scripts(); ?>
</body>
</html>
		<?php
		exit;
	}
}

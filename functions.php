<?php
/**
 * Nyeri Club theme. Markup and interface only. All rules and data live in the plugin.
 */
defined( 'ABSPATH' ) || exit;

define( 'NCA_THEME_VERSION', '2.9.33' );

require_once get_theme_file_path( 'inc/classes.php' );
require_once get_theme_file_path( 'inc/updater.php' );
NCA_Theme_Updater::init();

/** Let WordPress update this theme on its own. */
add_filter(
	'auto_update_theme',
	static function ( $update, $item ) {
		return ( is_object( $item ) && NCA_Theme_Updater::SLUG === ( $item->theme ?? '' ) ) ? true : $update;
	},
	10,
	2
);

add_action(
	'after_setup_theme',
	static function () {
		add_theme_support( 'title-tag' );
		add_theme_support( 'html5', array( 'script', 'style' ) );
	}
);

/** Plugin must be active. Show a plain notice otherwise. */
add_action(
	'template_redirect',
	static function () {
		if ( ! class_exists( 'NCA\\Plugin' ) && ! is_admin() ) {
			wp_die( 'Activate the Nyeri Club App plugin to use this theme.', 'Plugin missing', array( 'response' => 503 ) );
		}
	},
	1
);

/** Show an admin notice when the plugin is inactive or the two versions differ. */
add_action(
	'admin_notices',
	static function () {
		if ( ! current_user_can( 'activate_plugins' ) ) {
			return;
		}
		$plugin = 'nyeri-club-plugin/nyeri-club.php';
		if ( ! function_exists( 'is_plugin_active' ) ) {
			require_once ABSPATH . 'wp-admin/includes/plugin.php';
		}
		if ( ! is_plugin_active( $plugin ) ) {
			if ( ! file_exists( WP_PLUGIN_DIR . '/' . $plugin ) ) {
				return;
			}
			$url = wp_nonce_url( admin_url( 'plugins.php?action=activate&plugin=' . rawurlencode( $plugin ) ), 'activate-plugin_' . $plugin );
			echo '<div class="notice notice-error"><p><strong>Nyeri Club App plugin is inactive.</strong> The app needs it to work. <a class="button button-primary" href="' . esc_url( $url ) . '">Activate Nyeri Club App</a></p></div>';
			return;
		}
		if ( defined( 'NCA_VERSION' ) && NCA_VERSION !== NCA_THEME_VERSION ) {
			printf(
				'<div class="notice notice-warning"><p><strong>Nyeri Club App versions differ.</strong> Plugin %1$s, theme %2$s. Update both to the same version.</p></div>',
				esc_html( NCA_VERSION ),
				esc_html( NCA_THEME_VERSION )
			);
		}
	}
);

add_action(
	'wp_enqueue_scripts',
	static function () {
		$css  = get_theme_file_path( 'assets/dist/app.css' );
		$js   = get_theme_file_path( 'assets/dist/app.js' );
		$init = get_theme_file_path( 'assets/dist/theme-init.js' );
		wp_enqueue_style( 'nca-app', get_theme_file_uri( 'assets/dist/app.css' ), array(), file_exists( $css ) ? (string) filemtime( $css ) : NCA_THEME_VERSION );
		wp_enqueue_script( 'nca-theme', get_theme_file_uri( 'assets/dist/theme-init.js' ), array(), file_exists( $init ) ? (string) filemtime( $init ) : NCA_THEME_VERSION, array( 'in_footer' => false ) );
		wp_enqueue_script( 'nca-app', get_theme_file_uri( 'assets/dist/app.js' ), array(), file_exists( $js ) ? (string) filemtime( $js ) : NCA_THEME_VERSION, array( 'in_footer' => true, 'strategy' => 'defer' ) );

		// Nothing else loads on the front end.
		wp_dequeue_style( 'wp-block-library' );
		wp_dequeue_style( 'wp-block-library-theme' );
		wp_dequeue_style( 'global-styles' );
		wp_dequeue_style( 'classic-theme-styles' );
	},
	100
);

/** File version for our JS and CSS. */
function nca_asset_version( string $src ): string {
	if ( false !== strpos( $src, 'app.css' ) ) {
		$file = 'assets/dist/app.css';
	} elseif ( false !== strpos( $src, 'theme-init.js' ) ) {
		$file = 'assets/dist/theme-init.js';
	} else {
		$file = 'assets/dist/app.js';
	}
	$path = get_theme_file_path( $file );
	return file_exists( $path ) ? (string) filemtime( $path ) : NCA_THEME_VERSION;
}

/** Put the file version back if another plugin removes query strings from our JS and CSS. */
function nca_asset_src_version( $src, $handle ) {
	if ( ! in_array( $handle, array( 'nca-app', 'nca-theme' ), true ) || ! is_string( $src ) || '' === $src || false !== strpos( $src, 'ver=' ) ) {
		return $src;
	}
	return add_query_arg( 'ver', nca_asset_version( $src ), $src );
}
add_filter( 'script_loader_src', 'nca_asset_src_version', PHP_INT_MAX, 2 );
add_filter( 'style_loader_src', 'nca_asset_src_version', PHP_INT_MAX, 2 );

/** Final tag repair for the same problem, after other plugins finish changing the src. */
function nca_asset_tag_version( $tag, $handle, $src ) {
	if ( ! in_array( $handle, array( 'nca-app', 'nca-theme' ), true ) || ! is_string( $tag ) || false !== strpos( $tag, 'ver=' ) ) {
		return $tag;
	}
	$with = add_query_arg( 'ver', nca_asset_version( (string) $src ), (string) $src );
	return str_replace( (string) $src, $with, $tag );
}
add_filter( 'script_loader_tag', 'nca_asset_tag_version', PHP_INT_MAX, 3 );
add_filter( 'style_loader_tag', 'nca_asset_tag_version', PHP_INT_MAX, 3 );

add_action(
	'init',
	static function () {
		remove_action( 'wp_head', 'print_emoji_detection_script', 7 );
		remove_action( 'wp_print_styles', 'print_emoji_styles' );
		remove_action( 'wp_head', 'wp_oembed_add_discovery_links' );
		remove_action( 'wp_head', 'wp_oembed_add_host_js' );
		remove_action( 'wp_head', 'rsd_link' );
		remove_action( 'wp_head', 'wlwmanifest_link' );
		remove_action( 'wp_head', 'wp_shortlink_wp_head' );
		remove_action( 'wp_head', 'rest_output_link_wp_head' );
		remove_action( 'template_redirect', 'rest_output_link_header', 11 );
	}
);

add_filter( 'wp_robots', static fn( $r ) => array( 'noindex' => true, 'nofollow' => true ) );
// WordPress prints background prefetch rules inline. The strict policy refuses inline script.
add_filter( 'wp_speculation_rules_configuration', '__return_null' );

/** Preload the one font file. */
add_action(
	'wp_head',
	static function () {
		printf( '<link rel="preload" href="%s" as="font" type="font/woff2" crossorigin>' . "\n", esc_url( get_theme_file_uri( 'assets/fonts/onest-latin-wght-normal.woff2' ) ) );
	},
	1
);

/** Boot data as inert JSON so the strict content security policy stays intact. */
function nca_boot_json(): void {
	if ( ! class_exists( 'NCA\\Frontend\\Router' ) ) {
		return;
	}
	$flags = JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_UNESCAPED_SLASHES;
	echo '<script type="application/json" id="nca-boot">' . wp_json_encode( NCA\Frontend\Router::boot_data(), $flags ) . '</script>' . "\n"; // phpcs:ignore WordPress.Security.EscapeOutput
}

/** Logo image used in headers. */
function nca_logo( string $class = 'size-10' ): void {
	printf(
		'<img src="%s" alt="%s" width="64" height="64" class="%s rounded-full object-contain" decoding="async">',
		esc_url( NCA\Core\Branding::logo_url( 'thumbnail' ) ),
		esc_attr( NCA\Core\Settings::get( 'display.club_name', 'Nyeri Club' ) ),
		esc_attr( $class )
	);
}

/** Round avatar: the person's picture, or their initial. */
function nca_avatar( WP_User $u, string $class = 'size-10' ): void {
	$url = NCA\Core\Branding::avatar_url( $u->ID );
	if ( $url ) {
		printf( '<img src="%s" alt="" class="%s rounded-full object-cover" width="64" height="64" decoding="async">', esc_url( $url ), esc_attr( $class ) );
		return;
	}
	printf( '<span class="%s grid place-items-center rounded-full bg-brand-100 text-sm font-bold text-brand-700">%s</span>', esc_attr( $class ), esc_html( mb_strtoupper( mb_substr( $u->first_name ?: $u->display_name, 0, 1 ) ) ) );
}

/** One skeleton block. Matches the content layout so nothing jumps when data arrives. */
function nca_skel( string $class ): void {
	printf( '<div class="%s %s"></div>', esc_attr( nca_util( 'skel' ) ), esc_attr( $class ) );
}

/**
 * Opens a page in the right frame for whoever is looking: staff get the side menu and bottom bar,
 * members get a slim header, visitors get the logo. Close it with nca_page_close().
 */
function nca_page_open( string $active, string $title, string $sub = '' ): void {
	$GLOBALS['nca_mode'] = 'guest';
	if ( is_user_logged_in() ) {
		$GLOBALS['nca_mode'] = NCA\Core\Roles::uses_staff_app( wp_get_current_user() ) ? 'staff' : 'member';
	}
	get_template_part( 'template-parts/layout/' . $GLOBALS['nca_mode'] . '-open', null, array( 'active' => $active, 'title' => $title, 'subtitle' => $sub ) );
}

function nca_page_close( string $active ): void {
	get_template_part( 'template-parts/layout/' . ( $GLOBALS['nca_mode'] ?? 'guest' ) . '-close', null, array( 'active' => $active ) );
}

// WordPress prints a few inline style tags of its own. The strict content security policy refuses them,
// and this theme draws everything from one compiled stylesheet, so they never load.
add_action(
	'init',
	static function () {
		remove_action( 'wp_head', 'wp_print_auto_sizes_contain_css_fix', 1 );
		remove_action( 'wp_enqueue_scripts', 'wp_enqueue_global_styles' );
		remove_action( 'wp_enqueue_scripts', 'wp_enqueue_classic_theme_styles' );
		remove_action( 'wp_footer', 'wp_enqueue_global_styles', 1 );
		remove_action( 'wp_body_open', 'wp_global_styles_render_svg_filters' );
		remove_action( 'wp_head', 'wp_print_font_faces', 50 );
		remove_action( 'wp_head', 'wp_print_font_faces_from_style_variations', 50 );
		add_filter( 'wp_img_tag_add_auto_sizes', '__return_false' );
		add_filter( 'should_load_separate_core_block_assets', '__return_true' );
	},
	20
);

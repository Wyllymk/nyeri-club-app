<?php
/**
 * Updates from GitHub releases.
 *
 * The theme downloads the release asset straight from GitHub. When the repo
 * is private, the server-side token is attached to the download request, so
 * the token never reaches a browser. The zip is built by GitHub Actions on a
 * tag and named nyeri-club-app.zip.
 */

defined( 'ABSPATH' ) || exit;

final class NCA_Theme_Updater {
	const REPO  = 'Wyllymk/nyeri-club-app';
	const SLUG  = 'nyeri-club-app';
	const ASSET = 'nyeri-club-app.zip';
	const CACHE = 'nca_release_theme_v2';

	public static function init(): void {
		add_filter( 'pre_set_site_transient_update_themes', array( __CLASS__, 'check' ) );
		add_filter( 'themes_api', array( __CLASS__, 'info' ), 10, 3 );
		add_filter( 'http_request_args', array( __CLASS__, 'auth_download' ), 10, 2 );
		add_action( 'init', array( __CLASS__, 'serve' ), 1 );
		add_action( 'load-update-core.php', array( __CLASS__, 'refresh_check' ) );
		add_action( 'load-themes.php', array( __CLASS__, 'refresh_check' ) );
		add_action( 'admin_notices', array( __CLASS__, 'token_notice' ) );
	}

	/** Say why updates cannot be checked, instead of failing in silence. */
	public static function token_notice(): void {
		if ( ! current_user_can( 'update_themes' ) || '' !== self::token() ) {
			return;
		}
		echo '<div class="notice notice-warning"><p><strong>Nyeri Club App updates:</strong> add <code>define( \'NCA_GITHUB_TOKEN\', \'github_pat_...\' );</code> to wp-config.php so WordPress can read the private GitHub releases.</p></div>';
	}

	/** Drop a stale WordPress update cache, so the Themes and Updates screens ask GitHub again. */
	public static function refresh_check(): void {
		if ( ! current_user_can( 'update_themes' ) ) {
			return;
		}
		$t = get_site_transient( 'update_themes' );
		if ( is_object( $t ) && ! empty( $t->last_checked ) && ( time() - (int) $t->last_checked ) < 5 * MINUTE_IN_SECONDS ) {
			return;
		}
		delete_site_transient( 'update_themes' );
		delete_transient( self::CACHE );
	}

	public static function repo(): string {
		return defined( 'NCA_GITHUB_REPO' ) && NCA_GITHUB_REPO ? (string) NCA_GITHUB_REPO : self::REPO;
	}

	public static function token(): string {
		return defined( 'NCA_GITHUB_TOKEN' ) ? (string) NCA_GITHUB_TOKEN : '';
	}

	public static function headers( bool $asset = false ): array {
		$h = array(
			'Accept'     => $asset ? 'application/octet-stream' : 'application/vnd.github+json',
			'User-Agent' => 'nyeri-club-app/' . NCA_THEME_VERSION,
		);
		$t = self::token();
		if ( '' !== $t ) {
			$h['Authorization'] = 'Bearer ' . $t;
		}
		return $h;
	}

	public static function release( bool $fresh = false ): ?array {
		if ( ! $fresh ) {
			$hit = get_transient( self::CACHE );
			if ( is_array( $hit ) && isset( $hit['version'] ) ) {
				return $hit;
			}
		}
		$res = wp_remote_get(
			'https://api.github.com/repos/' . self::repo() . '/releases/latest',
			array( 'timeout' => 15, 'headers' => self::headers() )
		);
		if ( is_wp_error( $res ) || 200 !== (int) wp_remote_retrieve_response_code( $res ) ) {
			set_transient( self::CACHE, array( 'error' => 1 ), 15 * MINUTE_IN_SECONDS );
			return null;
		}
		$body = json_decode( (string) wp_remote_retrieve_body( $res ), true );
		if ( ! is_array( $body ) || empty( $body['tag_name'] ) ) {
			return null;
		}
		$out = array(
			'version' => ltrim( (string) $body['tag_name'], 'vV' ),
			'notes'   => (string) ( $body['body'] ?? '' ),
			'url'     => (string) ( $body['html_url'] ?? '' ),
			'date'    => (string) ( $body['published_at'] ?? '' ),
			'asset'   => '',
		);
		foreach ( (array) ( $body['assets'] ?? array() ) as $asset ) {
			if ( self::ASSET === ( $asset['name'] ?? '' ) && ! empty( $asset['browser_download_url'] ) ) {
				$out['asset'] = (string) $asset['browser_download_url'];
				break;
			}
		}
		set_transient( self::CACHE, $out, 6 * HOUR_IN_SECONDS );
		return $out;
	}

	public static function key( string $version ): string {
		return wp_hash( 'nca-upgrade|theme|' . $version );
	}

	public static function package_url( string $version ): string {
		return add_query_arg(
			array(
				'nca_update' => 'theme',
				'v'          => rawurlencode( $version ),
				'key'        => self::key( $version ),
			),
			home_url( '/' )
		);
	}

	public static function check( $transient ) {
		if ( ! is_object( $transient ) || empty( $transient->checked ) ) {
			return $transient;
		}
		// Ask GitHub again on every update check, so a new release appears at once.
		$rel = self::release( true );
		if ( ! $rel || empty( $rel['asset'] ) || ! version_compare( NCA_THEME_VERSION, $rel['version'], '<' ) ) {
			return $transient;
		}
		$transient->response[ self::SLUG ] = array(
			'theme'       => self::SLUG,
			'new_version' => $rel['version'],
			'url'         => $rel['url'],
			'package'     => $rel['asset'],
			'requires'    => '6.4',
			'requires_php' => '8.0',
		);
		return $transient;
	}

	public static function info( $result, string $action, $args ) {
		if ( 'theme_information' !== $action || ! is_object( $args ) || self::SLUG !== ( $args->slug ?? '' ) ) {
			return $result;
		}
		$rel     = self::release();
		$version = $rel['version'] ?? NCA_THEME_VERSION;
		$date    = $rel['date'] ?? '';
		$download = $rel['asset'] ?? '';
		$base = get_template_directory_uri() . '/assets/';
		$changelog = '<h4>2.9.26 — 21 December 2026</h4><ul><li>Dashboard, desk, tee sheet, book, member home, front desk and settings use first-screen data in the HTML boot block.</li><li>Desk home loads today\'s visitors and tee sheet in one request.</li><li>Links prefetch the next page on hover, focus and touch; API data is prefetched for screens that still load by API.</li></ul>'
			. '<h4>2.9.25 — 21 December 2026</h4><ul><li>Reciprocal Members now loads its list and the club picker in one API call, and Clubs loads its clubs and visits in one API call.</li><li>An admin notice now warns when the Nyeri Club App plugin is inactive after an update, with an Activate button, and when the plugin and theme versions differ.</li></ul>'
			. '<h4>2.9.24 — 20 December 2026</h4><ul><li>The JS and CSS version is now put back after other plugins finish filtering the tag, so the sign in page and every other page loads the current files.</li></ul>'
			. '<h4>2.9.23 — 20 December 2026</h4><ul><li>Settings, Sign in and security now has a days field for each role session length. Member and chairman default to 180 days; staff roles default to 30 days.</li><li>Help now explains session length and app updates. Settings loads its data in one request.</li><li>Sign in page JS and CSS always carry a version. The logo uses the small thumbnail file. The service worker caches versioned assets and no longer stays cached for 12 hours.</li></ul>'
			. '<h4>2.9.22 — 20 December 2026</h4><ul><li>"My bookings" now shows today\'s bookings, including ones that already started; member home hides started rounds.</li><li>Book page now uses the real sheet capacity for slot dots and labels.</li><li>Clubs page reciprocal visits now load at once in pages of 10, with Previous/Next paging and an All visits link that opens the Reciprocal Members visits tab.</li><li>Renamed Reciprocal members to Reciprocal Members across the theme.</li><li>New page loader shows an accurate skeleton at once on link clicks for every page, and list skeletons match real rows.</li></ul>'
			. '<h4>2.9.21 — 19 December 2026</h4><ul><li>Staff layout and Help now match each role; Help shows only pages and actions the role can use.</li><li>Menus and buttons now follow capabilities, with read-only tee sheet and visitor screens where needed.</li><li>Added a Sign out button to the profile modal for desktop users.</li><li>Removing a schedule rule or block now clears the calendar note.</li></ul>'
			. '<h4>2.9.20 — 16 December 2026</h4><ul><li>Version aligned with the plugin. No theme changes.</li></ul>'
			. '<h4>2.9.19 — 16 December 2026</h4><ul><li>Version aligned with the plugin. No theme changes.</li></ul>'
			. '<h4>2.9.17 — 16 December 2026</h4><ul><li>Login page card sits closer to center on phones, with privacy terms at the bottom.</li></ul>'
			. '<h4>2.9.16 — 16 December 2026</h4><ul><li>Today page cards use the front desk layout with balanced In/Out cells.</li><li>Dashboard lists wrap better on phones.</li><li>Help pages and READMEs document pages, roles and VMS import.</li></ul>'
			. '<h4>2.9.15 — 16 December 2026</h4><ul><li>Front desk cards no longer show phone numbers and keep balanced In/Out cells on mobile.</li><li>Reciprocal visit form and profile show casual visit limits.</li></ul>'
			. '<h4>2.9.13 — 15 December 2026</h4><ul><li>Sign in button shows Checking browser while Cloudflare runs.</li><li>Disabled buttons stay visible with a muted background.</li><li>Cloudflare card: set the Turnstile widget to Invisible in the Cloudflare dashboard to hide the card. The code already uses interaction-only.</li></ul>'
			. '<h4>2.9.12 — 15 December 2026</h4><ul><li>Staff form offers Golf admin.</li><li>Staff page is for the general manager only.</li></ul>'
			. '<h4>2.9.11 — 15 December 2026</h4><ul><li>Version aligned with the plugin. No theme changes.</li></ul>'
			. '<h4>2.9.10 — 15 December 2026</h4><ul><li>The theme site link points to the GitHub repository.</li></ul>'
			. '<h4>2.9.9 — 15 December 2026</h4><ul><li>The confirm sign-in page has better contrast in light and dark mode.</li><li>The Back to sign in button is visible in light mode.</li><li>The theme has a new screenshot and author details.</li><li>The name is Nyeri Club App on the login page.</li><li>Tested on WordPress 7.2.</li></ul>'
			. '<h4>2.9.8 — 15 December 2026</h4><ul><li>The security check no longer blocks sign-in before it finishes.</li><li>The check box shows only when Cloudflare needs it.</li><li>No empty space under the login form.</li></ul>'
			. '<h4>2.9.7 — 15 December 2026</h4><ul><li>Better contrast in light and dark mode.</li><li>The profile avatar shows a tap hint.</li><li>Members get a Profile tab in the phone bottom menu.</li><li>The tee times page no longer scrolls sideways on a phone.</li><li>Slot labels wrap instead of being cut off.</li><li>Styles and scripts update at once after an update.</li></ul>'
			. '<h4>2.9.3 — 14 December 2026</h4><ul><li>Updates now download the release asset straight from GitHub.</li><li>The server-side token is attached to the download request only.</li></ul>'
			. '<h4>2.9.2 — 14 December 2026</h4><ul><li>Activity log on every person and club sheet.</li><li>Mobile card fixes.</li></ul>';
		$faq = '<h4>Does it update itself?</h4><p>Yes. It checks GitHub releases and downloads the zip straight from GitHub.</p>'
			. '<h4>Is a token needed?</h4><p>Only if the repo is private. Set NCA_GITHUB_TOKEN in wp-config.php. The token stays on the server.</p>'
			. '<h4>What does it include?</h4><p>Light glass interface for the Nyeri Club App: sign in, book a tee time, my bookings, my guests, the tee sheet, the gate desk, members, suppliers, accommodation, reports, audit log and settings.</p>';
		return (object) array(
			'name'           => 'Nyeri Club App',
			'slug'           => self::SLUG,
			'version'        => $version,
			'author'         => '<a href="https://wilsondevops.com">Wilson Mbuthia</a>',
			'author_profile' => 'https://wilsondevops.com',
			'homepage'       => 'https://github.com/Wyllymk/nyeri-club-app',
			'screenshot_url' => get_template_directory_uri() . '/screenshot.png',
			'preview_url'    => 'https://app.nyericlub.co.ke',
			'download_link'  => $download,
			'last_updated'   => $date,
			'requires'       => '6.4',
			'requires_php'   => '8.0',
			'sections'       => array(
				'description' => '<h3>Nyeri Club App theme</h3>'
					. '<p>The interface for the Nyeri Club App. It works with the Nyeri Club App plugin and the Android app. It installs as a PWA.</p>'
					. '<ul>'
					. '<li>Sign in with a password, a sign-in link or a six-digit code.</li>'
					. '<li>Tee times, the tee sheet, bookings, guests, the gate desk, members, suppliers, accommodation, reports, settings and the audit log.</li>'
					. '<li>Light and dark mode, a phone bottom menu and a profile tab for members.</li>'
					. '<li>Installable on a phone with the web app manifest and service worker.</li>'
					. '</ul>'
					. '<p>Requires WordPress 6.4 or newer (tested on WordPress ' . esc_html( get_bloginfo( 'version' ) ) . ') and PHP 8.0 or newer. The Nyeri Club App plugin is required.</p>',
				'faq'         => $faq,
				'changelog'   => $changelog,
			),
		);
	}

	/** Streams a release zip to the updater. The token stays on the server. */
	public static function serve(): void {
		if ( ! isset( $_GET['nca_update'] ) ) { // phpcs:ignore WordPress.Security.NonceVerification
			return;
		}
		if ( 'theme' !== sanitize_key( wp_unslash( $_GET['nca_update'] ) ) ) { // phpcs:ignore WordPress.Security.NonceVerification
			return;
		}
		nocache_headers();

		$v   = isset( $_GET['v'] ) ? (string) wp_unslash( $_GET['v'] ) : ''; // phpcs:ignore WordPress.Security.NonceVerification
		$key = isset( $_GET['key'] ) ? (string) wp_unslash( $_GET['key'] ) : ''; // phpcs:ignore WordPress.Security.NonceVerification

		$hit = 'nca_t_' . md5( 'update:' . ( $_SERVER['REMOTE_ADDR'] ?? '' ) ); // phpcs:ignore WordPress.Security.ValidatedSanitizedInput
		$n   = (int) get_transient( $hit );
		if ( $n >= 30 ) {
			status_header( 429 );
			exit( 'Too many requests' );
		}
		set_transient( $hit, $n + 1, 600 );

		if ( '' === $v || ! hash_equals( self::key( $v ), $key ) ) {
			status_header( 403 );
			exit( 'Forbidden' );
		}

		$rel = self::release( true );
		if ( ! $rel || empty( $rel['asset'] ) || version_compare( $rel['version'], $v, '<' ) ) {
			status_header( 404 );
			exit( 'Not found' );
		}

		$res = wp_remote_get( $rel['asset'], array( 'timeout' => 120, 'headers' => self::headers( true ) ) );
		if ( is_wp_error( $res ) || 200 !== (int) wp_remote_retrieve_response_code( $res ) ) {
			status_header( 502 );
			exit( 'Upstream error' );
		}

		$body = (string) wp_remote_retrieve_body( $res );
		header( 'Content-Type: application/zip' );
		header( 'Content-Disposition: attachment; filename="' . self::ASSET . '"' );
		header( 'Content-Length: ' . strlen( $body ) );
		echo $body; // phpcs:ignore WordPress.Security.EscapeOutput
		exit;
	}

	/** Attach the server-side token to GitHub download requests. */
	public static function auth_download( $args, $url ) {
		if ( ! is_array( $args ) ) {
			return $args;
		}
		$urlStr = (string) $url;
		if ( false === strpos( $urlStr, 'github.com/' . self::repo() ) && false === strpos( $urlStr, 'api.github.com/repos/' . self::repo() ) ) {
			return $args;
		}
		$t = self::token();
		if ( '' === $t ) {
			return $args;
		}
		if ( ! isset( $args['headers'] ) || ! is_array( $args['headers'] ) ) {
			$args['headers'] = array();
		}
		if ( empty( $args['headers']['Authorization'] ) ) {
			$args['headers']['Authorization'] = 'Bearer ' . $t;
		}
		return $args;
	}
}

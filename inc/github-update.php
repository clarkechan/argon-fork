<?php
/**
 * GitHub Releases update checker and auto-updater for Clarke Theme.
 *
 * The theme is distributed only through GitHub releases
 * (clarkechan/argon-fork). No credentials are stored in the theme.
 *
 * @package Clarke_Theme
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class Clarke_Theme_GitHub_Updater {

	const SLUG         = 'clarke-theme';
	const REPO         = 'clarkechan/argon-fork';
	const ASSET        = 'clarke-theme.zip';
	const TRANSIENT    = 'clarke_theme_github_release';
	const TTL          = 6 * HOUR_IN_SECONDS;
	const ERROR_TTL    = 30 * MINUTE_IN_SECONDS;
	const REQUIRES     = '6.0';
	const REQUIRES_PHP = '8.0';

	public static function init() {
		add_filter( 'pre_set_site_transient_update_themes', array( __CLASS__, 'inject_update' ) );
		add_filter( 'themes_api', array( __CLASS__, 'themes_api' ), 10, 3 );
		// Easy Updates Manager disables theme auto-updates via auto_update_theme at
		// priority 1. Running last lets this theme opt in while other themes keep
		// the site's policy.
		add_filter( 'auto_update_theme', array( __CLASS__, 'auto_update_theme' ), PHP_INT_MAX, 2 );
		add_action( 'upgrader_process_complete', array( __CLASS__, 'after_upgrade' ), 10, 2 );
	}

	private static function current_version() {
		$theme = wp_get_theme( self::SLUG );
		return $theme->exists() ? $theme->get( 'Version' ) : wp_get_theme()->get( 'Version' );
	}

	/**
	 * Return the latest published release or null. Result is cached.
	 *
	 * @param bool $force Bypass the cached value.
	 * @return array|null
	 */
	private static function get_release( $force = false ) {
		if ( ! $force ) {
			$cached = get_site_transient( self::TRANSIENT );
			if ( is_array( $cached ) && array_key_exists( 'release', $cached ) ) {
				return $cached['release'];
			}
		}

		$release = self::fetch_release();
		set_site_transient(
			self::TRANSIENT,
			array( 'release' => $release ),
			$release ? self::TTL : self::ERROR_TTL
		);
		return $release;
	}

	private static function fetch_release() {
		$response = wp_remote_get(
			'https://api.github.com/repos/' . self::REPO . '/releases/latest',
			array(
				'timeout' => 10,
				'headers' => array(
					'Accept'     => 'application/vnd.github+json',
					'User-Agent' => 'clarke-theme/' . self::current_version(),
				),
			)
		);

		if ( is_wp_error( $response ) || 200 !== wp_remote_retrieve_response_code( $response ) ) {
			return null;
		}

		$data = json_decode( wp_remote_retrieve_body( $response ), true );
		if ( ! is_array( $data ) || ! empty( $data['draft'] ) || ! empty( $data['prerelease'] ) ) {
			return null;
		}

		$version = ltrim( (string) ( $data['tag_name'] ?? '' ), 'vV' );
		if ( ! preg_match( '/^\d+(\.\d+)*([-.][0-9A-Za-z.-]+)?$/', $version ) ) {
			return null;
		}

		$package = '';
		foreach ( (array) ( $data['assets'] ?? array() ) as $asset ) {
			if ( isset( $asset['name'], $asset['browser_download_url'] ) && self::ASSET === $asset['name'] ) {
				$package = $asset['browser_download_url'];
				break;
			}
		}
		if ( 0 !== strpos( $package, 'https://github.com/' ) ) {
			return null;
		}

		return array(
			'version'      => $version,
			'package'      => $package,
			'url'          => esc_url_raw( (string) ( $data['html_url'] ?? '' ) ),
			'published_at' => (string) ( $data['published_at'] ?? '' ),
			'body'         => (string) ( $data['body'] ?? '' ),
		);
	}

	/**
	 * Add a newer GitHub release to WordPress's theme update transient.
	 *
	 * @param object $transient update_themes transient value.
	 * @return object
	 */
	public static function inject_update( $transient ) {
		if ( ! is_object( $transient ) ) {
			return $transient;
		}

		$release = self::get_release();
		if ( ! $release ) {
			return $transient;
		}

		if ( version_compare( $release['version'], self::current_version(), '>' ) ) {
			if ( ! isset( $transient->response ) || ! is_array( $transient->response ) ) {
				$transient->response = array();
			}
			$transient->response[ self::SLUG ] = array(
				'theme'        => self::SLUG,
				'new_version'  => $release['version'],
				'url'          => $release['url'],
				'package'      => $release['package'],
				'requires'     => self::REQUIRES,
				'requires_php' => self::REQUIRES_PHP,
			);
		} elseif ( isset( $transient->response[ self::SLUG ] ) ) {
			unset( $transient->response[ self::SLUG ] );
		}

		if ( empty( $transient->no_update[ self::SLUG ] ) ) {
			$transient->no_update[ self::SLUG ] = array(
				'theme'       => self::SLUG,
				'new_version' => self::current_version(),
				'url'         => 'https://github.com/' . self::REPO,
				'package'     => '',
			);
		}

		return $transient;
	}

	/**
	 * Supply the "View version details" modal for this theme.
	 *
	 * @param false|object|array $result Short-circuit value.
	 * @param string             $action API action.
	 * @param object             $args   API arguments.
	 * @return false|object|array
	 */
	public static function themes_api( $result, $action, $args ) {
		if ( 'theme_information' !== $action || ! is_object( $args ) || self::SLUG !== ( $args->slug ?? '' ) ) {
			return $result;
		}

		$theme = wp_get_theme( self::SLUG );
		if ( ! $theme->exists() ) {
			return $result;
		}

		$release = self::get_release();
		$info               = new stdClass();
		$info->name         = $theme->get( 'Name' );
		$info->slug         = self::SLUG;
		$info->version      = $theme->get( 'Version' );
		$info->author       = $theme->get( 'Author' );
		$info->author_profile = 'https://github.com/clarkechan';
		$info->homepage     = 'https://github.com/' . self::REPO;
		$info->requires     = self::REQUIRES;
		$info->requires_php = self::REQUIRES_PHP;
		$info->download_link = $release ? $release['package'] : '';
		$info->last_updated = $release ? $release['published_at'] : '';
		$info->rating       = 0;
		$info->num_ratings  = 0;
		$info->downloaded   = 0;
		$info->active_installs = 0;
		$info->sections     = array(
			'description' => wp_kses_post( wpautop( esc_html( $theme->get( 'Description' ) ) ) ),
			'changelog'   => $release && '' !== $release['body'] ? wp_kses_post( wpautop( esc_html( $release['body'] ) ) ) : __( '通过 GitHub Releases 发布更新。', 'argon' ),
		);

		return $info;
	}

	/**
	 * Enable WordPress automatic updates for this theme only.
	 *
	 * @param bool   $update Whether to update.
	 * @param object $item   Update offer.
	 * @return bool
	 */
	public static function auto_update_theme( $update, $item ) {
		if ( is_object( $item ) && isset( $item->theme ) && self::SLUG === $item->theme ) {
			return true;
		}
		return $update;
	}

	/**
	 * Clear cached release data after a theme upgrade.
	 *
	 * @param WP_Upgrader $upgrader Upgrader instance.
	 * @param array       $options  Upgrade options.
	 */
	public static function after_upgrade( $upgrader, $options ) {
		if ( isset( $options['action'], $options['type'] ) && 'update' === $options['action'] && 'theme' === $options['type'] ) {
			delete_site_transient( self::TRANSIENT );
		}
	}
}

Clarke_Theme_GitHub_Updater::init();

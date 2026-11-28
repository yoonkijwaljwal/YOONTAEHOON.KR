<?php
/**
 * Self-hosted GitHub Release theme updater using WordPress Update URI.
 *
 * Uses the native `update_themes_github.com` filter so updates appear in
 * Appearance > Themes and support WordPress's built-in per-theme auto-update toggle.
 *
 * @package YoonTaehoon
 */

declare(strict_types=1);

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'YOONTAEHOON_UPDATE_SLUG', 'yoontaehoon' );
define( 'YOONTAEHOON_UPDATE_REPO', 'yoonkijwaljwal/YOONTAEHOON.KR' );
define( 'YOONTAEHOON_UPDATE_URI', 'https://github.com/' . YOONTAEHOON_UPDATE_REPO );
define( 'YOONTAEHOON_UPDATE_TRANSIENT', 'yoontaehoon_github_release' );

/**
 * Fetch and cache the latest GitHub Release metadata for this theme.
 *
 * @return array<string, string>|null Release data array, or null on failure/unavailable.
 */
function yoontaehoon_get_latest_github_release(): ?array {
	$cached = get_site_transient( YOONTAEHOON_UPDATE_TRANSIENT );
	if ( is_array( $cached ) ) {
		if ( ! empty( $cached['error'] ) ) {
			return null;
		}
		if ( isset( $cached['version'], $cached['url'], $cached['package'] ) ) {
			return $cached;
		}
	}

	$api_url  = 'https://api.github.com/repos/' . YOONTAEHOON_UPDATE_REPO . '/releases/latest';
	$response = wp_remote_get(
		$api_url,
		array(
			'timeout'   => 10,
			'sslverify' => true,
			'headers'   => array(
				'Accept'     => 'application/vnd.github+json',
				'User-Agent' => 'YoonTaehoon-WP-Theme/' . YOONTAEHOON_VERSION,
			),
		)
	);

	if ( is_wp_error( $response ) || 200 !== (int) wp_remote_retrieve_response_code( $response ) ) {
		set_site_transient( YOONTAEHOON_UPDATE_TRANSIENT, array( 'error' => true ), HOUR_IN_SECONDS );
		return null;
	}

	$body = wp_remote_retrieve_body( $response );
	$data = json_decode( (string) $body, true );
	if ( ! is_array( $data ) ) {
		set_site_transient( YOONTAEHOON_UPDATE_TRANSIENT, array( 'error' => true ), HOUR_IN_SECONDS );
		return null;
	}

	if ( ! empty( $data['draft'] ) || ! empty( $data['prerelease'] ) ) {
		set_site_transient( YOONTAEHOON_UPDATE_TRANSIENT, array( 'error' => true ), 12 * HOUR_IN_SECONDS );
		return null;
	}

	$raw_tag = isset( $data['tag_name'] ) && is_string( $data['tag_name'] ) ? trim( $data['tag_name'] ) : '';
	$version = ltrim( $raw_tag, 'vV' );
	if ( '' === $version || ! preg_match( '/^\d+\.\d+(?:\.\d+)?(?:-[0-9A-Za-z.-]+)?$/', $version ) ) {
		set_site_transient( YOONTAEHOON_UPDATE_TRANSIENT, array( 'error' => true ), HOUR_IN_SECONDS );
		return null;
	}

	$release_url = isset( $data['html_url'] ) && is_string( $data['html_url'] ) ? esc_url_raw( trim( $data['html_url'] ) ) : '';
	$repo_prefix = YOONTAEHOON_UPDATE_URI . '/';
	if ( '' === $release_url || 0 !== strpos( $release_url, $repo_prefix ) ) {
		$release_url = YOONTAEHOON_UPDATE_URI . '/releases';
	}

	$expected_asset  = YOONTAEHOON_UPDATE_SLUG . '.zip';
	$download_prefix = YOONTAEHOON_UPDATE_URI . '/releases/download/';
	$package_url     = '';

	if ( isset( $data['assets'] ) && is_array( $data['assets'] ) ) {
		foreach ( $data['assets'] as $asset ) {
			if ( ! is_array( $asset ) ) {
				continue;
			}
			$asset_name = isset( $asset['name'] ) && is_string( $asset['name'] ) ? $asset['name'] : '';
			$asset_url  = isset( $asset['browser_download_url'] ) && is_string( $asset['browser_download_url'] )
				? esc_url_raw( trim( $asset['browser_download_url'] ) )
				: '';

			if ( $expected_asset === $asset_name && '' !== $asset_url && 0 === strpos( $asset_url, $download_prefix ) ) {
				$package_url = $asset_url;
				break;
			}
		}
	}

	if ( '' === $package_url ) {
		set_site_transient( YOONTAEHOON_UPDATE_TRANSIENT, array( 'error' => true ), HOUR_IN_SECONDS );
		return null;
	}

	$release = array(
		'version' => $version,
		'url'     => $release_url,
		'package' => $package_url,
	);

	set_site_transient( YOONTAEHOON_UPDATE_TRANSIENT, $release, 12 * HOUR_IN_SECONDS );

	return $release;
}

/**
 * Filter theme update check for github.com Update URI.
 *
 * @param array<string, mixed>|false $update           Theme update data or false.
 * @param array<string, mixed>       $theme_data       Theme headers.
 * @param string                     $theme_stylesheet Theme stylesheet directory name.
 * @return array<string, mixed>|false
 */
function yoontaehoon_check_theme_update( $update, array $theme_data, string $theme_stylesheet ) {
	if ( YOONTAEHOON_UPDATE_SLUG !== $theme_stylesheet ) {
		return $update;
	}

	$update_uri = isset( $theme_data['UpdateURI'] ) && is_string( $theme_data['UpdateURI'] )
		? untrailingslashit( trim( $theme_data['UpdateURI'] ) )
		: '';
	if ( YOONTAEHOON_UPDATE_URI !== $update_uri ) {
		return $update;
	}

	$release = yoontaehoon_get_latest_github_release();
	if ( null === $release ) {
		return $update;
	}

	// Return release metadata even when current >= remote so WordPress populates `no_update`
	// and keeps the native per-theme auto-update toggle available in Appearance > Themes.
	return array(
		'id'           => YOONTAEHOON_UPDATE_URI,
		'theme'        => YOONTAEHOON_UPDATE_SLUG,
		'version'      => $release['version'],
		'url'          => $release['url'],
		'package'      => $release['package'],
		'requires'     => '6.6',
		'requires_php' => '8.0',
	);
}
add_filter( 'update_themes_github.com', 'yoontaehoon_check_theme_update', 10, 3 );

/**
 * Clear cached release data after this theme is updated.
 *
 * @param WP_Upgrader          $upgrader Upgrader instance.
 * @param array<string, mixed> $options  Update details.
 */
function yoontaehoon_clear_updater_cache( $upgrader, array $options ): void {
	if ( ( $options['action'] ?? '' ) !== 'update' || ( $options['type'] ?? '' ) !== 'theme' ) {
		return;
	}

	$themes = isset( $options['themes'] ) && is_array( $options['themes'] ) ? $options['themes'] : array();
	if ( in_array( YOONTAEHOON_UPDATE_SLUG, $themes, true ) ) {
		delete_site_transient( YOONTAEHOON_UPDATE_TRANSIENT );
	}
}
add_action( 'upgrader_process_complete', 'yoontaehoon_clear_updater_cache', 10, 2 );

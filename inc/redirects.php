<?php
/**
 * Redirects for legacy URL shapes that now 404.
 *
 * GA4 (Nov. 27–Dec. 24, 2026) showed steady traffic to author archive pages
 * past the last page, legacy Fediverse profile URLs, and a tag that never
 * existed here. Each rule only fires on a 404, so live URLs are untouched.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit; }

/**
 * Send known dead URL shapes to their closest live page with a 301.
 */
function tacobout_legacy_404_redirect() {
	if ( ! is_404() ) {
		return;
	}

	// phpcs:ignore WordPress.Security.ValidatedSanitizedInput.InputNotSanitized -- Only the path is pattern-matched; nothing is stored or output.
	$path = wp_parse_url( $_SERVER['REQUEST_URI'] ?? '', PHP_URL_PATH );
	if ( ! is_string( $path ) || '' === $path ) {
		return;
	}

	// Author archive pagination past the last page: /author/<name>/page/<n>.
	if ( preg_match( '#^/author/([^/]+)/page/[0-9]+/?$#', $path, $matches ) ) {
		wp_safe_redirect( home_url( '/author/' . $matches[1] . '/' ), 301 );
		exit;
	}

	// Legacy Fediverse profile URLs: /@<handle>/<id>.
	if ( preg_match( '#^/@[^/]+/.#', $path ) ) {
		wp_safe_redirect( home_url( '/author/schwegler/' ), 301 );
		exit;
	}

	// The hulu tag never existed here; the homepage is the closest match.
	if ( '/tag/hulu' === $path || '/tag/hulu/' === $path ) {
		wp_safe_redirect( home_url( '/' ), 301 );
		exit;
	}
}
add_action( 'template_redirect', 'tacobout_legacy_404_redirect', 1 );

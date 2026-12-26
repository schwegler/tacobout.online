<?php
/** Rotating CJ affiliate banner pool and the site-wide ads gate. */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Single choke point for every ad placement on the site.
 *
 * Returns true while ads may render. A future subscription integration can
 * hide ALL ad blocks site-wide — this shortcode, the homepage sidebar
 * banner, and any later placement that checks this gate — by returning
 * false from the 'tacobout_ads_enabled' filter for subscribed visitors.
 */
function tacobout_ads_enabled() {
	return (bool) apply_filters( 'tacobout_ads_enabled', true );
}

/**
 * Evergreen CJ banner creatives, grouped by size.
 *
 * Click and image URLs are the network's tracking code, kept verbatim
 * (website 101968720, "TacoBout Primary"). Promo creatives with an expiry
 * (Black Friday and similar) are deliberately excluded so nothing stale
 * rotates into a post.
 */
function tacobout_banner_pool() {
	return array(
		'300x250' => array(
			array(
				'advertiser' => 'Surfshark',
				'link_id'    => 15555070,
				'click'      => 'https://www.dpbolvw.net/click-101968720-15555070',
				'image'      => 'https://www.awltovhc.com/image-101968720-15555070',
				'width'      => 301,
				'height'     => 251,
				'alt'        => '',
			),
			array(
				'advertiser' => 'NordVPN',
				'link_id'    => 15640650,
				'click'      => 'https://www.anrdoezrs.net/click-101968720-15640650',
				'image'      => 'https://www.awltovhc.com/image-101968720-15640650',
				'width'      => 300,
				'height'     => 250,
				'alt'        => '',
			),
			array(
				'advertiser' => 'GameFly',
				'link_id'    => 10671020,
				'click'      => 'https://www.dpbolvw.net/click-101968720-10671020',
				'image'      => 'https://www.lduhtrp.net/image-101968720-10671020',
				'width'      => 300,
				'height'     => 250,
				'alt'        => '',
			),
			array(
				'advertiser' => 'Corel',
				'link_id'    => 17254261,
				'click'      => 'https://www.anrdoezrs.net/click-101968720-17254261',
				'image'      => 'https://www.lduhtrp.net/image-101968720-17254261',
				'width'      => 300,
				'height'     => 250,
				'alt'        => '',
			),
			array(
				'advertiser' => 'Adagio',
				'link_id'    => 11430556,
				'click'      => 'https://www.dpbolvw.net/click-101968720-11430556',
				'image'      => 'https://www.awltovhc.com/image-101968720-11430556',
				'width'      => 300,
				'height'     => 250,
				'alt'        => '',
			),
			array(
				'advertiser' => 'Lofree',
				'link_id'    => 17365260,
				'click'      => 'https://www.jdoqocy.com/click-101968720-17365260',
				'image'      => 'https://www.lduhtrp.net/image-101968720-17365260',
				'width'      => 300,
				'height'     => 250,
				'alt'        => '',
			),
			array(
				'advertiser' => 'Parallels',
				'link_id'    => 15901758,
				'click'      => 'https://www.tkqlhce.com/click-101968720-15901758',
				'image'      => 'https://www.lduhtrp.net/image-101968720-15901758',
				'width'      => 300,
				'height'     => 250,
				'alt'        => '',
			),
		),
		'728x90' => array(
			array(
				'advertiser' => 'GameFly',
				'link_id'    => 12500878,
				'click'      => 'https://www.anrdoezrs.net/click-101968720-12500878',
				'image'      => 'https://www.awltovhc.com/image-101968720-12500878',
				'width'      => 728,
				'height'     => 90,
				'alt'        => '',
			),
			array(
				'advertiser' => 'Corel',
				'link_id'    => 17254361,
				'click'      => 'https://www.anrdoezrs.net/click-101968720-17254361',
				'image'      => 'https://www.lduhtrp.net/image-101968720-17254361',
				'width'      => 728,
				'height'     => 90,
				'alt'        => '',
			),
			array(
				'advertiser' => 'Adagio',
				'link_id'    => 11430585,
				'click'      => 'https://www.tkqlhce.com/click-101968720-11430585',
				'image'      => 'https://www.lduhtrp.net/image-101968720-11430585',
				'width'      => 728,
				'height'     => 90,
				'alt'        => '',
			),
			array(
				'advertiser' => 'Clip Studio Paint',
				'link_id'    => 17259890,
				'click'      => 'https://www.dpbolvw.net/click-101968720-17259890',
				'image'      => 'https://www.tqlkg.com/image-101968720-17259890',
				'width'      => 728,
				'height'     => 90,
				'alt'        => '',
			),
			array(
				'advertiser' => 'Lalal.ai',
				'link_id'    => 15364836,
				'click'      => 'https://www.anrdoezrs.net/click-101968720-15364836',
				'image'      => 'https://www.ftjcfx.com/image-101968720-15364836',
				'width'      => 728,
				'height'     => 90,
				'alt'        => '',
			),
			array(
				'advertiser' => 'Parallels',
				'link_id'    => 15901761,
				'click'      => 'https://www.tkqlhce.com/click-101968720-15901761',
				'image'      => 'https://www.tqlkg.com/image-101968720-15901761',
				'width'      => 728,
				'height'     => 90,
				'alt'        => '',
			),
		),
	);
}

/**
 * [tacobout_banner] — render one banner from the pool for the requested
 * size (default 300x250; 728x90 also supported). The pick is made
 * server-side per page request, and a banner already rendered earlier in
 * the same request is not repeated while unshown alternatives remain, so
 * dropping the shortcode between post sections a couple of times shows
 * different creatives. Outputs nothing when the ads gate is closed.
 */
function tacobout_banner_shortcode( $atts ) {
	if ( ! tacobout_ads_enabled() ) {
		return '';
	}
	$atts = shortcode_atts( array( 'size' => '300x250' ), $atts, 'tacobout_banner' );
	$pool = tacobout_banner_pool();
	$size = isset( $pool[ $atts['size'] ] ) ? $atts['size'] : '300x250';

	static $rendered = array();
	$candidates = array();
	foreach ( $pool[ $size ] as $banner ) {
		if ( ! in_array( $banner['link_id'], $rendered, true ) ) {
			$candidates[] = $banner;
		}
	}
	if ( empty( $candidates ) ) {
		$candidates = $pool[ $size ];
	}
	$banner       = $candidates[ array_rand( $candidates ) ];
	$rendered[]   = $banner['link_id'];

	return '<div class="tacobout-banner" style="text-align:center;">'
		. '<a href="' . esc_url( $banner['click'] ) . '" target="_top">'
		. '<img src="' . esc_url( $banner['image'] ) . '" width="' . (int) $banner['width'] . '" height="' . (int) $banner['height'] . '" alt="' . esc_attr( $banner['alt'] ) . '" border="0"/>'
		. '</a></div>';
}
add_action( 'init', function () {
	add_shortcode( 'tacobout_banner', 'tacobout_banner_shortcode' );
} );

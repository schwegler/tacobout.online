<?php
/**
 * Template Name: Link in Bio
 *
 * Standalone, mobile-first "link in bio" page: a profile header, the
 * blog's social links, and the latest posts tagged "link-in-bio"
 * (falling back to the most recent posts when nothing is tagged yet).
 * Self-contained styling; no theme header or footer, no JavaScript.
 *
 * @package Tacobout
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$tacobout_lib_tagline = 'TV, games, wrestling & pop-culture rabbit holes';

$tacobout_lib_socials = array(
	array(
		'label' => 'Bluesky',
		'url'   => 'https://bsky.app/profile/tacobout.online',
	),
	array(
		'label' => 'Facebook',
		'url'   => 'https://www.facebook.com/tacobout.online',
	),
	array(
		'label' => 'Instagram',
		'url'   => 'https://www.instagram.com/tacobout.online/',
	),
	array(
		'label' => 'Threads',
		'url'   => 'https://www.threads.com/@tacobout.online',
	),
	array(
		'label' => 'tacobout.online',
		'url'   => 'https://tacobout.online',
	),
);

$tacobout_lib_query = new WP_Query(
	array(
		'post_type'           => 'post',
		'post_status'         => 'publish',
		'posts_per_page'      => 12,
		'ignore_sticky_posts' => true,
		'tax_query'           => array(
			array(
				'taxonomy' => 'post_tag',
				'field'    => 'slug',
				'terms'    => 'link-in-bio',
			),
		),
	)
);

if ( ! $tacobout_lib_query->have_posts() ) {
	$tacobout_lib_query = new WP_Query(
		array(
			'post_type'           => 'post',
			'post_status'         => 'publish',
			'posts_per_page'      => 5,
			'ignore_sticky_posts' => true,
		)
	);
}

$tacobout_lib_icon = get_site_icon_url( 192 );
?>
<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
<meta charset="<?php bloginfo( 'charset' ); ?>">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title><?php the_title(); ?> &middot; taco &rsquo;bout it</title>
<?php wp_head(); ?>
<style>
.tacobout-link-in-bio {
	margin: 0;
	background: #f6f4fb;
	color: #16131f;
	font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, Helvetica, Arial, sans-serif;
}
.tlb {
	max-width: 480px;
	margin: 0 auto;
	padding: 32px 16px 40px;
	box-sizing: border-box;
}
.tlb-profile {
	text-align: center;
}
.tlb-avatar {
	width: 96px;
	height: 96px;
	border-radius: 50%;
	object-fit: cover;
}
.tlb-name {
	font-size: 28px;
	line-height: 1.15;
	margin: 14px 0 6px;
}
.tlb-tagline {
	margin: 0;
	font-size: 16px;
	opacity: 0.75;
}
.tlb-socials {
	display: flex;
	flex-wrap: wrap;
	gap: 10px;
	justify-content: center;
	margin: 24px 0 8px;
}
.tlb-social {
	display: inline-flex;
	align-items: center;
	min-height: 48px;
	padding: 10px 18px;
	border-radius: 999px;
	background: #2563eb;
	color: #ffffff;
	text-decoration: none;
	font-weight: 600;
	font-size: 16px;
}
.tlb-social:hover,
.tlb-social:active {
	background: #1d4ed8;
}
.tlb-links {
	display: flex;
	flex-direction: column;
	gap: 14px;
	margin-top: 20px;
}
.tlb-card {
	display: flex;
	gap: 14px;
	align-items: center;
	min-height: 76px;
	padding: 12px;
	border-radius: 16px;
	background: #ffffff;
	box-shadow: 0 2px 10px rgba(20, 16, 40, 0.08);
	color: inherit;
	text-decoration: none;
}
.tlb-card-img {
	flex: 0 0 auto;
	width: 76px;
	height: 76px;
	border-radius: 10px;
	object-fit: cover;
}
.tlb-card-body {
	display: flex;
	flex-direction: column;
	gap: 4px;
	min-width: 0;
}
.tlb-card-title {
	font-size: 17px;
	font-weight: 600;
	line-height: 1.3;
}
.tlb-card-date {
	font-size: 13px;
	opacity: 0.65;
}
.tlb-footer {
	margin-top: 32px;
	text-align: center;
	font-size: 14px;
}
.tlb-footer a {
	color: #2563eb;
}
@media (prefers-color-scheme: dark) {
	.tacobout-link-in-bio {
		background: #12101d;
		color: #f2f0fa;
	}
	.tlb-card {
		background: #1e1b2e;
		box-shadow: none;
	}
	.tlb-social {
		background: #2f6bff;
	}
	.tlb-social:hover,
	.tlb-social:active {
		background: #2563eb;
	}
	.tlb-footer a {
		color: #8fb0ff;
	}
}
</style>
</head>
<body <?php body_class( 'tacobout-link-in-bio' ); ?>>
<?php wp_body_open(); ?>
<main class="tlb">
	<header class="tlb-profile">
		<?php if ( $tacobout_lib_icon ) : ?>
			<img class="tlb-avatar" src="<?php echo esc_url( $tacobout_lib_icon ); ?>" alt="" width="96" height="96">
		<?php endif; ?>
		<h1 class="tlb-name">taco &rsquo;bout it</h1>
		<p class="tlb-tagline"><?php echo esc_html( $tacobout_lib_tagline ); ?></p>
	</header>

	<nav class="tlb-socials" aria-label="TacoBout on social media">
		<?php foreach ( $tacobout_lib_socials as $tacobout_lib_social ) : ?>
			<a class="tlb-social" href="<?php echo esc_url( $tacobout_lib_social['url'] ); ?>" target="_blank" rel="me noopener"><?php echo esc_html( $tacobout_lib_social['label'] ); ?></a>
		<?php endforeach; ?>
	</nav>

	<section class="tlb-links" aria-label="Latest links">
		<?php
		while ( $tacobout_lib_query->have_posts() ) :
			$tacobout_lib_query->the_post();
			?>
			<a class="tlb-card" href="<?php the_permalink(); ?>">
				<?php if ( has_post_thumbnail() ) : ?>
					<?php the_post_thumbnail( 'medium', array( 'class' => 'tlb-card-img', 'loading' => 'lazy' ) ); ?>
				<?php endif; ?>
				<span class="tlb-card-body">
					<span class="tlb-card-title"><?php the_title(); ?></span>
					<span class="tlb-card-date"><?php echo esc_html( get_the_date( 'M j, Y' ) ); ?></span>
				</span>
			</a>
			<?php
		endwhile;
		wp_reset_postdata();
		?>
	</section>

	<footer class="tlb-footer">
		<a href="https://tacobout.online/affiliate-disclosure/">Affiliate disclosure</a>
	</footer>
</main>
<?php wp_footer(); ?>
</body>
</html>

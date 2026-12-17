<?php
defined( 'ABSPATH' ) || exit;
$saj_menu = SAJ_Template::menu();
$saj_book = saj_url( saj_opt( 'book_url' ) );
$saj_cta  = SAJ_Template::cta();
$saj_tel  = saj_tel();
?><!doctype html>
<html <?php language_attributes(); ?>>
<head>
<meta charset="<?php bloginfo( 'charset' ); ?>">
<meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<a class="sr" href="#saj-main">Skip to content</a>
<div class="progress" aria-hidden="true"><i></i></div>

<header class="hdr">
	<div class="wrap hdr__in">
		<?php echo SAJ_Template::logo(); // phpcs:ignore ?>
		<nav class="nav" aria-label="Main"><?php echo $saj_menu; // phpcs:ignore ?></nav>
		<div class="hdr-cta">
			<a class="btn btn-primary hdr-book" href="<?php echo esc_url( $saj_cta[1] ); ?>"><?php echo esc_html( $saj_cta[0] ); ?> <?php echo saj_icon( 'arrow' ); // phpcs:ignore ?></a>
			<button class="burger" type="button" aria-label="Open menu" aria-expanded="false" aria-controls="saj-drawer"><span></span><span></span><span></span></button>
		</div>
	</div>
</header>
<div class="drawer" id="saj-drawer">
	<nav aria-label="Mobile"><?php echo SAJ_Template::menu( SAJ_Template::mobile_items() ); // phpcs:ignore ?></nav>
	<div class="drawer__cta">
		<a href="<?php echo esc_url( $saj_cta[1] ); ?>" class="btn btn-primary"><?php echo esc_html( $saj_cta[0] ); ?> <?php echo saj_icon( 'arrow' ); // phpcs:ignore ?></a>
	</div>
</div>

<main id="saj-main" class="main">
<?php
while ( have_posts() ) {
	the_post();
	the_content();
}
?>
</main>

<footer class="ftr">
	<div class="wrap">
		<div class="fgrid">
			<div class="fbrand">
				<?php echo SAJ_Template::logo( true ); // phpcs:ignore ?>
				<p class="about">Local SEO, Google Business Profile, reviews and websites for home service contractors. Based in Sioux Falls, SD.</p>
				<a class="sfgo" href="https://siouxfallsgo.com/businesses/sajmedia-marketing/" target="_blank" rel="noopener" title="SAJMedia Marketing on Sioux Falls Go"><img src="https://siouxfallsgo.com/badges/sajmedia-marketing.png" width="360" height="120" alt="SAJMedia Marketing, a Sioux Falls Go Community Champion, rated 5.0 on Google" loading="lazy" style="max-width:100%;height:auto;border:0;"></a>
			</div>
			<?php foreach ( SAJ_Template::footer_cols() as $saj_h => $saj_links ) : if ( ! $saj_links ) continue; ?>
			<div>
				<h4><?php echo esc_html( $saj_h ); ?></h4>
				<ul><?php foreach ( $saj_links as $saj_l ) : ?><li><a href="<?php echo esc_url( saj_url( $saj_l[1] ) ); ?>"><?php echo esc_html( $saj_l[0] ); ?></a></li><?php endforeach; ?></ul>
			</div>
			<?php endforeach; ?>
			<div>
				<h4>Contact</h4>
				<ul class="fcontact">
					<?php if ( $saj_tel ) : ?><li><a href="<?php echo esc_attr( $saj_tel ); ?>"><?php echo esc_html( saj_phone() ); ?></a></li><?php endif; ?>
					<li><a href="mailto:<?php echo esc_attr( saj_opt( 'email' ) ); ?>"><?php echo esc_html( saj_opt( 'email' ) ); ?></a></li>
					<li><?php echo esc_html( saj_opt( 'days' ) ); ?><br><?php echo esc_html( saj_opt( 'hours' ) ); ?></li>
					<li>Sioux Falls, SD</li>
				</ul>
				<?php if ( saj_opt( 'linkedin' ) || saj_opt( 'facebook' ) ) : ?>
				<div class="fsoc">
					<?php if ( saj_opt( 'linkedin' ) ) : ?><a class="soc" href="<?php echo esc_url( saj_opt( 'linkedin' ) ); ?>" target="_blank" rel="noopener" aria-label="LinkedIn"><svg viewBox="0 0 24 24" fill="currentColor"><path d="M4.98 3.5a2.5 2.5 0 1 1 0 5 2.5 2.5 0 0 1 0-5zM3 9.5h4v11H3zM9.5 9.5h3.8v1.6c.6-1 1.9-1.9 3.8-1.9 4 0 4.7 2.5 4.7 5.8v5.5h-4v-4.9c0-1.2 0-2.7-1.7-2.7s-1.9 1.3-1.9 2.6v5h-4z"/></svg></a><?php endif; ?>
					<?php if ( saj_opt( 'facebook' ) ) : ?><a class="soc" href="<?php echo esc_url( saj_opt( 'facebook' ) ); ?>" target="_blank" rel="noopener" aria-label="Facebook"><svg viewBox="0 0 24 24" fill="currentColor"><path d="M14 8.5V6.8c0-.8.5-1 .9-1H17V2.1L14 2c-3.3 0-4 2.4-4 4v2.5H8v3.8h2V22h4v-9.7h2.9l.4-3.8z"/></svg></a><?php endif; ?>
				</div>
				<?php endif; ?>
			</div>
		</div>
		<div class="legal"><span>&copy; <?php echo esc_html( gmdate( 'Y' ) ); ?> SAJMedia Marketing, Sioux Falls, SD</span><span><?php
			// 2.5.7: the legal links the old theme footer had. Privacy from Settings, Privacy (or a live privacy page),
			// and the Website Terms page, which also holds the privacy section when there is no separate privacy page.
			$saj_live = function ( $slugs ) { foreach ( $slugs as $sl ) { $pg = get_page_by_path( $sl ); if ( $pg && 'publish' === $pg->post_status ) return get_permalink( $pg ); } return ''; };
			$saj_pp   = get_privacy_policy_url(); if ( ! $saj_pp ) $saj_pp = $saj_live( array( 'privacy-policy', 'privacy' ) );
			$saj_tos  = $saj_live( array( 'website-terms', 'terms-of-use', 'terms', 'terms-of-service', 'terms-and-conditions' ) );
			$saj_leg  = array();
			if ( $saj_pp ) $saj_leg[] = '<a href="' . esc_url( $saj_pp ) . '">Privacy</a>';
			if ( $saj_tos ) $saj_leg[] = '<a href="' . esc_url( $saj_tos ) . '">' . ( $saj_pp ? 'Website terms' : 'Terms and privacy' ) . '</a>';
			echo implode( ' <span aria-hidden="true">&middot;</span> ', $saj_leg ); // phpcs:ignore
		?></span></div>
	</div>
</footer>

<div class="mbar mbar--one" aria-label="Quick actions">
	<a href="<?php echo esc_url( $saj_cta[1] ); ?>" class="btn btn-primary"><?php echo esc_html( $saj_cta[0] ); ?></a>
</div>
<?php wp_footer(); ?>
</body>
</html>

<?php
defined( 'ABSPATH' ) || exit;

class SAJ_Template {

	public static $faq    = array();
	public static $crumbs = array();

	public static function init() {
		add_action( 'after_setup_theme', array( __CLASS__, 'menus' ), 20 );
		add_filter( 'theme_page_templates', array( __CLASS__, 'register' ) );
		add_filter( 'template_include', array( __CLASS__, 'include_template' ), 99 );
		add_action( 'wp', array( __CLASS__, 'prepare' ) );
		add_action( 'wp_enqueue_scripts', array( __CLASS__, 'assets' ), 20 );
		add_action( 'wp_enqueue_scripts', array( __CLASS__, 'dequeue_theme' ), 999 );
		add_action( 'wp_head', array( __CLASS__, 'head' ), 1 );
		add_action( 'wp_footer', array( __CLASS__, 'schema' ), 50 );
		add_filter( 'body_class', array( __CLASS__, 'body_class' ) );
		add_filter( 'the_content', array( __CLASS__, 'content' ), 98 );
	}

	public static function menus() {
		register_nav_menus( array( 'saj_primary' => 'SAJMedia Design: main menu' ) );
	}

	public static function register( $t ) {
		$t[ SAJ_TEMPLATE ] = 'SAJMedia Design (full page)';
		return $t;
	}

	public static function is_saj() {
		static $is = null;
		if ( null !== $is ) return $is;
		if ( ! did_action( 'wp' ) ) return false;
		$is = is_singular( 'page' ) && SAJ_TEMPLATE === get_page_template_slug( get_queried_object_id() );
		return $is;
	}

	public static function include_template( $template ) {
		return self::is_saj() ? SAJ_DIR . 'templates/saj-page.php' : $template;
	}

	public static function prepare() {
		if ( ! self::is_saj() ) return;
		// These pages write their own markup; automatic paragraphs would break the layout.
		remove_filter( 'the_content', 'wpautop' );
		remove_filter( 'the_content', 'shortcode_unautop' );
		remove_filter( 'the_content', 'wptexturize' );
	}

	public static function assets() {
		if ( ! self::is_saj() ) return;
		wp_enqueue_style( 'saj', SAJ_URL . 'assets/saj.css', array(), SAJ_VER );
		wp_enqueue_style( 'saj-v2', SAJ_URL . 'assets/saj-v2.css', array( 'saj' ), SAJ_VER );
		wp_enqueue_style( 'saj-v22', SAJ_URL . 'assets/saj-v22.css', array( 'saj-v2' ), SAJ_VER );
		wp_enqueue_style( 'saj-v25', SAJ_URL . 'assets/saj-v25.css', array( 'saj-v22' ), SAJ_VER );
		$h = max( 28, min( 80, (int) saj_opt( 'logo_h' ) ) );
		$f = SAJ_URL . 'assets/fonts/';
		$css = "body.saj-page{--saj-logo-h:{$h}px}";
		foreach ( array( array( 'Source Sans 3', 600, 'source-sans-3-latin-600-normal' ), array( 'Source Sans 3', 700, 'source-sans-3-latin-700-normal' ), array( 'Source Sans 3', 800, 'source-sans-3-latin-800-normal' ), array( 'Inter', 400, 'inter-latin-400-normal' ), array( 'Inter', 500, 'inter-latin-500-normal' ), array( 'Inter', 600, 'inter-latin-600-normal' ) ) as $ff ) {
			$css .= '@font-face{font-family:"' . $ff[0] . '";font-weight:' . $ff[1] . ';font-display:swap;src:url(' . $f . $ff[2] . '.woff2) format("woff2")}';
		}
		wp_add_inline_style( 'saj', $css );
		wp_enqueue_script( 'saj', SAJ_URL . 'assets/saj.js', array(), SAJ_VER, true );
		$kind = get_post_meta( get_queried_object_id(), '_saj_kind', true );
		if ( in_array( $kind, array( 'community', 'feature' ), true ) ) {
			wp_enqueue_style( 'saj-community', SAJ_URL . 'assets/saj-community.css', array( 'saj' ), SAJ_VER );
			$ff = '';
			foreach ( array( '600-normal', '700-normal', '800-normal', '600-italic' ) as $w ) {
				list( $wt, $st ) = explode( '-', $w );
				$ff .= '@font-face{font-family:"SAJ Fraunces";font-weight:' . $wt . ';font-style:' . $st . ';font-display:swap;src:url(' . SAJ_URL . 'assets/fonts/fraunces-latin-' . $w . '.woff2) format("woff2")}';
			}
			wp_add_inline_style( 'saj-community', $ff );
		}
		if ( 'landing' === $kind ) {
			wp_enqueue_style( 'saj-landing', SAJ_URL . 'assets/saj-landing.css', array( 'saj' ), SAJ_VER );
			wp_enqueue_script( 'saj-landing', SAJ_URL . 'assets/saj-landing.js', array(), SAJ_VER, true );
		}
	}

	/* The theme's header and footer are not used on these pages, so its CSS is dead weight. */
	public static function dequeue_theme() {
		if ( ! self::is_saj() || ! saj_opt( 'dequeue_theme' ) ) return;
		global $wp_styles;
		if ( empty( $wp_styles->queue ) ) return;
		$roots = array( wp_normalize_path( get_theme_root() ), '/wp-content/themes/' );
		foreach ( $wp_styles->queue as $h ) {
			if ( 0 === strpos( $h, 'saj' ) || empty( $wp_styles->registered[ $h ] ) ) continue;
			$src = (string) $wp_styles->registered[ $h ]->src;
			$hit = false;
			foreach ( $roots as $r ) { if ( $src && false !== strpos( wp_normalize_path( $src ), $r ) ) { $hit = true; break; } }
			if ( ! $hit && 0 === strpos( $h, 'kadence' ) ) $hit = true;
			if ( $hit ) wp_dequeue_style( $h );
		}
		wp_dequeue_style( 'global-styles' );
		wp_dequeue_style( 'classic-theme-styles' );
	}

	public static function head() {
		if ( ! self::is_saj() ) return;
		echo "<script>document.documentElement.classList.add('saj-js');</script>\n";
		echo '<meta name="theme-color" content="#08241f">' . "\n";
		echo '<link rel="preload" href="' . esc_url( SAJ_URL . 'assets/fonts/source-sans-3-latin-800-normal.woff2' ) . '" as="font" type="font/woff2" crossorigin>' . "\n";
	}

	public static function body_class( $c ) {
		if ( self::is_saj() ) {
			$c[] = 'saj-page';
			$kind = get_post_meta( get_queried_object_id(), '_saj_kind', true );
			if ( $kind ) $c[] = 'saj-kind-' . sanitize_html_class( $kind );
		}
		return $c;
	}

	/*
	 * Content tokens and link safety on SAJMedia pages:
	 * {book} {pricing} {calc} {hub} {email} {days} {hours} become the saved settings,
	 * and links to pages that are not published become plain text for visitors.
	 */
	public static function content( $html ) {
		if ( ! self::is_saj() || ! in_the_loop() ) return $html;
		$html = str_replace(
			array( '{book}', '{pricing}', '{calc}', '{hub}', '{email}', '{days}', '{hours}', '{founder_photo}', '{rra}' ),
			array( esc_url( saj_url( saj_opt( 'book_url' ) ) ), esc_url( saj_url( saj_opt( 'pricing_url' ) ) ), esc_url( saj_url( saj_opt( 'calc_url' ) ) ), esc_url( saj_url( saj_opt( 'hub_url' ) ) ), esc_html( saj_opt( 'email' ) ), esc_html( saj_opt( 'days' ) ), esc_html( saj_opt( 'hours' ) ), esc_url( saj_opt( 'founder_photo' ) ? saj_opt( 'founder_photo' ) : SAJ_URL . 'assets/francis.jpg' ), esc_url( saj_url( saj_opt( 'rra_url' ) ) ) ),
			$html
		);
		return self::safe_links( $html );
	}

	public static function safe_links( $html ) {
		return preg_replace_callback( '#<a\b([^>]*)>(.*?)</a>#s', function ( $m ) {
			if ( ! preg_match( '#href="([^"]*)"#', $m[1], $h ) ) return $m[0];
			$url = html_entity_decode( $h[1] );
			$is_internal = ( 0 === strpos( $url, '/' ) && 0 !== strpos( $url, '//' ) ) || 0 === strpos( $url, home_url() );
			if ( ! $is_internal || false !== strpos( $url, '#' ) ) return $m[0];
			if ( saj_link_ok( $url ) ) return $m[0];
			$attrs = preg_replace( '#\s(href|target|rel)="[^"]*"#', '', $m[1] );
			$tag   = preg_match( '#<(div|h[1-6]|p|ul|span class="(?:saj-more|more))#', $m[2] ) ? 'div' : 'span';
			return '<' . $tag . $attrs . ' data-saj-unpublished>' . $m[2] . '</' . $tag . '>';
		}, $html );
	}

	/* ───────── Header pieces ───────── */
	public static function logo( $footer = false ) {
		$mode = saj_opt( 'logo_mode' );
		$src  = '';
		if ( 'auto' === $mode ) {
			$id = get_theme_mod( 'custom_logo' );
			if ( $id ) $src = wp_get_attachment_image_url( $id, 'medium' );
		}
		if ( 'image' === $mode ) $src = saj_opt( 'logo_url' );
		if ( ! $src && 'text' !== $mode ) $src = SAJ_URL . 'assets/logo.png';
		$name = get_bloginfo( 'name' );
		$out  = '<a href="' . esc_url( home_url( '/' ) ) . '" class="logo' . ( $footer ? ' logo--foot' : '' ) . '" aria-label="' . esc_attr( $name ) . ' home">';
		if ( 'text' === $mode ) $out .= '<span class="logo__text">SAJ<b>Media</b></span>';
		else $out .= '<img src="' . esc_url( $src ) . '" alt="' . esc_attr( $name ) . '" height="' . (int) saj_opt( 'logo_h' ) . '">';
		return $out . '</a>';
	}

	/*
	 * Menu groups mirror the Google Business Profile categories, so the website
	 * and the profile show Google the same structure.
	 * Marketing agency > industries, Internet marketing service > services,
	 * Website designer > websites, Marketing consultant > consulting.
	 */
	/*
	 * One menu for the whole site. Built around what an owner is looking for:
	 * what you do, whether you work with their trade, what they can try free,
	 * what it costs and where to learn. The same list feeds the header, the
	 * mobile drawer, the footer and the WordPress menu used on theme pages.
	 * Links to pages that are not live yet are left out automatically.
	 */
	public static function items() {
		/* LAB rule: the main menu lists the service categories only, plus one Locations hub. */
		return array(
			array( 'Marketing agency', saj_opt( 'hub_url' ) ),
			array( 'Internet marketing', '/internet-marketing-service/' ),
			array( 'Website design', '/website-designer/' ),
			array( 'Marketing consulting', '/marketing-consultant/' ),
			array( 'Locations', '/locations/' ),
		);
	}

	/* Phone menu (Francis, Dec 2026): Home, Services opening to the four categories, Guides, Locations. */
	public static function mobile_items() {
		return array(
			array( 'Home', '/' ),
			array( 'Services', '#', array(
				array( 'Home service marketing', saj_opt( 'hub_url' ) ),
				array( 'Internet marketing', '/internet-marketing-service/' ),
				array( 'Website design', '/website-designer/' ),
				array( 'Marketing consulting', '/marketing-consultant/' ),
			) ),
			array( 'Guides', '/home-service-marketing-articles/' ),
			array( 'Locations', '/locations/' ),
		);
	}

	/* Main button everywhere: the free analysis first. Booking a call is the second step. */
	public static function cta() {
		return array( 'Find my revenue leaks', saj_url( saj_opt( 'rra_url' ) ) );
	}

	public static function menu( $items = null ) {
		if ( null === $items && has_nav_menu( 'saj_primary' ) ) {
			return wp_nav_menu( array( 'theme_location' => 'saj_primary', 'container' => false, 'menu_class' => 'menu', 'depth' => 2, 'echo' => false, 'fallback_cb' => false ) );
		}
		$cur = trailingslashit( (string) wp_parse_url( home_url( add_query_arg( array() ) ), PHP_URL_PATH ) );
		$out = '<ul class="menu">';
		foreach ( ( null === $items ? self::items() : $items ) as $i ) {
			$kids = array();
			if ( ! empty( $i[2] ) ) foreach ( $i[2] as $k ) if ( saj_link_ok( $k[1] ) ) $kids[] = $k;
			$top_ok = '#' !== $i[1] && saj_link_ok( $i[1] );
			if ( ! $top_ok && ! $kids ) continue;
			$active = ( false === strpos( $i[1], '#' ) && trailingslashit( (string) wp_parse_url( saj_url( $i[1] ), PHP_URL_PATH ) ) === $cur ) ? ' current-menu-item' : '';
			$out   .= '<li class="' . ( $kids ? 'menu-item-has-children' : '' ) . $active . '">';
			$out   .= $top_ok ? '<a href="' . esc_url( saj_url( $i[1] ) ) . '">' . esc_html( $i[0] ) . '</a>' : '<a href="#" role="button">' . esc_html( $i[0] ) . '</a>';
			if ( $kids ) {
				$out .= '<button class="sub-toggle" type="button" aria-label="Show ' . esc_attr( $i[0] ) . '">' . saj_icon( 'down' ) . '</button><ul class="sub-menu' . ( ! empty( $i[3] ) ? ' sub-menu--wide' : '' ) . '">';
				foreach ( $kids as $k ) $out .= '<li><a href="' . esc_url( saj_url( $k[1] ) ) . '">' . esc_html( $k[0] ) . '</a></li>';
				$out .= '</ul>';
			}
			$out .= '</li>';
		}
		return $out . '</ul>';
	}

	/* Footer is grouped by result, the menu by Google Business Profile category. */
	public static function footer_cols() {
		$moved = class_exists( 'SAJ_Redirects' ) ? SAJ_Redirects::map() : array();
		$pick = function ( $list ) use ( $moved ) { $o = array(); foreach ( $list as $l ) { if ( isset( $moved[ trim( (string) wp_parse_url( (string) $l[1], PHP_URL_PATH ), '/' ) ] ) ) continue; if ( saj_link_ok( $l[1] ) ) $o[] = $l; } return $o; };
		return array(
			'Services'  => $pick( array( array( 'Home service marketing', saj_opt( 'hub_url' ) ), array( 'Internet marketing service', '/internet-marketing-service/' ), array( 'Website designer', '/website-designer/' ), array( 'Marketing consultant', '/marketing-consultant/' ) ) ),
			'Start here' => $pick( array( array( 'Free revenue leak check', saj_opt( 'rra_url' ) ), array( 'Revenue Recovery Plan', saj_opt( 'book_url' ) ), array( 'Free review app', '/free-review-app/' ), array( 'Pricing', saj_opt( 'pricing_url' ) ) ) ),
			'Company'   => $pick( array( array( 'Areas we serve', '/locations/' ), array( 'Marketing guides', '/home-service-marketing-articles/' ), array( 'Community Recommends', '/community-recommends/' ) ) ),
		);
	}

	/* ───────── Schema ───────── */
	public static function schema() {
		if ( ! self::is_saj() ) return;
		$graph = array();
		if ( is_front_page() ) {
			$biz = array(
				'@type'      => 'ProfessionalService',
				'@id'        => home_url( '/#business' ),
				'name'       => 'SAJMedia Marketing',
				'url'        => home_url( '/' ),
				'email'      => saj_opt( 'email' ),
				'description'=> 'Marketing agency for home service businesses in Sioux Falls, SD: Google Business Profile, reviews, local SEO and websites.',
				'address'    => array( '@type' => 'PostalAddress', 'addressLocality' => 'Sioux Falls', 'addressRegion' => 'SD', 'addressCountry' => 'US' ),
				'areaServed' => array_map( function ( $t ) { return array( '@type' => 'City', 'name' => $t . ', SD' ); }, saj_towns() ),
				'founder'    => array( '@type' => 'Person', 'name' => 'Francis John' ),
				'knowsAbout' => array( 'Home service marketing', 'Local SEO', 'Google Business Profile optimization', 'Google review management', 'Business citations', 'Contractor website design', 'AI search visibility for local businesses' ),
			);
			// 2.5.4: opening hours as on the Google profile (Monday to Friday, 7 am to 5 pm, checked Dec 16, 2026)
			$biz['openingHoursSpecification'] = array( array( '@type' => 'OpeningHoursSpecification', 'dayOfWeek' => array( 'Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday' ), 'opens' => '07:00', 'closes' => '17:00' ) );
			if ( saj_phone() ) $biz['telephone'] = saj_tel() ? substr( saj_tel(), 4 ) : saj_phone();
			$same = array_filter( array( saj_opt( 'linkedin' ), saj_opt( 'facebook' ) ) );
			if ( $same ) $biz['sameAs'] = array_values( $same );
			if ( SAJ_Reviews::has() ) {
				$r = SAJ_Reviews::get();
				$biz['aggregateRating'] = array( '@type' => 'AggregateRating', 'ratingValue' => SAJ_Reviews::rating_text(), 'reviewCount' => (int) $r['count'] );
			}
			$graph[] = $biz;
		}
		$kind = get_post_meta( get_queried_object_id(), '_saj_kind', true );
		$pkey = get_post_meta( get_queried_object_id(), '_saj_page', true );
		if ( in_array( $kind, array( 'trade', 'service' ), true ) || 'rra' === $pkey ) {
			$name = preg_replace( '/ in Sioux Falls, SD$/', '', get_the_title( get_queried_object_id() ) );
			$graph[] = array(
				'@type'       => 'Service',
				'name'        => $name,
				'serviceType' => $name,
				'url'         => get_permalink( get_queried_object_id() ),
				'description' => wp_strip_all_tags( get_the_excerpt( get_queried_object_id() ) ),
				'provider'    => array( '@type' => 'ProfessionalService', '@id' => home_url( '/#business' ), 'name' => 'SAJMedia Marketing', 'url' => home_url( '/' ) ),
				'areaServed'  => array_map( function ( $t ) { return array( '@type' => 'City', 'name' => $t . ', SD' ); }, saj_towns() ),
			);
		}
		if ( self::$crumbs ) {
			$items = array(); $i = 1;
			foreach ( self::$crumbs as $c ) $items[] = array( '@type' => 'ListItem', 'position' => $i++, 'name' => $c[0], 'item' => saj_url( $c[1] ) );
			$graph[] = array( '@type' => 'BreadcrumbList', 'itemListElement' => $items );
		}
		if ( self::$faq ) {
			$graph[] = array(
				'@type'      => 'FAQPage',
				'mainEntity' => array_map( function ( $q ) {
					return array( '@type' => 'Question', 'name' => $q[0], 'acceptedAnswer' => array( '@type' => 'Answer', 'text' => wp_strip_all_tags( $q[1] ) ) );
				}, self::$faq ),
			);
		}
		if ( ! $graph ) return;
		echo '<script type="application/ld+json">' . wp_json_encode( array( '@context' => 'https://schema.org', '@graph' => $graph ), JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE ) . "</script>\n";
	}
}

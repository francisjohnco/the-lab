<?php
defined( 'ABSPATH' ) || exit;

/**
 * Request forms for the free offers. Each request is saved as a private
 * "Lead" in WordPress and emailed to the address in Settings.
 * Plain form post (no AJAX), with a nonce and a hidden honeypot field.
 */
class SAJ_Leads {

	const PT = 'saj_lead';

	public static function init() {
		add_action( 'init', array( __CLASS__, 'register' ) );
		add_shortcode( 'saj_lead_form', array( __CLASS__, 'form' ) );
		add_action( 'admin_post_nopriv_saj_lead', array( __CLASS__, 'handle' ) );
		add_action( 'admin_post_saj_lead', array( __CLASS__, 'handle' ) );
		add_filter( 'manage_' . self::PT . '_posts_columns', function ( $c ) { return array( 'cb' => $c['cb'], 'title' => 'Request', 'saj_offer' => 'Offer', 'saj_contact' => 'Contact', 'date' => 'Received' ); } );
		add_action( 'manage_' . self::PT . '_posts_custom_column', array( __CLASS__, 'column' ), 10, 2 );
		add_action( 'add_meta_boxes', function () { add_meta_box( 'saj_lead', 'Request details', array( 'SAJ_Leads', 'box' ), SAJ_Leads::PT, 'normal', 'high' ); } );
	}

	public static function offers() {
		return array(
			'rra'       => array( 'name' => 'Revenue Recovery Plan', 'title' => 'Request your free analysis', 'sub' => 'Results usually within 24 hours, based on availability. Then we walk through them with you.', 'button' => 'Get my free analysis', 'done' => 'Thanks. Your request is in. We will run your analysis, usually within 24 hours based on availability, and reach out to walk you through it.' ),
			'reviewapp' => array( 'name' => 'Free Review App', 'title' => 'Request your free review app', 'sub' => 'We build it for your business, then call you to set it up.', 'button' => 'Request my free app', 'done' => 'Thanks. Your request is in. We will build your review app and call you to set it up and show you how it works.' ),
		);
	}

	public static function register() {
		register_post_type( self::PT, array(
			'labels' => array( 'name' => 'Leads', 'singular_name' => 'Lead', 'menu_name' => 'Leads' ),
			'public' => false, 'show_ui' => true, 'show_in_menu' => true, 'menu_icon' => 'dashicons-email-alt', 'menu_position' => 26,
			'supports' => array( 'title' ), 'capability_type' => 'post', 'map_meta_cap' => true,
			'capabilities' => array( 'create_posts' => 'do_not_allow' ),
		) );
	}

	private static function fields( $type ) {
		$f = array(
			'name'     => array( 'Your name', 'text', true, '' ),
			'business' => array( 'Business name', 'text', true, '' ),
			'phone'    => array( 'Phone', 'tel', true, '' ),
			'email'    => array( 'Email', 'email', true, '' ),
			'website'  => array( 'Website', 'text', 'rra' === $type, 'yourbusiness.com' ),
			'trade'    => array( 'Trade', 'select', true, '' ),
		);
		if ( 'rra' === $type ) $f['job'] = array( 'Average job value (optional)', 'text', false, 'For example $650' );
		if ( 'reviewapp' === $type ) $f['notes'] = array( 'Anything we should know? (optional)', 'textarea', false, 'For example, how you usually ask for reviews today' );
		return $f;
	}

	private static function trades() {
		$out = array();
		foreach ( saj_trades() as $t ) $out[] = $t['name'];
		$out[] = 'Other';
		return $out;
	}

	public static function form( $atts ) {
		$a = shortcode_atts( array( 'type' => 'rra' ), $atts );
		$offers = self::offers();
		$type = isset( $offers[ $a['type'] ] ) ? $a['type'] : 'rra';
		$o = $offers[ $type ];
		// phpcs:ignore WordPress.Security.NonceVerification.Recommended
		$st = isset( $_GET['saj_sent'] ) ? sanitize_key( $_GET['saj_sent'] ) : '';
		if ( 'ok' === $st ) {
			return '<div class="rr-form rv" id="saj-form"><div class="rr-ok"><i>&#10003;</i><h3>Request received</h3><p class="rr-sub" style="margin:0">' . esc_html( $o['done'] ) . '</p></div></div>';
		}
		$h  = '<form class="rr-form rv d1" id="saj-form" method="post" action="' . esc_url( admin_url( 'admin-post.php' ) ) . '">';
		$h .= '<h3>' . esc_html( $o['title'] ) . '</h3><p class="rr-sub">' . esc_html( $o['sub'] ) . '</p>';
		if ( 'err' === $st ) $h .= '<p class="rr-err" role="alert">Please fill in the required fields with a valid email address and try again.</p>';
		$h .= '<input type="hidden" name="action" value="saj_lead"><input type="hidden" name="saj_type" value="' . esc_attr( $type ) . '"><input type="hidden" name="saj_back" value="' . esc_url( get_permalink() ) . '">';
		$h .= wp_nonce_field( 'saj_lead', '_saj_nonce', false, false );
		$h .= '<div class="rr-hp" aria-hidden="true"><label>Leave this empty<input type="text" name="saj_hp" tabindex="-1" autocomplete="off"></label></div>';
		$h .= '<div class="rr-fg">';
		foreach ( self::fields( $type ) as $k => $f ) {
			$id = 'saj-' . $type . '-' . $k;
			$req = $f[2] ? ' required' : '';
			$full = in_array( $k, array( 'job', 'notes' ), true ) ? ' is-full' : '';
			$h .= '<div class="rr-f' . $full . '"><label for="' . esc_attr( $id ) . '">' . esc_html( $f[0] ) . '</label>';
			if ( 'select' === $f[1] ) {
				$h .= '<select id="' . esc_attr( $id ) . '" name="saj_' . $k . '"' . $req . '><option value="">Choose one</option>';
				foreach ( self::trades() as $t ) $h .= '<option>' . esc_html( $t ) . '</option>';
				$h .= '</select>';
			} elseif ( 'textarea' === $f[1] ) {
				$h .= '<textarea id="' . esc_attr( $id ) . '" name="saj_' . $k . '" rows="3" placeholder="' . esc_attr( $f[3] ) . '"></textarea>';
			} else {
				$ac = array( 'name' => 'name', 'business' => 'organization', 'phone' => 'tel', 'email' => 'email', 'website' => 'url' );
				$h .= '<input id="' . esc_attr( $id ) . '" type="' . esc_attr( $f[1] ) . '" name="saj_' . $k . '"' . $req . ( $f[3] ? ' placeholder="' . esc_attr( $f[3] ) . '"' : '' ) . ( isset( $ac[ $k ] ) ? ' autocomplete="' . $ac[ $k ] . '"' : '' ) . '>';
			}
			$h .= '</div>';
		}
		$h .= '</div><button class="btn btn-primary" type="submit">' . esc_html( $o['button'] ) . ' ' . saj_icon( 'arrow' ) . '</button>';
		$h .= '<p class="rr-fine">Free. No contract. We never share your information.</p></form>';
		return $h;
	}

	public static function handle() {
		$back = isset( $_POST['saj_back'] ) ? esc_url_raw( wp_unslash( $_POST['saj_back'] ) ) : home_url( '/' );
		$back = wp_validate_redirect( $back, home_url( '/' ) );
		$go = function ( $st ) use ( $back ) { wp_safe_redirect( add_query_arg( 'saj_sent', $st, $back ) . '#saj-form' ); exit; };
		if ( ! empty( $_POST['saj_hp'] ) ) $go( 'ok' ); // bots fill the hidden field; pretend it worked
		if ( ! isset( $_POST['_saj_nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['_saj_nonce'] ) ), 'saj_lead' ) ) $go( 'err' );
		$offers = self::offers();
		$type = isset( $_POST['saj_type'] ) ? sanitize_key( $_POST['saj_type'] ) : '';
		if ( ! isset( $offers[ $type ] ) ) $go( 'err' );
		$data = array();
		foreach ( self::fields( $type ) as $k => $f ) {
			$raw = isset( $_POST[ 'saj_' . $k ] ) ? wp_unslash( $_POST[ 'saj_' . $k ] ) : ''; // phpcs:ignore
			$v = 'email' === $k ? sanitize_email( $raw ) : ( 'notes' === $k ? sanitize_textarea_field( $raw ) : sanitize_text_field( $raw ) );
			$v = substr( $v, 0, 1000 );
			if ( $f[2] && '' === $v ) $go( 'err' );
			$data[ $k ] = $v;
		}
		if ( ! is_email( $data['email'] ) ) $go( 'err' );
		$o = $offers[ $type ];
		$id = wp_insert_post( array( 'post_type' => self::PT, 'post_status' => 'private', 'post_title' => $o['name'] . ', ' . $data['business'] ), true );
		if ( ! is_wp_error( $id ) ) {
			update_post_meta( $id, '_saj_offer', $type );
			foreach ( $data as $k => $v ) update_post_meta( $id, '_saj_' . $k, $v );
		}
		$lines = array();
		$fields = self::fields( $type );
		foreach ( $data as $k => $v ) $lines[] = $fields[ $k ][0] . ': ' . ( '' === $v ? '(not given)' : $v );
		$to = saj_opt( 'email' ) ? saj_opt( 'email' ) : get_option( 'admin_email' );
		$body = 'New request for the ' . $o['name'] . ".\n\n" . implode( "\n", $lines ) . "\n\nSent from " . $back . ( is_wp_error( $id ) ? '' : "\nSaved in WordPress: " . admin_url( 'post.php?post=' . $id . '&action=edit' ) );
		wp_mail( $to, 'New request, ' . $o['name'] . ', ' . $data['business'], $body, array( 'Reply-To: ' . $data['name'] . ' <' . $data['email'] . '>' ) );
		self::to_townscore( $data, $o['name'], $lines, $back );
		// 2.5.4: send successful requests to the thank-you page (the form goal) once it is live
		$ty = get_page_by_path( 'thank-you' );
		if ( $ty && 'publish' === $ty->post_status ) { wp_safe_redirect( add_query_arg( 'offer', $type, saj_url( '/thank-you/' ) ) ); exit; }
		$go( 'ok' );
	}

	public static function column( $col, $id ) {
		if ( 'saj_offer' === $col ) { $o = self::offers(); $k = get_post_meta( $id, '_saj_offer', true ); echo esc_html( isset( $o[ $k ] ) ? $o[ $k ]['name'] : '' ); }
		if ( 'saj_contact' === $col ) echo esc_html( get_post_meta( $id, '_saj_name', true ) . ', ' . get_post_meta( $id, '_saj_phone', true ) . ', ' . get_post_meta( $id, '_saj_email', true ) );
	}

	public static function box( $post ) {
		$type = get_post_meta( $post->ID, '_saj_offer', true );
		echo '<table class="form-table">';
		foreach ( self::fields( $type ? $type : 'rra' ) as $k => $f ) {
			$v = get_post_meta( $post->ID, '_saj_' . $k, true );
			if ( 'email' === $k && $v ) $v = '<a href="mailto:' . esc_attr( $v ) . '">' . esc_html( $v ) . '</a>';
			elseif ( 'phone' === $k && $v ) $v = '<a href="tel:' . esc_attr( preg_replace( '/[^0-9+]/', '', $v ) ) . '">' . esc_html( $v ) . '</a>';
			else $v = esc_html( $v );
			echo '<tr><th>' . esc_html( $f[0] ) . '</th><td>' . $v . '</td></tr>'; // phpcs:ignore
		}
		echo '</table>';
	}

	/* Every form lead also lands in the TownScore leads inbox, so all leads live in one place. */
	public static function to_townscore( $data, $offer, $lines, $page ) {
		$base = untrailingslashit( (string) apply_filters( 'saj_townscore_url', 'https://mytownscore.com' ) );
		wp_remote_post( $base . '/ops-api/lead', array(
			'blocking' => false,
			'timeout'  => 5,
			'headers'  => array( 'Content-Type' => 'application/json' ),
			'body'     => wp_json_encode( array(
				'source'   => 'website',
				'name'     => isset( $data['name'] ) ? $data['name'] : '',
				'email'    => isset( $data['email'] ) ? $data['email'] : '',
				'phone'    => isset( $data['phone'] ) ? $data['phone'] : '',
				'business' => isset( $data['business'] ) ? $data['business'] : '',
				'website'  => isset( $data['website'] ) ? $data['website'] : '',
				'summary'  => 'sajmedia.co: ' . $offer,
				'message'  => implode( "\n", $lines ),
				'link'     => $page,
			) ),
		) );
	}
}

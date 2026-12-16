<?php
defined( 'ABSPATH' ) || exit;

class SAJ_Admin {

	const SLUG = 'saj-site';

	public static function init() {
		add_action( 'admin_menu', array( __CLASS__, 'menu' ) );
		add_action( 'admin_post_saj_action', array( __CLASS__, 'handle' ) );
		add_action( 'admin_post_saj_save', array( __CLASS__, 'save' ) );
		add_action( 'admin_post_saj_orphans', array( __CLASS__, 'save_orphans' ) );
		add_filter( 'plugin_action_links_' . plugin_basename( SAJ_FILE ), function ( $l ) {
			array_unshift( $l, '<a href="' . esc_url( admin_url( 'admin.php?page=' . self::SLUG ) ) . '">Setup</a>' );
			return $l;
		} );
	}

	public static function menu() {
		add_menu_page( 'SAJMedia Site', 'SAJMedia Site', 'edit_pages', self::SLUG, array( __CLASS__, 'render' ), 'dashicons-chart-line', 58 );
	}

	private static function titles() { return include SAJ_DIR . 'content/titles.php'; }

	private static function notice( $msg ) { set_transient( 'saj_notice_' . get_current_user_id(), $msg ? (array) $msg : array( 'Nothing to do.' ), 60 ); }
	private static function back( $tab ) { wp_safe_redirect( admin_url( 'admin.php?page=' . self::SLUG . '&tab=' . $tab ) ); exit; }

	/* ───────── actions ───────── */
	public static function handle() {
		if ( ! current_user_can( 'edit_pages' ) ) wp_die( 'Not allowed.' );
		check_admin_referer( 'saj_action' );
		$do  = isset( $_POST['do'] ) ? sanitize_key( $_POST['do'] ) : '';
		$key = isset( $_POST['key'] ) ? sanitize_text_field( wp_unslash( $_POST['key'] ) ) : '';
		$reg = saj_registry();
		$p   = isset( $reg[ $key ] ) ? $reg[ $key ] : null;
		$msg = array(); $tab = 'pages';

		switch ( $do ) {
			case 'install_all':
				$msg = SAJ_Installer::install_all( true );
				break;
			case 'create':
				if ( $p && ! SAJ_Installer::target( $key, $p ) ) { SAJ_Installer::create( $key, $p, 'publish' ); $msg[] = 'Published: ' . $p['title']; }
				break;
			case 'preview':
				if ( $p && ! SAJ_Installer::preview( $key ) ) { SAJ_Installer::create( $key, $p, 'draft', $key ); $msg[] = 'Preview created: ' . $p['title']; }
				break;
			case 'apply':
			case 'apply_seo':
				if ( $p && SAJ_Installer::apply( $key, $p, 'apply_seo' === $do ) ) $msg[] = 'New design applied to: ' . $p['title'] . ( 'apply_seo' === $do ? ' with the new search title.' : ', current search title kept.' ) . ' Use Restore to undo.';
				break;
			case 'restore':
				if ( $p && SAJ_Installer::restore( $key, $p ) ) $msg[] = 'Restored the previous version of: ' . $p['title'];
				break;
			case 'reinstall':
				$tgt = $p ? SAJ_Installer::target( $key, $p ) : null;
				if ( $tgt && SAJ_Installer::owned( $tgt, $key ) ) {
					wp_save_post_revision( $tgt->ID );
					wp_update_post( wp_slash( array( 'ID' => $tgt->ID, 'post_content' => $p['content'] ) ) );
					$msg[] = 'Content refreshed from the plugin: ' . $p['title'] . '. Your edits are saved in Revisions.';
				}
				break;
			case 'reinstall_all':
				kses_remove_filters();
				foreach ( saj_registry() as $rk => $rp ) {
					$tgt = SAJ_Installer::target( $rk, $rp );
					if ( ! $tgt || ! SAJ_Installer::owned( $tgt, $rk ) ) continue;
					wp_save_post_revision( $tgt->ID );
					wp_update_post( wp_slash( array( 'ID' => $tgt->ID, 'post_content' => $rp['content'] ) ) );
					update_post_meta( $tgt->ID, '_saj_version', SAJ_VER );
				}
				kses_init_filters();
				$msg[] = 'Every SAJMedia page now has the version ' . SAJ_VER . ' content. Any edits you made are saved in Revisions.';
				SAJ_Reviews::purge();
				break;
			case 'publish':
				$tgt = $p ? SAJ_Installer::target( $key, $p ) : null;
				if ( $tgt && 'publish' !== $tgt->post_status ) { wp_publish_post( $tgt->ID ); $msg[] = 'Published: ' . $p['title']; }
				break;
			case 'homepage':
				$tgt = $p ? SAJ_Installer::target( $key, $p ) : null;
				if ( $tgt ) {
					if ( 'publish' !== $tgt->post_status ) wp_publish_post( $tgt->ID );
					update_option( 'show_on_front', 'page' ); update_option( 'page_on_front', $tgt->ID );
					$msg[] = 'Set as homepage: ' . $p['title'];
				}
				break;
			case 'articles':
				$tab = 'articles';
				$n = SAJ_Installer::install_articles();
				$msg[] = $n ? $n . ' articles added to the queue.' : 'All articles are already in WordPress.';
				break;
			case 'publish_next':
				$tab = 'articles';
				$id = SAJ_Publisher::publish_next();
				$msg[] = $id ? 'Published now: ' . get_the_title( $id ) : 'The queue is empty.';
				break;
			case 'menu_apply':
				$n = SAJ_Menu::apply();
				$msg[] = $n ? 'Every page now uses the same menu (' . $n . ' menu spot' . ( 1 === $n ? '' : 's' ) . ' in your theme). Restore puts your old menus back.' : 'Your theme has no menu spots to fill. The SAJMedia pages already use the new menu.';
				break;
			case 'menu_restore':
				SAJ_Menu::restore();
				$msg[] = 'Your previous theme menus are back.';
				break;
			case 'gbp_install':
				$tab = 'gbp';
				$n = SAJ_GBP::install();
				SAJ_GBP::schedule( true );
				$msg[] = $n ? $n . ' Google posts added to the weekly queue.' : 'All Google posts are already in WordPress.';
				break;
			case 'gbp_next':
				$tab = 'gbp';
				$id = SAJ_GBP::publish_next();
				$msg[] = $id ? 'Published now: ' . get_the_title( $id ) . '. In about five minutes it is handed to Post to Google My Business if that plugin has not sent it already.' : 'The Google post queue is empty.';
				break;
			case 'gbp_send':
				$tab = 'gbp';
				$id = (int) $key;
				if ( $id && SAJ_GBP::is_gbp( $id ) && 'publish' === get_post_status( $id ) ) $msg[] = SAJ_GBP::send_now( $id );
				break;
			case 'title_apply':
			case 'title_restore':
			case 'title_all':
				$tab = 'titles';
				$t = self::titles();
				$keys = 'title_all' === $do ? array_keys( $t ) : array( $key );
				foreach ( $keys as $slug ) {
					if ( ! isset( $t[ $slug ] ) ) continue;
					$page = get_page_by_path( $slug, OBJECT, array( 'page', 'post' ) );
					if ( ! $page ) continue;
					if ( 'title_restore' === $do ) {
						$snap = get_post_meta( $page->ID, '_saj_title_prev', true );
						if ( $snap ) { SAJ_SEO::restore( $page->ID, $snap ); delete_post_meta( $page->ID, '_saj_title_prev' ); $msg[] = 'Restored the old search title on /' . $slug . '/'; }
					} else {
						if ( 'title_all' === $do && get_post_meta( $page->ID, '_saj_title_prev', true ) ) continue;
						if ( ! get_post_meta( $page->ID, '_saj_title_prev', true ) ) update_post_meta( $page->ID, '_saj_title_prev', SAJ_SEO::snapshot( $page->ID ) );
						$cur = SAJ_SEO::get( $page->ID );
						SAJ_SEO::set( $page->ID, $t[ $slug ][0], '' !== $t[ $slug ][1] ? $t[ $slug ][1] : $cur[1], $t[ $slug ][2] );
						$msg[] = 'New search title on /' . $slug . '/';
					}
				}
				break;
		}
		if ( $msg ) SAJ_Reviews::purge();
		self::notice( $msg );
		self::back( $tab );
	}

	public static function save() {
		if ( ! current_user_can( 'manage_options' ) ) wp_die( 'Not allowed.' );
		check_admin_referer( 'saj_save' );
		$in  = wp_unslash( $_POST );
		$s   = saj_settings();
		$tab = isset( $in['tab'] ) ? sanitize_key( $in['tab'] ) : 'settings';
		$old_hour = (int) $s['pub_hour'];
		foreach ( array( 'phone', 'email', 'days', 'hours', 'book_url', 'rra_url', 'pricing_url', 'calc_url', 'hub_url', 'founder_photo', 'linkedin', 'facebook', 'logo_url', 'gplaces_key', 'place_id', 'riq_site', 'riq_src' ) as $k ) {
			if ( ! isset( $in[ $k ] ) ) continue;
			// The tracker box accepts the whole script line too. Pull the key out before cleaning,
			// because cleaning removes the script tag and would leave the box empty (tracker off).
			if ( 'riq_site' === $k && preg_match( '/data-site\s*=\s*["\']?([A-Za-z0-9_-]+)/', wp_unslash( $in[ $k ] ), $mm ) ) { $s[ $k ] = $mm[1]; continue; }
			$s[ $k ] = sanitize_text_field( $in[ $k ] );
		}
		if ( 'settings' === $tab ) {
			$s['review_count']  = isset( $in['review_count'] ) ? max( 0, (int) $in['review_count'] ) : 0;
			$s['review_rating'] = ( isset( $in['review_rating'] ) && '' !== $in['review_rating'] ) ? number_format( max( 1, min( 5, (float) $in['review_rating'] ) ), 1 ) : '';
			$s['logo_mode']     = isset( $in['logo_mode'] ) && in_array( $in['logo_mode'], array( 'auto', 'bundled', 'image', 'text' ), true ) ? $in['logo_mode'] : 'auto';
			$s['logo_h']        = isset( $in['logo_h'] ) ? max( 28, min( 80, (int) $in['logo_h'] ) ) : 52;
			$s['dequeue_theme'] = empty( $in['dequeue_theme'] ) ? 0 : 1;
			$s['old_links']     = empty( $in['old_links'] ) ? 0 : 1;
			$s['redirects_on']  = empty( $in['redirects_on'] ) ? 0 : 1;
			$s['article_cta']   = empty( $in['article_cta'] ) ? 0 : 1;
		}
		if ( 'articles' === $tab ) {
			$s['pub_on']   = empty( $in['pub_on'] ) ? 0 : 1;
			$s['pub_hour'] = isset( $in['pub_hour'] ) ? max( 0, min( 23, (int) $in['pub_hour'] ) ) : 9;
		}
		if ( 'gbp' === $tab ) {
			$s['gbp_on']   = empty( $in['gbp_on'] ) ? 0 : 1;
			$s['gbp_day']  = isset( $in['gbp_day'] ) ? max( 0, min( 6, (int) $in['gbp_day'] ) ) : 5;
			$s['gbp_hour'] = isset( $in['gbp_hour'] ) ? max( 0, min( 23, (int) $in['gbp_hour'] ) ) : 9;
			$s['gbp_send'] = isset( $in['gbp_send'] ) && in_array( $in['gbp_send'], array( 'auto', 'plugin', 'off' ), true ) ? $in['gbp_send'] : 'auto';
		}
		if ( 'titles' === $tab ) {
			$s['noindex'] = array();
			if ( ! empty( $in['noindex'] ) ) foreach ( (array) $in['noindex'] as $slug ) $s['noindex'][] = sanitize_title( $slug );
		}
		update_option( 'saj_settings', $s );
		if ( 'articles' === $tab && $old_hour !== (int) $s['pub_hour'] ) { wp_clear_scheduled_hook( SAJ_Publisher::HOOK ); }
		if ( 'gbp' === $tab ) wp_clear_scheduled_hook( SAJ_GBP::HOOK );
		if ( 'settings' === $tab && $s['gplaces_key'] && $s['place_id'] ) SAJ_Reviews::refresh();
		if ( 'settings' === $tab && ! empty( $in['check_google'] ) ) {
			$r = SAJ_Reviews::refresh();
			self::notice( is_wp_error( $r ) ? 'Settings saved. Google check failed: ' . $r->get_error_message() : 'Settings saved and Google rating updated.' );
			SAJ_Reviews::purge();
			self::back( 'settings' );
		}
		SAJ_Reviews::purge();
		self::notice( 'Saved.' );
		self::back( $tab );
	}

	/* ───────── screen helpers ───────── */
	private static function btn( $do, $label, $key = '', $primary = false, $confirm = '' ) {
		$h  = '<form method="post" action="' . esc_url( admin_url( 'admin-post.php' ) ) . '" style="display:inline-block;margin:2px 4px 2px 0">';
		$h .= wp_nonce_field( 'saj_action', '_wpnonce', true, false ) . '<input type="hidden" name="action" value="saj_action"><input type="hidden" name="do" value="' . esc_attr( $do ) . '">';
		if ( $key ) $h .= '<input type="hidden" name="key" value="' . esc_attr( $key ) . '">';
		$h .= '<button class="button' . ( $primary ? ' button-primary' : '' ) . '"' . ( $confirm ? ' onclick="return confirm(\'' . esc_js( $confirm ) . '\')"' : '' ) . '>' . esc_html( $label ) . '</button></form>';
		return $h;
	}
	private static function form_open( $tab ) {
		return '<form method="post" action="' . esc_url( admin_url( 'admin-post.php' ) ) . '">' . wp_nonce_field( 'saj_save', '_wpnonce', true, false ) . '<input type="hidden" name="action" value="saj_save"><input type="hidden" name="tab" value="' . esc_attr( $tab ) . '">';
	}

	public static function render() {
		$tab = isset( $_GET['tab'] ) ? sanitize_key( $_GET['tab'] ) : 'pages';
		$n   = get_transient( 'saj_notice_' . get_current_user_id() );
		echo '<div class="wrap"><h1>SAJMedia Site <span style="font-size:13px;color:#646970;font-weight:400">version ' . esc_html( SAJ_VER ) . '</span></h1>';
		if ( $n ) { delete_transient( 'saj_notice_' . get_current_user_id() ); echo '<div class="notice notice-success"><p>' . implode( '<br>', array_map( 'esc_html', (array) $n ) ) . '</p></div>'; }
		echo '<h2 class="nav-tab-wrapper">';
		foreach ( array( 'pages' => 'Pages', 'articles' => 'Articles and daily publishing', 'gbp' => 'Google posts', 'titles' => 'Search titles', 'settings' => 'Settings' ) as $k => $l ) {
			echo '<a class="nav-tab' . ( $tab === $k ? ' nav-tab-active' : '' ) . '" href="' . esc_url( admin_url( 'admin.php?page=' . self::SLUG . '&tab=' . $k ) ) . '">' . esc_html( $l ) . '</a>';
		}
		echo '</h2>';
		if ( 'articles' === $tab ) self::tab_articles();
		elseif ( 'gbp' === $tab ) self::tab_gbp();
		elseif ( 'titles' === $tab ) self::tab_titles();
		elseif ( 'settings' === $tab ) self::tab_settings();
		else self::tab_pages();
		echo '</div>';
	}

	private static function tab_pages() {
		if ( ! saj_phone() ) echo '<div class="notice notice-warning inline"><p><strong>Add your phone number</strong> in the Settings tab so the call buttons appear. They stay hidden until then.</p></div>';
		echo '<div style="max-width:860px;background:#fff;border:1px solid #c3c4c7;border-left:4px solid #12908a;padding:16px 20px;margin:16px 0">';
		echo '<h2 style="margin-top:0">Step 1. Install everything</h2><p>Version 2.0 builds the site the way your Google profile is set up: the homepage, four category pages (Home Service Marketing, Internet Marketing Service, Website Designer, Marketing Consultant), the 19 pages that sit under them and a Locations page. Pages this plugin made before are moved under their category with the approved copy, and their old addresses redirect to the new ones. Your own pages are never overwritten: they get a <strong>preview</strong> instead. The old content of every updated page stays in Revisions.</p>';
		echo '<p>' . self::btn( 'install_all', 'Install everything', '', true, 'Publish the new pages and queue the articles? Existing pages are not changed.' ) . ' ' . self::btn( 'reinstall_all', 'Update all pages to ' . SAJ_VER, '', false, 'Replace the content of every SAJMedia page with this version? Your edits stay in Revisions.' ) . '</p>';
		echo '<h2>Step 2. Apply the new homepage</h2><p>Open the homepage preview below. When you like it, click <strong>Apply with new SEO title</strong> on the Homepage row. The old homepage is saved and <strong>Restore</strong> puts it back.</p>';
		echo '<h2>Step 3. Search titles</h2><p>In the <a href="' . esc_url( admin_url( 'admin.php?page=' . self::SLUG . '&tab=titles' ) ) . '">Search titles</a> tab, apply the new titles and descriptions to your existing pages. Each one can be restored.</p>';
		echo '<h2>Step 4. Same menu on every page</h2><p>Your blog posts and older pages use your theme menu. This puts the same SAJMedia menu (Marketing agency, Internet marketing, Website design, Marketing consulting, Locations) in every menu spot your theme has, so visitors see the same links everywhere. New pages are added to it automatically when they go live.</p><p>' . ( SAJ_Menu::on() ? '<strong style="color:#008a20">On.</strong> ' . self::btn( 'menu_apply', 'Refresh the menu' ) . self::btn( 'menu_restore', 'Restore my old theme menus', '', false, 'Put your previous theme menus back?' ) : self::btn( 'menu_apply', 'Use the same menu on every page', '', true ) ) . '</p></div>';

		echo '<table class="widefat striped" style="max-width:1250px"><thead><tr><th>Page</th><th>Address</th><th>Status</th><th>Actions</th></tr></thead><tbody>';
		foreach ( saj_registry() as $key => $p ) {
			$tgt = SAJ_Installer::target( $key, $p );
			$own = SAJ_Installer::owned( $tgt, $key );
			$pv  = SAJ_Installer::preview( $key );
			$st = ''; $act = '';
			if ( ! $tgt ) {
				$st  = '<span style="color:#996800">Not created</span>';
				$act = 'home' === $key ? '' : self::btn( 'create', 'Create and publish', $key );
			} elseif ( $own ) {
				$st  = 'publish' === $tgt->post_status ? '<span style="color:#008a20">Live, new design</span>' : '<span style="color:#2271b1">Draft, new design</span>';
				$act = '<a class="button" target="_blank" href="' . esc_url( 'publish' === $tgt->post_status ? get_permalink( $tgt ) : get_preview_post_link( $tgt ) ) . '">View</a> <a class="button" href="' . esc_url( get_edit_post_link( $tgt->ID ) ) . '">Edit</a> ';
				if ( 'publish' !== $tgt->post_status && 'home' !== $key ) $act .= self::btn( 'publish', 'Publish', $key, true );
				if ( 'home' === $key && (int) get_option( 'page_on_front' ) !== $tgt->ID ) $act .= self::btn( 'homepage', 'Set as homepage', $key, true, 'Make this page the site homepage?' );
				if ( '' !== (string) get_post_meta( $tgt->ID, '_saj_prev_content', true ) ) $act .= self::btn( 'restore', 'Restore previous', $key, false, 'Put the previous version of this page back?' );
				$act .= self::btn( 'reinstall', 'Reset content', $key, false, 'Replace this page content with the plugin version? Your edits stay in Revisions.' );
			} else {
				$st = 'Existing page' . ( 'publish' === $tgt->post_status ? ' (live)' : '' );
				if ( $pv ) {
					$cur = SAJ_SEO::get( $tgt->ID );
					$st .= '<br><span style="color:#2271b1">Preview ready</span>';
					if ( $cur[0] ) $st .= '<br><span style="color:#646970">Current search title: ' . esc_html( $cur[0] ) . '</span>';
					$st .= '<br><span style="color:#646970">New search title: ' . esc_html( $p['seo_title'] ) . '</span>';
					$act = '<a class="button" target="_blank" href="' . esc_url( get_preview_post_link( $pv ) ) . '">View preview</a> '
						. self::btn( 'apply_seo', 'Apply with new SEO title', $key, true, 'Replace the live page with the new design and new search title? The old version is saved and can be restored.' )
						. self::btn( 'apply', 'Apply, keep current SEO title', $key, false, 'Replace the live page with the new design and keep its current search title? The old version is saved and can be restored.' );
				} else {
					$act = self::btn( 'preview', 'Create preview', $key );
				}
			}
			$url = 'home' === $key ? '/' : '/' . SAJ_Installer::path( $p ) . '/';
			echo '<tr><td><strong>' . esc_html( $p['nav'] ) . '</strong><br><span style="color:#646970">' . esc_html( $p['seo_title'] ) . '</span></td><td><code>' . esc_html( $url ) . '</code></td><td>' . $st . '</td><td>' . $act . '</td></tr>'; // phpcs:ignore
		}
		echo '</tbody></table>';
		echo '<h2>Old addresses that now redirect</h2><p style="max-width:860px">Every old link goes to its new page with a permanent (301) redirect, and links inside your pages and articles are pointed straight at the new address. A redirect only turns on once its new page is live. Turn this off in Settings if you ever need to.</p><table class="widefat striped" style="max-width:1250px"><thead><tr><th>Old address</th><th>Goes to</th><th>Status</th></tr></thead><tbody>';
		foreach ( SAJ_Redirects::rows() as $r ) echo '<tr><td><code>' . esc_html( $r[0] ) . '</code>' . ( $r[3] ? ' <span style="color:#646970">(old page still published, visitors are redirected; you can move it to the trash)</span>' : '' ) . '</td><td><code>' . esc_html( $r[1] ) . '</code></td><td>' . ( ! saj_opt( 'redirects_on' ) ? '<span style="color:#996800">Redirects off</span>' : ( $r[2] ? '<span style="color:#008a20">Redirecting</span>' : '<span style="color:#996800">Waits until the new page is live</span>' ) ) . '</td></tr>';
		echo '</tbody></table>';
		$orph = SAJ_Redirects::orphans();
		echo '<h2>Old pages with no new home yet</h2>';
		if ( ! $orph ) echo '<p style="color:#008a20">None. Every published page is either part of the new site, a kept page, an article or redirected.</p>';
		else {
			$opts = array( '' => 'Keep it as it is' ); $opts['/'] = 'Homepage';
			foreach ( saj_registry() as $k => $pg ) if ( ! empty( $pg['slug'] ) && 'home' !== $k ) $opts[ '/' . SAJ_Installer::path( $pg ) . '/' ] = $pg['nav'] . ' (/' . SAJ_Installer::path( $pg ) . '/)';
			echo '<p style="max-width:860px">These are published, but nothing points them at the new site. Pick where each one should go. Leave a page on Keep it as it is when it is still in use, like a tool or a sign up page. Saving turns the redirect on and moves the old page to draft, so it leaves the sitemap. Nothing is deleted.</p><form method="post" action="' . esc_url( admin_url( 'admin-post.php' ) ) . '">';
			wp_nonce_field( 'saj_orphans' ); echo '<input type="hidden" name="action" value="saj_orphans"><table class="widefat striped" style="max-width:1250px"><thead><tr><th>Old page</th><th>Send it to</th></tr></thead><tbody>';
			foreach ( $orph as $o ) { echo '<tr><td><code>' . esc_html( $o['path'] ) . '</code><br><span style="color:#646970">' . esc_html( $o['title'] ) . '</span></td><td><select name="to[' . (int) $o['id'] . ']">'; foreach ( $opts as $v => $l ) echo '<option value="' . esc_attr( $v ) . '">' . esc_html( $l ) . '</option>'; echo '</select><br><span style="color:#646970">Suggested: <code>' . esc_html( $o['suggest'] ) . '</code></span></td></tr>'; }
			echo '</tbody></table><p><button class="button button-primary">Save redirects</button></p></form>';
		}
		$ret = (array) get_option( 'saj_retired', array() );
		if ( $ret ) echo '<p style="max-width:860px;color:#646970">Moved to draft because they now redirect: ' . esc_html( implode( ', ', $ret ) ) . '. To bring one back, publish it again from Pages.</p>';
		echo '<p style="max-width:860px;color:#646970">Pages use the <em>SAJMedia Design (full page)</em> template. Links to anything that is not published yet show to visitors as plain text, so nothing ever points to a missing page. Search titles are written to: <strong>' . esc_html( SAJ_SEO::names() ) . '</strong>.</p>';
	}

	/* Old pages Francis pointed at the new site: redirect on, old page to draft. */
	public static function save_orphans() {
		if ( ! current_user_can( 'edit_pages' ) || ! check_admin_referer( 'saj_orphans' ) ) wp_die( 'Not allowed' );
		$extra = (array) get_option( 'saj_extra_redirects', array() ); $ret = (array) get_option( 'saj_retired', array() );
		foreach ( (array) ( $_POST['to'] ?? array() ) as $id => $to ) { // phpcs:ignore
			$to = sanitize_text_field( wp_unslash( $to ) ); $p = get_post( (int) $id );
			if ( ! $to || ! $p || 'page' !== $p->post_type ) continue;
			$path = trim( (string) get_page_uri( $p ), '/' ); $extra[ $path ] = $to;
			wp_update_post( array( 'ID' => $p->ID, 'post_status' => 'draft' ) ); update_post_meta( $p->ID, '_saj_retired', current_time( 'mysql' ) ); $ret[ $p->ID ] = '/' . $path . '/';
		}
		update_option( 'saj_extra_redirects', $extra, false ); update_option( 'saj_retired', $ret, false );
		if ( function_exists( 'sg_cachepress_purge_cache' ) ) sg_cachepress_purge_cache();
		wp_safe_redirect( wp_get_referer() ? wp_get_referer() : admin_url() ); exit;
	}

	private static function tab_articles() {
		$s = saj_settings();
		$queue = SAJ_Publisher::queue();
		$next  = wp_next_scheduled( SAJ_Publisher::HOOK );
		echo '<p style="max-width:860px">Every day the next article in the queue is published, so the site gets a steady flow of genuinely new content. Live pages are never taken offline or re-dated. New articles show up automatically on the matching trade page, the industries hub, the homepage and the articles library.</p>';
		echo '<p><strong>' . (int) SAJ_Publisher::published_count() . '</strong> published &middot; <strong>' . count( $queue ) . '</strong> waiting in the queue' . ( $next && $s['pub_on'] ? ' &middot; next run ' . esc_html( wp_date( 'l, M j \a\t g:i a', $next ) ) : '' ) . '</p>';
		echo self::form_open( 'articles' ) . '<table class="form-table"><tr><th>Daily publishing</th><td><label><input type="checkbox" name="pub_on" value="1"' . checked( $s['pub_on'], 1, false ) . '> Publish one article per day</label></td></tr>';
		echo '<tr><th>Time of day</th><td><select name="pub_hour">';
		for ( $h = 0; $h < 24; $h++ ) echo '<option value="' . $h . '"' . selected( (int) $s['pub_hour'], $h, false ) . '>' . esc_html( gmdate( 'g a', $h * 3600 ) ) . '</option>';
		echo '</select><p class="description">Uses the time zone in Settings &gt; General. WordPress runs scheduled tasks when someone visits the site, so it may run a little after this time.</p></td></tr></table>';
		submit_button( 'Save publishing settings' );
		echo '</form><p>' . self::btn( 'publish_next', 'Publish the next article now', '', false, 'Publish the next article in the queue right now?' ) . self::btn( 'articles', 'Add any missing articles to the queue' ) . '</p>';
		if ( $queue ) {
			echo '<h2>Coming up</h2><table class="widefat striped" style="max-width:1000px"><thead><tr><th style="width:60px">Order</th><th>Article</th><th>Trade</th><th></th></tr></thead><tbody>';
			$t = saj_trades(); $i = 1;
			foreach ( $queue as $q ) {
				$tk = get_post_meta( $q->ID, '_saj_trade', true );
				echo '<tr><td>' . $i++ . '</td><td>' . esc_html( $q->post_title ) . '</td><td>' . esc_html( isset( $t[ $tk ] ) ? $t[ $tk ]['name'] : ( 'growth' === $tk ? 'All trades' : '' ) ) . '</td><td><a href="' . esc_url( get_preview_post_link( $q ) ) . '" target="_blank">Preview</a> &middot; <a href="' . esc_url( get_edit_post_link( $q->ID ) ) . '">Edit</a></td></tr>';
			}
			echo '</tbody></table>';
		}
		$log = (array) get_option( 'saj_pub_log', array() );
		if ( $log ) {
			echo '<h2>Recently published</h2><ul>';
			foreach ( array_slice( $log, 0, 10 ) as $l ) echo '<li>' . esc_html( wp_date( 'M j, g:i a', $l['time'] ) ) . ' &middot; <a href="' . esc_url( get_permalink( $l['id'] ) ) . '" target="_blank">' . esc_html( $l['title'] ) . '</a></li>';
			echo '</ul>';
		}
	}

	private static function tab_gbp() {
		$s = saj_settings();
		$queue = SAJ_GBP::queue();
		$next = wp_next_scheduled( SAJ_GBP::HOOK );
		$days = array( 'Sunday', 'Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday' );
		$pg = SAJ_GBP::pgmb();
		echo '<p style="max-width:900px">Once a week the next post in the queue is published in the <strong>GBP Posts</strong> category and handed to <strong>Post to Google My Business</strong>, which shares it on your Google Business Profile with its image and a link back to the site. These short posts are hidden from search engines, your blog and your sitemap, and each one has a button that sends visitors to the matching service page, guide or offer.</p>';
		echo '<p>Post to Google My Business: ' . ( $pg ? '<strong style="color:#008a20">found and ready</strong>' : '<strong style="color:#b32d2e">not found or not connected</strong>. Install and connect it, or posts will only appear on the website.' ) . '</p>';
		echo '<p><strong>' . count( $queue ) . '</strong> waiting in the queue' . ( $s['gbp_on'] ? ' &middot; next post goes out ' . esc_html( wp_date( 'l, M j \\a\\t g a', SAJ_GBP::next_time() ) ) : ' &middot; weekly posting is off' ) . '</p>';
		echo self::form_open( 'gbp' ) . '<table class="form-table">';
		echo '<tr><th>Weekly posting</th><td><label><input type="checkbox" name="gbp_on" value="1"' . checked( $s['gbp_on'], 1, false ) . '> Publish one Google post every week</label></td></tr>';
		echo '<tr><th>Day and time</th><td><select name="gbp_day">';
		foreach ( $days as $i => $d ) echo '<option value="' . $i . '"' . selected( (int) $s['gbp_day'], $i, false ) . '>' . esc_html( $d ) . '</option>';
		echo '</select> <select name="gbp_hour">';
		for ( $h = 0; $h < 24; $h++ ) echo '<option value="' . $h . '"' . selected( (int) $s['gbp_hour'], $h, false ) . '>' . esc_html( gmdate( 'g a', $h * 3600 ) ) . '</option>';
		echo '</select><p class="description">Uses the time zone in Settings &gt; General. WordPress runs scheduled tasks when someone visits, so it may go out a little later.</p></td></tr>';
		echo '<tr><th>Sending to Google</th><td>';
		foreach ( array( 'auto' => 'Make sure it is sent. If your auto-post did not send it within five minutes, ask Post to Google My Business to send it (recommended)', 'plugin' => 'Leave it to my Post to Google My Business auto-post settings', 'off' => 'Do not send, website only' ) as $k => $l ) {
			echo '<label style="display:block;margin-bottom:6px"><input type="radio" name="gbp_send" value="' . $k . '"' . checked( $s['gbp_send'], $k, false ) . '> ' . esc_html( $l ) . '</label>';
		}
		echo '</td></tr></table>';
		submit_button( 'Save Google post settings' );
		echo '</form><p>' . self::btn( 'gbp_install', 'Add the Google posts to the queue', '', true ) . self::btn( 'gbp_next', 'Publish the next Google post now', '', false, 'Publish the next Google post right now and send it to Google?' ) . '</p>';
		if ( $queue ) {
			echo '<h2>Coming up</h2><table class="widefat striped" style="max-width:1100px"><thead><tr><th style="width:60px">Order</th><th style="width:130px">Image</th><th>Post</th><th>Type</th><th>Button goes to</th><th></th></tr></thead><tbody>';
			$i = 1; $t = SAJ_GBP::next_time();
			foreach ( $queue as $q ) {
				$img = get_the_post_thumbnail( $q->ID, array( 120, 90 ), array( 'style' => 'width:120px;height:auto;border-radius:6px' ) );
				echo '<tr><td>' . $i . '<br><span style="color:#646970">' . esc_html( wp_date( 'M j', $t + ( $i - 1 ) * WEEK_IN_SECONDS ) ) . '</span></td><td>' . $img . '</td><td><strong>' . esc_html( $q->post_title ) . '</strong><br><span style="color:#646970">' . esc_html( $q->post_excerpt ) . '</span></td><td>' . esc_html( ucfirst( get_post_meta( $q->ID, '_saj_gbp_type', true ) ) ) . '</td><td><code>' . esc_html( get_post_meta( $q->ID, '_saj_gbp_url', true ) ) . '</code></td><td><a href="' . esc_url( get_preview_post_link( $q ) ) . '" target="_blank">Preview</a> &middot; <a href="' . esc_url( get_edit_post_link( $q->ID ) ) . '">Edit</a></td></tr>'; // phpcs:ignore
				$i++;
			}
			echo '</tbody></table>';
		}
		$done = get_posts( array( 'post_type' => 'post', 'post_status' => 'publish', 'numberposts' => 12, 'meta_key' => '_saj_gbp' ) );
		if ( $done ) {
			echo '<h2>Published</h2><table class="widefat striped" style="max-width:1100px"><thead><tr><th>Post</th><th>Published</th><th>Google</th><th></th></tr></thead><tbody>';
			foreach ( $done as $d ) {
				echo '<tr><td><a href="' . esc_url( get_permalink( $d ) ) . '" target="_blank">' . esc_html( $d->post_title ) . '</a></td><td>' . esc_html( get_the_date( 'M j, g:i a', $d ) ) . '</td><td>' . esc_html( (string) get_post_meta( $d->ID, '_saj_gbp_status', true ) ) . '</td><td>' . self::btn( 'gbp_send', 'Send to Google again', (string) $d->ID, false, 'Ask Post to Google My Business to share this post again? Only do this if it is missing on your profile.' ) . '</td></tr>'; // phpcs:ignore
			}
			echo '</tbody></table>';
		}
	}

	private static function tab_titles() {
		echo '<p style="max-width:900px">Your pages show up in Google thousands of times but rarely get clicked. Part of the reason is the title and description people see in the results. These new ones give each page a single, clear search phrase so your pages stop competing with each other, and they tell searchers what they get. Every change can be restored.</p>';
		echo '<p>Writing to: <strong>' . esc_html( SAJ_SEO::names() ) . '</strong></p>';
		echo '<p>' . self::btn( 'title_all', 'Apply all new titles', '', true, 'Apply the new search title and description to every listed page that exists? Each one can be restored.' ) . '</p>';
		echo '<table class="widefat striped" style="max-width:1250px"><thead><tr><th>Page</th><th>Current</th><th>New</th><th></th></tr></thead><tbody>';
		foreach ( self::titles() as $slug => $t ) {
			$page = get_page_by_path( $slug, OBJECT, array( 'page', 'post' ) );
			if ( ! $page ) { echo '<tr><td><code>/' . esc_html( $slug ) . '/</code></td><td colspan="3" style="color:#646970">This page was not found on the site, so it is skipped.</td></tr>'; continue; }
			$cur = SAJ_SEO::get( $page->ID );
			$done = (bool) get_post_meta( $page->ID, '_saj_title_prev', true );
			echo '<tr><td><a href="' . esc_url( get_permalink( $page ) ) . '" target="_blank"><code>/' . esc_html( $slug ) . '/</code></a></td>';
			echo '<td>' . ( $cur[0] || $cur[1] ? '<strong>' . esc_html( $cur[0] ) . '</strong><br><span style="color:#646970">' . esc_html( $cur[1] ) . '</span>' : '<span style="color:#646970">Not set</span>' ) . '</td>';
			echo '<td><strong>' . esc_html( $t[0] ) . '</strong> <span style="color:#646970">(' . strlen( $t[0] ) . ' characters)</span><br><span style="color:#646970">' . esc_html( '' !== $t[1] ? $t[1] : 'Description stays as it is' ) . '</span></td><td>';
			echo $done ? '<span style="color:#008a20">Applied</span><br>' . self::btn( 'title_restore', 'Restore old', $slug ) : self::btn( 'title_apply', 'Apply', $slug, true ); // phpcs:ignore
			echo '</td></tr>';
		}
		echo '</tbody></table>';
		$s = saj_settings();
		echo '<h2 style="margin-top:36px">Hide pages from Google</h2><p style="max-width:860px">Pages that should not appear in search results, such as leftover template pages. They stay online and their links still count. If your SEO plugin has its own setting for this, use that as well.</p>';
		echo self::form_open( 'titles' ) . '<table class="form-table">';
		foreach ( array( 'registration' => 'The conference registration template page ($99 ticket)', 'home-2' => 'An old duplicate homepage, if one exists' ) as $slug => $label ) {
			$exists = get_page_by_path( $slug, OBJECT, 'page' );
			echo '<tr><th><code>/' . esc_html( $slug ) . '/</code></th><td><label><input type="checkbox" name="noindex[]" value="' . esc_attr( $slug ) . '"' . checked( in_array( $slug, (array) $s['noindex'], true ), true, false ) . ( $exists ? '' : ' disabled' ) . '> ' . esc_html( $label ) . ( $exists ? '' : ' (not found on this site)' ) . '</label></td></tr>';
		}
		echo '</table>';
		submit_button( 'Save' );
		echo '</form>';
	}

	private static function tab_settings() {
		$s = saj_settings();
		$f = function ( $k, $label, $help = '', $type = 'text' ) use ( $s ) {
			echo '<tr><th><label for="saj_' . esc_attr( $k ) . '">' . esc_html( $label ) . '</label></th><td><input type="' . esc_attr( $type ) . '" class="regular-text" id="saj_' . esc_attr( $k ) . '" name="' . esc_attr( $k ) . '" value="' . esc_attr( $s[ $k ] ) . '"' . ( 'password' === $type ? ' autocomplete="off"' : '' ) . '>' . ( $help ? '<p class="description">' . esc_html( $help ) . '</p>' : '' ) . '</td></tr>';
		};
		echo self::form_open( 'settings' ) . '<h2>Contact</h2><table class="form-table">';
		$f( 'phone', 'Phone', 'Shown in the header, footer and mobile call button. Call buttons stay hidden until this is filled in.' );
		$f( 'email', 'Email' );
		$f( 'days', 'Open days' );
		$f( 'hours', 'Hours' );
		echo '</table><h2>Where buttons go</h2><table class="form-table">';
		$f( 'rra_url', 'Free revenue leak check', 'The main button on every page ("Find my revenue leaks"). Your leak check page is /revenue-leak-check/.' );
		$f( 'book_url', 'Booking page', 'Every "Get my Revenue Recovery Plan" button. Your booking page is /call/. Bookings and forms there also go to your TownScore leads.' );
		$f( 'pricing_url', 'Pricing page' );
		$f( 'calc_url', 'Revenue calculator' );
		$f( 'hub_url', 'Industries hub' );
		echo '</table><h2>Brand</h2><table class="form-table"><tr><th>Logo</th><td><select name="logo_mode">';
		foreach ( array( 'auto' => 'Site logo from Appearance > Customize (bundled logo if none)', 'bundled' => 'Logo bundled with this plugin', 'image' => 'Image URL below', 'text' => 'Text logo' ) as $k => $l ) echo '<option value="' . esc_attr( $k ) . '"' . selected( $s['logo_mode'], $k, false ) . '>' . esc_html( $l ) . '</option>';
		echo '</select><p class="description">The header is dark green, so a logo with a light or transparent background looks best.</p></td></tr>';
		$f( 'logo_url', 'Logo image URL', 'Only used with the image option. Copy the URL from the Media Library.' );
		echo '<tr><th>Logo height</th><td><input type="number" min="28" max="80" name="logo_h" value="' . esc_attr( $s['logo_h'] ) . '"> px</td></tr>';
		$f( 'founder_photo', 'Founder photo URL', 'Optional. A sharper photo from the Media Library. Square works best.' );
		$f( 'linkedin', 'LinkedIn URL' );
		$f( 'facebook', 'Facebook URL' );
		echo '<tr><th>Theme styles</th><td><label><input type="checkbox" name="dequeue_theme" value="1"' . checked( $s['dequeue_theme'], 1, false ) . '> Skip the theme stylesheet on SAJMedia Design pages (faster, recommended)</label></td></tr>';
		echo '<tr><th>Old service pages</th><td><label><input type="checkbox" name="old_links" value="1"' . checked( $s['old_links'], 1, false ) . '> Add "Marketing built for your trade" links at the bottom of the existing service pages</label></td></tr>';
		echo '<tr><th>Redirects</th><td><label><input type="checkbox" name="redirects_on" value="1"' . checked( $s['redirects_on'], 1, false ) . '> Send old page addresses to their new page (recommended)</label></td></tr>';
		echo '<tr><th>Articles</th><td><label><input type="checkbox" name="article_cta" value="1"' . checked( $s['article_cta'], 1, false ) . '> Add a "Find my revenue leaks" box at the end of each article</label></td></tr>';
		echo '</table><h2>RevenueIQ tracker</h2><p style="max-width:820px">Counts website visits, phone taps and form sends for your TownScore dashboard. It is added to every page automatically. Your own visits while signed in to WordPress are not counted.</p><table class="form-table">';
		$f( 'riq_site', 'Site key', 'From Client Ops, in the tracker box for this client. Leave empty to turn the tracker off.' );
		$f( 'riq_src', 'Tracker address', 'Leave as https://mytownscore.com/t.js' );
		echo '</table><h2>Google rating</h2><p style="max-width:820px">The rating line appears in the homepage hero and reviews section only when there is a real number. Connect Google to update it daily, or type the numbers yourself.</p><table class="form-table">';
		echo '<tr><th>Manual numbers</th><td><input type="number" min="0" name="review_count" value="' . esc_attr( $s['review_count'] ) . '" style="width:90px"> reviews, rated <input type="number" step="0.1" min="1" max="5" name="review_rating" value="' . esc_attr( $s['review_rating'] ) . '" style="width:80px"><p class="description">Used only when Google is not connected or cannot be reached. Leave at 0 to hide the rating line.</p></td></tr>';
		$f( 'gplaces_key', 'Google API key', 'A Google Maps Platform key with Places API (New) turned on.', 'password' );
		$f( 'place_id', 'Google Place ID', 'Find it with Google\'s Place ID Finder by searching SAJMedia Marketing. It starts with ChIJ.' );
		$r = SAJ_Reviews::get(); $err = get_option( 'saj_reviews_error' );
		if ( 'google' === $r['source'] ) $status = '<span style="color:#008a20">Connected to Google.</span> Showing <strong>' . esc_html( SAJ_Reviews::rating_text() ) . ' from ' . (int) $r['count'] . ' reviews</strong>, updated ' . esc_html( human_time_diff( $r['time'] ) ) . ' ago.';
		elseif ( SAJ_Reviews::has() ) $status = 'Showing the manual numbers: <strong>' . esc_html( SAJ_Reviews::rating_text() ) . ' from ' . (int) $r['count'] . ' reviews</strong>.';
		else $status = 'No rating set, so the rating line is hidden.';
		if ( $err && $s['gplaces_key'] && $s['place_id'] ) $status .= '<br><span style="color:#b32d2e">Last Google check failed: ' . esc_html( $err['msg'] ) . '</span>';
		echo '<tr><th>Status</th><td>' . $status . '</td></tr></table>'; // phpcs:ignore
		echo '<p>Main menu: by default the header mirrors your Google Business Profile categories: Marketing Agency (all industry pages), Internet Marketing, Web Design, Consulting and Pricing. To use your own menu, go to Appearance &gt; Menus and assign it to <strong>SAJMedia Design: main menu</strong>.</p>';
		echo '<p><button class="button button-primary" type="submit">Save settings</button> <button class="button" type="submit" name="check_google" value="1">Save and check Google now</button></p></form>';
	}
}

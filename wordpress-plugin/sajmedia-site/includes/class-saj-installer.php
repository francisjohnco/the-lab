<?php
defined( 'ABSPATH' ) || exit;

/**
 * Creates and updates the pages and articles this plugin manages.
 * Existing pages are never overwritten without a saved copy: Apply keeps the
 * old content, template and search title so Restore can put them back.
 */
class SAJ_Installer {

	/* The live page this registry entry belongs to (homepage = the site's front page). */
	/* Full address of a registry page, including its hub (v2.0 nests services under their category). */
	public static function path( $p ) {
		$reg = saj_registry();
		$path = $p['slug'];
		if ( ! empty( $p['parent'] ) && isset( $reg[ $p['parent'] ] ) ) $path = self::path( $reg[ $p['parent'] ] ) . '/' . $path;
		return $path;
	}

	/* The live page this registry entry belongs to (homepage = the site's front page).
	   Pages this plugin made are found by their key, so pages moved under a hub are still found. */
	public static function target( $key, $p ) {
		if ( 'home' === $key ) {
			$f = (int) get_option( 'page_on_front' );
			if ( $f && 'page' === get_option( 'show_on_front' ) ) return get_post( $f );
		}
		$own = get_posts( array( 'post_type' => 'page', 'post_status' => array( 'publish', 'draft', 'pending', 'private', 'future' ), 'meta_key' => '_saj_page', 'meta_value' => $key, 'numberposts' => 1 ) );
		if ( $own && ! get_post_meta( $own[0]->ID, '_saj_preview_for', true ) ) return $own[0];
		$page = get_page_by_path( self::path( $p ), OBJECT, 'page' );
		return ( $page && 'trash' !== $page->post_status ) ? $page : null;
	}

	public static function parent_id( $p ) {
		if ( empty( $p['parent'] ) ) return 0;
		$reg = saj_registry();
		if ( ! isset( $reg[ $p['parent'] ] ) ) return 0;
		$t = self::target( $p['parent'], $reg[ $p['parent'] ] );
		return $t ? (int) $t->ID : 0;
	}

	/* v2.0 upgrade: moves a page this plugin made to its new address and gives it the approved content.
	   The old content stays in Revisions and the old address redirects to the new one. */
	public static function upgrade( $key, $p, $tgt ) {
		wp_save_post_revision( $tgt->ID );
		$args = array( 'ID' => $tgt->ID, 'post_content' => $p['content'], 'post_title' => $p['title'], 'post_excerpt' => $p['seo_desc'] );
		if ( 'home' !== $key ) { $args['post_name'] = $p['slug']; $args['post_parent'] = self::parent_id( $p ); }
		wp_update_post( wp_slash( $args ) );
		self::write_meta( $tgt->ID, $key, $p );
	}

	public static function owned( $post, $key ) {
		return $post && get_post_meta( $post->ID, '_saj_page', true ) === $key;
	}
	public static function preview( $key ) {
		$q = get_posts( array( 'post_type' => 'page', 'post_status' => array( 'draft', 'pending', 'private' ), 'meta_key' => '_saj_preview_for', 'meta_value' => $key, 'numberposts' => 1 ) );
		return $q ? $q[0] : null;
	}

	private static function write_meta( $id, $key, $p, $seo = true ) {
		update_post_meta( $id, '_wp_page_template', SAJ_TEMPLATE );
		update_post_meta( $id, '_saj_kind', $p['kind'] );
		update_post_meta( $id, '_saj_page', $key );
		update_post_meta( $id, '_saj_version', SAJ_VER );
		if ( $seo ) SAJ_SEO::set( $id, $p['seo_title'], $p['seo_desc'], $p['keyword'] );
	}

	public static function create( $key, $p, $status = 'draft', $preview_for = '' ) {
		$id = wp_insert_post( wp_slash( array(
			'post_type'    => 'page',
			'post_status'  => $preview_for ? 'draft' : $status,
			'post_title'   => $preview_for ? 'Preview: ' . $p['title'] : $p['title'],
			'post_name'    => $preview_for ? $p['slug'] . '-saj-preview' : $p['slug'],
			'post_parent'  => $preview_for ? 0 : self::parent_id( $p ),
			'post_content' => $p['content'],
			'post_excerpt' => $p['seo_desc'],
		) ), true );
		if ( is_wp_error( $id ) ) return $id;
		self::write_meta( $id, $key, $p );
		if ( $preview_for ) update_post_meta( $id, '_saj_preview_for', $key );
		return $id;
	}

	/* Copy the new design onto an existing live page, keeping everything needed to undo it. */
	public static function apply( $key, $p, $new_seo ) {
		$tgt = self::target( $key, $p );
		if ( ! $tgt ) return false;
		update_post_meta( $tgt->ID, '_saj_prev_content', wp_slash( $tgt->post_content ) );
		update_post_meta( $tgt->ID, '_saj_prev_template', get_post_meta( $tgt->ID, '_wp_page_template', true ) );
		update_post_meta( $tgt->ID, '_saj_prev_seo', SAJ_SEO::snapshot( $tgt->ID ) );
		wp_save_post_revision( $tgt->ID );
		wp_update_post( wp_slash( array( 'ID' => $tgt->ID, 'post_content' => $p['content'] ) ) );
		self::write_meta( $tgt->ID, $key, $p, $new_seo );
		$pv = self::preview( $key );
		if ( $pv ) wp_delete_post( $pv->ID, true );
		return true;
	}

	public static function restore( $key, $p ) {
		$tgt = self::target( $key, $p );
		if ( ! $tgt ) return false;
		$old = get_post_meta( $tgt->ID, '_saj_prev_content', true );
		if ( '' === $old ) return false;
		wp_update_post( wp_slash( array( 'ID' => $tgt->ID, 'post_content' => $old ) ) );
		$tpl = get_post_meta( $tgt->ID, '_saj_prev_template', true );
		update_post_meta( $tgt->ID, '_wp_page_template', $tpl ? $tpl : 'default' );
		SAJ_SEO::restore( $tgt->ID, get_post_meta( $tgt->ID, '_saj_prev_seo', true ) );
		foreach ( array( '_saj_page', '_saj_kind', '_saj_prev_content', '_saj_prev_template', '_saj_prev_seo', '_saj_version' ) as $m ) delete_post_meta( $tgt->ID, $m );
		return true;
	}

	/*
	 * One click setup:
	 * new pages are created and published, an existing homepage gets a preview,
	 * and any page whose address is already taken gets a preview instead of being overwritten.
	 */
	public static function install_all( $publish = true ) {
		$msg = array();
		kses_remove_filters();
		foreach ( saj_registry() as $key => $p ) {
			$tgt = self::target( $key, $p );
			if ( ! $tgt ) {
				if ( 'home' === $key ) { $r = self::create( $key, $p, 'draft' ); $msg[] = is_wp_error( $r ) ? 'Homepage: ' . $r->get_error_message() : 'Homepage draft created (no homepage was set). Use "Set as homepage" when ready.'; continue; }
				$r = self::create( $key, $p, $publish ? 'publish' : 'draft' );
				$msg[] = is_wp_error( $r ) ? $p['title'] . ': ' . $r->get_error_message() : ( $publish ? 'Published: ' : 'Draft created: ' ) . $p['title'] . ' at /' . self::path( $p ) . '/';
			} elseif ( self::owned( $tgt, $key ) ) {
				if ( get_post_meta( $tgt->ID, '_saj_version', true ) !== SAJ_VER ) {
					self::upgrade( $key, $p, $tgt );
					$msg[] = 'Updated to ' . SAJ_VER . ': ' . $p['title'] . ' at /' . ( 'home' === $key ? '' : self::path( $p ) . '/' );
				}
			} elseif ( ! self::preview( $key ) ) {
				$r = self::create( $key, $p, 'draft', $key );
				$msg[] = is_wp_error( $r ) ? $p['title'] . ': ' . $r->get_error_message() : 'Preview created for your existing page: ' . $p['title'] . '. Nothing on the live page changed.';
			}
		}
		kses_init_filters();
		$n = self::install_articles();
		if ( $n ) $msg[] = $n . ' articles added to the daily publishing queue.';
		if ( SAJ_Menu::on() ) SAJ_Menu::build();
		SAJ_Reviews::purge();
		if ( function_exists( 'sg_cachepress_purge_cache' ) ) sg_cachepress_purge_cache();
		return $msg;
	}

	/* Articles go in as drafts, ordered so trades rotate day by day. */
	public static function install_articles() {
		$arts = saj_articles();
		$by = array();
		foreach ( $arts as $k => $a ) $by[ $a['trade'] ][ $k ] = $a;
		$order = array(); $round = 0;
		do {
			$added = false;
			foreach ( $by as $list ) { $keys = array_keys( $list ); if ( isset( $keys[ $round ] ) ) { $order[] = $keys[ $round ]; $added = true; } }
			$round++;
		} while ( $added );

		$cat = term_exists( 'Home Service Marketing', 'category' );
		if ( ! $cat ) $cat = wp_insert_term( 'Home Service Marketing', 'category', array( 'slug' => 'home-service-marketing-tips' ) );
		$cat_id = is_array( $cat ) ? (int) $cat['term_id'] : 0;

		$existing = get_posts( array( 'post_type' => 'post', 'post_status' => 'any', 'numberposts' => -1, 'meta_key' => '_saj_article', 'fields' => 'ids' ) );
		$have = array();
		foreach ( $existing as $id ) $have[ get_post_meta( $id, '_saj_article', true ) ] = $id;
		$max = 0;
		foreach ( SAJ_Publisher::queue() as $q ) $max = max( $max, (int) get_post_meta( $q->ID, '_saj_queue', true ) );

		$min = 0;
		foreach ( SAJ_Publisher::queue() as $q ) $min = min( $min, (int) get_post_meta( $q->ID, '_saj_queue', true ) );

		$trades = saj_trades(); $n = 0;
		kses_remove_filters();
		foreach ( $order as $k ) {
			if ( isset( $have[ $k ] ) ) continue;
			$a = $arts[ $k ];
			$id = wp_insert_post( wp_slash( array(
				'post_type' => 'post', 'post_status' => 'draft', 'post_title' => $a['title'], 'post_name' => $a['slug'],
				'post_content' => $a['content'], 'post_excerpt' => $a['excerpt'], 'post_category' => $cat_id ? array( $cat_id ) : array(),
			) ), true );
			if ( is_wp_error( $id ) ) continue;
			if ( ! empty( $a['images'] ) ) self::attach_images( $id, $a );
			if ( isset( $trades[ $a['trade'] ] ) ) wp_set_post_tags( $id, array( $trades[ $a['trade'] ]['name'] . ' marketing' ) );
			update_post_meta( $id, '_saj_article', $k );
			update_post_meta( $id, '_saj_trade', $a['trade'] );
			update_post_meta( $id, '_saj_queue', empty( $a['first'] ) ? ++$max : --$min );
			SAJ_SEO::set( $id, $a['seo_title'], $a['seo_desc'], $a['keyword'] );
			$n++;
		}
		kses_init_filters();
		return $n;
	}

	/* Copies an article's bundled images into the Media Library, swaps the
	   {img:key} and {alt:key} tokens for real URLs and sets the featured image. */
	public static function attach_images( $post_id, $a ) {
		require_once ABSPATH . 'wp-admin/includes/file.php';
		require_once ABSPATH . 'wp-admin/includes/media.php';
		require_once ABSPATH . 'wp-admin/includes/image.php';
		$content = $a['content'];
		foreach ( $a['images'] as $key => $img ) {
			$src = SAJ_DIR . 'assets/img/' . $img['file'];
			$url = SAJ_URL . 'assets/img/' . $img['file'];
			if ( file_exists( $src ) ) {
				$tmp = wp_tempnam( $img['file'] );
				if ( $tmp && copy( $src, $tmp ) ) {
					$att = media_handle_sideload( array( 'name' => $img['file'], 'tmp_name' => $tmp ), $post_id, $img['alt'] );
					if ( is_wp_error( $att ) ) { @unlink( $tmp ); } else {
						update_post_meta( $att, '_wp_attachment_image_alt', $img['alt'] );
						$url = wp_get_attachment_url( $att );
						if ( ! empty( $img['featured'] ) ) { set_post_thumbnail( $post_id, $att ); update_post_meta( $post_id, '_saj_hide_thumb', 1 ); }
					}
				}
			}
			$content = str_replace( array( '{img:' . $key . '}', '{alt:' . $key . '}' ), array( esc_url( $url ), esc_attr( $img['alt'] ) ), $content );
		}
		wp_update_post( wp_slash( array( 'ID' => $post_id, 'post_content' => $content ) ) );
	}
}

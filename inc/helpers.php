<?php
/**
 * Small building blocks used by every page.
 *
 * Backgrounds: on-sage, on-forest, on-ink, on-cream, on-white. Each one sets
 * its own text, line and button colours in style.css.
 *
 * @package tjc
 */

defined( 'ABSPATH' ) || exit;

function tjc_asset( $path ) {
	return get_template_directory_uri() . '/assets/' . $path;
}

/** Every link the site uses more than once. The booking links can be changed in Settings > Concierge site. */
function tjc_link( $name ) {
	$pages = [
		'home'         => '/',
		'services'     => '/services/',
		'destinations' => '/destinations/',
		'club'         => '/the-enjoyment-club/',
		'join'         => '/the-enjoyment-club/#join',
		'about'        => '/about/',
		'love'         => '/client-love/',
		'blog'         => '/blog/',
		'questions'    => '/questions/',
		'terms'        => '/terms/',
		'privacy'      => '/privacy-policy/',
		'leave'        => '/leave-the-club/',
	];
	if ( isset( $pages[ $name ] ) ) {
		return home_url( $pages[ $name ] );
	}
	if ( 'mail' === $name ) {
		return 'mailto:' . tjc_opt( 'email_public' );
	}
	return tjc_opt( 'link_' . $name );
}

function tjc_url( $name ) {
	echo esc_url( tjc_link( $name ) );
}

/** A photo from assets/img in two sizes. $focus is the part that stays in view when it is cropped. */
function tjc_img( $name, $alt, $focus = '50% 50%', $sizes = '(min-width: 900px) 50vw, 100vw', $eager = false ) {
	static $size = null;
	if ( null === $size ) {
		$size = require __DIR__ . '/photos.php';
	}
	if ( empty( $size[ $name ] ) ) {
		return;
	}
	$set = [];
	foreach ( $size[ $name ] as $s ) {
		$set[] = tjc_asset( "img/$name-{$s[0]}.webp" ) . " {$s[1]}w";
	}
	$last = end( $size[ $name ] );
	printf(
		'<img src="%s" srcset="%s" sizes="%s" width="%d" height="%d" alt="%s" style="object-position: %s"%s>',
		esc_url( tjc_asset( "img/$name-{$last[0]}.webp" ) ),
		esc_attr( implode( ', ', $set ) ),
		esc_attr( $sizes ),
		(int) $last[1],
		(int) $last[2],
		esc_attr( $alt ),
		esc_attr( $focus ),
		$eager ? ' fetchpriority="high"' : ' loading="lazy" decoding="async"'
	);
}

/** Is this photo in inc/photos.php? */
function tjc_has_img( $name ) {
	return isset( ( require __DIR__ . '/photos.php' )[ $name ] );
}

/** The small handwritten coral notes. Two a page at most, never on sage. */
function tjc_note( $text, $arrow = true ) {
	echo '<span class="note">';
	if ( $arrow ) {
		echo '<svg aria-hidden="true" width="40" height="23" viewBox="0 0 48 28" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><path d="M46 8C34 22 18 23 4 15M12 9L4 15L11 23"></path></svg>';
	}
	echo '<span>' . esc_html( $text ) . '</span></span>';
}

/** The place name in the corner of a photo. */
function tjc_plate( $text ) {
	echo '<p class="plate">' . esc_html( $text ) . '</p>';
}

/** Has she published a real post yet? The Blog link stays hidden until she has. */
function tjc_has_posts() {
	static $has = null;
	if ( null === $has ) {
		$has = (bool) get_posts( [ 'numberposts' => 1, 'fields' => 'ids', 'post_status' => 'publish', 'post__not_in' => tjc_sample_posts() ] );
	}
	return $has;
}

/** WordPress's own "Hello world!" post, if it is still there. */
function tjc_sample_posts() {
	$hello = get_page_by_path( 'hello-world', OBJECT, 'post' );
	return $hello ? [ $hello->ID ] : [];
}

function tjc_menu() {
	$menu = [
		'services'     => 'Services',
		'destinations' => 'Destinations',
		'club'         => 'The Enjoyment Club',
		'about'        => 'About',
	];
	if ( tjc_has_posts() ) {
		$menu['blog'] = 'Blog';
	}
	return $menu;
}

function tjc_is_current( $name ) {
	$slug = trim( (string) wp_parse_url( tjc_link( $name ), PHP_URL_PATH ), '/' );
	return is_page( basename( $slug ) ) || ( 'blog' === $name && ( is_single() || is_archive() ) );
}

/** Notes for Steph and her solicitor. Visitors never see them. */
function tjc_private_note( $text ) {
	if ( current_user_can( 'manage_options' ) ) {
		echo '<p class="private-note"><strong>Only you can see this.</strong> ' . esc_html( $text ) . '</p>';
	}
}

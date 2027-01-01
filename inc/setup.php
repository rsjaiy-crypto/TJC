<?php
/**
 * Adds the pages the design needs, once, and sends old addresses to new ones.
 * Pages that already exist keep their text. Nothing is deleted.
 *
 * @package tjc
 */

defined( 'ABSPATH' ) || exit;

const TJC_SETUP = '5';

function tjc_setup_pages() {
	return [
		'services'           => 'Services',
		'destinations'       => 'Destinations',
		'the-enjoyment-club' => 'The Enjoyment Club',
		'about'              => 'About',
		'client-love'        => 'Client Love',
		'blog'               => 'Blog',
		'questions'          => 'Questions',
		'terms'              => 'Terms',
		'privacy-policy'     => 'Privacy policy',
		'leave-the-club'     => 'Leave the Club',
	];
}

add_action( 'init', function () {
	if ( get_option( 'tjc_setup' ) === TJC_SETUP ) {
		return;
	}
	$first = ! get_option( 'tjc_setup' ); // After that, pages Steph has hidden stay hidden.
	update_option( 'tjc_setup', TJC_SETUP );
	foreach ( tjc_setup_pages() as $slug => $title ) {
		$page = get_page_by_path( $slug );
		if ( ! $page ) {
			wp_insert_post( [ 'post_type' => 'page', 'post_status' => 'publish', 'post_title' => $title, 'post_name' => $slug, 'comment_status' => 'closed' ] );
		} elseif ( $first && 'publish' !== $page->post_status ) {
			wp_update_post( [ 'ID' => $page->ID, 'post_status' => 'publish', 'post_name' => $slug ] );
		}
	}
}, 20 );

add_action( 'template_redirect', function () {
	$path = trim( (string) wp_parse_url( $_SERVER['REQUEST_URI'] ?? '', PHP_URL_PATH ), '/' );
	$home = trim( (string) wp_parse_url( home_url(), PHP_URL_PATH ), '/' );
	$path = trim( $home ? preg_replace( '#^' . preg_quote( $home, '#' ) . '#', '', $path ) : $path, '/' );
	$old  = [
		'membership' => [ tjc_link( 'club' ), 301 ],
		'contact'    => [ tjc_link( 'questions' ) . '#contact', 302 ],
	];
	if ( isset( $old[ $path ] ) ) {
		wp_safe_redirect( $old[ $path ][0], $old[ $path ][1] );
		exit;
	}
}, 1 );

/** The blog page lists real posts, so WordPress's sample post stays out of feeds and archives. */
add_action( 'pre_get_posts', function ( $q ) {
	if ( ! is_admin() && $q->is_main_query() && ( $q->is_archive() || $q->is_feed() || $q->is_search() ) ) {
		$q->set( 'post__not_in', tjc_sample_posts() );
	}
} );

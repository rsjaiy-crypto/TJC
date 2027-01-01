<?php
/**
 * Page titles, descriptions, sharing pictures and business details for search
 * engines. Steps aside if an SEO plugin is switched on.
 *
 * @package tjc
 */

defined( 'ABSPATH' ) || exit;

function tjc_seo_plugin() {
	return defined( 'RANK_MATH_VERSION' ) || defined( 'WPSEO_VERSION' ) || defined( 'AIOSEO_VERSION' );
}

function tjc_seo_pages() {
	return [
		'services'           => [ 'Travel planning, hotels, flights and groups', 'Tailored itineraries, hotel bookings with perks, flights, private groups and corporate travel, all planned by one travel advisor.' ],
		'destinations'       => [ 'Morocco, Peru, Bali and Seville trips', 'Tailored trips to Morocco, Peru, Bali and Seville from a travel advisor who has spent time in each, with trusted people on the ground.' ],
		'the-enjoyment-club' => [ 'The Enjoyment Club, a personal concierge membership', 'A private concierge membership for busy people. Your travel, your diary and your home looked after by one person, all year round.' ],
		'about'              => [ 'About Steph, travel advisor and concierge', 'Meet Steph, the Nigerian-British travel advisor and concierge from London behind The Jaiye Concierge.' ],
		'client-love'        => [ 'Client love and reviews', 'What clients say about planning trips, business travel and events with Steph at The Jaiye Concierge, in their own words.' ],
		'blog'               => [ 'The Journal', 'Destination advice, hotel notes and ways to get more from your trip.' ],
		'questions'          => [ 'Questions about fees, perks and booking', 'What a travel advisor costs, how hotel perks work, how your booking is protected and what happens if plans change.' ],
		'terms'              => [ 'Terms', 'The terms for travel planning, booking help and membership with The Jaiye Concierge.' ],
		'privacy-policy'     => [ 'Privacy policy', 'How The Jaiye Concierge collects, uses and looks after your information.' ],
		'leave-the-club'     => [ 'Leave The Enjoyment Club', 'End your Enjoyment Club membership online.' ],
	];
}

function tjc_seo_description() {
	if ( is_front_page() ) {
		return 'Steph is a travel advisor and concierge from London. She plans trips, celebrations and corporate travel, with hotel perks you can’t get by booking direct.';
	}
	if ( is_page() ) {
		return tjc_seo_pages()[ get_post_field( 'post_name', get_queried_object_id() ) ][1] ?? '';
	}
	return is_single() ? wp_strip_all_tags( get_the_excerpt() ) : '';
}

add_filter( 'document_title_separator', fn() => '|' );
add_filter( 'document_title_parts', function ( $t ) {
	if ( tjc_seo_plugin() ) {
		return $t;
	}
	unset( $t['tagline'] );
	if ( is_front_page() ) {
		return [ 'title' => 'The Jaiye Concierge', 'tagline' => 'Travel advisor and concierge from London' ];
	}
	if ( is_page() ) {
		$t['title'] = tjc_seo_pages()[ get_post_field( 'post_name', get_queried_object_id() ) ][0] ?? $t['title'];
	}
	$t['site'] = 'The Jaiye Concierge';
	return $t;
} );

add_action( 'wp_head', function () {
	if ( ! has_site_icon() ) {
		echo '<link rel="icon" type="image/png" href="' . esc_url( tjc_asset( 'favicon.png' ) ) . '"><link rel="apple-touch-icon" href="' . esc_url( tjc_asset( 'favicon.png' ) ) . '">' . "\n";
	}
	if ( tjc_seo_plugin() ) {
		return;
	}
	$text  = tjc_seo_description();
	$image = is_single() && has_post_thumbnail() ? get_the_post_thumbnail_url( null, 'large' ) : tjc_asset( 'img/share.jpg' );
	$tags  = [
		[ 'property', 'og:type', is_single() ? 'article' : 'website' ],
		[ 'property', 'og:site_name', 'The Jaiye Concierge' ],
		[ 'property', 'og:locale', 'en_GB' ],
		[ 'property', 'og:title', wp_get_document_title() ],
		[ 'property', 'og:url', is_front_page() ? home_url( '/' ) : ( is_singular() ? get_permalink() : '' ) ],
		[ 'property', 'og:image', $image ],
		[ 'property', 'og:description', $text ],
		[ 'name', 'description', $text ],
		[ 'name', 'twitter:card', 'summary_large_image' ],
	];
	foreach ( $tags as $t ) {
		if ( $t[2] ) {
			printf( '<meta %s="%s" content="%s">' . "\n", esc_attr( $t[0] ), esc_attr( $t[1] ), esc_attr( $t[2] ) );
		}
	}
	if ( is_front_page() ) {
		if ( is_home() ) { // WordPress adds this itself when the homepage is a page.
			echo '<link rel="canonical" href="' . esc_url( home_url( '/' ) ) . '">' . "\n";
		}
		echo '<script type="application/ld+json">' . wp_json_encode( [
			'@context'    => 'https://schema.org',
			'@type'       => 'TravelAgency',
			'name'        => 'The Jaiye Concierge',
			'legalName'   => 'Jaiye International Ltd',
			'url'         => home_url( '/' ),
			'logo'        => tjc_asset( 'img/logo.png' ),
			'image'       => tjc_asset( 'img/share.jpg' ),
			'email'       => tjc_opt( 'email_public' ),
			'description' => tjc_seo_description(),
			'founder'     => [ '@type' => 'Person', 'name' => 'Regina Stephanie Jaiyeola', 'alternateName' => 'Regina Jaiy' ],
			'sameAs'      => [ tjc_link( 'instagram' ) ],
		], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG ) . '</script>' . "\n";
	}
}, 5 );

/** The leaving form is for members, so search engines skip it. */
add_filter( 'wp_robots', function ( $r ) {
	if ( is_page( 'leave-the-club' ) ) {
		$r['noindex'] = true;
	}
	return $r;
} );

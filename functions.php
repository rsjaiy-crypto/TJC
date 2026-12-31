<?php
/**
 * The Jaiye Concierge theme.
 *
 * @package tjc
 */

defined( 'ABSPATH' ) || exit;

require __DIR__ . '/inc/settings.php';
require __DIR__ . '/inc/helpers.php';
require __DIR__ . '/inc/content.php';
require __DIR__ . '/inc/setup.php';
require __DIR__ . '/inc/seo.php';
require __DIR__ . '/inc/forms.php';

add_action( 'after_setup_theme', function () {
	add_theme_support( 'title-tag' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'automatic-feed-links' );
	add_theme_support( 'responsive-embeds' );
	add_theme_support( 'html5', [ 'search-form', 'comment-form', 'comment-list', 'gallery', 'caption', 'style', 'script' ] );
	$GLOBALS['content_width'] = 760;
} );

add_action( 'wp_enqueue_scripts', function () {
	$dir = get_template_directory();
	$uri = get_template_directory_uri();
	wp_enqueue_style( 'tjc', $uri . '/style.css', [], filemtime( $dir . '/style.css' ) );
	wp_enqueue_script( 'tjc', $uri . '/js/site.js', [], filemtime( $dir . '/js/site.js' ), [ 'strategy' => 'defer', 'in_footer' => true ] );
} );

add_action( 'wp_head', function () {
	foreach ( [ 'elsie', 'didact-gothic' ] as $font ) {
		echo '<link rel="preload" href="' . esc_url( tjc_asset( "fonts/$font.woff2" ) ) . '" as="font" type="font/woff2" crossorigin>' . "\n";
	}
	echo '<script>document.documentElement.className="js"</script>' . "\n";
}, 1 );

<?php
/**
 * Page not found.
 *
 * @package tjc
 */

defined( 'ABSPATH' ) || exit;

get_header();
?>

<section class="band band--flip on-sage">
	<div class="band__pic"><?php tjc_img( 'jetty', 'A wooden jetty over turquoise water', '50% 60%' ); ?></div>
	<div class="band__words">
		<div class="stack">
			<h1 class="h1">Wrong turn</h1>
			<p class="lead">That page has moved or never existed. Let’s get you back on track.</p>
			<div class="with-link"><a class="btn" href="<?php tjc_url( 'home' ); ?>">Go to the homepage</a><a class="text-link" href="<?php tjc_url( 'destinations' ); ?>">See the destinations</a></div>
		</div>
	</div>
</section>

<?php get_footer(); ?>

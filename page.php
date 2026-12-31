<?php
/**
 * Any page without its own design.
 *
 * @package tjc
 */

defined( 'ABSPATH' ) || exit;

get_header();
while ( have_posts() ) :
	the_post();
	?>
	<section class="sec sec--top on-sage"><h1 class="h1"><?php the_title(); ?></h1></section>
	<section class="sec on-cream"><div class="narrow prose"><?php the_content(); ?></div></section>
	<?php
endwhile;
get_footer();

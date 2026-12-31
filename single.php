<?php
/**
 * One blog post.
 *
 * @package tjc
 */

defined( 'ABSPATH' ) || exit;

get_header();
while ( have_posts() ) :
	the_post();
	?>
	<article>
		<header class="sec sec--top on-sage post-head">
			<h1 class="h1 h1--post"><?php the_title(); ?></h1>
			<p>By Steph, <time datetime="<?php echo esc_attr( get_the_date( 'c' ) ); ?>"><?php echo esc_html( get_the_date( 'j F Y' ) ); ?></time></p>
		</header>
		<?php if ( has_post_thumbnail() ) : ?>
			<div class="post-pic"><?php the_post_thumbnail( 'full' ); ?></div>
		<?php endif; ?>
		<div class="sec on-cream"><div class="narrow prose"><?php the_content(); ?><?php wp_link_pages(); ?></div></div>
	</article>
	<?php
endwhile;
?>

<section class="sec on-ink">
	<div class="closing">
		<div class="closing__words">
			<h2 class="h2">Want me to plan it?</h2>
			<p>Tell me where you want to go. I’ll handle everything else.</p>
		</div>
		<a class="btn" href="<?php tjc_url( 'trip' ); ?>">Plan my trip</a>
	</div>
</section>

<?php get_footer(); ?>

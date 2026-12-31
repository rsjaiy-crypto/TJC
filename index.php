<?php
/**
 * Lists of posts: categories, dates and search.
 *
 * @package tjc
 */

defined( 'ABSPATH' ) || exit;

get_header();
?>

<section class="sec sec--top on-sage"><h1 class="h1"><?php echo is_search() ? 'Search results' : ( is_archive() ? esc_html( single_term_title( '', false ) ?: get_the_archive_title() ) : 'The Journal' ); ?></h1></section>
<section class="sec on-cream">
	<?php if ( have_posts() ) : ?>
		<div class="post-grid">
			<?php
			while ( have_posts() ) {
				the_post();
				get_template_part( 'parts/post-card' );
			}
			?>
		</div>
		<?php the_posts_pagination( [ 'prev_text' => 'Newer', 'next_text' => 'Older' ] ); ?>
	<?php else : ?>
		<p>There’s nothing here yet.</p>
	<?php endif; ?>
</section>

<?php get_footer(); ?>

<?php
/**
 * The Journal: newest post first and largest, then the rest.
 *
 * @package tjc
 */

defined( 'ABSPATH' ) || exit;

get_header();
$now   = max( 1, (int) get_query_var( 'paged' ), (int) get_query_var( 'page' ) );
$posts = new WP_Query( [ 'post_type' => 'post', 'post_status' => 'publish', 'posts_per_page' => 10, 'paged' => $now, 'post__not_in' => tjc_sample_posts(), 'ignore_sticky_posts' => true ] );
?>

<section class="sec sec--top on-sage">
	<h1 class="h1">The Journal</h1>
	<p class="lead">Destination advice, hotel notes and ways to get more from your trip.</p>
</section>

<?php
if ( ! $posts->have_posts() ) :
	?>
	<section class="sec on-cream"><div class="stack"><h2 class="h2">The first posts are on their way.</h2><p>Until then, tell me where you’d like to go and I’ll answer your questions myself.</p></div></section>
	<?php
else :
	if ( 1 === $now ) :
		$posts->the_post();
		?>
		<section class="band on-forest">
			<div class="band__pic">
				<?php has_post_thumbnail() ? the_post_thumbnail( 'large' ) : tjc_img( 'lane', 'A path between terracotta walls and palm trees', '50% 40%' ); ?>
			</div>
			<div class="band__words">
				<div class="stack">
					<h2 class="h2"><?php the_title(); ?></h2>
					<p><?php echo esc_html( wp_trim_words( get_the_excerpt(), 26 ) ); ?></p>
					<a class="text-link" href="<?php the_permalink(); ?>">Read it<span class="sr">: <?php the_title(); ?></span></a>
				</div>
			</div>
		</section>
		<?php
	endif;
	if ( $posts->have_posts() ) :
		?>
		<section class="sec on-cream">
			<div class="post-grid">
				<?php
				while ( $posts->have_posts() ) {
					$posts->the_post();
					get_template_part( 'parts/post-card' );
				}
				?>
			</div>
			<?php echo wp_kses_post( '<div class="pages">' . paginate_links( [ 'total' => $posts->max_num_pages, 'current' => $now, 'prev_text' => 'Newer', 'next_text' => 'Older' ] ) . '</div>' ); ?>
		</section>
		<?php
	endif;
	wp_reset_postdata();
endif;
?>

<section class="sec on-ink">
	<div class="closing">
		<div class="closing__words">
			<h2 class="h2">Rather just ask me?</h2>
			<p>If you’ve got a trip in mind, send me the details.</p>
		</div>
		<a class="btn" href="<?php tjc_url( 'trip' ); ?>">Plan my trip</a>
	</div>
</section>

<?php get_footer(); ?>

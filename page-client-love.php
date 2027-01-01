<?php
/**
 * Client Love. The reviews are tjc_love() in inc/content.php.
 *
 * @package tjc
 */

defined( 'ABSPATH' ) || exit;

get_header();
$on = [ 'on-sage', 'on-forest', 'on-cream', 'on-ink' ];
?>

<section class="band band--flip on-ink">
	<div class="band__pic">
		<?php tjc_img( 'cook', 'Steph laughing at a cooking class in Bali', '50% 12%', '(min-width: 900px) 50vw, 100vw', true ); ?>
	</div>
	<div class="band__words">
		<div class="stack">
			<h1 class="h1">Client love</h1>
			<p class="lead">I could tell you what it’s like to work with me, but they say it better.</p>
		</div>
	</div>
</section>

<?php foreach ( tjc_love() as $i => $r ) : ?>
	<?php $pic = tjc_has_img( $r['photo'] ); ?>
	<section class="<?php echo esc_attr( ( $pic ? 'band ' . ( $i % 2 ? 'band--flip ' : '' ) : 'sec ' ) . $on[ $i % 4 ] ); ?>">
		<?php if ( $pic ) : ?>
			<div class="band__pic<?php echo empty( $r['pair'] ) ? '' : ' band__pic--pair'; ?>">
				<?php
				tjc_img( $r['photo'], $r['alt'], $r['focus'] );
				if ( ! empty( $r['pair'] ) ) {
					tjc_img( $r['pair'][0], $r['pair'][1], $r['pair'][2] );
				}
				?>
			</div>
			<div class="band__words">
		<?php endif; ?>
		<figure class="quote<?php echo $pic ? '' : ' love'; ?>">
			<blockquote>“<?php echo esc_html( $r['quote'] ); ?>”</blockquote>
			<figcaption><?php echo esc_html( $r['name'] ); ?><br><?php echo esc_html( $r['what'] ); ?></figcaption>
		</figure>
		<?php if ( $pic ) : ?>
			</div>
		<?php endif; ?>
	</section>
<?php endforeach; ?>

<section class="sec on-sage">
	<div class="closing">
		<div class="closing__words">
			<h2 class="h2">Ready to plan your next trip?</h2>
			<p>Tell me where you want to go. I’ll handle everything else.</p>
			<p>Want to join a group instead? <a href="https://jaiyejourneys.com/client-love/">Read the client love at Jaiye Journeys</a></p>
		</div>
		<a class="btn" href="<?php tjc_url( 'trip' ); ?>">Plan my trip</a>
	</div>
</section>

<?php get_footer(); ?>

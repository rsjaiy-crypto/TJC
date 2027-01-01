<?php
/**
 * Home.
 *
 * @package tjc
 */

defined( 'ABSPATH' ) || exit;

get_header();
$places = [
	[ 'morocco', 'arch', 'Morocco', 'Riads, medinas and the desert', 'A carved and tiled archway opening onto palm trees in Morocco', '45% 45%' ],
	[ 'peru', 'machu-llama', 'Peru', 'Lima, Cusco and Machu Picchu', 'A llama resting above the ruins of Machu Picchu', '30% 75%' ],
	[ 'bali', 'balipool', 'Bali', 'Slow days and island hopping', 'A white parasol and loungers by a pool in Bali', '50% 50%' ],
	[ 'seville', 'plaza', 'Seville', 'Southern Spain at its best', 'Plaza de España in Seville, seen through its arches', '52% 45%' ],
];
$clips = tjc_clips();
?>

<section class="band band--flip on-sage hero">
	<div class="band__pic">
		<video class="js-film" muted loop playsinline preload="metadata" poster="<?php echo esc_url( tjc_asset( 'video/travels.webp' ) ); ?>" src="<?php echo esc_url( tjc_asset( 'video/travels.mp4' ) ); ?>" data-clips="<?php echo esc_attr( wp_json_encode( $clips ) ); ?>" aria-label="Short clips from Steph’s travels: dancing on a temple terrace, a jetty over turquoise water, a lake, a boat among limestone islands and a waterfall"></video>
		<button type="button" class="hero__play js-play">Play</button>
		<p class="plate js-where"><?php echo esc_html( $clips[0][1] ); ?></p>
	</div>
	<div class="band__words">
		<div class="stack">
			<h1 class="hero__title">Enjoy life<span class="dot">.</span></h1>
			<p class="hero__script">I’ll plan the travel.</p>
			<p class="lead">I’m Steph, a travel advisor and concierge from London, and a digital nomad. I plan trips, celebrations and corporate travel for clients all over the world, with perks you can’t get by booking direct.</p>
			<div class="with-link">
				<a class="btn" href="<?php tjc_url( 'trip' ); ?>">Plan my trip</a>
				<a class="text-link" href="<?php tjc_url( 'booking' ); ?>">Book a hotel yourself</a>
			</div>
		</div>
	</div>
</section>

<?php get_template_part( 'parts/partners', null, [ 'on' => 'on-cream', 'crest' => true ] ); ?>

<section class="needs on-forest" id="need">
	<div class="needs__head">
		<h2 class="h2">Tell me what you need</h2>
		<div class="chips js-needs" hidden>
			<?php foreach ( tjc_needs() as $i => $n ) : ?>
				<button type="button" aria-pressed="<?php echo 0 === $i ? 'true' : 'false'; ?>" aria-controls="need-<?php echo (int) $i; ?>"><?php echo esc_html( $n[0] ); ?></button>
			<?php endforeach; ?>
		</div>
	</div>
	<div class="needs__panels" aria-live="polite">
		<?php foreach ( tjc_needs() as $i => $n ) : ?>
			<div class="band on-ink<?php echo $i % 2 ? '' : ' band--flip'; ?>" id="need-<?php echo (int) $i; ?>">
				<div class="band__pic"><?php tjc_img( $n[5], $n[6], $n[7] ); ?></div>
				<div class="band__words">
					<div class="stack">
						<h3 class="needs__title"><?php echo esc_html( $n[1] ); ?></h3>
						<p><?php echo esc_html( $n[2] ); ?></p>
						<div class="with-note">
							<a class="btn" href="<?php tjc_url( $n[4] ); ?>"><?php echo esc_html( $n[3] ); ?></a>
							<?php
							if ( 0 === $i ) {
								tjc_note( 'start here' );
							}
							?>
						</div>
					</div>
				</div>
			</div>
		<?php endforeach; ?>
	</div>
</section>

<section class="places on-cream">
	<div class="places__head">
		<h2 class="h2">Where I specialise</h2>
		<p>I plan travel all over the world. These are the four destinations I know best.</p>
	</div>
	<div class="places__row">
		<?php foreach ( $places as $p ) : ?>
			<a href="<?php echo esc_url( tjc_link( 'destinations' ) . '#' . $p[0] ); ?>">
				<?php tjc_img( $p[1], $p[4], $p[5], '(min-width: 1100px) 25vw, (min-width: 560px) 50vw, 100vw' ); ?>
				<span class="places__name"><?php echo esc_html( $p[2] ); ?>
					<?php
					if ( 'peru' === $p[0] ) {
						tjc_note( 'my favourite' );
					}
					?>
				</span>
				<span class="places__line"><?php echo esc_html( $p[3] ); ?></span>
			</a>
		<?php endforeach; ?>
	</div>
</section>

<section class="sec on-sage">
	<div class="stack">
		<h2 class="h2">Some of my people on the ground</h2>
		<p>I work with people I know and have travelled with. They look after you locally, while I look after everything else.</p>
		<div class="people">
			<div><?php tjc_img( 'ait-benhaddou', 'Steph smiling in an orange headscarf next to a friend with curly hair and glasses', '50% 40%' ); ?><?php tjc_plate( 'Aït Benhaddou, Morocco' ); ?></div>
			<div><?php tjc_img( 'maras', 'Steph in a red dress with a friend at the salt pans', '60% 78%' ); ?><?php tjc_plate( 'Maras salt pans, Peru' ); ?></div>
		</div>
	</div>
</section>

<?php get_template_part( 'parts/how-it-works', null, [ 'on' => 'on-forest' ] ); ?>

<section class="sec on-sage">
	<div class="quotes js-quotes">
		<div class="quotes__head">
			<h2 class="h2">“You were born to do this!”</h2>
			<p>Anca B, from my group in Medellín</p>
		</div>
		<div class="quotes__list" aria-live="polite">
			<?php foreach ( tjc_love() as $q ) : ?>
				<figure class="quote">
					<blockquote>“<?php echo esc_html( $q['quote'] ); ?>”</blockquote>
					<figcaption><?php echo esc_html( $q['name'] ); ?><br><?php echo esc_html( $q['what'] ); ?></figcaption>
				</figure>
			<?php endforeach; ?>
		</div>
		<div class="quotes__buttons" hidden>
			<button type="button" class="btn btn--small">Previous</button>
			<button type="button" class="btn btn--small">Next</button>
		</div>
		<p><a class="text-link" href="<?php tjc_url( 'love' ); ?>">See the client love page</a></p>
	</div>
</section>

<section class="band on-ink">
	<div class="band__pic">
		<?php tjc_img( 'lounger', 'A striped sunlounger beside an olive tree and a terracotta wall', '50% 72%' ); ?>
	</div>
	<div class="band__words">
		<div class="stack">
			<h2 class="h2">The Enjoyment Club</h2>
			<p>For people with more going on than hours to run it. Your travel, your diary and your home are looked after by one person who knows you well.</p>
			<a class="btn" href="<?php tjc_url( 'club' ); ?>">See how it works</a>
		</div>
	</div>
</section>

<section class="sec on-cream" id="perks">
	<div class="split">
		<div class="stack">
			<h2 class="h2">Keep the perks</h2>
			<p>You can book hotels through my page and still get the extras where the hotel offers them. Tell me who you are and I’ll take you there.</p>
		</div>
		<div class="card on-sage">
			<?php if ( tjc_form_sent( 'perks' ) ) : ?>
				<div class="stack" role="status">
					<p class="card__big">You’re in.</p>
					<p>My booking page is ready when you are.</p>
					<a class="btn" href="<?php tjc_url( 'booking' ); ?>">Browse hotels</a>
				</div>
			<?php else : ?>
				<form method="post" action="<?php tjc_url( 'home' ); ?>#perks" class="form">
					<?php
					tjc_form_fields( 'perks' );
					tjc_input( 'full_name', 'First name', 'text', 'given-name' );
					tjc_input( 'email', 'Email', 'email', 'email' );
					?>
					<button class="btn" type="submit">Take me to the booking page</button>
					<p class="form__small">You’ll also join my email list for hotel offers and travel ideas. Unsubscribe whenever you like. <a href="<?php tjc_url( 'privacy' ); ?>">Privacy policy</a></p>
				</form>
			<?php endif; ?>
		</div>
	</div>
</section>


<?php get_footer(); ?>

<?php
/**
 * Destinations.
 *
 * @package tjc
 */

defined( 'ABSPATH' ) || exit;

get_header();
?>

<section class="sec sec--top on-sage">
	<h1 class="h1">Where I specialise</h1>
	<p class="lead">Four destinations on four continents, planned from first-hand experience and trusted local contacts. I arrange travel elsewhere too.</p>
</section>

<section class="band band--flip on-cream" id="morocco">
	<div class="band__pic">
		<?php tjc_img( 'ait-benhaddou', 'Steph in an orange headscarf with her Morocco partner, in front of earthen buildings', '50% 45%' ); ?>
	</div>
	<div class="band__words">
		<div class="stack">
			<h2 class="place">Morocco</h2>
			<p>I have trusted people on the ground, and I know Marrakech well enough to plan an amazing trip there myself. You get both: a tailored itinerary and a local team looking after you.</p>
			<dl class="facts">
				<div><dt>Best for</dt><dd>Couples, birthdays and first trips to North Africa</dd></div>
				<div><dt>I arrange</dt><dd>Riads and hotels, private guides, desert camps, the Atlas Mountains</dd></div>
				<div><dt>When</dt><dd>March to May, or September to November</dd></div>
				<div><dt>How long</dt><dd>Four nights for Marrakech, eight or more with the Sahara</dd></div>
			</dl>
			<a class="btn" href="<?php tjc_url( 'trip' ); ?>">Plan a trip to Morocco</a>
		</div>
	</div>
</section>

<section class="band on-ink" id="peru">
	<div class="band__pic">
		<?php tjc_img( 'maras', 'Steph and a local partner at the Maras salt pans in Peru', '60% 74%' ); ?>
	</div>
	<div class="band__words">
		<div class="stack">
			<div class="with-note">
				<h2 class="place">Peru</h2>
				<?php tjc_note( 'my favourite' ); ?>
			</div>
			<p>Peru rewards good planning. Altitude, train times and Machu Picchu tickets all need the right order, so I build the route to let you acclimatise and still see everything you came for. I have a trusted partner on the ground there too.</p>
			<dl class="facts">
				<div><dt>Best for</dt><dd>Food lovers, active travellers and once-in-a-lifetime trips</dd></div>
				<div><dt>I arrange</dt><dd>Lima dining, Cusco and the Sacred Valley, Machu Picchu, Paracas and the desert, the Amazon</dd></div>
				<div><dt>When</dt><dd>May to September, the dry season</dd></div>
				<div><dt>How long</dt><dd>Two weeks, or 16 days with the Amazon</dd></div>
			</dl>
			<a class="btn" href="<?php tjc_url( 'trip' ); ?>">Plan a trip to Peru</a>
		</div>
	</div>
</section>

<section class="band band--flip on-sage" id="bali">
	<div class="band__pic">
		<?php tjc_img( 'cook', 'Steph laughing at a cooking class in Bali', '50% 22%' ); ?>
	</div>
	<div class="band__words">
		<div class="stack">
			<h2 class="place">Bali</h2>
			<p>Where you stay shapes the whole trip, because each part of Bali feels so different. I match the area to the kind of break you want, then add a second island if you have the time.</p>
			<dl class="facts">
				<div><dt>Best for</dt><dd>Honeymoons, wellness breaks and longer escapes</dd></div>
				<div><dt>I arrange</dt><dd>Villas and resorts, private drivers, temples and rice terraces, boats to Komodo</dd></div>
				<div><dt>When</dt><dd>April to October, the dry season</dd></div>
				<div><dt>How long</dt><dd>Ten nights or more</dd></div>
			</dl>
			<a class="btn" href="<?php tjc_url( 'trip' ); ?>">Plan a trip to Bali</a>
		</div>
	</div>
</section>

<section class="band on-forest" id="seville">
	<div class="band__pic">
		<?php tjc_img( 'gate', 'Steph leaning in a wrought iron gateway in Seville', '88% 50%' ); ?>
	</div>
	<div class="band__words">
		<div class="stack">
			<h2 class="place">Seville</h2>
			<p>I lived in Seville for three months, so I know it neighbourhood by neighbourhood. It works beautifully as a long weekend, or as the start of a wider trip through Andalusia.</p>
			<dl class="facts">
				<div><dt>Best for</dt><dd>City breaks, solo travellers and food weekends</dd></div>
				<div><dt>I arrange</dt><dd>Boutique hotels, flamenco, private tours, day trips to Córdoba and Granada</dd></div>
				<div><dt>When</dt><dd>March to May, or October and November</dd></div>
				<div><dt>How long</dt><dd>Three or four nights</dd></div>
			</dl>
			<a class="btn" href="<?php tjc_url( 'trip' ); ?>">Plan a trip to Seville</a>
		</div>
	</div>
</section>

<section class="band band--flip on-cream">
	<div class="band__pic">
		<?php tjc_img( 'marigold', 'A thatched terrace with marigolds looking out to a mountain', '62% 60%' ); ?>
		<?php tjc_plate( 'Tepoztlán, Mexico' ); ?>
	</div>
	<div class="band__words">
		<div class="stack">
			<h2 class="h2">Going somewhere else?</h2>
			<p>I’ve travelled through Colombia, Mexico, Argentina, Japan, Vietnam, Thailand, Turkey and Portugal, and I can call on Fora’s network of advisors and hotels worldwide.</p>
			<a class="btn" href="<?php tjc_url( 'trip' ); ?>">Tell me where</a>
		</div>
	</div>
</section>

<?php get_template_part( 'parts/partners', null, [ 'on' => 'on-white', 'crest' => false ] ); ?>

<?php get_template_part( 'parts/group-trips' ); ?>

<?php get_footer(); ?>

<?php
/**
 * Services.
 *
 * @package tjc
 */

defined( 'ABSPATH' ) || exit;

get_header();
?>

<section class="sec sec--top on-sage">
	<h1 class="h1">Every detail, handled</h1>
	<p class="lead">From one hotel night to a full itinerary, choose the level of help you need. Every booking comes with my Fora perks where the hotel offers them.</p>
</section>

<?php get_template_part( 'parts/partners', null, [ 'on' => 'on-white', 'crest' => false, 'still' => true ] ); ?>

<section class="band band--flip on-cream" id="trips">
	<div class="band__pic">
		<?php tjc_img( 'jetty', 'A wooden jetty over turquoise water', '50% 60%' ); ?>
	</div>
	<div class="band__words">
		<div class="stack">
			<h2 class="h2">The Signature Itinerary</h2>
			<p>A fully planned journey, designed around how you like to travel. Suited to couples, solo travellers, honeymoons and families.</p>
			<ul class="lines">
				<li>Route, hotels, transfers and guides</li>
				<li>Restaurant and experience bookings</li>
				<li>A day-by-day itinerary on your phone</li>
				<li>Support before and during your trip</li>
			</ul>
			<p><strong>Design fees start from £350 ($500)</strong> and depend on your brief.</p>
			<a class="btn" href="<?php tjc_url( 'trip' ); ?>">Plan my trip</a>
		</div>
	</div>
</section>

<section class="band on-ink" id="hotels">
	<div class="band__pic">
		<?php tjc_img( 'lobby', 'Marble and velvet hotel lobby', '50% 70%' ); ?>
	</div>
	<div class="band__words">
		<div class="stack">
			<h2 class="h2">The Hotel Edit</h2>
			<p>A shortlist of stays matched to your style, budget and dates. I book your favourite and speak to the hotel before you arrive.</p>
			<ul class="lines">
				<li>Personal shortlist</li>
				<li>Perks such as breakfast, credit or an upgrade, where offered</li>
				<li>No design fee, because the hotel pays me commission</li>
			</ul>
			<div class="with-note">
				<a class="btn" href="<?php tjc_url( 'hotel' ); ?>">Find me a hotel</a>
				<?php tjc_note( 'no fee' ); ?>
			</div>
		</div>
	</div>
</section>

<section class="band band--flip on-sage" id="flights">
	<div class="band__pic">
		<?php tjc_img( 'lounge', 'A quiet airport lounge', '50% 60%' ); ?>
	</div>
	<div class="band__words">
		<div class="stack">
			<h2 class="h2">The Ticketing Desk</h2>
			<p>Flights, transfers and the logistics in between, found and booked for you. Useful for complicated routes, premium cabins and groups flying from different places.</p>
			<a class="btn" href="<?php tjc_url( 'flights' ); ?>">Sort my flights</a>
		</div>
	</div>
</section>

<section class="band on-forest" id="groups">
	<div class="band__pic">
		<?php tjc_img( 'birthday', 'Champagne being poured next to a birthday cake', '50% 40%' ); ?>
	</div>
	<div class="band__words">
		<div class="stack">
			<h2 class="h2">Private Groups</h2>
			<p>You bring the people, and I handle the rest. Private groups start from ten guests, and every group is quoted individually.</p>
			<ul class="lines">
				<li>Milestone birthdays and anniversaries</li>
				<li>Hen weekends</li>
				<li>Destination weddings and room blocks</li>
				<li>Family reunions</li>
			</ul>
			<a class="btn" href="<?php tjc_url( 'trip' ); ?>">Tell me who’s coming</a>
		</div>
	</div>
</section>

<section class="band band--flip on-cream" id="corporate">
	<div class="band__pic">
		<?php tjc_img( 'candles', 'A long table set with candles and flowers in the evening', '50% 60%' ); ?>
	</div>
	<div class="band__words">
		<div class="stack">
			<h2 class="h2">Corporate Retreats and Events</h2>
			<p>Offsites your team will look forward to, and client events that reflect well on you. Before travel I spent over a decade in media and creative production, so timings and running orders come naturally.</p>
			<ul class="lines">
				<li>Venue and hotel sourcing</li>
				<li>Group travel and rooming lists</li>
				<li>Dinners, activities and local suppliers</li>
			</ul>
			<a class="btn" href="<?php tjc_url( 'trip' ); ?>">Tell me about your event</a>
		</div>
	</div>
</section>

<section class="band on-ink" id="business">
	<div class="band__pic">
		<?php tjc_img( 'car', 'A black chauffeur car on a city street', '50% 80%' ); ?>
	</div>
	<div class="band__words">
		<div class="stack">
			<h2 class="h2">The Business Desk</h2>
			<p>Ongoing travel management for growing teams. One point of contact who knows your travellers, tracks their flights and sorts disruption as it happens.</p>
			<ul class="lines">
				<li>Monthly retainer, scoped to your team</li>
				<li>Three-month minimum</li>
				<li>No new software to learn</li>
			</ul>
			<a class="btn" href="<?php tjc_url( 'trip' ); ?>">Tell me about your team</a>
		</div>
	</div>
</section>

<section class="band band--flip on-sage">
	<div class="band__pic">
		<?php tjc_img( 'fountain', 'A marble fountain in a tiled hotel courtyard', '50% 62%' ); ?>
	</div>
	<div class="band__words">
		<div class="stack">
			<h2 class="h2">The Enjoyment Club</h2>
			<p>Year-round help with your travel and the life around it, for a small number of clients.</p>
			<a class="btn" href="<?php tjc_url( 'club' ); ?>">See the membership</a>
		</div>
	</div>
</section>

<?php get_template_part( 'parts/how-it-works', null, [ 'on' => 'on-cream' ] ); ?>

<section class="sec on-sage">
	<div class="closing">
		<div class="closing__words">
			<h2 class="h2">Not sure which one you need?</h2>
			<p>Tell me what you’re planning and I’ll point you in the right direction.</p>
		</div>
		<a class="btn" href="<?php tjc_url( 'trip' ); ?>">Plan my trip</a>
	</div>
</section>

<?php get_footer(); ?>

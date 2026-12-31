<?php
/**
 * Questions.
 *
 * @package tjc
 */

defined( 'ABSPATH' ) || exit;

get_header();
?>

<section class="sec sec--top on-sage">
	<h1 class="h1">Good questions</h1>
	<p class="lead">What people usually want to know before they get in touch.</p>
</section>

<section class="sec on-cream">
	<div class="narrow narrow--wide faqs">
		<div class="faq">
			<h2 class="h2 h2--m">Working with me</h2>
			<details>
				<summary>How does it work?</summary>
				<div class="answer">
					<p>Tell me where you want to go and what matters most. I design the options, you pick your favourite, and I book it.</p>
				</div>
			</details>
			<details>
				<summary>How far in advance should I get in touch?</summary>
				<div class="answer">
					<p>For groups and weddings, six to twelve months gives us the best shot at the right property and rate. Solo and couples travel is more forgiving, and I can move fast if your timeline is tight.</p>
				</div>
			</details>
			<details>
				<summary>Are you always on UK time?</summary>
				<div class="answer">
					<p>No. I’m from London, but I’m a digital nomad, so I could be in any time zone. When we need to talk, we’ll find a time that suits us both.</p>
				</div>
			</details>
			<details>
				<summary>Do I need to know exactly where I want to go?</summary>
				<div class="answer">
					<p>Not at all. Some clients arrive with a destination already picked. Others just know how they want to feel when they land. Either is a good place to start.</p>
				</div>
			</details>
		</div>
		<div class="faq">
			<h2 class="h2 h2--m">Fees and payment</h2>
			<details>
				<summary>What does it cost?</summary>
				<div class="answer">
					<p>Design fees for a full trip start from £350 ($500) and depend on your brief. That includes three rounds of changes. I’ll confirm the exact fee before I start. There’s no design fee if you only need a hotel.</p>
				</div>
			</details>
			<details>
				<summary>Is it more expensive than booking direct?</summary>
				<div class="answer">
					<p>For hotels, not usually. The hotel pays me commission, and many add extras for my clients. I’ll always tell you what’s included before you book.</p>
				</div>
			</details>
			<details>
				<summary>Will I definitely get the perks?</summary>
				<div class="answer">
					<p>They depend on the hotel, the rate and availability. I’ll tell you what’s confirmed, and upgrades are never a promise.</p>
				</div>
			</details>
			<details>
				<summary>What if I need to cancel?</summary>
				<div class="answer">
					<p>Each hotel, airline and supplier has its own rules, and I’ll share them before you confirm. Tell me as early as you can and I’ll deal with them for you.</p>
				</div>
			</details>
		</div>
		<div class="faq">
			<h2 class="h2 h2--m">Groups and companies</h2>
			<details>
				<summary>What’s the minimum for a private group?</summary>
				<div class="answer">
					<p>Ten guests.</p>
				</div>
			</details>
			<details>
				<summary>How do group payments work?</summary>
				<div class="answer">
					<p>It depends on the trip and the suppliers. I’ll explain the options in your proposal, so you know who pays what and when.</p>
				</div>
			</details>
			<details>
				<summary>Do you look after company travel?</summary>
				<div class="answer">
					<p>Yes. I plan retreats and events, and run ongoing travel for teams through The Business Desk.</p>
				</div>
			</details>
		</div>
		<div class="faq">
			<h2 class="h2 h2--m">Before you travel</h2>
			<details>
				<summary>Do you handle flights?</summary>
				<div class="answer">
					<p>Yes, through The Ticketing Desk.</p>
				</div>
			</details>
			<details>
				<summary>Is my booking protected?</summary>
				<div class="answer">
					<p>It depends on what you book. For UK residents, packages with flights sold by Fora Travel, Inc. are protected under Fora’s ATOL 12730, and you’ll get an ATOL Certificate. Packages sold by Fora without flights are protected through its ABTA membership, P8899/Y6886. Packages from another company are protected by that company. A hotel or other service booked by itself isn’t covered by Fora’s protection. I’ll tell you what applies to yours before you pay.</p>
				</div>
			</details>
			<details>
				<summary>Do I need travel insurance?</summary>
				<div class="answer">
					<p>Yes. Please arrange it as soon as you book, so you’re covered from day one.</p>
				</div>
			</details>
			<details>
				<summary>What if something goes wrong while I’m away?</summary>
				<div class="answer">
					<p>Contact me. I’ll work with the hotel, airline or local team to sort it out.</p>
				</div>
			</details>
			<details>
				<summary>Can I travel with you?</summary>
				<div class="answer">
					<p>You can, on my group trips and reading retreats at Jaiye Journeys.</p>
				</div>
			</details>
		</div>
	</div>
</section>

<section class="sec on-ink" id="contact">
	<div class="closing">
		<div class="closing__words">
			<h2 class="h2">Didn’t find your answer?</h2>
			<p>Send me a note and I’ll get back to you.</p>
		</div>
		<div class="with-link">
			<a class="btn" href="<?php tjc_url( 'whatsapp' ); ?>">WhatsApp me</a>
			<a class="btn" href="<?php tjc_url( 'mail' ); ?>">Email me</a>
		</div>
	</div>
</section>

<?php get_footer(); ?>

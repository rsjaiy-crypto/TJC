<?php
/**
 * The Enjoyment Club.
 *
 * @package tjc
 */

defined( 'ABSPATH' ) || exit;

get_header();
?>

<section class="band band--flip on-sage">
	<div class="band__pic">
		<?php tjc_img( 'court', 'Steph in a cream shirt, sitting in a tented hotel courtyard', '60% 82%', '(min-width: 900px) 50vw, 100vw', true ); ?>
	</div>
	<div class="band__words">
		<div class="stack">
			<h1 class="h1 h1--club">The Enjoyment Club</h1>
			<p class="lead">You’ve built a good life. The Club gives you the time to enjoy it. I take care of your travel, your diary and your home, all year round.</p>
			<a class="btn" href="<?php tjc_url( 'join' ); ?>">Ask about joining</a>
		</div>
	</div>
</section>

<section class="sec on-ink">
	<div class="stack areas-head">
		<h2 class="h2">Six areas of life, off your plate</h2>
		<p>Tap the ones you’d like to hand over and I’ll cross them off. You can change them as life changes.</p>
	</div>
	<div class="areas js-areas">
		<?php foreach ( tjc_areas() as $a ) : ?>
			<button type="button" aria-pressed="false" data-area="<?php echo esc_attr( $a[0] ); ?>"><span class="areas__name"><span><?php echo esc_html( $a[0] ); ?></span></span><span class="areas__text"><?php echo esc_html( $a[1] ); ?></span></button>
		<?php endforeach; ?>
	</div>
	<div class="areas-foot">
		<div role="status">
			<p class="areas-foot__big js-tally">What would you hand over first?</p>
			<p class="js-advice">Your choices will point you to a level.</p>
		</div>
		<a class="btn" href="#join">Ask about joining</a>
	</div>
</section>

<section class="sec on-forest">
	<div class="split">
		<div class="stack">
			<h2 class="h2">See everything in one place</h2>
			<p>Members get a private online space. Your trips, your life areas and anything I’m working on are all there, so you can check in, add a request and get on with your day.</p>
			<?php tjc_note( 'app coming soon', false ); ?>
		</div>
		<div class="card on-cream space">
			<p class="space__hello">Good morning, Alex <?php tjc_note( 'just an example', false ); ?></p>
			<p class="space__row"><span>Marrakech, 12 to 16 May</span><span>Booked</span></p>
			<p class="space__row"><span>Boiler service</span><span>Thursday, 10am</span></p>
			<p class="space__row"><span>Dad’s eye test</span><span>Reminder set</span></p>
			<p class="space__row"><span>Passport renewal</span><span>In progress</span></p>
			<p class="space__row"><span>Anniversary dinner</span><span>Three options for you</span></p>
		</div>
	</div>
</section>

<section class="band on-cream">
	<div class="band__pic">
		<?php tjc_img( 'riadpool', 'Palm trees and terracotta arches reflected in a still pool', '50% 60%' ); ?>
	</div>
	<div class="band__words">
		<div class="stack">
			<h2 class="h2">Every member gets</h2>
			<ul class="lines">
				<li>Restaurant tables, tickets, hospitality and private experiences</li>
				<li>Trip planning with Fora perks, and no design fee within your allowance</li>
				<li>Home Base, a shared family planner</li>
				<li>A private online space</li>
				<li>A quarterly check-in call</li>
			</ul>
		</div>
	</div>
</section>

<section class="sec on-sage">
	<div class="stack stack--wide">
		<h2 class="h2">Choose your level</h2>
		<div class="grid grid--3">
			<?php foreach ( tjc_levels() as $l ) : ?>
				<div class="level on-ink"><h3><?php echo esc_html( $l[0] ); ?></h3><p><?php echo esc_html( $l[1] ); ?></p></div>
			<?php endforeach; ?>
		</div>
		<p>Membership is billed quarterly, with a three-month minimum. We’ll have a conversation first, then I’ll suggest a level and give you a price.</p>
	</div>
</section>

<section class="sec on-ink" id="join">
	<div class="split">
		<div class="stack">
			<h2 class="h2">Places are limited</h2>
			<p>I keep the Club small so I can look after everyone properly.</p>
			<p>Tell me a little about you and I’ll be in touch to arrange a conversation. There’s nothing to pay now.</p>
			<p>Already a member? You can <a href="<?php tjc_url( 'leave' ); ?>">leave the Club here</a>.</p>
		</div>
		<div class="card on-sage">
			<?php if ( tjc_form_sent( 'join' ) ) : ?>
				<div class="stack" role="status">
					<p class="card__big">Got it.</p>
					<p>I’ll read this myself and email you to arrange a conversation.</p>
				</div>
			<?php else : ?>
				<form method="post" action="<?php tjc_url( 'join' ); ?>" class="form">
					<?php
					tjc_form_fields( 'join' );
					tjc_input( 'full_name', 'Your name', 'text', 'name' );
					tjc_input( 'email', 'Email', 'email', 'email' );
					tjc_input( 'phone', 'Phone or WhatsApp', 'tel', 'tel', false );
					?>
					<fieldset class="field">
						<legend>What would you like to hand over? <span class="field__opt">(optional)</span></legend>
						<?php foreach ( tjc_areas() as $a ) : ?>
							<label class="tick"><input type="checkbox" name="areas[]" value="<?php echo esc_attr( $a[0] ); ?>"> <?php echo esc_html( $a[0] ); ?></label>
						<?php endforeach; ?>
					</fieldset>
					<div class="field"><label for="f-message">Anything else? <span class="field__opt">(optional)</span></label><textarea id="f-message" name="message" rows="4" maxlength="4000"></textarea></div>
					<button class="btn" type="submit">Ask about joining</button>
					<p class="form__small">I’ll only use this to reply to you. Please don’t include medical details. <a href="<?php tjc_url( 'privacy' ); ?>">Privacy policy</a></p>
				</form>
			<?php endif; ?>
		</div>
	</div>
</section>

<?php get_footer(); ?>

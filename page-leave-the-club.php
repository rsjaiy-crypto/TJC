<?php
/**
 * Leave the Club. Members use this to end their membership online.
 *
 * @package tjc
 */

defined( 'ABSPATH' ) || exit;

get_header();
?>

<section class="sec sec--top on-sage">
	<h1 class="h1">Leave the Club</h1>
	<p class="lead">Fill this in and your request goes straight to me. You’ll get an email to confirm I’ve got it.</p>
</section>

<section class="sec on-cream" id="leave">
	<div class="narrow">
		<?php if ( tjc_form_sent( 'leave' ) ) : ?>
			<div class="stack" role="status">
				<h2 class="h2">I’ve got your request.</h2>
				<p>A confirmation is on its way to your inbox. I’ll email you the date your membership ends. If the confirmation doesn’t arrive within a day, email <a href="<?php tjc_url( 'mail' ); ?>"><?php echo esc_html( tjc_opt( 'email_public' ) ); ?></a>.</p>
			</div>
		<?php else : ?>
			<form method="post" action="<?php tjc_url( 'leave' ); ?>#leave" class="form">
				<?php
				tjc_form_fields( 'leave' );
				tjc_input( 'full_name', 'Your name', 'text', 'name' );
				tjc_input( 'email', 'The email address on your membership', 'email', 'email' );
				?>
				<fieldset class="field">
					<legend>What would you like to do?</legend>
					<label class="tick"><input type="radio" name="when" value="end" checked> Leave at the end of my current period</label>
					<label class="tick"><input type="radio" name="when" value="now"> Cancel now, because I joined in the last 14 days</label>
				</fieldset>
				<div class="field"><label for="f-message">Anything you’d like me to know? <span class="field__opt">(optional)</span></label><textarea id="f-message" name="message" rows="4" maxlength="4000"></textarea></div>
				<button class="btn" type="submit">Send my request</button>
				<p class="form__small">You can email <a href="<?php tjc_url( 'mail' ); ?>"><?php echo esc_html( tjc_opt( 'email_public' ) ); ?></a> instead if you prefer. The <a href="<?php tjc_url( 'terms' ); ?>">terms</a> explain notice periods and your right to cancel.</p>
			</form>
		<?php endif; ?>
	</div>
</section>

<?php get_footer(); ?>

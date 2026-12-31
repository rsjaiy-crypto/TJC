<?php defined( 'ABSPATH' ) || exit; ?>
</main>

<footer class="foot">
	<div class="foot__cols">
		<div class="foot__brand">
			<p class="foot__enjoy">Enjoy<span>.</span></p>
			<p>Travel advisor and concierge. From London, working from all over the world.</p>
			<p class="foot__fora">Powered by <img src="<?php echo esc_url( tjc_asset( 'img/forac.png' ) ); ?>" alt="Fora" width="640" height="196" loading="lazy"></p>
		</div>
		<nav aria-label="Explore">
			<p class="foot__title">Explore</p>
			<?php foreach ( tjc_menu() as $name => $label ) : ?>
				<a href="<?php tjc_url( $name ); ?>"><?php echo esc_html( $label ); ?></a>
			<?php endforeach; ?>
		</nav>
		<nav aria-label="Good to know">
			<p class="foot__title">Good to know</p>
			<a href="<?php tjc_url( 'questions' ); ?>">Questions</a>
			<a href="<?php tjc_url( 'terms' ); ?>">Terms</a>
			<a href="<?php tjc_url( 'privacy' ); ?>">Privacy policy</a>
			<?php if ( tjc_opt( 'analytics' ) ) : ?><button type="button" class="js-cookies">Cookie choices</button><?php endif; ?>
			<a href="<?php tjc_url( 'journeys' ); ?>">Group trips at Jaiye Journeys</a>
		</nav>
		<nav aria-label="Say hello">
			<p class="foot__title">Say hello</p>
			<a href="<?php tjc_url( 'trip' ); ?>">Plan my trip</a>
			<a href="<?php tjc_url( 'mail' ); ?>"><?php echo esc_html( tjc_opt( 'email_public' ) ); ?></a>
			<a href="<?php tjc_url( 'whatsapp' ); ?>">WhatsApp</a>
			<a href="<?php tjc_url( 'instagram' ); ?>">Instagram</a>
		</nav>
	</div>
	<p class="foot__cover">For UK residents, packages with flights sold by Fora Travel, Inc. are protected under Fora’s ATOL 12730. Packages sold by Fora without flights are protected through its ABTA membership, P8899/Y6886. Some bookings, such as hotel only, aren’t covered. I’ll tell you what applies to yours before you pay. <a href="<?php tjc_url( 'forauk' ); ?>">Read Fora’s UK booking conditions</a></p>
	<p class="foot__legal">© <?php echo esc_html( wp_date( 'Y' ) ); ?> Jaiye International Ltd, company number 17084830. Independent affiliate of Fora Travel.</p>
</footer>

<?php if ( tjc_opt( 'analytics' ) ) : ?>
<div class="cookies" id="cookies" role="region" aria-label="Cookie choices" data-ga="<?php echo esc_attr( tjc_opt( 'analytics' ) ); ?>" hidden>
	<p>Can I use cookies to see which pages people visit? The site works either way. <a href="<?php tjc_url( 'privacy' ); ?>">Privacy policy</a></p>
	<div><button type="button" class="btn" data-choice="no">No thanks</button><button type="button" class="btn" data-choice="yes">Yes, that’s fine</button></div>
</div>
<?php endif; ?>
<?php wp_footer(); ?>
</body>
</html>

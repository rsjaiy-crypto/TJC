<?php
/**
 * About Steph.
 *
 * @package tjc
 */

defined( 'ABSPATH' ) || exit;

get_header();
?>

<section class="band band--flip on-sage">
	<div class="band__pic">
		<?php tjc_img( 'boat', 'Steph smiling on a boat above clear turquoise water', '50% 40%', '(min-width: 900px) 50vw, 100vw', true ); ?>
	</div>
	<div class="band__words">
		<div class="stack">
			<h1 class="h1">Hey, I’m Steph.</h1>
			<p class="lead">Founder, travel advisor and the person who handles everything so you don’t have to.</p>
			<a class="btn" href="<?php tjc_url( 'trip' ); ?>">Plan my trip</a>
		</div>
	</div>
</section>

<section class="sec on-cream">
	<div class="about-intro">
		<p class="about-intro__big">Jaiye means enjoy life<span class="dot">.</span></p>
		<p class="lead">I am Regina Stephanie Jaiyeola, known professionally as Regina Jaiy and personally as Steph. I’m a Nigerian-British creative, traveller and the founder of The Jaiye Concierge. I built this for people who love to travel but hate the logistics. People like me.</p>
	</div>
</section>

<section class="band on-ink">
	<div class="band__pic">
		<?php tjc_img( 'story', 'Steph in profile against a bright blue wall', '50% 26%' ); ?>
	</div>
	<div class="band__words">
		<div class="stack">
			<h2 class="h2">My story</h2>
			<p>I have always been a traveller. Growing up in a Nigerian family where movement was part of life, I learned early that travel shifts your perspective, expands your world and reminds you what matters.</p>
			<p>My career took me through over a decade in media and creative production. As Fashion Editor and Creative Director at GUAP Magazine, I directed national campaigns for Nike and Adidas and produced shoots across multiple countries. The flow of a day and the atmosphere of a space are designed, and I learned how to design them.</p>
			<p>From GUAP I moved into media planning at Hearst UK, working across Cosmopolitan, Elle, Harper’s Bazaar, Elle Decoration and Women’s Health. That taught me how budgets work, and how to look after a lot of moving parts at once.</p>
		</div>
	</div>
</section>

<section class="band band--flip on-forest">
	<div class="band__pic">
		<?php tjc_img( 'quad', 'Steph on a quad bike in the desert with both arms in the air', '50% 30%' ); ?>
	</div>
	<div class="band__words">
		<div class="stack">
			<p class="lead">Then came Remote Year: twelve countries, one year, and the most intensive education in group travel I could have asked for. Moving a community of people across the world taught me things no course could.</p>
			<p class="lead">It also confirmed something I’d suspected for a while. I am very good at this, and I genuinely love it.</p>
			<p class="lead">Travel should be a joy from the very first step of planning. I handle the work so you can focus on the enjoyment.</p>
		</div>
	</div>
</section>

<section class="sec on-sage">
	<div class="stack stack--wide">
		<h2 class="h2">The producer behind the journey</h2>
		<div class="grid grid--4 steps">
			<div><h3>Creative direction</h3><p>Every trip is editorially considered. My background as Fashion Editor and Creative Director at GUAP Magazine means the details are never left to chance.</p></div>
			<div><h3>Global logistics</h3><p>I was a Remote Year community leader across 12 countries. Managing the human side of travel is not new to me.</p></div>
			<div><h3>Industry access</h3><p>I’m a certified Fora travel advisor. My clients get VIP perks, supplier partnerships and upgrades that aren’t available when booking direct.</p></div>
			<div><h3>Cultural fluency</h3><p>Nigerian-British, globally travelled and far more interested in real local experiences than tourist packages.</p></div>
		</div>
	</div>
</section>

<?php get_template_part( 'parts/partners', null, [ 'on' => 'on-cream', 'crest' => false ] ); ?>

<section class="sec on-ink">
	<div class="stack stack--wide">
		<h2 class="h2">A life lived in motion</h2>
		<div class="grid grid--4 numbers js-numbers">
			<div><p class="numbers__n" data-to="27">27</p><p>countries visited, and counting</p></div>
			<div><p class="numbers__n" data-to="5">5</p><p>continents where I’ve hosted travellers</p></div>
			<div><p class="numbers__n" data-to="100+">100+</p><p>people looked after, from group trips to flights and concierge</p></div>
			<div><p class="numbers__n" data-to="3">3</p><p>destinations on repeat: Indonesia, Peru and Colombia</p></div>
		</div>
	</div>
</section>

<section class="sec on-sage polaroids">
	<div class="split">
		<div class="stack">
			<h2 class="h2">Every trip leaves a mark</h2>
			<p class="js-only">Swipe the top photo away, or use the buttons to shuffle through.</p>
			<div class="polaroids__buttons js-only"><button type="button" class="btn js-back">Back</button><button type="button" class="btn js-next">Next photo</button></div>
			<p class="sr js-photo" role="status"></p>
		</div>
		<div class="pile js-pile">
			<?php foreach ( tjc_polaroids() as $p ) : ?>
				<figure><?php tjc_img( $p[0], $p[2], $p[3], '400px' ); ?><figcaption><?php echo esc_html( $p[1] ); ?></figcaption></figure>
			<?php endforeach; ?>
		</div>
	</div>
</section>

<section class="sec on-cream">
	<div class="narrow narrow--wide faqs">
		<h2 class="h2">Things you didn’t ask but I’m telling you anyway</h2>
		<div>
			<details open>
				<summary>What are your top three destinations and why?</summary>
				<div class="answer">
					<p>Indonesia for the pace and the beauty. I keep going back and finding new reasons to stay longer. Peru for the food, the altitude, and the fact that nothing prepares you for Cusco. Colombia for the energy, the colour and the coffee. I could talk about all three indefinitely.</p>
				</div>
			</details>
			<details>
				<summary>What is your favourite way to explore a new city?</summary>
				<div class="answer">
					<p>By bike, always. If I can rent one, like I did in Osaka, I’ll cycle. It’s one of the best ways to see a city in all its expanse. I do love to get completely lost, find a café or a park and people-watch too, but cycling is what I come back to every time.</p>
				</div>
			</details>
			<details>
				<summary>What song is always on your travel playlist?</summary>
				<div class="answer">
					<p>Golden by Jill Scott. Without fail. It sets the tone for every arrival.</p>
				</div>
			</details>
			<details>
				<summary>What do you always pack that other people think is unnecessary?</summary>
				<div class="answer">
					<p>A fan and a blanket, which people find funny given the contradiction. I run too hot or too cold and never anything in between. My Kindle comes too, never an actual book.</p>
				</div>
			</details>
			<details>
				<summary>What is your travel non-negotiable?</summary>
				<div class="answer">
					<p>Lounge access. The holiday starts the moment you hit the airport, and I’m always fascinated by how few people use the lounge access they have.</p>
				</div>
			</details>
			<details>
				<summary>What would your dream itinerary look like?</summary>
				<div class="answer">
					<p>Two weeks in Peru, and I’ve done this one myself. Three days in Lima first, for a food walking tour, the markets, ceviche and the chocolate cake at Vekia. It’s still the best I’ve ever had. Mornings at Museo Larco, afternoons at the Choco Museo.</p>
					<p>Then Cusco, with two days to acclimatise. The train to Machu Picchu, a night in Ollantaytambo looking out at the glaciers, and the Sacred Valley for the salt flats and a long lunch.</p>
					<p>Finish on the coast at Huacachina and Paracas, with a picnic in the desert and sandboarding if you’re brave. Add two days if you want the Amazon.</p>
				</div>
			</details>
		</div>
	</div>
</section>

<section class="sec on-sage">
	<div class="quotes">
		<figure class="quote">
			<blockquote>“Steph gave me the feeling that I could truly enjoy my holiday because everything was taken care of. Even when things go awry, Steph made sure the experience was seamless. And besides all that, she was an absolute joy to be around.”</blockquote>
			<figcaption>Anca B, Vancouver, Canada</figcaption>
		</figure>
	</div>
</section>

<section class="sec on-ink">
	<div class="closing">
		<div class="closing__words">
			<h2 class="h2">Ready to plan your next trip?</h2>
			<p>Tell me where you want to go. I’ll handle everything else.</p>
		</div>
		<a class="btn" href="<?php tjc_url( 'trip' ); ?>">Plan my trip</a>
	</div>
</section>

<?php get_footer(); ?>

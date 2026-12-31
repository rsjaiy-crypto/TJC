<?php defined( 'ABSPATH' ) || exit; ?>
<section class="sec <?php echo esc_attr( $args['on'] ); ?>">
	<div class="stack stack--wide">
		<h2 class="h2">How it works</h2>
		<ol class="grid grid--4 steps">
			<?php foreach ( tjc_steps() as $s ) : ?>
				<li><h3><?php echo esc_html( $s[0] ); ?></h3><p><?php echo esc_html( $s[1] ); ?></p></li>
			<?php endforeach; ?>
		</ol>
	</div>
</section>

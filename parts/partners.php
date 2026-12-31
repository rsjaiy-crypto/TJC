<?php
/** Hotel partner logos. The crest version is for the homepage; the still version is one row of the best known names. */
defined( 'ABSPATH' ) || exit;
?>
<section class="partners <?php echo esc_attr( $args['on'] ); ?>" aria-label="Hotel partners">
	<?php if ( $args['crest'] ) : ?>
		<p class="partners__crest"><img src="<?php echo esc_url( tjc_asset( 'img/foracrest.png' ) ); ?>" alt="" width="400" height="474"> Powered by Fora</p>
	<?php else : ?>
		<p class="partners__fora">Powered by <img src="<?php echo esc_url( tjc_asset( 'img/fora.png' ) ); ?>" alt="Fora" width="640" height="196" loading="lazy"></p>
	<?php endif; ?>
	<p class="partners__words">Book through me and you can get extras at some of the best hotels in the world, such as breakfast, hotel credit or an upgrade.</p>
	<?php if ( ! empty( $args['still'] ) ) : ?>
		<div class="partners__row">
			<?php foreach ( tjc_partners() as $p ) : ?>
				<?php if ( in_array( $p[0], tjc_partners_known(), true ) ) : ?>
					<img src="<?php echo esc_url( tjc_asset( "partners/{$p[0]}.png" ) ); ?>" alt="<?php echo esc_attr( $p[1] ); ?>" loading="lazy">
				<?php endif; ?>
			<?php endforeach; ?>
		</div>
	<?php else : ?>
	<div class="roll"><div class="roll__track">
		<?php foreach ( [ false, true ] as $copy ) : ?>
			<?php foreach ( tjc_partners() as $p ) : ?>
				<img src="<?php echo esc_url( tjc_asset( "partners/{$p[0]}.png" ) ); ?>" alt="<?php echo $copy ? '' : esc_attr( $p[1] ); ?>" height="92" loading="lazy"<?php echo $copy ? ' aria-hidden="true"' : ''; ?>>
			<?php endforeach; ?>
		<?php endforeach; ?>
	</div></div>
	<?php endif; ?>
</section>

<?php defined( 'ABSPATH' ) || exit; $cat = get_the_category(); ?>
<article class="post-card">
	<?php if ( has_post_thumbnail() ) : ?>
		<a href="<?php the_permalink(); ?>" tabindex="-1" aria-hidden="true"><?php the_post_thumbnail( 'large', [ 'alt' => '' ] ); ?></a>
	<?php endif; ?>
	<?php if ( $cat && 'uncategorized' !== $cat[0]->slug ) : ?><p class="post-card__cat"><?php echo esc_html( $cat[0]->name ); ?></p><?php endif; ?>
	<h2><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h2>
</article>

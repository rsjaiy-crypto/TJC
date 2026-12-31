<?php defined( 'ABSPATH' ) || exit; ?>
<!doctype html>
<html <?php language_attributes(); ?>>
<head>
<meta charset="<?php bloginfo( 'charset' ); ?>">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="theme-color" content="#081f1c">
<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<a class="skip" href="#main">Skip to the page</a>

<header class="top">
	<div class="top__bar">
		<a class="top__logo" href="<?php tjc_url( 'home' ); ?>"><img src="<?php echo esc_url( tjc_asset( 'img/logo.png' ) ); ?>" alt="The Jaiye Concierge, home" width="640" height="376"></a>
		<nav class="top__menu" aria-label="Main">
			<?php foreach ( tjc_menu() as $name => $label ) : ?>
				<a href="<?php tjc_url( $name ); ?>"<?php echo tjc_is_current( $name ) ? ' aria-current="page"' : ''; ?>><?php echo esc_html( $label ); ?></a>
			<?php endforeach; ?>
			<a class="btn btn--small" href="<?php tjc_url( 'trip' ); ?>">Plan my trip</a>
		</nav>
		<button class="top__toggle" type="button" aria-expanded="false" aria-controls="menu">Menu</button>
	</div>
	<nav class="drawer" id="menu" aria-label="Menu">
		<a href="<?php tjc_url( 'home' ); ?>">Home</a>
		<?php foreach ( tjc_menu() + [ 'questions' => 'Questions' ] as $name => $label ) : ?>
			<a href="<?php tjc_url( $name ); ?>"<?php echo tjc_is_current( $name ) ? ' aria-current="page"' : ''; ?>><?php echo esc_html( $label ); ?></a>
		<?php endforeach; ?>
		<a class="btn" href="<?php tjc_url( 'trip' ); ?>">Plan my trip</a>
	</nav>
</header>

<main id="main">

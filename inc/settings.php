<?php
/**
 * Settings > Concierge site: the links and email details that may change.
 *
 * @package tjc
 */

defined( 'ABSPATH' ) || exit;

function tjc_settings_fields() {
	return [
		'link_trip'       => [ 'Trip form', 'https://secure.foratravel.com/intake/the-jaiye-concierge/u0EhQCy0A5', 'Every "Plan my trip" button.' ],
		'link_hotel'      => [ 'Hotel form', 'https://secure.foratravel.com/intake/the-jaiye-concierge/14NiUywgQ7', 'The "Find me a hotel" buttons.' ],
		'link_flights'    => [ 'Flights form', 'https://tally.so/r/eq6rp0', 'The "Sort my flights" buttons.' ],
		'link_booking'    => [ 'Fora booking page', 'https://trips.foratravel.com/the-jaiye-concierge/book', 'Where people go after the "Keep the perks" form.' ],
		'link_journeys'   => [ 'Jaiye Journeys trips', 'https://jaiyejourneys.com/our-journeys/', 'Not linked anywhere at the moment.' ],
		'link_whatsapp'   => [ 'WhatsApp', 'https://wa.me/message/2CNQM6SDUSMAE1', 'The WhatsApp links in the footer and at the end of Questions.' ],
		'link_instagram'  => [ 'Instagram', 'https://www.instagram.com/thejaiyeconcierge', '' ],
		'link_forauk'     => [ 'Fora UK booking conditions', 'https://www.foratravel.com/legal/uk-terms-of-use', '' ],
		'email_public'    => [ 'Email shown on the site', 'enjoy@thejaiyeconcierge.com', '' ],
		'email_to'        => [ 'Send form messages to', 'enjoy@thejaiyeconcierge.com', 'They are also saved under Messages.' ],
		'klaviyo_company' => [ 'Klaviyo public key', '', 'Six characters. In Klaviyo: Settings > API keys. Leave empty to only save sign-ups here.' ],
		'klaviyo_list'    => [ 'Klaviyo list ID', '', 'In Klaviyo: open the list, then Settings.' ],
		'analytics'       => [ 'Google Analytics ID', '', 'Starts with G-. Visitors are asked first, and nothing loads unless they accept.' ],
	];
}

function tjc_opt( $key ) {
	$saved = get_option( 'tjc_settings', [] );
	if ( isset( $saved[ $key ] ) && '' !== $saved[ $key ] ) {
		return $saved[ $key ];
	}
	return tjc_settings_fields()[ $key ][1] ?? '';
}

add_action( 'admin_init', function () {
	register_setting( 'tjc', 'tjc_settings', [
		'type'              => 'array',
		'sanitize_callback' => function ( $in ) {
			$out = [];
			foreach ( tjc_settings_fields() as $key => $f ) {
				$v = trim( (string) ( $in[ $key ] ?? '' ) );
				if ( 0 === strpos( $key, 'link_' ) ) {
					$v = esc_url_raw( $v, [ 'https', 'http' ] );
				} elseif ( 0 === strpos( $key, 'email_' ) ) {
					$v = sanitize_email( $v );
				} else {
					$v = preg_replace( '/[^A-Za-z0-9-]/', '', $v );
				}
				$out[ $key ] = $v;
			}
			return $out;
		},
	] );
} );

add_action( 'admin_menu', function () {
	add_options_page( 'Concierge site', 'Concierge site', 'manage_options', 'tjc', function () {
		$saved = get_option( 'tjc_settings', [] );
		echo '<div class="wrap"><h1>Concierge site</h1><p>Leave a box empty to use the usual one shown in grey.</p><form method="post" action="options.php">';
		settings_fields( 'tjc' );
		echo '<table class="form-table" role="presentation">';
		foreach ( tjc_settings_fields() as $key => $f ) {
			printf(
				'<tr><th scope="row"><label for="tjc-%1$s">%2$s</label></th><td><input class="regular-text" id="tjc-%1$s" name="tjc_settings[%1$s]" value="%3$s" placeholder="%4$s">%5$s</td></tr>',
				esc_attr( $key ), esc_html( $f[0] ), esc_attr( $saved[ $key ] ?? '' ), esc_attr( $f[1] ),
				$f[2] ? '<p class="description">' . esc_html( $f[2] ) . '</p>' : ''
			);
		}
		echo '</table>';
		submit_button();
		echo '</form></div>';
	} );
} );

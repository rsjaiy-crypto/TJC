<?php
/**
 * The three forms: hotel perks, joining the Club and leaving the Club.
 *
 * Everything is saved under Messages as well as emailed, so nothing is lost if
 * an email goes missing. There is no nonce because pages may be cached; a
 * hidden trap box and a limit per visitor keep bots out instead.
 *
 * @package tjc
 */

defined( 'ABSPATH' ) || exit;

add_action( 'init', function () {
	register_post_type( 'tjc_message', [
		'labels'              => [ 'name' => 'Messages', 'singular_name' => 'Message', 'edit_item' => 'Message', 'not_found' => 'No messages yet.' ],
		'public'              => false,
		'show_ui'             => true,
		'menu_icon'           => 'dashicons-email-alt',
		'menu_position'       => 3,
		'exclude_from_search' => true,
		'supports'            => [ 'title', 'editor' ],
		// Messages hold people's details, so only administrators see them.
		'capabilities'        => array_fill_keys( [ 'edit_post', 'read_post', 'delete_post', 'edit_posts', 'edit_others_posts', 'publish_posts', 'read_private_posts', 'delete_posts', 'delete_others_posts', 'delete_private_posts', 'delete_published_posts', 'edit_private_posts', 'edit_published_posts' ], 'manage_options' ) + [ 'create_posts' => 'do_not_allow' ],
		'map_meta_cap'        => false,
	] );
} );

/** Hidden fields every form needs, and the message when something went wrong. */
function tjc_form_fields( $form ) {
	echo '<input type="hidden" name="tjc_form" value="' . esc_attr( $form ) . '">';
	echo '<div class="trap" aria-hidden="true"><label>Website <input type="text" name="tjc_website" tabindex="-1" autocomplete="off"></label></div>';
	if ( isset( $_GET['unsent'] ) && $form === $_GET['unsent'] ) { // phpcs:ignore WordPress.Security
		echo '<p class="form-error" role="alert">That didn’t send. Check your name and email address and try again, or email <a href="' . esc_url( tjc_link( 'mail' ) ) . '">' . esc_html( tjc_opt( 'email_public' ) ) . '</a>.</p>';
	}
}

function tjc_form_sent( $form ) {
	return isset( $_GET['sent'] ) && $form === $_GET['sent']; // phpcs:ignore WordPress.Security
}

function tjc_input( $name, $label, $type = 'text', $auto = '', $required = true ) {
	printf(
		'<div class="field"><label for="f-%1$s">%2$s%6$s</label><input id="f-%1$s" name="%1$s" type="%3$s" autocomplete="%4$s" maxlength="200"%5$s></div>',
		esc_attr( $name ), esc_html( $label ), esc_attr( $type ), esc_attr( $auto ), $required ? ' required' : '', $required ? '' : ' <span class="field__opt">(optional)</span>'
	);
}

function tjc_save_message( $title, $body ) {
	return wp_insert_post( [ 'post_type' => 'tjc_message', 'post_status' => 'private', 'post_title' => $title, 'post_content' => esc_html( $body ) ] );
}

/** Adds someone to the Klaviyo list. True if Klaviyo took it. */
function tjc_klaviyo( $email, $first ) {
	$company = tjc_opt( 'klaviyo_company' );
	$list    = tjc_opt( 'klaviyo_list' );
	if ( ! $company || ! $list ) {
		return false;
	}
	$res = wp_remote_post( 'https://a.klaviyo.com/client/subscriptions?company_id=' . rawurlencode( $company ), [
		'timeout' => 10,
		'headers' => [ 'Content-Type' => 'application/vnd.api+json', 'Accept' => 'application/vnd.api+json', 'revision' => '2024-10-15' ],
		'body'    => wp_json_encode( [ 'data' => [
			'type'          => 'subscription',
			'attributes'    => [
				'custom_source' => 'The Jaiye Concierge hotel perks form',
				'profile'       => [ 'data' => [ 'type' => 'profile', 'attributes' => [ 'email' => $email, 'first_name' => $first ] ] ],
			],
			'relationships' => [ 'list' => [ 'data' => [ 'type' => 'list', 'id' => $list ] ] ],
		] ] ),
	] );
	return ! is_wp_error( $res ) && wp_remote_retrieve_response_code( $res ) < 300;
}

add_action( 'template_redirect', function () {
	// phpcs:disable WordPress.Security.NonceVerification -- see the note at the top of this file.
	if ( 'POST' !== ( $_SERVER['REQUEST_METHOD'] ?? '' ) || empty( $_POST['tjc_form'] ) ) {
		return;
	}
	$jump = [ 'perks' => '#perks', 'join' => '#join', 'leave' => '#leave' ];
	$form = is_string( $_POST['tjc_form'] ) ? $_POST['tjc_form'] : '';
	if ( ! isset( $jump[ $form ] ) ) {
		return;
	}
	$go = function ( $ok ) use ( $form, $jump ) {
		wp_safe_redirect( add_query_arg( $ok ? 'sent' : 'unsent', $form, remove_query_arg( [ 'sent', 'unsent' ] ) ) . $jump[ $form ], 303 );
		exit;
	};
	$get = function ( $key, $max = 200 ) {
		$v = $_POST[ $key ] ?? '';
		return is_string( $v ) ? trim( mb_substr( sanitize_textarea_field( wp_unslash( $v ) ), 0, $max ) ) : '';
	};

	if ( ! empty( $_POST['tjc_website'] ) ) {
		$go( true ); // A bot. Say thanks and keep nothing.
	}
	$key  = 'tjc_f_' . md5( (string) ( $_SERVER['REMOTE_ADDR'] ?? '' ) . wp_salt() );
	$sent = (int) get_transient( $key );
	$name  = sanitize_text_field( $get( 'full_name', 120 ) );
	$email = sanitize_email( $get( 'email' ) );
	if ( $sent >= 10 || ! $name || ! is_email( $email ) ) {
		$go( false );
	}
	set_transient( $key, $sent + 1, HOUR_IN_SECONDS );
	$to    = tjc_opt( 'email_to' );
	$reply = [ 'Reply-To: ' . $email ];

	if ( 'perks' === $form ) {
		$listed = tjc_klaviyo( $email, $name );
		$body   = "First name: $name\nEmail: $email\nAgreed to join the email list: yes, " . wp_date( 'j F Y, H:i' ) . "\nAdded to Klaviyo: " . ( $listed ? 'yes' : 'no, add them by hand' );
		$saved  = tjc_save_message( 'Hotel perks: ' . $name, $body );
		$mail   = ! $listed && wp_mail( $to, 'New hotel perks sign-up: ' . $name, $body, $reply );
		$go( $saved || $listed || $mail );
	}

	if ( 'join' === $form ) {
		$areas = array_intersect( wp_list_pluck( tjc_areas(), 0 ), array_map( 'sanitize_text_field', wp_unslash( array_filter( (array) ( $_POST['areas'] ?? [] ), 'is_string' ) ) ) );
		$body  = "Name: $name\nEmail: $email\nPhone or WhatsApp: " . ( $get( 'phone' ) ?: 'not given' ) . "\n\nWould like to hand over:\n" . ( $areas ? '- ' . implode( "\n- ", $areas ) : 'not chosen yet' ) . "\n\nMessage:\n" . ( $get( 'message', 4000 ) ?: 'none' );
		$saved = tjc_save_message( 'Club enquiry: ' . $name, $body );
		$mail  = wp_mail( $to, 'The Enjoyment Club: enquiry from ' . $name, $body, $reply );
		$go( $saved || $mail );
	}

	// Leaving the Club.
	$early = 'now' === $get( 'when' );
	$when  = $early ? 'Cancel now (within 14 days of joining)' : 'Leave at the end of the current period';
	$stamp = wp_date( 'j F Y' ) . ' at ' . wp_date( 'H:i' );
	$body  = "Name: $name\nMembership email: $email\nRequest: $when\nReceived: $stamp\n\nReason:\n" . ( $get( 'message', 4000 ) ?: 'none given' );
	$saved = tjc_save_message( 'Leaving the Club: ' . $name, $body );
	$mail  = wp_mail( $to, 'The Enjoyment Club: ' . $name . ' is leaving', $body, $reply );
	if ( $saved || $mail ) {
		wp_mail( $email, 'We’ve got your request to leave The Enjoyment Club', "Hi $name,\n\nThis confirms we received your request on $stamp.\n\nYour request: $when.\n\nYou don’t need to do anything else. We’ll email you the date your membership ends, and anything we owe you, once we’ve checked your agreement.\n\nIf you didn’t send this, reply to this email.\n\nThe Jaiye Concierge\n" . tjc_opt( 'email_public' ), [ 'Reply-To: ' . $to ] );
	}
	$go( $saved || $mail );
	// phpcs:enable
} );

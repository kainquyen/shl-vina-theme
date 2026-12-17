<?php

function aple_trading_submit_contact( array $input ) {
	$fields = array(
		'name'     => '',
		'email'    => '',
		'language' => '',
		'topic'    => '',
		'message'  => '',
	);
	foreach ( array_keys( $fields ) as $key ) {
		$value = isset( $input[ $key ] ) && is_string( $input[ $key ] ) ? wp_unslash( $input[ $key ] ) : '';
		$fields[ $key ] = match ( $key ) {
			'email'   => trim( $value ),
			'message' => sanitize_textarea_field( $value ),
			default   => sanitize_text_field( $value ),
		};
	}

	$nonce = isset( $input['nonce'] ) && is_string( $input['nonce'] ) ? wp_unslash( $input['nonce'] ) : '';
	if ( ! wp_verify_nonce( $nonce, 'aple_trading_contact' ) ) {
		return array( $fields, 'The form expired. Please submit it again.' );
	}

	// Temporary test inboxes. Replace these two addresses when switching to live delivery.
	$thai_recipient           = 'kaistudynwork@gmail.com';
	$english_korean_recipient = 'kainquyenx@gmail.com';
	$routes = array(
		'th' => array( 'inbox' => $thai_recipient, 'language' => 'Thai', 'contact' => 'Ms. Nini' ),
		'en' => array( 'inbox' => $english_korean_recipient, 'language' => 'English', 'contact' => 'Mr. Park' ),
		'ko' => array( 'inbox' => $english_korean_recipient, 'language' => 'Korean', 'contact' => 'Mr. Park' ),
	);
	$route = $routes[ $fields['language'] ] ?? null;
	$error = match ( true ) {
		'' === $fields['name'] || mb_strlen( $fields['name'] ) > 100 => 'Enter your name in 100 characters or fewer.',
		! is_email( $fields['email'] ) || strlen( $fields['email'] ) > 254 => 'Enter a valid email address.',
		null === $route => 'Choose an inquiry language.',
		'' === $fields['topic'] || mb_strlen( $fields['topic'] ) > 200 => 'Enter a topic in 200 characters or fewer.',
		mb_strlen( $fields['message'] ) < 10 || mb_strlen( $fields['message'] ) > 3000 => 'Enter a message between 10 and 3,000 characters.',
		default => '',
	};
	if ( $error ) {
		return array( $fields, $error );
	}

	if ( ! empty( $input['website'] ) ) {
		return array( $fields, 'The form could not be submitted. Please try again.' );
	}

	ob_start();
	require __DIR__ . '/../template-parts/email/contact.php';
	$body = ob_get_clean();

	$sent = wp_mail(
		$route['inbox'],
		'APLE Trading Thai inquiry: ' . $fields['topic'],
		$body,
		array( 'Content-Type: text/html; charset=UTF-8', 'Reply-To: ' . $fields['email'] )
	);

	return array( $fields, $sent ? '' : 'Your inquiry could not be sent. Please try again or use the email links on this page.' );
}

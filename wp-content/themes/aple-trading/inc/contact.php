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

	$site_info = aple_trading_site_settings();
	$languages = array(
		'th' => 'Thai',
		'en' => 'English',
		'ko' => 'Korean',
	);
	$language = $languages[ $fields['language'] ] ?? null;
	$error = match ( true ) {
		'' === $fields['name'] || mb_strlen( $fields['name'] ) > 100 => 'Enter your name in 100 characters or fewer.',
		! is_email( $fields['email'] ) || strlen( $fields['email'] ) > 254 => 'Enter a valid email address.',
		null === $language => 'Choose an inquiry language.',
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

	$contact = 'th' === $fields['language'] ? 'thai' : 'english_korean';
	$inbox   = $site_info[ $contact . '_inbox' ] ?: $site_info[ $contact . '_email' ];
	if ( ! is_email( $inbox ) ) {
		return array( $fields, 'Your inquiry could not be sent. Please use the contact information on this page.' );
	}
	$company_name = sanitize_text_field( $site_info['company_name'] );

	ob_start();
	require __DIR__ . '/../template-parts/email/contact.php';
	$body = ob_get_clean();

	$sent = wp_mail(
		$inbox,
		$company_name . ' inquiry: ' . $fields['topic'],
		$body,
		array( 'Content-Type: text/html; charset=UTF-8', 'Reply-To: ' . $fields['email'] )
	);

	return array( $fields, $sent ? '' : 'Your inquiry could not be sent. Please try again or use the email links on this page.' );
}

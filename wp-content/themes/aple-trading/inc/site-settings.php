<?php

function aple_trading_site_settings() {
	static $settings;
	if ( null !== $settings ) {
		return $settings;
	}

	$defaults = array(
		'company_name'         => 'APLE Trading Thai CO., Ltd.',
		'logo'                 => 0,
		'footer_tagline'       => 'Materials for production and assembly.',
		'address'              => '846 1 Lasalle Rd, Bang Na Tai, Bang Na, Bangkok 10260, Thailand',
		'phone'                => '+66 96 398 2954',
		'map_url'              => 'https://maps.app.goo.gl/DjYCF94iHpySvWHX6',
		'map_embed_url'        => 'https://www.google.com/maps/embed?origin=mfe&pb=!1m3!3m2!1m1!4s15785684468425739981!3m1!1sen!5m1!1sen',
		'thai_name'            => 'Ms. Nini',
		'thai_email'           => 'nini@dongyangls.com',
		'english_korean_name'  => 'Mr. Park',
		'english_korean_email' => 'tspark@dongyangls.com',
		'thai_inbox'           => 'kaistudynwork@gmail.com',
		'english_korean_inbox' => 'kainquyenx@gmail.com',
	);
	$saved    = function_exists( 'get_fields' ) ? get_fields( 'aple_site_options' ) : false;
	$settings = ( $saved ?: array() ) + $defaults;
	return $settings;
}

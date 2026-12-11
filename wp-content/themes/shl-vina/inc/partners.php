<?php

function shl_vina_partners() {
	$logos = array(
		'Artboard-2.jpg'  => 'Ilsung Ltd.',
		'Artboard-3.jpg'  => 'Hansol',
		'Artboard-4.jpg'  => 'KMW',
		'Artboard-5.jpg'  => 'Ace Antenna',
		'Artboard-6.jpg'  => 'SOLUM',
		'Artboard-7.jpg'  => 'SERVEONE',
		'Artboard-8.jpg'  => 'LG',
		'Artboard-9.jpg'  => 'Boeun',
		'Artboard-10.jpg' => 'Samsung Electronics',
		'Artboard-11.jpg' => 'HAEM',
		'Artboard-12.jpg' => 'JEIL-TECH',
	);

	return array_filter(
		apply_filters( 'shl_vina_partners', $logos ),
		static function ( $name, $file ) {
			return '' !== trim( $name ) && is_file( get_theme_file_path( 'assets/images/partners/' . $file ) );
		},
		ARRAY_FILTER_USE_BOTH
	);
}

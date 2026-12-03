add_action( 'wp_enqueue_scripts', function () {
	wp_enqueue_style( 'mosca-adobe-fonts', 'https://use.typekit.net/isy3efv.css', [], null );
} );

add_filter( 'wp_resource_hints', function ( $urls, $type ) {
	if ( 'preconnect' === $type ) {
		$urls[] = [ 'href' => 'https://use.typekit.net', 'crossorigin' ];
		$urls[] = [ 'href' => 'https://p.typekit.net', 'crossorigin' ];
	}
	return $urls;
}, 10, 2 );
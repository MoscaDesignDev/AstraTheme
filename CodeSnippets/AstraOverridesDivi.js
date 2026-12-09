/**
 * Astra owns header/footer: stop Divi Theme Builder from overriding them.
 * Also the Product Page Body Layout.
 * Divi body layouts are untouched. Remove once Divi Builder is retired.
 */
add_filter( 'et_theme_builder_template_layouts', function ( $layouts ) {
	foreach ( [ 'et_header_layout', 'et_footer_layout' ] as $area ) {
		if ( isset( $layouts[ $area ] ) ) {
			$layouts[ $area ]['override'] = false;
			$layouts[ $area ]['enabled']  = true;
			$layouts[ $area ]['id']       = 0;
		}
    if ( is_product() && isset( $layouts['et_body_layout'] ) ) {
      $layouts['et_body_layout']['override'] = false;
      $layouts['et_body_layout']['enabled']  = true;
      $layouts['et_body_layout']['id']       = 0;
    }
	}
	return $layouts;
} );
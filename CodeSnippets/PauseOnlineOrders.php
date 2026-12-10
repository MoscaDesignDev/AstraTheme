<?php
// DO NOT COPY/PASTE THIS INITIAL PHP DECLARATION ^

/**
 * Plugin Name: Pause Online Orders
 * Description: Temporarily disables purchasing. Remove this file to resume orders.
 */

$paused_msg = 'Online ordering is temporarily paused. Please contact your sales rep to place your order.';

// Scope class for CSS
add_filter( 'body_class', function ( $classes ) {
	$classes[] = 'orders-paused';
	return $classes;
} );

// Product pages: button visible but disabled; re-lock after WC variation events
add_action( 'wp_enqueue_scripts', function () {
	if ( ! is_product() ) return;
	wp_add_inline_script( 'jquery', 'jQuery(function($){
		var lock = function(){ $(".single_add_to_cart_button").prop("disabled", true).attr("aria-disabled", "true"); };
		lock();
    $(".woocommerce-product-details__short-description, .et_pb_wc_description").filter(function(){
      return /freight/i.test($(this).text());
    }).hide().prev(".et_pb_divider").hide();
		$("form.variations_form").on("show_variation hide_variation reset_data", function(){ setTimeout(lock); });
		$(document).on("submit", "form.cart", function(e){ e.preventDefault(); });
	});' );
} );

// Shop/category pages: link to product page instead of AJAX add-to-cart
add_filter( 'woocommerce_loop_add_to_cart_link', function ( $html, $product ) {
	return sprintf( '<a href="%s" class="button">View product</a>', esc_url( $product->get_permalink() ) );
}, 99, 2 );

// Server-side backstops: classic add-to-cart, Store API, checkout
add_filter( 'woocommerce_add_to_cart_validation', function () use ( $paused_msg ) {
	wc_add_notice( $paused_msg, 'error' );
	return false;
}, 99 );

add_action( 'woocommerce_store_api_validate_add_to_cart', function () use ( $paused_msg ) {
	throw new \Automattic\WooCommerce\StoreApi\Exceptions\RouteException( 'orders_paused', $paused_msg, 400 );
} );

add_action( 'woocommerce_check_cart_items', function () use ( $paused_msg ) {
	wc_add_notice( $paused_msg, 'error' );

// Hide short descriptions that mention freight on product pages
add_filter( 'woocommerce_short_description', function ( $desc ) {
	return ( is_product() && stripos( $desc, 'freight' ) !== false ) ? '' : $desc;
}, 99 );

} );

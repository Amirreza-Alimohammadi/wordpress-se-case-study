<?php
/**
 * WordPress Security Hardening Snippet (Live Snippet #9994 on dariushremote.com)
 * Addresses:
 * 1. Disables XML-RPC (mitigates brute-force & pingback DDoS)
 * 2. Removes WordPress & WooCommerce version generator meta tags (anti-fingerprinting)
 * 3. Blocks unauthenticated user enumeration via REST API (/wp-json/wp/v2/users)
 */

// 1. Disable XML-RPC completely
add_filter( 'xmlrpc_enabled', '__return_false' );
remove_action( 'wp_head', 'rsd_link' );
add_filter( 'wp_headers', function ( $headers ) {
    unset( $headers['X-Pingback'] );
    return $headers;
} );

// 2. Remove version disclosure meta tags
remove_action( 'wp_head', 'wp_generator' );
add_filter( 'the_generator', '__return_empty_string' );

// 3. Restrict REST API user endpoint to authenticated administrators
add_filter( 'rest_endpoints', function ( $endpoints ) {
    if ( ! current_user_can( 'list_users' ) ) {
        unset( $endpoints['/wp/v2/users'] );
        unset( $endpoints['/wp/v2/users/(?P<id>[\d]+)'] );
    }
    return $endpoints;
} );

<?php
/**
 * Dariush Remote - Automatic noindex for Empty Product Brand Archives
 * Architecture: Event-Driven Yoast SEO Filter Hook (Snippet #9915)
 *
 * Purpose:
 * - Among 71 imported car brands in `product_brand`, prevents empty brand archive
 *   pages (0 published products) from being indexed by Google (Thin Content protection).
 * - Automatically switches to indexable as soon as a product is assigned to that brand.
 */

add_filter( 'wpseo_robots', function ( $robots ) {
    if ( is_tax( 'product_brand' ) ) {
        $term = get_queried_object();
        if ( $term && isset( $term->count ) && (int) $term->count === 0 ) {
            return 'noindex, follow';
        }
    }
    return $robots;
} );

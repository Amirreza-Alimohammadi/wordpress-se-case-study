<?php
/**
 * Dariush Remote - Catalog Mode "تماس بگیرید" & Direct Phone Inquiry CTA
 * Architecture: Modular WooCommerce Filter/Action Hooks (Snippet #9813)
 *
 * Behavior:
 * - Replaces empty product prices with styled "تماس بگیرید" label.
 * - Injects a direct tel: call button and business hours on single product pages.
 */

add_filter( 'woocommerce_empty_price_html', function () {
    return '<span class="dr-call-price" style="color:#2D318A;font-weight:700;">تماس بگیرید</span>';
} );

add_filter( 'woocommerce_get_price_html', function ( $price, $product ) {
    if ( '' === $product->get_price() ) {
        return '<span class="dr-call-price" style="color:#2D318A;font-weight:700;">تماس بگیرید</span>';
    }
    return $price;
}, 10, 2 );

add_action( 'woocommerce_single_product_summary', function () {
    global $product;
    if ( ! $product ) {
        return;
    }
    ?>
    <div class="dr-inquiry-box" style="margin:18px 0;">
        <a href="tel:+989124737192" style="background:#2D318A;color:#fff;padding:12px 24px;border-radius:8px;font-weight:700;text-decoration:none;display:inline-flex;align-items:center;gap:8px;">
            تماس برای استعلام قیمت و موجودی: ۰۹۱۲۴۷۳۷۱۹۲
        </a>
        <p style="margin:8px 0 0;font-size:13px;color:#555;">
            پاسخگویی شنبه تا پنج‌شنبه، ساعت ۸ الی ۲۰
        </p>
    </div>
    <?php
}, 31 );

<?php
/**
 * Dariush Remote - Custom AutoPartsStore & LocalBusiness JSON-LD Schema
 * Architecture: Event-Driven WordPress Hook (Observer Pattern) via WPCode
 * Purpose: Structured Entity Identity for Google SEO + AI Engines (GEO / LLMO)
 *
 * Usage in WPCode:
 * - Type: PHP Snippet (Snippet #9814 on dariushremote.com)
 * - Location: Run Everywhere
 * - Note: Omit the opening `<?php` tag when pasting into WPCode.
 */

add_action( 'wp_head', function () {
    if ( ! is_front_page() && ! is_home() ) {
        return;
    }

    $logo_id  = get_theme_mod( 'custom_logo' );
    $logo_url = $logo_id ? wp_get_attachment_image_url( $logo_id, 'full' ) : get_site_icon_url( 512 );

    $schema = array(
        '@context'           => 'https://schema.org',
        '@type'              => array( 'AutoPartsStore', 'LocalBusiness' ),
        '@id'                => 'https://dariushremote.com/#autopartsstore',
        'name'               => 'داریوش ریموت',
        'foundingDate'       => '2004',
        'alternateName'      => array(
            'Dariush Remote',
            'فروشگاه داریوش (عابدیان)',
            'دزدگیر داریوش',
        ),
        'url'                => 'https://dariushremote.com/',
        'hasMap'             => 'https://maps.app.goo.gl/dxifD96Vb1dUi964A',
        'sameAs'             => array(
            'https://nshn.ir/dd_b1w5EYGyCnt',
            'https://balad.ir/p/PgcnycMQXUy0WT',
            'https://instagram.com/Mrremotee',
        ),
        'description'        => 'فروشگاه تخصصی داریوش ریموت (فروشگاه داریوش عابدیان)؛ عرضه‌کننده انواع ریموت خودرو فابریک و بلوتوثی، کاور ریموت، کی‌لس استارتر، ایموبلایزر، کلید خام، دزدگیر، ردیاب GPS، ریموت پارکینگ و قفل‌های امنیتی خودرو برای بیش از ۷۰ برند خودرو با ارسال به سراسر ایران و خدمات حضوری در شاهرود.',
        'telephone'          => '+98-912-473-7192',
        'currenciesAccepted' => 'IRR',
        'priceRange'         => '$$',
        'address'            => array(
            '@type'           => 'PostalAddress',
            'streetAddress'   => 'خیابان ۱۵ خرداد، روبروی اداره هواشناسی',
            'addressLocality' => 'شاهرود',
            'addressRegion'   => 'استان سمنان',
            'addressCountry'  => 'IR',
        ),
        'geo'                => array(
            '@type'     => 'GeoCoordinates',
            'latitude'  => 36.421312,
            'longitude' => 54.956641,
        ),
        'areaServed'         => array(
            array(
                '@type' => 'City',
                'name'  => 'شاهرود',
            ),
            array(
                '@type' => 'Country',
                'name'  => 'ایران',
            ),
        ),
        'openingHoursSpecification' => array(
            array(
                '@type'     => 'OpeningHoursSpecification',
                'dayOfWeek' => array(
                    'Saturday',
                    'Sunday',
                    'Monday',
                    'Tuesday',
                    'Wednesday',
                    'Thursday',
                ),
                'opens'     => '08:00',
                'closes'    => '20:00',
            ),
        ),
        'knowsAbout'         => array(
            'ریموت خودرو',
            'کاور ریموت خودرو',
            'کی‌لس استارتر',
            'ایموبلایزر و کد سوییچ خودرو',
            'کلید خام خودرو',
            'دزدگیر خودرو',
            'ردیاب GPS خودرو',
            'ریموت پارکینگ و کرکره برقی',
            'قفل‌های امنیتی خودرو',
        ),
        'hasOfferCatalog'    => array(
            '@type'           => 'OfferCatalog',
            'name'            => 'محصولات تخصصی داریوش ریموت',
            'itemListElement' => array(
                array( '@type' => 'Offer', 'itemOffered' => array( '@type' => 'Service', 'name' => 'ریموت خودرو فابریک و بلوتوثی' ) ),
                array( '@type' => 'Offer', 'itemOffered' => array( '@type' => 'Service', 'name' => 'کاور ریموت خودرو فلزی، چرمی و سیلیکونی' ) ),
                array( '@type' => 'Offer', 'itemOffered' => array( '@type' => 'Service', 'name' => 'کی‌لس استارتر خودرو' ) ),
                array( '@type' => 'Offer', 'itemOffered' => array( '@type' => 'Service', 'name' => 'ایموبلایزر و چیپ کد سوییچ' ) ),
                array( '@type' => 'Offer', 'itemOffered' => array( '@type' => 'Service', 'name' => 'کلید خام خودرو تیغه‌ای و تاشو' ) ),
                array( '@type' => 'Offer', 'itemOffered' => array( '@type' => 'Service', 'name' => 'دزدگیر و ردیاب GPS خودرو' ) ),
                array( '@type' => 'Offer', 'itemOffered' => array( '@type' => 'Service', 'name' => 'ریموت پارکینگ و کرکره برقی' ) ),
                array( '@type' => 'Offer', 'itemOffered' => array( '@type' => 'Service', 'name' => 'قفل‌های امنیتی خودرو' ) ),
            ),
        ),
    );

    if ( ! empty( $logo_url ) ) {
        $schema['logo']  = $logo_url;
        $schema['image'] = $logo_url;
    }

    echo "
<!-- Dariush Remote AutoPartsStore Schema -->
";
    echo '<script type="application/ld+json">'
        . wp_json_encode( $schema, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_PRETTY_PRINT )
        . "</script>
";
}, 20 );

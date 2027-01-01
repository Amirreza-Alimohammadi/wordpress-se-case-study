<?php
/**
 * Dariush Remote - One-Time 71 Car Brands & Logo Importer
 * Target Taxonomy: WooCommerce Native Brands (`product_brand`)
 * Trigger URL (Admin only): /wp-admin/?dr_import_brands=run
 *
 * Security Notes:
 * - Enforces `manage_options` capability check.
 * - Uses idempotent `get_term_by` before `wp_insert_term` to prevent duplicates.
 * - Escapes all HTML outputs via `esc_html()` and `esc_url()`.
 * - MUST be deactivated/deleted immediately after execution.
 */

add_action( 'admin_init', function () {
    if ( ! isset( $_GET['dr_import_brands'] ) || $_GET['dr_import_brands'] !== 'run' ) {
        return;
    }

    if ( ! current_user_can( 'manage_options' ) ) {
        wp_die( 'دسترسی غیرمجاز است.' );
    }

    $taxonomy = 'product_brand';
    if ( ! taxonomy_exists( $taxonomy ) ) {
        wp_die( 'تاکسونومی برند بومی ووکامرس (product_brand) فعال نیست.' );
    }

    $brands = array(
        // ایرانی و مونتاژی داخلی
        'ikco'          => 'ایران‌خودرو | IKCO',
        'peugeot'       => 'پژو | Peugeot',
        'saipa'         => 'سایپا | SAIPA',
        'pars-khodro'   => 'پارس‌خودرو | Pars Khodro',
        'bahman-motor'  => 'گروه بهمن | Bahman Motor',

        // چینی و مونتاژی
        'mvm'           => 'ام‌وی‌ام | MVM',
        'chery'         => 'چری | Chery',
        'fownix'        => 'فونیکس | Fownix',
        'jac'           => 'جک | JAC',
        'kmc'           => 'کی‌ام‌سی | KMC',
        'haima'         => 'هایما | Haima',
        'fmc'           => 'فردا موتور | FMC',
        'lamari'        => 'لاماری | Lamari',
        'changan'       => 'چانگان | Changan',
        'dongfeng'      => 'دانگ‌فنگ | DongFeng',
        'geely'         => 'جیلی | Geely',
        'brilliance'    => 'برلیانس | Brilliance',
        'lifan'         => 'لیفان | Lifan',
        'besturn'       => 'بسترن | Besturn',
        'haval'         => 'هاوال | Haval',
        'byd'           => 'بی‌وای‌دی | BYD',
        'xtrim'         => 'اکستریم | Xtrim',
        'lucano'        => 'لوکانو | Lucano',
        'jetour'        => 'جتور | Jetour',
        'baic'          => 'بایک | BAIC',
        'zotye'         => 'زوتی | Zotye',
        'swm'           => 'اس‌دبلیوام | SWM',
        'jetta'         => 'جتا | Jetta',
        'gac'           => 'گک | GAC',
        'hongqi'        => 'هونگچی | Hongqi',
        'soueast'       => 'سوئیست | Soueast',
        'hanteng'       => 'هن‌تنگ | Hanteng',
        'coupa'         => 'ریگان / کوپا | Coupa',
        'great-wall'    => 'گریت وال | Great Wall',
        'foton'         => 'فوتون | Foton',
        'amico'         => 'آمیکو | Amico',

        // کره‌ای و ژاپنی
        'hyundai'       => 'هیوندای | Hyundai',
        'kia'           => 'کیا | KIA',
        'ssangyong'     => 'سانگ‌یانگ | SsangYong',
        'toyota'        => 'تویوتا | Toyota',
        'lexus'         => 'لکسوس | Lexus',
        'nissan'        => 'نیسان | Nissan',
        'mazda'         => 'مزدا | Mazda',
        'suzuki'        => 'سوزوکی | Suzuki',
        'mitsubishi'    => 'میتسوبیشی | Mitsubishi',
        'honda'         => 'هوندا | Honda',
        'subaru'        => 'سوبارو | Subaru',
        'infiniti'      => 'اینفینیتی | Infiniti',
        'isuzu'         => 'ایسوزو | Isuzu',
        'daewoo'        => 'دوو | Daewoo',

        // اروپایی، انگلیسی و آمریکایی
        'renault'       => 'رنو | Renault',
        'citroen'       => 'سیتروئن | Citroen',
        'ds'            => 'دی‌اس | DS',
        'bmw'           => 'بی‌ام‌و | BMW',
        'mercedes-benz' => 'مرسدس بنز | Mercedes-Benz',
        'porsche'       => 'پورشه | Porsche',
        'volkswagen'    => 'فولکس‌واگن | Volkswagen',
        'audi'          => 'آئودی | Audi',
        'mg'            => 'ام‌جی | MG',
        'volvo'         => 'ولوو | Volvo',
        'skoda'         => 'اشکودا | Skoda',
        'opel'          => 'اوپل | Opel',
        'fiat'          => 'فیات | Fiat',
        'alfa-romeo'    => 'آلفارومئو | Alfa Romeo',
        'mini'          => 'مینی | MINI',
        'land-rover'    => 'لندرور | Land Rover',
        'maserati'      => 'مازراتی | Maserati',
        'ford'          => 'فورد | Ford',
        'chevrolet'     => 'شورولت | Chevrolet',
        'jeep'          => 'جیپ | Jeep',
        'dodge'         => 'دوج | Dodge',
    );

    global $wpdb;

    // Single bulk query to match uploaded logo files efficiently
    $attachments = $wpdb->get_results(
        "SELECT pm.post_id, pm.meta_value
         FROM {$wpdb->postmeta} pm
         INNER JOIN {$wpdb->posts} p ON p.ID = pm.post_id
         WHERE pm.meta_key = '_wp_attached_file'
           AND p.post_type = 'attachment'
         ORDER BY pm.post_id DESC"
    );

    $find_logo_id = function ( $slug ) use ( $attachments ) {
        $pattern = '/(^|\/)' . preg_quote( $slug, '/' ) . '(-\d+)?\.(png|webp)$/i';
        foreach ( $attachments as $att ) {
            if ( preg_match( $pattern, $att->meta_value ) ) {
                return (int) $att->post_id;
            }
        }
        return 0;
    };

    $created       = 0;
    $updated       = 0;
    $logos_linked  = 0;
    $missing_logos = array();
    $errors        = array();

    foreach ( $brands as $slug => $name ) {
        $existing = get_term_by( 'slug', $slug, $taxonomy );

        if ( $existing && ! is_wp_error( $existing ) ) {
            $term_id = (int) $existing->term_id;
            wp_update_term( $term_id, $taxonomy, array( 'name' => $name ) );
            $updated++;
        } else {
            $res = wp_insert_term( $name, $taxonomy, array( 'slug' => $slug ) );
            if ( is_wp_error( $res ) ) {
                $errors[] = $slug . ': ' . $res->get_error_message();
                continue;
            }
            $term_id = (int) $res['term_id'];
            $created++;
        }

        $logo_id = $find_logo_id( $slug );
        if ( $logo_id > 0 ) {
            update_term_meta( $term_id, 'thumbnail_id', $logo_id );
            update_post_meta( $logo_id, '_wp_attachment_image_alt', 'لوگو برند ' . $name );
            $logos_linked++;
        } else {
            $missing_logos[] = $slug . '.png (' . $name . ')';
        }
    }

    $html  = '<div dir="rtl" style="font-family:tahoma,sans-serif;line-height:1.9;padding:10px;">';
    $html .= '<h2 style="color:#2D318A;">گزارش ورود خودکار برندهای داریوش ریموت</h2>';
    $html .= '<p><strong>برندهای جدید ساخته‌شده:</strong> ' . (int) $created . '</p>';
    $html .= '<p><strong>برندهای موجودِ به‌روزرسانی‌شده:</strong> ' . (int) $updated . '</p>';
    $html .= '<p><strong>لوگوهای متصل‌شده (+ Alt سئو):</strong> ' . (int) $logos_linked . ' از ' . count( $brands ) . '</p>';

    if ( ! empty( $missing_logos ) ) {
        $html .= '<h3 style="color:#b45309;">لوگوهای یافت‌نشده:</h3><ul>';
        foreach ( $missing_logos as $m ) {
            $html .= '<li>' . esc_html( $m ) . '</li>';
        }
        $html .= '</ul>';
    } else {
        $html .= '<p style="color:#15803d;font-weight:bold;">تمام ۷۱ لوگو با موفقیت متصل شدند!</p>';
    }

    if ( ! empty( $errors ) ) {
        $html .= '<h3 style="color:#dc2626;">خطاها:</h3><ul>';
        foreach ( $errors as $e ) {
            $html .= '<li>' . esc_html( $e ) . '</li>';
        }
        $html .= '</ul>';
    }

    $html .= '<hr><p style="color:#dc2626;"><strong>یادآوری امنیتی:</strong> این اسنیپت را فوراً غیرفعال یا حذف کنید.</p>';
    $html .= '<p><a href="' . esc_url( admin_url( 'edit-tags.php?taxonomy=product_brand&post_type=product' ) ) . '">رفتن به صفحه برندها</a></p>';
    $html .= '</div>';

    wp_die( $html, 'گزارش ورود برندها', array( 'response' => 200 ) );
} );

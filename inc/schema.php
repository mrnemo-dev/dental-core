<?php
/**
 * Schema.org JSON-LD
 *
 * Типы по контексту:
 *   - Dentist         — глобально (все страницы)
 *   - WebSite         — глобально (с SearchAction)
 *   - BreadcrumbList  — если крошек больше 1
 *   - Article         — записи блога (с автором-врачом)
 *   - Physician       — страницы врачей
 *   - MedicalProcedure — страницы услуг
 *   - FAQPage         — страница FAQ + услуги с FAQ
 *   - Offer           — страница акций (по одной на каждую акцию)
 *
 * Поля — реальные ключи Carbon Fields этого проекта.
 * Никаких фейковых дефолтов: если поле пустое — блок не выводится.
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

add_action( 'wp_head', 'dental_output_schema', 5 );
function dental_output_schema() {

    // ─── Общие данные клиники ───
    $site_name   = carbon_get_theme_option( 'crb_clinic_name' ) ?: get_bloginfo( 'name' );
    $subtitle    = carbon_get_theme_option( 'crb_clinic_subtitle' );
    $site_url    = home_url( '/' );
    $org_id      = $site_url . '#organization';
    $website_id  = $site_url . '#website';

    $phone       = carbon_get_theme_option( 'crb_clinic_phone' );
    $address_raw = carbon_get_theme_option( 'crb_clinic_address' );
    $email       = carbon_get_theme_option( 'crb_footer_email' );
    $legal_name  = carbon_get_theme_option( 'crb_footer_legal_name' );
    $inn         = carbon_get_theme_option( 'crb_footer_inn' );

    // Логотип — attachment ID → URL
    $logo_id  = carbon_get_theme_option( 'crb_logo' );
    $logo_url = $logo_id ? wp_get_attachment_image_url( $logo_id, 'full' ) : '';

    // Соцсети — только http/https
    $same_as = [];
    $socials = carbon_get_theme_option( 'crb_socials' );
    if ( ! empty( $socials ) && is_array( $socials ) ) {
        foreach ( $socials as $s ) {
            $link = $s['link'] ?? '';
            if ( $link && preg_match( '#^https?://#i', $link ) ) {
                $same_as[] = esc_url_raw( $link );
            }
        }
    }

    // Адрес — разбиваем на locality + street
    $locality = '';
    $street   = '';
    if ( $address_raw ) {
        $parts = array_map( 'trim', explode( ',', $address_raw ) );
        if ( count( $parts ) >= 2 ) {
            $locality = $parts[0];
            $street   = implode( ', ', array_slice( $parts, 1 ) );
        } else {
            $street = $address_raw;
        }
    }

    $schemas = [];

    // ─── 1. Organization / Dentist ───
    $org = [
        '@context' => 'https://schema.org',
        '@type'    => 'Dentist',
        '@id'      => $org_id,
        'name'     => $site_name,
        'url'      => $site_url,
    ];

    if ( $subtitle ) $org['description'] = $subtitle;
    if ( $logo_url ) {
        $org['logo'] = [ '@type' => 'ImageObject', 'url' => $logo_url ];
        $org['image'] = $logo_url;
    }
    if ( $legal_name ) $org['legalName'] = $legal_name;
    if ( $phone ) {
        $org['telephone'] = $phone;
        // tel: URL для «позвонить»
        $org['contactPoint'] = [
            '@type'             => 'ContactPoint',
            'telephone'         => $phone,
            'contactType'       => 'customer service',
            'availableLanguage' => 'Russian',
        ];
    }
    if ( $email ) $org['email'] = $email;
    if ( $inn )   $org['taxID'] = $inn;

    if ( $street || $locality ) {
        $postal = [ '@type' => 'PostalAddress', 'addressCountry' => 'RU' ];
        if ( $locality ) $postal['addressLocality'] = $locality;
        if ( $street )   $postal['streetAddress']   = $street;
        $org['address'] = $postal;
    }
    if ( ! empty( $same_as ) ) {
        $org['sameAs'] = $same_as;
    }

    $schemas[] = $org;

    // ─── 2. WebSite + SearchAction ───
    $schemas[] = [
        '@context'        => 'https://schema.org',
        '@type'           => 'WebSite',
        '@id'             => $website_id,
        'name'            => $site_name,
        'url'             => $site_url,
        'publisher'       => [ '@id' => $org_id ],
        'potentialAction' => [
            '@type'       => 'SearchAction',
            'target'      => $site_url . '?s={search_term_string}',
            'query-input' => 'required name=search_term_string',
        ],
    ];

    // ─── 3. BreadcrumbList ───
    if ( function_exists( 'dental_get_breadcrumbs' ) ) {
        $crumbs = dental_get_breadcrumbs();
        if ( count( $crumbs ) > 1 ) {
            $items = [];
            foreach ( $crumbs as $i => $c ) {
                $item = [
                    '@type'    => 'ListItem',
                    'position' => $i + 1,
                    'name'     => $c['title'],
                ];
                if ( ! empty( $c['url'] ) ) {
                    $item['item'] = $c['url'];
                }
                $items[] = $item;
            }
            $schemas[] = [
                '@context'        => 'https://schema.org',
                '@type'           => 'BreadcrumbList',
                'itemListElement' => $items,
            ];
        }
    }

    // ─── 4. Article — записи блога ───
    if ( is_singular( 'post' ) ) {
        $post_id     = get_queried_object_id();
        $thumb       = get_the_post_thumbnail_url( $post_id, 'full' );
        $description = get_the_excerpt( $post_id );
        if ( ! $description ) {
            $description = wp_trim_words( strip_tags( get_post_field( 'post_content', $post_id ) ), 30 );
        }

        $article = [
            '@context'         => 'https://schema.org',
            '@type'            => 'Article',
            'headline'         => get_the_title( $post_id ),
            'description'      => $description,
            'datePublished'    => get_the_date( 'c', $post_id ),
            'dateModified'     => get_the_modified_date( 'c', $post_id ),
            'mainEntityOfPage' => [
                '@type' => 'WebPage',
                '@id'   => get_permalink( $post_id ),
            ],
            'publisher' => [ '@id' => $org_id ],
            'isAccessibleForFree' => true,
        ];
        if ( $thumb ) $article['image'] = $thumb;

        // Автор — врач или организация
        $author_raw = carbon_get_post_meta( $post_id, 'crb_post_author' );
        $doctor_id  = 0;
        if ( ! empty( $author_raw ) && is_array( $author_raw ) ) {
            foreach ( $author_raw as $item ) {
                if ( ! empty( $item['id'] ) ) {
                    $doctor_id = (int) $item['id'];
                    break;
                }
            }
        }

        if ( $doctor_id ) {
            $doctor_url   = get_permalink( $doctor_id );
            $doctor_photo = get_the_post_thumbnail_url( $doctor_id, 'full' );
            $doctor_pos   = carbon_get_post_meta( $doctor_id, 'crb_doctor_position' );
            if ( ! $doctor_pos ) {
                $d_terms = get_the_terms( $doctor_id, 'doctor_specialty' );
                if ( ! empty( $d_terms ) && ! is_wp_error( $d_terms ) ) {
                    $doctor_pos = $d_terms[0]->name;
                }
            }
            $article['author'] = [
                '@type' => 'Person',
                '@id'   => $doctor_url . '#person',
                'name'  => get_the_title( $doctor_id ),
                'url'   => $doctor_url,
            ];
            if ( $doctor_pos )   $article['author']['jobTitle'] = $doctor_pos;
            if ( $doctor_photo ) $article['author']['image']    = $doctor_photo;
        } else {
            // Нет врача-автора → автор = организация (не "admin")
            $article['author'] = [ '@id' => $org_id ];
        }

        $schemas[] = $article;
    }

    // ─── 5. Physician — врачи ───
    if ( is_singular( 'doctor' ) ) {
        $doc_id   = get_queried_object_id();
        $thumb    = get_the_post_thumbnail_url( $doc_id, 'full' );
        $position = carbon_get_post_meta( $doc_id, 'crb_doctor_position' );
        $exp      = carbon_get_post_meta( $doc_id, 'crb_doctor_experience' );
        $quote    = carbon_get_post_meta( $doc_id, 'crb_doctor_quote' );

        $specialties = [];
        $s_terms     = get_the_terms( $doc_id, 'doctor_specialty' );
        if ( ! empty( $s_terms ) && ! is_wp_error( $s_terms ) ) {
            foreach ( $s_terms as $t ) {
                $specialties[] = $t->name;
            }
        }

        $physician = [
            '@context' => 'https://schema.org',
            '@type'    => 'Physician',
            '@id'      => get_permalink( $doc_id ) . '#physician',
            'name'     => get_the_title( $doc_id ),
            'url'      => get_permalink( $doc_id ),
            'worksFor' => [ '@id' => $org_id ],
        ];
        if ( $thumb )    $physician['image'] = $thumb;
        if ( $position ) $physician['jobTitle'] = $position;
        if ( ! empty( $specialties ) ) {
            $physician['medicalSpecialty'] = $specialties;
        }
        if ( $quote ) {
            $physician['description'] = $quote;
        } elseif ( has_excerpt( $doc_id ) ) {
            $physician['description'] = get_the_excerpt( $doc_id );
        }
        if ( $exp ) {
            $physician['knowsAbout'] = 'Стаж: ' . $exp;
        }

        $schemas[] = $physician;
    }

    // ─── 6. MedicalProcedure — услуги ───
    if ( is_singular( 'service' ) ) {
        $svc_id     = get_queried_object_id();
        $thumb      = get_the_post_thumbnail_url( $svc_id, 'full' );
        $short_desc = carbon_get_post_meta( $svc_id, 'crb_service_short_desc' );
        $price_raw  = carbon_get_post_meta( $svc_id, 'crb_service_price_from' );

        $procedure = [
            '@context' => 'https://schema.org',
            '@type'    => 'MedicalProcedure',
            '@id'      => get_permalink( $svc_id ) . '#procedure',
            'name'     => get_the_title( $svc_id ),
            'url'      => get_permalink( $svc_id ),
            'provider' => [ '@id' => $org_id ],
        ];
        if ( $thumb )      $procedure['image']       = $thumb;
        if ( $short_desc ) $procedure['description'] = $short_desc;

        if ( $price_raw ) {
            $price_num = preg_replace( '/\D/', '', $price_raw );
            if ( $price_num ) {
                $procedure['offers'] = [
                    '@type'         => 'Offer',
                    'price'         => (float) $price_num,
                    'priceCurrency' => 'RUB',
                    'availability'  => 'https://schema.org/InStock',
                    'url'           => get_permalink( $svc_id ),
                    'priceSpecification' => [
                        '@type'         => 'PriceSpecification',
                        'price'         => (float) $price_num,
                        'priceCurrency' => 'RUB',
                        'valueAddedTaxIncluded' => true,
                        'description'   => 'Цена «от»',
                    ],
                ];
            }
        }

        $schemas[] = $procedure;

        // FAQ для услуги
        $svc_faq = carbon_get_post_meta( $svc_id, 'crb_service_faq' );
        if ( ! empty( $svc_faq ) ) {
            $faq_main = [];
            foreach ( $svc_faq as $item ) {
                $q = $item['question'] ?? '';
                $a = $item['answer'] ?? '';
                if ( ! $q || ! $a ) continue;
                $faq_main[] = [
                    '@type'          => 'Question',
                    'name'           => wp_strip_all_tags( $q ),
                    'acceptedAnswer' => [
                        '@type' => 'Answer',
                        'text'  => wp_strip_all_tags( $a ),
                    ],
                ];
            }
            if ( ! empty( $faq_main ) ) {
                $schemas[] = [
                    '@context'   => 'https://schema.org',
                    '@type'      => 'FAQPage',
                    'mainEntity' => $faq_main,
                ];
            }
        }
    }

    // ─── 7. FAQPage — страница FAQ ───
    if ( is_page_template( 'page-faq.php' ) ) {
        $faq_items = carbon_get_post_meta( get_queried_object_id(), 'crb_faq_items' );
        if ( ! empty( $faq_items ) ) {
            $faq_main = [];
            foreach ( $faq_items as $item ) {
                $q = $item['faq_question'] ?? '';
                $a = $item['faq_answer'] ?? '';
                if ( ! $q || ! $a ) continue;
                $faq_main[] = [
                    '@type'          => 'Question',
                    'name'           => wp_strip_all_tags( $q ),
                    'acceptedAnswer' => [
                        '@type' => 'Answer',
                        'text'  => wp_strip_all_tags( $a ),
                    ],
                ];
            }
            if ( ! empty( $faq_main ) ) {
                $schemas[] = [
                    '@context'   => 'https://schema.org',
                    '@type'      => 'FAQPage',
                    'mainEntity' => $faq_main,
                ];
            }
        }
    }

    // ─── 8. Offer — акции ───
    if ( is_page_template( 'page-promotions.php' ) ) {
        $promotions = carbon_get_post_meta( get_queried_object_id(), 'crb_promotions_items' );
        if ( ! empty( $promotions ) ) {
            $today_ts = strtotime( gmdate( 'Y-m-d' ) );
            foreach ( $promotions as $promo ) {
                $p_title = $promo['promo_title'] ?? '';
                if ( ! $p_title ) continue;

                $date_to = $promo['promo_date_to'] ?? '';
                if ( $date_to && strtotime( $date_to ) < $today_ts ) {
                    continue;
                }

                $offer = [
                    '@context'      => 'https://schema.org',
                    '@type'         => 'Offer',
                    'name'          => $p_title,
                    'description'   => $promo['promo_desc'] ?? '',
                    'url'           => $promo['promo_link'] ?: get_permalink(),
                    'priceCurrency' => 'RUB',
                    'price'         => '0',
                    'availability'  => 'https://schema.org/InStock',
                    'seller'        => [ '@id' => $org_id ],
                ];
                if ( ! empty( $promo['promo_discount'] ) ) {
                    $offer['description'] .= ' Скидка: ' . $promo['promo_discount'];
                }
                if ( ! empty( $date_to ) ) {
                    $offer['validThrough'] = date( 'Y-m-d', strtotime( $date_to ) );
                }
                $img_id = $promo['promo_image'] ?? '';
                if ( $img_id ) {
                    $img_url = wp_get_attachment_image_url( $img_id, 'large' );
                    if ( $img_url ) $offer['image'] = $img_url;
                }

                $schemas[] = $offer;
            }
        }
    }

    // ─── 9. Review — отзывы на странице ───
    if ( ! carbon_get_theme_option( 'crb_reviews_disabled' ) ) {
        $review_context = '';
        $review_object  = 0;
        $reviewed_ref   = $org_id; // по умолчанию — клиника

        if ( is_singular( 'doctor' ) ) {
            $review_context = 'doctor';
            $review_object  = get_queried_object_id();
            $reviewed_ref   = get_permalink( $review_object ) . '#physician';
        } elseif ( is_singular( 'service' ) ) {
            $review_context = 'service';
            $review_object  = get_queried_object_id();
            $reviewed_ref   = get_permalink( $review_object ) . '#procedure';
        } elseif ( is_front_page() || is_page_template( 'page-reviews.php' ) ) {
            $review_context = 'home';
        }

        if ( $review_context ) {
            $reviews = dental_get_reviews( $review_context, $review_object, 12 );

            foreach ( $reviews as $review ) {
                $r_name   = $review->post_title;
                $r_text   = carbon_get_post_meta( $review->ID, 'crb_review_text' );
                $r_rating = (int) carbon_get_post_meta( $review->ID, 'crb_review_rating' );
                if ( ! $r_name || ! $r_rating ) continue;

                $schemas[] = [
                    '@context'      => 'https://schema.org',
                    '@type'         => 'Review',
                    'author'        => [ '@type' => 'Person', 'name' => $r_name ],
                    'datePublished' => get_the_date( 'c', $review->ID ),
                    'reviewBody'    => $r_text,
                    'reviewRating'  => [
                        '@type'           => 'Rating',
                        'ratingValue'     => $r_rating,
                        'bestRating'      => 5,
                        'worstRating'     => 1,
                    ],
                    'itemReviewed'  => [ '@id' => $reviewed_ref ],
                ];
            }

            // AggregateRating на клинике — даёт звёзды в сниппете Dentist
            $all_reviews = dental_get_reviews( 'home', 0, -1 );
            if ( ! empty( $all_reviews ) ) {
                $sum = 0;
                $cnt = 0;
                foreach ( $all_reviews as $r ) {
                    $val = (int) carbon_get_post_meta( $r->ID, 'crb_review_rating' );
                    if ( $val >= 1 && $val <= 5 ) {
                        $sum += $val;
                        $cnt++;
                    }
                }
                if ( $cnt ) {
                    $schemas[0]['aggregateRating'] = [
                        '@type'       => 'AggregateRating',
                        'ratingValue' => round( $sum / $cnt, 2 ),
                        'reviewCount' => $cnt,
                        'bestRating'  => 5,
                        'worstRating' => 1,
                    ];
                }
            }
        }
    }

    // ─── Вывод ───
    foreach ( $schemas as $schema ) {
        echo '<script type="application/ld+json">' . "\n";
        echo wp_json_encode( $schema, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES ) . "\n";
        echo '</script>' . "\n";
    }
}
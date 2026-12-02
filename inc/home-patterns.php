<?php
/**
 * Unsynced layouts composed from the editable blocks in the theme patterns.
 */

function webhoda_home_pattern_variant( $section, $layout, $family ) {
    $classes = array( 'webhoda-pattern', 'webhoda-' . $layout, 'is-style-webhoda-' . $family );
    unset( $section['attrs']['anchor'] );
    $section['attrs']['className'] .= ' ' . implode( ' ', $classes );

    $wrapper = new WP_HTML_Tag_Processor( $section['innerContent'][0] );
    $wrapper->next_tag( 'section' );
    $wrapper->remove_attribute( 'id' );
    foreach ( $classes as $class ) {
        $wrapper->add_class( $class );
    }
    $section['innerContent'][0] = $wrapper->get_updated_html();

    return serialize_block( $section );
}

/**
 * Known legacy HTML ornaments are replaced by the shared stylesheet.
 * Leave other HTML blocks alone if editors add them to a source pattern.
 */
function webhoda_pattern_remove_ornaments( $block ) {
    $ornaments = array( 'services-divider', 'service-icon', 'portfolio-divider', 'portfolio-empty-icon', 'why-pattern', 'why-divider' );
    $index = 0;
    $children = array();
    $content  = array();
    foreach ( $block['innerContent'] as $piece ) {
        if ( null !== $piece ) {
            $content[] = $piece;
            continue;
        }
        $child = $block['innerBlocks'][ $index++ ];
        if ( 'core/html' === $child['blockName'] ) {
            $tag = new WP_HTML_Tag_Processor( $child['innerHTML'] );
            if ( $tag->next_tag() && in_array( $tag->get_attribute( 'class' ), $ornaments, true ) ) {
                continue;
            }
        }
        $children[] = webhoda_pattern_remove_ornaments( $child );
        $content[]  = null;
    }
    $block['innerBlocks']  = $children;
    $block['innerContent'] = $content;
    return $block;
}

function webhoda_register_home_patterns() {
    register_block_pattern_category( 'webhoda-sections', array(
        'label' => __( 'بخش‌های وب هُدیٰ', 'agency-theme' ),
    ) );

    $families = array(
        'classic'   => __( 'تذهیب ایرانی', 'agency-theme' ),
        'geometric' => __( 'گره‌چینی و شمسه', 'agency-theme' ),
        'modern'    => __( 'هندسهٔ ایرانی مدرن', 'agency-theme' ),
    );
    foreach ( $families as $name => $label ) {
        register_block_style( 'core/group', array(
            'name'  => 'webhoda-' . $name,
            'label' => $label,
        ) );
    }

    $layouts = array(
        'hero' => array(
            'hero-ivory' => array( __( 'آغاز | تالار و قاب تذهیب', 'agency-theme' ), 'classic' ),
            'hero-split' => array( __( 'آغاز | تالار و متن در دو ستون', 'agency-theme' ), 'modern' ),
        ),
        'services' => array(
            'services-catalogue' => array( __( 'خدمات | کاتالوگ سه‌ستونی', 'agency-theme' ), 'geometric' ),
            'services-index'     => array( __( 'خدمات | فهرست خطی', 'agency-theme' ), 'modern' ),
        ),
        'portfolio' => array(
            'portfolio-gallery' => array( __( 'نمونه‌کار | قاب‌های نمایش', 'agency-theme' ), 'classic' ),
            'portfolio-notice'  => array( __( 'نمونه‌کار | اعلان انتشار', 'agency-theme' ), 'modern' ),
        ),
        'why-webhoda' => array(
            'why-cards'     => array( __( 'چرا وب هُدیٰ | کارت‌های چهارگانه', 'agency-theme' ), 'geometric' ),
            'why-narrative' => array( __( 'چرا وب هُدیٰ | روایت پیوسته', 'agency-theme' ), 'classic' ),
        ),
        'process' => array(
            'process-timeline'   => array( __( 'فرایند | مسیر عمودی', 'agency-theme' ), 'modern' ),
            'process-milestones' => array( __( 'فرایند | ایستگاه‌های افقی', 'agency-theme' ), 'geometric' ),
        ),
        'trust' => array(
            'trust-checklist' => array( __( 'اعتماد | فهرست تعهدها', 'agency-theme' ), 'modern' ),
            'trust-seal'      => array( __( 'اعتماد | قاب تعهدها', 'agency-theme' ), 'classic' ),
        ),
        'cta' => array(
            'cta-centered' => array( __( 'دعوت به همکاری | قاب مرکزی', 'agency-theme' ), 'classic' ),
            'cta-banner'   => array( __( 'دعوت به همکاری | نوار کناری', 'agency-theme' ), 'modern' ),
        ),
    );

    $registry = WP_Block_Patterns_Registry::get_instance();
    foreach ( $layouts as $source => $variants ) {
        $original = $registry->get_registered( 'agency-theme/' . $source );
        if ( empty( $original['content'] ) ) {
            continue;
        }
        $sections = parse_blocks( trim( $original['content'] ) );
        $section  = $sections[0];
        if ( 'core/group' !== $section['blockName'] || 'section' !== ( $section['attrs']['tagName'] ?? '' ) ) {
            continue;
        }

        $section = webhoda_pattern_remove_ornaments( $section );

        foreach ( $variants as $layout => list( $title, $family ) ) {
            $content = webhoda_home_pattern_variant( $section, $layout, $family );
            if ( 'hero' === $source ) {
                // An interior page already has an H1.
                $content = str_replace(
                    array( '"level":1,"className":"hero-title"', '<h1 class="wp-block-heading hero-title">', '</h1>' ),
                    array( '"level":2,"className":"hero-title"', '<h2 class="wp-block-heading hero-title">', '</h2>' ),
                    $content
                );
            }
            register_block_pattern( 'agency-theme/' . $layout, array(
                'title'         => $title,
                'categories'    => array( 'webhoda-sections' ),
                'viewportWidth' => 1000,
                'content'       => $content,
            ) );
        }
    }
}
// WordPress registers the original files during init at priority 10.
add_action( 'init', 'webhoda_register_home_patterns', 20 );

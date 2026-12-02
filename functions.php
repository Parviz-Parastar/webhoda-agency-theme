<?php

function agency_theme_setup() {
    add_theme_support('title-tag');
    add_theme_support('post-thumbnails');
    add_theme_support('html5', array(
        'search-form',
        'comment-form',
        'comment-list',
        'gallery',
        'caption',
        'style',
        'script'
    ));

    register_nav_menus(array(
        'primary' => 'منوی اصلی سایت',
        'footer'  => 'منوی پابرگ (فوتر)',
    ));
}

add_action('after_setup_theme', 'agency_theme_setup');


function agency_theme_setup_extra() {

    // TECH-006: logo manageable from the WP admin via native means
    add_theme_support('custom-logo', array(
        'height'      => 96,
        'width'       => 400,
        'flex-height' => true,
        'flex-width'  => true,
    ));

    // Controlled Gutenberg (TECH-004/TECH-005): approved tokens inside the editor
    add_theme_support('editor-styles');
    add_editor_style('style.css');

    add_theme_support('align-wide');
}

add_action('after_setup_theme', 'agency_theme_setup_extra');


// Dynamic Hero image URL: remains portable across local and production domains.
function agency_theme_hero_image_shortcode() {

    $hero_image = get_template_directory_uri() . '/assets/images/hero/hero-hall.webp';

    /*
     * Intrinsic dimensions (1672x941) reserve layout space and prevent
     * layout shift before the LCP image loads.
     */
    return sprintf(
        '<img class="hero-architecture-image" src="%1$s" width="1672" height="941" alt="" fetchpriority="high" decoding="async">',
        esc_url($hero_image)
    );
}

add_shortcode('webhoda_hero_image', 'agency_theme_hero_image_shortcode');
// Contact form (shortcode [webhoda_contact_form])
require_once get_template_directory() . '/inc/contact-form.php';

// Shared services data (homepage section + services page)
require_once get_template_directory() . '/inc/services-data.php';
require_once get_template_directory() . '/inc/home-patterns.php';


/** Return the current permalink of the dedicated, published Services page. */
function webhoda_get_services_url() {
    $page = get_page_by_path( 'services', OBJECT, array( 'page' ) );

    return $page && 'publish' === $page->post_status ? (string) get_permalink( $page ) : '';
}

/** Normalize legacy service buttons in rendered blocks without changing saved content. */
function webhoda_render_legacy_services_links( $block_content ) {
    if ( ! str_contains( $block_content, '#services' ) ) {
        return $block_content;
    }

    $html = new WP_HTML_Tag_Processor( $block_content );
    if ( ! $html->next_tag( 'P' ) || ! ( $html->has_class( 'hero-button-secondary' ) || $html->has_class( 'cta-button-secondary' ) ) ) {
        return $block_content;
    }

    $services_url = webhoda_get_services_url();
    if ( '' === $services_url ) {
        return $block_content;
    }

    $home_anchor = home_url( '/#services' );
    $legacy_links = array( '#services', '/#services', $home_anchor, wp_make_link_relative( $home_anchor ) );
    while ( $html->next_tag( 'A' ) ) {
        if ( in_array( $html->get_attribute( 'href' ), $legacy_links, true ) ) {
            $html->set_attribute( 'href', $services_url );
        }
    }

    return $html->get_updated_html();
}
add_filter( 'render_block_core/paragraph', 'webhoda_render_legacy_services_links' );


/** Load the same content styles on public pages and in the block editor. */
function webhoda_enqueue_design_styles( $dependency = '' ) {
    $styles = array(
        'webhoda-ornaments'  => 'ornaments.css',
        'webhoda-services'   => 'services.css',
        'webhoda-components' => 'components.css',
        'webhoda-patterns'   => 'patterns.css',
    );

    foreach ( $styles as $handle => $file ) {
        $path = '/assets/css/' . $file;
        wp_enqueue_style(
            $handle,
            get_theme_file_uri( $path ),
            $dependency ? array( $dependency ) : array(),
            (string) filemtime( get_theme_file_path( $path ) )
        );
        $dependency = $handle;
    }
}

function webhoda_section_editor_styles() {
    if ( is_admin() && get_current_screen() && get_current_screen()->is_block_editor() ) {
        webhoda_enqueue_design_styles();
    }
}
add_action( 'enqueue_block_assets', 'webhoda_section_editor_styles' );

function agency_theme_enqueue_styles() {
    wp_enqueue_style(
        'agency-theme-style',
        get_stylesheet_uri(),
        array(),
        (string) filemtime( get_stylesheet_directory() . '/style.css' )
    );

    webhoda_enqueue_design_styles( 'agency-theme-style' );

    $layout = '/assets/css/layout.css';
    wp_enqueue_style(
        'webhoda-layout',
        get_theme_file_uri( $layout ),
        array( 'agency-theme-style', 'webhoda-ornaments' ),
        (string) filemtime( get_theme_file_path( $layout ) )
    );

    $page_styles = is_front_page() ? '/assets/css/home.css' : '';
    if ( is_page_template( 'page-services.php' ) || is_page( 'services' ) ) {
        $page_styles = '/assets/css/services-page.css';
    }

    if ( $page_styles ) {
        wp_enqueue_style(
            'webhoda-page',
            get_theme_file_uri( $page_styles ),
            array( 'webhoda-patterns' ),
            (string) filemtime( get_theme_file_path( $page_styles ) )
        );
    }
}
add_action( 'wp_enqueue_scripts', 'agency_theme_enqueue_styles' );

function webhoda_enqueue_navigation() {
    $script = '/assets/js/home-ui.js';
    wp_enqueue_script(
        'webhoda-home-ui',
        get_theme_file_uri( $script ),
        array(),
        (string) filemtime( get_theme_file_path( $script ) ),
        true
    );
}
add_action( 'wp_enqueue_scripts', 'webhoda_enqueue_navigation' );

/**
 * Render the approved lockup for the dark header and footer.
 *
 * A native Custom Logo upload can override the packaged copy when it matches
 * an approved dark-background variant.
 */
function webhoda_get_brand_logo( $lazy = false ) {
    $base       = '/assets/images/branding/horizontal/webhoda-horizontal-dark-';
    $sizes      = $lazy ? '190px' : 'clamp(131px, 15vw, 179px)';
    $attributes = array(
        'class'    => 'webhoda-brand-logo',
        'alt'      => __( 'وب هُدیٰ | WEBHODA', 'agency-theme' ),
        'decoding' => 'async',
        'loading'  => $lazy ? 'lazy' : 'eager',
        'sizes'    => $sizes,
    );

    $attachment_id = (int) get_theme_mod( 'custom_logo' );
    $formats       = array( 'image/png' => 'png', 'image/webp' => 'webp' );
    $format        = $attachment_id ? ( $formats[ get_post_mime_type( $attachment_id ) ] ?? '' ) : '';
    $upload        = $format ? wp_get_original_image_path( $attachment_id ) : false;

    if ( $upload && is_file( $upload ) && is_readable( $upload ) ) {
        $upload_size = filesize( $upload );
        foreach ( array( 320, 600, 1200 ) as $width ) {
            $approved = get_theme_file_path( $base . $width . '.' . $format );
            if ( is_readable( $approved ) && $upload_size === filesize( $approved )
                && hash_file( 'sha256', $upload ) === hash_file( 'sha256', $approved ) ) {
                $image = wp_get_attachment_image( $attachment_id, 'full', false, $attributes );
                if ( $image ) {
                    return $image;
                }
                break;
            }
        }
    }

    $format = is_readable( get_theme_file_path( $base . '320.webp' ) ) ? 'webp' : 'png';
    $small  = $base . '320.' . $format;
    if ( ! is_readable( get_theme_file_path( $small ) ) ) {
        return '';
    }

    $source = get_theme_file_uri( $small );
    $srcset = $source . ' 320w';
    $large  = $base . '600.' . $format;
    if ( is_readable( get_theme_file_path( $large ) ) ) {
        $srcset .= ', ' . get_theme_file_uri( $large ) . ' 600w';
    }

    return sprintf(
        '<img class="%1$s" src="%2$s" srcset="%3$s" sizes="%4$s" width="320" height="117" alt="%5$s" decoding="async" loading="%6$s">',
        esc_attr( $attributes['class'] ),
        esc_url( $source ),
        esc_attr( $srcset ),
        esc_attr( $attributes['sizes'] ),
        esc_attr( $attributes['alt'] ),
        esc_attr( $attributes['loading'] )
    );
}

/** Provide theme icons through WordPress until a Site Icon is set. */
function webhoda_fallback_site_icon_url( $url, $size ) {
    if ( $url || is_admin() || is_customize_preview() ) {
        return $url;
    }

    $icons = array(
        32  => 'favicon-32x32.png',
        180 => 'apple-touch-icon.png',
        192 => 'site-icon-192.png',
        512 => 'site-icon-512.png',
    );

    return isset( $icons[ $size ] )
        ? get_theme_file_uri( '/assets/images/branding/site-icons/' . $icons[ $size ] )
        : $url;
}
add_filter( 'get_site_icon_url', 'webhoda_fallback_site_icon_url', 10, 2 );

/** Extend the native default tags with the small PNG and multi-size ICO. */
function webhoda_fallback_site_icon_meta_tags( $meta_tags ) {
    if ( is_admin() || is_customize_preview() || get_option( 'site_icon' ) ) {
        return $meta_tags;
    }

    $base = '/assets/images/branding/site-icons/';
    return array_merge(
        array(
            sprintf( '<link rel="icon" type="image/x-icon" href="%s" />', esc_url( get_theme_file_uri( $base . 'favicon.ico' ) ) ),
            sprintf( '<link rel="icon" type="image/png" sizes="16x16" href="%s" />', esc_url( get_theme_file_uri( $base . 'favicon-16x16.png' ) ) ),
        ),
        $meta_tags
    );
}
add_filter( 'site_icon_meta_tags', 'webhoda_fallback_site_icon_meta_tags' );

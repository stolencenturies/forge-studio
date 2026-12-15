<?php
/**
 * FORGE Studio theme functions.
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

/**
 * Theme setup.
 */
function forge_studio_setup() {
    load_theme_textdomain(
        'forge-studio',
        get_template_directory() . '/languages'
    );

    add_theme_support( 'title-tag' );
    add_theme_support( 'post-thumbnails' );
    add_theme_support( 'automatic-feed-links' );
    add_theme_support( 'responsive-embeds' );
    add_theme_support( 'align-wide' );
    add_theme_support( 'editor-styles' );

    add_theme_support(
        'html5',
        array(
            'search-form',
            'comment-form',
            'comment-list',
            'gallery',
            'caption',
            'style',
            'script',
        )
    );

    register_nav_menus(
        array(
            'primary' => __( 'Primary Navigation', 'forge-studio' ),
            'footer'  => __( 'Footer Navigation', 'forge-studio' ),
        )
    );
}
add_action( 'after_setup_theme', 'forge_studio_setup' );

/**
 * Enqueue theme styles and scripts.
 */
function forge_studio_enqueue_assets() {
    $theme_version = wp_get_theme()->get( 'Version' );

    wp_enqueue_style(
        'forge-studio-style',
        get_stylesheet_uri(),
        array(),
        $theme_version
    );

    wp_enqueue_style(
        'forge-studio-main',
        get_theme_file_uri( '/assets/css/main.css' ),
        array( 'forge-studio-style' ),
        $theme_version
    );

    if ( is_front_page() ) {
        wp_enqueue_style(
            'forge-studio-home',
            get_theme_file_uri( '/assets/css/home.css' ),
            array( 'forge-studio-main' ),
            $theme_version
        );
    }

    if ( is_singular( 'forge_project' ) ) {
        wp_enqueue_style(
            'forge-studio-project',
            get_theme_file_uri( '/assets/css/project.css' ),
            array( 'forge-studio-main' ),
            $theme_version
        );
    }

    if ( is_post_type_archive( 'forge_project' ) ) {
        wp_enqueue_style(
            'forge-studio-archive',
            get_theme_file_uri( '/assets/css/archive.css' ),
            array( 'forge-studio-main' ),
            $theme_version
        );
    }

    wp_enqueue_script(
        'forge-studio-main',
        get_theme_file_uri( '/assets/js/main.js' ),
        array(),
        $theme_version,
        true
    );
}
add_action( 'wp_enqueue_scripts', 'forge_studio_enqueue_assets' );

/**
 * Get the canonical URL for the current page.
 */
function forge_studio_get_canonical_url() {
    if ( is_singular() ) {
        $canonical = wp_get_canonical_url();

        if ( $canonical ) {
            return $canonical;
        }
    }

    if ( is_front_page() ) {
        return home_url( '/' );
    }

    if ( is_post_type_archive( 'forge_project' ) ) {
        return get_post_type_archive_link( 'forge_project' );
    }

    if ( is_category() || is_tag() || is_tax() ) {
        $term_link = get_term_link( get_queried_object() );

        return is_wp_error( $term_link ) ? home_url( '/' ) : $term_link;
    }

    if ( is_search() ) {
        return get_search_link();
    }

    if ( is_home() ) {
        return get_permalink( get_option( 'page_for_posts' ) );
    }

    return home_url( '/' );
}

/**
 * Build a useful description for the current page.
 */
function forge_studio_get_seo_description() {
    $description = '';

    if ( is_singular() ) {
        $post = get_queried_object();

        if ( $post instanceof WP_Post ) {
            if ( has_excerpt( $post ) ) {
                $description = get_the_excerpt( $post );
            } else {
                $description = $post->post_content;
            }
        }
    } elseif ( is_post_type_archive( 'forge_project' ) ) {
        $description = 'Explore selected digital products, developer tools, and experiments from FORGE — from idea to working product.';
    } elseif ( is_front_page() ) {
        $description = 'FORGE is a digital product studio focused on turning ideas into useful digital products, tools, and experiences.';
    } else {
        $description = get_bloginfo( 'description' );
    }

    $description = strip_shortcodes( $description );
    $description = wp_strip_all_tags( $description );
    $description = preg_replace( '/\s+/', ' ', $description );
    $description = trim( $description );

    if ( empty( $description ) ) {
        $description = 'FORGE — From idea to working product.';
    }

    return wp_trim_words( $description, 30, '' );
}

/**
 * Remove WordPress canonical output so FORGE can output it consistently.
 */
function forge_studio_remove_default_canonical() {
    remove_action( 'wp_head', 'rel_canonical' );
}
add_action( 'wp', 'forge_studio_remove_default_canonical' );

/**
 * Output SEO metadata and social sharing tags.
 */
function forge_studio_output_seo_metadata() {
    if ( is_404() ) {
        return;
    }

    $title       = wp_get_document_title();
    $description = forge_studio_get_seo_description();
    $canonical   = forge_studio_get_canonical_url();
    $site_name   = get_bloginfo( 'name' );

    if ( is_singular() && has_post_thumbnail() ) {
        $image = get_the_post_thumbnail_url( get_queried_object_id(), 'full' );
    } else {
        $image = '';
    }

    $og_type = is_singular() ? 'article' : 'website';

    if ( $canonical ) {
        printf(
            '<link rel="canonical" href="%s">' . "\n",
            esc_url( $canonical )
        );
    }

    printf(
        '<meta name="description" content="%s">' . "\n",
        esc_attr( $description )
    );

    printf(
        '<meta property="og:type" content="%s">' . "\n",
        esc_attr( $og_type )
    );

    printf(
        '<meta property="og:title" content="%s">' . "\n",
        esc_attr( $title )
    );

    printf(
        '<meta property="og:description" content="%s">' . "\n",
        esc_attr( $description )
    );

    printf(
        '<meta property="og:site_name" content="%s">' . "\n",
        esc_attr( $site_name )
    );

    if ( $canonical ) {
        printf(
            '<meta property="og:url" content="%s">' . "\n",
            esc_url( $canonical )
        );
    }

    if ( $image ) {
        printf(
            '<meta property="og:image" content="%s">' . "\n",
            esc_url( $image )
        );
    }

    printf(
        '<meta name="twitter:card" content="%s">' . "\n",
        esc_attr( $image ? 'summary_large_image' : 'summary' )
    );

    printf(
        '<meta name="twitter:title" content="%s">' . "\n",
        esc_attr( $title )
    );

    printf(
        '<meta name="twitter:description" content="%s">' . "\n",
        esc_attr( $description )
    );

    if ( $image ) {
        printf(
            '<meta name="twitter:image" content="%s">' . "\n",
            esc_url( $image )
        );
    }

    $schema = array(
        '@context' => 'https://schema.org',
        '@graph'   => array(
            array(
                '@type' => 'Organization',
                '@id'   => home_url( '/#organization' ),
                'name'  => 'FORGE',
                'url'   => home_url( '/' ),
            ),
            array(
                '@type'      => 'WebSite',
                '@id'        => home_url( '/#website' ),
                'url'        => home_url( '/' ),
                'name'       => $site_name,
                'publisher'  => array(
                    '@id' => home_url( '/#organization' ),
                ),
                'inLanguage' => get_bloginfo( 'language' ),
            ),
        ),
    );

    echo '<script type="application/ld+json">';
    echo wp_json_encode(
        $schema,
        JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE
    );
    echo '</script>' . "\n";
}
add_action( 'wp_head', 'forge_studio_output_seo_metadata', 1 );
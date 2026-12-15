<?php
/**
 * FORGE Core project taxonomies and archive filtering.
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

/**
 * Register project categories.
 */
function forge_core_register_project_taxonomy() {

    $labels = array(
        'name'              => __( 'Project Categories', 'forge-core' ),
        'singular_name'     => __( 'Project Category', 'forge-core' ),
        'search_items'      => __( 'Search Project Categories', 'forge-core' ),
        'all_items'         => __( 'All Project Categories', 'forge-core' ),
        'parent_item'       => __( 'Parent Project Category', 'forge-core' ),
        'parent_item_colon' => __( 'Parent Project Category:', 'forge-core' ),
        'edit_item'         => __( 'Edit Project Category', 'forge-core' ),
        'update_item'       => __( 'Update Project Category', 'forge-core' ),
        'add_new_item'      => __( 'Add New Project Category', 'forge-core' ),
        'new_item_name'     => __( 'New Project Category Name', 'forge-core' ),
        'menu_name'         => __( 'Categories', 'forge-core' ),
    );

    $args = array(
        'labels'            => $labels,
        'public'            => true,
        'hierarchical'      => true,
        'show_ui'           => true,
        'show_admin_column' => true,
        'show_in_rest'      => true,
        'query_var'         => 'forge_project_category',
        'rewrite'           => array(
            'slug'       => 'work-category',
            'with_front' => false,
        ),
    );

    register_taxonomy(
        'forge_project_category',
        array( 'forge_project' ),
        $args
    );
}

add_action( 'init', 'forge_core_register_project_taxonomy', 20 );

/**
 * Filter the main project archive by category.
 *
 * Example:
 * /work/?forge_category=developer-tools
 */
function forge_core_filter_project_archive( $query ) {

    if (
        is_admin() ||
        ! $query->is_main_query() ||
        ! $query->is_post_type_archive( 'forge_project' )
    ) {
        return;
    }

    if ( empty( $_GET['forge_category'] ) ) {
        return;
    }

    $category_slug = sanitize_title(
        wp_unslash( $_GET['forge_category'] )
    );

    $category = get_term_by(
        'slug',
        $category_slug,
        'forge_project_category'
    );

    // Ignore invalid category values.
    if ( ! $category || is_wp_error( $category ) ) {
        return;
    }

    $query->set(
        'tax_query',
        array(
            array(
                'taxonomy' => 'forge_project_category',
                'field'    => 'term_id',
                'terms'    => array( (int) $category->term_id ),
            ),
        )
    );
}

add_action( 'pre_get_posts', 'forge_core_filter_project_archive' );

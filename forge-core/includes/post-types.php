<?php
/**
 * FORGE Core custom post types.
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

/**
 * Register the FORGE Projects post type.
 */
function forge_core_register_project_post_type() {

    $labels = array(
        'name'                  => __( 'Projects', 'forge-core' ),
        'singular_name'         => __( 'Project', 'forge-core' ),
        'menu_name'             => __( 'FORGE Projects', 'forge-core' ),
        'name_admin_bar'        => __( 'Project', 'forge-core' ),
        'add_new'               => __( 'Add Project', 'forge-core' ),
        'add_new_item'          => __( 'Add New Project', 'forge-core' ),
        'new_item'              => __( 'New Project', 'forge-core' ),
        'edit_item'             => __( 'Edit Project', 'forge-core' ),
        'view_item'             => __( 'View Project', 'forge-core' ),
        'all_items'             => __( 'All Projects', 'forge-core' ),
        'search_items'          => __( 'Search Projects', 'forge-core' ),
        'not_found'             => __( 'No projects found.', 'forge-core' ),
        'not_found_in_trash'    => __( 'No projects found in Trash.', 'forge-core' ),
        'featured_image'        => __( 'Project Cover Image', 'forge-core' ),
        'set_featured_image'    => __( 'Set project cover image', 'forge-core' ),
        'remove_featured_image' => __( 'Remove project cover image', 'forge-core' ),
        'use_featured_image'    => __( 'Use as project cover image', 'forge-core' ),
    );

    $args = array(
        'labels'             => $labels,
        'public'             => true,
        'publicly_queryable' => true,
        'show_ui'            => true,
        'show_in_menu'       => true,
        'show_in_rest'       => true,
        'query_var'          => true,
        'has_archive'        => true,
        'rewrite'            => array(
            'slug'       => 'work',
            'with_front' => false,
        ),
        'menu_icon'          => 'dashicons-portfolio',
        'supports'           => array(
            'title',
            'editor',
            'thumbnail',
            'excerpt',
            'revisions',
        ),
    );

    register_post_type( 'forge_project', $args );
}
add_action( 'init', 'forge_core_register_project_post_type' );

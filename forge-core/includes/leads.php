<?php
/**
 * FORGE enquiry management.
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

/**
 * Register the private enquiry post type.
 */
function forge_core_register_lead_post_type() {

    $labels = array(
        'name'               => 'Enquiries',
        'singular_name'      => 'Enquiry',
        'menu_name'          => 'Enquiries',
        'add_new'            => 'Add Enquiry',
        'add_new_item'       => 'Add New Enquiry',
        'edit_item'          => 'View Enquiry',
        'new_item'           => 'New Enquiry',
        'view_item'          => 'View Enquiry',
        'search_items'       => 'Search Enquiries',
        'not_found'          => 'No enquiries found',
        'not_found_in_trash' => 'No enquiries found in Trash',
    );

    $args = array(
        'labels'              => $labels,
        'public'              => false,
        'publicly_queryable'  => false,
        'exclude_from_search' => true,
        'show_ui'             => true,
        'show_in_menu'        => true,
        'show_in_rest'        => false,
        'menu_position'       => 26,
        'menu_icon'           => 'dashicons-email-alt',
        'supports'            => array( 'title' ),
        'has_archive'         => false,
        'rewrite'             => false,
        'query_var'           => false,

        // Use dedicated capabilities for private enquiries.
        'capability_type'     => array( 'forge_lead', 'forge_leads' ),
        'map_meta_cap'        => true,

        // Do not allow creating enquiries from the admin editor.
        'capabilities'        => array(
            'create_posts' => 'do_not_allow',
        ),
    );

    register_post_type( 'forge_lead', $args );
}
add_action( 'init', 'forge_core_register_lead_post_type' );


/**
 * Grant enquiry management capabilities to administrators only.
 */
function forge_core_add_lead_capabilities() {

    $administrator = get_role( 'administrator' );

    if ( ! $administrator ) {
        return;
    }

    $capabilities = array(
        'edit_forge_lead',
        'read_forge_lead',
        'delete_forge_lead',
        'edit_forge_leads',
        'edit_others_forge_leads',
        'publish_forge_leads',
        'read_private_forge_leads',
        'delete_forge_leads',
        'delete_private_forge_leads',
        'delete_published_forge_leads',
        'delete_others_forge_leads',
        'edit_private_forge_leads',
        'edit_published_forge_leads',
    );

    foreach ( $capabilities as $capability ) {
        $administrator->add_cap( $capability );
    }
}
add_action( 'init', 'forge_core_add_lead_capabilities', 20 );


/**
 * Add the enquiry details panel.
 */
function forge_core_add_lead_meta_boxes() {

    add_meta_box(
        'forge_lead_details',
        'Enquiry Details',
        'forge_core_render_lead_details',
        'forge_lead',
        'normal',
        'high'
    );
}
add_action( 'add_meta_boxes', 'forge_core_add_lead_meta_boxes' );


/**
 * Render saved enquiry details.
 */
function forge_core_render_lead_details( $post ) {

    if ( ! current_user_can( 'edit_post', $post->ID ) ) {
        return;
    }

    $name         = get_post_meta( $post->ID, '_forge_lead_name', true );
    $email        = get_post_meta( $post->ID, '_forge_lead_email', true );
    $company      = get_post_meta( $post->ID, '_forge_lead_company', true );
    $project_type = get_post_meta( $post->ID, '_forge_lead_project_type', true );
    $budget       = get_post_meta( $post->ID, '_forge_lead_budget', true );
    $message      = get_post_meta( $post->ID, '_forge_lead_message', true );
    $status       = get_post_meta( $post->ID, '_forge_lead_status', true );

    if ( '' === $status ) {
        $status = 'new';
    }
    ?>

    <table class="widefat striped" style="border:0;">

        <tbody>

            <tr>
                <th scope="row" style="width:180px;">Name</th>
                <td><?php echo esc_html( $name ? $name : 'Not provided' ); ?></td>
            </tr>

            <tr>
                <th scope="row">Email address</th>
                <td>
                    <?php if ( is_email( $email ) ) : ?>
                        <a href="<?php echo esc_url( 'mailto:' . $email ); ?>">
                            <?php echo esc_html( $email ); ?>
                        </a>
                    <?php else : ?>
                        Not provided
                    <?php endif; ?>
                </td>
            </tr>

            <tr>
                <th scope="row">Company or startup</th>
                <td><?php echo esc_html( $company ? $company : 'Not provided' ); ?></td>
            </tr>

            <tr>
                <th scope="row">Project type</th>
                <td><?php echo esc_html( $project_type ? $project_type : 'Not provided' ); ?></td>
            </tr>

            <tr>
                <th scope="row">Estimated budget</th>
                <td><?php echo esc_html( $budget ? $budget : 'Not specified' ); ?></td>
            </tr>

            <tr>
                <th scope="row">Enquiry status</th>
                <td>
                    <strong><?php echo esc_html( ucfirst( $status ) ); ?></strong>
                </td>
            </tr>

            <tr>
                <th scope="row">Submitted</th>
                <td>
                    <?php echo esc_html( get_the_date( 'F j, Y \a\t g:i a', $post ) ); ?>
                </td>
            </tr>

            <tr>
                <th scope="row">Message</th>
                <td>
                    <div style="max-width:760px; white-space:pre-wrap;"><?php
                        echo esc_html( $message ? $message : 'No message provided.' );
                    ?></div>
                </td>
            </tr>

        </tbody>

    </table>

    <?php
}


/**
 * Customize the enquiries admin columns.
 */
function forge_core_lead_admin_columns( $columns ) {

    $new_columns = array();

    $new_columns['cb'] = isset( $columns['cb'] )
        ? $columns['cb']
        : '<input type="checkbox" />';

    $new_columns['title'] = 'Enquiry';
    $new_columns['forge_lead_email'] = 'Email';
    $new_columns['forge_lead_project_type'] = 'Project Type';
    $new_columns['forge_lead_status'] = 'Status';
    $new_columns['date'] = 'Submitted';

    return $new_columns;
}
add_filter( 'manage_forge_lead_posts_columns', 'forge_core_lead_admin_columns' );


/**
 * Display enquiry column values.
 */
function forge_core_render_lead_admin_columns( $column, $post_id ) {

    switch ( $column ) {

        case 'forge_lead_email':
            $email = get_post_meta( $post_id, '_forge_lead_email', true );

            if ( is_email( $email ) ) {
                printf(
                    '<a href="%s">%s</a>',
                    esc_url( 'mailto:' . $email ),
                    esc_html( $email )
                );
            } else {
                echo '&mdash;';
            }
            break;

        case 'forge_lead_project_type':
            $project_type = get_post_meta(
                $post_id,
                '_forge_lead_project_type',
                true
            );

            echo esc_html( $project_type ? $project_type : '—' );
            break;

        case 'forge_lead_status':
            $status = get_post_meta(
                $post_id,
                '_forge_lead_status',
                true
            );

            echo esc_html( ucfirst( $status ? $status : 'new' ) );
            break;
    }
}
add_action(
    'manage_forge_lead_posts_custom_column',
    'forge_core_render_lead_admin_columns',
    10,
    2
);

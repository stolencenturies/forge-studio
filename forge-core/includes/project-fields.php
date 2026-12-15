<?php
/**
 * FORGE Core project fields.
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

/**
 * Register the project details meta box.
 */
function forge_core_add_project_meta_box() {

    add_meta_box(
        'forge_project_details',
        __( 'Project Details', 'forge-core' ),
        'forge_core_render_project_meta_box',
        'forge_project',
        'normal',
        'high'
    );
}
add_action( 'add_meta_boxes', 'forge_core_add_project_meta_box' );

/**
 * Render the project details fields.
 */
function forge_core_render_project_meta_box( $post ) {

    wp_nonce_field(
        'forge_core_save_project_details',
        'forge_core_project_nonce'
    );

    $fields = array(
        'forge_project_type' => get_post_meta( $post->ID, '_forge_project_type', true ),
        'forge_project_year' => get_post_meta( $post->ID, '_forge_project_year', true ),
        'forge_project_role' => get_post_meta( $post->ID, '_forge_project_role', true ),
        'forge_project_status' => get_post_meta( $post->ID, '_forge_project_status', true ),
        'forge_project_technologies' => get_post_meta( $post->ID, '_forge_project_technologies', true ),
        'forge_project_live_url' => get_post_meta( $post->ID, '_forge_project_live_url', true ),
        'forge_project_source_url' => get_post_meta( $post->ID, '_forge_project_source_url', true ),
    );

    ?>

    <p>
        <?php esc_html_e( 'Add structured information about this project. Empty fields will not be displayed on the frontend.', 'forge-core' ); ?>
    </p>

    <table class="form-table">

        <tr>
            <th>
                <label for="forge_project_type">
                    <?php esc_html_e( 'Project Type', 'forge-core' ); ?>
                </label>
            </th>
            <td>
                <input
                    type="text"
                    id="forge_project_type"
                    name="forge_project_type"
                    class="regular-text"
                    value="<?php echo esc_attr( $fields['forge_project_type'] ); ?>"
                    placeholder="SaaS / Web App"
                >
            </td>
        </tr>

        <tr>
            <th>
                <label for="forge_project_year">
                    <?php esc_html_e( 'Year', 'forge-core' ); ?>
                </label>
            </th>
            <td>
                <input
                    type="number"
                    id="forge_project_year"
                    name="forge_project_year"
                    min="2000"
                    max="2100"
                    step="1"
                    value="<?php echo esc_attr( $fields['forge_project_year'] ); ?>"
                    placeholder="2026"
                >
            </td>
        </tr>

        <tr>
            <th>
                <label for="forge_project_role">
                    <?php esc_html_e( 'Role', 'forge-core' ); ?>
                </label>
            </th>
            <td>
                <input
                    type="text"
                    id="forge_project_role"
                    name="forge_project_role"
                    class="regular-text"
                    value="<?php echo esc_attr( $fields['forge_project_role'] ); ?>"
                    placeholder="Product Engineering"
                >
            </td>
        </tr>

        <tr>
            <th>
                <label for="forge_project_status">
                    <?php esc_html_e( 'Project Status', 'forge-core' ); ?>
                </label>
            </th>
            <td>
                <select
                    id="forge_project_status"
                    name="forge_project_status"
                >
                    <option value="">
                        <?php esc_html_e( 'Select status', 'forge-core' ); ?>
                    </option>

                    <?php
                    $statuses = array(
                        'concept'     => __( 'Concept', 'forge-core' ),
                        'in-progress' => __( 'In Progress', 'forge-core' ),
                        'completed'   => __( 'Completed', 'forge-core' ),
                        'archived'    => __( 'Archived', 'forge-core' ),
                    );

                    foreach ( $statuses as $value => $label ) :
                    ?>
                        <option
                            value="<?php echo esc_attr( $value ); ?>"
                            <?php selected( $fields['forge_project_status'], $value ); ?>
                        >
                            <?php echo esc_html( $label ); ?>
                        </option>
                    <?php endforeach; ?>

                </select>
            </td>
        </tr>

        <tr>
            <th>
                <label for="forge_project_technologies">
                    <?php esc_html_e( 'Technologies', 'forge-core' ); ?>
                </label>
            </th>
            <td>
                <input
                    type="text"
                    id="forge_project_technologies"
                    name="forge_project_technologies"
                    class="regular-text"
                    value="<?php echo esc_attr( $fields['forge_project_technologies'] ); ?>"
                    placeholder="PHP, WordPress, JavaScript"
                >
                <p class="description">
                    <?php esc_html_e( 'Separate technologies with commas.', 'forge-core' ); ?>
                </p>
            </td>
        </tr>

        <tr>
            <th>
                <label for="forge_project_live_url">
                    <?php esc_html_e( 'Live Preview URL', 'forge-core' ); ?>
                </label>
            </th>
            <td>
                <input
                    type="url"
                    id="forge_project_live_url"
                    name="forge_project_live_url"
                    class="regular-text"
                    value="<?php echo esc_attr( $fields['forge_project_live_url'] ); ?>"
                    placeholder="https://your-live-project.com"
                >
            </td>
        </tr>

        <tr>
            <th>
                <label for="forge_project_source_url">
                    <?php esc_html_e( 'Source Code URL', 'forge-core' ); ?>
                </label>
            </th>
            <td>
                <input
                    type="url"
                    id="forge_project_source_url"
                    name="forge_project_source_url"
                    class="regular-text"
                    value="<?php echo esc_attr( $fields['forge_project_source_url'] ); ?>"
                    placeholder="https://github.com/username/project"
                >
            </td>
        </tr>

    </table>

    <?php
}

/**
 * Save project details securely.
 */
function forge_core_save_project_details( $post_id, $post, $update ) {

    // Verify the request nonce.
    if (
        ! isset( $_POST['forge_core_project_nonce'] ) ||
        ! wp_verify_nonce(
            sanitize_text_field( wp_unslash( $_POST['forge_core_project_nonce'] ) ),
            'forge_core_save_project_details'
        )
    ) {
        return;
    }

    // Ignore autosaves and revisions.
    if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) {
        return;
    }

    if ( wp_is_post_revision( $post_id ) ) {
        return;
    }

    // Verify the post type.
    if ( 'forge_project' !== $post->post_type ) {
        return;
    }

    // Verify editing permissions.
    if ( ! current_user_can( 'edit_post', $post_id ) ) {
        return;
    }

    // Text fields.
    $text_fields = array(
        'forge_project_type' => '_forge_project_type',
        'forge_project_role' => '_forge_project_role',
        'forge_project_technologies' => '_forge_project_technologies',
    );

    foreach ( $text_fields as $input_name => $meta_key ) {

        $value = isset( $_POST[ $input_name ] )
            ? sanitize_text_field( wp_unslash( $_POST[ $input_name ] ) )
            : '';

        if ( '' !== $value ) {
            update_post_meta( $post_id, $meta_key, $value );
        } else {
            delete_post_meta( $post_id, $meta_key );
        }
    }

    // Year.
    $year = isset( $_POST['forge_project_year'] )
        ? absint( $_POST['forge_project_year'] )
        : 0;

    if ( $year >= 2000 && $year <= 2100 ) {
        update_post_meta( $post_id, '_forge_project_year', $year );
    } else {
        delete_post_meta( $post_id, '_forge_project_year' );
    }

    // Project status.
    $allowed_statuses = array(
        'concept',
        'in-progress',
        'completed',
        'archived',
    );

    $status = isset( $_POST['forge_project_status'] )
        ? sanitize_key( wp_unslash( $_POST['forge_project_status'] ) )
        : '';

    if ( in_array( $status, $allowed_statuses, true ) ) {
        update_post_meta( $post_id, '_forge_project_status', $status );
    } else {
        delete_post_meta( $post_id, '_forge_project_status' );
    }

    // URLs.
    $url_fields = array(
        'forge_project_live_url' => '_forge_project_live_url',
        'forge_project_source_url' => '_forge_project_source_url',
    );

    foreach ( $url_fields as $input_name => $meta_key ) {

        $url = isset( $_POST[ $input_name ] )
            ? esc_url_raw( wp_unslash( $_POST[ $input_name ] ) )
            : '';

        if ( $url && in_array( wp_parse_url( $url, PHP_URL_SCHEME ), array( 'http', 'https' ), true ) ) {
            update_post_meta( $post_id, $meta_key, $url );
        } else {
            delete_post_meta( $post_id, $meta_key );
        }
    }
}
add_action( 'save_post_forge_project', 'forge_core_save_project_details', 10, 3 );

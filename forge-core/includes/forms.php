<?php
/**
 * FORGE contact form and enquiry handling.
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

/**
 * Display the contact form.
 */
function forge_core_contact_form_shortcode() {

    $status = isset( $_GET['forge_status'] )
        ? sanitize_key( wp_unslash( $_GET['forge_status'] ) )
        : '';

    ob_start();
    ?>

    <div class="forge-contact-form-wrap">

        <?php if ( 'success' === $status ) : ?>
            <div class="forge-form-message forge-form-success" role="status">
                Your enquiry has been received. We'll be in touch soon.
            </div>
        <?php elseif ( 'invalid' === $status ) : ?>
            <div class="forge-form-message forge-form-error" role="alert">
                Please check your details and try submitting again.
            </div>
        <?php elseif ( 'error' === $status ) : ?>
            <div class="forge-form-message forge-form-error" role="alert">
                Something went wrong. Please try again.
            </div>
        <?php endif; ?>

        <form
            class="forge-contact-form"
            action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>"
            method="POST"
        >

            <input type="hidden" name="action" value="forge_submit_enquiry">

            <?php wp_nonce_field( 'forge_submit_enquiry', 'forge_enquiry_nonce' ); ?>

            <div class="forge-honeypot" aria-hidden="true">
                <label for="forge-website">Leave this field empty</label>
                <input
                    type="text"
                    id="forge-website"
                    name="forge_website"
                    value=""
                    tabindex="-1"
                    autocomplete="off"
                >
            </div>

            <div class="forge-form-field">
                <label for="forge-name">Your name *</label>
                <input
                    type="text"
                    id="forge-name"
                    name="forge_name"
                    maxlength="120"
                    autocomplete="name"
                    required
                >
            </div>

            <div class="forge-form-field">
                <label for="forge-email">Email address *</label>
                <input
                    type="email"
                    id="forge-email"
                    name="forge_email"
                    maxlength="254"
                    autocomplete="email"
                    required
                >
            </div>

            <div class="forge-form-field">
                <label for="forge-company">Company or startup</label>
                <input
                    type="text"
                    id="forge-company"
                    name="forge_company"
                    maxlength="150"
                    autocomplete="organization"
                >
            </div>

            <div class="forge-form-field">
                <label for="forge-project-type">What do you need? *</label>
                <select id="forge-project-type" name="forge_project_type" required>
                    <option value="">Choose a service</option>
                    <option value="Website development">Website development</option>
                    <option value="WordPress engineering">WordPress engineering</option>
                    <option value="AI integration">AI integration</option>
                    <option value="Product strategy">Product strategy</option>
                    <option value="Something else">Something else</option>
                </select>
            </div>

            <div class="forge-form-field">
                <label for="forge-budget">Estimated budget</label>
                <select id="forge-budget" name="forge_budget">
                    <option value="">Select a range</option>
                    <option value="Under $500">Under $500</option>
                    <option value="$500 - $2,000">$500 - $2,000</option>
                    <option value="$2,000 - $5,000">$2,000 - $5,000</option>
                    <option value="$5,000+">$5,000+</option>
                    <option value="Not decided">Not decided</option>
                </select>
            </div>

            <div class="forge-form-field">
                <label for="forge-message">Tell us about your project *</label>
                <textarea
                    id="forge-message"
                    name="forge_message"
                    rows="6"
                    maxlength="5000"
                    required
                ></textarea>
            </div>

            <button type="submit" class="forge-submit-button">
                Send enquiry <span aria-hidden="true">&rarr;</span>
            </button>

        </form>
    </div>

    <?php
    return ob_get_clean();
}
add_shortcode( 'forge_contact_form', 'forge_core_contact_form_shortcode' );


/**
 * Redirect after form submission.
 */
function forge_core_form_redirect( $status ) {

    $referer = wp_get_referer();

    $redirect_url = $referer
        ? $referer
        : home_url( '/contact/' );

    $redirect_url = remove_query_arg( 'forge_status', $redirect_url );
    $redirect_url = add_query_arg( 'forge_status', $status, $redirect_url );

    wp_safe_redirect( $redirect_url );
    exit;
}


/**
 * Send an administrator notification for a new enquiry.
 *
 * Saving the enquiry remains successful even if email delivery fails.
 */
function forge_core_send_enquiry_notification( $lead_id, $name, $email, $company, $project_type, $budget, $message ) {

    $admin_email = sanitize_email( get_option( 'admin_email' ) );

    if ( ! is_email( $admin_email ) ) {
        return false;
    }

    $subject = sprintf(
        'New FORGE enquiry: %s',
        $name
    );

    $body = implode(
        "\n",
        array(
            'A new enquiry has been submitted through the FORGE website.',
            '',
            'ENQUIRY DETAILS',
            '------------------------------',
            'Enquiry ID: ' . $lead_id,
            'Name: ' . $name,
            'Email: ' . $email,
            'Company: ' . ( $company ? $company : 'Not provided' ),
            'Project type: ' . $project_type,
            'Estimated budget: ' . ( $budget ? $budget : 'Not specified' ),
            '',
            'PROJECT MESSAGE',
            '------------------------------',
            $message,
            '',
            'View this enquiry in your WordPress dashboard.'
        )
    );

    $safe_name = str_replace(
        array( "\r", "\n" ),
        '',
        $name
    );

    $headers = array(
        'Content-Type: text/plain; charset=UTF-8',
        sprintf(
            'Reply-To: %s <%s>',
            $safe_name,
            $email
        ),
    );

    return wp_mail(
        $admin_email,
        $subject,
        $body,
        $headers
    );
}

/**
 * Process public and authenticated form submissions.
 */
function forge_core_handle_enquiry() {

    if ( 'POST' !== $_SERVER['REQUEST_METHOD'] ) {
        forge_core_form_redirect( 'invalid' );
    }

    // Verify the WordPress security nonce.
    $nonce = isset( $_POST['forge_enquiry_nonce'] )
        ? sanitize_text_field( wp_unslash( $_POST['forge_enquiry_nonce'] ) )
        : '';

    if ( ! wp_verify_nonce( $nonce, 'forge_submit_enquiry' ) ) {
        forge_core_form_redirect( 'invalid' );
    }

    // Honeypot: bots may fill this hidden field.
    $honeypot = isset( $_POST['forge_website'] )
        ? sanitize_text_field( wp_unslash( $_POST['forge_website'] ) )
        : '';

    if ( '' !== $honeypot ) {
        forge_core_form_redirect( 'success' );
    }

    // Read and sanitize submitted values.
    $name = isset( $_POST['forge_name'] )
        ? sanitize_text_field( wp_unslash( $_POST['forge_name'] ) )
        : '';

    $email = isset( $_POST['forge_email'] )
        ? sanitize_email( wp_unslash( $_POST['forge_email'] ) )
        : '';

    $company = isset( $_POST['forge_company'] )
        ? sanitize_text_field( wp_unslash( $_POST['forge_company'] ) )
        : '';

    $project_type = isset( $_POST['forge_project_type'] )
        ? sanitize_text_field( wp_unslash( $_POST['forge_project_type'] ) )
        : '';

    $budget = isset( $_POST['forge_budget'] )
        ? sanitize_text_field( wp_unslash( $_POST['forge_budget'] ) )
        : '';

    $message = isset( $_POST['forge_message'] )
        ? sanitize_textarea_field( wp_unslash( $_POST['forge_message'] ) )
        : '';

    // Only accept known service and budget choices.
    $allowed_project_types = array(
        'Website development',
        'WordPress engineering',
        'AI integration',
        'Product strategy',
        'Something else',
    );

    $allowed_budgets = array(
        '',
        'Under $500',
        '$500 - $2,000',
        '$2,000 - $5,000',
        '$5,000+',
        'Not decided',
    );

    // Validate required fields and lengths.
    if (
        '' === $name ||
        strlen( $name ) > 120 ||
        ! is_email( $email ) ||
        strlen( $email ) > 254 ||
        strlen( $company ) > 150 ||
        ! in_array( $project_type, $allowed_project_types, true ) ||
        ! in_array( $budget, $allowed_budgets, true ) ||
        '' === $message ||
        strlen( $message ) > 5000
    ) {
        forge_core_form_redirect( 'invalid' );
    }

    // Store the enquiry privately in WordPress.
    $lead_id = wp_insert_post(
        array(
            'post_type'   => 'forge_lead',
            'post_status' => 'private',
            'post_title'  => sprintf(
                'Enquiry from %s - %s',
                $name,
                $project_type
            ),
        ),
        true
    );

    if ( is_wp_error( $lead_id ) || ! $lead_id ) {
        forge_core_form_redirect( 'error' );
    }

    // Save enquiry details as private post metadata.
    update_post_meta( $lead_id, '_forge_lead_name', $name );
    update_post_meta( $lead_id, '_forge_lead_email', $email );
    update_post_meta( $lead_id, '_forge_lead_company', $company );
    update_post_meta( $lead_id, '_forge_lead_project_type', $project_type );
    update_post_meta( $lead_id, '_forge_lead_budget', $budget );
    update_post_meta( $lead_id, '_forge_lead_message', $message );
    update_post_meta( $lead_id, '_forge_lead_status', 'new' );

    // Notify the administrator about the new enquiry.
    $email_sent = forge_core_send_enquiry_notification(
        $lead_id,
        $name,
        $email,
        $company,
        $project_type,
        $budget,
        $message
    );

    // Record the notification result.
    update_post_meta(
        $lead_id,
        '_forge_lead_email_notification',
        $email_sent ? 'sent' : 'failed'
    );

    // Redirect only after storage and notification are complete.
    forge_core_form_redirect( 'success' );
}

// Register public and authenticated form handlers.
add_action( 'admin_post_nopriv_forge_submit_enquiry', 'forge_core_handle_enquiry' );
add_action( 'admin_post_forge_submit_enquiry', 'forge_core_handle_enquiry' );

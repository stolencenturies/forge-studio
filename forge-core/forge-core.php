<?php
/**
 * Plugin Name: FORGE Core
 * Description: Core functionality for the FORGE Digital Product Studio website.
 * Version: 1.0.0
 * Requires at least: 6.5
 * Requires PHP: 8.0
 * Author: FORGE Studio
 * Text Domain: forge-core
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

define( 'FORGE_CORE_VERSION', '1.0.0' );
define( 'FORGE_CORE_PATH', plugin_dir_path( __FILE__ ) );
define( 'FORGE_CORE_URL', plugin_dir_url( __FILE__ ) );

/**
 * Initialize plugin functionality.
 */
function forge_core_init() {

    require_once FORGE_CORE_PATH . 'includes/post-types.php';
    require_once FORGE_CORE_PATH . 'includes/leads.php';
    require_once FORGE_CORE_PATH . 'includes/forms.php';
    require_once FORGE_CORE_PATH . 'includes/project-fields.php';
    require_once FORGE_CORE_PATH . 'includes/taxonomies.php';
}
add_action( 'plugins_loaded', 'forge_core_init' );

/**
 * Register functionality on plugin activation.
 */
function forge_core_activate() {

    require_once FORGE_CORE_PATH . 'includes/post-types.php';
    require_once FORGE_CORE_PATH . 'includes/leads.php';
    require_once FORGE_CORE_PATH . 'includes/forms.php';
    require_once FORGE_CORE_PATH . 'includes/project-fields.php';
    require_once FORGE_CORE_PATH . 'includes/taxonomies.php';

    forge_core_register_project_post_type();
    forge_core_register_lead_post_type();

    flush_rewrite_rules();
}
register_activation_hook( __FILE__, 'forge_core_activate' );

/**
 * Refresh rewrite rules on plugin deactivation.
 */
function forge_core_deactivate() {

    flush_rewrite_rules();
}
register_deactivation_hook( __FILE__, 'forge_core_deactivate' );
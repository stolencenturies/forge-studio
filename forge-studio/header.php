<?php
/**
 * Site header.
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}
?>
<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
    <meta charset="<?php bloginfo( 'charset' ); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <?php wp_head(); ?>
</head>

<body <?php body_class(); ?>>
<?php wp_body_open(); ?>

<a class="skip-link" href="#main-content">
    <?php esc_html_e( 'Skip to content', 'forge-studio' ); ?>
</a>

<div class="scroll-progress" aria-hidden="true">
    <span class="scroll-progress-bar"></span>
</div>

<header class="site-header">
    <div class="container header-inner">

        <a class="brand"
           href="<?php echo esc_url( home_url( '/' ) ); ?>"
           aria-label="<?php esc_attr_e( 'FORGE home', 'forge-studio' ); ?>">
            <span class="brand-mark">F.</span>
            <span class="brand-name">FORGE<span class="brand-period">.</span></span>
        </a>

        <button
            class="menu-toggle"
            type="button"
            aria-controls="primary-navigation"
            aria-expanded="false"
            aria-label="<?php esc_attr_e( 'Open navigation menu', 'forge-studio' ); ?>"
        >
            <span></span>
            <span></span>
        </button>

        <nav
            class="primary-navigation"
            id="primary-navigation"
            aria-label="<?php esc_attr_e( 'Primary navigation', 'forge-studio' ); ?>"
        >
            <?php
            wp_nav_menu(
                array(
                    'theme_location' => 'primary',
                    'container'      => false,
                    'fallback_cb'    => false,
                    'menu_class'     => 'nav-list',
                )
            );
            ?>

            <a class="header-cta" href="<?php echo esc_url( home_url( '/contact/' ) ); ?>">
                Start a project <span aria-hidden="true">↗</span>
            </a>
        </nav>

    </div>
</header>

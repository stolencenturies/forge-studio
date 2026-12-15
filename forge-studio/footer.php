<?php
/**
 * Site footer.
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}
?>

<footer class="site-footer">
    <div class="container footer-main">

        <div class="footer-brand">
            <a class="brand" href="<?php echo esc_url( home_url( '/' ) ); ?>">
                <span class="brand-mark">F.</span>
                <span class="brand-name">FORGE<span class="brand-period">.</span></span>
            </a>

            <p>Ideas deserve to become real products.</p>
        </div>

        <div class="footer-meta">
            <span>Independent digital product studio.</span>
            <span>Built with WordPress.</span>
        </div>

    </div>

    <div class="container footer-bottom">
        <p>
            &copy; <?php echo esc_html( gmdate( 'Y' ) ); ?>
            FORGE Studio. All rights reserved.
        </p>
        <a href="<?php echo esc_url( home_url( '/#top' ) ); ?>">Back to top ↑</a>
    </div>
</footer>

<?php wp_footer(); ?>
</body>
</html>
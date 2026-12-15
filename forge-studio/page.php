
<?php
/**
 * Template for WordPress pages.
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

get_header();
?>

<main id="main-content" class="container content-area">

    <?php if ( have_posts() ) : ?>

        <?php while ( have_posts() ) : the_post(); ?>

            <article <?php post_class( 'content-card page-content' ); ?>>

                <h1 class="entry-title">
                    <?php the_title(); ?>
                </h1>

                <div class="entry-content">
                    <?php
                    the_content();
                    wp_link_pages();
                    ?>
                </div>

            </article>

        <?php endwhile; ?>

    <?php else : ?>

        <section class="empty-state">
            <h1>Page not found.</h1>
        </section>

    <?php endif; ?>

</main>

<?php get_footer(); ?>

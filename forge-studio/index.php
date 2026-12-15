<?php
/**
 * Main fallback template.
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

get_header();
?>

<main id="main-content" class="container content-area">

    <?php if ( have_posts() ) : ?>

        <?php while ( have_posts() ) : the_post(); ?>

            <article <?php post_class( 'content-card' ); ?>>

                <h1 class="entry-title">
                    <a href="<?php the_permalink(); ?>">
                        <?php the_title(); ?>
                    </a>
                </h1>

                <div class="entry-content">
                    <?php the_excerpt(); ?>
                </div>

            </article>

        <?php endwhile; ?>

        <?php the_posts_navigation(); ?>

    <?php else : ?>

        <section class="empty-state">
            <h1>Nothing here yet.</h1>
            <p>We're working on something interesting.</p>
        </section>

    <?php endif; ?>

</main>

<?php get_footer(); ?>
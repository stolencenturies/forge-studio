
<?php
/**
 * Single FORGE project case-study template.
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

get_header();
?>

<main id="main-content" class="project-single">

    <?php while ( have_posts() ) : ?>
        <?php the_post(); ?>

        <?php
        $project_id = get_the_ID();

        // Contact page.
        $contact_page = get_page_by_path( 'contact' );

        $contact_url = $contact_page
            ? get_permalink( $contact_page )
            : home_url( '/contact/' );

        // Project archive.
        $projects_url = get_post_type_archive_link( 'forge_project' );

        if ( ! $projects_url ) {
            $projects_url = home_url( '/work/' );
        }

        // Previous and next projects.
        $previous_project = get_previous_post( false, '', 'forge_project' );
        $next_project     = get_next_post( false, '', 'forge_project' );

        // Project metadata.
        $project_type         = get_post_meta( $project_id, '_forge_project_type', true );
        $project_year         = get_post_meta( $project_id, '_forge_project_year', true );
        $project_role         = get_post_meta( $project_id, '_forge_project_role', true );
        $project_status       = get_post_meta( $project_id, '_forge_project_status', true );
        $project_technologies = get_post_meta( $project_id, '_forge_project_technologies', true );
        $project_live_url     = get_post_meta( $project_id, '_forge_project_live_url', true );
        $project_source_url   = get_post_meta( $project_id, '_forge_project_source_url', true );

        // Human-readable status.
        $status_labels = array(
            'concept'     => 'Concept',
            'in-progress' => 'In Progress',
            'completed'   => 'Completed',
            'archived'    => 'Archived',
        );

        $project_status_label = isset( $status_labels[ $project_status ] )
            ? $status_labels[ $project_status ]
            : '';

        // Technology list.
        $technologies = array_filter(
            array_map(
                'trim',
                explode( ',', (string) $project_technologies )
            )
        );

        // Check whether project metadata exists.
        $has_project_details = (
            $project_type ||
            $project_year ||
            $project_role ||
            $project_status_label ||
            ! empty( $technologies ) ||
            $project_live_url ||
            $project_source_url
        );

        // Project categories.
        $project_categories = get_the_terms(
            $project_id,
            'forge_project_category'
        );

        // Project-specific styling class.
        $project_slug = sanitize_html_class(
            get_post_field( 'post_name', $project_id )
        );

        $article_classes = array(
            'project-article',
            'project-slug-' . $project_slug,
        );
        ?>

        <article <?php post_class( $article_classes ); ?>>

            <div class="container project-container">

                <!-- Back navigation -->
                <a
                    class="project-back-link"
                    href="<?php echo esc_url( $projects_url ); ?>"
                    aria-label="Back to all FORGE projects"
                >
                    <span aria-hidden="true">&larr;</span>
                    Back to all work
                </a>

                <!-- Project introduction -->
                <header class="project-header">

                    <div class="project-header-kicker">

                        <span class="section-label">
                            FORGE / SELECTED WORK
                        </span>

                        <?php if ( ! is_wp_error( $project_categories ) && ! empty( $project_categories ) ) : ?>

                            <div class="project-category-list" aria-label="Project categories">

                                <?php foreach ( $project_categories as $category ) : ?>

                                    <span class="project-category-tag">
                                        <?php echo esc_html( $category->name ); ?>
                                    </span>

                                <?php endforeach; ?>

                            </div>

                        <?php endif; ?>

                    </div>

                    <h1 class="project-title">
                        <?php the_title(); ?>
                    </h1>

                    <?php if ( has_excerpt() ) : ?>

                        <div class="project-excerpt">
                            <?php the_excerpt(); ?>
                        </div>

                    <?php endif; ?>

                    <div class="project-header-meta">
                        <span>PRODUCT CASE STUDY</span>
                        <span aria-hidden="true">/</span>
                        <span>FORGE DIGITAL PRODUCT STUDIO</span>
                    </div>

                </header>

                <!-- Featured visual -->
                <?php if ( has_post_thumbnail() ) : ?>

                    <figure class="project-featured-image">

                        <?php
                        the_post_thumbnail(
                                'full',
                                 array(
                                     'loading'       => 'eager',
                                     'fetchpriority' => 'high',
                                    'decoding'      => 'async',
                                 )
                        );
                        ?>

                    </figure>

                <?php else : ?>

                    <div class="project-featured-placeholder" aria-hidden="true">
                        <span>F.</span>
                    </div>

                <?php endif; ?>

                <!-- Project overview -->
                <?php if ( $has_project_details ) : ?>

                    <section
                        class="project-overview"
                        aria-label="Project overview"
                    >

                        <div class="project-overview-heading">
                            <span class="section-label">PROJECT OVERVIEW</span>
                        </div>

                        <div class="project-overview-details">

                            <?php if ( $project_type ) : ?>
                                <div class="project-detail">
                                    <span class="project-detail-label">PROJECT TYPE</span>
                                    <span class="project-detail-value">
                                        <?php echo esc_html( $project_type ); ?>
                                    </span>
                                </div>
                            <?php endif; ?>

                            <?php if ( $project_year ) : ?>
                                <div class="project-detail">
                                    <span class="project-detail-label">YEAR</span>
                                    <span class="project-detail-value">
                                        <?php echo esc_html( $project_year ); ?>
                                    </span>
                                </div>
                            <?php endif; ?>

                            <?php if ( $project_role ) : ?>
                                <div class="project-detail">
                                    <span class="project-detail-label">ROLE</span>
                                    <span class="project-detail-value">
                                        <?php echo esc_html( $project_role ); ?>
                                    </span>
                                </div>
                            <?php endif; ?>

                            <?php if ( $project_status_label ) : ?>
                                <div class="project-detail">
                                    <span class="project-detail-label">STATUS</span>
                                    <span class="project-detail-value">
                                        <?php echo esc_html( $project_status_label ); ?>
                                    </span>
                                </div>
                            <?php endif; ?>

                        </div>

                        <?php if ( ! empty( $technologies ) ) : ?>

                            <div class="project-technologies">
                                <span class="project-detail-label">BUILT WITH</span>

                                <div class="project-tech-list">

                                    <?php foreach ( $technologies as $technology ) : ?>

                                        <span class="project-tech-tag">
                                            <?php echo esc_html( $technology ); ?>
                                        </span>

                                    <?php endforeach; ?>

                                </div>
                            </div>

                        <?php endif; ?>

                        <?php if ( $project_live_url || $project_source_url ) : ?>

                            <div class="project-links" aria-label="Project resources">

                                <?php if ( $project_live_url ) : ?>

                                    <a
                                        href="<?php echo esc_url( $project_live_url ); ?>"
                                        target="_blank"
                                        rel="noopener noreferrer"
                                        aria-label="<?php echo esc_attr( 'Visit ' . get_the_title() . ' live project (opens in a new tab)' ); ?>"
                                    >
                                        Visit live project
                                        <span aria-hidden="true">&rarr;</span>
                                    </a>

                                <?php endif; ?>

                                <?php if ( $project_source_url ) : ?>

                                    <a
                                        href="<?php echo esc_url( $project_source_url ); ?>"
                                        target="_blank"
                                        rel="noopener noreferrer"
                                        aria-label="<?php echo esc_attr( 'View ' . get_the_title() . ' source code (opens in a new tab)' ); ?>"
                                    >
                                        View source code
                                        <span aria-hidden="true">&rarr;</span>
                                    </a>

                                <?php endif; ?>

                            </div>

                        <?php endif; ?>

                    </section>

                <?php endif; ?>

                <!-- Case study content -->
                <section class="project-content">

                    <header class="project-content-label">
                        <span class="section-label">THE CASE STUDY</span>

                        <h2>Behind the product.</h2>

                        <p class="project-content-caption">
                            The problem, the thinking, and the engineering behind this project.
                        </p>
                    </header>

                    <div class="project-content-body">

                        <?php
                        the_content();
                        wp_link_pages();
                        ?>

                    </div>

                </section>

                <!-- Honest portfolio disclosure -->
                <aside class="project-disclaimer">
                    <span class="section-label">A NOTE ON THIS WORK</span>

                    <p>
                        This project is a portfolio demonstration or product concept.
                        It is not presented as commissioned client work.
                    </p>
                </aside>

                <!-- Contact CTA -->
                <section class="project-cta" aria-labelledby="project-cta-title">

                    <span class="section-label">HAVE SOMETHING IN MIND?</span>

                    <h2 id="project-cta-title">
                        Let's build something meaningful.
                    </h2>

                    <a
                        class="project-cta-link"
                        href="<?php echo esc_url( $contact_url ); ?>"
                    >
                        Start a conversation
                        <span aria-hidden="true">&rarr;</span>
                    </a>

                </section>

                <!-- Previous / next project navigation -->
                <nav class="project-pagination" aria-label="Project navigation">

                    <div class="project-pagination-item">

                        <?php if ( $previous_project ) : ?>

                            <span class="section-label">PREVIOUS PROJECT</span>

                            <a href="<?php echo esc_url( get_permalink( $previous_project ) ); ?>">
                                <span aria-hidden="true">&larr;</span>
                                <?php echo esc_html( get_the_title( $previous_project ) ); ?>
                            </a>

                        <?php else : ?>

                            <span class="section-label">PREVIOUS PROJECT</span>
                            <span class="project-pagination-empty">
                                You're at the beginning.
                            </span>

                        <?php endif; ?>

                    </div>

                    <div class="project-pagination-item project-pagination-next">

                        <?php if ( $next_project ) : ?>

                            <span class="section-label">NEXT PROJECT</span>

                            <a href="<?php echo esc_url( get_permalink( $next_project ) ); ?>">
                                <?php echo esc_html( get_the_title( $next_project ) ); ?>
                                <span aria-hidden="true">&rarr;</span>
                            </a>

                        <?php else : ?>

                            <span class="section-label">NEXT PROJECT</span>
                            <span class="project-pagination-empty">
                                You've reached the latest project.
                            </span>

                        <?php endif; ?>

                    </div>

                </nav>

            </div>

        </article>

    <?php endwhile; ?>

</main>

<?php get_footer(); ?>


<?php
/**
 * FORGE project archive.
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

get_header();

// Retrieve project categories.
$project_categories = get_terms(
    array(
        'taxonomy'   => 'forge_project_category',
        'hide_empty' => false,
    )
);

// Detect the selected category.
$selected_category = '';

if (
    isset( $_GET['forge_category'] ) &&
    is_string( $_GET['forge_category'] )
) {
    $selected_category = sanitize_title(
        wp_unslash( $_GET['forge_category'] )
    );
}

$archive_url = get_post_type_archive_link( 'forge_project' );

if ( ! $archive_url ) {
    $archive_url = home_url( '/work/' );
}
?>

<main id="main-content" class="work-archive">

    <section class="work-archive-hero">
        <div class="container">

            <span class="section-label">03 / THE WORK</span>

            <div class="work-archive-heading">

                <h1>
                    Ideas into<br>
                    <span>interfaces.</span>
                </h1>

                <p>
                    A collection of product concepts and digital
                    experiences exploring design, technology
                    and execution.
                </p>

            </div>

        </div>
    </section>

    <section class="work-archive-list">
        <div class="container">

            <?php if ( ! is_wp_error( $project_categories ) && ! empty( $project_categories ) ) : ?>

                <nav
                    class="work-category-filter"
                    aria-label="Filter projects by category"
                >

                    <a
                        class="work-filter-link <?php echo empty( $selected_category ) ? 'is-active' : ''; ?>"
                        href="<?php echo esc_url( $archive_url ); ?>"
                        <?php echo empty( $selected_category ) ? 'aria-current="page"' : ''; ?>
                    >
                        All projects
                    </a>

                    <?php foreach ( $project_categories as $category ) : ?>

                        <a
                            class="work-filter-link <?php echo $selected_category === $category->slug ? 'is-active' : ''; ?>"
                            href="<?php echo esc_url( add_query_arg( 'forge_category', $category->slug, $archive_url ) ); ?>"
                            <?php echo $selected_category === $category->slug ? 'aria-current="page"' : ''; ?>
                        >
                            <?php echo esc_html( $category->name ); ?>
                        </a>

                    <?php endforeach; ?>

                </nav>

            <?php endif; ?>

            <div class="work-search work-search-glass">

                <label
                    for="forge-project-search"
                    class="screen-reader-text"
                >
                    Search projects
                </label>

                <div class="work-search-field">

                    <span class="work-search-icon" aria-hidden="true">
                        <svg viewBox="0 0 24 24" fill="none">
                            <circle cx="10.8" cy="10.8" r="6.8"></circle>
                            <path d="m16 16 4.5 4.5"></path>
                        </svg>
                    </span>

                    <input
                        type="search"
                        id="forge-project-search"
                        placeholder="Search projects, technologies..."
                        autocomplete="off"
                    >

                    <button
                        type="button"
                        id="forge-search-clear"
                        aria-label="Clear project search"
                        hidden
                    >
                        <span aria-hidden="true">&times;</span>
                    </button>

                </div>

                <p
                    class="work-search-status"
                    id="forge-search-status"
                    aria-live="polite"
                >
                    Browse the collection.
                </p>

            </div>

            <?php if ( have_posts() ) : ?>

                <div class="work-archive-grid" id="forge-project-grid">

                    <?php while ( have_posts() ) : the_post(); ?>

                        <?php
                        $project_id = get_the_ID();

                        $project_technologies = get_post_meta(
                            $project_id,
                            '_forge_project_technologies',
                            true
                        );

                        $technology_list = array();

                        if ( ! empty( $project_technologies ) ) {
                            $technology_list = array_filter(
                                array_map(
                                    'trim',
                                    explode( ',', $project_technologies )
                                )
                            );
                        }

                        $project_type = get_post_meta(
                            $project_id,
                            '_forge_project_type',
                            true
                        );

                        $project_year = get_post_meta(
                            $project_id,
                            '_forge_project_year',
                            true
                        );

                        $project_role = get_post_meta(
                            $project_id,
                            '_forge_project_role',
                            true
                        );

                        $project_status = get_post_meta(
                            $project_id,
                            '_forge_project_status',
                            true
                        );

                        $search_content = implode(
                            ' ',
                            array(
                                get_the_title(),
                                get_the_excerpt(),
                                implode( ' ', $technology_list ),
                                $project_type,
                                $project_role,
                                $project_status,
                            )
                        );
                        ?>

                        <article
                            <?php post_class( 'archive-project-card' ); ?>
                            data-project-card
                            data-search="<?php echo esc_attr( strtolower( wp_strip_all_tags( $search_content ) ) ); ?>"
                        >

                            <a
                                class="archive-project-link"
                                href="<?php the_permalink(); ?>"
                            >

                                <div class="archive-project-visual">

                                    <?php if ( has_post_thumbnail() ) : ?>

                                        <?php
                                        the_post_thumbnail(
                                            'large',
                                            array(
                                                'class'   => 'archive-project-image',
                                                'loading' => 'lazy',
                                            )
                                        );
                                        ?>

                                    <?php else : ?>

                                        <div class="archive-project-placeholder">
                                            <span>F.</span>
                                        </div>

                                    <?php endif; ?>

                                </div>

                                <div class="archive-project-details">

                                    <div>

                                        <span class="archive-project-label">
                                            FORGE PROJECT
                                        </span>

                                        <h2><?php the_title(); ?></h2>

                                        <?php if ( has_excerpt() ) : ?>
                                            <?php the_excerpt(); ?>
                                        <?php endif; ?>

                                        <div class="archive-project-meta">

                                            <?php if ( $project_type ) : ?>
                                                <span><?php echo esc_html( $project_type ); ?></span>
                                            <?php endif; ?>

                                            <?php if ( $project_year ) : ?>
                                                <span><?php echo esc_html( $project_year ); ?></span>
                                            <?php endif; ?>

                                            <?php if ( $project_role ) : ?>
                                                <span><?php echo esc_html( $project_role ); ?></span>
                                            <?php endif; ?>

                                            <?php if ( $project_status ) : ?>
                                                <span class="archive-project-status">
                                                    <?php echo esc_html( $project_status ); ?>
                                                </span>
                                            <?php endif; ?>

                                        </div>

                                        <?php if ( ! empty( $technology_list ) ) : ?>

                                            <div class="archive-project-technologies">

                                                <?php foreach ( $technology_list as $technology ) : ?>

                                                    <span class="archive-project-tech">
                                                        <?php echo esc_html( $technology ); ?>
                                                    </span>

                                                <?php endforeach; ?>

                                            </div>

                                        <?php endif; ?>

                                    </div>

                                    <span
                                        class="archive-project-arrow"
                                        aria-hidden="true"
                                    >
                                        &rarr;
                                    </span>

                                </div>

                            </a>

                        </article>

                    <?php endwhile; ?>

                </div>

                <div
                    class="work-search-empty"
                    id="forge-search-empty"
                    hidden
                >

                    <span class="section-label">NO MATCHES</span>

                    <h2>No projects found.</h2>

                    <p>
                        Try another search term or clear your search
                        to explore the collection.
                    </p>

                </div>

                <nav
                    class="work-archive-pagination"
                    id="forge-project-pagination"
                    aria-label="Project pages"
                >

                    <?php
                    the_posts_pagination(
                        array(
                            'mid_size'  => 1,
                            'prev_text' => '&larr; Previous',
                            'next_text' => 'Next &rarr;',
                        )
                    );
                    ?>

                </nav>

            <?php else : ?>

                <div class="work-archive-empty">

                    <span class="section-label">THE COLLECTION</span>

                    <h2>Projects are on their way.</h2>

                    <p>
                        We're preparing the next collection of
                        digital products and experiments.
                    </p>

                </div>

            <?php endif; ?>

        </div>
    </section>

</main>

<?php
get_footer();

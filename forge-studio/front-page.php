<?php
/**
 * FORGE Studio — Editorial Homepage.
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

get_header();
?>

<main id="main-content" class="forge-homepage">

    <!-- HERO -->
    <section class="forge-hero" id="top">
        <div class="container forge-hero-layout">

            <div class="forge-hero-copy">
                <div class="hero-eyebrow">
                    <span class="status-dot"></span>
                    INDEPENDENT DIGITAL PRODUCT STUDIO
                </div>

                <h1>
                    Ideas deserve<br>
                    <span class="hero-serif">to become</span><br>
                    <span class="hero-italic">real.</span>
                </h1>

                <div class="hero-description-wrap">
                    <p class="hero-description">
                        We turn ambitious ideas into thoughtful digital
                        experiences through strategy, design and
                        engineering.
                    </p>

                    <a class="hero-cta" href="#work">
                        Explore selected work
                        <span aria-hidden="true">↗</span>
                    </a>
                </div>
            </div>

            <div
    class="hero-composition"
    role="img"
    aria-label="Abstract visual representing FORGE's digital product design and engineering approach">

                <div class="hero-image-backdrop">
                    <div class="hero-backdrop-orbit orbit-one"></div>
                    <div class="hero-backdrop-orbit orbit-two"></div>
                    <div class="hero-backdrop-center">F.</div>
                    <span class="hero-backdrop-caption">IDEAS IN MOTION · 001</span>
                </div>

                <div class="hero-floating-card hero-card-top">
                    <span class="floating-card-label">THE APPROACH</span>
                    <strong>Think clearly.<br>Build intentionally.</strong>
                    <span class="floating-card-index">01 — 03</span>
                </div>

                <div class="hero-floating-card hero-card-bottom">
                    <span class="floating-card-label">CURRENT FOCUS</span>
                    <strong>Digital products<br>for what comes next.</strong>
                    <span class="floating-card-status">
                        <span class="status-dot"></span>
                        EXPLORING
                    </span>
                </div>

                <div class="hero-side-note">STRATEGY / DESIGN / ENGINEERING</div>
            </div>

        </div>

        <div class="container hero-bottom-line">
            <span>AN INDEPENDENT CREATIVE PRACTICE</span>
            <a href="#intro">SCROLL TO EXPLORE ↓</a>
            <span>EST. 2026</span>
        </div>
    </section>

    <!-- INTRODUCTION -->
    <section class="forge-intro" id="intro">
        <div class="container intro-grid">

            <div class="intro-side">
                <span class="section-label">01 / THE STUDIO</span>
                <span class="intro-index">A DIFFERENT WAY TO BUILD</span>
            </div>

            <div class="intro-main">
                <h2>
                    The future isn't<br>
                    something we wait for.
                    <span>It's something we build.</span>
                </h2>

                <div class="intro-bottom">
                    <p>
                        Great digital products begin with curiosity.
                        They grow through thoughtful design, clear
                        decisions and engineering that solves
                        meaningful problems.
                    </p>

                    <span class="intro-mark">F.</span>
                </div>
            </div>

        </div>
    </section>

    <!-- SERVICES -->
    <section class="forge-services" id="services">
        <div class="container">

            <div class="section-heading">
                <div>
                    <span class="section-label">02 / WHAT WE EXPLORE</span>
                    <h2>Thoughtful ideas.<br><em>Carefully made.</em></h2>
                </div>

                <p>
                    From the first sketch to the working product,
                    every detail should have a reason to exist.
                </p>
            </div>

            <div class="services-grid">

                <article class="service-card">
                    <div class="service-top">
                        <span>01</span>
                        <span aria-hidden="true">↗</span>
                    </div>
                    <div class="service-symbol">◎</div>
                    <h3>Product strategy</h3>
                    <p>
                        Finding the right problem, shaping the
                        opportunity and turning early ideas into
                        focused product direction.
                    </p>
                    <span class="service-tag">THINK / DEFINE</span>
                </article>

                <article class="service-card">
                    <div class="service-top">
                        <span>02</span>
                        <span aria-hidden="true">↗</span>
                    </div>
                    <div class="service-symbol">⌘</div>
                    <h3>Digital experiences</h3>
                    <p>
                        Designing thoughtful interfaces and
                        responsive web experiences that feel
                        intuitive and distinctive.
                    </p>
                    <span class="service-tag">DESIGN / EXPERIENCE</span>
                </article>

                <article class="service-card">
                    <div class="service-top">
                        <span>03</span>
                        <span aria-hidden="true">↗</span>
                    </div>
                    <div class="service-symbol">⌁</div>
                    <h3>Web engineering</h3>
                    <p>
                        Building custom websites, applications,
                        WordPress experiences and useful
                        developer tools.
                    </p>
                    <span class="service-tag">ENGINEER / BUILD</span>
                </article>

                <article class="service-card">
                    <div class="service-top">
                        <span>04</span>
                        <span aria-hidden="true">↗</span>
                    </div>
                    <div class="service-symbol">✳</div>
                    <h3>AI & automation</h3>
                    <p>
                        Exploring practical AI integrations,
                        intelligent workflows and new ways
                        to make software useful.
                    </p>
                    <span class="service-tag">EXPERIMENT / EVOLVE</span>
                </article>

            </div>
        </div>
    </section>

    <!-- SELECTED WORK -->
    <section class="forge-work" id="work">
        <div class="container">

            <div class="work-heading">
                <div>
                    <span class="section-label">03 / SELECTED WORK</span>
                    <h2>Made with<br><em>intention.</em></h2>
                </div>

                <div class="work-heading-aside">
                    <p>
                        A collection of digital products,
                        experiments and ideas brought to life.
                    </p>

                    <a href="<?php echo esc_url( get_post_type_archive_link( 'forge_project' ) ); ?>">
                        VIEW ALL PROJECTS <span aria-hidden="true">↗</span>
                    </a>
                </div>
            </div>

            <?php
            $forge_projects = new WP_Query(
                array(
                    'post_type'           => 'forge_project',
                    'post_status'         => 'publish',
                    'posts_per_page'      => 4,
                    'orderby'             => 'date',
                    'order'               => 'DESC',
                    'ignore_sticky_posts' => true,
                )
            );
            ?>

            <div class="work-grid">

                <?php if ( $forge_projects->have_posts() ) : ?>

                    <?php
                    $project_index = 0;
                    ?>

                    <?php while ( $forge_projects->have_posts() ) : ?>
                        <?php
                        $forge_projects->the_post();
                        $project_index++;
                        ?>

                        <article <?php post_class( 'work-card work-card-' . $project_index ); ?>>

                            <a class="work-card-link" href="<?php the_permalink(); ?>">

                                <div class="work-visual">

                                    <?php if ( has_post_thumbnail() ) : ?>

                                        <?php
                                        the_post_thumbnail(
                                            'large',
                                            array(
                                                'class'   => 'work-featured-image',
                                                'loading' => 'lazy',
                                            )
                                        );
                                        ?>

                                    <?php else : ?>

                                        <div class="work-placeholder">
                                            <span><?php echo esc_html( strtoupper( substr( get_the_title(), 0, 1 ) ) ); ?></span>
                                        </div>

                                    <?php endif; ?>

                                    <span class="work-overlay-label">
                                        PROJECT / <?php echo esc_html( str_pad( (string) $project_index, 2, '0', STR_PAD_LEFT ) ); ?>
                                    </span>

                                    <span class="work-overlay-arrow" aria-hidden="true">↗</span>

                                </div>

                                <div class="work-info">
                                    <div>
                                        <span class="work-category-label">DIGITAL PRODUCT / EXPERIMENT</span>
                                        <h3><?php the_title(); ?></h3>

                                        <p>
                                            <?php
                                            if ( has_excerpt() ) {
                                                echo esc_html( get_the_excerpt() );
                                            } else {
                                                echo esc_html( 'A digital product built through experimentation and engineering.' );
                                            }
                                            ?>
                                        </p>
                                    </div>

                                    <span class="work-info-arrow" aria-hidden="true">↗</span>
                                </div>

                            </a>

                        </article>

                    <?php endwhile; ?>

                <?php else : ?>

                    <div class="work-empty">
                        <span class="section-label">THE NEXT CHAPTER</span>
                        <h3>Something is taking shape.</h3>
                        <p>
                            New projects and experiments will appear here.
                        </p>
                    </div>

                <?php endif; ?>

                <?php wp_reset_postdata(); ?>

            </div>

            <p class="work-disclaimer">
                Selected portfolio demonstrations and independent product experiments.
                Not presented as commissioned client projects.
            </p>

        </div>
    </section>

    <!-- PROCESS -->
    <section class="forge-process" id="process">
        <div class="container">

            <div class="process-heading">
                <span class="section-label">04 / THE PROCESS</span>
                <h2>From possibility<br>to <em>something real.</em></h2>
            </div>

            <div class="process-list">

                <article class="process-item">
                    <span class="process-number">01</span>
                    <div>
                        <h3>Discover</h3>
                        <p>Understand the problem. Find the opportunity.</p>
                    </div>
                    <span class="process-arrow">↗</span>
                </article>

                <article class="process-item">
                    <span class="process-number">02</span>
                    <div>
                        <h3>Shape</h3>
                        <p>Give the idea direction, structure and purpose.</p>
                    </div>
                    <span class="process-arrow">↗</span>
                </article>

                <article class="process-item">
                    <span class="process-number">03</span>
                    <div>
                        <h3>Build</h3>
                        <p>Turn thoughtful design into working software.</p>
                    </div>
                    <span class="process-arrow">↗</span>
                </article>

                <article class="process-item">
                    <span class="process-number">04</span>
                    <div>
                        <h3>Refine</h3>
                        <p>Test, improve and prepare for what's next.</p>
                    </div>
                    <span class="process-arrow">↗</span>
                </article>

            </div>
        </div>
    </section>

    <!-- CONTACT -->
    <section class="forge-contact" id="contact">
        <div class="container contact-inner">

            <span class="section-label">05 / START A CONVERSATION</span>

            <div class="contact-layout">
                <h2>
                    Have an idea<br>
                    <em>worth making?</em>
                </h2>

                <div class="contact-copy">
                    <p>
                        Every meaningful product begins somewhere.
                        Let's start with a conversation about what
                        you're imagining.
                    </p>

                    <a class="contact-cta" href="<?php echo esc_url( home_url( '/contact/' ) ); ?>">
                        Get in touch
                        <span aria-hidden="true">↗</span>
                    </a>
                </div>
            </div>

            <div class="contact-bottom">
                <span>GOOD IDEAS ARE WORTH BUILDING.</span>
                <span>FORGE STUDIO / 2026</span>
            </div>

        </div>
    </section>

</main>

<?php get_footer(); ?>

<?php
/**
 * Template Name: خدمات (Services)
 *
 * WEBHODA Services Page Template.
 *
 * Structure: dedicated page hero (navy, title from the page editor,
 * subtitle from the page excerpt), the shared services cards grid, any
 * content the owner adds in the editor, and the final CTA section.
 *
 * TECH-004: the page title/excerpt/content stay editable in WP admin.
 * CONTENT-002: service readiness classification remains with the owner;
 * no invented readiness is displayed. BRAND-004: no invented claims.
 */

get_header();

if ( ! function_exists( 'webhoda_get_services' ) ) {
    require_once get_template_directory() . '/inc/services-data.php';
}
?>

<main id="site-content" class="site-page services-page">

    <?php while ( have_posts() ) : the_post(); ?>

        <!-- Page hero -->
        <section class="services-page-hero webhoda-frame">

            <div class="container services-page-hero-inner">

                <h1 class="webhoda-section-heading services-page-title">
                    <?php the_title(); ?>
                </h1>

                <?php if ( has_excerpt() ) : ?>

                    <p class="services-page-subtitle">
                        <?php echo esc_html( get_the_excerpt() ); ?>
                    </p>

                <?php endif; ?>

            </div>

        </section>


        <!-- Shared services grid -->
        <section class="services-page-grid-section webhoda-ornament-field" aria-label="<?php echo esc_attr__( 'فهرست خدمات', 'agency-theme' ); ?>">

            <div class="container">

                <?php get_template_part( 'template-parts/home/services-cards' ); ?>

            </div>

        </section>


        <!-- Owner-editable content -->
        <?php if ( trim( get_the_content() ) !== '' ) : ?>

            <div class="container page-content services-page-content">

                <?php the_content(); ?>

            </div>

        <?php endif; ?>

    <?php endwhile; ?>


    <!-- Final CTA (same component as the homepage) -->
    <?php get_template_part( 'template-parts/home/cta' ); ?>

</main>

<?php
get_footer();

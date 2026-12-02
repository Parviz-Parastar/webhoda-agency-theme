<?php
/**
 * Title: WEBHODA — Hero
 * Slug: agency-theme/hero
 * Categories: featured
 * Viewport Width: 1440
 * Inserter: true
 */
?>

<!-- wp:group {"tagName":"section","anchor":"hero","className":"hero-section","layout":{"type":"default"}} -->
<section id="hero" class="wp-block-group hero-section">

    <!-- wp:group {"className":"hero-architecture","layout":{"type":"default"}} -->
    <div class="wp-block-group hero-architecture">

        <!-- wp:shortcode -->
        [webhoda_hero_image]
        <!-- /wp:shortcode -->

        <!-- wp:group {"className":"hero-overlay","layout":{"type":"default"}} -->
        <div class="wp-block-group hero-overlay">

            <!-- wp:group {"className":"hero-central-content","layout":{"type":"default"}} -->
            <div class="wp-block-group hero-central-content">

                <!-- wp:group {"className":"hero-brand","layout":{"type":"default"}} -->
                <div class="wp-block-group hero-brand">

                    <!-- wp:paragraph {"className":"hero-brand-name"} -->
                    <p class="hero-brand-name"><a href="/">WEBHODA</a></p>
                    <!-- /wp:paragraph -->

                    <!-- wp:paragraph {"className":"hero-brand-persian"} -->
                    <p class="hero-brand-persian"><a href="/">وب هُدیٰ</a></p>
                    <!-- /wp:paragraph -->

                </div>
                <!-- /wp:group -->

                <!-- wp:heading {"level":1,"className":"hero-title"} -->
                <h1 class="wp-block-heading hero-title">رشد هوشمند کسب‌وکار</h1>
                <!-- /wp:heading -->

                <!-- wp:paragraph {"className":"hero-description"} -->
                <p class="hero-description">راهکارهای دیجیتال برای توسعه پایدار کسب‌وکار شما</p>
                <!-- /wp:paragraph -->

                <!-- wp:group {"className":"hero-actions","layout":{"type":"default"}} -->
                <div class="wp-block-group hero-actions">

                    <!-- wp:paragraph {"className":"hero-button hero-button-primary"} -->
                    <p class="hero-button hero-button-primary"><a href="/contact/">شروع همکاری</a></p>
                    <!-- /wp:paragraph -->

                    <!-- wp:paragraph {"className":"hero-button hero-button-secondary"} -->
                    <p class="hero-button hero-button-secondary"><a href="<?php echo esc_url( wp_make_link_relative( webhoda_get_services_url() ) ); ?>">آشنایی با خدمات</a></p>
                    <!-- /wp:paragraph -->

                </div>
                <!-- /wp:group -->

            </div>
            <!-- /wp:group -->

        </div>
        <!-- /wp:group -->

    </div>
    <!-- /wp:group -->

</section>
<!-- /wp:group -->
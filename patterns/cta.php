<?php
/**
 * Title: WEBHODA — Final CTA
 * Slug: agency-theme/cta
 * Categories: featured
 * Viewport Width: 1200
 * Inserter: true
 */
?>

<!-- wp:group {"tagName":"section","anchor":"cta","className":"cta-section","layout":{"type":"default"}} -->
<section id="cta" class="wp-block-group cta-section">

    <!-- wp:group {"className":"container cta-inner","layout":{"type":"default"}} -->
    <div class="wp-block-group container cta-inner">

        <!-- wp:heading {"level":2,"className":"cta-title"} -->
        <h2 class="wp-block-heading cta-title">آماده بررسی مسیر رشد کسب‌وکار خود هستید؟</h2>
        <!-- /wp:heading -->

        <!-- wp:paragraph {"className":"cta-text"} -->
        <p class="cta-text">از طریق فرم تماس، نیاز و هدف کسب‌وکار خود را مطرح کنید؛ در پاسخ، مسیر مناسب برای بررسی و گفت‌وگو پیشنهاد می‌شود.</p>
        <!-- /wp:paragraph -->

        <!-- wp:group {"className":"cta-actions","layout":{"type":"default"}} -->
        <div class="wp-block-group cta-actions">

            <!-- wp:paragraph {"className":"cta-button cta-button-primary"} -->
            <p class="cta-button cta-button-primary"><a href="/contact/">شروع همکاری</a></p>
            <!-- /wp:paragraph -->

            <!-- wp:paragraph {"className":"cta-button cta-button-secondary"} -->
            <p class="cta-button cta-button-secondary"><a href="<?php echo esc_url( wp_make_link_relative( webhoda_get_services_url() ) ); ?>">آشنایی با خدمات</a></p>
            <!-- /wp:paragraph -->

        </div>
        <!-- /wp:group -->

    </div>
    <!-- /wp:group -->

</section>
<!-- /wp:group -->
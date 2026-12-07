<?php

if (!defined('ABSPATH')) {
    exit;
}

get_header();

?>

<main class="shop-page">

    <div class="shop-container">

        <header class="shop-header">
            <h1><?php woocommerce_page_title(); ?></h1>
        </header>

        <div class="shop-layout">

            <aside class="shop-sidebar">
                <?php if (is_active_sidebar('main-sidebar')): ?>
                    <?php dynamic_sidebar('main-sidebar'); ?>
                <?php endif; ?>
            </aside>

            <div class="shop-content">
                <?php woocommerce_content(); ?>
            </div>

        </div>

    </div>

</main>

<?php

get_footer();
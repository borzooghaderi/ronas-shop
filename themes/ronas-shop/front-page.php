<?php
if (!defined('ABSPATH'))
    exit;

get_header();
?>

<main class="home-page">

    <!-- Hero Section -->
    <section class="home-hero">

        <div class="hero-content">
            <span class="hero-eyebrow">WELCOME TO RONAS</span>

            <h1>Find Your Everyday Style</h1>

            <p>
                Discover quality products designed
                for comfort, style and everyday life.
            </p>

            <a href="<?php echo esc_url(wc_get_page_permalink('shop')); ?>" class="hero-button">
                Shop Now
            </a>
        </div>

    </section>

    <!-- Product Categories -->
    <section class="home-categories">

        <div class="section-header">
            <h2>Shop by Category</h2>
            <p>Explore our collections</p>
        </div>

        <?php echo do_shortcode('[product_categories number="4" columns="4"]'); ?>

    </section>

    <!-- Featured Products -->

    <?php
    $featured_products = wc_get_products(array(
        'featured' => true,
        'limit' => 4,
        'stock_status' => 'instock'
    ));

    if ($featured_products) {
        echo '<section class="home-featured">';
        echo '<div class="section-header">';
        echo '<h2>Featured Products</h2>';
        echo '<p>See Our Featured Products</p>';
        echo '</div>';
        echo '<div class="featured-cards">';
        foreach ($featured_products as $product) {
            echo '<div class="custom-card">';
            echo wp_kses_post($product->get_image());
            echo '<h3>' . esc_html($product->get_name()) . '</h3>';
            echo wp_kses_post($product->get_price_html());
            echo '<a href="' . esc_url($product->get_permalink()) . '">See  Product</a>';
            echo '</div>';
        }
        echo '</div>';
        echo '</section>';
    }

    ?>

    <!-- Promotion Products -->
    <?php
    $promo_title = get_theme_mod('ronas_promo_title', 'Winter Sale – 20% Off');
    $promo_text = get_theme_mod('ronas_promo_text', 'Buy winter clothes earlier to give more benefit');
    $promo_button = get_theme_mod('ronas_promo_button_text', 'Buy featured items');
    $promo_link = get_theme_mod('ronas_promo_button_url') ?: wc_get_page_permalink('shop');

    if ($promo_title) {

        echo '<section class="home-promo">';
        echo '<h3>' . esc_html($promo_title) . '</h3>';
        echo '<p class="promo-text">' . nl2br(esc_html($promo_text)) . '</p>';
        echo '<a class="promo-button" href="' . esc_url($promo_link) . '">' . esc_html($promo_button) . '</a>';
        echo '</section>';

    }

    ?>

    <!-- Latest Products -->
    <section class="home-products">

        <div class="section-header">
            <h2>Latest Products</h2>
            <p>Discover our latest collection</p>
        </div>

        <?php echo do_shortcode('[products limit="4" columns="4" orderby="date" order="DESC"]'); ?>

    </section>

</main>

<?php get_footer(); ?>
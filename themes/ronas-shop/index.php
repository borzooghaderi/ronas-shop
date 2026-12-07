<?php

if (!defined('ABSPATH')) {
    exit;
}

get_header();

?>

<main>

    <?php if (is_active_sidebar('main-sidebar')): ?>

        <aside class="sidebar">
            <?php dynamic_sidebar('main-sidebar'); ?>
        </aside>

    <?php endif; ?>

    <?php if (have_posts()): ?>
        <?php while (have_posts()):
            the_post(); ?>

            <?php get_template_part('template-parts/content-excerpt'); ?>

        <?php endwhile; ?>

        <?php the_posts_pagination(); ?>

    <?php else: ?>
        <p>No content found.</p>
    <?php endif; ?>

</main>

<?php

get_footer();
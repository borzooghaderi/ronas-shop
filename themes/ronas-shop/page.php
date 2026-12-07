<?php

if (!defined('ABSPATH')) {
    exit;
}

get_header();

?>

<main>

    <?php if (have_posts()): ?>

        <?php while (have_posts()):
            the_post(); ?>

            <?php get_template_part('template-parts/content'); ?>

        <?php endwhile; ?>

    <?php endif; ?>

</main>

<?php

get_footer();
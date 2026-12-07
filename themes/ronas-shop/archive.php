<?php

if (!defined('ABSPATH')) {
    exit;
}

get_header();

?>

<main>

    <h1>
        <?php the_archive_title(); ?>
    </h1>

    <?php if (have_posts()): ?>

        <?php while (have_posts()):
            the_post(); ?>

            <?php get_template_part('template-parts/content-excerpt'); ?>

        <?php endwhile; ?>

        <?php the_posts_pagination(); ?>

    <?php else: ?>

        <p>No posts found.</p>

    <?php endif; ?>

</main>

<?php

get_footer();
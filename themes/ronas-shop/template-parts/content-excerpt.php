<article>

    <h2>
        <a href="<?php the_permalink(); ?>">
            <?php the_title() ?>
        </a>
    </h2>

    <p>
        Categories:
        <?php the_category(', '); ?>
    </p>

    <div>
        <?php the_excerpt() ?>
    </div>

</article>
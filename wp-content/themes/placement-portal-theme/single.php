<?php get_header(); ?>

<!--========= SINGLE POST =========-->

<main class="container">

    <?php

    //========= WORDPRESS LOOP =========//

    if (have_posts()) :

        while (have_posts()) :

            the_post();

    ?>

            <article class="single-post">

                <!--========= POST TITLE =========-->

                <h1><?php the_title(); ?></h1>

                <!--========= POST INFORMATION =========-->

                <div class="post-meta">

                    <span>
                        Published on:
                        <?php echo esc_html(get_the_date()); ?>
                    </span>

                    <span>
                        Author:
                        <?php echo esc_html(get_the_author()); ?>
                    </span>

                </div>

                <!--========= FEATURED IMAGE =========-->

                <?php if (has_post_thumbnail()) : ?>

                    <div class="post-image">

                        <?php the_post_thumbnail('large'); ?>

                    </div>

                <?php endif; ?>

                <!--========= POST CONTENT =========-->

                <div class="post-content">

                    <?php the_content(); ?>

                </div>

            </article>

    <?php

        endwhile;

    else :

        echo '<p>Post not found.</p>';

    endif;

    ?>

</main>

<?php get_footer(); ?>
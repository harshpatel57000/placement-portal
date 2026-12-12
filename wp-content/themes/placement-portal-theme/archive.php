<?php get_header(); ?>

<!--========= ARCHIVE PAGE =========-->

<main class="container">

    <section class="archive-section">

        <h1>
            <?php the_archive_title(); ?>
        </h1>

        <?php

        //========= WORDPRESS LOOP =========//

        if (have_posts()) :

            while (have_posts()) :

                the_post();

        ?>

                <article class="archive-card">

                    <h2>

                        <a href="<?php echo esc_url(get_permalink()); ?>">

                            <?php the_title(); ?>

                        </a>

                    </h2>

                    <p class="post-date">

                        Published:
                        <?php echo esc_html(get_the_date()); ?>

                    </p>

                    <div class="post-excerpt">

                        <?php the_excerpt(); ?>

                    </div>

                </article>

        <?php

            endwhile;

            the_posts_pagination();

        else :

            echo '<p>No posts found.</p>';

        endif;

        ?>

    </section>

</main>

<?php get_footer(); ?>
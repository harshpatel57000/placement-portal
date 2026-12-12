<?php get_header(); ?>

<!--========= SEARCH RESULTS =========-->

<main class="container">

    <section class="search-section">

        <h1>
            Search Results for:
            <?php echo esc_html(get_search_query()); ?>
        </h1>

        <?php

        //========= WORDPRESS LOOP =========//

        if (have_posts()) :

            while (have_posts()) :

                the_post();

        ?>

                <article class="search-card">

                    <h2>

                        <a href="<?php echo esc_url(get_permalink()); ?>">

                            <?php the_title(); ?>

                        </a>

                    </h2>

                    <p>
                        <?php echo esc_html(get_the_date()); ?>
                    </p>

                    <div>

                        <?php the_excerpt(); ?>

                    </div>

                </article>

        <?php

            endwhile;

            the_posts_pagination();

        else :

        ?>

            <p>No results found. Try another search.</p>

        <?php endif; ?>

    </section>

</main>

<?php get_footer(); ?>
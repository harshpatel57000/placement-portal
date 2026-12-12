<?php get_header(); ?>

<!--========= PAGE CONTENT =========-->

<main class="container">

    <?php

    //========= WORDPRESS LOOP =========//

    if (have_posts()) :

        while (have_posts()) :

            the_post();

    ?>

            <article class="page-content">

                <!--========= PAGE TITLE =========-->

                <h1><?php the_title(); ?></h1>

                <!--========= PAGE DESCRIPTION =========-->

                <div class="page-description">

                    <?php the_content(); ?>

                </div>

            </article>

    <?php

        endwhile;

    else :

        echo '<p>No page content found.</p>';

    endif;

    ?>

</main>

<?php get_footer(); ?>
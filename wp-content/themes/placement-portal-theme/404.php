<?php get_header(); ?>

<!--========= 404 ERROR PAGE =========-->

<main class="container">

    <section class="error-section">

        <h1>404</h1>

        <h2>Page Not Found!</h2>

        <p>
            Sorry, the page you are looking for
            does not exist or has been moved.
        </p>

        <a href="<?php echo esc_url(home_url('/')); ?>"
           class="hero-button">

            Back to Homepage

        </a>

    </section>

</main>

<?php get_footer(); ?>
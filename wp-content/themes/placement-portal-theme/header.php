
<!DOCTYPE html>
<html <?php language_attributes(); ?>>

<head>

    <meta charset="<?php bloginfo('charset'); ?>">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <?php wp_head(); ?>

</head>

<body <?php body_class(); ?>>

<?php wp_body_open(); ?>

<!--========= HEADER =========-->

<header class="main-header">

    <div class="container">

        <h2>Placement Portal</h2>

        <nav>
            <a href="<?php echo esc_url(home_url('/')); ?>">Home</a>
            <a href="#">About</a>
            <a href="#">Students</a>
            <a href="#">Recruiters</a>
            <a href="#">Contact</a>
        </nav>

    </div>

</header>

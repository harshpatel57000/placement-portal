<!DOCTYPE html>
<html <?php language_attributes(); ?>>

<head>
    <meta charset="<?php bloginfo('charset'); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <?php wp_head(); ?>
</head>

<body <?php body_class(); ?>>

<?php wp_body_open(); ?>

<!--========= CAMPUSBRIDGE HEADER =========-->

<header class="main-header">

    <div class="design-box">

    <div class="container header-container">

        <!--========= LOGO =========-->

        <div class="site-branding">

            <?php if (has_custom_logo()) : ?>

                <?php the_custom_logo(); ?>

            <?php else : ?>

                <a href="<?php echo esc_url(home_url('/')); ?>">
                    <span class="brand-name">CampusBridge</span>
                </a>

            <?php endif; ?>

        </div>

        <!--========= NAVIGATION =========-->

        <nav class="main-navigation">

            <?php
            wp_nav_menu(array(
                'theme_location' => 'primary-menu',
                'container'      => false,
                'fallback_cb'    => false,
            ));
            ?>

        </nav>

        <!--========= LOGIN BUTTON =========-->

        <div class="header-actions">

            <a href="<?php echo esc_url(wp_login_url()); ?>"
               class="header-login-button">
                Login
            </a>

        </div>

    </div>

    </div>

</header>
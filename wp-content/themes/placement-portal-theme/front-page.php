<?php get_header(); ?>

<!--========= CAMPUSBRIDGE HERO SECTION =========-->

<section class="hero-section">

    <div class="container hero-container">

        <!--========= LEFT CONTENT =========-->

        <div class="hero-content">

            <span class="hero-label">
                COLLEGE PLACEMENT PORTAL
            </span>

            <h1>
                Build Your Future.
                <span>Discover Opportunities.</span>
            </h1>

            <p>
                CampusBridge connects talented students with recruiters.
                Create your professional profile, showcase your skills
                and discover career opportunities.
            </p>

            <div class="hero-buttons">

                <a href="#" class="hero-primary-button">
                    Explore Opportunities
                </a>

                <a href="#" class="hero-secondary-button">
                    Learn More
                </a>

            </div>

            <div class="hero-trust-text">
                Connecting Students, Colleges and Recruiters.
            </div>

        </div>

        <!--========= RIGHT CONTENT =========-->

        <div class="hero-visual">

            <div class="hero-card">

                <div class="hero-card-header">
                    <span>Placement Overview</span>
                    <span class="status-badge">Active</span>
                </div>

                <div class="hero-card-body">

                    <div class="hero-stat">
                        <span class="stat-number">500+</span>
                        <span class="stat-label">Registered Students</span>
                    </div>

                    <div class="hero-stat">
                        <span class="stat-number">50+</span>
                        <span class="stat-label">Recruiters</span>
                    </div>

                    <div class="hero-stat">
                        <span class="stat-number">300+</span>
                        <span class="stat-label">Verified Profiles</span>
                    </div>

                </div>

                <div class="hero-card-footer">
                    Your career journey starts here.
                </div>

            </div>

        </div>

    </div>

</section>


<!--========= HOMEPAGE FEATURES =========-->

<main class="container">

    <section class="features" id="features">

        <h2>Everything You Need to Build Your Career</h2>

        <p class="features-description">
            A single platform to manage student profiles,
            resume verification and recruiter connections.
        </p>

        <div class="feature-list">

            <div class="feature-card">
                <h3>Student Profiles</h3>
                <p>
                    Create professional profiles with skills,
                    CGPA, certifications and project links.
                </p>
            </div>

            <div class="feature-card">
                <h3>Resume Verification</h3>
                <p>
                    Placement coordinators review and verify
                    student resumes.
                </p>
            </div>

            <div class="feature-card">
                <h3>Recruiter Search</h3>
                <p>
                    Recruiters discover suitable candidates
                    using skills and CGPA filters.
                </p>
            </div>

        </div>

    </section>

    <!--========= HOW CAMPUSBRIDGE WORKS =========-->

<section class="how-it-works">

    <div class="section-heading">

        <span class="section-label">SIMPLE PROCESS</span>

        <h2>How CampusBridge Works</h2>

        <p>
            A simple process connecting students with career opportunities.
        </p>

    </div>

    <div class="steps-container">

        <!--========= STEP 1 =========-->

        <div class="step-card">

            <div class="step-number">01</div>

            <h3>Create Your Profile</h3>

            <p>
                Students register and create their professional
                profiles with academic details, skills and projects.
            </p>

        </div>

        <!--========= STEP 2 =========-->

        <div class="step-card">

            <div class="step-number">02</div>

            <h3>Get Your Resume Verified</h3>

            <p>
                The college placement coordinator reviews
                student information and verifies their resumes.
            </p>

        </div>

        <!--========= STEP 3 =========-->

        <div class="step-card">

            <div class="step-number">03</div>

            <h3>Connect With Recruiters</h3>

            <p>
                Recruiters discover verified student profiles
                and identify candidates for suitable opportunities.
            </p>

        </div>

    </div>

</section>


<!--========= LATEST ANNOUNCEMENTS =========-->

<section class="announcements-section">

    <div class="section-heading">

        <span class="section-label">CAMPUS UPDATES</span>

        <h2>Latest News & Announcements</h2>

        <p>
            Stay updated with the latest placement activities
            and opportunities from your college.
        </p>

    </div>

    <div class="announcements-grid">

        <?php

        // Fetch the latest three published posts
        $announcement_query = new WP_Query(array(
            'post_type'      => 'post',
            'posts_per_page' => 3,
            'post_status'    => 'publish'
        ));

        if ($announcement_query->have_posts()) :

            while ($announcement_query->have_posts()) :

                $announcement_query->the_post();

        ?>

                <article class="announcement-card">

                    <?php if (has_post_thumbnail()) : ?>

                        <div class="announcement-image">
                            <a href="<?php the_permalink(); ?>">
                                <?php the_post_thumbnail('medium'); ?>
                            </a>
                        </div>

                    <?php endif; ?>

                    <div class="announcement-content">

                        <span class="announcement-date">
                            <?php echo esc_html(get_the_date()); ?>
                        </span>

                        <h3>
                            <a href="<?php the_permalink(); ?>">
                                <?php the_title(); ?>
                            </a>
                        </h3>

                        <p>
                            <?php echo esc_html(get_the_excerpt()); ?>
                        </p>

                        <a href="<?php the_permalink(); ?>"
                           class="announcement-link">
                            Read More →
                        </a>

                    </div>

                </article>

        <?php

            endwhile;

        else :

            echo '<p>No announcements available yet.</p>';

        endif;

        // Restore the original WordPress query
        wp_reset_postdata();

        ?>

    </div>

</section>

</main>

<?php get_footer(); ?>
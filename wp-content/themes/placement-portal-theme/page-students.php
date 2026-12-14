<?php
get_header();
?>

<!--========= STUDENTS HERO SECTION =========-->

<section class="students-hero">

    <div class="container students-hero-container">

        <div class="students-hero-content">

            <span class="students-label">
                FOR STUDENTS
            </span>

            <h1>
                Your Skills. Your Future. Your Opportunity.
            </h1>

            <p>
                Create your professional profile, showcase your skills,
                get your resume verified, and connect with recruiters
                through CampusBridge.
            </p>

            <a href="<?php echo esc_url(wp_login_url()); ?>"
               class="btn btn-primary">
                Get Started
            </a>

        </div>

    </div>

</section>


<!--========= WHY JOIN CAMPUSBRIDGE =========-->

<section class="students-benefits">

    <div class="container">

        <div class="section-heading">

            <span>STUDENT BENEFITS</span>

            <h2>Build Your Professional Identity</h2>

            <p>
                Everything you need to prepare for your career
                and placement journey.
            </p>

        </div>


        <div class="students-benefits-grid">

            <div class="student-benefit-card">

                <h3>Build Your Profile</h3>

                <p>
                    Add your academic details, CGPA, technical skills,
                    projects, certifications, and GitHub profile.
                </p>

            </div>


            <div class="student-benefit-card">

                <h3>Resume Verification</h3>

                <p>
                    Submit your resume and academic information
                    for verification by the college placement team.
                </p>

            </div>


            <div class="student-benefit-card">

                <h3>Discover Opportunities</h3>

                <p>
                    Explore placement opportunities and connect
                    with recruiters looking for candidates.
                </p>

            </div>


            <div class="student-benefit-card">

                <h3>Showcase Projects</h3>

                <p>
                    Highlight your practical experience through
                    academic projects and personal work.
                </p>

            </div>

        </div>

    </div>

</section>


<!--========= STUDENT REGISTRATION PROCESS =========-->

<section class="student-process">

    <div class="container">

        <div class="section-heading">

            <span>HOW IT WORKS</span>

            <h2>Your Placement Journey in 3 Steps</h2>

        </div>


        <div class="student-process-grid">

            <div class="process-card">

                <div class="process-number">01</div>

                <h3>Create Your Profile</h3>

                <p>
                    Register and complete your academic
                    and professional information.
                </p>

            </div>


            <div class="process-card">

                <div class="process-number">02</div>

                <h3>Get Verified</h3>

                <p>
                    Submit your resume and wait for
                    verification from the placement team.
                </p>

            </div>


            <div class="process-card">

                <div class="process-number">03</div>

                <h3>Connect With Recruiters</h3>

                <p>
                    Make your verified profile available
                    for eligible recruitment opportunities.
                </p>

            </div>

        </div>

    </div>

</section>


<!--========= STUDENT CTA SECTION =========-->

<section class="students-cta">

    <div class="container">

        <h2>Ready to Take the Next Step?</h2>

        <p>
            Start building your professional profile
            and prepare for your career journey.
        </p>

        <a href="<?php echo esc_url(wp_login_url()); ?>"
           class="btn btn-light">
            Student Login
        </a>

    </div>

</section>


<?php
get_footer();
?>
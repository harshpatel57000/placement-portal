<?php
get_header();
?>

<!--========= RECRUITERS HERO SECTION =========-->

<section class="recruiters-hero">

    <div class="container recruiters-hero-container">

        <div class="recruiters-hero-content">

            <span class="recruiters-label">
                FOR RECRUITERS
            </span>

            <h1>
                Find the Right Talent for Your Organization.
            </h1>

            <p>
                Discover skilled students, review verified academic
                profiles, and connect with emerging talent through
                CampusBridge.
            </p>

            <a href="<?php echo esc_url(wp_login_url()); ?>"
               class="btn btn-primary">
                Recruiter Login
            </a>

        </div>

    </div>

</section>


<!--========= RECRUITER BENEFITS =========-->

<section class="recruiter-benefits">

    <div class="container">

        <div class="section-heading">

            <span>WHY CAMPUSBRIDGE</span>

            <h2>Simplify Your Campus Recruitment</h2>

            <p>
                Access organized student information and make
                your recruitment process more efficient.
            </p>

        </div>


        <div class="recruiter-benefits-grid">

            <div class="recruiter-benefit-card">

                <h3>Discover Student Talent</h3>

                <p>
                    Explore student profiles and identify candidates
                    with relevant academic backgrounds and skills.
                </p>

            </div>


            <div class="recruiter-benefit-card">

                <h3>Verified Student Profiles</h3>

                <p>
                    Review student information and resumes
                    verified by the college placement team.
                </p>

            </div>


            <div class="recruiter-benefit-card">

                <h3>Find Suitable Candidates</h3>

                <p>
                    Search candidates using relevant criteria
                    such as skills and academic performance.
                </p>

            </div>


            <div class="recruiter-benefit-card">

                <h3>Organized Recruitment</h3>

                <p>
                    Manage candidate shortlists and organize
                    your recruitment activities efficiently.
                </p>

            </div>

        </div>

    </div>

</section>


<!--========= RECRUITMENT PROCESS =========-->

<section class="recruitment-process">

    <div class="container">

        <div class="section-heading">

            <span>HOW IT WORKS</span>

            <h2>Start Recruiting in Three Steps</h2>

        </div>


        <div class="recruitment-process-grid">

            <div class="recruitment-process-card">

                <div class="recruitment-number">01</div>

                <h3>Access the Portal</h3>

                <p>
                    Log in using your recruiter account
                    to access the student candidate directory.
                </p>

            </div>


            <div class="recruitment-process-card">

                <div class="recruitment-number">02</div>

                <h3>Explore Candidates</h3>

                <p>
                    Review verified student profiles and
                    identify candidates based on your requirements.
                </p>

            </div>


            <div class="recruitment-process-card">

                <div class="recruitment-number">03</div>

                <h3>Shortlist Students</h3>

                <p>
                    Select suitable candidates and coordinate
                    with the college placement team.
                </p>

            </div>

        </div>

    </div>

</section>


<!--========= RECRUITER CTA =========-->

<section class="recruiters-cta">

    <div class="container">

        <h2>Connect With Emerging Talent</h2>

        <p>
            Find potential candidates and build connections
            with the next generation of professionals.
        </p>

        <a href="<?php echo esc_url(wp_login_url()); ?>"
           class="btn btn-light">
            Access Recruiter Portal
        </a>

    </div>

</section>


<?php
get_footer();
?>
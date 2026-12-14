<?php
//========= FOOTER =========//
?>

<footer class="campus-footer">

    <div class="container footer-container">

        <!--========= BRAND INFORMATION =========-->

        <div class="footer-brand">

            <h2>CampusBridge</h2>

            <p>
                Connecting talented students with recruiters.
                Building career opportunities through verified
                student profiles and college placement activities.
            </p>

            <span class="footer-tagline">
                Connecting Talent With Opportunity.
            </span>

        </div>


        <!--========= QUICK LINKS =========-->

        <div class="footer-links">

            <h3>Quick Links</h3>

            <ul>
                <li>
                    <a href="<?php echo esc_url(home_url('/')); ?>">Home</a>
                </li>

                <li>
                    <a href="<?php echo esc_url(home_url('/about/')); ?>">About Us</a>
                </li>

                <li>
                    <a href="<?php echo esc_url(home_url('/students/')); ?>">Students</a>
                </li>

                <li>
                    <a href="<?php echo esc_url(home_url('/recruiters/')); ?>">Recruiters</a>
                </li>

                <li>
                    <a href="<?php echo esc_url(home_url('/contact/')); ?>">Contact</a>
                </li>
            </ul>

        </div>


        <!--========= PORTAL LINKS =========-->

        <div class="footer-links">

            <h3>Portal</h3>

            <ul>
                <li>
                    <a href="<?php echo esc_url(wp_login_url()); ?>">Student Login</a>
                </li>

                <li>
                    <a href="<?php echo esc_url(wp_login_url()); ?>">Recruiter Login</a>
                </li>

                <li>
                    <a href="<?php echo esc_url(wp_login_url()); ?>">Admin Login</a>
                </li>
            </ul>

        </div>


        <!--========= CONTACT INFORMATION =========-->

        <div class="footer-contact">

            <h3>Contact Us</h3>

            <p>College Placement Cell</p>

            <p>Email: harshpatel1152004@gmail.com</p>

            <p>Phone: +91 7984790465</p>

        </div>

    </div>


    <!--========= FOOTER BOTTOM =========-->

    <div class="footer-bottom">

        <div class="container">

            <p>
                &copy; <?php echo esc_html(wp_date('Y')); ?>
                CampusBridge. All rights reserved.
            </p>

        </div>

    </div>

</footer>

<?php wp_footer(); ?>

</body>
</html>
<?php

//========= PREVENT DIRECT ACCESS =========//

if (!defined('ABSPATH')) {
    exit;
}


//========= STUDENT DASHBOARD SHORTCODE =========//

function pp_student_dashboard() {

    //========= CHECK LOGIN =========//

    if (!is_user_logged_in()) {

        return '<p>Please <a href="' .
            esc_url(home_url('/student-login/')) .
            '">login</a> to access your dashboard.</p>';

    }


    //========= GET CURRENT USER =========//

    $user = wp_get_current_user();


    //========= CHECK STUDENT ROLE =========//

    if (!in_array('student', $user->roles, true)) {

        return '<p>You do not have permission to access this dashboard.</p>';

    }


    //========= GET DATABASE =========//

    global $wpdb;

    $table_name = $wpdb->prefix . 'pp_student_profiles';


    //========= FETCH STUDENT PROFILE =========//

    $student = $wpdb->get_row(

        $wpdb->prepare(

            "SELECT *
             FROM {$table_name}
             WHERE user_id = %d",

            $user->ID

        )

    );


    if (!$student) {

        return '<p>Student profile not found.</p>';

    }


    //========= FETCH RESUME STATUS =========//

    $resume_table = $wpdb->prefix . 'pp_resumes';

    $resume = $wpdb->get_row(

        $wpdb->prepare(

            "SELECT verification_status
             FROM {$resume_table}
             WHERE student_id = %d
             ORDER BY uploaded_at DESC
             LIMIT 1",

            $user->ID

        )

    );


    //========= DISPLAY DASHBOARD =========//

    ob_start();

    ?>

    <div class="pp-dashboard">

        <!--========= WELCOME SECTION =========-->

        <div class="pp-dashboard-header">

            <h2>
                Welcome, <?php echo esc_html($student->full_name); ?>
            </h2>

            <p>Manage your placement profile.</p>

        </div>


        <!--========= PROFILE INFORMATION =========-->

        <div class="pp-dashboard-card">

            <h3>Personal Information</h3>

            <p>
                <strong>Enrollment Number:</strong>
                <?php echo esc_html($student->enrollment_number); ?>
            </p>

            <p>
                <strong>Email:</strong>
                <?php echo esc_html($user->user_email); ?>
            </p>

            <p>
                <strong>Phone:</strong>
                <?php echo esc_html($student->phone); ?>
            </p>

            <p>
                <strong>Department:</strong>
                <?php echo esc_html($student->department); ?>
            </p>

            <p>
                <strong>Graduation Year:</strong>
                <?php echo esc_html($student->graduation_year); ?>
            </p>

            <p>
                <strong>CGPA:</strong>
                <?php echo esc_html($student->cgpa); ?>
            </p>

        </div>


        <!--========= PROFESSIONAL INFORMATION =========-->

        <div class="pp-dashboard-card">

            <h3>Professional Information</h3>

            <p>
                <strong>GitHub:</strong>

                <?php if ($student->github_url) : ?>

                    <a href="<?php echo esc_url($student->github_url); ?>"
                       target="_blank"
                       rel="noopener noreferrer">
                        View GitHub
                    </a>

                <?php else : ?>

                    Not added

                <?php endif; ?>

            </p>

            <p>
                <strong>LinkedIn:</strong>

                <?php if ($student->linkedin_url) : ?>

                    <a href="<?php echo esc_url($student->linkedin_url); ?>"
                       target="_blank"
                       rel="noopener noreferrer">
                        View LinkedIn
                    </a>

                <?php else : ?>

                    Not added

                <?php endif; ?>

            </p>

        </div>


        <!--========= VERIFICATION STATUS =========-->

        <div class="pp-dashboard-card">

            <h3>Verification Status</h3>

            <p>
                <strong>Profile:</strong>

                <?php echo esc_html($student->profile_status); ?>

            </p>

            <p>
                <strong>Resume:</strong>

                <?php

                echo esc_html(
                    $resume
                        ? $resume->verification_status
                        : 'Not uploaded'
                );

                ?>

            </p>

        </div>


        <!--========= LOGOUT =========-->

        <div class="pp-dashboard-actions">

            <a href="<?php echo esc_url(wp_logout_url(home_url('/student-login/'))); ?>">
                Logout
            </a>

        </div>

    </div>

    <?php

    return ob_get_clean();

}


add_shortcode(
    'placement_student_dashboard',
    'pp_student_dashboard'
);
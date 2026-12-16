<?php

//========= PREVENT DIRECT ACCESS =========//

if (!defined('ABSPATH')) {
    exit;
}


//========= STUDENT REGISTRATION SHORTCODE =========//

function pp_student_registration_form() {

    ob_start();

    ?>

    <div class="pp-registration-container">

        <h2>Student Registration</h2>

        <?php

        //========= DISPLAY SUCCESS OR ERROR =========//

        if (isset($_GET['registration_status'])) {

            if ($_GET['registration_status'] === 'success') {

                echo '<p>Registration successful! Check your email to set your password.</p>';

            } elseif ($_GET['registration_status'] === 'error') {

                echo '<p>Registration failed. Please check your information and try again.</p>';

            }

        }

        ?>

        <form method="POST"
              action="<?php echo esc_url(admin_url('admin-post.php')); ?>">

            <input type="hidden"
                   name="action"
                   value="pp_register_student">

            <?php wp_nonce_field('pp_student_registration', 'pp_registration_nonce'); ?>


            <!--========= PERSONAL DETAILS =========-->

            <h3>Personal Details</h3>

            <label>Full Name</label>

            <input type="text"
                   name="full_name"
                   required>


            <label>Email</label>

            <input type="email"
                   name="email"
                   required>


            <label>Phone</label>

            <input type="tel"
                   name="phone"
                   required>


            <!--========= ACADEMIC DETAILS =========-->

            <h3>Academic Details</h3>

            <label>Enrollment Number</label>

            <input type="text"
                   name="enrollment_number"
                   required>


            <label>Department</label>

            <input type="text"
                   name="department"
                   required>


            <label>Graduation Year</label>

            <input type="number"
                   name="graduation_year"
                   min="2020"
                   max="2100"
                   required>


            <label>CGPA</label>

            <input type="number"
                   name="cgpa"
                   min="0"
                   max="10"
                   step="0.01"
                   required>


            <!--========= PROFESSIONAL DETAILS =========-->

            <h3>Professional Details</h3>

            <label>GitHub URL</label>

            <input type="url"
                   name="github_url">


            <label>LinkedIn URL</label>

            <input type="url"
                   name="linkedin_url">


            <button type="submit">
                Register
            </button>

        </form>

    </div>

    <?php

    return ob_get_clean();

}

add_shortcode(
    'placement_student_registration',
    'pp_student_registration_form'
);


//========= HANDLE STUDENT REGISTRATION =========//

function pp_handle_student_registration() {

    //========= VERIFY NONCE =========//

    if (
        !isset($_POST['pp_registration_nonce']) ||
        !wp_verify_nonce(
            sanitize_text_field(wp_unslash($_POST['pp_registration_nonce'])),
            'pp_student_registration'
        )
    ) {

        wp_die('Security verification failed.');

    }


    //========= GET FORM DATA =========//

    $full_name = sanitize_text_field(
        wp_unslash($_POST['full_name'] ?? '')
    );

    $email = sanitize_email(
        wp_unslash($_POST['email'] ?? '')
    );

    $phone = sanitize_text_field(
        wp_unslash($_POST['phone'] ?? '')
    );

    $enrollment_number = sanitize_text_field(
        wp_unslash($_POST['enrollment_number'] ?? '')
    );

    $department = sanitize_text_field(
        wp_unslash($_POST['department'] ?? '')
    );

    $graduation_year = absint(
        $_POST['graduation_year'] ?? 0
    );

    $cgpa = isset($_POST['cgpa'])
        ? (float) wp_unslash($_POST['cgpa'])
        : -1;

    $github_url = esc_url_raw(
        wp_unslash($_POST['github_url'] ?? '')
    );

    $linkedin_url = esc_url_raw(
        wp_unslash($_POST['linkedin_url'] ?? '')
    );


    //========= VALIDATE REQUIRED FIELDS =========//

    if (
        empty($full_name) ||
        empty($email) ||
        empty($phone) ||
        empty($enrollment_number) ||
        empty($department) ||
        !is_email($email) ||
        $graduation_year < 2020 ||
        $graduation_year > 2100 ||
        $cgpa < 0 ||
        $cgpa > 10
    ) {

        pp_registration_redirect('error');

    }


    //========= CHECK STUDENT ROLE =========//

    if (!get_role('student')) {

        wp_die('Student role is not configured. Activate the plugin again.');

    }


    //========= GET WORDPRESS DATABASE =========//

    global $wpdb;

    $table_name = $wpdb->prefix . 'pp_student_profiles';


    //========= CHECK DUPLICATE EMAIL =========//

    if (email_exists($email)) {

        pp_registration_redirect('error');

    }


    //========= CHECK DUPLICATE ENROLLMENT =========//

    $existing_enrollment = $wpdb->get_var(
        $wpdb->prepare(
            "SELECT user_id
             FROM {$table_name}
             WHERE enrollment_number = %s",
            $enrollment_number
        )
    );

    if ($existing_enrollment) {

        pp_registration_redirect('error');

    }


    //========= CREATE WORDPRESS USER =========//

    $temporary_password = wp_generate_password(32, true, true);

    $user_id = wp_insert_user(array(

        'user_login'   => 'student_' . wp_generate_password(12, false, false),

        'user_email'   => $email,

        'user_pass'    => $temporary_password,

        'display_name' => $full_name,

        'role'         => 'student'

    ));


    if (is_wp_error($user_id)) {

        pp_registration_redirect('error');

    }


    //========= SAVE STUDENT PROFILE =========//

    $inserted = $wpdb->insert(

        $table_name,

        array(

            'user_id'          => $user_id,
            'enrollment_number' => $enrollment_number,
            'full_name'        => $full_name,
            'phone'            => $phone,
            'department'       => $department,
            'graduation_year'  => $graduation_year,
            'cgpa'             => $cgpa,
            'github_url'       => $github_url,
            'linkedin_url'     => $linkedin_url,
            'profile_status'   => 'pending'

        )

    );


    //========= ROLLBACK IF PROFILE INSERT FAILS =========//

    if (!$inserted) {

        require_once ABSPATH . 'wp-admin/includes/user.php';

        wp_delete_user($user_id);

        pp_registration_redirect('error');

    }


    //========= SEND PASSWORD SETUP EMAIL =========//

    wp_new_user_notification($user_id, null, 'user');


    //========= REDIRECT AFTER SUCCESS =========//

    pp_registration_redirect('success');

}

add_action(
    'admin_post_nopriv_pp_register_student',
    'pp_handle_student_registration'
);

add_action(
    'admin_post_pp_register_student',
    'pp_handle_student_registration'
);


//========= REGISTRATION REDIRECT =========//

function pp_registration_redirect($status) {

    $redirect_url = wp_get_referer();

    if (!$redirect_url) {

        $redirect_url = home_url('/student-registration/');

    }

    $redirect_url = remove_query_arg('registration_status', $redirect_url);

    $redirect_url = add_query_arg(
        'registration_status',
        $status,
        $redirect_url
    );

    wp_safe_redirect($redirect_url);

    exit;

}
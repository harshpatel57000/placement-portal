<?php

//========= PREVENT DIRECT ACCESS =========//

if (!defined('ABSPATH')) {
    exit;
}


//========= STUDENT LOGIN SHORTCODE =========//

function pp_student_login_form() {

    //========= CHECK EXISTING LOGIN =========//

    if (is_user_logged_in()) {

        return '<p>You are already logged in.</p>';

    }

    ob_start();

    ?>

    <div class="pp-login-container">

        <h2>Student Login</h2>

        <?php

        //========= DISPLAY LOGIN ERROR =========//

        if (isset($_GET['login_status']) &&
            $_GET['login_status'] === 'error') {

            echo '<p>Invalid email or password, or this account is not a student.</p>';

        }

        ?>

        <form method="POST"
              action="<?php echo esc_url(admin_url('admin-post.php')); ?>">

            <input type="hidden"
                   name="action"
                   value="pp_student_login">

            <?php wp_nonce_field('pp_student_login', 'pp_login_nonce'); ?>


            <label>Email Address</label>

            <input type="email"
                   name="email"
                   required>


            <label>Password</label>

            <input type="password"
                   name="password"
                   required>


            <button type="submit">
                Login
            </button>

        </form>

    </div>

    <?php

    return ob_get_clean();

}

add_shortcode(
    'placement_student_login',
    'pp_student_login_form'
);


//========= HANDLE STUDENT LOGIN =========//

function pp_handle_student_login() {

    //========= VERIFY NONCE =========//

    if (
        !isset($_POST['pp_login_nonce']) ||
        !wp_verify_nonce(
            sanitize_text_field(wp_unslash($_POST['pp_login_nonce'])),
            'pp_student_login'
        )
    ) {

        wp_die('Security verification failed.');

    }


    //========= GET LOGIN DATA =========//

    $email = sanitize_email(
        wp_unslash($_POST['email'] ?? '')
    );

    $password = isset($_POST['password'])
        ? wp_unslash($_POST['password'])
        : '';


    //========= VALIDATE INPUT =========//

    if (!is_email($email) || $password === '') {

        pp_login_redirect('error');

    }


    //========= FIND USER BY EMAIL =========//

    $user = get_user_by('email', $email);

    if (!$user) {

        pp_login_redirect('error');

    }


    //========= VERIFY LOGIN =========//

    $credentials = array(

        'user_login'    => $user->user_login,

        'user_password' => $password,

        'remember'      => true

    );

    $logged_in_user = wp_signon($credentials, is_ssl());


    if (is_wp_error($logged_in_user)) {

        pp_login_redirect('error');

    }


    //========= CHECK STUDENT ROLE =========//

    if (!in_array('student', $logged_in_user->roles, true)) {

        wp_logout();

        pp_login_redirect('error');

    }


    //========= REDIRECT TO STUDENT DASHBOARD =========//

    wp_safe_redirect(
        home_url('/student-dashboard/')
    );

    exit;

}

add_action(
    'admin_post_nopriv_pp_student_login',
    'pp_handle_student_login'
);

add_action(
    'admin_post_pp_student_login',
    'pp_handle_student_login'
);


//========= LOGIN REDIRECT =========//

function pp_login_redirect($status) {

    $redirect_url = wp_get_referer();

    if (!$redirect_url) {

        $redirect_url = home_url('/student-login/');

    }

    $redirect_url = remove_query_arg('login_status', $redirect_url);

    $redirect_url = add_query_arg(
        'login_status',
        $status,
        $redirect_url
    );

    wp_safe_redirect($redirect_url);

    exit;

}
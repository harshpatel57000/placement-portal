<?php

//========= PREVENT DIRECT ACCESS =========//

if (!defined('ABSPATH')) {
    exit;
}


//========= CREATE DATABASE TABLES =========//

function pp_create_database_tables() {

    global $wpdb;

    // Get WordPress database character set.
    $charset_collate = $wpdb->get_charset_collate();

    // Load WordPress database upgrade functionality.
    require_once ABSPATH . 'wp-admin/includes/upgrade.php';


    //========= STUDENT PROFILES TABLE =========//

    $student_profiles = $wpdb->prefix . 'pp_student_profiles';

    $sql_student_profiles = "CREATE TABLE $student_profiles (

        id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,

        user_id BIGINT UNSIGNED NOT NULL,

        enrollment_number VARCHAR(50) NOT NULL,

        full_name VARCHAR(150) NOT NULL,

        phone VARCHAR(20) DEFAULT NULL,

        department VARCHAR(100) DEFAULT NULL,

        graduation_year YEAR DEFAULT NULL,

        cgpa DECIMAL(4,2) DEFAULT NULL,

        github_url VARCHAR(255) DEFAULT NULL,

        linkedin_url VARCHAR(255) DEFAULT NULL,

        profile_status VARCHAR(30) DEFAULT 'pending',

        created_at DATETIME DEFAULT CURRENT_TIMESTAMP,

        updated_at DATETIME DEFAULT CURRENT_TIMESTAMP,

        PRIMARY KEY  (id),

        UNIQUE KEY user_id (user_id),

        UNIQUE KEY enrollment_number (enrollment_number),

        KEY profile_status (profile_status)

    ) $charset_collate;";


    //========= SKILLS TABLE =========//

    $skills = $wpdb->prefix . 'pp_skills';

    $sql_skills = "CREATE TABLE $skills (

        id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,

        skill_name VARCHAR(100) NOT NULL,

        PRIMARY KEY  (id),

        UNIQUE KEY skill_name (skill_name)

    ) $charset_collate;";


    //========= STUDENT SKILLS TABLE =========//

    $student_skills = $wpdb->prefix . 'pp_student_skills';

    $sql_student_skills = "CREATE TABLE $student_skills (

        id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,

        student_id BIGINT UNSIGNED NOT NULL,

        skill_id BIGINT UNSIGNED NOT NULL,

        PRIMARY KEY  (id),

        UNIQUE KEY student_skill (student_id, skill_id),

        KEY skill_id (skill_id)

    ) $charset_collate;";


    //========= PROJECTS TABLE =========//

    $projects = $wpdb->prefix . 'pp_projects';

    $sql_projects = "CREATE TABLE $projects (

        id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,

        student_id BIGINT UNSIGNED NOT NULL,

        project_title VARCHAR(200) NOT NULL,

        description TEXT DEFAULT NULL,

        technologies TEXT DEFAULT NULL,

        github_url VARCHAR(255) DEFAULT NULL,

        created_at DATETIME DEFAULT CURRENT_TIMESTAMP,

        PRIMARY KEY  (id),

        KEY student_id (student_id)

    ) $charset_collate;";


    //========= CERTIFICATIONS TABLE =========//

    $certifications = $wpdb->prefix . 'pp_certifications';

    $sql_certifications = "CREATE TABLE $certifications (

        id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,

        student_id BIGINT UNSIGNED NOT NULL,

        certificate_name VARCHAR(200) NOT NULL,

        issuing_organization VARCHAR(150) DEFAULT NULL,

        issue_date DATE DEFAULT NULL,

        certificate_url VARCHAR(255) DEFAULT NULL,

        PRIMARY KEY  (id),

        KEY student_id (student_id)

    ) $charset_collate;";


    //========= RESUMES TABLE =========//

    $resumes = $wpdb->prefix . 'pp_resumes';

    $sql_resumes = "CREATE TABLE $resumes (

        id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,

        student_id BIGINT UNSIGNED NOT NULL,

        attachment_id BIGINT UNSIGNED NOT NULL,

        verification_status VARCHAR(30) DEFAULT 'pending',

        remarks TEXT DEFAULT NULL,

        uploaded_at DATETIME DEFAULT CURRENT_TIMESTAMP,

        verified_at DATETIME DEFAULT NULL,

        PRIMARY KEY  (id),

        KEY student_id (student_id),

        KEY verification_status (verification_status)

    ) $charset_collate;";


    //========= RECRUITERS TABLE =========//

    $recruiters = $wpdb->prefix . 'pp_recruiters';

    $sql_recruiters = "CREATE TABLE $recruiters (

        id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,

        user_id BIGINT UNSIGNED NOT NULL,

        company_name VARCHAR(200) NOT NULL,

        contact_person VARCHAR(150) DEFAULT NULL,

        designation VARCHAR(100) DEFAULT NULL,

        phone VARCHAR(20) DEFAULT NULL,

        company_website VARCHAR(255) DEFAULT NULL,

        status VARCHAR(30) DEFAULT 'pending',

        PRIMARY KEY  (id),

        UNIQUE KEY user_id (user_id),

        KEY status (status)

    ) $charset_collate;";


    //========= JOBS TABLE =========//

    $jobs = $wpdb->prefix . 'pp_jobs';

    $sql_jobs = "CREATE TABLE $jobs (

        id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,

        recruiter_id BIGINT UNSIGNED NOT NULL,

        job_title VARCHAR(200) NOT NULL,

        job_description TEXT DEFAULT NULL,

        required_skills TEXT DEFAULT NULL,

        minimum_cgpa DECIMAL(4,2) DEFAULT NULL,

        job_location VARCHAR(150) DEFAULT NULL,

        application_deadline DATE DEFAULT NULL,

        status VARCHAR(30) DEFAULT 'draft',

        created_at DATETIME DEFAULT CURRENT_TIMESTAMP,

        PRIMARY KEY  (id),

        KEY recruiter_id (recruiter_id),

        KEY status (status)

    ) $charset_collate;";


    //========= JOB APPLICATIONS TABLE =========//

    $job_applications = $wpdb->prefix . 'pp_job_applications';

    $sql_job_applications = "CREATE TABLE $job_applications (

        id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,

        job_id BIGINT UNSIGNED NOT NULL,

        student_id BIGINT UNSIGNED NOT NULL,

        status VARCHAR(30) DEFAULT 'applied',

        applied_at DATETIME DEFAULT CURRENT_TIMESTAMP,

        PRIMARY KEY  (id),

        UNIQUE KEY job_student (job_id, student_id),

        KEY student_id (student_id),

        KEY status (status)

    ) $charset_collate;";


    //========= EXECUTE DATABASE QUERIES =========//

    dbDelta($sql_student_profiles);

    dbDelta($sql_skills);

    dbDelta($sql_student_skills);

    dbDelta($sql_projects);

    dbDelta($sql_certifications);

    dbDelta($sql_resumes);

    dbDelta($sql_recruiters);

    dbDelta($sql_jobs);

    dbDelta($sql_job_applications);

}
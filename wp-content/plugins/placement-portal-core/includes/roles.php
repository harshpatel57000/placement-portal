<?php

//========= PREVENT DIRECT ACCESS =========//

if (!defined('ABSPATH')) {
    exit;
}


//========= CREATE CUSTOM USER ROLES =========//

function pp_create_user_roles() {


    //========= STUDENT ROLE =========//

    add_role(
        'student',
        'Student',
        array(

            'read' => true,

        )
    );


    //========= RECRUITER ROLE =========//

    add_role(
        'recruiter',
        'Recruiter',
        array(

            'read' => true,

        )
    );


    //========= PLACEMENT COORDINATOR ROLE =========//

    add_role(
        'placement_coordinator',
        'Placement Coordinator',
        array(

            'read' => true,

            'upload_files' => true,

        )
    );

}


//========= REMOVE CUSTOM USER ROLES =========//

function pp_remove_user_roles() {

    remove_role('student');

    remove_role('recruiter');

    remove_role('placement_coordinator');

}
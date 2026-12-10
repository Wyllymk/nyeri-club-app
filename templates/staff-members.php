<?php
defined( 'ABSPATH' ) || exit;
get_header();
get_template_part( 'template-parts/layout/staff-open', null, array( 'active' => 'staff-members', 'title' => 'Members', 'subtitle' => 'People who book and sign in' ) );
get_template_part( 'template-parts/people-list', null, array( 'type' => 'members', 'add' => 'Add member', 'filter' => true ) );
get_template_part( 'template-parts/layout/staff-close', null, array( 'active' => 'staff-members' ) );
get_footer();

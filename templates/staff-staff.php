<?php
defined( 'ABSPATH' ) || exit;
get_header();
get_template_part( 'template-parts/layout/staff-open', null, array( 'active' => 'staff-staff', 'title' => 'Staff', 'subtitle' => 'Reception, gate, golf admin, club admin and the general manager. The chairman is a member, set on the Members page.' ) );
get_template_part( 'template-parts/people-list', null, array( 'type' => 'staff', 'add' => 'Add staff', 'filter' => false ) );
get_template_part( 'template-parts/layout/staff-close', null, array( 'active' => 'staff-staff' ) );
get_footer();

<?php
defined( 'ABSPATH' ) || exit;
get_header();
get_template_part( 'template-parts/layout/staff-open', null, array( 'active' => 'staff-reciprocal', 'title' => 'Reciprocal members', 'subtitle' => 'Visitors from other clubs. They do not sign in.' ) );
get_template_part( 'template-parts/people-list', null, array( 'type' => 'reciprocal', 'add' => 'Add visitor', 'filter' => true ) );
get_template_part( 'template-parts/layout/staff-close', null, array( 'active' => 'staff-reciprocal' ) );
get_footer();

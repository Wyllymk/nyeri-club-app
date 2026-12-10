<?php
defined( 'ABSPATH' ) || exit;
get_header();
get_template_part( 'template-parts/layout/staff-open', null, array( 'active' => 'staff-tee-sheet', 'title' => 'Tee sheet', 'subtitle' => 'Book, move and manage flights' ) );
get_template_part( 'template-parts/tee-sheet' );
get_template_part( 'template-parts/layout/staff-close', null, array( 'active' => 'staff-tee-sheet' ) );
get_footer();

<?php
defined( 'ABSPATH' ) || exit;
get_header();
get_template_part( 'template-parts/layout/staff-open', null, array( 'active' => 'staff-audit-logs', 'title' => 'Audit logs', 'subtitle' => 'Everything that happens in the system' ) );
get_template_part( 'template-parts/logs', null, array( 'kind' => 'audit' ) );
get_template_part( 'template-parts/layout/staff-close', null, array( 'active' => 'staff-audit-logs' ) );
get_footer();

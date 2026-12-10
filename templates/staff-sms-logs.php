<?php
defined( 'ABSPATH' ) || exit;
get_header();
get_template_part( 'template-parts/layout/staff-open', null, array( 'active' => 'staff-sms-logs', 'title' => 'SMS logs', 'subtitle' => 'Every message the system sent, skipped or failed to send' ) );
get_template_part( 'template-parts/logs', null, array( 'kind' => 'sms' ) );
get_template_part( 'template-parts/layout/staff-close', null, array( 'active' => 'staff-sms-logs' ) );
get_footer();

<?php
defined( 'ABSPATH' ) || exit;
$can_manage = current_user_can( 'nca_manage_reciprocal' );
get_header();
get_template_part( 'template-parts/layout/staff-open', null, array( 'active' => 'staff-reciprocal', 'title' => 'Reciprocal Members', 'subtitle' => 'Visitors from other clubs. Register a member and a visit.' ) );
get_template_part(
	'template-parts/visitor-directory',
	null,
	array(
		'type'       => 'reciprocal',
		'add'        => 'Add reciprocal member',
		'can_add'    => $can_manage,
		'can_delete' => $can_manage,
	)
);
get_template_part( 'template-parts/layout/staff-close', null, array( 'active' => 'staff-reciprocal' ) );
get_footer();

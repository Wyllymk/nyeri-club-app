<?php
defined( 'ABSPATH' ) || exit;
get_header();
get_template_part( 'template-parts/layout/staff-open', null, array( 'active' => 'staff-suppliers', 'title' => 'Suppliers', 'subtitle' => 'Deliveries, repairs and services' ) );
get_template_part(
	'template-parts/visitor-directory',
	null,
	array(
		'type'       => 'suppliers',
		'add'        => 'Add supplier',
		'can_add'    => current_user_can( 'nca_manage_suppliers' ),
		'can_delete' => current_user_can( 'nca_manage_suppliers' ),
	)
);
get_template_part( 'template-parts/layout/staff-close', null, array( 'active' => 'staff-suppliers' ) );
get_footer();

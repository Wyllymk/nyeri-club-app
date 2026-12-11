<?php
defined( 'ABSPATH' ) || exit;
get_header();
get_template_part( 'template-parts/layout/staff-open', null, array( 'active' => 'staff-guests', 'title' => 'Guests', 'subtitle' => 'People who visit the club' ) );
get_template_part(
	'template-parts/visitor-directory',
	null,
	array(
		'type'       => 'guests',
		'add'        => 'Add guest',
		'can_add'    => current_user_can( 'nca_manage_guests' ),
		'can_delete' => current_user_can( 'nca_manage_guests' ),
	)
);
get_template_part( 'template-parts/layout/staff-close', null, array( 'active' => 'staff-guests' ) );
get_footer();

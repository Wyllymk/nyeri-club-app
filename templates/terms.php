<?php
defined( 'ABSPATH' ) || exit;
get_header();
ngt_page_open( 'terms', 'Terms of use' );
$club = NGB\Core\Settings::get( 'display.club_name', 'Nyeri Club' );
get_template_part(
	'template-parts/doc-page',
	null,
	array(
		'title'    => 'Terms of use',
		'intro'    => 'Rules for using the ' . $club . ' golf booking system.',
		'sections' => array(
			array(
				'title' => 'Using the system',
				'open'  => true,
				'items' => array(
					array( 'Who may use it', array( 'The system is for members of ' . $club . ', reciprocal visitors booked by club staff, and club staff. The club creates your account.' ) ),
					array( 'Your account', array( 'Keep your sign in details private. You are responsible for what happens under your account. Tell the club office at once if you think someone else used it.' ) ),
					array( 'Bookings', array( 'Book only slots you plan to play. Cancel early when plans change. The club sets how far ahead you may book, how many bookings you may hold and the cut off for changes. The club may move or cancel a booking for weather, maintenance, tournaments or other events.' ) ),
					array( 'Reserved and blocked times', array( 'Some times are reserved for groups or blocked by the club. You cannot book them.' ) ),
				),
			),
			array(
				'title' => 'Fair use',
				'open'  => true,
				'items' => array(
					array( 'What is not allowed', array( 'Booking on behalf of people who do not play, holding many slots to block others, trying to reach data that is not yours, or trying to break or overload the system.' ) ),
					array( 'Action by the club', array( 'The club may suspend an account that breaks these terms or the club rules.' ) ),
				),
			),
			array(
				'title' => 'Messages and availability',
				'open'  => true,
				'items' => array(
					array( 'Messages', array( 'Confirmations and reminders go by SMS and email. Delivery depends on networks and providers, so the club cannot promise every message arrives. Check your booking on the site if in doubt.' ) ),
					array( 'Availability', array( 'We work to keep the system running. It may be unavailable for maintenance or for reasons outside our control.' ) ),
					array( 'Changes', array( 'The club may update these terms. Using the system after a change means you accept it.' ) ),
				),
			),
		),
	)
);
ngt_page_close( 'terms' );
get_footer();

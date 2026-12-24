<?php
defined( 'ABSPATH' ) || exit;
get_header();
nca_page_open( 'privacy', 'Privacy policy' );
$club = NCA\Core\Settings::get( 'display.club_name', 'Nyeri Club' );
$tel  = NCA\Core\Settings::get( 'display.support_phone', '' );
get_template_part(
	'template-parts/doc-page',
	null,
	array(
		'title'    => 'Privacy policy',
		'intro'    => $club . ' uses the Nyeri Club app to run tee times, guest visits and the gate desk. This page explains what it keeps and why.',
		'sections' => array(
			array(
				'title' => 'Your data',
				'open'  => true,
				'items' => array(
					array( 'What we keep', array( 'Your name, email address, phone number and member number. Your profile picture if you add one. Your tee times, guest visits and stays. Your message settings. A record of your sign ins, with the IP address and browser, and of what you do in the app.' ) ),
					array( 'Why we keep it', array( 'To book your tee times, to record your guests and visits at the gate, to send confirmations and reminders by email and SMS, to keep your account secure, and to run the club fairly. We do not sell your data and we do not use it for advertising.' ) ),
					array( 'Who sees it', array( 'Club staff who manage bookings and members. The system administrator. Our SMS provider receives your phone number and the text of a message so it can deliver it. Other members see your name only when you play in the same flight or add you as a partner.' ) ),
					array( 'Reciprocal visitors', array( 'For visitors from other clubs we keep a name, home club, home member number and, if given, a phone number and email, for the days they may play.' ) ),
				),
			),
			array(
				'title' => 'Your choices',
				'open'  => true,
				'items' => array(
					array( 'See and correct your details', array( 'Open your profile at any time to change your name, email, phone number and picture.' ) ),
					array( 'Stop messages', array( 'Switch SMS or email off in your profile. You then receive nothing on that channel.' ) ),
					array( 'Delete your account', array( 'Ask the club office. The administrator can delete your record. Upcoming bookings are removed. Past bookings keep only the words former member.' ) ),
				),
			),
			array(
				'title' => 'Keeping it safe',
				'open'  => true,
				'items' => array(
					array( 'Security', array( 'Access depends on your role. Sign in attempts are limited. Connections use HTTPS. Provider keys are stored encrypted. Logs record who did what.' ) ),
					array( 'Security checks', array( 'We use Cloudflare Turnstile to check that sign in attempts come from people and not automated tools. It runs in the background without a visible challenge. Cloudflare processes browser signals under the Cloudflare Turnstile Privacy Addendum: https://www.cloudflare.com/turnstile-privacy-policy/' ) ),
					array( 'How long we keep it', array( 'Member records stay while you are a member. Logs are kept for the period the club sets in Settings, or until the administrator deletes them.' ) ),
					array( 'Contact', array( 'Ask the club office' . ( $tel ? ' on ' . $tel : '' ) . ' about your data. You also have rights under the Kenya Data Protection Act, 2019, including the right to complain to the Office of the Data Protection Commissioner.' ) ),
				),
			),
		),
	)
);
nca_page_close( 'privacy' );
get_footer();

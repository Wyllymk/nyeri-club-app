<?php
/** Help centre. Members read the member guide, staff the staff guide, the administrator all three. */
defined( 'ABSPATH' ) || exit;
get_header();
$user  = wp_get_current_user();
$admin = current_user_can( 'manage_options' );
$staff = NCA\Core\Roles::uses_staff_app( $user );
$s     = NCA\Core\Settings::public_view();
$club  = $s['club_name'];

$i = static fn( string $id, string $q, array $a, array $steps = array(), string $tip = '' ) => array( 'id' => $id, 'q' => $q, 'a' => $a, 'steps' => $steps, 'tip' => $tip );

$words = array( 'id' => 'words', 'title' => 'Words used here', 'icon' => 'book-open', 'items' => array(
	$i( 'w1', 'Flight, slot and tee time', array( 'A slot is a tee time on the sheet, such as 7:10 AM. A flight is the group of one to four players booked into a slot.' ) ),
	$i( 'w2', 'Front 9 and back 9', array( 'The front 9 is the first round of nine holes. When the club switches the feature on, a front 9 booking also books the back 9 for the same players, a set time later.' ) ),
	$i( 'w3', 'Reserved, blocked and closed', array( 'Reserved: the time is held for a group, such as Ladies, or for named people. Blocked: the time is shut, for example for maintenance. Closed: the whole day is shut, for example for a tournament.' ) ),
	$i( 'w4', 'Reciprocal member', array( 'A member of another club who is allowed to play here. They have no login. Club staff book them in.' ) ),
	$i( 'w5', 'Opt out', array( 'A member can switch SMS or email off. After that, nothing is sent to them on that channel.' ) ),
) );

$member = array(
	'id' => 'member', 'label' => 'Members', 'intro' => 'Book tee times and manage your guests in the Nyeri Club app.',
	'quick' => array(
		array( 'icon' => 'key-round', 'title' => 'Sign in', 'text' => 'Use your email or member number with a password, or ask for a link or code.' ),
		array( 'icon' => 'calendar-days', 'title' => 'Pick a slot', 'text' => 'Tap a day, then tap Book on an open time.' ),
		array( 'icon' => 'circle-check', 'title' => 'Confirm', 'text' => 'Check your players, tap Confirm booking, and look for your confirmation.' ),
	),
	'sections' => array(
		array( 'id' => 'start', 'title' => 'Getting started', 'icon' => 'key-round', 'items' => array(
			$i( 'm1', 'Sign in with a password', array( 'Your email address or member number works as your user name.' ), array( 'Open the Nyeri Club app.', 'Type your email or member number.', 'Type your password and tap Sign in.' ), 'Tick Keep me signed in on your own phone only.' ),
			$i( 'm2', 'Sign in without a password', array( 'If you have no password, or forgot it, use a link or a code. The link works once. A code has six digits.' ), array( 'Tap the Link or code tab.', 'Type your email or member number.', 'Tap Send me a code.', 'Type the code on the sign in page, or tap the link in the email.' ), 'The same code goes to your email. It also goes by SMS when SMS is set up and your phone number is on file. Set a password in your profile if you would rather not wait for a message each time.' ),
			$i( 'm3', 'Put the app on your phone', array( 'The Nyeri Club app opens full screen and loads fast.' ), array( 'Android: open your profile and tap Install.', 'iPhone: in Safari tap Share, then Add to Home Screen.' ) ),
			$i( 'm4', 'Light, dark or auto', array( 'The round button at the bottom right changes the look. Each tap moves to the next choice: Light, Dark, then Auto. Auto follows your phone.' ) ),
		) ),
		array( 'id' => 'book', 'title' => 'Booking a tee time', 'icon' => 'calendar-days', 'items' => array(
			$i( 'm5', 'Book a slot', array( 'The tee sheet opens on today. Slots that have passed are hidden.' ), array( 'Tap a day at the top to see another day.', 'Tap Book on an open slot.', 'Check the players. You are in already.', 'Tap Confirm booking.' ), 'Slots update every minute. Pull the refresh button if you think the sheet is out of date.' ),
			$i( 'm6', 'Join a flight that has room', array( 'A slot with some players already in it shows Join. You join the same flight. A flight holds up to four players.' ) ),
			$i( 'm7', 'Add playing partners', array( 'Search by name or member number on the tee sheet and tap the person. They get the same confirmation you do.' ), array(), 'You can only add active members. For a visitor from another club, ask the club office.' ),
			$i( 'm8', 'Back 9', array( 'When the club uses back 9 booking, the sheet shows the back 9 time before you confirm. It is booked for the same players. If that time is full, the sheet offers the nearest free times.' ), array(), 'Tick Skip if you only want the front 9.' ),
			$i( 'm9', 'Why can I not book a slot?', array( 'Open slots have a Book or Join button. Anything else has a reason.', 'Full: four players are in. Reserved: the time is held for a group. Blocked: the club closed that time. Time passed: the slot started already. Booked: you are in this slot. Flight closed: the group asked not to take more players.', 'You may also have reached a limit. The club sets how far ahead you can book, how many bookings you can hold and, at some clubs, one slot per day.' ) ),
		) ),
		array( 'id' => 'manage', 'title' => 'Your bookings', 'icon' => 'flag', 'items' => array(
			$i( 'm10', 'See your bookings', array( 'Open My bookings. On a computer it sits beside the tee sheet. On a phone it is the second tab.' ) ),
			$i( 'm11', 'Cancel a booking', array( 'Tap Cancel on the booking and confirm. Your spot goes back on the sheet. A back 9 booked with it goes too.' ), array(), 'Cancelling closes a few hours before tee off. After that, call the club.' ),
			$i( 'm12', 'Move a booking', array( 'Tap Move, then pick a new slot on the tee sheet. You can move a booking that has only you in it. For a shared flight, ask the club.' ) ),
			$i( 'm13', 'Reminders', array( 'You get a confirmation straight away, then a reminder before you play. Email goes out about a day before. SMS goes out a few hours before. Nothing is sent late at night.' ) ),
		) ),
		array( 'id' => 'profile', 'title' => 'Your profile', 'icon' => 'circle-user', 'items' => array(
			$i( 'm14', 'Change your details and picture', array( 'Tap your picture at the top right. Change your name, email, phone number and picture, then save.' ), array(), 'Your email is also how you sign in. If you change it, sign in with the new one.' ),
			$i( 'm15', 'Switch messages off', array( 'In your profile, switch SMS or email off. After that you receive nothing on that channel, not even booking confirmations.' ) ),
			$i( 'm16', 'Set or change your password', array( 'If you always sign in with links, your profile offers Set a password. Type it twice, at least ten characters. If you already have a password, type the current one first.' ) ),
		) ),
		array( 'id' => 'fix', 'title' => 'Troubleshooting', 'icon' => 'life-buoy', 'items' => array(
			$i( 'm17', 'I cannot sign in', array( 'Check your email or member number and your password. After several wrong attempts the site waits a few minutes. Use a link or code meanwhile.', 'A suspended account cannot sign in. Call the club office.' ) ),
			$i( 'm18', 'The link or code did not arrive', array( 'Check spam. Wait a minute and ask again. A new code replaces the old one. If you use SMS, make sure your phone number is in your profile.' ) ),
			$i( 'm19', 'The slot vanished while I was booking', array( 'Someone else took it first. The sheet refreshes and shows what is left. Pick another time.' ) ),
			$i( 'm20', 'I cannot cancel', array( 'Cancelling closes a few hours before tee off. Call the club to change it after that.' ) ),
			$i( 'm21', 'I did not get a reminder', array( 'Check that SMS and email are on in your profile and that the club has your phone number. Reminders are skipped if you opted out.' ) ),
		) ),
		array( 'id' => 'guests', 'title' => 'Your guests', 'icon' => 'users', 'items' => array(
			$i( 'm22', 'Book a guest visit', array( 'Open My guests. Pick an existing guest or add a new one, then pick the visit date and the host member.' ), array( 'Open My guests.', 'Tap Add visit.', 'Pick an existing guest or add a new one.', 'Pick the visit date and the host member.', 'Tap Book the visit.' ), 'A guest who is not on the list yet can be added in the same step.' ),
			$i( 'm23', 'Cancel an upcoming visit', array( 'Tap Cancel on an upcoming visit. Past visits cannot be cancelled.' ) ),
			$i( 'm24', 'Your guest list', array( 'The people you added or host show at the bottom of My guests. The club staff can see them too.' ) ),
		) ),
		$words,
	),
);

$staffg = array(
	'id' => 'staff', 'label' => 'Club staff', 'intro' => 'Run the tee sheet, the front desk, the people and the messages.',
	'quick' => array(
		array( 'icon' => 'calendar-days', 'title' => 'Open the tee sheet', 'text' => 'Tap a time to see who is in.' ),
		array( 'icon' => 'user-plus', 'title' => 'Add players', 'text' => 'Search a member or a reciprocal visitor, then Save.' ),
					array( 'icon' => 'message-square-text', 'title' => 'Check messages', 'text' => 'SMS logs shows what was sent and what the provider delivered.' ),
			array( 'icon' => 'door-open', 'title' => 'Register a visit', 'text' => 'Tap Register visit, find or add a guest, then set the date and host.' ),
			array( 'icon' => 'log-in', 'title' => 'Sign a visitor in', 'text' => 'Open Front desk, find the visitor and type the identity number.' ),
		),
		'sections' => array(
			array( 'id' => 'daily', 'title' => 'Daily work', 'icon' => 'layout-dashboard', 'items' => array(
			$i( 's1', 'The dashboard', array( 'Flights and players today, open spots left today, active members and the next tee times. Failed messages show in red with a link to the logs.' ) ),
			$i( 's2', 'Book players', array( 'Staff can book any member, a reciprocal visitor or themselves.' ), array( 'Open Tee sheet and tap a time.', 'Tap Add players.', 'Search Members or Reciprocal and tap a name. Repeat up to four players.', 'Tap Save.' ), 'To book yourself, add your own name, or use Book for myself in the menu.' ),
			$i( 's3', 'A member just turned up', array( 'You can book a slot that started up to the walk-in window ago, one hour unless the administrator changed it. Those slots show a Started tag. Members cannot book past slots, only staff can.' ), array(), 'Settings, then Booking rules, sets the window.' ),
			$i( 's4', 'Add a note to a flight', array( 'Notes are for staff only. Members never see them. They show on the tee sheet, in print and in the CSV.' ), array( 'Tap the time, then Players on the flight.', 'Type the note, up to 200 characters.', 'Save. Clear the box and save to remove it.' ) ),
			$i( 's5', 'One slot per day', array( 'If the administrator turned this on, a person cannot hold two slots on the same day. When it blocks a booking, staff see a Book anyway button for walk-ins and special cases.' ) ),
			$i( 's6', 'Close a flight to joins', array( 'When you add a flight, switch on Close this flight to joins. Members then cannot add themselves. Staff still can.' ) ),
		) ),
		array( 'id' => 'change', 'title' => 'Changing bookings', 'icon' => 'calendar-days', 'items' => array(
			$i( 's7', 'Add or remove players', array( 'Tap the time, then Players on the flight. Add or remove names and Save. People you add are told. People you remove are told.' ) ),
			$i( 's8', 'Move a flight', array( 'Tap Move, pick a day and a time with enough room, and confirm. A linked back 9 moves with the front 9.' ) ),
			$i( 's9', 'Cancel a flight', array( 'Tap Cancel on the flight and confirm. Everyone in it is told. A linked back 9 goes too.' ) ),
			$i( 's10', 'Print or download the tee sheet', array( 'On the tee sheet use Print for paper or Download CSV for a spreadsheet. Both cover the day you are looking at. The CSV lists time, flight, players, member numbers, notes and the back 9 link.' ) ),
		) ),
		array( 'id' => 'block', 'title' => 'Blocking and reserving', 'icon' => 'ban', 'items' => array(
			$i( 's11', 'Block or reserve one tee time', array( 'Tap a time, then Block slot or Reserve slot. Only that tee time changes. A block needs a reason. A reservation can have a group name, such as Ladies, or none.' ) ),
			$i( 's12', 'Block a day or some times on the calendar', array( 'Settings, then Days and reserved, has a calendar. Tap a date. Block the whole day, for a tournament for example, or block certain times. Add a reason so members know why.' ), array( 'Open Settings, then Days and reserved.', 'Tap the date on the calendar.', 'Choose Whole day or Certain times.', 'Type a reason and tap Block.' ), 'Bookings that already exist are not cancelled. You see how many there are. Cancel them on the tee sheet if the event replaces them.' ),
			$i( 's13', 'Reserve slots for a group', array( 'In Settings, Days and reserved, add a reservation with a day or weekday and a time window. Choose staff only, or named members.' ) ),
		) ),
		array( 'id' => 'people', 'title' => 'People', 'icon' => 'users', 'items' => array(
			$i( 's14', 'Add a member', array( 'Members, then Add member. Name, member number and email are needed. Tick Email a sign in invite to send a link.' ) ),
			$i( 's15', 'Add many members from a file', array( 'Members, then Import CSV. Choose the file, check the preview and import. Rows with a problem are skipped and listed so you can fix them. Download the sample file for the right columns.' ) ),
			$i( 's16', 'Edit, suspend or reactivate', array( 'Tap a person, then Edit. Change details and message settings, then Save. Editing works for every record type, including old imported records with duplicate or invalid phone or ID values; only the values you change are checked.' ), array(), 'Suspend stops them signing in and booking. Their history stays.' ),
			$i( 's17', 'Change a picture', array( 'Open the person, tap Change picture and choose a JPG, PNG or WebP under 2 MB. Members and staff can also change their own.' ) ),
			$i( 's18', 'Reciprocal Members', array( 'Add members under Reciprocal with their home club. They have no login. A visit can be casual or tournament. Only casual visits count toward the monthly and yearly limits, which are checked at sign-in.' ), array(), 'Tick Notify on a booking if they should get messages.' ),
			$i( 's19', 'Staff accounts', array( 'Team, then Add staff. Pick a role such as reception, gate, club admin or general manager. The chairman is a member, not staff. The general manager or administrator sets the chairman on the Members page.' ) ),
		) ),
		array( 'id' => 'desk', 'title' => 'Front desk', 'icon' => 'layout-dashboard', 'items' => array(
			$i( 's26', 'The front desk list', array( 'Everyone expected, inside or signed out for the day, from guests, suppliers, reciprocal members and accommodation stays. Each card shows the name, type, status, host or detail, and the sign-in and sign-out times. Phone numbers are not shown on the cards.' ) ),
			$i( 's27', 'Sign a visitor in', array( 'Tap Sign in and type the identity number on the ID. It must match the record on file. For a stay, tap Check in.' ), array( 'Open Front desk.', 'Find the visitor.', 'Tap Sign in and type the identity number.', 'Tap Sign in.' ), 'A visit that is not approved needs approval first.' ),
			$i( 's28', 'Sign a visitor out', array( 'Tap Sign out. The visit is marked completed.' ) ),
			$i( 's29', 'Approve a visit', array( 'Visits that need approval show in the Need approval count and have an Approve button. Only managers approve.' ) ),
			$i( 's30', 'Stay punches', array( 'For accommodation guests: Check in, Out for a while and Check out. Checking in asks for the identity number.' ) ),
			$i( 's31', 'Reciprocal visit reasons and limits', array( 'Reciprocal members visit for a casual or a tournament reason. Only casual visits count toward the monthly and yearly limits, which are set in Settings and checked at sign-in. Tournament visits do not count.' ) ),
			$i( 's32', 'Register a visit', array( 'Tap Register visit, find the guest by name, phone or ID, or add a new guest, then set the date, host and notes.' ) ),
		) ),
		array( 'id' => 'messages', 'title' => 'Messages and logs', 'icon' => 'message-square-text', 'items' => array(
			$i( 's20', 'How messages work', array( 'A booking sends a confirmation by email and SMS. Reminders follow. Members who opted out get nothing on that channel. Visitors only get messages when Notify is ticked.' ) ),
			$i( 's21', 'What the SMS statuses mean', array( 'The status comes from the SMS provider, not from the Nyeri Club app.', 'Delivered: the phone has it. Accepted by network: the provider passed it on. Queued at provider or On its way: not there yet. Undelivered, Expired or Rejected: it did not arrive, and the reason shows when the provider gives one. Skipped: nothing was sent, for example the member opted out or SMS is off.' ), array( 'Open SMS logs.', 'Tap an entry, then Check with SMS Leopard, to ask the provider for the latest report.' ) ),
			$i( 's22', 'Audit logs', array( 'Every sign in and sign out with IP address and browser, every booking change, every edit to people and settings, and the pages people open. Tap an entry to see what changed.' ) ),
		) ),
		array( 'id' => 'fix', 'title' => 'Troubleshooting', 'icon' => 'life-buoy', 'items' => array(
			$i( 's23', 'I cannot book a member into a slot', array( 'Check the reason in the message. Common ones: not enough free spots, the member is already in that slot, the time is blocked or reserved, the slot started more than the walk-in window ago, or the member already has a slot that day.' ) ),
			$i( 's24', 'A member says no message arrived', array( 'Open SMS logs and search their number or name. Skipped shows the reason. Undelivered shows the provider reason. Check the number is a Kenyan mobile number in their profile.' ) ),
			$i( 's25', 'A member cannot sign in', array( 'Check the account is active, not suspended. Send an invite from their record. They can use a link or code.' ) ),
		) ),
		$words,
	),
);

$adming = array(
	'id' => 'admin', 'label' => 'Administrator', 'intro' => 'Set the app up, keep it secure and keep it tidy.',
	'quick' => array(
		array( 'icon' => 'smartphone', 'title' => 'Connect SMS', 'text' => 'Settings, SMS Leopard: keys, sender name and balance.' ),
		array( 'icon' => 'settings', 'title' => 'Set the rules', 'text' => 'Slot times, back 9 and booking rules.' ),
		array( 'icon' => 'shield-check', 'title' => 'Protect sign in', 'text' => 'Cloudflare Turnstile, session length and lockouts.' ),
	),
	'sections' => array(
		array( 'id' => 'setup', 'title' => 'First setup', 'icon' => 'settings', 'items' => array(
			$i( 'a1', 'Activate and set permalinks', array( 'Settings, Permalinks, choose Post name. Then deactivate and activate the plugin once so the pages register.' ) ),
			$i( 'a2', 'Create the first staff account', array( 'In WordPress, add a user with the role Club admin. They sign in on the site with their email or user name. After that, staff add members and other staff on the site.' ) ),
			$i( 'a3', 'Logo and club details', array( 'Settings, Club details. Upload a square logo. It shows on the sign in page, in the app and at the top of every email. Add the club phone number for the sign in page.' ) ),
			$i( 'a4', 'Connect SMS Leopard', array( 'Settings, SMS Leopard. Paste the API key and API secret. They are stored encrypted and never shown again. Set the sender name. The balance shows on the same page. Send a test.', 'SMS stays off until keys are saved. Then switch Send SMS on under Messages.' ), array( 'Open Settings, SMS Leopard.', 'Paste the key and secret, set the sender name, Save.', 'Check the balance and send a test.', 'Open Settings, Messages and switch Send SMS on.' ), 'The sender name must be approved in your SMS Leopard account. An unapproved name is accepted by the provider but never delivered. Leave it empty to use their test sender.' ),
			$i( 'a5', 'Keep reminders on time', array( 'Reminders send from a job that runs every five minutes. Ask your host to call wp-cron.php from a real cron job, then set DISABLE_WP_CRON to true in wp-config.php.' ) ),
			$i( 'a22', 'Import data from VMS', array( 'Admin tools has a one-time importer for old VMS data: guests, reciprocal clubs, reciprocal members and user meta. Settings data is also imported. Audit and SMS history are not imported.' ) ),
			$i( 'a23', 'Pages and permissions', array( 'See the README for the full list of pages and what each role can and cannot do.' ) ),
		) ),
		array( 'id' => 'rules', 'title' => 'Tee sheet rules', 'icon' => 'calendar-days', 'items' => array(
			$i( 'a6', 'Slot times and the gap between tee times', array( 'Settings, Slot times. Set the first and last tee time and the interval, for example 10 minutes. The gap applies to every day unless you set special days.' ) ),
			$i( 'a7', 'Special days and hours', array( 'Under Slot times, add a rule for one date, a range or a weekday. Change the interval or the hours for those days. A date beats a range and a range beats a weekday.' ) ),
			$i( 'a8', 'Block days for events', array( 'Settings, Days and reserved. Tap a date on the calendar. Block the whole day or certain times. Members see the reason.' ) ),
			$i( 'a9', 'Back 9', array( 'Settings, Back 9. Off by default. When on, a booking also reserves the back 9 for the same players after the set number of minutes, rounded up to the next slot. Back 9 times share the same pool of spots as every slot.' ) ),
			$i( 'a10', 'Booking rules', array( 'Settings, Booking rules. How far ahead members can book, how many upcoming bookings they can hold, the cut off for cancelling, whether members can join partly booked flights, one slot per person per day, and the walk-in window for staff.' ) ),
			$i( 'a11', 'Reserved slots', array( 'Settings, Days and reserved. Hold times for staff only or for named members. The label is optional.' ) ),
		) ),
		array( 'id' => 'security', 'title' => 'Sign in and security', 'icon' => 'shield-check', 'items' => array(
			$i( 'a12', 'Passwords, links and codes', array( 'Settings, Sign in and security. Allow passwords, links and codes, or only one. Accounts the club creates start with no known password, so people sign in with a link or code until they set one in their profile.' ) ),
			$i( 'a13', 'Cloudflare Turnstile', array( 'Turnstile adds a quick check to sign in and code requests. It only runs when it is switched on and both keys are saved.' ), array( 'In the Cloudflare dashboard open Turnstile and add this site.', 'Copy the site key and the secret key.', 'Settings, Bot protection: paste both keys and switch it on. Save.', 'Open the sign in page in a private window and check the widget shows.' ), 'If you lock yourself out, add define( \'NCA_TURNSTILE_OFF\', true ); to wp-config.php, sign in, fix the keys, then remove the line.' ),
			$i( 'a14', 'Sessions and lockouts', array( 'Set how long members and staff stay signed in, how many wrong passwords lock an account and for how long. Sign in links last a short time and work once.' ) ),
			$i( 'a15', 'Who sees what', array( 'Members see their tee times and guests. Staff see the tee sheet, the front desk, members, suppliers, accommodation and reports. Only the administrator sees the WordPress top bar and admin, and only the administrator can delete members, visitors and logs.' ) ),
		) ),
		array( 'id' => 'records', 'title' => 'Records and logs', 'icon' => 'scroll-text', 'items' => array(
			$i( 'a16', 'Delete members and logs', array( 'Open a member or visitor and tap Delete permanently. In the logs use Delete entry, or Delete all matching after filtering. Each deletion is itself recorded.', 'Deleting a member removes them from upcoming bookings. Past bookings keep the name only as a former member. Suspend is safer if you may want the history.' ) ),
			$i( 'a24', 'Edit any record', array( 'Editing works for guests, suppliers, accommodation guests, reciprocal members, members and staff. Legacy records with duplicate or invalid phone or ID values can be edited without errors, because only changed values are checked.' ) ),
			$i( 'a17', 'Retention', array( 'Settings, Data retention. Choose how many days audit and message logs stay. Zero keeps everything.' ) ),
		) ),
		array( 'id' => 'fix', 'title' => 'Troubleshooting', 'icon' => 'life-buoy', 'items' => array(
			$i( 'a18', 'SMS is not delivered', array( 'Open SMS logs. A status of Undelivered or Rejected comes from the provider. Check the sender name is approved, the balance is not empty and the number is a Kenyan mobile number. Skipped with no provider means keys are missing.' ) ),
			$i( 'a19', 'Pages show not found', array( 'Save the permalinks again, or deactivate and activate the plugin. Old links with /staff redirect to the new addresses.' ) ),
			$i( 'a20', 'Emails do not arrive', array( 'Check spam first. If your host blocks mail, install an SMTP plugin. The email text and sender name are under Settings, Messages.' ) ),
			$i( 'a21', 'The app does not work offline', array( 'The app needs a connection. Offline, it shows a short offline page. The service worker needs a normal browser and HTTPS.' ) ),
		) ),
		$words,
	),
);

$guides = $admin ? array( $adming, $staffg, $member ) : ( $staff ? array( $staffg ) : array( $member ) );

// Only show staff guide sections that match what this role can actually open.
$staff_rules = array(
	'quick' => array(
		'Open the tee sheet' => array( 'caps' => array( 'nca_view_sheet' ) ),
		'Add players'        => array( 'caps' => array( 'nca_book_for_others' ) ),
		'Check messages'     => array( 'caps' => array( 'nca_view_logs' ) ),
		'Register a visit'   => array( 'caps' => array( 'nca_register_visits' ) ),
		'Sign a visitor in'  => array( 'caps' => array( 'nca_desk_signin' ) ),
	),
	's1'  => array( 'caps' => array( 'nca_book_for_others' ) ),
	's2'  => array( 'caps' => array( 'nca_book_for_others' ) ),
	's3'  => array( 'caps' => array( 'nca_book_for_others' ) ),
	's4'  => array( 'caps' => array( 'nca_book_for_others' ) ),
	's5'  => array( 'caps' => array( 'nca_book_for_others' ) ),
	's6'  => array( 'caps' => array( 'nca_book_for_others' ) ),
	's7'  => array( 'caps' => array( 'nca_book_for_others' ) ),
	's8'  => array( 'caps' => array( 'nca_book_for_others' ) ),
	's9'  => array( 'caps' => array( 'nca_book_for_others' ) ),
	's10' => array( 'caps' => array( 'nca_book_for_others' ) ),
	's11' => array( 'any' => array( 'nca_manage_blocks', 'nca_manage_reserved' ) ),
	's12' => array( 'caps' => array( 'nca_manage_settings' ) ),
	's13' => array( 'caps' => array( 'nca_manage_settings' ) ),
	's14' => array( 'caps' => array( 'nca_manage_members' ) ),
	's15' => array( 'caps' => array( 'nca_manage_members' ) ),
	's16' => array( 'any' => array( 'nca_manage_members', 'nca_manage_guests', 'nca_manage_suppliers', 'nca_manage_accommodation', 'nca_manage_reciprocal' ) ),
	's17' => array( 'any' => array( 'nca_manage_members', 'nca_manage_guests', 'nca_manage_suppliers', 'nca_manage_accommodation', 'nca_manage_reciprocal' ) ),
	's18' => array( 'caps' => array( 'nca_manage_reciprocal' ) ),
	's19' => array( 'caps' => array( 'nca_manage_staff' ) ),
	's26' => array( 'caps' => array( 'nca_view_visitors' ) ),
	's27' => array( 'caps' => array( 'nca_desk_signin' ) ),
	's28' => array( 'caps' => array( 'nca_desk_signin' ) ),
	's29' => array( 'caps' => array( 'nca_desk_signin' ) ),
	's30' => array( 'caps' => array( 'nca_desk_signin' ) ),
	's31' => array( 'caps' => array( 'nca_view_visitors' ) ),
	's32' => array( 'caps' => array( 'nca_register_visits' ) ),
	's20' => array( 'caps' => array( 'nca_view_logs' ) ),
	's21' => array( 'caps' => array( 'nca_view_logs' ) ),
	's22' => array( 'caps' => array( 'nca_view_logs' ) ),
	's23' => array( 'caps' => array( 'nca_book_for_others' ) ),
	's24' => array( 'caps' => array( 'nca_view_logs' ) ),
	's25' => array( 'any' => array( 'nca_manage_members', 'nca_manage_staff' ) ),
);
$filter_guide = static function ( array $guide ) use ( $staff_rules ): array {
	if ( 'staff' !== $guide['id'] ) {
		return $guide;
	}
	$allowed = static function ( array $rule ): bool {
		if ( ! empty( $rule['caps'] ) ) {
			foreach ( $rule['caps'] as $cap ) {
				if ( ! current_user_can( $cap ) ) {
					return false;
				}
			}
		}
		if ( ! empty( $rule['any'] ) ) {
			$ok = false;
			foreach ( $rule['any'] as $cap ) {
				if ( current_user_can( $cap ) ) {
					$ok = true;
					break;
				}
			}
			if ( ! $ok ) {
				return false;
			}
		}
		return true;
	};
	if ( isset( $guide['quick'] ) ) {
		$guide['quick'] = array_values( array_filter( $guide['quick'], static function ( $c ) use ( $staff_rules, $allowed ) {
			return empty( $staff_rules['quick'][ $c['title'] ] ) || $allowed( $staff_rules['quick'][ $c['title'] ] );
		} ) );
	}
	foreach ( $guide['sections'] as &$section ) {
		if ( empty( $section['items'] ) ) {
			continue;
		}
		$section['items'] = array_values( array_filter( $section['items'], static function ( $item ) use ( $staff_rules, $allowed ) {
			return empty( $staff_rules[ $item['id'] ] ) || $allowed( $staff_rules[ $item['id'] ] );
		} ) );
	}
	unset( $section );
	$guide['sections'] = array_values( array_filter( $guide['sections'], static fn( $s ) => ! empty( $s['items'] ) ) );
	return $guide;
};
$guides = array_map( $filter_guide, $guides );
$flags  = JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT;
nca_page_open( 'help', 'Help', 'How to use the ' . $club . ' app for golf and visitors' );
?>
<script type="application/json" id="nca-help"><?php echo wp_json_encode( array( 'guides' => $guides ), $flags ); // phpcs:ignore WordPress.Security.EscapeOutput ?></script>

<div x-data="helpPage" class="grid gap-6">
	<section class="relative overflow-hidden rounded-[32px] bg-gradient-to-br from-[#0f6145] to-[#0d4a7a] p-6 text-white shadow-[0_24px_60px_-24px_rgba(17,93,154,0.8)] sm:p-8 print:hidden">
		<div class="pointer-events-none absolute -right-12 -top-12 size-56 rounded-full bg-white/10" aria-hidden="true"></div>
		<div class="pointer-events-none absolute -bottom-16 left-1/3 size-56 rounded-full bg-fairway-400/25" aria-hidden="true"></div>
		<div class="relative">
			<p class="text-sm font-semibold text-white/95"><?php echo esc_html( $club ); ?></p>
			<h2 class="mt-1 text-3xl font-bold tracking-tight sm:text-4xl">How can we help?</h2>
			<p class="mt-2 max-w-xl text-white/95" x-text="guide.intro"></p>
			<label class="relative mt-5 block max-w-xl">
				<span class="sr-only">Search the help</span>
				<span class="pointer-events-none absolute left-4 top-1/2 -translate-y-1/2 text-slate-400"><?php nca_icon( 'search', 'size-5' ); ?></span>
				<input type="search" autocomplete="off" placeholder="Search, for example cancel or SMS" class="min-h-13 w-full rounded-2xl border-0 bg-surface/95 py-3.5 pl-12 pr-4 text-base text-ink placeholder:text-slate-400 focus:outline-none focus:ring-4 focus:ring-white/40" x-model="q">
			</label>
		</div>
	</section>

	<div class="flex flex-wrap items-center gap-2 print:hidden" x-show="multi" role="tablist" aria-label="Guides">
		<template x-for="g in data.guides" :key="g.id">
			<button type="button" role="tab" :aria-selected="aud === g.id && !searching" @click="setAud(g.id)" :class="aud === g.id && !searching ? 'nca-strong shadow-[0_8px_20px_-8px_rgba(15,107,74,0.55)]' : 'bg-surface/80 text-slate-600 ring-1 ring-slate-200'" class="min-h-11 rounded-full px-5 text-sm font-semibold transition" x-text="g.label"></button>
		</template>
	</div>

	<div class="grid gap-3 sm:grid-cols-3" x-show="!searching">
		<template x-for="(c, n) in guide.quick" :key="c.title">
			<div class="<?php nca_class( 'card' ); ?> flex items-start gap-3.5 p-4">
				<span class="grid size-11 shrink-0 place-items-center rounded-2xl bg-brand-50 text-brand-600"><svg class="size-5 fill-none stroke-current stroke-2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><use :href="'#i-' + c.icon"/></svg></span>
				<div><div class="text-[15px] font-bold" x-text="(n + 1) + '. ' + c.title"></div><p class="mt-0.5 text-sm text-slate-600" x-text="c.text"></p></div>
			</div>
		</template>
	</div>

	<nav class="-mx-4 overflow-x-auto px-4 [scrollbar-width:none] print:hidden" aria-label="Topics" x-show="!searching">
		<div class="flex gap-2">
			<template x-for="s in sections" :key="s.key">
				<button type="button" @click="jump(s.key)" class="inline-flex shrink-0 items-center gap-2 rounded-full bg-surface/80 px-4 py-2.5 text-sm font-semibold text-slate-600 ring-1 ring-slate-200 transition hover:text-ink">
					<svg class="size-4 fill-none stroke-current stroke-2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><use :href="'#i-' + s.icon"/></svg><span x-text="s.title"></span>
				</button>
			</template>
		</div>
	</nav>

	<p class="text-sm font-medium text-slate-500" x-show="searching" x-text="found + (found === 1 ? ' answer' : ' answers') + ' for ' + q.trim()"></p>
	<div class="<?php nca_class( 'card_pad' ); ?> text-center" x-show="searching && !found"><p class="font-semibold">Nothing matches that.</p><p class="mt-1 text-sm text-slate-500">Try a shorter word, or clear the search.</p></div>

	<div class="grid gap-8">
		<template x-for="s in sections" :key="s.key">
			<section :id="'h-' + s.key" class="scroll-mt-24">
				<div class="mb-3 flex items-center gap-3">
					<span class="grid size-10 place-items-center rounded-2xl nca-strong"><svg class="size-5 fill-none stroke-current stroke-2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><use :href="'#i-' + s.icon"/></svg></span>
					<h2 class="text-xl font-bold tracking-tight" x-text="s.title"></h2>
					<span x-show="s.who" class="<?php nca_class( 'pill' ); ?> bg-brand-50 text-brand-700" x-text="s.who"></span>
				</div>
				<div class="grid gap-2.5">
					<template x-for="it in s.items" :key="it.id">
						<article class="<?php nca_class( 'glass' ); ?> rounded-3xl">
							<h3>
								<button type="button" class="flex w-full items-center justify-between gap-4 px-5 py-4 text-left" @click="toggle(it.id)" :aria-expanded="isOpen(it.id)">
									<span class="text-[16px] font-semibold" x-text="it.q"></span>
									<span class="grid size-8 shrink-0 place-items-center rounded-full bg-slate-100 text-slate-500 transition" :class="isOpen(it.id) ? 'rotate-90 bg-brand-50 text-brand-600' : ''"><?php nca_icon( 'chevron-right', 'size-4' ); ?></span>
								</button>
							</h3>
							<div x-show="isOpen(it.id)" class="grid gap-3 px-5 pb-5 text-[15px] leading-relaxed text-slate-600">
								<template x-for="p in it.a" :key="p"><p x-text="p"></p></template>
								<ol class="grid gap-2" x-show="it.steps.length">
									<template x-for="(st, n) in it.steps" :key="st">
										<li class="flex items-start gap-3"><span class="mt-0.5 grid size-6 shrink-0 place-items-center rounded-full bg-brand-500 text-xs font-bold text-white" x-text="n + 1"></span><span x-text="st"></span></li>
									</template>
								</ol>
								<p class="flex items-start gap-2.5 rounded-2xl bg-fairway-50 p-3.5 text-sm font-medium text-fairway-700" x-show="it.tip"><?php nca_icon( 'sparkles', 'size-4 mt-0.5' ); ?><span x-text="it.tip"></span></p>
							</div>
						</article>
					</template>
				</div>
			</section>
		</template>
	</div>

	<section class="<?php nca_class( 'card_pad' ); ?> flex flex-wrap items-center justify-between gap-4 print:hidden">
		<div><h2 class="text-lg font-bold">Still stuck?</h2><p class="mt-0.5 text-sm text-slate-600">The club office can help with anything this page does not cover.</p></div>
		<?php if ( $s['support_phone'] ) : ?>
			<a class="<?php nca_class( 'primary' ); ?>" href="tel:<?php echo esc_attr( preg_replace( '/[^\d+]/', '', $s['support_phone'] ) ); ?>"><?php nca_icon( 'phone' ); ?>Call <?php echo esc_html( $s['support_phone'] ); ?></a>
		<?php endif; ?>
	</section>
</div>
<?php
nca_page_close( 'help' );
get_footer();

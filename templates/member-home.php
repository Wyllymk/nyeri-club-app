<?php
/** Member home: the next tee time, then your guests. */
defined( 'ABSPATH' ) || exit;
get_header();
$user  = wp_get_current_user();
$today = NCA\Core\Clock::today();
$day   = NCA\Core\Clock::at( $today, '00:00' )->format( 'l j F' );
nca_page_open( 'home', 'Home', 'Your tee times and your guests' );
$golf_on   = nca_module_on( 'golf' );
$guests_on = nca_module_on( 'guests' );
?>
<div x-data="memberHome" class="grid gap-6">
	<section class="<?php nca_class( 'card_pad' ); ?> relative overflow-hidden">
		<div class="pointer-events-none absolute -right-10 -top-14 size-44 rounded-full bg-gold-300/25 blur-3xl" aria-hidden="true"></div>
		<p class="text-sm font-semibold text-slate-500"><?php echo esc_html( $day ); ?></p>
		<h1 class="mt-1 text-3xl font-bold tracking-tight">Hello, <?php echo esc_html( $user->first_name ?: $user->display_name ); ?></h1>
		<?php if ( $golf_on ) : ?>
			<p class="mt-1 text-slate-600" x-show="!loading" x-text="next ? 'Your next round is booked.' : 'No round booked yet. The course is open.'"></p>
		<?php else : ?>
			<p class="mt-1 text-slate-600">Welcome to the club app.</p>
		<?php endif; ?>
	</section>

	<?php if ( $golf_on || $guests_on ) : ?>
	<section class="grid grid-cols-2 gap-3">
		<?php if ( $golf_on ) : ?>
			<a href="<?php echo esc_url( home_url( '/book' ) ); ?>" class="<?php nca_class( 'primary' ); ?> min-h-[4.5rem] flex-col gap-1 !rounded-[26px] px-4">
				<?php nca_icon( 'flag', 'size-6' ); ?>
				<span>Book a tee time</span>
			</a>
		<?php endif; ?>
		<?php if ( $guests_on ) : ?>
			<a href="<?php echo esc_url( home_url( '/my-guests?add=1' ) ); ?>" class="<?php nca_class( 'soft' ); ?> min-h-[4.5rem] flex-col gap-1 !rounded-[26px] px-4">
				<?php nca_icon( 'user-plus', 'size-6' ); ?>
				<span>Register a guest</span>
			</a>
		<?php endif; ?>
	</section>
	<?php endif; ?>

	<div x-show="loading" class="grid gap-3" aria-hidden="true"><?php nca_skel( 'h-40' ); nca_skel( 'h-24' ); ?></div>

	<p x-show="error" x-cloak class="<?php nca_class( 'cloak' ); ?> rounded-2xl bg-rose-50 p-4 text-sm font-medium text-rose-700" x-text="error" role="alert"></p>

	<?php if ( $golf_on ) : ?>
	<section x-show="!loading && next" x-cloak class="<?php nca_class( 'cloak', 'card_pad' ); ?> relative overflow-hidden">
		<div class="pointer-events-none absolute -right-12 -bottom-16 size-48 rounded-full bg-brand-400/20 blur-3xl" aria-hidden="true"></div>
		<div class="flex items-start justify-between gap-3">
			<div>
				<p class="text-xs font-bold uppercase tracking-wider text-brand-600">Next tee time</p>
				<div class="mt-2 flex items-end gap-2">
					<span class="text-5xl font-bold leading-none tracking-tight" x-text="next ? clock(next.time).t : ''"></span>
					<span class="pb-1 text-sm font-bold uppercase text-slate-500" x-text="next ? clock(next.time).p : ''"></span>
				</div>
				<p class="mt-1 font-semibold text-slate-700" x-text="next ? longDay(next.date) : ''"></p>
			</div>
			<span class="<?php nca_class( 'pill' ); ?>" :class="next && next.nine === 'back' ? 'bg-fairway-50 text-fairway-700' : 'bg-brand-50 text-brand-700'" x-text="next ? (next.nine === 'back' ? 'Back 9' : 'Front 9') : ''"></span>
		</div>
		<p class="mt-3 text-sm text-slate-500" x-show="next && next.others > 0" x-text="next ? 'With ' + next.others + (next.others === 1 ? ' other player' : ' other players') : ''"></p>
		<div class="mt-4 flex flex-wrap gap-2">
			<a href="<?php echo esc_url( home_url( '/book' ) ); ?>" class="<?php nca_class( 'soft', 'sm' ); ?>"><?php nca_icon( 'calendar-days', 'size-4' ); ?>Tee sheet</a>
			<?php if ( $guests_on ) : ?>
				<a href="<?php echo esc_url( home_url( '/my-guests' ) ); ?>" class="<?php nca_class( 'soft', 'sm' ); ?>"><?php nca_icon( 'users', 'size-4' ); ?>My guests</a>
			<?php endif; ?>
		</div>
	</section>

	<section x-show="!loading && !next" x-cloak class="<?php nca_class( 'cloak', 'card_pad' ); ?> text-center">
		<span class="mx-auto grid size-14 place-items-center rounded-full bg-brand-50 text-brand-600"><?php nca_icon( 'flag', 'size-7' ); ?></span>
		<h2 class="mt-3 text-lg font-bold">No tee time booked</h2>
		<p class="mt-1 text-slate-600">Pick a day and a slot. It takes a minute.</p>
		<a href="<?php echo esc_url( home_url( '/book' ) ); ?>" class="<?php nca_class( 'primary', 'sm' ); ?> mt-4"><?php nca_icon( 'flag', 'size-4' ); ?>Book a tee time</a>
	</section>

	<section x-show="!loading && later.length" x-cloak class="<?php nca_class( 'cloak' ); ?>">
		<h2 class="mb-3 text-lg font-bold tracking-tight">After that</h2>
		<ul class="grid gap-2.5">
			<template x-for="b in later" :key="b.id">
				<li class="<?php nca_class( 'card' ); ?> flex items-center gap-3 p-4">
					<span class="text-lg font-bold" x-text="clock(b.time).t + ' ' + clock(b.time).p"></span>
					<span class="min-w-0 flex-1 break-words text-sm text-slate-600" x-text="longDay(b.date)"></span>
					<a href="<?php echo esc_url( home_url( '/book' ) ); ?>" class="text-sm font-semibold text-brand-600">View</a>
				</li>
			</template>
		</ul>
	</section>
	<?php endif; ?>

	<?php if ( $guests_on ) : ?>
	<section x-show="!loading" x-cloak class="<?php nca_class( 'cloak' ); ?>">
		<div class="mb-3 flex items-end justify-between gap-3">
			<h2 class="text-lg font-bold tracking-tight">Your guests</h2>
			<a href="<?php echo esc_url( home_url( '/my-guests' ) ); ?>" class="text-sm font-semibold text-brand-600">All guests</a>
		</div>
		<ul class="grid gap-2.5" x-show="guests.length">
			<template x-for="v in guests" :key="v.id">
				<li class="<?php nca_class( 'card' ); ?> flex items-center gap-3 p-4">
					<span class="min-w-0 flex-1">
						<span class="block break-words font-semibold" x-text="v.guest"></span>
						<span class="block text-sm text-slate-500" x-text="shortDay(v.date) + (v.in ? ' · in at ' + time(v.in) : '')"></span>
					</span>
					<span class="<?php nca_class( 'pill' ); ?>" :class="guestTone(v)" x-text="guestStatus(v)"></span>
				</li>
			</template>
		</ul>
		<div x-show="!guests.length" class="<?php nca_class( 'card_pad' ); ?> text-center">
			<p class="font-semibold">No guests yet</p>
			<p class="mt-1 text-sm text-slate-500">Add a guest and book their visit before they arrive.</p>
			<a href="<?php echo esc_url( home_url( '/my-guests' ) ); ?>" class="<?php nca_class( 'soft', 'sm' ); ?> mt-3"><?php nca_icon( 'user-plus', 'size-4' ); ?>Add a guest</a>
		</div>
	</section>
	<?php endif; ?>
</div>
<?php
nca_page_close( 'home' );
get_footer();

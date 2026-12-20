<?php
/** Desk home: today's visitors and today's flights on one screen. */
defined( 'ABSPATH' ) || exit;
get_header();
get_template_part( 'template-parts/layout/staff-open', null, array( 'active' => 'desk', 'title' => 'Today', 'subtitle' => 'Visitors and flights for today' ) );
$golf_on   = nca_module_on( 'golf' ) && current_user_can( 'nca_view_sheet' );
$guests_on = nca_module_on( 'guests' );
$can_reg   = current_user_can( 'nca_register_visits' );
?>
<div x-data="deskHome(<?php echo $golf_on ? 'true' : 'false'; ?>)" class="grid gap-5">
	<div class="flex flex-wrap items-center justify-between gap-2">
		<div>
			<p class="text-sm font-semibold text-slate-500" x-text="longDay(date)"></p>
			<h2 class="text-2xl font-bold tracking-tight">Today at the club</h2>
		</div>
		<div class="flex flex-wrap gap-2">
			<?php if ( $guests_on && $can_reg ) : ?>
				<a href="<?php echo esc_url( home_url( '/visitors' ) ); ?>" class="<?php nca_class( 'primary', 'sm' ); ?>"><?php nca_icon( 'plus', 'size-4' ); ?>Register visit</a>
			<?php endif; ?>
			<?php if ( $golf_on ) : ?>
				<a href="<?php echo esc_url( home_url( '/tee-sheet' ) ); ?>" class="<?php nca_class( 'soft', 'sm' ); ?>"><?php nca_icon( 'calendar-days', 'size-4' ); ?>Tee sheet</a>
			<?php endif; ?>
			<button type="button" class="<?php nca_class( 'icon_btn' ); ?>" @click="load" aria-label="Refresh"><?php nca_icon( 'refresh-cw', 'size-5' ); ?></button>
		</div>
	</div>

	<div class="grid grid-cols-2 gap-3 lg:grid-cols-4">
		<div class="<?php nca_class( 'card' ); ?> p-4">
			<div class="text-3xl font-bold tracking-tight" x-text="counts.expected"></div>
			<div class="text-sm font-medium text-slate-500">Visitors expected</div>
		</div>
		<div class="<?php nca_class( 'card' ); ?> p-4">
			<div class="text-3xl font-bold tracking-tight text-fairway-600" x-text="counts.inside"></div>
			<div class="text-sm font-medium text-slate-500">Inside now</div>
		</div>
		<div class="<?php nca_class( 'card' ); ?> p-4">
			<div class="text-3xl font-bold tracking-tight text-amber-600" x-text="counts.waiting"></div>
			<div class="text-sm font-medium text-slate-500">Not arrived</div>
		</div>
		<?php if ( $golf_on ) : ?>
			<div class="<?php nca_class( 'card' ); ?> p-4">
				<div class="text-3xl font-bold tracking-tight" x-text="flightsToday"></div>
				<div class="text-sm font-medium text-slate-500">Flights today</div>
			</div>
		<?php endif; ?>
	</div>

	<div class="grid grid-cols-2 gap-1 rounded-2xl bg-slate-100/90 p-1 sm:max-w-md" role="tablist">
		<button type="button" role="tab" :aria-selected="tab === 'arrivals'" @click="tab = 'arrivals'" :class="tab === 'arrivals' ? 'bg-surface shadow-sm text-ink' : 'text-slate-500'" class="min-h-11 rounded-xl text-sm font-semibold transition">Visitors <span class="ml-1 rounded-full bg-brand-500 px-2 py-0.5 text-xs text-white" x-text="counts.expected"></span></button>
		<?php if ( $golf_on ) : ?>
			<button type="button" role="tab" :aria-selected="tab === 'flights'" @click="tab = 'flights'" :class="tab === 'flights' ? 'bg-surface shadow-sm text-ink' : 'text-slate-500'" class="min-h-11 rounded-xl text-sm font-semibold transition">Flights <span class="ml-1 rounded-full bg-slate-300 px-2 py-0.5 text-xs text-slate-700" x-text="flightsToday"></span></button>
		<?php endif; ?>
	</div>

	<p x-show="error" x-cloak class="<?php nca_class( 'cloak' ); ?> rounded-2xl bg-rose-50 p-4 text-sm font-medium text-rose-700" x-text="error" role="alert"></p>
	<div x-show="loading" aria-hidden="true"><?php get_template_part( 'template-parts/skeletons/visitor-cards', null, array( 'rows' => 3 ) ); ?></div>

	<div x-show="!loading && tab === 'arrivals'" x-cloak class="<?php nca_class( 'cloak' ); ?> grid gap-2.5">
		<ul class="grid gap-3 md:grid-cols-2 xl:grid-cols-3" x-show="arrivals.length">
			<template x-for="r in arrivals" :key="r.kind + '-' + r.id">
				<li class="<?php nca_class( 'glass' ); ?> flex min-w-0 flex-col rounded-3xl p-4 sm:p-5">
					<div class="flex items-start gap-3">
						<span class="grid size-11 shrink-0 place-items-center rounded-full bg-brand-500 text-sm font-bold text-white sm:size-12 sm:text-base" x-text="initials(r)"></span>
						<div class="min-w-0 flex-1">
							<div class="flex flex-wrap items-center gap-x-2 gap-y-1">
								<span class="min-w-0 break-words text-[15px] font-bold leading-snug" x-text="r.name"></span>
								<span class="<?php nca_class( 'pill' ); ?>" :class="kindTone(r.kind)" x-text="kindPill(r.kind)"></span>
								<span class="<?php nca_class( 'pill' ); ?>" :class="statusTone(r)" x-text="statusText(r)"></span>
							</div>
							<p class="mt-1 break-words text-sm leading-snug text-slate-500" x-text="r.detail"></p>
						</div>
					</div>

					<div class="mt-4 grid gap-2 rounded-2xl bg-surface/70 px-3.5 py-3" :class="r.out ? 'grid-cols-2' : 'grid-cols-1'" x-show="r.in || r.out">
						<div class="min-w-0" x-show="r.in">
							<span class="block text-[10px] font-semibold uppercase tracking-wide text-slate-400">In</span>
							<span class="block truncate text-[13px] font-semibold text-slate-700" x-text="time(r.in)"></span>
						</div>
						<div class="min-w-0" x-show="r.out">
							<span class="block text-[10px] font-semibold uppercase tracking-wide text-slate-400">Out</span>
							<span class="block truncate text-[13px] font-semibold text-slate-700" x-text="time(r.out)"></span>
						</div>
					</div>

					<div class="mt-auto flex flex-wrap gap-2 pt-4" x-show="!r.out">
						<span class="flex w-full flex-wrap gap-2" x-show="r.kind === 'guest'">
							<button type="button" class="<?php nca_class( 'gold', 'sm' ); ?> min-w-0 flex-1 justify-center" x-show="r.status === 'unapproved'" @click="approve(r)"><?php nca_icon( 'check', 'size-4' ); ?>Approve</button>
							<button type="button" class="<?php nca_class( 'primary', 'sm' ); ?> min-w-0 flex-1 justify-center" x-show="!r.in && r.status !== 'unapproved'" @click="signIn(r)"><?php nca_icon( 'log-in', 'size-4' ); ?>Sign in</button>
							<button type="button" class="<?php nca_class( 'soft', 'sm' ); ?> min-w-0 flex-1 justify-center" x-show="r.in && !r.out" @click="signOut(r)"><?php nca_icon( 'log-out', 'size-4' ); ?>Sign out</button>
						</span>
						<span class="flex w-full" x-show="r.kind !== 'guest'">
							<a href="<?php echo esc_url( home_url( '/visitors' ) ); ?>" class="<?php nca_class( 'soft', 'sm' ); ?> min-w-0 flex-1 justify-center"><?php nca_icon( 'door-open', 'size-4' ); ?>Open desk</a>
						</span>
					</div>
				</li>
			</template>
		</ul>
		<div x-show="!arrivals.length" class="<?php nca_class( 'card_pad' ); ?> text-center">
			<span class="mx-auto grid size-14 place-items-center rounded-full bg-brand-50 text-brand-600"><?php nca_icon( 'door-open', 'size-7' ); ?></span>
			<h3 class="mt-3 text-lg font-bold">No visitors today</h3>
			<p class="mt-1 text-sm text-slate-500">Register a visit when a guest is expected.</p>
		</div>
	</div>

	<?php if ( $golf_on ) : ?>
	<div x-show="!loading && tab === 'flights'" x-cloak class="<?php nca_class( 'cloak' ); ?> grid gap-2.5">
		<ul class="grid gap-2.5" x-show="flights.length">
			<template x-for="(f, i) in flights" :key="f.time + '-' + i">
				<li class="<?php nca_class( 'glass' ); ?> flex items-center gap-3 rounded-3xl p-3.5">
					<span class="w-[4.5rem] shrink-0 text-center">
						<span class="block text-xl font-bold leading-none tracking-tight" x-text="clock(f.time).t"></span>
						<span class="mt-1 block text-[11px] font-semibold uppercase text-slate-500" x-text="clock(f.time).p"></span>
					</span>
					<span class="min-w-0 flex-1">
						<span class="block break-words font-semibold leading-snug" x-text="guestNames(f)"></span>
						<span class="block text-xs text-slate-500" x-text="f.count + (f.count === 1 ? ' player' : ' players') + (f.nine === 'back' ? ' · back 9' : '')"></span>
					</span>
					<a href="<?php echo esc_url( home_url( '/tee-sheet' ) ); ?>" class="text-sm font-semibold text-brand-600">Tee sheet</a>
				</li>
			</template>
		</ul>
		<div x-show="!flights.length" class="<?php nca_class( 'card_pad' ); ?> text-center">
			<span class="mx-auto grid size-14 place-items-center rounded-full bg-brand-50 text-brand-600"><?php nca_icon( 'flag', 'size-7' ); ?></span>
			<h3 class="mt-3 text-lg font-bold">No flights booked</h3>
			<p class="mt-1 text-sm text-slate-500">Today's tee sheet is open.</p>
			<a href="<?php echo esc_url( home_url( '/tee-sheet' ) ); ?>" class="<?php nca_class( 'soft', 'sm' ); ?> mt-3">Open the tee sheet</a>
		</div>
	</div>
	<?php endif; ?>
	<!-- Sign in with identity number -->
	<div x-show="punch.open" x-cloak class="<?php nca_class( 'backdrop', 'cloak' ); ?>" @click.self="closePunch" @keydown.escape.window="closePunch">
		<div class="<?php nca_class( 'sheet' ); ?>" role="dialog" x-trap.noscroll.inert="punch.open" aria-modal="true" aria-label="Sign in">
			<div class="mb-4 flex items-start justify-between gap-3">
				<div>
					<h2 class="text-xl font-bold tracking-tight">Sign in</h2>
					<p class="mt-1 text-sm text-slate-500" x-text="punch.row ? punch.row.name + ' · ' + punch.row.detail : ''"></p>
				</div>
				<button type="button" class="<?php nca_class( 'icon_btn' ); ?>" @click="closePunch" aria-label="Close"><?php nca_icon( 'x' ); ?></button>
			</div>
			<div class="grid gap-3">
				<label>
					<span class="<?php nca_class( 'label' ); ?>">Identity number<?php nca_req(); ?></span>
					<input class="<?php nca_class( 'input' ); ?>" x-model="punch.id_number" autocomplete="off" placeholder="Check the card if the club asks for it">
				</label>
				<p class="rounded-2xl bg-rose-50 p-3.5 text-sm font-medium text-rose-700" x-show="punch.error" x-text="punch.error" role="alert"></p>
				<div class="grid grid-cols-2 gap-2.5">
					<button type="button" class="<?php nca_class( 'soft' ); ?>" @click="closePunch">Cancel</button>
					<button type="button" class="<?php nca_class( 'primary' ); ?>" @click="confirmPunch" :disabled="punch.saving"><?php nca_icon( 'log-in' ); ?><span x-text="punch.saving ? 'Signing in' : 'Sign in'"></span></button>
				</div>
			</div>
		</div>
	</div>
</div>
<?php
get_template_part( 'template-parts/layout/staff-close', null, array( 'active' => 'desk' ) );
get_footer();

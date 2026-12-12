<?php
defined( 'ABSPATH' ) || exit;
get_header();
get_template_part( 'template-parts/layout/staff-open', null, array( 'active' => 'staff', 'title' => 'Dashboard', 'subtitle' => 'The course and the gate, together' ) );
?>
<div x-data="dashboardPage" class="grid gap-5">
	<div class="flex flex-wrap items-center justify-between gap-3">
		<p class="text-lg font-semibold text-slate-600" x-text="todayLabel"></p>
		<div class="flex flex-wrap gap-2">
			<a href="<?php echo esc_url( home_url( '/visitors' ) ); ?>" class="<?php nca_class( 'primary', 'sm' ); ?>"><?php nca_icon( 'door-open', 'size-4' ); ?>Register a visitor</a>
			<a href="<?php echo esc_url( home_url( '/tee-sheet' ) ); ?>" class="<?php nca_class( 'soft', 'sm' ); ?>"><?php nca_icon( 'flag', 'size-4' ); ?>New booking</a>
		</div>
	</div>

	<div x-show="loading" class="grid grid-cols-2 gap-3 lg:grid-cols-4" aria-hidden="true">
		<?php for ( $i = 0; $i < 4; $i++ ) { nca_skel( 'h-28' ); } ?>
	</div>

	<div x-show="!loading" x-cloak class="<?php nca_class( 'cloak' ); ?> grid gap-6">
		<p x-show="data.closed" class="rounded-2xl bg-amber-50 p-4 text-sm font-semibold text-amber-800">The course is closed today.</p>

		<section class="grid gap-3">
			<div class="flex items-end justify-between gap-3">
				<div>
					<h2 class="text-xl font-bold tracking-tight">On the course</h2>
					<p class="text-sm text-slate-500">Tee times and the sheet for today</p>
				</div>
			</div>
			<div class="grid grid-cols-2 gap-3 lg:grid-cols-4">
				<template x-for="c in golfCards" :key="c.label">
					<div class="<?php nca_class( 'card' ); ?> p-4 sm:p-5">
						<span class="grid size-10 place-items-center rounded-2xl" :class="c.tone"><svg class="size-5 fill-none stroke-current stroke-2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><use :href="'#i-' + c.icon"/></svg></span>
						<div class="mt-3 text-3xl font-bold tracking-tight" x-text="c.value"></div>
						<div class="text-sm font-medium text-slate-500" x-text="c.label"></div>
					</div>
				</template>
			</div>
		</section>

		<section class="grid gap-3">
			<div class="flex items-end justify-between gap-3">
				<div>
					<h2 class="text-xl font-bold tracking-tight">At the gate</h2>
					<p class="text-sm text-slate-500">Guests, suppliers, reciprocal visitors and stays</p>
				</div>
			</div>
			<div class="grid grid-cols-2 gap-3 lg:grid-cols-4">
				<template x-for="c in visitorCards" :key="c.label">
					<div class="<?php nca_class( 'card' ); ?> p-4 sm:p-5">
						<span class="grid size-10 place-items-center rounded-2xl" :class="c.tone"><svg class="size-5 fill-none stroke-current stroke-2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><use :href="'#i-' + c.icon"/></svg></span>
						<div class="mt-3 text-3xl font-bold tracking-tight" x-text="c.value"></div>
						<div class="text-sm font-medium text-slate-500" x-text="c.label"></div>
					</div>
				</template>
			</div>
		</section>

		<div class="grid gap-5 lg:grid-cols-[1.35fr_1fr]">
			<section class="<?php nca_class( 'card_pad' ); ?> self-start">
				<div class="mb-3 flex items-center justify-between gap-3">
					<h2 class="text-lg font-bold">Who is coming today</h2>
					<a href="<?php echo esc_url( home_url( '/visitors' ) ); ?>" class="text-sm font-semibold text-brand-600">Front desk</a>
				</div>
				<ul class="grid gap-2">
					<template x-for="r in data.roster" :key="r.kind + r.id">
						<li class="flex items-center gap-3 rounded-2xl bg-surface/70 p-3">
							<span class="grid size-9 shrink-0 place-items-center rounded-full bg-brand-100 text-sm font-bold text-brand-700" x-text="r.name.charAt(0)"></span>
							<span class="min-w-0 flex-1">
								<span class="block truncate text-sm font-bold" x-text="r.name"></span>
								<span class="block truncate text-xs text-slate-500" x-text="r.detail"></span>
							</span>
							<span class="<?php nca_class( 'pill' ); ?> hidden sm:inline-flex" :class="kindTone(r.kind)" x-text="kindLabel(r.kind)"></span>
							<span class="<?php nca_class( 'pill' ); ?>" :class="stateTone(r)" x-text="state(r)"></span>
						</li>
					</template>
					<li x-show="!data.roster.length" class="rounded-2xl bg-surface/70 p-4 text-center text-sm text-slate-500">Nobody is expected today.</li>
				</ul>
				<p class="mt-3 text-sm text-slate-500" x-show="data.visitors && data.visitors.expected > data.roster.length">
					<a href="<?php echo esc_url( home_url( '/visitors' ) ); ?>" class="font-semibold text-brand-600">See all <span x-text="data.visitors.expected"></span> visitors</a>
				</p>
			</section>

			<div class="grid content-start gap-5">
				<section class="<?php nca_class( 'card_pad' ); ?>">
					<div class="mb-3 flex items-center justify-between gap-3">
						<h2 class="text-lg font-bold">Next tee times</h2>
						<a href="<?php echo esc_url( home_url( '/tee-sheet' ) ); ?>" class="text-sm font-semibold text-brand-600">Tee sheet</a>
					</div>
					<ul class="grid gap-2">
						<template x-for="n in data.next" :key="n.time + n.nine + n.players.length">
							<li class="flex items-center gap-3 rounded-2xl bg-surface/70 p-3">
								<span class="w-16 shrink-0 text-center text-sm font-bold" x-text="clock(n.time).t + ' ' + clock(n.time).p"></span>
								<span class="min-w-0 flex-1 truncate text-sm font-medium text-slate-600" x-text="names(n)"></span>
								<span class="<?php nca_class( 'pill' ); ?>" :class="n.nine === 'back' ? 'bg-fairway-50 text-fairway-700' : 'bg-brand-50 text-brand-700'" x-text="n.nine === 'back' ? 'Back 9' : 'Front 9'"></span>
							</li>
						</template>
						<li x-show="!data.next.length" class="rounded-2xl bg-surface/70 p-4 text-center text-sm text-slate-500">No more bookings today.</li>
					</ul>
				</section>

				<section class="<?php nca_class( 'card_pad' ); ?> grid content-start gap-2.5">
					<h2 class="text-lg font-bold">Quick actions</h2>
					<a href="<?php echo esc_url( home_url( '/visitors' ) ); ?>" class="<?php nca_class( 'soft' ); ?> justify-start"><?php nca_icon( 'door-open' ); ?>Register a visitor</a>
					<a href="<?php echo esc_url( home_url( '/members?new=1' ) ); ?>" class="<?php nca_class( 'soft' ); ?> justify-start"><?php nca_icon( 'user-plus' ); ?>Add a member</a>
					<a href="<?php echo esc_url( home_url( '/reciprocal?new=1' ) ); ?>" class="<?php nca_class( 'soft' ); ?> justify-start"><?php nca_icon( 'handshake' ); ?>Add a reciprocal visitor</a>
					<a href="<?php echo esc_url( home_url( '/tee-sheet' ) ); ?>" class="<?php nca_class( 'soft' ); ?> justify-start"><?php nca_icon( 'flag' ); ?>Book a tee time</a>
					<div x-show="data.sms_failed > 0" x-cloak class="<?php nca_class( 'cloak' ); ?> rounded-2xl bg-rose-50 p-3.5 text-sm font-semibold text-rose-700">
						<span x-text="data.sms_failed"></span> messages failed in the last day. <a class="underline" href="<?php echo esc_url( home_url( '/sms-logs?status=failed' ) ); ?>">Check the logs</a>
					</div>
				</section>
			</div>
		</div>
	</div>
</div>
<?php
get_template_part( 'template-parts/layout/staff-close', null, array( 'active' => 'staff' ) );
get_footer();

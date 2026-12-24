<?php
defined( 'ABSPATH' ) || exit;
$can_manage = current_user_can( 'nca_manage_accommodation' );
get_header();
get_template_part( 'template-parts/layout/staff-open', null, array( 'active' => 'staff-accommodation', 'title' => 'Accommodation', 'subtitle' => 'Rooms and overnight guests' ) );
?>
<div x-data="accommodationPage" class="grid gap-4">
	<div class="<?php nca_class( 'card' ); ?> flex flex-wrap items-center gap-1.5 p-2.5" role="tablist" aria-label="Accommodation views">
		<button type="button" role="tab" :aria-selected="tab === 'guests'" :tabindex="tab === 'guests' ? 0 : -1" @click="setTab('guests')" class="inline-flex min-h-11 flex-1 items-center justify-center gap-2 rounded-2xl px-4 text-sm font-semibold transition sm:flex-none" :class="tab === 'guests' ? 'nca-strong shadow-[0_8px_20px_-8px_rgba(15,107,74,0.55)]' : 'bg-surface/80 text-slate-600 border border-slate-200'"><?php nca_icon( 'users', 'size-4' ); ?>Guests</button>
		<button type="button" role="tab" :aria-selected="tab === 'stays'" :tabindex="tab === 'stays' ? 0 : -1" @click="setTab('stays')" class="inline-flex min-h-11 flex-1 items-center justify-center gap-2 rounded-2xl px-4 text-sm font-semibold transition sm:flex-none" :class="tab === 'stays' ? 'nca-strong shadow-[0_8px_20px_-8px_rgba(15,107,74,0.55)]' : 'bg-surface/80 text-slate-600 border border-slate-200'"><?php nca_icon( 'bed', 'size-4' ); ?>Stays</button>
	</div>

<template x-if="tab === 'guests'">
<div x-cloak class="<?php nca_class( 'cloak' ); ?> grid gap-3">
	<h2 class="text-xl font-bold tracking-tight">Guest register</h2>
	<?php
	get_template_part(
		'template-parts/visitor-directory',
		null,
		array(
			'type'       => 'accom-guests',
			'add'        => 'Add overnight guest',
			'can_add'    => $can_manage,
			'can_delete' => false,
		)
	);
	?>
</div>
</template>

<template x-if="tab === 'stays'">
<div x-data="stayBook" x-cloak class="<?php nca_class( 'cloak' ); ?> grid gap-5">
	<div class="flex flex-wrap items-center gap-2">
		<label class="relative w-full min-w-0 sm:min-w-[12rem] sm:flex-1">
			<span class="sr-only">Search stays</span>
			<span class="pointer-events-none absolute left-4 top-1/2 -translate-y-1/2 text-slate-400"><?php nca_icon( 'search', 'size-4' ); ?></span>
			<input type="search" autocomplete="off" class="<?php nca_class( 'input' ); ?> pl-11" placeholder="Guest, phone or room" x-model="q" @input.debounce.300ms="reload">
		</label>
		<?php if ( $can_manage ) : ?>
			<button type="button" class="<?php nca_class( 'primary' ); ?> grow justify-center sm:grow-0" @click="openNew"><?php nca_icon( 'plus' ); ?>New stay</button>
		<?php endif; ?>
	</div>

	<div x-show="loading" aria-hidden="true"><?php get_template_part( 'template-parts/skeletons/people-rows', null, array( 'rows' => 5 ) ); ?></div>
	<p x-show="error" class="rounded-2xl bg-rose-50 p-4 text-sm font-medium text-rose-700" x-text="error" role="alert"></p>

	<ul x-show="!loading" x-cloak class="<?php nca_class( 'cloak' ); ?> grid gap-2.5 lg:grid-cols-2">
		<template x-for="s in filtered" :key="s.id">
			<li>
				<button type="button" class="<?php nca_class( 'glass' ); ?> flex w-full items-center gap-3.5 rounded-3xl p-3.5 text-left" @click="openStay(s)">
					<span class="grid size-12 shrink-0 place-items-center rounded-full bg-brand-100 text-base font-bold text-brand-700" x-text="initials(s)"></span>
					<span class="min-w-0 flex-1">
						<span class="flex items-start gap-2">
							<span class="min-w-0 flex-1 break-words text-[15px] font-bold leading-snug" x-text="s.guest"></span>
							<span class="<?php nca_class( 'pill' ); ?> mt-0.5 shrink-0" :class="s.inside ? 'bg-fairway-50 text-fairway-700' : s.out ? 'bg-slate-100 text-slate-500' : 'bg-amber-50 text-amber-700'" x-text="s.inside ? 'Inside' : s.out ? 'Checked out' : 'Expected'"></span>
						</span>
						<span class="mt-1 block break-words text-[13px] leading-snug text-slate-500" x-text="'Room ' + (s.room || 'unset') + ' · ' + day(s.check_in) + ' to ' + (s.check_out ? day(s.check_out) : 'open')"></span>
					</span>
					<span class="self-center text-slate-400"><?php nca_icon( 'chevron-right', 'size-4' ); ?></span>
				</button>
			</li>
		</template>
	</ul>
	<div x-show="!loading && !filtered.length && !error" x-cloak class="<?php nca_class( 'card_pad', 'cloak' ); ?> text-center">
		<p class="font-semibold">No stays</p>
		<p class="mt-1 text-sm text-slate-500">Book a room for an overnight guest.</p>
	</div>

	<div x-show="drawer.open" x-cloak class="<?php nca_class( 'backdrop', 'cloak' ); ?>" @click.self="close" @keydown.escape.window="close">
		<div class="<?php nca_class( 'sheet' ); ?>" role="dialog" x-trap.noscroll.inert="drawer.open" aria-modal="true" aria-label="Stay">
			<div class="mb-4 flex items-start justify-between gap-3">
				<div>
					<h2 class="text-xl font-bold tracking-tight" x-text="drawer.mode === 'create' ? 'New stay' : drawer.record.guest"></h2>
					<p class="mt-1 text-sm text-slate-500" x-show="drawer.mode !== 'create'" x-text="'Room ' + (drawer.record.room || 'unset')"></p>
				</div>
				<button type="button" class="<?php nca_class( 'icon_btn' ); ?>" @click="close" aria-label="Close"><?php nca_icon( 'x' ); ?></button>
			</div>

			<div x-show="drawer.mode === 'create'" class="grid gap-4">
				<label>
					<span class="<?php nca_class( 'label' ); ?>">Guest<?php nca_req(); ?></span>
					<select class="<?php nca_class( 'input' ); ?>" x-model="drawer.form.guest_id">
						<option value="">Pick a guest</option>
						<template x-for="g in guests" :key="g.id"><option :value="g.id" x-text="g.name + ' · ' + g.phone"></option></template>
					</select>
					<p class="<?php nca_class( 'err' ); ?>" x-show="drawer.errors.guest_id" x-text="drawer.errors.guest_id"></p>
				</label>
				<div class="grid gap-4 sm:grid-cols-2">
					<template x-for="f in fields" :key="f.key">
						<div :class="f.wide ? 'sm:col-span-2' : ''">
							<label class="<?php nca_class( 'label' ); ?>"><span x-text="f.label"></span><span class="nca-req" x-show="f.req" aria-hidden="true">*</span></label>
							<textarea x-show="f.area" class="<?php nca_class( 'input' ); ?> min-h-24 py-3" x-model="drawer.form[f.key]"></textarea>
							<input x-show="!f.area" :type="f.type" class="<?php nca_class( 'input' ); ?>" x-model="drawer.form[f.key]">
							<p class="<?php nca_class( 'err' ); ?>" x-show="drawer.errors[f.key]" x-text="drawer.errors[f.key]"></p>
						</div>
					</template>
				</div>
				<div class="grid grid-cols-2 gap-2.5">
					<button type="button" class="<?php nca_class( 'soft' ); ?>" @click="close">Cancel</button>
					<button type="button" class="<?php nca_class( 'primary' ); ?>" @click="save" :disabled="drawer.saving"><?php nca_icon( 'check' ); ?>Save stay</button>
				</div>
			</div>

			<div x-show="drawer.mode === 'view'" x-cloak class="<?php nca_class( 'cloak' ); ?> grid gap-4">
				<dl class="grid gap-px overflow-hidden rounded-2xl border border-slate-200 bg-slate-200">
					<div class="flex items-center justify-between gap-4 bg-surface/90 px-4 py-3"><dt class="text-sm text-slate-500">Check in</dt><dd class="text-sm font-semibold" x-text="drawer.record.check_in"></dd></div>
					<div class="flex items-center justify-between gap-4 bg-surface/90 px-4 py-3"><dt class="text-sm text-slate-500">Check out</dt><dd class="text-sm font-semibold" x-text="drawer.record.check_out || 'Open'"></dd></div>
					<div class="flex items-center justify-between gap-4 bg-surface/90 px-4 py-3"><dt class="text-sm text-slate-500">Phone</dt><dd class="text-sm font-semibold" x-text="drawer.record.phone || 'None'"></dd></div>
					<div class="flex items-center justify-between gap-4 bg-surface/90 px-4 py-3"><dt class="text-sm text-slate-500">Vehicle</dt><dd class="text-sm font-semibold" x-text="drawer.record.vehicle || 'None'"></dd></div>
					<div class="flex items-center justify-between gap-4 bg-surface/90 px-4 py-3"><dt class="text-sm text-slate-500">Short trips out</dt><dd class="text-sm font-semibold" x-text="drawer.record.reentry"></dd></div>
				</dl>
				<div class="grid grid-cols-2 gap-2.5" x-show="<?php echo $can_manage ? 'true' : 'false'; ?>">
					<button type="button" class="<?php nca_class( 'primary' ); ?>" x-show="!drawer.record.in" @click="punch('in')"><?php nca_icon( 'log-in' ); ?>Check in</button>
					<button type="button" class="<?php nca_class( 'soft' ); ?>" x-show="drawer.record.in && !drawer.record.temp_out" @click="punch('away')"><?php nca_icon( 'footprints' ); ?>Out for a while</button>
					<button type="button" class="<?php nca_class( 'soft' ); ?>" x-show="drawer.record.temp_out" @click="punch('back')"><?php nca_icon( 'refresh-cw' ); ?>Back inside</button>
					<button type="button" class="<?php nca_class( 'danger' ); ?>" x-show="drawer.record.in" @click="punch('out')"><?php nca_icon( 'log-out' ); ?>Check out</button>
				</div>
			</div>
		</div>
	</div>

	<!-- Check in with identity number -->
	<div x-show="punchDialog.open" x-cloak class="<?php nca_class( 'backdrop', 'cloak' ); ?>" @click.self="closePunch" @keydown.escape.window="closePunch">
		<div class="<?php nca_class( 'sheet' ); ?>" role="dialog" x-trap.noscroll.inert="punchDialog.open" aria-modal="true" aria-label="Check in">
			<div class="mb-4 flex items-start justify-between gap-3">
				<div>
					<h2 class="text-xl font-bold tracking-tight" x-text="punchDialog.action === 'back' ? 'Back inside' : 'Check in'"></h2>
					<p class="mt-1 text-sm text-slate-500" x-text="drawer.record.guest || ''"></p>
				</div>
				<button type="button" class="<?php nca_class( 'icon_btn' ); ?>" @click="closePunch" aria-label="Close"><?php nca_icon( 'x' ); ?></button>
			</div>
			<div class="grid gap-3">
				<label>
					<span class="<?php nca_class( 'label' ); ?>">Identity number<?php nca_req(); ?></span>
					<input class="<?php nca_class( 'input' ); ?>" x-model="punchDialog.id_number" autocomplete="off" placeholder="The number on the ID or passport">
				</label>
				<p class="rounded-2xl bg-rose-50 p-3.5 text-sm font-medium text-rose-700" x-show="punchDialog.error" x-text="punchDialog.error" role="alert"></p>
				<div class="grid grid-cols-2 gap-2.5">
					<button type="button" class="<?php nca_class( 'soft' ); ?>" @click="closePunch">Cancel</button>
					<button type="button" class="<?php nca_class( 'primary' ); ?>" @click="confirmPunch" :disabled="punchDialog.saving"><?php nca_icon( 'log-in' ); ?><span x-text="punchDialog.saving ? 'Checking in' : 'Continue'"></span></button>
				</div>
			</div>
		</div>
	</div>
</div>
</template>
</div>
<?php
get_template_part( 'template-parts/layout/staff-close', null, array( 'active' => 'staff-accommodation' ) );
get_footer();

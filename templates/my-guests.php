<?php
/** My guests: people a member added or hosts, and the visits they booked. */
defined( 'ABSPATH' ) || exit;
get_header();
nca_page_open( 'my-guests', 'My guests', 'People you bring to the club' );
?>
<div x-data="myGuests" class="grid gap-5">
	<div class="grid grid-cols-2 gap-1 rounded-2xl bg-slate-100/90 p-1" role="tablist">
		<button type="button" role="tab" :aria-selected="tab === 'upcoming'" @click="tab = 'upcoming'" :class="tab === 'upcoming' ? 'bg-surface shadow-sm text-ink' : 'text-slate-500'" class="min-h-11 rounded-xl text-sm font-semibold transition">Upcoming <span class="ml-1 rounded-full bg-brand-500 px-2 py-0.5 text-xs text-white" x-text="counts.upcoming"></span></button>
		<button type="button" role="tab" :aria-selected="tab === 'past'" @click="tab = 'past'" :class="tab === 'past' ? 'bg-surface shadow-sm text-ink' : 'text-slate-500'" class="min-h-11 rounded-xl text-sm font-semibold transition">Past <span class="ml-1 rounded-full bg-slate-300 px-2 py-0.5 text-xs text-slate-700" x-text="counts.past"></span></button>
	</div>

	<p x-show="error" x-cloak class="<?php nca_class( 'cloak' ); ?> rounded-2xl bg-rose-50 p-4 text-sm font-medium text-rose-700" x-text="error" role="alert"></p>

	<div x-show="loading" class="grid gap-2.5" aria-hidden="true"><?php nca_skel( 'h-24' ); nca_skel( 'h-24' ); nca_skel( 'h-24' ); ?></div>

	<div x-show="!loading" x-cloak class="<?php nca_class( 'cloak' ); ?> grid gap-5">
		<ul class="grid gap-2.5" x-show="rows.length">
			<template x-for="v in rows" :key="v.id">
				<li class="<?php nca_class( 'card' ); ?> p-4">
					<div class="flex items-start gap-3">
						<span class="min-w-0 flex-1">
							<span class="block break-words font-semibold" x-text="v.guest"></span>
							<span class="block text-sm text-slate-500" x-text="longDay(v.date) + (v.phone ? ' · ' + v.phone : '')"></span>
							<span class="block text-xs text-slate-500" x-show="v.in" x-text="(v.in && !v.out ? 'In at ' : 'Signed in at ') + time(v.in) + (v.out ? ' · out at ' + time(v.out) : '')"></span>
						</span>
						<span class="<?php nca_class( 'pill' ); ?>" :class="tone(v)" x-text="status(v)"></span>
					</div>
					<p class="mt-2 text-sm text-slate-600" x-show="v.notes" x-text="v.notes"></p>
					<div class="mt-3" x-show="canCancel(v)">
						<button type="button" class="<?php nca_class( 'danger', 'sm' ); ?>" @click="cancel(v)">Cancel visit</button>
					</div>
				</li>
			</template>
		</ul>

		<div x-show="!rows.length" class="<?php nca_class( 'card_pad' ); ?> text-center">
			<span class="mx-auto grid size-14 place-items-center rounded-full bg-brand-50 text-brand-600"><?php nca_icon( 'users', 'size-7' ); ?></span>
			<h2 class="mt-3 text-lg font-bold" x-text="tab === 'past' ? 'No past visits' : 'No upcoming visits'"></h2>
			<p class="mt-1 text-sm text-slate-500" x-text="tab === 'past' ? 'Visits you booked for guests show here.' : 'Add a guest and book a visit before they arrive.'"></p>
		</div>

		<section class="<?php nca_class( 'card_pad' ); ?>">
			<div class="flex items-center justify-between gap-3">
				<div>
					<h2 class="text-lg font-bold tracking-tight">Your guests</h2>
					<p class="text-sm text-slate-500" x-text="countText + ' on your list'"></p>
				</div>
				<button type="button" class="<?php nca_class( 'primary', 'sm' ); ?>" @click="open"><?php nca_icon( 'user-plus', 'size-4' ); ?>Add visit</button>
			</div>
			<ul class="mt-4 grid gap-2" x-show="guests.length">
				<template x-for="g in guests" :key="g.id">
					<li class="flex items-center gap-3 rounded-2xl border border-slate-200 bg-surface/80 px-4 py-3">
						<span class="grid size-9 shrink-0 place-items-center rounded-full bg-brand-100 text-sm font-bold text-brand-700" x-text="g.name.charAt(0)"></span>
						<span class="min-w-0 flex-1">
							<span class="block break-words font-semibold" x-text="g.name"></span>
							<span class="block break-words text-xs text-slate-500" x-text="g.phone + (g.status !== 'active' ? ' · ' + g.status.charAt(0).toUpperCase() + g.status.slice(1) : '')"></span>
						</span>
					</li>
				</template>
			</ul>
			<p class="mt-4 text-sm text-slate-500" x-show="!guests.length">No guests yet. Add one with your first visit.</p>
		</section>
	</div>

	<div x-show="sheet.open" x-cloak class="<?php nca_class( 'backdrop', 'cloak' ); ?>" @click.self="close" @keydown.escape.window="close">
		<div class="<?php nca_class( 'sheet' ); ?>" role="dialog" x-trap.noscroll.inert="sheet.open" aria-modal="true" aria-label="Book a guest visit">
			<div class="mb-4 flex items-center justify-between">
				<h2 class="text-xl font-bold">Book a guest visit</h2>
				<button type="button" class="<?php nca_class( 'icon_btn' ); ?>" @click="close" aria-label="Close"><?php nca_icon( 'x' ); ?></button>
			</div>

			<div class="grid gap-1 rounded-2xl bg-slate-100/90 p-1 sm:grid-cols-2">
				<button type="button" :aria-selected="sheet.mode === 'existing'" @click="sheet.mode = 'existing'" :class="sheet.mode === 'existing' ? 'bg-surface shadow-sm text-ink' : 'text-slate-500'" class="min-h-10 rounded-xl text-sm font-semibold transition">An existing guest</button>
				<button type="button" :aria-selected="sheet.mode === 'new'" @click="sheet.mode = 'new'" :class="sheet.mode === 'new' ? 'bg-surface shadow-sm text-ink' : 'text-slate-500'" class="min-h-10 rounded-xl text-sm font-semibold transition">A new guest</button>
			</div>

			<div class="mt-4 grid gap-4">
				<div x-show="sheet.mode === 'existing'">
					<label class="<?php nca_class( 'label' ); ?>" for="mg-guest">Guest<?php nca_req(); ?></label>
					<select id="mg-guest" class="<?php nca_class( 'input' ); ?>" x-model="sheet.form.guest_id">
						<option value="">Pick a guest</option>
						<template x-for="g in guests" :key="g.id"><option :value="g.id" x-text="g.name + ' · ' + g.phone"></option></template>
					</select>
					<p class="<?php nca_class( 'err' ); ?>" x-show="sheet.errors.guest_id" x-text="sheet.errors.guest_id"></p>
					<p class="mt-2 text-sm text-slate-500">A guest who is not on the list yet? Pick "A new guest".</p>
				</div>

				<div x-show="sheet.mode === 'new'" class="grid gap-4 sm:grid-cols-2">
					<div><label class="<?php nca_class( 'label' ); ?>" for="mg-fn">First name<?php nca_req(); ?></label><input id="mg-fn" type="text" autocomplete="off" class="<?php nca_class( 'input' ); ?>" x-model="sheet.form.first_name"><p class="<?php nca_class( 'err' ); ?>" x-show="sheet.errors.first_name" x-text="sheet.errors.first_name"></p></div>
					<div><label class="<?php nca_class( 'label' ); ?>" for="mg-ln">Last name<?php nca_req(); ?></label><input id="mg-ln" type="text" autocomplete="off" class="<?php nca_class( 'input' ); ?>" x-model="sheet.form.last_name"><p class="<?php nca_class( 'err' ); ?>" x-show="sheet.errors.last_name" x-text="sheet.errors.last_name"></p></div>
					<div class="sm:col-span-2">
						<label class="<?php nca_class( 'label' ); ?>" for="mg-phone">Phone number<?php nca_req(); ?></label>
						<div class="flex gap-2">
							<input id="mg-phone" type="tel" inputmode="tel" autocomplete="off" class="<?php nca_class( 'input' ); ?>" x-model="sheet.form.phone" placeholder="0712 345 678">
							<button type="button" class="<?php nca_class( 'soft', 'sm' ); ?> shrink-0" x-show="hasContacts" @click="fromContacts" aria-label="Pick from contacts"><?php nca_icon( 'phone', 'size-4' ); ?><span class="hidden sm:inline">Contacts</span></button>
						</div>
						<p class="<?php nca_class( 'err' ); ?>" x-show="sheet.errors.phone" x-text="sheet.errors.phone"></p>
					</div>
					<div class="sm:col-span-2"><label class="<?php nca_class( 'label' ); ?>" for="mg-email">Email <span class="font-normal text-slate-400">(optional)</span></label><input id="mg-email" type="email" inputmode="email" autocomplete="off" class="<?php nca_class( 'input' ); ?>" x-model="sheet.form.email"><p class="<?php nca_class( 'err' ); ?>" x-show="sheet.errors.email" x-text="sheet.errors.email"></p></div>
					<div class="sm:col-span-2"><label class="<?php nca_class( 'label' ); ?>" for="mg-id">Identity number <span class="font-normal text-slate-400">(optional)</span></label><input id="mg-id" type="text" autocomplete="off" class="<?php nca_class( 'input' ); ?>" x-model="sheet.form.id_number"><p class="<?php nca_class( 'err' ); ?>" x-show="sheet.errors.id_number" x-text="sheet.errors.id_number"></p></div>
				</div>

				<div>
					<label class="<?php nca_class( 'label' ); ?>" for="mg-date">Visit date<?php nca_req(); ?></label>
					<input id="mg-date" type="date" class="<?php nca_class( 'input' ); ?>" x-model="sheet.form.visit_date">
					<p class="<?php nca_class( 'err' ); ?>" x-show="sheet.errors.visit_date" x-text="sheet.errors.visit_date"></p>
				</div>

				<p class="rounded-2xl bg-rose-50 p-3.5 text-sm font-medium text-rose-700" x-show="sheet.error" x-text="sheet.error" role="alert"></p>

				<button type="button" class="<?php nca_class( 'primary' ); ?> w-full" @click="save" :disabled="sheet.saving"><?php nca_icon( 'check' ); ?><span x-text="sheet.saving ? 'Saving' : 'Book the visit'"></span></button>
			</div>
		</div>
	</div>
</div>
<?php
nca_page_close( 'my-guests' );
get_footer();

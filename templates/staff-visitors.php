<?php
defined( 'ABSPATH' ) || exit;
get_header();
get_template_part( 'template-parts/layout/staff-open', null, array( 'active' => 'staff-visitors', 'title' => 'Front desk', 'subtitle' => 'Sign guests in and out' ) );
?>
<div x-data="visitorDesk" class="grid gap-5">

	<div class="<?php nca_class( 'card' ); ?> flex flex-wrap items-center gap-2 p-2.5">
		<div class="nca-stepper">
			<button type="button" @click="shift(-1)" aria-label="Previous day"><?php nca_icon( 'chevron-left' ); ?></button>
			<span class="min-w-[7.5rem] px-1 text-center">
				<span class="block text-sm font-bold leading-tight" x-text="dayLabel(date)"></span>
				<span class="block text-[11px] font-medium uppercase tracking-wide text-slate-500" x-text="today ? 'Today' : 'Not today'"></span>
			</span>
			<button type="button" @click="shift(1)" aria-label="Next day"><?php nca_icon( 'chevron-right' ); ?></button>
		</div>
		<button type="button" class="<?php nca_class( 'soft', 'sm' ); ?>" @click="todayDate" x-show="!today">Today</button>
		<button type="button" class="<?php nca_class( 'icon_btn' ); ?>" @click="load()" :disabled="loading" aria-label="Refresh">
			<span :class="loading ? 'animate-spin' : ''"><?php nca_icon( 'refresh-cw' ); ?></span>
		</button>
		<span class="flex-1"></span>
		<?php if ( nca_module_on( 'guests' ) ) : ?>
			<button type="button" class="<?php nca_class( 'primary' ); ?> w-full justify-center sm:w-auto" @click="openRegister"><?php nca_icon( 'plus' ); ?>Register visit</button>
		<?php endif; ?>
	</div>

	<div class="grid grid-cols-2 gap-3 sm:grid-cols-4">
		<div class="<?php nca_class( 'card' ); ?> p-4">
			<div class="text-3xl font-bold tracking-tight" x-text="counts.all"></div>
			<div class="text-sm font-medium text-slate-500">Expected</div>
		</div>
		<div class="<?php nca_class( 'card' ); ?> p-4">
			<div class="text-3xl font-bold tracking-tight text-fairway-600" x-text="counts.inside"></div>
			<div class="text-sm font-medium text-slate-500">Inside now</div>
		</div>
		<div class="<?php nca_class( 'card' ); ?> p-4">
			<div class="text-3xl font-bold tracking-tight text-amber-600" x-text="counts.waiting"></div>
			<div class="text-sm font-medium text-slate-500">Not arrived</div>
		</div>
		<div class="<?php nca_class( 'card' ); ?> p-4">
			<div class="text-3xl font-bold tracking-tight text-rose-600" x-text="counts.unapproved"></div>
			<div class="text-sm font-medium text-slate-500">Need approval</div>
		</div>
	</div>

	<div class="flex flex-wrap items-center gap-2">
		<div class="flex flex-wrap gap-1.5" role="tablist" aria-label="Filter">
			<template x-for="t in [['all','All'],['inside','Inside'],['waiting','Not arrived'],['out','Signed out'],['unapproved','Approval']]" :key="t[0]">
				<button type="button" role="tab" :aria-selected="tab === t[0]" @click="tab = t[0]" class="rounded-full px-3.5 py-2 text-[13px] font-semibold transition" :class="tab === t[0] ? 'nca-strong shadow-[0_10px_24px_-14px_rgba(15,97,69,0.9)]' : 'nca-soft'" x-text="t[1]"></button>
			</template>
		</div>
		<label class="relative min-w-[12rem] flex-1">
			<span class="sr-only">Search visitors</span>
			<span class="pointer-events-none absolute left-4 top-1/2 -translate-y-1/2 text-slate-400"><?php nca_icon( 'search', 'size-4' ); ?></span>
			<input type="search" autocomplete="off" class="<?php nca_class( 'input' ); ?> pl-11" placeholder="Name or phone" x-model="q">
		</label>
	</div>

	<div x-show="loading" aria-hidden="true"><?php get_template_part( 'template-parts/skeletons/rows', null, array( 'rows' => 6 ) ); ?></div>
	<p x-show="error" class="rounded-2xl bg-rose-50 p-4 text-sm font-medium text-rose-700" x-text="error" role="alert"></p>

	<ul x-show="!loading" x-cloak class="<?php nca_class( 'cloak' ); ?> grid gap-2.5">
		<template x-for="r in rows" :key="r.kind + '-' + r.id">
			<li class="<?php nca_class( 'glass' ); ?> rounded-3xl p-3.5 sm:p-4">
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
				<div class="mt-3 flex flex-wrap items-center gap-2.5 border-t border-slate-200/70 pt-3">
					<div class="grid min-w-0 flex-1 gap-2 sm:max-w-sm" :class="r.out ? 'grid-cols-2' : 'grid-cols-1'" x-show="r.in || r.out">
						<div class="min-w-0 rounded-xl bg-slate-50/90 px-3 py-2" x-show="r.in">
							<span class="block text-[10px] font-semibold uppercase tracking-wide text-slate-400">In</span>
							<span class="block truncate text-[13px] font-semibold text-slate-700" x-text="time(r.in)"></span>
						</div>
						<div class="min-w-0 rounded-xl bg-slate-50/90 px-3 py-2" x-show="r.out">
							<span class="block text-[10px] font-semibold uppercase tracking-wide text-slate-400">Out</span>
							<span class="block truncate text-[13px] font-semibold text-slate-700" x-text="time(r.out)"></span>
						</div>
					</div>
					<div class="flex w-full flex-wrap gap-2 sm:w-auto sm:flex-1 sm:justify-end" x-show="!r.out">
						<template x-if="r.kind === 'stay'">
							<span class="flex w-full flex-wrap gap-2 sm:w-auto sm:justify-end">
								<button type="button" class="<?php nca_class( 'soft', 'sm' ); ?> flex-1 justify-center sm:flex-none" x-show="!r.in" @click="stayPunch(r, 'in')"><?php nca_icon( 'log-in', 'size-4' ); ?>Check in</button>
								<button type="button" class="<?php nca_class( 'soft', 'sm' ); ?> flex-1 justify-center sm:flex-none" x-show="r.in && !r.out" @click="stayPunch(r, 'away')"><?php nca_icon( 'footprints', 'size-4' ); ?>Out for a while</button>
								<button type="button" class="<?php nca_class( 'soft', 'sm' ); ?> flex-1 justify-center sm:flex-none" x-show="r.in && !r.out" @click="stayPunch(r, 'out')"><?php nca_icon( 'log-out', 'size-4' ); ?>Check out</button>
							</span>
						</template>
						<template x-if="r.kind !== 'stay'">
							<span class="flex w-full flex-wrap gap-2 sm:w-auto sm:justify-end">
								<button type="button" class="<?php nca_class( 'primary', 'sm' ); ?> flex-1 justify-center sm:flex-none" x-show="!r.in && r.status !== 'unapproved'" @click="ask(r)"><?php nca_icon( 'log-in', 'size-4' ); ?>Sign in</button>
								<button type="button" class="<?php nca_class( 'soft', 'sm' ); ?> flex-1 justify-center sm:flex-none" x-show="r.in && !r.out" @click="out(r)"><?php nca_icon( 'log-out', 'size-4' ); ?>Sign out</button>
								<button type="button" class="<?php nca_class( 'gold', 'sm' ); ?> flex-1 justify-center sm:flex-none" x-show="r.status === 'unapproved'" @click="approve(r)"><?php nca_icon( 'check', 'size-4' ); ?>Approve</button>
							</span>
						</template>
					</div>
				</div>
			</li>
		</template>
	</ul>

	<div x-show="!loading && !rows.length" x-cloak class="<?php nca_class( 'card_pad', 'cloak' ); ?> text-center">
		<p class="font-semibold">Nobody on the list</p>
		<p class="mt-1 text-sm text-slate-500">Nobody is booked for this day.</p>
		<?php if ( nca_module_on( 'guests' ) ) : ?>
			<button type="button" class="<?php nca_class( 'primary' ); ?> mt-4" @click="openRegister"><?php nca_icon( 'plus' ); ?>Register visit</button>
		<?php endif; ?>
	</div>

<!-- Register a visit -->
<div x-show="reg.open" x-cloak class="<?php nca_class( 'backdrop', 'cloak' ); ?>" @click.self="closeRegister" @keydown.escape.window="closeRegister">
			<div class="<?php nca_class( 'sheet' ); ?>" role="dialog" x-trap.noscroll.inert="reg.open" aria-modal="true" aria-label="Register a visit">
		<div class="mb-4 flex items-start justify-between gap-3">
			<div>
				<h2 class="text-xl font-bold tracking-tight" x-text="reg.step === 'new' ? 'New guest' : 'Register a visit'"></h2>
				<p class="mt-1 text-sm text-slate-500" x-show="reg.step === 'search'">Find the guest by phone, name or identity number.</p>
				<p class="mt-1 text-sm text-slate-500" x-show="reg.step === 'new'">Add the person once, then book the visit.</p>
			</div>
			<button type="button" class="<?php nca_class( 'icon_btn' ); ?>" @click="closeRegister" aria-label="Close"><?php nca_icon( 'x' ); ?></button>
		</div>

		<div x-show="reg.step === 'search'" class="grid gap-3">
			<label class="relative">
				<span class="sr-only">Search guests</span>
				<span class="pointer-events-none absolute left-4 top-1/2 -translate-y-1/2 text-slate-400"><?php nca_icon( 'search', 'size-4' ); ?></span>
				<input type="search" autocomplete="off" class="<?php nca_class( 'input' ); ?> pl-11" placeholder="Name, phone or identity number" x-model="reg.q" @input.debounce.300ms="searchGuests">
			</label>
			<p class="text-sm text-slate-500" x-show="reg.searching">Searching</p>
			<ul class="grid gap-1.5" x-show="reg.results.length">
				<template x-for="g in reg.results" :key="g.id">
					<li>
						<button type="button" class="flex w-full items-center gap-3 rounded-2xl bg-surface/80 p-3 text-left transition hover:bg-brand-50" @click="pick(g)">
							<span class="grid size-10 shrink-0 place-items-center rounded-full bg-brand-100 text-sm font-bold text-brand-700" x-text="initials(g)"></span>
							<span class="min-w-0 flex-1">
								<span class="block break-words text-sm font-bold leading-snug" x-text="g.name"></span>
								<span class="block break-words text-xs leading-snug text-slate-500" x-text="g.phone + ' · ' + g.usage.month_used + ' of ' + g.usage.month_limit + ' this month'"></span>
							</span>
							<span class="<?php nca_class( 'pill' ); ?>" :class="g.status === 'active' ? 'bg-fairway-50 text-fairway-700' : 'bg-rose-50 text-rose-700'" x-text="g.status"></span>
						</button>
					</li>
				</template>
			</ul>
			<p class="rounded-2xl bg-amber-50 p-3.5 text-sm font-medium text-amber-800" x-show="reg.q.length > 1 && !reg.results.length && !reg.searching">No guest with that name or number.</p>
			<button type="button" class="<?php nca_class( 'soft' ); ?>" @click="newGuest"><?php nca_icon( 'user-plus' ); ?>Add a new guest</button>
		</div>

		<div x-show="reg.step === 'new'" x-cloak class="<?php nca_class( 'cloak' ); ?> grid gap-3">
			<div class="grid gap-3 sm:grid-cols-2">
				<label><span class="<?php nca_class( 'label' ); ?>">First name<?php nca_req(); ?></span><input class="<?php nca_class( 'input' ); ?>" x-model="reg.form.first_name" autocomplete="off"><span class="<?php nca_class( 'err' ); ?>" x-show="reg.errors.first_name" x-text="reg.errors.first_name"></span></label>
				<label><span class="<?php nca_class( 'label' ); ?>">Last name<?php nca_req(); ?></span><input class="<?php nca_class( 'input' ); ?>" x-model="reg.form.last_name" autocomplete="off"><span class="<?php nca_class( 'err' ); ?>" x-show="reg.errors.last_name" x-text="reg.errors.last_name"></span></label>
				<label>
					<span class="<?php nca_class( 'label' ); ?>">Phone<?php nca_req(); ?></span>
					<div class="flex gap-2">
						<input type="tel" class="<?php nca_class( 'input' ); ?>" x-model="reg.form.phone" @input.debounce.400ms="lookupPhone" placeholder="0712 345 678">
						<button type="button" class="<?php nca_class( 'soft', 'sm' ); ?> shrink-0" x-show="hasContacts" @click="fromContacts()" aria-label="Pick from contacts"><?php nca_icon( 'phone', 'size-4' ); ?><span class="hidden sm:inline">Contacts</span></button>
					</div>
					<span class="<?php nca_class( 'err' ); ?>" x-show="reg.errors.phone" x-text="reg.errors.phone"></span>
				</label>
				<label><span class="<?php nca_class( 'label' ); ?>">Identity number</span><input class="<?php nca_class( 'input' ); ?>" x-model="reg.form.id_number"><span class="<?php nca_class( 'err' ); ?>" x-show="reg.errors.id_number" x-text="reg.errors.id_number"></span></label>
				<label class="sm:col-span-2"><span class="<?php nca_class( 'label' ); ?>">Email</span><input type="email" class="<?php nca_class( 'input' ); ?>" x-model="reg.form.email"><span class="<?php nca_class( 'err' ); ?>" x-show="reg.errors.email" x-text="reg.errors.email"></span></label>
			</div>

			<!-- The number is already on record. Use that guest, or hide the notice. -->
			<div x-show="!reg.lookupHidden && (reg.lookupBusy || reg.lookup.length)" x-cloak class="<?php nca_class( 'cloak' ); ?> rounded-2xl border border-amber-200 bg-amber-50 p-3.5">
				<p class="text-sm font-semibold text-amber-900" x-show="reg.lookupBusy">Checking this number</p>
				<template x-for="(g, i) in reg.lookup" :key="g.id">
					<div class="grid gap-2" :class="i ? 'mt-3 border-t border-amber-200 pt-3' : ''">
						<p class="text-sm font-semibold text-amber-900" x-text="'This number is on record: ' + g.name"></p>
						<p class="text-xs font-medium text-amber-800" x-text="g.phone + (g.status === 'active' ? '' : ' · ' + g.status) + (g.last_visit ? ' · last visit ' + g.last_visit : ' · no visits yet')"></p>
						<div class="grid grid-cols-2 gap-2">
							<button type="button" class="<?php nca_class( 'primary', 'sm' ); ?>" @click="useExisting(g)">Use this guest</button>
							<button type="button" class="<?php nca_class( 'soft', 'sm' ); ?>" @click="hideLookup">Cancel</button>
						</div>
					</div>
				</template>
			</div>
		</div>

		<div x-show="reg.step === 'details' || reg.step === 'new'" x-cloak class="<?php nca_class( 'cloak' ); ?> grid gap-3">
			<div class="rounded-2xl bg-brand-50/80 p-3 text-sm font-semibold text-brand-800" x-show="reg.guest" x-text="reg.guest ? reg.guest.name + ' · ' + reg.guest.phone : ''"></div>
			<div class="grid gap-3 sm:grid-cols-2">
				<label><span class="<?php nca_class( 'label' ); ?>">Visit date<?php nca_req(); ?></span><input type="date" class="<?php nca_class( 'input' ); ?>" x-model="reg.date"></label>
				<div>
					<span class="<?php nca_class( 'label' ); ?>">Who is the host?<?php nca_req(); ?></span>
					<div x-show="canCourtesy" class="nca-seg grid-cols-2" role="tablist">
						<button type="button" role="tab" :aria-selected="reg.hostMode === 'member'" @click="setHostMode('member')">Member</button>
						<button type="button" role="tab" :aria-selected="reg.hostMode === 'courtesy'" @click="setHostMode('courtesy')">Courtesy</button>
					</div>
				</div>
			</div>
			<div x-show="reg.hostMode === 'member'" class="grid gap-1.5">
				<input class="<?php nca_class( 'input' ); ?>" x-model="reg.host" @input.debounce.300ms="searchHosts" placeholder="Search a member by name, member number or phone">
				<p class="text-sm font-semibold text-brand-700" x-show="reg.host_id" x-text="'Host: ' + reg.host"></p>
				<p class="<?php nca_class( 'hint' ); ?>">A guest must belong to a member. The visit counts against that member's guest limit.</p>
				<p class="<?php nca_class( 'err' ); ?>" x-show="reg.errors.host_id" x-text="reg.errors.host_id"></p>
			</div>
			<div x-show="reg.hostMode === 'courtesy'" class="grid gap-1.5">
				<input class="<?php nca_class( 'input' ); ?>" x-model="reg.courtesy" placeholder="Who brings the guest? A sponsor, a visiting club, the committee">
				<p class="<?php nca_class( 'hint' ); ?>">Courtesy guests are for the chairman and the general manager only.</p>
				<p class="<?php nca_class( 'err' ); ?>" x-show="reg.errors.courtesy" x-text="reg.errors.courtesy"></p>
			</div>
			<ul class="grid gap-1" x-show="reg.hosts.length">
				<template x-for="h in reg.hosts" :key="h.id">
					<li><button type="button" class="flex w-full items-center justify-between rounded-xl bg-surface/80 px-3.5 py-2.5 text-left text-sm hover:bg-brand-50" @click="pickHost(h)"><span class="font-semibold" x-text="h.name"></span><span class="text-slate-500" x-text="h.member_no"></span></button></li>
				</template>
			</ul>
			<label><span class="<?php nca_class( 'label' ); ?>">Notes</span><textarea class="<?php nca_class( 'input' ); ?> min-h-24 py-3" x-model="reg.notes" placeholder="Anything the gate should know"></textarea></label>
			<div class="grid grid-cols-2 gap-2.5">
				<button type="button" class="<?php nca_class( 'soft' ); ?>" @click="back">Back</button>
				<button type="button" class="<?php nca_class( 'primary' ); ?>" @click="register" :disabled="reg.saving"><?php nca_icon( 'check' ); ?><span x-text="reg.saving ? 'Saving' : 'Save visit'"></span></button>
			</div>
		</div>
	</div>
</div>

<!-- Sign in -->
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
				<input class="<?php nca_class( 'input' ); ?>" x-model="punch.id_number" autocomplete="off" placeholder="The number on the ID or passport">
				<span class="<?php nca_class( 'hint' ); ?>">Required. It must match the record on file.</span>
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
get_template_part( 'template-parts/layout/staff-close', null, array( 'active' => 'staff-visitors' ) );
get_footer();

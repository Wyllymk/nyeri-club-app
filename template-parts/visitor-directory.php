<?php
/** Search, list and drawer for a visitor register. Args: type, add (button text), can_add (bool), can_delete (bool). */
defined( 'ABSPATH' ) || exit;
$type     = $args['type'] ?? 'guests';
$add      = $args['add'] ?? 'Add';
$can_add  = $args['can_add'] ?? true;
$can_del  = $args['can_delete'] ?? true;
?>
<div x-data="directory('<?php echo esc_attr( $type ); ?>')" class="grid gap-4">
	<div class="<?php nca_class( 'card' ); ?> flex flex-wrap items-center gap-2 p-2.5">
		<label class="relative w-full min-w-0 sm:min-w-[12rem] sm:flex-1">
			<span class="sr-only">Search</span>
			<span class="pointer-events-none absolute left-4 top-1/2 -translate-y-1/2 text-slate-400"><?php nca_icon( 'search', 'size-4' ); ?></span>
			<input type="search" autocomplete="off" class="<?php nca_class( 'input' ); ?> pl-11" x-bind:placeholder="by === 'name' ? 'Search by name' : by === 'phone' ? 'Search by phone' : by === 'email' ? 'Search by email' : by === 'id' ? 'Search by identity number' : 'Name, phone or identity'" x-model="q" @input.debounce.300ms="reload">
		</label>
		<select x-show="type === 'guests'" class="<?php nca_class( 'input' ); ?> !w-auto" x-model="by" @change="reload" aria-label="Search by">
			<option value="">Everything</option><option value="name">Name</option><option value="phone">Phone</option><option value="email">Email</option><option value="id">Identity number</option>
		</select>
		<?php if ( current_user_can( 'nca_export' ) || current_user_can( 'nca_view_sheet' ) ) : ?>
			<button type="button" class="<?php nca_class( 'soft' ); ?>" @click="makePdf"><?php nca_icon( 'download' ); ?>PDF</button>
		<?php endif; ?>
		<?php if ( $can_add ) : ?>
			<button type="button" class="<?php nca_class( 'primary' ); ?> grow justify-center sm:grow-0" @click="create"><?php nca_icon( 'plus' ); ?><?php echo esc_html( $add ); ?></button>
		<?php endif; ?>
	</div>

	<p class="px-1 text-sm font-medium text-slate-500" x-show="!loading" x-text="countText"></p>
	<div x-show="loading" aria-hidden="true"><?php get_template_part( 'template-parts/skeletons/rows', null, array( 'rows' => 6 ) ); ?></div>
	<p x-show="error" class="rounded-2xl bg-rose-50 p-4 text-sm font-medium text-rose-700" x-text="error" role="alert"></p>

	<ul x-show="!loading" x-cloak class="<?php nca_class( 'cloak' ); ?> grid gap-2.5 lg:grid-cols-2">
		<template x-for="m in items" :key="m.id">
			<li>
				<button type="button" @click="view(m)" class="<?php nca_class( 'glass' ); ?> flex w-full items-center gap-3.5 rounded-3xl p-3.5 text-left transition active:scale-[0.995]">
					<span class="grid size-12 shrink-0 place-items-center rounded-full bg-brand-100 text-base font-bold text-brand-700" x-text="initials(m)"></span>
					<span class="min-w-0 flex-1">
						<span class="flex items-start gap-2">
							<span class="min-w-0 flex-1 break-words text-[15px] font-bold leading-snug" x-text="m.name"></span>
							<span class="<?php nca_class( 'pill' ); ?> mt-0.5 shrink-0" :class="tone(m)" x-text="pill(m)"></span>
						</span>
						<span class="mt-1 block break-words text-[13px] leading-snug text-slate-500" x-text="sub(m)"></span>
					</span>
					<span class="self-center text-slate-400"><?php nca_icon( 'chevron-right', 'size-4' ); ?></span>
				</button>
			</li>
		</template>
	</ul>
	<div x-show="!loading && !items.length && !error" x-cloak class="<?php nca_class( 'card_pad', 'cloak' ); ?> text-center">
		<p class="font-semibold">Nothing here yet</p>
		<p class="mt-1 text-sm text-slate-500">Try another search<?php echo $can_add ? ', or add a new one.' : '.'; ?></p>
	</div>

	<div class="flex items-center justify-between gap-3" x-show="pages > 1" x-cloak>
		<button type="button" class="<?php nca_class( 'soft', 'sm' ); ?>" @click="go(page - 1)" :disabled="page <= 1"><?php nca_icon( 'chevron-left', 'size-4' ); ?>Previous</button>
		<span class="text-sm font-medium text-slate-500" x-text="'Page ' + page + ' of ' + pages"></span>
		<button type="button" class="<?php nca_class( 'soft', 'sm' ); ?>" @click="go(page + 1)" :disabled="page >= pages">Next<?php nca_icon( 'chevron-right', 'size-4' ); ?></button>
	</div>

	<!-- Drawer -->
	<div x-show="drawer.open" x-cloak class="<?php nca_class( 'backdrop', 'cloak' ); ?>" @click.self="close" @keydown.escape.window="close">
		<div class="<?php nca_class( 'sheet' ); ?>" role="dialog" x-trap.noscroll.inert="drawer.open" aria-modal="true" :aria-label="drawer.mode === 'create' ? 'Add' : 'Details'">
			<div class="mb-4 flex items-start justify-between gap-3">
				<h2 class="text-xl font-bold tracking-tight" x-text="drawer.mode === 'create' ? '<?php echo esc_js( $add ); ?>' : drawer.mode === 'edit' ? 'Edit details' : 'Details'"></h2>
				<button type="button" class="<?php nca_class( 'icon_btn' ); ?>" @click="close" aria-label="Close"><?php nca_icon( 'x' ); ?></button>
			</div>

			<div x-show="drawer.loading" class="grid gap-3" aria-hidden="true"><?php nca_skel( 'h-16' ); nca_skel( 'h-12' ); nca_skel( 'h-12' ); ?></div>

			<div x-show="!drawer.loading && drawer.mode === 'view'" x-cloak class="<?php nca_class( 'cloak' ); ?> grid gap-4">
				<div class="flex items-center gap-3.5">
					<span class="grid size-14 shrink-0 place-items-center rounded-full bg-brand-500 text-xl font-bold text-white" x-text="initials(drawer.record)"></span>
					<div class="min-w-0">
						<div class="truncate text-lg font-bold" x-text="drawer.record.name || drawer.record.company"></div>
						<span class="<?php nca_class( 'pill' ); ?> mt-1" :class="tone(drawer.record)" x-text="pill(drawer.record)"></span>
					</div>
				</div>
				<dl class="grid gap-px overflow-hidden rounded-2xl border border-slate-200 bg-slate-200">
					<template x-for="r in rows" :key="r.label"><div class="flex items-start justify-between gap-4 bg-surface/90 px-4 py-3"><dt class="shrink-0 text-sm text-slate-500" x-text="r.label"></dt><dd class="min-w-0 break-words text-right text-sm font-semibold" x-text="r.value"></dd></div></template>
				</dl>
				<div x-show="drawer.history.length">
					<h3 class="<?php nca_class( 'label' ); ?>">Recent visits</h3>
					<ul class="grid gap-1.5">
						<template x-for="h in drawer.history" :key="h.id">
							<li class="flex items-center justify-between rounded-xl bg-surface/80 px-3.5 py-2.5 text-sm">
								<span class="font-semibold" x-text="day(h.date)"></span>
								<span class="<?php nca_class( 'pill' ); ?>" :class="h.status === 'completed' ? 'bg-slate-100 text-slate-500' : 'bg-fairway-50 text-fairway-700'" x-text="cap(h.status)"></span>
							</li>
						</template>
					</ul>
				</div>
				<div x-show="hasActivity" class="rounded-xl border border-slate-200 bg-surface/70 p-4">
					<div class="mb-2 flex items-center justify-between gap-2">
						<h3 class="<?php nca_class( 'label' ); ?> !mb-0">Activity</h3>
						<button type="button" class="<?php nca_class( 'soft', 'sm' ); ?>" x-show="type === 'guests' || type === 'reciprocal'" @click="profilePdf"><?php nca_icon( 'download', 'size-4' ); ?>Profile PDF</button>
					</div>
					<ol class="grid max-h-64 gap-2 overflow-y-auto pr-1">
						<template x-for="(e, i) in drawer.activity" :key="i">
							<li class="flex items-start gap-3">
								<span class="mt-0.5 grid size-8 shrink-0 place-items-center rounded-lg bg-brand-50 text-brand-700"><svg class="size-4 shrink-0 fill-none stroke-current stroke-2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><use :href="'#i-' + e.icon"/></svg></span>
								<span class="min-w-0 flex-1">
									<span class="block text-sm font-semibold" x-text="e.title"></span>
									<span class="block text-[13px] text-slate-500" x-text="e.detail"></span>
									<span class="block text-[11px] font-medium uppercase tracking-wide text-slate-400" x-text="when(e.at)"></span>
								</span>
							</li>
						</template>
					</ol>
				</div>
				<?php if ( 'suppliers' === $type && $can_add ) : ?>
					<button type="button" class="<?php nca_class( 'primary' ); ?> w-full" @click="visitToday" :disabled="drawer.saving"><?php nca_icon( 'truck' ); ?>Book a visit today</button>
				<?php endif; ?>
				<div class="grid grid-cols-2 gap-2.5">
					<?php if ( $can_add ) : ?>
						<button type="button" class="<?php nca_class( 'primary' ); ?>" @click="edit"><?php nca_icon( 'pencil' ); ?>Edit</button>
						<button type="button" class="<?php nca_class( 'soft' ); ?>" @click="toggle" :disabled="drawer.saving"><span x-text="drawer.record.status === 'active' ? 'Suspend' : 'Reactivate'"></span></button>
					<?php endif; ?>
				</div>
				<?php if ( $can_del ) : ?>
					<div class="grid gap-2">
						<button type="button" class="<?php nca_class( 'danger', 'sm' ); ?> w-full" x-show="!drawer.confirming" @click="drawer.confirming = true">Delete permanently</button>
						<div x-show="drawer.confirming" x-cloak class="<?php nca_class( 'cloak' ); ?> rounded-2xl border border-rose-200 bg-rose-50 p-3.5">
							<p class="text-sm font-semibold text-rose-700">Delete this record and its visits? This cannot be undone.</p>
							<div class="mt-3 grid grid-cols-2 gap-2">
								<button type="button" class="<?php nca_class( 'soft', 'sm' ); ?>" @click="drawer.confirming = false">Keep</button>
								<button type="button" class="<?php nca_class( 'danger', 'sm' ); ?>" @click="remove" :disabled="drawer.saving">Delete</button>
							</div>
						</div>
					</div>
				<?php endif; ?>
			</div>

			<div x-show="!drawer.loading && drawer.mode !== 'view'" x-cloak class="<?php nca_class( 'cloak' ); ?> grid gap-4">
				<div x-show="drawer.mode === 'create'" class="grid gap-3 rounded-2xl border border-slate-200 bg-surface/70 p-3.5">
					<label class="relative">
						<span class="sr-only">Search existing records</span>
						<span class="pointer-events-none absolute left-4 top-1/2 -translate-y-1/2 text-slate-400"><?php nca_icon( 'search', 'size-4' ); ?></span>
						<input type="search" autocomplete="off" class="<?php nca_class( 'input' ); ?> pl-11" placeholder="Search before adding: name, phone or ID" x-model="drawer.lookup.q" @input.debounce.350ms="lookupSearch">
					</label>
					<p class="text-sm text-slate-500" x-show="drawer.lookup.busy">Searching</p>
					<ul class="grid gap-1.5" x-show="drawer.lookup.results.length">
						<template x-for="r in drawer.lookup.results" :key="r.id">
							<li class="flex items-start justify-between gap-3 rounded-xl bg-surface/80 px-3.5 py-2.5">
								<span class="min-w-0">
									<span class="block break-words text-sm font-semibold" x-text="lookupName(r)"></span>
									<span class="block break-words text-xs text-slate-500" x-text="lookupDetail(r)"></span>
								</span>
								<button type="button" class="<?php nca_class( 'soft', 'sm' ); ?> shrink-0" @click="useExisting(r)">Use details</button>
							</li>
						</template>
					</ul>
					<div x-show="drawer.match" x-cloak class="<?php nca_class( 'cloak' ); ?> rounded-2xl border border-amber-200 bg-amber-50 p-3.5">
						<p class="text-sm font-semibold text-amber-900">This record is already on file</p>
						<p class="mt-0.5 break-words text-xs font-medium text-amber-800" x-text="lookupName(drawer.match) + ' · ' + lookupDetail(drawer.match)"></p>
						<button type="button" class="<?php nca_class( 'gold', 'sm' ); ?> mt-2.5" @click="useExisting(drawer.match)">Use these details</button>
					</div>
					<div x-show="drawer.using" x-cloak class="<?php nca_class( 'cloak' ); ?> flex flex-wrap items-center justify-between gap-2 rounded-2xl border border-fairway-200 bg-fairway-50 p-3.5">
						<span class="min-w-0 text-sm font-semibold text-fairway-800" x-text="'Using existing details: ' + lookupName(drawer.using)"></span>
						<button type="button" class="text-[13px] font-semibold text-brand-600" @click="clearExisting">Add as new instead</button>
					</div>
				</div>
				<div class="grid gap-4 sm:grid-cols-2">
					<template x-for="f in fields" :key="f.key">
						<div :class="f.wide ? 'sm:col-span-2' : ''">
							<label class="<?php nca_class( 'label' ); ?>" :for="'vf-' + f.key"><span x-text="f.label"></span><span class="nca-req" x-show="f.req" aria-hidden="true">*</span></label>
							<template x-if="f.area">
								<textarea :id="'vf-' + f.key" class="<?php nca_class( 'input' ); ?> min-h-24 py-3" x-model="drawer.form[f.key]"></textarea>
							</template>
							<template x-if="!f.area && f.check">
								<label class="flex items-center justify-between gap-3 rounded-2xl border border-slate-200 bg-surface/80 px-4 py-3">
									<span class="text-sm font-semibold">Exchange visits with this club</span>
									<input type="checkbox" class="size-5 accent-brand-500" x-model="drawer.form[f.key]">
								</label>
							</template>
							<template x-if="!f.area && !f.check && f.type === 'select'">
								<select :id="'vf-' + f.key" class="<?php nca_class( 'input' ); ?>" x-model="drawer.form[f.key]">
									<option value="">Pick one</option>
									<template x-for="o in fieldOptions(f)" :key="o.value"><option :value="o.value" x-text="o.label"></option></template>
								</select>
							</template>
							<template x-if="!f.area && !f.check && f.type !== 'tel' && f.type !== 'select'">
								<input :id="'vf-' + f.key" :type="f.type || 'text'" class="<?php nca_class( 'input' ); ?>" x-model="drawer.form[f.key]" :placeholder="f.ph" autocomplete="off" @input.debounce.400ms="lookupSeed">
							</template>
							<template x-if="!f.area && f.type === 'tel'">
								<div class="flex gap-2">
									<input :id="'vf-' + f.key" type="tel" inputmode="tel" class="<?php nca_class( 'input' ); ?>" x-model="drawer.form[f.key]" :placeholder="f.ph" autocomplete="off" @input.debounce.400ms="lookupSeed">
									<button type="button" class="<?php nca_class( 'soft', 'sm' ); ?> shrink-0" x-show="hasContacts" @click="fromContacts" aria-label="Pick from contacts"><?php nca_icon( 'phone', 'size-4' ); ?></button>
								</div>
							</template>
							<p class="<?php nca_class( 'err' ); ?>" x-show="drawer.errors[f.key]" x-text="drawer.errors[f.key]"></p>
						</div>
					</template>
				</div>

				<!-- Register a visit with the new or chosen record -->
				<div x-show="type === 'guests'" class="grid gap-4 rounded-2xl border border-slate-200 bg-surface/60 p-3.5">
					<div class="grid gap-3 sm:grid-cols-2">
						<label><span class="<?php nca_class( 'label' ); ?>">Visit date</span><input type="date" class="<?php nca_class( 'input' ); ?>" x-model="drawer.visit.date"></label>
						<div>
							<span class="<?php nca_class( 'label' ); ?>">Who is the host?</span>
							<div x-show="canCourtesy" class="nca-seg grid-cols-2" role="tablist">
								<button type="button" role="tab" :aria-selected="drawer.visit.hostMode === 'member'" @click="setHostMode('member')">Member</button>
								<button type="button" role="tab" :aria-selected="drawer.visit.hostMode === 'courtesy'" @click="setHostMode('courtesy')">Courtesy</button>
							</div>
						</div>
					</div>
					<div x-show="drawer.visit.hostMode === 'member'" class="grid gap-1.5">
						<input class="<?php nca_class( 'input' ); ?>" x-model="drawer.visit.host" @input.debounce.300ms="searchHosts" placeholder="Search a member by name, member number or phone">
						<p class="text-sm font-semibold text-brand-700" x-show="drawer.visit.host_id" x-text="'Host: ' + drawer.visit.host"></p>
						<ul class="grid gap-1" x-show="drawer.visit.hosts.length">
							<template x-for="h in drawer.visit.hosts" :key="h.id">
								<li><button type="button" class="flex w-full items-center justify-between rounded-xl bg-surface/80 px-3.5 py-2.5 text-left text-sm hover:bg-brand-50" @click="pickHost(h)"><span class="font-semibold" x-text="h.name"></span><span class="text-slate-500" x-text="h.member_no"></span></button></li>
							</template>
						</ul>
						<p class="<?php nca_class( 'err' ); ?>" x-show="drawer.errors.host_id" x-text="drawer.errors.host_id"></p>
					</div>
					<div x-show="drawer.visit.hostMode === 'courtesy'" class="grid gap-1.5">
						<input class="<?php nca_class( 'input' ); ?>" x-model="drawer.visit.courtesy" placeholder="Who brings the guest?">
						<p class="<?php nca_class( 'err' ); ?>" x-show="drawer.errors.courtesy" x-text="drawer.errors.courtesy"></p>
					</div>
				</div>
				<div x-show="type === 'suppliers'" class="grid gap-3 rounded-2xl border border-slate-200 bg-surface/60 p-3.5 sm:grid-cols-2">
					<label><span class="<?php nca_class( 'label' ); ?>">Visit date</span><input type="date" class="<?php nca_class( 'input' ); ?>" x-model="drawer.visit.date"></label>
					<label><span class="<?php nca_class( 'label' ); ?>">Purpose</span><input class="<?php nca_class( 'input' ); ?>" x-model="drawer.visit.purpose" placeholder="Delivery, repairs, meeting"></label>
				</div>
				<div x-show="type === 'accom-guests'" class="grid gap-3 rounded-2xl border border-slate-200 bg-surface/60 p-3.5 sm:grid-cols-3">
					<label><span class="<?php nca_class( 'label' ); ?>">Check in</span><input type="date" class="<?php nca_class( 'input' ); ?>" x-model="drawer.visit.check_in"></label>
					<label><span class="<?php nca_class( 'label' ); ?>">Check out</span><input type="date" class="<?php nca_class( 'input' ); ?>" x-model="drawer.visit.check_out"></label>
					<label><span class="<?php nca_class( 'label' ); ?>">Room</span><input class="<?php nca_class( 'input' ); ?>" x-model="drawer.visit.room"></label>
				</div>
				<div x-show="type === 'reciprocal'" class="grid gap-3 rounded-2xl border border-slate-200 bg-surface/60 p-3.5 sm:grid-cols-2">
					<label><span class="<?php nca_class( 'label' ); ?>">Visit date</span><input type="date" class="<?php nca_class( 'input' ); ?>" x-model="drawer.visit.date"></label>
					<label><span class="<?php nca_class( 'label' ); ?>">Visit purpose</span>
						<select class="<?php nca_class( 'input' ); ?>" x-model="drawer.visit.reason">
							<option value="golf">Golf</option><option value="casual">Casual visit</option><option value="tournament">Golf tournament</option>
						</select>
					</label>
				</div>

				<div class="grid grid-cols-2 gap-2.5">
					<button type="button" class="<?php nca_class( 'soft' ); ?>" @click="drawer.mode === 'create' ? close() : back()">Cancel</button>
					<button type="button" class="<?php nca_class( 'primary' ); ?>" @click="save" :disabled="drawer.saving"><?php nca_icon( 'check' ); ?><span x-text="drawer.saving ? 'Saving' : 'Save'"></span></button>
				</div>
			</div>
		</div>
	</div>
</div>

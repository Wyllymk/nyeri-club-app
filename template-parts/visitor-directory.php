<?php
/** Search, list and drawer for a visitor register. Args: type, add (button text), can_add (bool), can_delete (bool). */
defined( 'ABSPATH' ) || exit;
$type     = $args['type'] ?? 'guests';
$add      = $args['add'] ?? 'Add';
$can_add  = $args['can_add'] ?? true;
$can_del  = $args['can_delete'] ?? true;
$tab_defs = array(
	'guests'     => array( 'Guests', 'Guest visits', 'users' ),
	'suppliers'  => array( 'Suppliers', 'Supplier visits', 'truck' ),
	'reciprocal' => array( 'Reciprocal Members', 'Club visits', 'handshake' ),
);
$tabs = $tab_defs[ $type ] ?? null;
?>
<div x-data="directory('<?php echo esc_attr( $type ); ?>')" class="grid gap-4">
	<?php if ( $tabs ) : ?>
		<div class="<?php nca_class( 'card' ); ?> flex flex-wrap items-center gap-1.5 p-2.5" role="tablist" aria-label="<?php echo esc_attr( $tabs[0] ); ?> views">
			<button type="button" role="tab" :aria-selected="tab === 'guests'" :tabindex="tab === 'guests' ? 0 : -1" @click="setTab('guests')" class="inline-flex min-h-11 flex-1 items-center justify-center gap-2 rounded-2xl px-4 text-sm font-semibold transition sm:flex-none" :class="tab === 'guests' ? 'nca-strong shadow-[0_8px_20px_-8px_rgba(15,107,74,0.55)]' : 'bg-surface/80 text-slate-600 border border-slate-200'"><?php nca_icon( $tabs[2], 'size-4' ); ?><?php echo esc_html( $tabs[0] ); ?></button>
			<button type="button" role="tab" :aria-selected="tab === 'visits'" :tabindex="tab === 'visits' ? 0 : -1" @click="setTab('visits')" class="inline-flex min-h-11 flex-1 items-center justify-center gap-2 rounded-2xl px-4 text-sm font-semibold transition sm:flex-none" :class="tab === 'visits' ? 'nca-strong shadow-[0_8px_20px_-8px_rgba(15,107,74,0.55)]' : 'bg-surface/80 text-slate-600 border border-slate-200'"><?php nca_icon( 'calendar-check', 'size-4' ); ?><?php echo esc_html( $tabs[1] ); ?></button>
		</div>
	<?php endif; ?>
	<div x-show="tab === 'guests'" class="grid gap-4">
	<div class="<?php nca_class( 'card' ); ?> flex flex-wrap items-center gap-2 p-2.5">
		<label class="relative w-full min-w-0 sm:min-w-[12rem] sm:flex-1">
			<span class="sr-only">Search</span>
			<span class="pointer-events-none absolute left-4 top-1/2 -translate-y-1/2 text-slate-400"><?php nca_icon( 'search', 'size-4' ); ?></span>
			<input type="search" autocomplete="off" class="<?php nca_class( 'input' ); ?> pl-11" x-bind:placeholder="by === 'name' ? 'Search by name' : by === 'phone' ? 'Search by phone' : by === 'email' ? 'Search by email' : by === 'id' ? 'Search by identity number' : 'Name, phone or identity'" x-model="q" @input.debounce.300ms="reload">
		</label>
		<select x-show="type === 'guests'" class="<?php nca_class( 'input' ); ?> !w-auto" x-model="by" @change="reload" aria-label="Search by">
			<option value="">Everything</option><option value="name">Name</option><option value="phone">Phone</option><option value="email">Email</option><option value="id">Identity number</option>
		</select>
		<?php if ( current_user_can( 'nca_export' ) ) : ?>
			<button type="button" class="<?php nca_class( 'soft' ); ?>" @click="makePdf"><?php nca_icon( 'download' ); ?>PDF</button>
		<?php endif; ?>
		<?php if ( $can_add ) : ?>
			<button type="button" class="<?php nca_class( 'primary' ); ?> grow justify-center sm:grow-0" @click="create"><?php nca_icon( 'plus' ); ?><?php echo esc_html( $add ); ?></button>
		<?php endif; ?>
	</div>

	<p class="px-1 text-sm font-medium text-slate-500" x-show="!loading" x-text="countText"></p>
	<div x-show="loading" aria-hidden="true"><?php get_template_part( 'template-parts/skeletons/people-rows', null, array( 'rows' => 6 ) ); ?></div>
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
	</div>

	<?php if ( $tabs ) : ?>
	<!-- Visits -->
	<div x-show="tab === 'visits'" x-cloak class="<?php nca_class( 'cloak' ); ?> grid gap-4">
		<div class="<?php nca_class( 'card' ); ?> grid gap-2 p-2.5 sm:flex sm:flex-wrap sm:items-center">
			<label class="relative w-full min-w-0 sm:min-w-[12rem] sm:flex-1">
				<span class="sr-only">Search visits</span>
				<span class="pointer-events-none absolute left-4 top-1/2 -translate-y-1/2 text-slate-400"><?php nca_icon( 'search', 'size-4' ); ?></span>
				<input type="search" autocomplete="off" class="<?php nca_class( 'input' ); ?> pl-11" placeholder="Search visits by name, company or phone" x-model="visitsQ" @input.debounce.300ms="reloadVisits">
			</label>
			<div class="flex gap-2 sm:shrink-0">
				<button type="button" class="<?php nca_class( 'soft' ); ?> flex-1 justify-center sm:flex-none" @click="loadVisits()" :disabled="visitsLoading" aria-label="Refresh visits"><?php nca_icon( 'refresh-cw', 'size-4' ); ?>Refresh</button>
				<?php if ( $can_add ) : ?>
					<button type="button" class="<?php nca_class( 'primary' ); ?> flex-1 justify-center sm:flex-none" @click="create"><?php nca_icon( 'plus' ); ?>Register visit</button>
				<?php endif; ?>
			</div>
		</div>

		<div class="flex flex-wrap items-center gap-1.5" role="tablist" aria-label="Visit status">
			<template x-for="t in [['all','All'],['scheduled','Scheduled'],['expected','Expected'],['onsite','On site'],['completed','Completed'],['missed','Missed'],['cancelled','Cancelled'],['unapproved','Unapproved']]" :key="t[0]">
				<button type="button" role="tab" :aria-selected="visitsStatus === t[0]" @click="setVisitsStatus(t[0])" class="rounded-full px-3.5 py-2 text-[13px] font-semibold transition" :class="visitsStatus === t[0] ? 'nca-strong shadow-[0_10px_24px_-14px_rgba(15,97,69,0.9)]' : 'nca-soft'" x-text="t[1]"></button>
			</template>
		</div>

		<p class="px-1 text-sm font-medium text-slate-500" x-show="!visitsLoading" x-text="visitsCountText"></p>
		<div x-show="visitsLoading" aria-hidden="true"><?php get_template_part( 'template-parts/skeletons/visitor-cards', null, array( 'rows' => 6 ) ); ?></div>
		<p x-show="visitsError" class="rounded-2xl bg-rose-50 p-4 text-sm font-medium text-rose-700" x-text="visitsError" role="alert"></p>

		<ul x-show="!visitsLoading" x-cloak class="<?php nca_class( 'cloak' ); ?> grid gap-3 md:grid-cols-2 xl:grid-cols-3">
			<template x-for="v in visitsRows" :key="v.id">
				<li class="<?php nca_class( 'glass' ); ?> flex min-w-0 flex-col rounded-3xl p-4 sm:p-5">
					<div class="flex items-start gap-3">
						<span class="grid size-12 shrink-0 place-items-center rounded-full bg-brand-500 text-base font-bold text-white" x-text="visitInitials(v)"></span>
						<div class="min-w-0 flex-1">
							<span class="block break-words text-[15px] font-bold leading-snug" x-text="visitPrimary(v)"></span>
							<span class="mt-0.5 block text-xs font-medium text-slate-500" x-text="visitTime(v)"></span>
						</div>
						<span class="<?php nca_class( 'pill' ); ?> shrink-0" :class="visitTone(v)" x-text="visitLabel(v)"></span>
					</div>

					<dl class="mt-4 grid gap-2 rounded-2xl bg-surface/70 px-3.5 py-3 text-sm">
						<template x-for="(d, i) in visitDetails(v)" :key="i">
							<div class="flex items-start gap-2.5">
								<span class="mt-0.5 shrink-0 text-slate-400"><svg class="size-4 shrink-0 fill-none stroke-current stroke-2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><use :href="'#i-' + d.icon"/></svg></span>
								<dd class="min-w-0 flex-1 break-words font-medium text-slate-700" x-text="d.text"></dd>
							</div>
						</template>
						<div class="flex items-start gap-2.5" x-show="v.in || v.out">
							<span class="mt-0.5 text-slate-400"><?php nca_icon( 'clock', 'size-4' ); ?></span>
							<dd class="flex min-w-0 flex-1 flex-wrap items-center gap-x-3 gap-y-1 text-[13px] font-medium">
								<span class="text-fairway-700" x-show="v.in" x-text="'In ' + visitIn(v)"></span>
								<span class="text-slate-500" x-show="v.out" x-text="'Out ' + visitOut(v)"></span>
							</dd>
						</div>
					</dl>

					<div class="mt-auto flex flex-wrap gap-2 pt-4" x-show="visitHasActions(v)">
						<button type="button" class="<?php nca_class( 'primary', 'sm' ); ?> min-w-0 flex-1 justify-center" x-show="visitState(v) === 'expected' && canDesk" @click="askVisitIn(v)"><?php nca_icon( 'log-in', 'size-4' ); ?>Sign in</button>
						<button type="button" class="<?php nca_class( 'soft', 'sm' ); ?> min-w-0 flex-1 justify-center" x-show="visitState(v) === 'onsite' && canDesk" @click="signOutVisit(v)"><?php nca_icon( 'log-out', 'size-4' ); ?>Sign out</button>
						<button type="button" class="<?php nca_class( 'gold', 'sm' ); ?> min-w-0 flex-1 justify-center" x-show="canApproveVisit(v)" @click="approveVisit(v)"><?php nca_icon( 'check', 'size-4' ); ?>Approve</button>
						<button type="button" class="<?php nca_class( 'danger', 'sm' ); ?> min-w-0 flex-1 justify-center" x-show="canCancelVisit(v)" @click="cancelVisitRow(v)">Cancel</button>
					</div>
				</li>
			</template>
		</ul>
		<div x-show="!visitsLoading && !visitsRows.length && !visitsError" x-cloak class="<?php nca_class( 'card_pad', 'cloak' ); ?> text-center">
			<p class="font-semibold">No <?php echo esc_html( strtolower( $tabs[1] ) ); ?> found</p>
			<p class="mt-1 text-sm text-slate-500">Try another filter or register a visit.</p>
		</div>

		<div class="flex items-center justify-between gap-3" x-show="visitsPages > 1" x-cloak>
			<button type="button" class="<?php nca_class( 'soft', 'sm' ); ?>" @click="goVisits(visitsPage - 1)" :disabled="visitsPage <= 1"><?php nca_icon( 'chevron-left', 'size-4' ); ?>Previous</button>
			<span class="text-sm font-medium text-slate-500" x-text="'Page ' + visitsPage + ' of ' + visitsPages"></span>
			<button type="button" class="<?php nca_class( 'soft', 'sm' ); ?>" @click="goVisits(visitsPage + 1)" :disabled="visitsPage >= visitsPages">Next<?php nca_icon( 'chevron-right', 'size-4' ); ?></button>
		</div>

		<!-- Sign in a guest visit -->
		<div x-show="visitPunch.open" x-cloak class="<?php nca_class( 'backdrop', 'cloak' ); ?>" @click.self="closeVisitPunch" @keydown.escape.window="closeVisitPunch">
			<div class="<?php nca_class( 'sheet' ); ?>" role="dialog" x-trap.noscroll.inert="visitPunch.open" aria-modal="true" aria-label="Sign in">
				<div class="mb-4 flex items-start justify-between gap-3">
					<div>
						<h2 class="text-xl font-bold tracking-tight">Sign in</h2>
						<p class="mt-1 text-sm text-slate-500" x-text="visitPunch.row ? visitPunch.row.guest + ' · ' + visitPunch.row.date : ''"></p>
					</div>
					<button type="button" class="<?php nca_class( 'icon_btn' ); ?>" @click="closeVisitPunch" aria-label="Close"><?php nca_icon( 'x' ); ?></button>
				</div>
				<div class="grid gap-3">
					<label>
						<span class="<?php nca_class( 'label' ); ?>">Identity number<?php nca_req(); ?></span>
						<input class="<?php nca_class( 'input' ); ?>" x-model="visitPunch.id_number" autocomplete="off" placeholder="The number on the ID or passport">
						<span class="<?php nca_class( 'hint' ); ?>">Required. It must match the record on file.</span>
					</label>
					<p class="rounded-2xl bg-rose-50 p-3.5 text-sm font-medium text-rose-700" x-show="visitPunch.error" x-text="visitPunch.error" role="alert"></p>
					<div class="grid grid-cols-2 gap-2.5">
						<button type="button" class="<?php nca_class( 'soft' ); ?>" @click="closeVisitPunch">Cancel</button>
						<button type="button" class="<?php nca_class( 'primary' ); ?>" @click="confirmVisitIn" :disabled="visitPunch.saving"><?php nca_icon( 'log-in' ); ?><span x-text="visitPunch.saving ? 'Signing in' : 'Sign in'"></span></button>
					</div>
				</div>
			</div>
		</div>
	</div>
	<?php endif; ?>

	<!-- Drawer -->
	<div x-show="drawer.open" x-cloak class="<?php nca_class( 'backdrop', 'cloak' ); ?>" @click.self="close" @keydown.escape.window="close">
		<div class="<?php nca_class( 'sheet_wide' ); ?>" role="dialog" x-trap.noscroll.inert="drawer.open" aria-modal="true" :aria-label="drawer.mode === 'create' ? 'Add' : 'Details'">
			<div class="mb-4 flex items-start justify-between gap-3">
				<h2 class="text-xl font-bold tracking-tight" x-text="drawer.mode === 'create' ? '<?php echo esc_js( $add ); ?>' : drawer.mode === 'edit' ? 'Edit details' : drawer.mode === 'visit' ? visitTitle : 'Details'"></h2>
				<button type="button" class="<?php nca_class( 'icon_btn' ); ?>" @click="close" aria-label="Close"><?php nca_icon( 'x' ); ?></button>
			</div>

			<div x-show="drawer.loading" class="grid gap-3" aria-hidden="true"><?php nca_skel( 'h-16' ); nca_skel( 'h-12' ); nca_skel( 'h-12' ); ?></div>

			<div x-show="!drawer.loading && drawer.mode === 'view'" x-cloak class="<?php nca_class( 'cloak' ); ?> grid gap-4">
				<div class="flex items-center gap-3.5">
					<span class="grid size-14 shrink-0 place-items-center rounded-full bg-brand-500 text-xl font-bold text-white" x-text="initials(drawer.record)"></span>
					<div class="min-w-0 flex-1">
						<div class="break-words text-lg font-bold leading-snug" x-text="drawer.record.name || drawer.record.company"></div>
						<span class="<?php nca_class( 'pill' ); ?> mt-1" :class="tone(drawer.record)" x-text="pill(drawer.record)"></span>
					</div>
				</div>
				<dl class="grid gap-2 sm:grid-cols-2">
					<template x-for="r in rows" :key="r.label"><div class="flex items-start justify-between gap-4 rounded-2xl border border-slate-200 bg-surface/90 px-4 py-3"><dt class="shrink-0 text-sm text-slate-500" x-text="r.label"></dt><dd class="min-w-0 break-words text-right text-sm font-semibold" x-text="r.value"></dd></div></template>
				</dl>
				<div x-show="type === 'reciprocal' && drawer.record.casual_usage" class="grid gap-1 rounded-2xl border border-violet-200 bg-violet-50/60 p-4">
					<h3 class="<?php nca_class( 'label' ); ?>">Casual visit limits</h3>
					<p class="text-sm font-semibold text-violet-900" x-text="casualUsageText(drawer.record.casual_usage)"></p>
					<p class="text-xs text-slate-600">Only signed-in casual visits count. Tournament visits do not count.</p>
				</div>
				<div x-show="drawer.record.notes || drawer.record.aliases" class="grid gap-3 rounded-2xl border border-slate-200 bg-surface/70 p-4">
					<div x-show="drawer.record.notes">
						<h3 class="<?php nca_class( 'label' ); ?>">Notes</h3>
						<p class="whitespace-pre-line break-words text-sm leading-relaxed text-slate-700" x-text="drawer.record.notes"></p>
					</div>
					<div x-show="drawer.record.aliases">
						<h3 class="<?php nca_class( 'label' ); ?>">Other names</h3>
						<p class="whitespace-pre-line break-words text-sm leading-relaxed text-slate-700" x-text="drawer.record.aliases"></p>
					</div>
				</div>
				<div x-show="drawer.history.length">
					<h3 class="<?php nca_class( 'label' ); ?>">Recent visits</h3>
					<ul class="grid gap-1.5 sm:grid-cols-2">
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
					<ol class="grid gap-2.5">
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
				<?php if ( $can_add ) : ?>
					<button type="button" class="<?php nca_class( 'primary' ); ?> w-full" @click="startVisit" :disabled="drawer.saving"><?php nca_icon( 'calendar-check' ); ?><span x-text="visitActionLabel"></span></button>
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

			<div x-show="!drawer.loading && (drawer.mode === 'create' || drawer.mode === 'edit')" x-cloak class="<?php nca_class( 'cloak' ); ?> grid gap-4">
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

				<!-- First visit with the new or chosen record -->
				<div x-show="drawer.mode === 'create'" class="grid gap-3">
					<h3 class="<?php nca_class( 'label' ); ?>"><?php echo 'accom-guests' === $type ? 'First stay' : 'First visit'; ?></h3>
					<?php get_template_part( 'template-parts/visitor-visit-fields' ); ?>
				</div>

				<div class="grid grid-cols-2 gap-2.5">
					<button type="button" class="<?php nca_class( 'soft' ); ?>" @click="drawer.mode === 'create' ? close() : back()">Cancel</button>
					<button type="button" class="<?php nca_class( 'primary' ); ?>" @click="save" :disabled="drawer.saving"><?php nca_icon( 'check' ); ?><span x-text="drawer.saving ? 'Saving' : 'Save'"></span></button>
				</div>
			</div>

			<!-- Register a visit from the profile -->
			<div x-show="!drawer.loading && drawer.mode === 'visit'" x-cloak class="<?php nca_class( 'cloak' ); ?> grid gap-4">
				<div class="flex items-center gap-3.5 rounded-2xl border border-slate-200 bg-surface/70 p-3.5">
					<span class="grid size-12 shrink-0 place-items-center rounded-full bg-brand-500 text-base font-bold text-white" x-text="initials(drawer.record)"></span>
					<div class="min-w-0 flex-1">
						<div class="break-words text-[15px] font-bold leading-snug" x-text="drawer.record.name || drawer.record.company"></div>
						<div class="mt-0.5 break-words text-[13px] text-slate-500" x-text="sub(drawer.record)"></div>
					</div>
				</div>
				<div x-show="type === 'reciprocal' && drawer.record.casual_usage" class="grid gap-1 rounded-2xl border border-violet-200 bg-violet-50/60 p-4">
					<h3 class="<?php nca_class( 'label' ); ?>">Casual visit limits</h3>
					<p class="text-sm font-semibold text-violet-900" x-text="casualUsageText(drawer.record.casual_usage)"></p>
					<p class="text-xs text-slate-600">Only signed-in casual visits count. Tournament visits do not count.</p>
				</div>
				<p x-show="drawer.visitError" class="rounded-2xl bg-rose-50 p-3.5 text-sm font-medium text-rose-700" x-text="drawer.visitError" role="alert"></p>
				<?php get_template_part( 'template-parts/visitor-visit-fields' ); ?>
				<div class="grid grid-cols-2 gap-2.5">
					<button type="button" class="<?php nca_class( 'soft' ); ?>" @click="cancelVisit">Cancel</button>
					<button type="button" class="<?php nca_class( 'primary' ); ?>" @click="submitVisit" :disabled="drawer.saving"><?php nca_icon( 'check' ); ?><span x-text="drawer.saving ? 'Saving' : visitActionLabel"></span></button>
				</div>
			</div>
		</div>
	</div>
</div>

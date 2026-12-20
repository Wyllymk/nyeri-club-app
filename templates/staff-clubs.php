<?php
defined( 'ABSPATH' ) || exit;
$can_manage   = current_user_can( 'nca_manage_reciprocal' );
$can_register = current_user_can( 'nca_register_visits' );
get_header();
get_template_part( 'template-parts/layout/staff-open', null, array( 'active' => 'staff-clubs', 'title' => 'Clubs', 'subtitle' => 'Reciprocating clubs and their members' ) );
?>
<div x-data="clubBook" class="grid gap-5">
	<div class="flex flex-wrap items-center gap-2">
		<label class="relative w-full min-w-0 sm:min-w-[12rem] sm:flex-1">
			<span class="sr-only">Search clubs</span>
			<span class="pointer-events-none absolute left-4 top-1/2 -translate-y-1/2 text-slate-400"><?php nca_icon( 'search', 'size-4' ); ?></span>
			<input type="search" autocomplete="off" class="<?php nca_class( 'input' ); ?> pl-11" placeholder="Club or country" x-model="q" @input.debounce.300ms="reload">
		</label>
		<?php if ( $can_manage ) : ?>
			<button type="button" class="<?php nca_class( 'primary' ); ?> grow justify-center sm:grow-0" @click="createClub"><?php nca_icon( 'plus' ); ?>Add club</button>
		<?php endif; ?>
	</div>

	<div x-show="loading" aria-hidden="true"><?php get_template_part( 'template-parts/skeletons/people-rows', null, array( 'rows' => 6 ) ); ?></div>
	<p x-show="error" class="rounded-2xl bg-rose-50 p-4 text-sm font-medium text-rose-700" x-text="error" role="alert"></p>

	<ul x-show="!loading" x-cloak class="<?php nca_class( 'cloak' ); ?> grid gap-2.5 lg:grid-cols-2">
		<template x-for="c in clubs" :key="c.id">
			<li>
				<button type="button" class="<?php nca_class( 'glass' ); ?> flex w-full items-center gap-3.5 rounded-3xl p-3.5 text-left" @click="openClub(c)">
					<span class="grid size-12 shrink-0 place-items-center rounded-full bg-brand-100 text-base font-bold text-brand-700" x-text="initials(c)"></span>
					<span class="min-w-0 flex-1">
						<span class="flex items-start gap-2">
							<span class="min-w-0 flex-1 break-words text-[15px] font-bold leading-snug" x-text="c.name"></span>
							<span class="<?php nca_class( 'pill' ); ?> mt-0.5 shrink-0" :class="c.status === 'active' ? 'bg-fairway-50 text-fairway-700' : 'bg-rose-50 text-rose-700'" x-text="statusLabel(c.status)"></span>
						</span>
						<span class="mt-1 block break-words text-[13px] leading-snug text-slate-500" x-text="(c.country ? c.country + ' · ' : '') + c.members + (c.members === 1 ? ' member' : ' members')"></span>
					</span>
					<span class="self-center text-slate-400"><?php nca_icon( 'chevron-right', 'size-4' ); ?></span>
				</button>
			</li>
		</template>
	</ul>
	<div x-show="!loading && !clubs.length && !error" x-cloak class="<?php nca_class( 'card_pad', 'cloak' ); ?> text-center">
		<p class="font-semibold">No clubs yet</p>
		<p class="mt-1 text-sm text-slate-500">Add a club and its members once, then book their visits in seconds.</p>
	</div>

	<section class="<?php nca_class( 'card_pad' ); ?>">
		<div class="mb-3 flex flex-wrap items-center justify-between gap-2">
			<h2 class="text-lg font-bold">Reciprocal visits</h2>
			<div class="flex items-center gap-2">
				<a href="<?php echo esc_url( home_url( '/reciprocal?tab=visits' ) ); ?>" class="<?php nca_class( 'soft', 'sm' ); ?>">All visits</a>
				<button type="button" class="<?php nca_class( 'soft', 'sm' ); ?>" @click="loadVisits(true)"><?php nca_icon( 'refresh-cw', 'size-4' ); ?>Refresh</button>
			</div>
		</div>
		<div x-show="visitsLoading" aria-hidden="true"><?php get_template_part( 'template-parts/skeletons/visit-list', null, array( 'rows' => 5 ) ); ?></div>
		<ul x-show="!visitsLoading" x-cloak class="<?php nca_class( 'cloak' ); ?> grid gap-1.5">
			<template x-for="v in visits" :key="v.id">
				<li class="flex flex-wrap items-center gap-3 rounded-2xl bg-surface/80 p-3">
					<span class="min-w-0 flex-1">
						<span class="block break-words text-sm font-bold leading-snug" x-text="v.name"></span>
						<span class="block break-words text-xs leading-snug text-slate-500" x-text="v.club + ' · ' + v.date"></span>
					</span>
					<span class="text-xs font-medium text-slate-500" x-show="v.in" x-text="'In ' + time(v.in)"></span>
					<span class="<?php nca_class( 'pill' ); ?>" :class="v.out ? 'bg-slate-100 text-slate-500' : v.in ? 'bg-fairway-50 text-fairway-700' : 'bg-amber-50 text-amber-700'" x-text="v.out ? 'Signed out' : v.in ? 'Inside' : 'Expected'"></span>
					<button type="button" class="<?php nca_class( 'soft', 'sm' ); ?>" x-show="!v.out" @click="punch(v)" x-text="v.in ? 'Sign out' : 'Sign in'"></button>
				</li>
			</template>
			<li x-show="!visits.length" class="rounded-2xl bg-surface/70 p-4 text-center text-sm text-slate-500">No reciprocal visits loaded.</li>
		</ul>
		<div class="mt-3 flex items-center justify-between gap-3" x-show="visitsPages > 1 && !visitsLoading" x-cloak>
			<button type="button" class="<?php nca_class( 'soft', 'sm' ); ?>" @click="goVisits(visitsPage - 1)" :disabled="visitsPage <= 1"><?php nca_icon( 'chevron-left', 'size-4' ); ?>Previous</button>
			<span class="text-sm font-medium text-slate-500" x-text="'Page ' + visitsPage + ' of ' + visitsPages"></span>
			<button type="button" class="<?php nca_class( 'soft', 'sm' ); ?>" @click="goVisits(visitsPage + 1)" :disabled="visitsPage >= visitsPages">Next<?php nca_icon( 'chevron-right', 'size-4' ); ?></button>
		</div>
	</section>

	<div x-show="drawer.open" x-cloak class="<?php nca_class( 'backdrop', 'cloak' ); ?>" @click.self="close" @keydown.escape.window="close">
		<div class="<?php nca_class( 'sheet_wide' ); ?>" role="dialog" x-trap.noscroll.inert="drawer.open" aria-modal="true" aria-label="Club">
			<div class="mb-4 flex items-start justify-between gap-3">
				<div>
					<h2 class="text-xl font-bold tracking-tight" x-text="drawer.mode === 'create' ? 'Add club' : drawer.mode === 'edit' ? 'Edit club' : (drawer.record.name || 'Club')"></h2>
					<p class="mt-1 text-sm text-slate-500" x-show="drawer.mode === 'view' && active" x-text="active ? (active.country ? active.country + ' · ' : '') + active.members + (active.members === 1 ? ' member' : ' members') : ''"></p>
				</div>
				<button type="button" class="<?php nca_class( 'icon_btn' ); ?>" @click="close" aria-label="Close"><?php nca_icon( 'x' ); ?></button>
			</div>

			<!-- Club view -->
			<div x-show="drawer.mode === 'view'" class="grid gap-4">
				<div class="flex flex-wrap items-center gap-2">
					<span class="<?php nca_class( 'pill' ); ?>" :class="drawer.record.status === 'active' ? 'bg-fairway-50 text-fairway-700' : 'bg-rose-50 text-rose-700'" x-text="statusLabel(drawer.record.status)"></span>
					<span class="<?php nca_class( 'pill' ); ?> bg-brand-50 text-brand-700" x-show="drawer.record.active">Reciprocating</span>
					<button type="button" class="<?php nca_class( 'soft', 'sm' ); ?>" @click="editClub" x-show="<?php echo $can_manage ? 'true' : 'false'; ?>"><?php nca_icon( 'pencil', 'size-4' ); ?>Edit club</button>
				</div>
				<dl class="grid gap-px overflow-hidden rounded-2xl border border-slate-200 bg-slate-200">
					<div class="flex items-center justify-between gap-4 bg-surface/90 px-4 py-3"><dt class="text-sm text-slate-500">Email</dt><dd class="text-sm font-semibold" x-text="drawer.record.email || 'None'"></dd></div>
					<div class="flex items-center justify-between gap-4 bg-surface/90 px-4 py-3"><dt class="text-sm text-slate-500">Phone</dt><dd class="text-sm font-semibold" x-text="drawer.record.phone || 'None'"></dd></div>
					<div class="flex items-center justify-between gap-4 bg-surface/90 px-4 py-3"><dt class="text-sm text-slate-500">Website</dt><dd class="min-w-0 break-words text-right text-sm font-semibold" x-text="drawer.record.website || 'None'"></dd></div>
					<div class="flex items-center justify-between gap-4 bg-surface/90 px-4 py-3"><dt class="text-sm text-slate-500">Address</dt><dd class="min-w-0 break-words text-right text-sm font-semibold" x-text="drawer.record.address || 'None'"></dd></div>
				</dl>

				<div>
					<div class="mb-2 flex items-center justify-between gap-2">
						<h3 class="text-sm font-bold">Members</h3>
						<button type="button" class="<?php nca_class( 'soft', 'sm' ); ?>" @click="newMember" x-show="<?php echo $can_manage ? 'true' : 'false'; ?>"><?php nca_icon( 'user-plus', 'size-4' ); ?>Add member</button>
					</div>
					<ul class="grid gap-1.5">
						<template x-for="m in members" :key="m.id">
							<li class="flex flex-wrap items-center gap-2 rounded-xl bg-surface/80 px-3.5 py-2.5">
								<span class="min-w-0 flex-1">
									<span class="block break-words text-sm font-bold leading-snug" x-text="m.name"></span>
									<span class="block break-words text-xs leading-snug text-slate-500" x-text="(m.member_number ? '#' + m.member_number + ' · ' : '') + m.id_number"></span>
								</span>
								<?php if ( $can_register ) : ?>
									<button type="button" class="<?php nca_class( 'soft', 'sm' ); ?>" @click="visit(m)">Book today</button>
								<?php endif; ?>
								<button type="button" class="<?php nca_class( 'icon_btn', 'sm' ); ?> !size-9" @click="editMember(m)" aria-label="Edit member" x-show="<?php echo $can_manage ? 'true' : 'false'; ?>"><?php nca_icon( 'pencil', 'size-4' ); ?></button>
								<button type="button" class="<?php nca_class( 'danger', 'sm' ); ?> !size-9 !min-h-9 !px-0" @click="removeMember(m)" aria-label="Delete member" x-show="<?php echo $can_manage ? 'true' : 'false'; ?>"><?php nca_icon( 'trash-2', 'size-4' ); ?></button>
							</li>
						</template>
						<li x-show="!members.length" class="rounded-xl bg-surface/70 p-3 text-sm text-slate-500">No members yet. Add the people from this club.</li>
					</ul>
				</div>

				<div>
					<h3 class="mb-2 text-sm font-bold">Activity</h3>
					<p class="mb-2 text-[13px] text-slate-500">Visits, sign in and out, and every change, with who did it and when.</p>
					<ol class="grid max-h-80 gap-2 overflow-y-auto pr-1">
						<template x-for="(e, i) in (drawer.activity || [])" :key="i">
							<li class="flex items-start gap-3">
								<span class="mt-0.5 grid size-8 shrink-0 place-items-center rounded-lg bg-brand-50 text-brand-700"><svg class="size-4 shrink-0 fill-none stroke-current stroke-2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><use :href="'#i-' + e.icon"/></svg></span>
								<span class="min-w-0 flex-1">
									<span class="block break-words text-sm font-semibold" x-text="e.title"></span>
									<span class="block break-words text-[13px] text-slate-500" x-text="e.detail"></span>
									<span class="block text-[11px] font-medium uppercase tracking-wide text-slate-400" x-text="when(e.at)"></span>
								</span>
							</li>
						</template>
						<li x-show="!(drawer.activity || []).length" class="rounded-xl bg-surface/70 p-3 text-sm text-slate-500">No activity recorded yet.</li>
					</ol>
				</div>
			</div>

			<!-- Club form -->
			<div x-show="drawer.mode === 'create' || drawer.mode === 'edit'" class="grid gap-4">
				<div class="grid gap-4 sm:grid-cols-2">
					<template x-for="f in fields" :key="f.key">
						<div :class="f.wide ? 'sm:col-span-2' : ''">
							<label class="<?php nca_class( 'label' ); ?>"><span x-text="f.label"></span><span class="nca-req" x-show="f.req" aria-hidden="true">*</span></label>
							<textarea x-show="f.area" class="<?php nca_class( 'input' ); ?> min-h-20 py-3" x-model="drawer.form[f.key]"></textarea>
							<label x-show="!f.area && f.check" class="flex items-center justify-between gap-3 rounded-2xl border border-slate-200 bg-surface/80 px-4 py-3">
								<span class="text-sm font-semibold">Reciprocating</span>
								<input type="checkbox" class="size-5 accent-brand-500" x-model="drawer.form[f.key]">
							</label>
							<input x-show="!f.area && !f.check" :type="f.type || 'text'" class="<?php nca_class( 'input' ); ?>" x-model="drawer.form[f.key]" autocomplete="off">
							<p class="<?php nca_class( 'err' ); ?>" x-show="drawer.errors[f.key]" x-text="drawer.errors[f.key]"></p>
						</div>
					</template>
				</div>
				<div class="grid grid-cols-2 gap-2.5">
					<button type="button" class="<?php nca_class( 'soft' ); ?>" @click="drawer.mode === 'create' ? close() : (drawer.mode = 'view')">Cancel</button>
					<button type="button" class="<?php nca_class( 'primary' ); ?>" @click="saveClub" :disabled="drawer.saving"><?php nca_icon( 'check' ); ?>Save club</button>
				</div>
			</div>

			<!-- Member form -->
			<div x-show="drawer.mode === 'member-new' || drawer.mode === 'member-edit'" class="grid gap-4">
				<div class="grid gap-4 sm:grid-cols-2">
					<template x-for="f in memberFields" :key="f.key">
						<div>
							<label class="<?php nca_class( 'label' ); ?>"><span x-text="f.label"></span><span class="nca-req" x-show="f.req" aria-hidden="true">*</span></label>
							<input :type="f.type || 'text'" class="<?php nca_class( 'input' ); ?>" x-model="drawer.form[f.key]" autocomplete="off">
							<p class="<?php nca_class( 'err' ); ?>" x-show="drawer.errors[f.key]" x-text="drawer.errors[f.key]"></p>
						</div>
					</template>
				</div>
				<div class="grid grid-cols-2 gap-2.5">
					<button type="button" class="<?php nca_class( 'soft' ); ?>" @click="drawer.mode = 'view'">Cancel</button>
					<button type="button" class="<?php nca_class( 'primary' ); ?>" @click="saveMember" :disabled="drawer.saving"><?php nca_icon( 'check' ); ?>Save member</button>
				</div>
			</div>
		</div>
	</div>

	<!-- Sign in with identity number -->
	<div x-show="punchState.open" x-cloak class="<?php nca_class( 'backdrop', 'cloak' ); ?>" @click.self="closePunch" @keydown.escape.window="closePunch">
		<div class="<?php nca_class( 'sheet' ); ?>" role="dialog" x-trap.noscroll.inert="punchState.open" aria-modal="true" aria-label="Sign in">
			<div class="mb-4 flex items-start justify-between gap-3">
				<div>
					<h2 class="text-xl font-bold tracking-tight">Sign in</h2>
					<p class="mt-1 text-sm text-slate-500" x-text="punchState.visit ? punchState.visit.name + ' · ' + punchState.visit.club : ''"></p>
				</div>
				<button type="button" class="<?php nca_class( 'icon_btn' ); ?>" @click="closePunch" aria-label="Close"><?php nca_icon( 'x' ); ?></button>
			</div>
			<div class="grid gap-3">
				<label>
					<span class="<?php nca_class( 'label' ); ?>">Identity number<?php nca_req(); ?></span>
					<input class="<?php nca_class( 'input' ); ?>" x-model="punchState.id_number" autocomplete="off" placeholder="The number on the ID or passport">
				</label>
				<p class="rounded-2xl bg-rose-50 p-3.5 text-sm font-medium text-rose-700" x-show="punchState.error" x-text="punchState.error" role="alert"></p>
				<div class="grid grid-cols-2 gap-2.5">
					<button type="button" class="<?php nca_class( 'soft' ); ?>" @click="closePunch">Cancel</button>
					<button type="button" class="<?php nca_class( 'primary' ); ?>" @click="confirmPunch" :disabled="punchState.saving"><?php nca_icon( 'log-in' ); ?><span x-text="punchState.saving ? 'Signing in' : 'Sign in'"></span></button>
				</div>
			</div>
		</div>
	</div>
</div>
<?php
get_template_part( 'template-parts/layout/staff-close', null, array( 'active' => 'staff-clubs' ) );
get_footer();

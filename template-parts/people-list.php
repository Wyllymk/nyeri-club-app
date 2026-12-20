<?php
/** List page with search, rows, paging and a view/edit/create modal. Args: type (members|reciprocal|staff), add, filter (bool), can_add (bool), read_only (bool). */
defined( 'ABSPATH' ) || exit;
$type      = $args['type'] ?? 'members';
$add       = $args['add'] ?? 'Add';
$filter    = ! empty( $args['filter'] );
$can_add   = $args['can_add'] ?? true;
$read_only = ! empty( $args['read_only'] );
$opts      = $read_only ? "{ readOnly: true }" : '{}';
?>
<div x-data="dataList('<?php echo esc_attr( $type ); ?>', <?php echo $opts; // phpcs:ignore WordPress.Security.EscapeOutput ?>)" class="grid min-w-0 gap-4">
	<div class="<?php nca_class( 'card' ); ?> flex min-w-0 flex-wrap items-center gap-2 p-2.5">
		<label class="relative w-full min-w-0 sm:min-w-[12rem] sm:flex-1">
			<span class="sr-only">Search</span>
			<span class="pointer-events-none absolute left-4 top-1/2 -translate-y-1/2 text-slate-400"><?php nca_icon( 'search', 'size-4' ); ?></span>
			<input type="search" autocomplete="off" class="<?php nca_class( 'input' ); ?> pl-11" x-bind:placeholder="by === 'name' ? 'Search by name' : by === 'number' ? 'Search by member number' : by === 'phone' ? 'Search by phone' : by === 'email' ? 'Search by email' : 'Name, phone or email'" x-model="q" @input.debounce.300ms="reload">
		</label>
		<?php if ( 'staff' !== $type ) : ?>
			<select class="<?php nca_class( 'input' ); ?> !w-auto" x-model="by" @change="reload" aria-label="Search by">
				<option value="">Everything</option><option value="name">Name</option><option value="number">Member number</option><option value="phone">Phone</option><option value="email">Email</option>
			</select>
		<?php endif; ?>
		<?php if ( $filter ) : ?>
			<select class="<?php nca_class( 'input' ); ?> !w-auto" x-model="status" @change="reload" aria-label="Status">
				<option value="all">All</option><option value="active">Active</option><option :value="type === 'members' ? 'suspended' : 'archived'" x-text="type === 'members' ? 'Suspended' : 'Archived'"></option>
			</select>
		<?php endif; ?>
		<?php if ( 'members' === $type ) : ?><button type="button" class="<?php nca_class( 'soft' ); ?>" @click="openImport"><?php nca_icon( 'upload' ); ?>Import CSV</button><?php endif; ?>
		<?php if ( current_user_can( 'nca_export' ) || current_user_can( 'nca_manage_members' ) ) : ?>
			<button type="button" class="<?php nca_class( 'soft' ); ?>" @click="makePdf"><?php nca_icon( 'download' ); ?>PDF</button>
		<?php endif; ?>
		<?php if ( $can_add ) : ?>
				<button type="button" class="<?php nca_class( 'primary' ); ?> grow justify-center sm:grow-0" @click="create"><?php nca_icon( 'plus' ); ?><?php echo esc_html( $add ); ?></button>
		<?php endif; ?>
	</div>

	<p class="px-1 text-sm font-medium text-slate-500" x-show="!loading" x-text="countText"></p>
	<div x-show="loading" aria-hidden="true"><?php get_template_part( 'template-parts/skeletons/people-rows', null, array( 'rows' => 7 ) ); ?></div>
	<p x-show="error" class="rounded-2xl bg-rose-50 p-4 text-sm font-medium text-rose-700" x-text="error" role="alert"></p>

	<ul x-show="!loading" x-cloak :class="stale ? 'opacity-60' : ''" class="<?php nca_class( 'cloak' ); ?> grid min-w-0 grid-cols-1 gap-2.5 transition-opacity lg:grid-cols-2">
		<template x-for="m in items" :key="m.id">
			<li class="min-w-0">
				<button type="button" @click="view(m)" class="<?php nca_class( 'glass' ); ?> flex w-full items-center gap-3.5 rounded-3xl p-3.5 text-left transition active:scale-[0.995]">
					<img x-show="m.avatar" :src="m.avatar" alt="" width="48" height="48" class="size-12 shrink-0 rounded-full object-cover"><span x-show="!m.avatar" class="grid size-12 shrink-0 place-items-center rounded-full bg-brand-100 text-base font-bold text-brand-700" x-text="initials(m)"></span>
					<span class="min-w-0 flex-1">
						<span class="flex items-start gap-2">
							<span class="min-w-0 flex-1 break-words text-[15px] font-bold leading-snug" x-text="m.name"></span>
							<span class="<?php nca_class( 'pill' ); ?> mt-0.5 shrink-0" :class="pillClass(m)" x-text="pillText(m)"></span>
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
		<p class="mt-1 text-sm text-slate-500">Try another search, or add a new one.</p>
	</div>

	<div class="flex items-center justify-between gap-3" x-show="pages > 1" x-cloak>
		<button type="button" class="<?php nca_class( 'soft', 'sm' ); ?>" @click="go(page - 1)" :disabled="page <= 1"><?php nca_icon( 'chevron-left', 'size-4' ); ?>Previous</button>
		<span class="text-sm font-medium text-slate-500" x-text="'Page ' + page + ' of ' + pages"></span>
		<button type="button" class="<?php nca_class( 'soft', 'sm' ); ?>" @click="go(page + 1)" :disabled="page >= pages">Next<?php nca_icon( 'chevron-right', 'size-4' ); ?></button>
	</div>
</div>

<!-- View, edit and create modal -->
<div x-data="personModal('<?php echo esc_attr( $type ); ?>', <?php echo $opts; // phpcs:ignore WordPress.Security.EscapeOutput ?>)" x-show="open" x-cloak class="<?php nca_class( 'backdrop', 'cloak' ); ?>" @click.self="close" @keydown.escape.window="close" @nca-person.window="show">
	<datalist id="nca-titles"><option value="Club admin"></option><option value="General manager"></option><option value="Captain"></option></datalist>
	<div class="<?php nca_class( 'sheet' ); ?>" role="dialog" x-trap.noscroll.inert="open" aria-modal="true" :aria-label="title">
		<div class="mb-4 flex items-start justify-between gap-3">
			<h2 class="text-xl font-bold tracking-tight" x-text="title"></h2>
			<button type="button" class="<?php nca_class( 'icon_btn' ); ?>" @click="close" aria-label="Close"><?php nca_icon( 'x' ); ?></button>
		</div>

		<div x-show="loading" class="grid gap-3" aria-hidden="true"><?php nca_skel( 'h-16' ); nca_skel( 'h-12' ); nca_skel( 'h-12' ); nca_skel( 'h-12' ); ?></div>

		<!-- View -->
		<div x-show="!loading && mode === 'view'" x-cloak class="<?php nca_class( 'cloak' ); ?> grid gap-4">
			<div class="flex items-center gap-3.5">
				<img x-show="record.avatar" :src="record.avatar" alt="" width="56" height="56" class="size-14 shrink-0 rounded-full object-cover"><span x-show="!record.avatar" class="grid size-14 shrink-0 place-items-center rounded-full bg-brand-500 text-xl font-bold text-white" x-text="initials(record)"></span>
				<div class="min-w-0"><div class="break-words text-lg font-bold leading-snug" x-text="record.name"></div><span class="<?php nca_class( 'pill' ); ?> mt-1" :class="pillClass(record)" x-text="pillText(record)"></span>
				<div class="mt-1.5 flex flex-wrap items-center gap-3" x-show="hasAvatar && !readOnly"><label class="cursor-pointer text-[13px] font-semibold text-brand-600">Change picture<input type="file" accept="image/jpeg,image/png,image/webp" class="sr-only" @change="pickAvatar"></label><button type="button" class="<?php nca_class( 'danger', 'sm' ); ?>" x-show="record.avatar" @click="dropAvatar">Remove</button></div></div>
			</div>
			<dl class="grid gap-px overflow-hidden rounded-2xl border border-slate-200 bg-slate-200">
				<template x-for="r in rows" :key="r.label"><div class="flex items-start justify-between gap-4 bg-surface/90 px-4 py-3"><dt class="shrink-0 text-sm text-slate-500" x-text="r.label"></dt><dd class="min-w-0 break-words text-right text-sm font-semibold" x-text="r.value"></dd></div></template>
			</dl>
			<div x-show="history.length">
				<h3 class="<?php nca_class( 'label' ); ?>">Recent bookings</h3>
				<ul class="grid gap-1.5">
					<template x-for="h in history" :key="h.id"><li class="flex items-center justify-between rounded-xl bg-surface/80 px-3.5 py-2.5 text-sm"><span class="font-semibold" x-text="h.time ? shortDay(h.date) + ', ' + clock(h.time) : shortDay(h.date)"></span><span class="<?php nca_class( 'pill' ); ?>" :class="h.status === 'booked' || h.status === 'approved' ? 'bg-fairway-50 text-fairway-700' : 'bg-slate-100 text-slate-500'" x-text="cap(h.status)"></span></li></template>
				</ul>
			</div>
			<div x-show="activity.length || activityBusy" class="rounded-xl border border-slate-200 bg-surface/70 p-4">
				<div class="mb-2 flex items-center justify-between gap-2">
					<h3 class="<?php nca_class( 'label' ); ?> !mb-0">Activity</h3>
					<button type="button" class="<?php nca_class( 'soft', 'sm' ); ?>" @click="profilePdf"><?php nca_icon( 'download', 'size-4' ); ?>Profile PDF</button>
				</div>
				<p x-show="activityBusy" class="text-sm text-slate-500">Loading activity</p>
				<ol class="grid max-h-72 gap-2 overflow-y-auto pr-1">
					<template x-for="(e, i) in activity" :key="i">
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
				<p x-show="!activityBusy && !activity.length" class="text-sm text-slate-500">No activity recorded yet.</p>
			</div>
			<div class="grid grid-cols-2 gap-2.5" x-show="!readOnly">
				<button type="button" class="<?php nca_class( 'primary' ); ?>" @click="edit"><?php nca_icon( 'pencil' ); ?>Edit</button>
				<button type="button" class="<?php nca_class( 'soft' ); ?>" @click="invite" x-show="canInvite" :disabled="saving"><?php nca_icon( 'send' ); ?>Send invite</button>
				<button type="button" class="<?php nca_class( 'danger' ); ?> col-span-2" @click="toggleStatus" :disabled="saving"><span x-text="record.status === 'active' ? 'Suspend' : 'Reactivate'"></span></button>
			</div>
			<div x-show="canDelete" class="grid gap-2">
				<button type="button" class="<?php nca_class( 'danger', 'sm' ); ?> w-full" x-show="!confirming" @click="confirming = true">Delete permanently</button>
				<div x-show="confirming" x-cloak class="<?php nca_class( 'cloak' ); ?> rounded-2xl border border-rose-200 bg-rose-50 p-3.5">
					<p class="text-sm font-semibold text-rose-700">Delete this record for good? Upcoming bookings lose this person. Past bookings keep the name only as a former member. This cannot be undone.</p>
					<div class="mt-3 grid grid-cols-2 gap-2"><button type="button" class="<?php nca_class( 'soft', 'sm' ); ?>" @click="confirming = false">Keep</button><button type="button" class="<?php nca_class( 'danger', 'sm' ); ?>" @click="remove" :disabled="saving">Delete</button></div>
				</div>
			</div>
		</div>

		<!-- Form -->
		<div x-show="!loading && (mode === 'edit' || mode === 'create')" x-cloak class="<?php nca_class( 'cloak' ); ?> grid gap-4">
			<div class="flex items-center gap-3" x-show="mode === 'edit' && hasAvatar"><img x-show="record.avatar" :src="record.avatar" alt="" width="56" height="56" class="size-14 rounded-full object-cover"><span x-show="!record.avatar" class="grid size-14 place-items-center rounded-full bg-brand-500 text-xl font-bold text-white" x-text="initials(record)"></span><div class="flex flex-wrap items-center gap-3"><label class="<?php nca_class( 'soft', 'sm' ); ?> cursor-pointer"><?php nca_icon( 'camera', 'size-4' ); ?>Change picture<input type="file" accept="image/jpeg,image/png,image/webp" class="sr-only" @change="pickAvatar"></label><button type="button" class="<?php nca_class( 'danger', 'sm' ); ?>" x-show="record.avatar" @click="dropAvatar">Remove</button></div></div>
			<?php if ( 'staff' === $type ) : ?>
				<div>
					<label class="<?php nca_class( 'label' ); ?>" for="pf-staff_role">Staff role<?php nca_req(); ?></label>
					<select id="pf-staff_role" class="<?php nca_class( 'input' ); ?>" x-model="form.staff_role" x-show="mode === 'create' || canSwitchRole">
						<option value="reception">Reception</option>
						<option value="gate">Gate</option>
						<option value="golf_admin">Golf admin</option>
						<option value="club_admin">Club admin</option>
						<option value="general_manager">General manager</option>
					</select>
					<p class="<?php nca_class( 'hint' ); ?>">Reception and gate work at the front desk. Golf admin manages golf bookings and the tee sheet. Club admin manages visitors, guests, suppliers, accommodation, reciprocal, reports and export. The general manager sees all office pages.</p>
				</div>
			<?php endif; ?>
			<?php if ( 'members' === $type && ( current_user_can( 'manage_options' ) || in_array( 'general_manager', (array) wp_get_current_user()->roles, true ) ) ) : ?>
				<label class="flex items-center justify-between gap-3 rounded-2xl border border-edge bg-surface/80 px-4 py-3">
					<span><span class="block text-sm font-semibold">Chairman of the club</span><span class="block text-xs text-slate-500">The member keeps this account and gains the chairman rights.</span></span>
					<input type="checkbox" class="size-5 accent-brand-500" x-model="form.chairman">
				</label>
			<?php endif; ?>
			<div class="grid gap-4 sm:grid-cols-2">
				<template x-for="f in fields" :key="f.key">
					<div :class="f.wide ? 'sm:col-span-2' : ''">
						<label class="<?php nca_class( 'label' ); ?>" :for="'pf-' + f.key"><span x-text="f.label"></span><span class="nca-req" x-show="f.req" aria-hidden="true">*</span></label>
						<input :id="'pf-' + f.key" :type="f.type" :inputmode="f.mode" :list="f.list" class="<?php nca_class( 'input' ); ?>" x-model="form[f.key]" :placeholder="f.ph" :autocomplete="f.auto || 'off'" :required="f.req" :aria-required="f.req ? 'true' : 'false'">
						<p class="<?php nca_class( 'hint' ); ?>" x-show="f.hint && !errors[f.key]" x-text="'Format: ' + f.hint"></p>
						<p class="<?php nca_class( 'err' ); ?>" x-show="errors[f.key]" x-text="errors[f.key]"></p>
					</div>
				</template>
			</div>
			<div x-show="mode === 'edit'" class="grid gap-2">
				<label class="flex items-center justify-between gap-3 rounded-2xl border border-slate-200 bg-surface/80 px-4 py-3" x-show="hasOptouts"><span class="text-sm font-semibold">Opt out of SMS</span><input type="checkbox" class="size-5 accent-brand-500" x-model="form.optout_sms"></label>
				<label class="flex items-center justify-between gap-3 rounded-2xl border border-slate-200 bg-surface/80 px-4 py-3" x-show="hasOptouts"><span class="text-sm font-semibold">Opt out of email</span><input type="checkbox" class="size-5 accent-brand-500" x-model="form.optout_email"></label>
			</div>
			<label x-show="mode === 'create' && canInvite" class="flex items-center justify-between gap-3 rounded-2xl border border-slate-200 bg-surface/80 px-4 py-3"><span class="text-sm font-semibold">Email a sign in invite</span><input type="checkbox" class="size-5 accent-brand-500" x-model="form.send_invite"></label>
			<p class="rounded-2xl bg-rose-50 p-3.5 text-sm font-medium text-rose-700" x-show="formError" x-text="formError" role="alert"></p>
			<div class="grid grid-cols-2 gap-2.5">
				<button type="button" class="<?php nca_class( 'soft' ); ?>" @click="cancelForm">Cancel</button>
				<button type="button" class="<?php nca_class( 'primary' ); ?>" @click="save" :disabled="saving"><?php nca_icon( 'check' ); ?><span x-text="saving ? 'Saving' : 'Save'"></span></button>
			</div>
		</div>
	</div>
</div>
<?php if ( 'members' === $type ) : ?>
<!-- Bulk add from CSV -->
<div x-data="importModal" x-show="open" x-cloak class="<?php nca_class( 'backdrop', 'cloak' ); ?>" @click.self="close" @keydown.escape.window="close" @nca-import.window="show">
	<div class="<?php nca_class( 'sheet_wide' ); ?>" role="dialog" x-trap.noscroll.inert="open" aria-modal="true" aria-label="Import members">
		<div class="mb-4 flex items-start justify-between gap-3">
			<div><h2 class="text-xl font-bold tracking-tight">Import members</h2><p class="mt-1 text-sm text-slate-500">Add many members from a CSV file. Up to 500 at a time.</p></div>
			<button type="button" class="<?php nca_class( 'icon_btn' ); ?>" @click="close" aria-label="Close"><?php nca_icon( 'x' ); ?></button>
		</div>
		<div class="grid gap-4">
			<div class="rounded-2xl border border-dashed border-slate-300 bg-surface/60 p-4">
				<p class="text-sm text-slate-600">Columns: <strong>first_name, last_name, member_no, email, phone</strong>. Phone is optional.</p>
				<div class="mt-3 flex flex-wrap items-center gap-2">
					<label class="<?php nca_class( 'primary', 'sm' ); ?> cursor-pointer"><?php nca_icon( 'file-spreadsheet', 'size-4' ); ?>Choose CSV file<input type="file" accept=".csv,text/csv" class="sr-only" @change="pick"></label>
					<a class="<?php nca_class( 'soft', 'sm' ); ?>" href="<?php echo esc_url( get_theme_file_uri( 'assets/samples/demo-members.csv' ) ); ?>" download><?php nca_icon( 'download', 'size-4' ); ?>Sample file</a>
					<span class="text-sm font-medium text-slate-500" x-text="fileName"></span>
				</div>
			</div>
			<div x-show="count" x-cloak class="<?php nca_class( 'cloak' ); ?> grid gap-2">
				<p class="text-sm font-semibold" x-text="count + (count === 1 ? ' member found. First rows:' : ' members found. First rows:')"></p>
				<ul class="grid gap-1.5"><template x-for="r in preview" :key="r.member_no + r.email"><li class="flex items-center justify-between gap-3 rounded-xl bg-surface/80 px-3.5 py-2.5 text-sm"><span class="font-semibold" x-text="r.first_name + ' ' + r.last_name"></span><span class="min-w-0 break-words text-right text-slate-500" x-text="r.member_no + ' · ' + r.email"></span></li></template></ul>
				<label class="mt-1 flex items-center justify-between gap-3 rounded-2xl border border-slate-200 bg-surface/80 px-4 py-3"><span class="text-sm font-semibold">Email each member a sign in invite</span><input type="checkbox" class="size-5 accent-brand-500" x-model="invite"></label>
			</div>
			<p class="rounded-2xl bg-rose-50 p-3.5 text-sm font-medium text-rose-700" x-show="error" x-text="error" role="alert"></p>
			<div x-show="done" x-cloak class="<?php nca_class( 'cloak' ); ?> rounded-2xl bg-fairway-50 p-3.5 text-sm font-semibold text-fairway-700" x-text="done ? done.added + ' added, ' + done.skipped + ' skipped.' : ''"></div>
			<ul x-show="skipped.length" x-cloak class="<?php nca_class( 'cloak' ); ?> grid max-h-40 gap-1 overflow-y-auto rounded-2xl bg-amber-50 p-3.5 text-[13px] font-medium text-amber-800"><template x-for="x in skipped" :key="x"><li x-text="x"></li></template></ul>
			<div class="grid grid-cols-2 gap-2.5"><button type="button" class="<?php nca_class( 'soft' ); ?>" @click="close" x-text="done ? 'Close' : 'Cancel'"></button><button type="button" class="<?php nca_class( 'primary' ); ?>" @click="run" :disabled="busy || !count || done"><?php nca_icon( 'upload' ); ?><span x-text="busy ? 'Importing' : 'Import'"></span></button></div>
		</div>
	</div>
</div>
<?php endif; ?>

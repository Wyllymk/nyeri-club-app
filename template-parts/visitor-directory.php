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
						<button type="button" class="<?php nca_class( 'soft', 'sm' ); ?>" @click="profilePdf"><?php nca_icon( 'download', 'size-4' ); ?>Profile PDF</button>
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
							<template x-if="!f.area && !f.check && f.type !== 'tel'">
								<input :id="'vf-' + f.key" :type="f.type || 'text'" class="<?php nca_class( 'input' ); ?>" x-model="drawer.form[f.key]" :placeholder="f.ph" autocomplete="off">
							</template>
							<template x-if="!f.area && f.type === 'tel'">
								<div class="flex gap-2">
									<input :id="'vf-' + f.key" type="tel" inputmode="tel" class="<?php nca_class( 'input' ); ?>" x-model="drawer.form[f.key]" :placeholder="f.ph" autocomplete="off">
									<button type="button" class="<?php nca_class( 'soft', 'sm' ); ?> shrink-0" x-show="hasContacts" @click="fromContacts" aria-label="Pick from contacts"><?php nca_icon( 'phone', 'size-4' ); ?></button>
								</div>
							</template>
							<p class="<?php nca_class( 'err' ); ?>" x-show="drawer.errors[f.key]" x-text="drawer.errors[f.key]"></p>
						</div>
					</template>
				</div>
				<div class="grid grid-cols-2 gap-2.5">
					<button type="button" class="<?php nca_class( 'soft' ); ?>" @click="drawer.mode === 'create' ? close() : back()">Cancel</button>
					<button type="button" class="<?php nca_class( 'primary' ); ?>" @click="save" :disabled="drawer.saving"><?php nca_icon( 'check' ); ?><span x-text="drawer.saving ? 'Saving' : 'Save'"></span></button>
				</div>
			</div>
		</div>
	</div>
</div>

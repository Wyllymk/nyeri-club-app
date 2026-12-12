<?php
/** Log viewer. Args: kind (audit|sms). */
defined( 'ABSPATH' ) || exit;
$kind = $args['kind'] ?? 'audit';
?>
<div x-data="logsPage('<?php echo esc_attr( $kind ); ?>')" class="grid gap-4">
	<div class="<?php nca_class( 'card' ); ?> grid gap-2 p-2.5 sm:grid-cols-2 lg:grid-cols-[2fr_1fr_1fr_1fr]">
		<label class="relative sm:col-span-2 lg:col-span-1"><span class="sr-only">Search</span><span class="pointer-events-none absolute left-4 top-1/2 -translate-y-1/2 text-slate-400"><?php nca_icon( 'search', 'size-4' ); ?></span><input type="search" autocomplete="off" class="<?php nca_class( 'input' ); ?> pl-11" placeholder="Search" x-model="f.q" @input.debounce.350ms="reload"></label>
		<label><span class="sr-only">From</span><input type="date" class="<?php nca_class( 'input' ); ?>" x-model="f.from" @change="reload" aria-label="From date"></label>
		<label><span class="sr-only">To</span><input type="date" class="<?php nca_class( 'input' ); ?>" x-model="f.to" @change="reload" aria-label="To date"></label>
		<?php if ( 'sms' === $kind ) : ?>
			<select class="<?php nca_class( 'input' ); ?>" x-model="f.status" @change="reload" aria-label="Status"><option value="all">Any status</option><option value="delivrd">Delivered</option><option value="acceptd">Accepted by network</option><option value="queued">Queued</option><option value="undeliv">Undelivered</option><option value="expired">Expired</option><option value="rejectd">Rejected</option><option value="failed">Failed</option><option value="skipped">Skipped</option><option value="cancelled">Cancelled</option></select>
			<select class="<?php nca_class( 'input' ); ?>" x-model="f.channel" @change="reload" aria-label="Channel"><option value="sms">SMS</option><option value="email">Email</option><option value="all">Both</option></select>
		<?php else : ?>
			<select class="<?php nca_class( 'input' ); ?> sm:col-span-2 lg:col-span-1" x-model="f.action" @change="reload" aria-label="Action"><option value="all">Any action</option><option value="auth">Sign ins</option><option value="booking">Bookings</option><option value="member">Members</option><option value="staff">Staff</option><option value="reciprocal">Reciprocal</option><option value="settings">Settings</option><option value="schedule">Schedule</option><option value="reserved">Reserved</option><option value="block">Blocks</option><option value="sms">SMS</option><option value="profile">Profile</option></select>
		<?php endif; ?>
	</div>

	<div class="flex flex-wrap items-center justify-between gap-2 px-1" x-show="!loading"><p class="text-sm font-medium text-slate-500" x-text="total + (total === 1 ? ' entry' : ' entries')"></p><button type="button" class="<?php nca_class( 'soft', 'sm' ); ?>" x-show="!sms" @click="makePdf"><?php nca_icon( 'download', 'size-4' ); ?>PDF</button><button type="button" class="<?php nca_class( 'danger', 'sm' ); ?>" x-show="isAdmin && total > 0" @click="removeAll"><?php nca_icon( 'trash-2', 'size-4' ); ?>Delete all matching</button></div>
	<div x-show="loading" aria-hidden="true"><?php get_template_part( 'template-parts/skeletons/rows', null, array( 'rows' => 8, 'h' => 'h-[4.5rem]' ) ); ?></div>
	<p x-show="error" class="rounded-2xl bg-rose-50 p-4 text-sm font-medium text-rose-700" x-text="error" role="alert"></p>

	<ul x-show="!loading" x-cloak :class="stale ? 'opacity-60' : ''" class="<?php nca_class( 'cloak' ); ?> grid gap-2.5 transition-opacity">
		<template x-for="r in items" :key="r.id">
			<li class="<?php nca_class( 'glass' ); ?> rounded-3xl">
				<button type="button" class="flex w-full items-start gap-3.5 p-3.5 text-left" @click="toggle(r.id)" :aria-expanded="openId === r.id">
					<span class="mt-0.5 grid size-10 shrink-0 place-items-center rounded-2xl" :class="tone(r)"><svg class="size-5 fill-none stroke-current stroke-2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><use :href="'#i-' + icon(r)"/></svg></span>
					<span class="min-w-0 flex-1">
						<span class="block text-[15px] font-semibold leading-snug" x-text="title(r)"></span>
						<span class="mt-0.5 block text-[13px] text-slate-500" x-text="meta(r)"></span>
					</span>
					<span x-show="status(r)" class="<?php nca_class( 'pill' ); ?>" :class="pillClass(r)" x-text="status(r)"></span>
				</button>
				<div x-show="openId === r.id" x-cloak class="<?php nca_class( 'cloak' ); ?> border-t border-slate-200/70 px-4 pb-4 pt-3 text-sm">
					<dl class="grid gap-1.5">
						<template x-for="d in details(r)" :key="d.k"><div class="flex gap-3"><dt class="w-24 shrink-0 text-slate-500" x-text="d.k"></dt><dd class="min-w-0 break-words font-medium" x-text="d.v"></dd></div></template>
					</dl>
					<div class="mt-3 flex flex-wrap gap-2">
						<button type="button" class="<?php nca_class( 'soft', 'sm' ); ?>" x-show="r.provider_id" @click="check(r)"><?php nca_icon( 'refresh-cw', 'size-4' ); ?>Check with SMS Leopard</button>
						<button type="button" class="<?php nca_class( 'danger', 'sm' ); ?>" x-show="isAdmin" @click="remove(r)"><?php nca_icon( 'trash-2', 'size-4' ); ?>Delete entry</button>
					</div>
					<div class="mt-3 grid gap-2 sm:grid-cols-2" x-show="r.before || r.after">
						<div x-show="r.before"><div class="mb-1 text-xs font-bold uppercase tracking-wider text-slate-400">Before</div><pre class="overflow-x-auto rounded-xl bg-black/80 p-3 text-xs leading-relaxed text-white" x-text="pretty(r.before)"></pre></div>
						<div x-show="r.after"><div class="mb-1 text-xs font-bold uppercase tracking-wider text-slate-400">After</div><pre class="overflow-x-auto rounded-xl bg-black/80 p-3 text-xs leading-relaxed text-white" x-text="pretty(r.after)"></pre></div>
					</div>
				</div>
			</li>
		</template>
	</ul>
	<div x-show="!loading && !items.length && !error" x-cloak class="<?php nca_class( 'card_pad', 'cloak' ); ?> text-center"><p class="font-semibold">No entries match</p></div>

	<div class="flex items-center justify-between gap-3" x-show="pages > 1" x-cloak>
		<button type="button" class="<?php nca_class( 'soft', 'sm' ); ?>" @click="go(page - 1)" :disabled="page <= 1"><?php nca_icon( 'chevron-left', 'size-4' ); ?>Newer</button>
		<span class="text-sm font-medium text-slate-500" x-text="'Page ' + page + ' of ' + pages"></span>
		<button type="button" class="<?php nca_class( 'soft', 'sm' ); ?>" @click="go(page + 1)" :disabled="page >= pages">Older<?php nca_icon( 'chevron-right', 'size-4' ); ?></button>
	</div>
</div>

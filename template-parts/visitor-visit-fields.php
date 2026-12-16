<?php
/** Visit fields for a guest, supplier, accommodation guest or reciprocal member. */
defined( 'ABSPATH' ) || exit;
?>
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
			<option value="casual">Casual visit</option><option value="tournament">Tournament</option>
		</select>
	</label>
</div>

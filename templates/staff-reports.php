<?php
defined( 'ABSPATH' ) || exit;
$can_export = current_user_can( 'nca_export' );
get_header();
get_template_part( 'template-parts/layout/staff-open', null, array( 'active' => 'staff-reports', 'title' => 'Reports', 'subtitle' => 'Who came, and when' ) );
?>
<div x-data="reportsPage" class="grid gap-5">
	<div class="<?php nca_class( 'card' ); ?> flex flex-wrap items-end gap-3 p-4">
		<label class="w-full min-w-0 sm:min-w-[9rem] sm:flex-1">
			<span class="<?php nca_class( 'label' ); ?>">From</span>
			<input type="date" class="<?php nca_class( 'input' ); ?>" x-model="from">
		</label>
		<label class="w-full min-w-0 sm:min-w-[9rem] sm:flex-1">
			<span class="<?php nca_class( 'label' ); ?>">To</span>
			<input type="date" class="<?php nca_class( 'input' ); ?>" x-model="to">
		</label>
		<button type="button" class="<?php nca_class( 'primary' ); ?>" @click="load" :disabled="loading"><?php nca_icon( 'chart-column' ); ?>Show</button>
		<?php if ( $can_export ) : ?>
			<button type="button" class="<?php nca_class( 'gold' ); ?>" @click="downloadPdf('visitors')"><?php nca_icon( 'download' ); ?>PDF report</button>
		<?php endif; ?>
	</div>

	<p x-show="error" class="rounded-2xl bg-rose-50 p-4 text-sm font-medium text-rose-700" x-text="error" role="alert"></p>

	<div class="grid grid-cols-2 gap-3 lg:grid-cols-4">
		<template x-for="c in cards" :key="c.label">
			<div class="<?php nca_class( 'card' ); ?> p-4">
				<span class="grid size-10 place-items-center rounded-2xl" :class="c.tone"><svg class="size-5 fill-none stroke-current stroke-2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><use :href="'#i-' + c.icon"/></svg></span>
				<div class="mt-3 text-3xl font-bold tracking-tight" x-text="c.value"></div>
				<div class="text-sm font-medium text-slate-500" x-text="c.label"></div>
			</div>
		</template>
	</div>

	<section class="grid gap-3">
		<div>
			<h2 class="text-lg font-bold tracking-tight">On the course</h2>
			<p class="text-sm text-slate-500">Tee times in the same period</p>
		</div>
		<div class="grid grid-cols-2 gap-3 lg:grid-cols-4">
			<template x-for="c in golfCards" :key="c.label">
				<div class="<?php nca_class( 'card' ); ?> p-4">
					<span class="grid size-10 place-items-center rounded-2xl" :class="c.tone"><svg class="size-5 fill-none stroke-current stroke-2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><use :href="'#i-' + c.icon"/></svg></span>
					<div class="mt-3 text-3xl font-bold tracking-tight" x-text="c.value"></div>
					<div class="text-sm font-medium text-slate-500" x-text="c.label"></div>
				</div>
			</template>
		</div>
	</section>

	<div class="grid gap-5 lg:grid-cols-[1.3fr_1fr]">
		<section class="<?php nca_class( 'card_pad' ); ?>">
			<div class="mb-3 flex items-center justify-between gap-3">
				<h2 class="text-lg font-bold">Every day</h2>
				<span class="text-sm font-medium text-slate-500" x-text="data.from + ' to ' + data.to"></span>
			</div>
			<ul class="grid max-h-96 gap-1.5 overflow-y-auto pr-1">
				<template x-for="d in data.daily" :key="d.date">
					<li class="flex items-center gap-3 rounded-xl bg-surface/80 px-3.5 py-2.5">
						<span class="w-24 shrink-0 text-sm font-semibold" x-text="dayLabel(d.date)"></span>
						<span class="flex flex-1 flex-wrap gap-1.5 text-xs font-semibold">
							<span class="<?php nca_class( 'pill' ); ?> bg-brand-50 text-brand-700" x-show="d.guests" x-text="d.guests + (d.guests === 1 ? ' guest' : ' guests')"></span>
							<span class="<?php nca_class( 'pill' ); ?> bg-amber-50 text-amber-700" x-show="d.suppliers" x-text="d.suppliers + (d.suppliers === 1 ? ' supplier' : ' suppliers')"></span>
							<span class="<?php nca_class( 'pill' ); ?> bg-violet-50 text-violet-700" x-show="d.reciprocal" x-text="d.reciprocal + ' reciprocal'"></span>
							<span class="<?php nca_class( 'pill' ); ?> bg-fairway-50 text-fairway-700" x-show="d.stays" x-text="d.stays + ' staying'"></span>
							<span class="text-slate-400" x-show="!d.guests && !d.suppliers && !d.reciprocal && !d.stays">No visitors</span>
						</span>
					</li>
				</template>
			</ul>
		</section>

		<div class="grid content-start gap-5">
			<section class="<?php nca_class( 'card_pad' ); ?>">
				<h2 class="mb-3 text-lg font-bold">Most visits</h2>
				<ul class="grid gap-1.5">
					<template x-for="g in data.top_guests" :key="g.id">
						<li class="flex items-center justify-between gap-3 rounded-xl bg-surface/80 px-3.5 py-2.5">
							<span class="min-w-0"><span class="block break-words text-sm font-semibold leading-snug" x-text="g.name"></span><span class="block break-words text-xs leading-snug text-slate-500" x-text="g.phone"></span></span>
							<span class="<?php nca_class( 'pill' ); ?> bg-brand-50 text-brand-700" x-text="g.visits"></span>
						</li>
					</template>
					<li x-show="!data.top_guests.length" class="rounded-xl bg-surface/70 p-3 text-sm text-slate-500">No guest visits in this range.</li>
				</ul>
			</section>

			<section class="<?php nca_class( 'card_pad' ); ?>">
				<h2 class="mb-3 text-lg font-bold">Busiest hosts</h2>
				<ul class="grid gap-1.5">
					<template x-for="h in data.top_hosts" :key="h.id">
						<li class="flex items-center justify-between gap-3 rounded-xl bg-surface/80 px-3.5 py-2.5">
							<span class="min-w-0 break-words text-sm font-semibold" x-text="h.name"></span>
							<span class="<?php nca_class( 'pill' ); ?> bg-fairway-50 text-fairway-700" x-text="h.guests"></span>
						</li>
					</template>
					<li x-show="!data.top_hosts.length" class="rounded-xl bg-surface/70 p-3 text-sm text-slate-500">No hosted visits in this range.</li>
				</ul>
			</section>
		</div>
	</div>

	<?php if ( $can_export ) : ?>
	<section class="<?php nca_class( 'card_pad' ); ?>">
		<h2 class="text-lg font-bold">Download a report</h2>
		<p class="mt-1 text-sm text-slate-500">PDF files carry the club logo and the period. CSV files open in Excel and Google Sheets.</p>
		<p class="mt-3 text-[13px] font-semibold uppercase tracking-wide text-slate-500">PDF</p>
		<div class="mt-2 flex flex-wrap gap-2">
			<button type="button" class="<?php nca_class( 'soft', 'sm' ); ?>" @click="downloadPdf('visitors')"><?php nca_icon( 'file-spreadsheet', 'size-4' ); ?>Visitor report</button>
			<button type="button" class="<?php nca_class( 'soft', 'sm' ); ?>" @click="downloadPdf('tee-times')"><?php nca_icon( 'file-spreadsheet', 'size-4' ); ?>Tee times</button>
			<button type="button" class="<?php nca_class( 'soft', 'sm' ); ?>" @click="downloadPdf('guests')"><?php nca_icon( 'file-spreadsheet', 'size-4' ); ?>Guests</button>
			<button type="button" class="<?php nca_class( 'soft', 'sm' ); ?>" @click="downloadPdf('members')"><?php nca_icon( 'file-spreadsheet', 'size-4' ); ?>Members</button>
		</div>
		<p class="mt-4 text-[13px] font-semibold uppercase tracking-wide text-slate-500">CSV</p>
		<div class="mt-2 flex flex-wrap gap-2">
			<button type="button" class="<?php nca_class( 'soft', 'sm' ); ?>" @click="download('guests')"><?php nca_icon( 'download', 'size-4' ); ?>Guest visits</button>
			<button type="button" class="<?php nca_class( 'soft', 'sm' ); ?>" @click="download('suppliers')"><?php nca_icon( 'download', 'size-4' ); ?>Suppliers</button>
			<button type="button" class="<?php nca_class( 'soft', 'sm' ); ?>" @click="download('reciprocal')"><?php nca_icon( 'download', 'size-4' ); ?>Reciprocal visits</button>
			<button type="button" class="<?php nca_class( 'soft', 'sm' ); ?>" @click="download('accommodation')"><?php nca_icon( 'download', 'size-4' ); ?>Accommodation</button>
		</div>
	</section>
	<?php endif; ?>
</div>
<?php
get_template_part( 'template-parts/layout/staff-close', null, array( 'active' => 'staff-reports' ) );
get_footer();

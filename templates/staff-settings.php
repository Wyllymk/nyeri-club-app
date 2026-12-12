<?php
defined( 'ABSPATH' ) || exit;
get_header();
get_template_part( 'template-parts/layout/staff-open', null, array( 'active' => 'staff-settings', 'title' => 'Settings', 'subtitle' => 'Slot times, rules, messages and security' ) );
$field = static function () {
	?>
	<template x-for="f in fields" :key="f.key">
		<div>
			<label x-show="f.type === 'toggle'" class="flex items-center justify-between gap-4 rounded-2xl border border-slate-200 bg-surface/80 px-4 py-3.5">
				<span><span class="block text-[15px] font-semibold" x-text="f.label"></span><span class="mt-0.5 block text-[13px] text-slate-500" x-show="f.help" x-text="f.help"></span></span>
				<input type="checkbox" class="peer sr-only" x-model="values[f.key]">
				<span class="relative h-7 w-12 shrink-0 rounded-full bg-slate-300 transition peer-checked:bg-brand-500 peer-focus-visible:ring-4 peer-focus-visible:ring-brand-500/20 after:absolute after:left-1 after:top-1 after:size-5 after:rounded-full after:bg-surface after:shadow after:transition peer-checked:after:translate-x-5" aria-hidden="true"></span>
			</label>
			<div x-show="f.type !== 'toggle'">
				<label class="<?php nca_class( 'label' ); ?>" :for="'st-' + f.key"><span x-text="f.label"></span><span class="nca-req" x-show="f.type !== 'toggle'" aria-hidden="true">*</span></label>
				<div class="relative" x-show="f.type !== 'textarea'">
					<input :id="'st-' + f.key" :type="f.type === 'number' ? 'number' : (f.type === 'time' ? 'time' : (f.type === 'secret' ? 'password' : 'text'))" :placeholder="f.ph" :autocomplete="f.type === 'secret' ? 'new-password' : null" :min="f.min" :max="f.max" :inputmode="f.type === 'number' ? 'numeric' : null" class="<?php nca_class( 'input' ); ?>" :class="f.suffix ? 'pr-20' : ''" x-model="values[f.key]">
					<span x-show="f.suffix" class="pointer-events-none absolute right-4 top-1/2 -translate-y-1/2 text-sm font-medium text-slate-400" x-text="f.suffix"></span>
				</div>
				<textarea :id="'st-' + f.key" rows="3" x-show="f.type === 'textarea'" class="<?php nca_class( 'input' ); ?> !min-h-0 py-3" x-model="values[f.key]"></textarea>
				<p class="<?php nca_class( 'hint' ); ?>" x-show="f.help" x-text="f.help"></p>
				<p class="<?php nca_class( 'err' ); ?>" x-show="errors[f.key]" x-text="errors[f.key]"></p>
			</div>
		</div>
	</template>
	<?php
};
?>
<div x-data="settingsPage" class="grid gap-5 lg:grid-cols-[14rem_1fr]">
	<nav class="-mx-4 overflow-x-auto px-4 [scrollbar-width:none] lg:mx-0 lg:overflow-visible lg:px-0" aria-label="Settings sections">
		<div class="flex gap-1.5 lg:grid">
			<template x-for="t in tabs" :key="t.id">
				<button type="button" @click="setTab(t.id)" :class="tab === t.id ? 'bg-brand-500 text-white shadow-[0_8px_20px_-8px_rgba(29,143,225,0.7)]' : 'bg-surface/80 text-slate-600 border border-slate-200'" class="shrink-0 whitespace-nowrap rounded-2xl px-4 py-3 text-left text-sm font-semibold transition" x-text="t.label"></button>
			</template>
		</div>
	</nav>

	<section class="min-w-0">
		<div x-show="loading" aria-hidden="true"><?php get_template_part( 'template-parts/skeletons/rows', null, array( 'rows' => 5, 'h' => 'h-16' ) ); ?></div>
		<p x-show="error" class="rounded-2xl bg-rose-50 p-4 text-sm font-medium text-rose-700" x-text="error" role="alert"></p>

		<div x-show="!loading" x-cloak class="<?php nca_class( 'cloak' ); ?> grid gap-5">
			<div class="<?php nca_class( 'card_pad' ); ?>" x-show="tab !== 'reserved'">
				<h2 class="text-xl font-bold tracking-tight" x-text="current.label"></h2>
				<p class="mt-1 text-sm text-slate-500" x-text="current.intro"></p>
				<div class="mt-5 grid gap-4 sm:grid-cols-2 [&>*:has(textarea)]:sm:col-span-2 [&>*:has(.peer)]:sm:col-span-2">
					<?php $field(); ?>
				</div>
				<p class="mt-4 rounded-2xl bg-rose-50 p-3.5 text-sm font-medium text-rose-700" x-show="formError" x-text="formError" role="alert"></p>
				<button type="button" class="<?php nca_class( 'primary' ); ?> mt-5 w-full sm:w-auto" @click="save" :disabled="saving"><?php nca_icon( 'save' ); ?><span x-text="saving ? 'Saving' : 'Save changes'"></span></button>
			</div>

			<!-- Special days -->
			<div class="<?php nca_class( 'card_pad' ); ?>" x-show="tab === 'schedule'">
				<h3 class="text-lg font-bold">Special days and hours</h3>
				<p class="mt-1 text-sm text-slate-500">Change the interval or hours for one date, a range of dates or a weekday. A single date beats a range, a range beats a weekday.</p>
				<ul class="mt-4 grid gap-2">
					<template x-for="r in rules" :key="r.id">
						<li class="flex items-center gap-3 rounded-2xl bg-surface/80 px-4 py-3">
							<span class="min-w-0 flex-1"><span class="block text-sm font-semibold" x-text="ruleWhen(r)"></span><span class="block text-[13px] text-slate-500" x-text="ruleWhat(r)"></span></span>
							<button type="button" class="<?php nca_class( 'danger', 'sm' ); ?>" @click="removeRule(r)" aria-label="Remove rule"><?php nca_icon( 'trash-2', 'size-4' ); ?></button>
						</li>
					</template>
					<li x-show="!rules.length" class="rounded-2xl bg-surface/70 p-4 text-center text-sm text-slate-500">No special days. Every day follows the default hours above.</li>
				</ul>
				<div class="mt-5 grid gap-3 rounded-2xl border border-slate-200 bg-surface/60 p-4 sm:grid-cols-2">
					<div><label class="<?php nca_class( 'label' ); ?>" for="rl-scope">Applies to</label>
						<select id="rl-scope" class="<?php nca_class( 'input' ); ?>" x-model="rule.scope"><option value="weekday">Every weekday</option><option value="date">One date</option><option value="range">A date range</option></select></div>
					<div x-show="rule.scope === 'weekday'"><label class="<?php nca_class( 'label' ); ?>" for="rl-wd">Weekday</label>
						<select id="rl-wd" class="<?php nca_class( 'input' ); ?>" x-model="rule.weekday"><template x-for="(d, i) in weekdays" :key="i"><option :value="i" x-text="d"></option></template></select></div>
					<div x-show="rule.scope !== 'weekday'"><label class="<?php nca_class( 'label' ); ?>" for="rl-from">From date</label><input id="rl-from" type="date" class="<?php nca_class( 'input' ); ?>" x-model="rule.date_from"></div>
					<div x-show="rule.scope === 'range'"><label class="<?php nca_class( 'label' ); ?>" for="rl-to">To date</label><input id="rl-to" type="date" class="<?php nca_class( 'input' ); ?>" x-model="rule.date_to"></div>
					<label class="flex items-center justify-between gap-3 rounded-2xl border border-slate-200 bg-surface/80 px-4 py-3 sm:col-span-2"><span class="text-sm font-semibold">Course closed</span><input type="checkbox" class="size-5" x-model="rule.is_closed"></label>
					<div x-show="!rule.is_closed"><label class="<?php nca_class( 'label' ); ?>" for="rl-int">Interval</label><input id="rl-int" type="number" min="1" max="60" class="<?php nca_class( 'input' ); ?>" x-model="rule.interval_minutes" placeholder="Default"></div>
					<div x-show="!rule.is_closed" class="grid grid-cols-2 gap-3"><div><label class="<?php nca_class( 'label' ); ?>" for="rl-o">Opens</label><input id="rl-o" type="time" class="<?php nca_class( 'input' ); ?>" x-model="rule.open_time"></div><div><label class="<?php nca_class( 'label' ); ?>" for="rl-c">Closes</label><input id="rl-c" type="time" class="<?php nca_class( 'input' ); ?>" x-model="rule.close_time"></div></div>
					<div class="sm:col-span-2"><label class="<?php nca_class( 'label' ); ?>" for="rl-l">Note (optional)</label><input id="rl-l" type="text" class="<?php nca_class( 'input' ); ?>" x-model="rule.label" placeholder="Monthly medal, Christmas Day"></div>
					<p class="<?php nca_class( 'err' ); ?> sm:col-span-2" x-show="ruleError" x-text="ruleError"></p>
					<button type="button" class="<?php nca_class( 'primary' ); ?> sm:col-span-2" @click="addRule" :disabled="saving"><?php nca_icon( 'plus' ); ?>Add rule</button>
				</div>
			</div>

			<!-- SMS connection -->
			<div class="<?php nca_class( 'card_pad' ); ?> grid gap-4" x-show="tab === 'sms'">
				<div class="flex flex-wrap items-center justify-between gap-3">
					<div><h3 class="text-lg font-bold">Connection</h3>
					<p class="mt-1 text-sm" :class="sms.configured ? 'text-fairway-700' : 'text-rose-700'" x-text="sms.configured ? 'Keys saved' + (sms.from_config ? ' in wp-config.php' : '') + (sms.key_hint ? '. API key ' + sms.key_hint : '') + '.' : 'No keys yet. Paste your API key and secret above, then save.'"></p></div>
					<button type="button" class="<?php nca_class( 'soft', 'sm' ); ?>" @click="loadBalance" x-show="sms.configured"><?php nca_icon( 'refresh-cw', 'size-4' ); ?>Refresh balance</button>
				</div>
				<div x-show="sms.configured" class="flex items-center gap-3 rounded-2xl bg-brand-50 p-4">
					<span class="grid size-11 place-items-center rounded-2xl bg-surface text-brand-600"><?php nca_icon( 'wallet' ); ?></span>
					<div><div class="text-sm text-slate-500">SMS balance</div>
					<div class="text-2xl font-bold" x-show="balance" x-text="balanceText"></div>
					<div class="text-sm font-medium text-rose-600" x-show="balance === false" x-text="balanceError"></div>
					<div class="text-sm text-slate-500" x-show="balance === null">Checking with SMS Leopard</div></div>
				</div>
				<p x-show="lowBalance" class="rounded-xl border border-rose-200 bg-rose-50 p-3.5 text-sm font-semibold text-rose-700" role="alert" x-text="lowBalanceText"></p>
				<div class="flex flex-wrap items-start gap-2" x-show="sms.configured">
					<input type="tel" inputmode="tel" class="<?php nca_class( 'input' ); ?> !w-auto min-w-[12rem] flex-1" placeholder="Send a test to 0712 345 678" x-model="testPhone" aria-label="Test phone number">
					<button type="button" class="<?php nca_class( 'soft' ); ?>" @click="sendTest" :disabled="saving"><?php nca_icon( 'send' ); ?>Send test</button>
				</div>
				<p class="<?php nca_class( 'err' ); ?>" x-show="testError" x-text="testError"></p>
				<p class="text-sm text-slate-500">After a test, open SMS logs. The status there comes from SMS Leopard, not from this system.</p>
			</div>

			<div class="<?php nca_class( 'card_pad' ); ?>" x-show="tab === 'notifications'"><p class="text-sm text-slate-500">Template tags: {club} {date} {time} {when} {players} {back9} {cancel_by}. SMS goes out through SMS Leopard. Set the sender name and keys under SMS Leopard.</p></div>

			<!-- Turnstile status -->
			<div class="<?php nca_class( 'card_pad' ); ?>" x-show="tab === 'turnstile'">
				<h3 class="text-lg font-bold">Status</h3>
				<p class="mt-1 text-sm font-medium" :class="ts.active ? 'text-fairway-700' : 'text-slate-500'" x-text="ts.active ? 'Active on the sign in page.' : (ts.secret_set && values.site_key ? 'Keys saved. Switch it on and save to start.' : 'Off. Add the site key and secret key to use it.')"></p>
				<p class="mt-3 text-sm text-slate-500">Cloudflare offers test keys for trying it out. Locked out? Add define( 'NCA_TURNSTILE_OFF', true ); to wp-config.php, sign in, fix the keys, then remove the line.</p>
			</div>

			<!-- Club logo -->
			<div class="<?php nca_class( 'card_pad' ); ?>" x-show="tab === 'display'">
				<h3 class="text-lg font-bold">Club logo</h3>
				<p class="mt-1 text-sm text-slate-500">Shown on the sign in page, in the app and at the top of every email. Use a square JPG, PNG or WebP under 2 MB.</p>
				<div class="mt-4 flex flex-wrap items-center gap-4">
					<span class="grid size-24 place-items-center overflow-hidden rounded-full bg-slate-100"><img x-show="logo" :src="logo" alt="" class="size-24 object-contain" width="96" height="96"><span x-show="!logo" class="text-slate-400"><?php nca_icon( 'image', 'size-8' ); ?></span></span>
					<div class="grid gap-2">
						<label class="<?php nca_class( 'soft', 'sm' ); ?> cursor-pointer"><?php nca_icon( 'upload', 'size-4' ); ?>Upload logo<input type="file" accept="image/jpeg,image/png,image/webp" class="sr-only" @change="pickLogo"></label>
						<button type="button" class="text-left text-[13px] font-semibold text-rose-600" x-show="logo" @click="dropLogo">Remove logo</button>
					</div>
				</div>
			</div>

			<!-- Reserved slots and blocks -->
			<div x-show="tab === 'reserved'" class="grid gap-5">
				<div class="<?php nca_class( 'card_pad' ); ?>">
					<h2 class="text-xl font-bold tracking-tight">Block days and times</h2>
					<p class="mt-1 text-sm text-slate-500">Tap a date. Block the whole day for a tournament or event, or block certain times. Members see the reason.</p>
					<div class="mt-5 grid gap-6 lg:grid-cols-[1.1fr_1fr]">
						<div>
							<div class="mb-3 flex items-center justify-between">
								<button type="button" class="<?php nca_class( 'icon_btn' ); ?>" @click="calMove(-1)" aria-label="Previous month"><?php nca_icon( 'chevron-left' ); ?></button>
								<h3 class="text-lg font-bold" x-text="calTitle"></h3>
								<button type="button" class="<?php nca_class( 'icon_btn' ); ?>" @click="calMove(1)" aria-label="Next month"><?php nca_icon( 'chevron-right' ); ?></button>
							</div>
							<div class="grid grid-cols-7 gap-1.5 text-center">
								<template x-for="d in dowNames" :key="d"><div class="pb-1 text-xs font-bold uppercase tracking-wider text-slate-400" x-text="d"></div></template>
								<template x-for="(c, n) in calCells" :key="n"><button type="button" :disabled="!c.iso" @click="pickDay(c)" :class="cellClass(c)" :aria-label="c.iso" class="aspect-square min-h-10 rounded-xl text-sm font-semibold transition active:scale-95" x-text="c.day"></button></template>
							</div>
							<div class="mt-3 flex flex-wrap gap-x-4 gap-y-1 text-xs font-medium text-slate-500"><span class="flex items-center gap-1.5"><span class="size-3 rounded bg-rose-200"></span>Day blocked</span><span class="flex items-center gap-1.5"><span class="size-3 rounded bg-amber-200"></span>Times blocked</span><span class="flex items-center gap-1.5"><span class="size-3 rounded bg-brand-500"></span>Selected</span></div>
						</div>

						<div class="rounded-2xl border border-slate-200 bg-surface/60 p-4">
							<p class="text-sm text-slate-500" x-show="!sel">Pick a date on the calendar.</p>
							<div x-show="sel" x-cloak class="<?php nca_class( 'cloak' ); ?> grid gap-4">
								<h3 class="text-lg font-bold" x-text="selTitle"></h3>
								<ul class="grid gap-2" x-show="selClosures.length || selBlocks.length">
									<template x-for="r in selClosures" :key="'c' + r.id"><li class="flex items-center gap-3 rounded-xl bg-rose-50 px-3.5 py-2.5"><span class="min-w-0 flex-1 text-sm font-semibold text-rose-700" x-text="'Whole day blocked' + (r.label ? ': ' + r.label : '')"></span><button type="button" class="<?php nca_class( 'danger', 'sm' ); ?>" @click="removeRule(r)">Reopen</button></li></template>
									<template x-for="b in selBlocks" :key="'b' + b.id"><li class="flex items-center gap-3 rounded-xl bg-amber-50 px-3.5 py-2.5"><span class="min-w-0 flex-1 text-sm font-semibold text-amber-800" x-text="hhmm(b.start_time) + ' to ' + hhmm(b.end_time) + ': ' + b.reason"></span><button type="button" class="<?php nca_class( 'danger', 'sm' ); ?>" @click="removeBlock(b)">Remove</button></li></template>
								</ul>
								<div class="grid grid-cols-2 gap-1 rounded-2xl bg-slate-100/90 p-1" role="tablist">
									<button type="button" role="tab" :aria-selected="calMode === 'day'" @click="calMode = 'day'" :class="calMode === 'day' ? 'bg-surface text-ink shadow-sm' : 'text-slate-500'" class="min-h-10 rounded-xl text-sm font-semibold">Whole day</button>
									<button type="button" role="tab" :aria-selected="calMode === 'times'" @click="calMode = 'times'" :class="calMode === 'times' ? 'bg-surface text-ink shadow-sm' : 'text-slate-500'" class="min-h-10 rounded-xl text-sm font-semibold">Certain times</button>
								</div>
								<div x-show="calMode === 'day'"><label class="<?php nca_class( 'label' ); ?>" for="cal-until">Until (optional, for several days)</label><input id="cal-until" type="date" class="<?php nca_class( 'input' ); ?>" :min="sel" x-model="until"></div>
								<div x-show="calMode === 'times'" class="grid gap-3"><div><label class="<?php nca_class( 'label' ); ?>" for="cal-from">From</label><input id="cal-from" type="time" class="<?php nca_class( 'input' ); ?>" x-model="cStart"></div><div><label class="<?php nca_class( 'label' ); ?>" for="cal-to">Until</label><input id="cal-to" type="time" class="<?php nca_class( 'input' ); ?>" x-model="cEnd"></div></div>
								<div><label class="<?php nca_class( 'label' ); ?>" for="cal-why">Reason</label><input id="cal-why" type="text" class="<?php nca_class( 'input' ); ?>" x-model="cLabel" :placeholder="calMode === 'day' ? 'Club tournament' : 'Course maintenance'"></div>
								<p class="<?php nca_class( 'err' ); ?>" x-show="calError" x-text="calError"></p>
								<p class="rounded-2xl bg-amber-50 p-3.5 text-sm font-medium text-amber-800" x-show="calNote" x-text="calNote"></p>
								<button type="button" class="<?php nca_class( 'primary' ); ?>" @click="calMode === 'day' ? blockDay() : blockTimes()" :disabled="saving"><?php nca_icon( 'calendar-x' ); ?><span x-text="calMode === 'day' ? 'Block the day' : 'Block these times'"></span></button>
							</div>
						</div>
					</div>
				</div>

				<div class="<?php nca_class( 'card_pad' ); ?>">
					<h2 class="text-xl font-bold tracking-tight">Reserved slots</h2>
					<p class="mt-1 text-sm text-slate-500">Hold a time window for staff or named members. Everyone else sees the label and a lock.</p>
					<ul class="mt-4 grid gap-2">
						<template x-for="r in reserved" :key="r.id">
							<li class="flex items-center gap-3 rounded-2xl bg-surface/80 px-4 py-3">
								<span class="min-w-0 flex-1"><span class="block text-sm font-semibold" x-text="resName(r) + ' · ' + resWhen(r)"></span><span class="block text-[13px] text-slate-500" x-text="who(r)"></span></span>
								<button type="button" class="<?php nca_class( 'danger', 'sm' ); ?>" @click="removeReserved(r)" aria-label="Remove"><?php nca_icon( 'trash-2', 'size-4' ); ?></button>
							</li>
						</template>
						<li x-show="!reserved.length" class="rounded-2xl bg-surface/70 p-4 text-center text-sm text-slate-500">Nothing reserved.</li>
					</ul>
					<div class="mt-5 grid gap-3 rounded-2xl border border-slate-200 bg-surface/60 p-4 sm:grid-cols-2">
						<div class="sm:col-span-2"><label class="<?php nca_class( 'label' ); ?>" for="rv-label">Reserved for (optional)</label><input id="rv-label" type="text" class="<?php nca_class( 'input' ); ?>" x-model="res.label" placeholder="Ladies, Juniors, Sponsors"></div>
						<div><label class="<?php nca_class( 'label' ); ?>" for="rv-scope">Repeats</label><select id="rv-scope" class="<?php nca_class( 'input' ); ?>" x-model="res.scope"><option value="weekday">Every weekday</option><option value="date">One date</option><option value="range">A date range</option></select></div>
						<div x-show="res.scope === 'weekday'"><label class="<?php nca_class( 'label' ); ?>" for="rv-wd">Weekday</label><select id="rv-wd" class="<?php nca_class( 'input' ); ?>" x-model="res.weekday"><template x-for="(d, i) in weekdays" :key="i"><option :value="i" x-text="d"></option></template></select></div>
						<div x-show="res.scope !== 'weekday'"><label class="<?php nca_class( 'label' ); ?>" for="rv-from">From date</label><input id="rv-from" type="date" class="<?php nca_class( 'input' ); ?>" x-model="res.date_from"></div>
						<div x-show="res.scope === 'range'"><label class="<?php nca_class( 'label' ); ?>" for="rv-to">To date</label><input id="rv-to" type="date" class="<?php nca_class( 'input' ); ?>" x-model="res.date_to"></div>
						<div><label class="<?php nca_class( 'label' ); ?>" for="rv-s">From</label><input id="rv-s" type="time" class="<?php nca_class( 'input' ); ?>" x-model="res.start_time"></div>
						<div><label class="<?php nca_class( 'label' ); ?>" for="rv-e">Until</label><input id="rv-e" type="time" class="<?php nca_class( 'input' ); ?>" x-model="res.end_time"></div>
						<div class="sm:col-span-2"><label class="<?php nca_class( 'label' ); ?>" for="rv-acc">Who can book it</label><select id="rv-acc" class="<?php nca_class( 'input' ); ?>" x-model="res.access"><option value="staff">Staff only</option><option value="members">Named members</option></select></div>
						<div class="relative sm:col-span-2" x-show="res.access === 'members'">
							<div class="mb-2 flex flex-wrap gap-1.5"><template x-for="a in res.allowed" :key="a.id"><span class="inline-flex items-center gap-1 rounded-full bg-brand-50 px-3 py-1 text-[13px] font-semibold text-brand-700"><span x-text="a.name"></span><button type="button" @click="dropAllowed(a.id)" aria-label="Remove"><?php nca_icon( 'x', 'size-3.5' ); ?></button></span></template></div>
							<input type="search" autocomplete="off" class="<?php nca_class( 'input' ); ?>" placeholder="Search members to allow" x-model="mq" @input.debounce.250ms="searchMembers">
							<ul x-show="mresults.length" class="absolute inset-x-0 z-10 mt-1.5 max-h-52 overflow-y-auto rounded-2xl border border-slate-200 bg-surface p-1.5 shadow-xl"><template x-for="m in mresults" :key="m.id"><li><button type="button" class="flex w-full items-center justify-between rounded-xl px-3 py-2.5 text-left hover:bg-brand-50" @click="addAllowed(m)"><span class="font-semibold" x-text="m.name"></span><span class="text-xs text-slate-500" x-text="m.member_no"></span></button></li></template></ul>
						</div>
						<p class="<?php nca_class( 'err' ); ?> sm:col-span-2" x-show="resError" x-text="resError"></p>
						<button type="button" class="<?php nca_class( 'primary' ); ?> sm:col-span-2" @click="addReserved" :disabled="saving"><?php nca_icon( 'plus' ); ?>Reserve</button>
					</div>
				</div>

			</div>
		</div>
	</section>
</div>
<?php
get_template_part( 'template-parts/layout/staff-close', null, array( 'active' => 'staff-settings' ) );
get_footer();

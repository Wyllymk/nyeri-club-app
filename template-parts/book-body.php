<?php defined( 'ABSPATH' ) || exit; ?>
<div class="grid gap-6 lg:grid-cols-[1fr_22rem]">
		<section class="min-w-0">
			<div class="mb-4 grid grid-cols-2 gap-1 rounded-2xl bg-slate-100/90 p-1 lg:hidden" role="tablist">
				<button type="button" role="tab" :aria-selected="tab === 'sheet'" @click="tab = 'sheet'" :class="tab === 'sheet' ? 'bg-surface shadow-sm text-ink' : 'text-slate-500'" class="min-h-11 rounded-xl text-sm font-semibold transition">Tee sheet</button>
				<button type="button" role="tab" :aria-selected="tab === 'mine'" @click="tab = 'mine'" :class="tab === 'mine' ? 'bg-surface shadow-sm text-ink' : 'text-slate-500'" class="min-h-11 rounded-xl text-sm font-semibold transition">My bookings<span x-show="mine.length" class="ml-1.5 rounded-full bg-brand-500 px-2 py-0.5 text-xs text-white" x-text="mine.length"></span></button>
			</div>

			<div :class="tab === 'sheet' ? 'block' : 'hidden lg:block'">
				<div x-show="moving" x-cloak class="<?php nca_class( 'cloak' ); ?> mb-4 flex items-center justify-between gap-3 rounded-2xl border border-brand-200 bg-brand-50 p-3.5">
					<p class="text-sm font-semibold text-brand-700">Pick a new slot for your <span x-text="movingLabel"></span> booking.</p>
					<button type="button" class="<?php nca_class( 'soft', 'sm' ); ?>" @click="stopMove">Cancel</button>
				</div>

				<div class="overflow-x-auto pb-1 [scrollbar-width:none]" role="tablist" aria-label="Pick a day">
					<div class="flex gap-2">
						<template x-for="d in days" :key="d.iso">
							<button type="button" role="tab" :aria-selected="d.iso === date" @click="setDate(d.iso)" :class="d.iso === date ? 'nca-strong shadow-[0_8px_20px_-8px_rgba(15,107,74,0.55)]' : 'bg-surface/80 text-ink border border-slate-200'" class="flex min-w-[4.25rem] flex-col items-center rounded-2xl px-3 py-2.5 transition active:scale-95">
								<span class="text-xs font-semibold opacity-80" x-text="d.dow"></span>
								<span class="text-xl font-bold leading-tight" x-text="d.day"></span>
								<span class="text-[11px] font-medium opacity-80" x-text="d.today ? 'Today' : d.mon"></span>
							</button>
						</template>
					</div>
				</div>

				<div class="mt-5 flex items-end justify-between gap-3">
					<div>
						<h2 class="text-xl font-bold tracking-tight" x-text="dateTitle"></h2>
						<p class="text-sm text-slate-500" x-show="sheet && !sheet.closed" x-text="summary"></p>
					</div>
					<button type="button" class="<?php nca_class( 'icon_btn' ); ?>" @click="refresh" aria-label="Refresh"><?php nca_icon( 'refresh-cw', 'size-5' ); ?></button>
				</div>

				<div x-show="loading" class="mt-4 grid gap-2.5" aria-hidden="true">
					<?php nca_skel( 'h-4 w-16' ); for ( $i = 0; $i < 6; $i++ ) { nca_skel( 'h-[4.5rem]' ); } ?>
				</div>

				<p x-show="error" class="mt-4 rounded-2xl bg-rose-50 p-4 text-sm font-medium text-rose-700" x-text="error" role="alert"></p>

				<div x-show="closedDay" x-cloak class="<?php nca_class( 'card_pad', 'cloak' ); ?> mt-4 text-center">
					<span class="mx-auto grid size-14 place-items-center rounded-full bg-amber-50 text-amber-600"><?php nca_icon( 'flag', 'size-7' ); ?></span>
					<h3 class="mt-3 text-lg font-bold">The course is closed</h3>
					<p class="mt-1 text-slate-600" x-text="sheet ? sheet.closed_label : ''"></p>
				</div>

				<div x-show="!loading && !closedDay" x-cloak :class="stale ? 'opacity-60 transition-opacity' : 'transition-opacity'" class="<?php nca_class( 'cloak' ); ?> mt-3 grid gap-5">
					<template x-for="g in groups" :key="g.key">
						<div class="min-w-0">
							<h3 class="sticky top-[calc(env(safe-area-inset-top)+4.25rem)] z-10 mb-2 w-fit rounded-full bg-mist/90 px-3 py-1 text-xs font-bold uppercase tracking-wider text-slate-500 backdrop-blur" x-text="g.label"></h3>
							<ul class="grid min-w-0 grid-cols-1 gap-2.5">
								<template x-for="s in g.slots" :key="s.time">
									<li>
										<button type="button" @click="pick(s)" :disabled="!s.can_book || s.mine" :class="rowClass(s)" class="<?php nca_class( 'glass' ); ?> nca-slot flex w-full min-w-0 items-center gap-4 rounded-2xl p-3.5 text-left transition enabled:active:scale-[0.99] disabled:cursor-default">
											<span class="nca-slot-time w-[4.5rem] shrink-0 text-center">
												<span class="block text-2xl font-bold leading-none tracking-tight" x-text="clock(s.time).t"></span>
												<span class="mt-1 block text-[11px] font-semibold uppercase text-slate-500" x-text="clock(s.time).p"></span>
											</span>
											<span class="min-w-0 flex-1">
												<span class="flex items-center gap-1.5" aria-hidden="true">
													<template x-for="(on, i) in dots(s)" :key="i"><span :class="on ? 'bg-brand-500' : 'bg-slate-200'" class="size-3 rounded-full"></span></template>
												</span>
												<span class="mt-1.5 block break-words text-sm font-semibold" :class="s.mine ? 'text-fairway-700' : 'text-slate-600'" x-text="label(s)"></span>
											</span>
											<span x-text="actionText(s)" :class="actionClass(s)" class="nca-slot-act shrink-0 rounded-xl px-4 py-2.5 text-sm font-bold"></span>
										</button>
									</li>
								</template>
							</ul>
						</div>
					</template>
					<p x-show="noMore" x-cloak class="<?php nca_class( 'card_pad', 'cloak' ); ?> text-center text-slate-600">No more tee times on this day. Pick another day.</p>
					<p x-show="!groups.length && !noMore" x-cloak class="<?php nca_class( 'card_pad', 'cloak' ); ?> text-center text-slate-600">No slots on this day.</p>
				</div>
			</div>
		</section>

		<aside :class="tab === 'mine' ? 'block' : 'hidden lg:block'" class="min-w-0">
			<div class="lg:sticky lg:top-24">
				<h2 class="mb-3 text-xl font-bold tracking-tight">My bookings</h2>
				<div x-show="mineLoading" class="grid gap-2.5"><?php nca_skel( 'h-24' ); nca_skel( 'h-24' ); ?></div>
				<div x-show="!mineLoading" x-cloak class="<?php nca_class( 'cloak' ); ?> grid gap-2.5">
					<template x-for="b in mine" :key="b.id">
						<div class="<?php nca_class( 'card' ); ?> p-4">
							<div class="flex items-start justify-between gap-3">
								<div>
									<div class="text-lg font-bold leading-tight" x-text="clock(b.time).t + ' ' + clock(b.time).p"></div>
									<div class="text-sm text-slate-600" x-text="longDay(b.date)"></div>
								</div>
								<span class="<?php nca_class( 'pill' ); ?>" :class="b.nine === 'back' ? 'bg-fairway-50 text-fairway-700' : 'bg-brand-50 text-brand-700'" x-text="b.nine === 'back' ? 'Back 9' : 'Front 9'"></span>
							</div>
							<p class="mt-1.5 text-sm text-slate-500" x-show="b.others > 0" x-text="'With ' + b.others + (b.others === 1 ? ' other player' : ' other players')"></p>
							<div class="mt-3 flex gap-2" x-show="!b.linked">
								<button type="button" class="<?php nca_class( 'soft', 'sm' ); ?> flex-1" @click="startMove(b)" :disabled="!b.can_move" x-show="b.can_move">Move</button>
								<button type="button" class="<?php nca_class( 'danger', 'sm' ); ?> flex-1" @click="askCancel(b)" :disabled="!b.can_cancel">Cancel</button>
							</div>
							<p class="mt-2 text-xs text-slate-500" x-show="!b.can_cancel && !b.linked">Changes closed. Call the club to alter this booking.</p>
							<p class="mt-2 text-xs text-slate-500" x-show="b.linked">Follows your front 9 booking.</p>
						</div>
					</template>
					<div x-show="!mine.length" class="<?php nca_class( 'card_pad' ); ?> text-center">
						<span class="mx-auto grid size-12 place-items-center rounded-full bg-brand-50 text-brand-600"><?php nca_icon( 'flag', 'size-6' ); ?></span>
						<p class="mt-3 font-semibold">No upcoming bookings</p>
						<p class="mt-1 text-sm text-slate-500">Pick a slot on the tee sheet.</p>
					</div>
				</div>
			</div>
		</aside>
</div>

	<!-- Booking sheet -->
	<div x-show="picked" x-cloak class="<?php nca_class( 'backdrop', 'cloak' ); ?>" @click.self="closePick" @keydown.escape.window="closePick">
		<div class="<?php nca_class( 'sheet' ); ?>" role="dialog" x-trap.noscroll.inert="picked" aria-modal="true" aria-label="Book a slot">
			<div class="mb-4 flex items-start justify-between gap-3">
				<div>
					<p class="text-sm font-semibold text-slate-500" x-text="longDay(date)"></p>
					<h2 class="text-3xl font-bold tracking-tight" x-text="pickedClock"></h2>
				</div>
				<button type="button" class="<?php nca_class( 'icon_btn' ); ?>" @click="closePick" aria-label="Close"><?php nca_icon( 'x' ); ?></button>
			</div>

			<div class="grid gap-4">
				<div>
					<div class="<?php nca_class( 'label' ); ?>">Players <span class="font-normal text-slate-400" x-text="'(' + players.length + ' of ' + room + ')'"></span></div>
					<ul class="grid gap-2">
						<template x-for="p in players" :key="p.id">
							<li class="flex items-center gap-3 rounded-2xl border border-slate-200 bg-surface/80 px-3.5 py-2.5">
								<span class="grid size-9 place-items-center rounded-full bg-brand-100 text-sm font-bold text-brand-700" x-text="p.name.charAt(0)"></span>
								<span class="min-w-0 flex-1 break-words text-[15px] font-semibold leading-snug" x-text="p.name + (p.self ? ' (you)' : '')"></span>
								<button type="button" x-show="!p.self" class="grid size-9 place-items-center rounded-xl text-slate-500 hover:bg-slate-100" @click="removePlayer(p.id)" aria-label="Remove player"><?php nca_icon( 'x', 'size-4' ); ?></button>
							</li>
						</template>
					</ul>
				</div>

				<div x-show="players.length < room" class="relative">
					<label class="<?php nca_class( 'label' ); ?>" for="bk-partner">Add a playing partner</label>
					<div class="relative">
						<span class="pointer-events-none absolute left-4 top-1/2 -translate-y-1/2 text-slate-400"><?php nca_icon( 'search', 'size-4' ); ?></span>
						<input id="bk-partner" type="search" autocomplete="off" class="<?php nca_class( 'input' ); ?> pl-11" placeholder="Search by name or number" x-model="q" @input.debounce.250ms="searchPartners">
					</div>
					<ul x-show="results.length" x-cloak class="<?php nca_class( 'cloak' ); ?> absolute inset-x-0 z-10 mt-1.5 max-h-56 overflow-y-auto rounded-2xl border border-slate-200 bg-surface p-1.5 shadow-xl">
						<template x-for="r in results" :key="r.id">
							<li><button type="button" class="flex w-full items-center justify-between gap-3 rounded-xl px-3 py-2.5 text-left hover:bg-brand-50" @click="addPartner(r)"><span class="font-semibold" x-text="r.name"></span><span class="text-xs text-slate-500" x-text="r.member_no"></span></button></li>
						</template>
					</ul>
				</div>

				<div x-show="sheet && sheet.back9" class="rounded-2xl bg-fairway-50 p-3.5">
					<div class="flex items-center justify-between gap-3">
						<div>
							<p class="text-sm font-bold text-fairway-700" x-text="backNote"></p>
							<p class="text-xs text-fairway-700/80">Booked for the same players.</p>
						</div>
						<label class="flex items-center gap-2 text-sm font-semibold text-fairway-700"><input type="checkbox" class="size-5 accent-fairway-600" x-model="skipBack">Skip</label>
					</div>
				</div>

				<div x-show="conflict" x-cloak class="<?php nca_class( 'cloak' ); ?> rounded-2xl border border-amber-200 bg-amber-50 p-3.5">
					<p class="text-sm font-semibold text-amber-800" x-text="conflict ? conflict.message : ''"></p>
					<div class="mt-2.5 flex flex-wrap gap-2" x-show="conflict && conflict.suggestions.length">
						<template x-for="t in (conflict ? conflict.suggestions : [])" :key="t">
							<button type="button" class="<?php nca_class( 'soft', 'sm' ); ?>" @click="useBackTime(t)" x-text="'Back 9 at ' + clock(t).t + ' ' + clock(t).p"></button>
						</template>
						<button type="button" class="<?php nca_class( 'soft', 'sm' ); ?>" @click="skipBackAndSave">Book without back 9</button>
					</div>
				</div>

				<p class="rounded-2xl bg-rose-50 p-3.5 text-sm font-medium text-rose-700" x-show="formError" x-text="formError" role="alert"></p>

				<button type="button" class="<?php nca_class( 'primary' ); ?> w-full" @click="save" :disabled="saving"><?php nca_icon( 'check' ); ?><span x-text="saving ? 'Booking' : (moving ? 'Move booking here' : 'Confirm booking')"></span></button>
			</div>
		</div>
	</div>

	<!-- Cancel confirm -->
	<div x-show="cancelling" x-cloak class="<?php nca_class( 'backdrop', 'cloak' ); ?>" @click.self="cancelling = null" @keydown.escape.window="cancelling = null">
		<div class="<?php nca_class( 'sheet' ); ?>" role="alertdialog" x-trap.noscroll.inert="cancelling" aria-modal="true">
			<h2 class="text-xl font-bold">Cancel this booking?</h2>
			<p class="mt-2 text-slate-600" x-text="cancelText"></p>
			<div class="mt-5 grid grid-cols-2 gap-2.5">
				<button type="button" class="<?php nca_class( 'soft' ); ?>" @click="cancelling = null">Keep it</button>
				<button type="button" class="<?php nca_class( 'danger' ); ?>" @click="doCancel" :disabled="saving">Cancel booking</button>
			</div>
		</div>
	</div>

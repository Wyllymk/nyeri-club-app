<?php defined( 'ABSPATH' ) || exit; ?>
<div x-data="teeSheet" class="grid gap-4">
	<div class="hidden print:block"><h1 class="text-2xl font-bold" x-text="'Tee sheet: ' + dateTitle"></h1><p class="text-sm text-slate-600"><?php echo esc_html( NCA\Core\Settings::get( 'display.club_name', 'Nyeri Club' ) ); ?></p></div>
	<div class="<?php nca_class( 'card' ); ?> flex flex-wrap items-center gap-2 p-2.5 print:hidden">
		<div class="nca-stepper">
			<button type="button" @click="shift(-1)" aria-label="Previous day"><?php nca_icon( 'chevron-left' ); ?></button>
			<label class="relative">
				<span class="sr-only">Pick a date</span>
				<input type="date" class="w-[8.5rem] cursor-pointer rounded-full bg-transparent px-1 py-1 text-center text-sm font-bold text-ink outline-none focus-visible:ring-2 focus-visible:ring-brand-400 sm:w-[9.5rem]" :value="date" @change="setDate($event.target.value)">
			</label>
			<button type="button" @click="shift(1)" aria-label="Next day"><?php nca_icon( 'chevron-right' ); ?></button>
		</div>
		<button type="button" class="<?php nca_class( 'soft', 'sm' ); ?>" @click="setDate(today)" x-show="date !== today">Today</button>
		<button type="button" class="<?php nca_class( 'icon_btn' ); ?>" @click="refresh" :disabled="loading" aria-label="Refresh">
			<span :class="loading ? 'animate-spin' : ''"><?php nca_icon( 'refresh-cw' ); ?></span>
		</button>
		<button type="button" class="<?php nca_class( 'soft', 'sm' ); ?>" @click="printSheet"><?php nca_icon( 'file-spreadsheet', 'size-4' ); ?>Print</button>
		<button type="button" class="<?php nca_class( 'soft', 'sm' ); ?>" @click="exportCsv"><?php nca_icon( 'download', 'size-4' ); ?>CSV</button>
		<button type="button" class="<?php nca_class( 'soft', 'sm' ); ?>" @click="makePdf"><?php nca_icon( 'file-spreadsheet', 'size-4' ); ?>PDF</button>
	</div>

	<div class="flex flex-wrap items-center justify-between gap-2">
		<h2 class="text-xl font-bold tracking-tight" x-text="dateTitle"></h2>
		<p class="text-sm font-medium text-slate-500" x-show="sheet && !sheet.closed" x-text="summary"></p>
	</div>

	<div x-show="loading" class="grid gap-2.5" aria-hidden="true"><?php for ( $i = 0; $i < 7; $i++ ) { nca_skel( 'h-[4.75rem]' ); } ?></div>
	<p x-show="error" class="rounded-2xl bg-rose-50 p-4 text-sm font-medium text-rose-700" x-text="error" role="alert"></p>
	<div x-show="closedDay" x-cloak class="<?php nca_class( 'card_pad', 'cloak' ); ?> text-center"><h3 class="text-lg font-bold">Closed</h3><p class="mt-1 text-slate-600" x-text="sheet ? sheet.closed_label : ''"></p></div>

	<ul x-show="!loading && !closedDay" x-cloak :class="stale ? 'opacity-60' : ''" class="<?php nca_class( 'cloak' ); ?> grid gap-2.5 transition-opacity">
		<template x-for="s in slots" :key="s.time">
			<li :class="s.flights.length ? '' : 'print:hidden'">
				<button type="button" @click="openSlot(s)" :class="rowTone(s)" class="<?php nca_class( 'glass' ); ?> flex w-full items-start gap-4 rounded-3xl p-3.5 text-left transition active:scale-[0.995] print:break-inside-avoid print:rounded-none print:border-slate-300 print:bg-white print:shadow-none print:backdrop-blur-none">
					<span class="w-[4.5rem] shrink-0 pt-0.5 text-center">
						<span class="block text-2xl font-bold leading-none tracking-tight" x-text="clock(s.time).t"></span>
						<span class="mt-1 block text-[11px] font-semibold uppercase text-slate-500" x-text="clock(s.time).p"></span>
					</span>
					<span class="min-w-0 flex-1">
						<span class="flex flex-wrap items-center gap-1.5">
							<template x-for="(on, i) in dots(s)" :key="i"><span :class="on ? 'bg-brand-500' : 'bg-slate-200'" class="size-2.5 rounded-full"></span></template>
							<span class="ml-1 text-xs font-semibold text-slate-500" x-text="s.taken + ' of ' + sheet.capacity"></span>
							<span x-show="s.started" class="<?php nca_class( 'pill' ); ?> bg-fairway-50 text-fairway-700">Started</span>
							<span x-show="s.block" class="<?php nca_class( 'pill' ); ?> bg-amber-50 text-amber-700" x-text="s.block ? 'Blocked: ' + s.block.reason : ''"></span>
							<span x-show="s.reserved" class="<?php nca_class( 'pill' ); ?> bg-violet-50 text-violet-700" x-text="s.reserved ? (s.reserved.label ? 'Reserved: ' + s.reserved.label : 'Reserved') : ''"></span>
						</span>
						<span class="mt-2 grid gap-1.5">
							<template x-for="f in s.flights" :key="f.id">
								<span class="flex flex-wrap items-center gap-1.5">
									<span x-show="f.nine === 'back'" class="<?php nca_class( 'pill' ); ?> bg-fairway-50 text-fairway-700">Back 9</span>
									<template x-for="p in f.players" :key="p.type + p.id">
										<span class="inline-flex items-center gap-1 rounded-full bg-surface/90 px-2.5 py-1 text-[13px] font-semibold ring-1 ring-slate-200">
											<span x-text="p.name"></span>
											<span x-show="p.type === 'reciprocal'" class="rounded-full bg-brand-500 px-1.5 text-[10px] font-bold text-white">R</span>
										</span>
									</template>
									<span x-show="f.note" class="w-full text-[13px] italic text-slate-500" x-text="'Note: ' + f.note"></span>
								</span>
							</template>
						</span>
					</span>
					<span class="grid size-10 shrink-0 place-items-center rounded-2xl bg-brand-50 text-brand-600 print:hidden"><?php nca_icon( 'ellipsis' ); ?></span>
				</button>
			</li>
		</template>
	</ul>

	<!-- Slot drawer -->
	<div x-show="slot" x-cloak class="<?php nca_class( 'backdrop', 'cloak' ); ?> print:hidden" @click.self="closeSlot" @keydown.escape.window="closeSlot">
		<div class="<?php nca_class( 'sheet_wide' ); ?>" role="dialog" x-trap.noscroll.inert="slot" aria-modal="true" aria-label="Slot">
			<div class="mb-4 flex items-start justify-between gap-3">
				<div>
					<p class="text-sm font-semibold text-slate-500" x-text="longDay(date)"></p>
					<h2 class="text-3xl font-bold tracking-tight" x-text="slotClock"></h2>
				</div>
				<button type="button" class="<?php nca_class( 'icon_btn' ); ?>" @click="closeSlot" aria-label="Close"><?php nca_icon( 'x' ); ?></button>
			</div>

			<!-- Overview -->
			<div x-show="mode === 'overview'" class="grid gap-4">
				<template x-for="f in (slot ? slot.flights : [])" :key="f.id">
					<div class="rounded-2xl border border-slate-200 bg-surface/80 p-3.5">
						<div class="flex items-center justify-between gap-2">
							<span class="<?php nca_class( 'pill' ); ?>" :class="f.nine === 'back' ? 'bg-fairway-50 text-fairway-700' : 'bg-brand-50 text-brand-700'" x-text="(f.nine === 'back' ? 'Back 9' : 'Front 9') + ' flight'"></span>
							<span x-show="f.closed" class="<?php nca_class( 'pill' ); ?> bg-slate-100 text-slate-600">Closed flight</span>
						</div>
						<ul class="mt-2.5 grid gap-1.5">
							<template x-for="p in f.players" :key="p.type + p.id">
								<li class="flex items-center gap-2 text-[15px] font-semibold"><span x-text="p.name"></span><span x-show="p.type === 'reciprocal'" class="rounded-full bg-brand-500 px-2 py-0.5 text-[10px] font-bold text-white" x-text="'Visitor, ' + p.detail"></span></li>
							</template>
						</ul>
						<p x-show="f.note" class="mt-2.5 rounded-xl bg-amber-50 px-3 py-2 text-[13px] font-medium text-amber-800" x-text="'Note: ' + f.note"></p>
						<div class="mt-3 flex flex-wrap gap-2" x-show="sheet && sheet.can_manage">
							<button type="button" class="<?php nca_class( 'soft', 'sm' ); ?>" @click="startEdit(f)"><?php nca_icon( 'pencil', 'size-4' ); ?>Players and note</button>
							<button type="button" class="<?php nca_class( 'soft', 'sm' ); ?>" @click="startMove(f)" x-show="!f.linked"><?php nca_icon( 'calendar-days', 'size-4' ); ?>Move</button>
							<button type="button" class="<?php nca_class( 'danger', 'sm' ); ?>" @click="askCancel(f)"><?php nca_icon( 'trash-2', 'size-4' ); ?>Cancel</button>
						</div>
					</div>
				</template>

				<p x-show="slot && slot.block" class="rounded-2xl bg-amber-50 p-3.5 text-sm font-semibold text-amber-800" x-text="slot && slot.block ? 'Blocked: ' + slot.block.reason : ''"></p>
				<p x-show="slot && slot.reserved" class="rounded-2xl bg-violet-50 p-3.5 text-sm font-semibold text-violet-800" x-text="slot && slot.reserved ? 'Reserved for ' + slot.reserved.label : ''"></p>

				<div class="grid gap-2 sm:grid-cols-2" x-show="sheet && sheet.can_manage">
					<button type="button" class="<?php nca_class( 'primary' ); ?>" @click="startBook" x-show="slot && slot.free > 0 && !slot.block"><?php nca_icon( 'plus' ); ?>Add players</button>
					<button type="button" class="<?php nca_class( 'soft' ); ?>" @click="prep('block')" x-show="!(slot && slot.block)"><?php nca_icon( 'ban' ); ?>Block slot</button>
					<button type="button" class="<?php nca_class( 'danger' ); ?>" @click="unblock" x-show="slot && slot.block"><?php nca_icon( 'x' ); ?>Remove block</button>
					<button type="button" class="<?php nca_class( 'soft' ); ?>" @click="prep('reserve')" x-show="!(slot && slot.reserved)"><?php nca_icon( 'ticket' ); ?>Reserve slot</button>
					<button type="button" class="<?php nca_class( 'danger' ); ?>" @click="unreserve" x-show="slot && slot.reserved"><?php nca_icon( 'x' ); ?>Remove reservation</button>
				</div>
				<p class="rounded-2xl bg-slate-100/80 p-3.5 text-sm font-medium text-slate-600" x-show="sheet && !sheet.can_manage">You can view this tee sheet. Only golf staff can change bookings, blocks or reservations.</p>
			</div>

			<!-- Add or edit players -->
			<div x-show="mode === 'book' || mode === 'edit'" x-cloak class="<?php nca_class( 'cloak' ); ?> grid gap-4">
				<div x-show="mode === 'book'" class="grid gap-2">
					<span class="<?php nca_class( 'label' ); ?>">How many places?</span>
					<div class="grid grid-cols-2 gap-1 rounded-xl bg-slate-100/90 p-1" role="group" aria-label="Places to reserve">
						<button type="button" @click="wholeFlight = false" :aria-pressed="wholeFlight ? 'false' : 'true'" :class="wholeFlight === false ? 'bg-surface text-ink shadow-sm' : 'text-slate-500'" class="min-h-10 rounded-lg text-sm font-semibold">Only these players</button>
						<button type="button" @click="wholeFlight = true" :aria-pressed="wholeFlight ? 'true' : 'false'" :class="wholeFlight ? 'bg-surface text-ink shadow-sm' : 'text-slate-500'" class="min-h-10 rounded-lg text-sm font-semibold">The whole flight</button>
					</div>
					<p class="text-[13px] text-slate-500" x-text="wholeFlight ? 'The flight closes once it is full. Add ' + (room - players.length) + ' more player' + (room - players.length === 1 ? '' : 's') + '.' : 'Book one place or a few. The flight stays open for others to join.'"></p>
				</div>
				<div>
					<div class="<?php nca_class( 'label' ); ?>"><span x-text="mode === 'edit' ? 'Players in this flight' : 'Players in this booking'"></span> <span class="font-normal text-slate-400" x-text="'(' + players.length + ' of ' + room + ')'"></span></div>
					<ul class="grid gap-2">
						<template x-for="p in players" :key="p.type + p.id">
							<li class="flex items-center gap-3 rounded-2xl border border-slate-200 bg-surface/80 px-3.5 py-2.5">
								<span class="grid size-9 place-items-center rounded-full bg-brand-100 text-sm font-bold text-brand-700" x-text="p.name.charAt(0)"></span>
								<span class="min-w-0 flex-1"><span class="block break-words text-[15px] font-semibold leading-snug" x-text="p.name"></span><span class="block break-words text-xs leading-snug text-slate-500" x-text="p.type === 'reciprocal' ? 'Reciprocal, ' + p.detail : p.member_no"></span></span>
								<label x-show="p.type === 'reciprocal'" class="flex items-center gap-1.5 text-xs font-semibold text-slate-600"><input type="checkbox" class="size-4 accent-brand-500" x-model="p.notify">Notify</label>
								<button type="button" class="grid size-9 place-items-center rounded-xl text-slate-500 hover:bg-slate-100" @click="removePlayer(p)" aria-label="Remove player"><?php nca_icon( 'x', 'size-4' ); ?></button>
							</li>
						</template>
						<li x-show="!players.length" class="rounded-2xl bg-slate-50 p-3.5 text-center text-sm text-slate-500">Search below to add players.</li>
					</ul>
				</div>

				<div x-show="players.length < room" class="relative">
					<div class="mb-2 grid grid-cols-2 gap-1 rounded-2xl bg-slate-100/90 p-1">
						<button type="button" @click="setKind('member')" :class="kind === 'member' ? 'bg-surface shadow-sm text-ink' : 'text-slate-500'" class="min-h-10 rounded-xl text-sm font-semibold">Member</button>
						<?php if ( nca_module_on( 'reciprocal' ) ) : ?>
							<button type="button" @click="setKind('reciprocal')" :class="kind === 'reciprocal' ? 'bg-surface shadow-sm text-ink' : 'text-slate-500'" class="min-h-10 rounded-xl text-sm font-semibold">Reciprocal</button>
						<?php endif; ?>
					</div>
					<div class="relative">
						<span class="pointer-events-none absolute left-4 top-1/2 -translate-y-1/2 text-slate-400"><?php nca_icon( 'search', 'size-4' ); ?></span>
						<input type="search" autocomplete="off" class="<?php nca_class( 'input' ); ?> pl-11" :placeholder="kind === 'member' ? 'Search members by name or number' : 'Search reciprocal visitors'" x-model="q" @input.debounce.250ms="search">
					</div>
					<ul x-show="results.length" x-cloak class="<?php nca_class( 'cloak' ); ?> absolute inset-x-0 z-10 mt-1.5 max-h-60 overflow-y-auto rounded-2xl border border-slate-200 bg-surface p-1.5 shadow-xl">
						<template x-for="r in results" :key="r.id">
							<li><button type="button" class="flex w-full items-center justify-between gap-3 rounded-xl px-3 py-2.5 text-left hover:bg-brand-50" @click="addPlayer(r)"><span class="font-semibold" x-text="r.name"></span><span class="text-xs text-slate-500" x-text="kind === 'member' ? r.member_no : r.home_club"></span></button></li>
						</template>
					</ul>
					<p x-show="kind === 'reciprocal' && q.length > 1 && !results.length && !searching" class="mt-2 text-sm text-slate-500">No match. <a class="font-semibold text-brand-600" :href="newReciprocalUrl">Add a reciprocal visitor</a></p>
				</div>

				<div x-show="mode === 'book'" class="grid gap-2">
					<label class="flex items-center justify-between gap-3 rounded-2xl border border-slate-200 bg-surface/80 px-4 py-3"><span class="text-sm font-semibold">Close this flight to joins</span><input type="checkbox" class="size-5 accent-brand-500" x-model="closed"></label>
					<label x-show="sheet && sheet.back9" class="flex items-center justify-between gap-3 rounded-2xl border border-slate-200 bg-surface/80 px-4 py-3"><span class="text-sm font-semibold">Skip the back 9 booking</span><input type="checkbox" class="size-5 accent-brand-500" x-model="skipBack"></label>
				</div>

				<div>
					<label class="<?php nca_class( 'label' ); ?>" for="bk-note">Note for staff (optional)</label>
					<textarea id="bk-note" rows="2" maxlength="200" class="<?php nca_class( 'input' ); ?> !min-h-0 py-3" x-model="note" placeholder="Walk-in, buggy needed, birthday round"></textarea>
					<p class="<?php nca_class( 'hint' ); ?>" x-text="note.length + ' of 200. Members never see notes.'"></p>
				</div>
				<div x-show="limit" x-cloak class="<?php nca_class( 'cloak' ); ?> rounded-2xl border border-amber-200 bg-amber-50 p-3.5">
					<p class="text-sm font-semibold text-amber-800" x-text="limit"></p>
					<button type="button" class="<?php nca_class( 'soft', 'sm' ); ?> mt-2.5" @click="retryAnyway" x-text="mode === 'move' ? 'Move anyway' : 'Book anyway'"></button>
				</div>
				<div x-show="conflict" x-cloak class="<?php nca_class( 'cloak' ); ?> rounded-2xl border border-amber-200 bg-amber-50 p-3.5">
					<p class="text-sm font-semibold text-amber-800" x-text="conflict ? conflict.message : ''"></p>
					<div class="mt-2.5 flex flex-wrap gap-2">
						<template x-for="t in (conflict ? conflict.suggestions : [])" :key="t"><button type="button" class="<?php nca_class( 'soft', 'sm' ); ?>" @click="useBackTime(t)" x-text="'Back 9 at ' + clock(t).t + ' ' + clock(t).p"></button></template>
						<button type="button" class="<?php nca_class( 'soft', 'sm' ); ?>" @click="skipBackAndSave">Book without back 9</button>
					</div>
				</div>

				<p class="rounded-2xl bg-rose-50 p-3.5 text-sm font-medium text-rose-700" x-show="formError" x-text="formError" role="alert"></p>
				<div class="grid grid-cols-2 gap-2.5">
					<button type="button" class="<?php nca_class( 'soft' ); ?>" @click="mode = 'overview'">Back</button>
					<button type="button" class="<?php nca_class( 'primary' ); ?>" @click="savePlayers" :disabled="saving || !players.length || (wholeFlight && mode === 'book' && players.length < room)"><?php nca_icon( 'check' ); ?><span x-text="saving ? 'Saving' : 'Save'"></span></button>
				</div>
			</div>

			<!-- Move -->
			<div x-show="mode === 'move'" x-cloak class="<?php nca_class( 'cloak' ); ?> grid gap-4">
				<div class="grid grid-cols-2 gap-3">
					<div><label class="<?php nca_class( 'label' ); ?>" for="mv-date">New date</label><input id="mv-date" type="date" class="<?php nca_class( 'input' ); ?>" x-model="moveDate" @change="loadMoveSlots"></div>
					<div><label class="<?php nca_class( 'label' ); ?>" for="mv-time">New time</label>
						<select id="mv-time" class="<?php nca_class( 'input' ); ?>" x-model="moveTime"><option value="">Pick a time</option><template x-for="t in moveSlots" :key="t.time"><option :value="t.time" x-text="clock(t.time).t + ' ' + clock(t.time).p + ' (' + t.free + ' free)'"></option></template></select>
					</div>
				</div>
				<div x-show="limit" x-cloak class="<?php nca_class( 'cloak' ); ?> rounded-2xl border border-amber-200 bg-amber-50 p-3.5"><p class="text-sm font-semibold text-amber-800" x-text="limit"></p><button type="button" class="<?php nca_class( 'soft', 'sm' ); ?> mt-2.5" @click="retryAnyway">Move anyway</button></div>
				<p class="rounded-2xl bg-rose-50 p-3.5 text-sm font-medium text-rose-700" x-show="formError" x-text="formError" role="alert"></p>
				<div class="grid grid-cols-2 gap-2.5"><button type="button" class="<?php nca_class( 'soft' ); ?>" @click="mode = 'overview'">Back</button><button type="button" class="<?php nca_class( 'primary' ); ?>" @click="doMove" :disabled="saving || !moveTime">Move flight</button></div>
			</div>

			<!-- Block or reserve this tee time -->
			<div x-show="mode === 'block' || mode === 'reserve'" x-cloak class="<?php nca_class( 'cloak' ); ?> grid gap-4">
				<p class="rounded-2xl bg-slate-100/80 p-3.5 text-sm font-medium text-slate-600" x-text="(mode === 'block' ? 'Blocks only ' : 'Reserves only ') + slotClock + ' on ' + longDay(date) + '.'"></p>
				<div>
					<label class="<?php nca_class( 'label' ); ?>" for="bl-why" x-text="mode === 'block' ? 'Reason' : 'Reserved for (optional)'"></label>
					<input id="bl-why" type="text" class="<?php nca_class( 'input' ); ?>" x-model="range.label" :placeholder="mode === 'block' ? 'Course maintenance' : 'Ladies, Juniors, Sponsors'">
				</div>
				<p class="rounded-2xl bg-rose-50 p-3.5 text-sm font-medium text-rose-700" x-show="formError" x-text="formError" role="alert"></p>
				<div class="grid grid-cols-2 gap-2.5"><button type="button" class="<?php nca_class( 'soft' ); ?>" @click="mode = 'overview'">Back</button><button type="button" class="<?php nca_class( 'primary' ); ?>" @click="mode === 'block' ? doBlock() : doReserve()" :disabled="saving" x-text="mode === 'block' ? 'Block this time' : 'Reserve this time'"></button></div>
			</div>
		</div>
	</div>

	<!-- Cancel confirm -->
	<div x-show="cancelling" x-cloak class="<?php nca_class( 'backdrop', 'cloak' ); ?> !z-[55]" @click.self="cancelling = null">
		<div class="<?php nca_class( 'sheet' ); ?>" role="alertdialog" x-trap.noscroll.inert="cancelling" aria-modal="true">
			<h2 class="text-xl font-bold">Cancel this flight?</h2>
			<p class="mt-2 text-slate-600">Everyone in it is removed and told. A linked back 9 goes too.</p>
			<div class="mt-5 grid grid-cols-2 gap-2.5"><button type="button" class="<?php nca_class( 'soft' ); ?>" @click="cancelling = null">Keep it</button><button type="button" class="<?php nca_class( 'danger' ); ?>" @click="doCancel" :disabled="saving">Cancel flight</button></div>
		</div>
	</div>
</div>

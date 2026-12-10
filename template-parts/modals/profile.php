<?php defined( 'ABSPATH' ) || exit; ?>
<div x-data="profileModal" x-show="open" x-cloak class="<?php ngc( 'backdrop', 'cloak' ); ?>" @click.self="close" @keydown.escape.window="close" @ngb-profile.window="show">
	<div class="<?php ngc( 'sheet' ); ?>" role="dialog" x-trap.noscroll.inert="open" aria-modal="true" aria-label="Your profile">
		<div class="mb-4 flex items-center justify-between">
			<h2 class="text-xl font-bold">Your profile</h2>
			<button type="button" class="<?php ngc( 'icon_btn' ); ?>" @click="close" aria-label="Close"><?php ngi( 'x' ); ?></button>
		</div>

		<div x-show="loading" class="grid gap-3" aria-hidden="true"><?php ngt_skel( 'h-20' ); ngt_skel( 'h-14' ); ngt_skel( 'h-14' ); ?></div>

		<div x-show="!loading" x-cloak class="<?php ngc( 'cloak' ); ?> grid gap-5">
			<div class="flex items-center gap-4">
				<span class="relative">
					<img x-show="avatar" :src="avatar" alt="" class="size-20 rounded-full object-cover" width="80" height="80">
					<span x-show="!avatar" class="grid size-20 place-items-center rounded-full bg-brand-500 text-3xl font-bold text-white" x-text="initial"></span>
				</span>
				<div class="grid gap-2">
					<label class="<?php ngc( 'soft', 'sm' ); ?> cursor-pointer"><?php ngi( 'camera', 'size-4' ); ?>Change picture<input type="file" accept="image/jpeg,image/png,image/webp" class="sr-only" @change="pickAvatar"></label>
					<button type="button" class="text-left text-[13px] font-semibold text-rose-600" x-show="avatar" @click="dropAvatar">Remove picture</button>
				</div>
			</div>

			<div class="grid gap-4 sm:grid-cols-2">
				<div><label class="<?php ngc( 'label' ); ?>" for="pf-fn">First name</label><input id="pf-fn" type="text" autocomplete="given-name" class="<?php ngc( 'input' ); ?>" x-model="first"><p class="<?php ngc( 'err' ); ?>" x-show="errors.first_name" x-text="errors.first_name"></p></div>
				<div><label class="<?php ngc( 'label' ); ?>" for="pf-ln">Last name</label><input id="pf-ln" type="text" autocomplete="family-name" class="<?php ngc( 'input' ); ?>" x-model="last"><p class="<?php ngc( 'err' ); ?>" x-show="errors.last_name" x-text="errors.last_name"></p></div>
				<div class="sm:col-span-2"><label class="<?php ngc( 'label' ); ?>" for="pf-em">Email</label><input id="pf-em" type="email" inputmode="email" autocomplete="email" class="<?php ngc( 'input' ); ?>" x-model="email"><p class="<?php ngc( 'err' ); ?>" x-show="errors.email" x-text="errors.email"></p><p class="<?php ngc( 'hint' ); ?>">This is also how you sign in.</p></div>
				<div class="sm:col-span-2"><label class="<?php ngc( 'label' ); ?>" for="pf-phone">Phone number</label><input id="pf-phone" type="tel" inputmode="tel" autocomplete="tel" class="<?php ngc( 'input' ); ?>" x-model="phone" placeholder="0712 345 678"><p class="<?php ngc( 'err' ); ?>" x-show="errors.phone" x-text="errors.phone"></p><p class="<?php ngc( 'hint' ); ?>">Used for SMS reminders and sign in codes.</p></div>
			</div>

			<fieldset class="grid gap-2">
				<legend class="<?php ngc( 'label' ); ?>">Messages you get</legend>
				<label class="flex items-center justify-between gap-3 rounded-2xl border border-slate-200 bg-surface/80 px-4 py-3.5"><span class="flex items-center gap-3 text-[15px] font-semibold"><?php ngi( 'smartphone' ); ?>SMS reminders</span><input type="checkbox" class="size-5 accent-brand-500" x-model="smsOn"></label>
				<label class="flex items-center justify-between gap-3 rounded-2xl border border-slate-200 bg-surface/80 px-4 py-3.5"><span class="flex items-center gap-3 text-[15px] font-semibold"><?php ngi( 'mail' ); ?>Email reminders</span><input type="checkbox" class="size-5 accent-brand-500" x-model="emailOn"></label>
				<p class="<?php ngc( 'hint' ); ?>">Switch a channel off and you get nothing on it, including booking confirmations.</p>
			</fieldset>

			<details class="rounded-2xl border border-slate-200 bg-surface/70 px-4 py-3">
				<summary class="cursor-pointer text-[15px] font-semibold" x-text="hasPw ? 'Change password' : 'Set a password'"></summary>
				<div class="mt-3 grid gap-3">
					<p class="<?php ngc( 'hint' ); ?>" x-show="!hasPw">You sign in with links and codes now. A password lets you sign in without waiting for a message.</p>
					<div x-show="hasPw"><label class="<?php ngc( 'label' ); ?>" for="pf-cur">Current password</label><input id="pf-cur" type="password" autocomplete="current-password" class="<?php ngc( 'input' ); ?>" x-model="current"><p class="<?php ngc( 'err' ); ?>" x-show="errors.current_password" x-text="errors.current_password"></p></div>
					<div><label class="<?php ngc( 'label' ); ?>" for="pf-new">New password</label><input id="pf-new" type="password" autocomplete="new-password" class="<?php ngc( 'input' ); ?>" x-model="next"><p class="<?php ngc( 'err' ); ?>" x-show="errors.new_password" x-text="errors.new_password"></p><p class="<?php ngc( 'hint' ); ?>">At least 10 characters.</p></div>
					<div><label class="<?php ngc( 'label' ); ?>" for="pf-conf">Type it again</label><input id="pf-conf" type="password" autocomplete="new-password" class="<?php ngc( 'input' ); ?>" x-model="confirm"><p class="<?php ngc( 'err' ); ?>" x-show="errors.confirm_password" x-text="errors.confirm_password"></p></div>
				</div>
			</details>

			<div x-show="canInstall" x-cloak class="<?php ngc( 'cloak' ); ?> flex items-center justify-between gap-3 rounded-2xl bg-fairway-50 p-3.5">
				<span class="text-sm font-semibold text-fairway-700">Add the app to your home screen</span>
				<button type="button" class="<?php ngc( 'green', 'sm' ); ?>" @click="install"><?php ngi( 'download', 'size-4' ); ?>Install</button>
			</div>
			<p x-show="isIos" x-cloak class="<?php ngc( 'hint', 'cloak' ); ?>">On iPhone: tap Share, then Add to Home Screen.</p>

			<p class="text-sm font-medium text-rose-600" x-show="error" x-text="error" role="alert"></p>
			<button type="button" class="<?php ngc( 'primary' ); ?> w-full" @click="save" :disabled="saving"><span x-text="saving ? 'Saving' : 'Save changes'"></span></button>
		</div>
	</div>
</div>

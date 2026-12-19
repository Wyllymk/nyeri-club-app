<?php defined( 'ABSPATH' ) || exit; ?>
<div x-data="profileModal" x-show="open" x-cloak class="<?php nca_class( 'backdrop', 'cloak' ); ?>" @click.self="close" @keydown.escape.window="close" @nca-profile.window="show">
	<div class="<?php nca_class( 'sheet' ); ?>" role="dialog" x-trap.noscroll.inert="open" aria-modal="true" aria-label="Your profile">
		<div class="mb-4 flex items-center justify-between">
			<h2 class="text-xl font-bold">Your profile</h2>
			<button type="button" class="<?php nca_class( 'icon_btn' ); ?>" @click="close" aria-label="Close"><?php nca_icon( 'x' ); ?></button>
		</div>
		<?php get_template_part( 'template-parts/profile-body' ); ?>
		<div class="mt-5 border-t border-slate-200/70 pt-4 dark:border-white/10">
			<button type="button" class="<?php nca_class( 'danger' ); ?> w-full" @click="signOut" :disabled="saving"><?php nca_icon( 'log-out', 'size-4' ); ?>Sign out</button>
		</div>
	</div>
</div>

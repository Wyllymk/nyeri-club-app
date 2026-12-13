<?php defined( 'ABSPATH' ) || exit; ?>
<div x-data="toasts" class="pointer-events-none fixed inset-x-0 bottom-0 z-[60] flex flex-col items-center gap-2 px-4 pb-[calc(env(safe-area-inset-bottom)+5.5rem)] lg:pb-8" aria-live="polite">
	<template x-for="t in list" :key="t.id">
		<div class="motion-safe:animate-rise pointer-events-auto flex max-w-md items-center gap-3 rounded-2xl border border-edge/80 bg-black/85 px-4 py-3 text-sm font-medium text-white shadow-xl backdrop-blur-xl" role="status">
			<span :class="t.kind === 'error' ? 'text-rose-300' : 'text-fairway-300'"><?php nca_icon( 'circle-check' ); ?></span>
			<span x-text="t.text"></span>
		</div>
	</template>
</div>
<?php $pos = in_array( $GLOBALS['nca_mode'] ?? '', array( 'staff', 'member' ), true ) ? 'bottom-[calc(env(safe-area-inset-bottom)+5.75rem)]' : 'bottom-[calc(env(safe-area-inset-bottom)+1rem)]'; ?>
<button type="button" x-data="themeToggle" @click="next" :aria-label="'Theme: ' + label + '. Tap to change.'" class="<?php nca_class( 'glass' ); ?> <?php echo esc_attr( $pos ); ?> fixed right-3 z-40 flex size-11 items-center justify-center gap-2 rounded-full text-sm font-semibold text-slate-600 transition active:scale-95 sm:w-auto sm:px-4 lg:bottom-5 lg:right-4 print:hidden">
	<svg class="size-5 fill-none stroke-current stroke-2 sm:size-4" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><use :href="'#i-' + icon"/></svg><span x-text="label" class="hidden sm:inline"></span>
</button>
<noscript><p class="fixed inset-x-0 top-0 z-[70] bg-rose-600 p-3 text-center text-sm font-semibold text-white">JavaScript is off. Turn it on to use the Nyeri Club app.</p></noscript>
<?php nca_boot_json(); ?>
<?php wp_footer(); ?>
</body>
</html>

<?php defined( 'ABSPATH' ) || exit; get_header(); ?>
<main x-data="offlinePage" class="grid min-h-dvh place-items-center p-4">
	<div class="<?php nca_class( 'card_pad' ); ?> w-full max-w-sm text-center">
		<span class="mx-auto grid size-16 place-items-center rounded-full bg-brand-50 text-brand-600"><?php nca_icon( 'wifi-off', 'size-8' ); ?></span>
		<h1 class="mt-4 text-2xl font-bold tracking-tight">You are offline</h1>
		<p class="mt-2 text-slate-600">The Nyeri Club app needs a connection. Tee times, guests and the gate desk load again when you are back online.</p>
		<button type="button" class="<?php nca_class( 'primary' ); ?> mt-6 w-full" @click="reload"><?php nca_icon( 'refresh-cw' ); ?>Try again</button>
	</div>
</main>
<?php get_footer(); ?>

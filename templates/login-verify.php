<?php defined( 'ABSPATH' ) || exit; get_header(); ?>
<main x-data="verifyPage" class="grid min-h-dvh place-items-center p-4">
	<div class="<?php nca_class( 'card_pad' ); ?> w-full max-w-md text-center">
		<?php nca_logo( 'mx-auto size-16' ); ?>
		<h1 class="mt-4 text-2xl font-bold tracking-tight">Confirm sign in</h1>
		<p class="mt-2 text-slate-600" x-show="!error">Tap the button to finish signing in on this device.</p>
		<p class="mt-4 rounded-2xl bg-rose-50 p-3.5 text-sm font-medium text-rose-700" x-show="error" x-text="error" role="alert"></p>
		<button type="button" class="<?php nca_class( 'primary' ); ?> mt-6 w-full" @click="confirm" :disabled="busy || done" x-show="!error"><span x-text="done ? 'Signed in' : (busy ? 'Signing in' : 'Sign in')"></span></button>
		<a href="<?php echo esc_url( home_url( '/login' ) ); ?>" class="<?php nca_class( 'soft' ); ?> mt-6 w-full border border-slate-300/80 dark:border-white/20" x-show="error" x-cloak>Back to sign in</a>
	</div>
</main>
<?php get_footer(); ?>

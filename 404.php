<?php defined( 'ABSPATH' ) || exit; get_header(); ?>
<main class="grid min-h-dvh place-items-center p-6">
	<div class="<?php nca_class( 'card_pad' ); ?> max-w-sm text-center">
		<?php nca_logo( 'mx-auto size-16' ); ?>
		<h1 class="mt-4 text-2xl font-bold">Page not found</h1>
		<p class="mt-2 text-slate-600">That page does not exist.</p>
		<a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="<?php nca_class( 'primary' ); ?> mt-5">Go to the tee sheet</a>
	</div>
</main>
<?php get_footer(); ?>

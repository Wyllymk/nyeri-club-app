<?php defined( 'ABSPATH' ) || exit; ?>
<footer class="px-4 py-8 text-center text-xs text-slate-500 print:hidden">
	<nav class="mb-2 flex flex-wrap justify-center gap-x-5 gap-y-1 font-semibold" aria-label="Legal">
		<a href="<?php echo esc_url( home_url( '/privacy' ) ); ?>" class="hover:text-ink">Privacy</a>
		<a href="<?php echo esc_url( home_url( '/terms' ) ); ?>" class="hover:text-ink">Terms</a>
		<?php if ( is_user_logged_in() ) : ?><a href="<?php echo esc_url( home_url( '/help' ) ); ?>" class="hover:text-ink">Help</a><?php endif; ?>
	</nav>
	<p>Powered by <a href="https://wilsondevops.com" target="_blank" rel="noopener" class="<?php nca_class( 'link' ); ?>">Wilson devops</a></p>
</footer>

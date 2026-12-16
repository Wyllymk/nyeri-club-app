<?php
/** Slim frame for members on pages other than the tee sheet. */
defined( 'ABSPATH' ) || exit;
$user = wp_get_current_user();
?>
<div x-data="shell" class="min-h-dvh">
	<header class="<?php nca_class( 'glass' ); ?> sticky top-0 z-20 border-x-0 border-t-0 px-4 pb-3 pt-[calc(env(safe-area-inset-top)+0.75rem)] print:hidden">
		<div class="mx-auto flex w-full max-w-3xl items-center gap-3">
			<a href="<?php echo esc_url( home_url( '/home' ) ); ?>" class="flex min-w-0 flex-1 items-center gap-3">
				<?php nca_logo( 'size-10' ); ?>
				<span class="min-w-0"><span class="block truncate text-[15px] font-bold leading-tight"><?php echo esc_html( $args['title'] ); ?></span><span class="block truncate text-xs text-slate-500"><?php echo esc_html( NCA\Core\Settings::get( 'display.club_name', 'Nyeri Club' ) ); ?></span></span>
			</a>
			<?php if ( nca_module_on( 'golf' ) ) : ?>
				<a href="<?php echo esc_url( home_url( '/book' ) ); ?>" class="<?php nca_class( 'icon_btn' ); ?> max-lg:hidden" aria-label="Book a tee time"><?php nca_icon( 'flag' ); ?></a>
			<?php endif; ?>
			<?php if ( nca_module_on( 'guests' ) ) : ?>
				<a href="<?php echo esc_url( home_url( '/my-guests' ) ); ?>" class="<?php nca_class( 'icon_btn' ); ?> max-lg:hidden" aria-label="My guests"><?php nca_icon( 'users' ); ?></a>
			<?php endif; ?>
			<button type="button" class="relative inline-flex shrink-0 rounded-full p-0.5 ring-2 ring-white/80 shadow-[0_8px_18px_-10px_rgba(8,58,42,0.75)] transition hover:ring-brand-300 active:scale-95 dark:ring-white/25 dark:hover:ring-brand-400" @click="openProfile" aria-label="Your profile">
				<?php nca_avatar( $user, 'size-11' ); ?>
				<span class="pointer-events-none absolute -bottom-0.5 -right-0.5 grid size-5 place-items-center rounded-full nca-strong ring-2 ring-white dark:ring-[#132d23]" aria-hidden="true"><?php nca_icon( 'chevron-right', 'size-3 rotate-90' ); ?></span>
			</button>
		</div>
	</header>
	<main class="mx-auto w-full max-w-3xl px-4 pb-28 pt-5 lg:pt-8">

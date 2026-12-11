<?php defined( 'ABSPATH' ) || exit; ?>
<header class="mx-auto flex w-full max-w-3xl items-center justify-between gap-3 px-4 pt-[calc(env(safe-area-inset-top)+1rem)]">
	<a href="<?php echo esc_url( home_url( '/login' ) ); ?>" class="flex items-center gap-3"><?php nca_logo( 'size-11' ); ?><span class="text-[15px] font-bold"><?php echo esc_html( NCA\Core\Settings::get( 'display.club_name', 'Nyeri Club' ) ); ?></span></a>
	<a href="<?php echo esc_url( home_url( '/login' ) ); ?>" class="<?php nca_class( 'soft', 'sm' ); ?>">Sign in</a>
</header>
<main class="mx-auto w-full max-w-3xl px-4 pb-16 pt-6">

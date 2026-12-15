<?php
/** Staff shell: side menu on large screens, bottom bar on phones and tablets. Args: active, title, subtitle. */
defined( 'ABSPATH' ) || exit;
$GLOBALS['nca_mode'] = 'staff';
$active = $args['active'] ?? '';
$title  = $args['title'] ?? '';
$nav    = nca_nav();
$user   = wp_get_current_user();
$role   = NCA\Core\Roles::label( $user );
$link   = static function ( array $n, bool $on ): string {
	return $on
		? 'flex items-center gap-3 rounded-2xl bg-white/16 px-3.5 py-3 text-sm font-semibold text-white shadow-[inset_0_1px_0_rgba(255,255,255,0.2),0_10px_24px_-18px_rgba(0,0,0,0.8)] ring-1 ring-gold-300/35'
		: 'flex items-center gap-3 rounded-2xl px-3.5 py-3 text-sm font-semibold text-white/65 transition hover:bg-white/10 hover:text-white';
};
?>
<div x-data="shell" class="min-h-dvh lg:pl-72 print:pl-0">
	<aside class="fixed inset-y-0 left-0 z-30 hidden w-72 p-4 lg:block print:hidden">
		<div class="nca-glass-deep relative flex h-full flex-col overflow-hidden rounded-[28px] p-4 text-white">
			<div class="pointer-events-none absolute -right-16 -top-20 size-52 rounded-full bg-gold-300/20 blur-3xl" aria-hidden="true"></div>
			<a href="<?php echo esc_url( home_url( '/dashboard' ) ); ?>" class="relative flex items-center gap-3 px-2 py-2">
				<?php nca_logo( 'size-11' ); ?>
				<span><span class="block text-[15px] font-bold leading-tight">Nyeri Club</span><span class="block text-xs text-white/75">Club app</span></span>
			</a>
			<nav class="nca-scroll relative -mr-1 mt-4 flex min-h-0 flex-1 flex-col gap-1 overflow-y-auto overscroll-contain pr-1" aria-label="Main">
				<?php foreach ( $nav as $n ) : ?>
					<a href="<?php echo esc_url( home_url( $n['url'] ) ); ?>" class="<?php echo esc_attr( $link( $n, $n['slug'] === $active ) ); ?>" <?php echo $n['slug'] === $active ? 'aria-current="page"' : ''; ?>>
						<?php nca_icon( $n['icon'] ); ?><?php echo esc_html( $n['label'] ); ?>
					</a>
				<?php endforeach; ?>
			</nav>
			<div class="relative mt-4 rounded-2xl border border-white/10 bg-white/10 p-3 shadow-[inset_0_1px_0_rgba(255,255,255,0.12)]">
				<div class="flex items-center gap-3">
					<?php nca_avatar( $user, 'size-10 shrink-0' ); ?>
					<span class="min-w-0"><span class="block truncate text-sm font-semibold"><?php echo esc_html( $user->display_name ); ?></span><span class="block truncate text-xs text-white/75"><?php echo esc_html( $role ); ?></span></span>
				</div>
				<div class="mt-3 grid grid-cols-2 gap-2">
					<button type="button" class="flex min-h-9 items-center justify-center gap-2 whitespace-nowrap rounded-xl border border-white/15 bg-white/10 px-2 text-[13px] font-semibold text-white transition hover:bg-white/20" @click="openProfile"><?php nca_icon( 'circle-user', 'size-4' ); ?>Profile</button>
					<button type="button" class="flex min-h-9 items-center justify-center gap-2 whitespace-nowrap rounded-xl border border-white/15 bg-white/10 px-2 text-[13px] font-semibold text-white transition hover:bg-white/20" @click="logout" :disabled="busy"><?php nca_icon( 'log-out', 'size-4' ); ?>Sign out</button>
				</div>
			</div>
		</div>
	</aside>

	<header class="<?php nca_class( 'glass' ); ?> sticky top-0 z-20 flex items-center gap-3 border-x-0 border-t-0 px-4 pb-3 pt-[calc(env(safe-area-inset-top)+0.75rem)] lg:hidden print:hidden">
		<?php nca_logo( 'size-9' ); ?>
		<h1 class="min-w-0 flex-1 truncate text-lg font-bold"><?php echo esc_html( $title ); ?></h1>
		<button type="button" class="relative inline-flex shrink-0 rounded-full p-0.5 ring-2 ring-white/80 shadow-[0_8px_18px_-10px_rgba(8,58,42,0.75)] transition hover:ring-brand-300 active:scale-95 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-brand-500 dark:ring-white/25 dark:hover:ring-brand-400" @click="openProfile" aria-label="Your profile">
			<?php nca_avatar( $user, 'size-10' ); ?>
			<span class="pointer-events-none absolute -bottom-0.5 -right-0.5 grid size-5 place-items-center rounded-full nca-strong ring-2 ring-white dark:ring-[#132d23]" aria-hidden="true"><?php nca_icon( 'chevron-right', 'size-3 rotate-90' ); ?></span>
		</button>
	</header>

	<main class="mx-auto flex min-h-[calc(100dvh-2rem)] w-full max-w-6xl flex-col px-4 pb-32 pt-5 lg:px-8 lg:pb-12 lg:pt-8">
		<div class="mb-5 hidden items-end justify-between gap-4 lg:flex">
			<div>
				<h1 class="text-3xl font-bold tracking-tight"><?php echo esc_html( $title ); ?></h1>
				<?php if ( ! empty( $args['subtitle'] ) ) : ?><p class="mt-1 text-slate-500"><?php echo esc_html( $args['subtitle'] ); ?></p><?php endif; ?>
			</div>
			<div id="page-actions" class="flex items-center gap-2 print:hidden"></div>
		</div>

<?php
/** Member page. One screen: pick a day, pick a slot. */
defined( 'ABSPATH' ) || exit;
get_header();
$user     = wp_get_current_user();
$is_staff = NCA\Core\Roles::is_staff( $user );
if ( $is_staff ) {
	nca_page_open( 'book', 'Book for myself', 'Pick a day and a slot, the same way members do.' );
	?>
<div x-data="bookPage"><?php get_template_part( 'template-parts/book-body' ); ?></div>
	<?php
	nca_page_close( 'book' );
	get_footer();
	return;
}

$GLOBALS['nca_mode'] = 'member';
?>
<div x-data="bookPage" class="min-h-dvh">
	<header class="<?php nca_class( 'glass' ); ?> sticky top-0 z-20 border-x-0 border-t-0 px-4 pb-3 pt-[calc(env(safe-area-inset-top)+0.75rem)]">
		<div class="mx-auto flex w-full max-w-5xl items-center gap-3">
			<?php nca_logo( 'size-10' ); ?>
			<div class="min-w-0 flex-1">
				<div class="truncate text-[15px] font-bold leading-tight">Hi, <?php echo esc_html( $user->first_name ?: $user->display_name ); ?></div>
				<div class="truncate text-xs text-slate-500">Tee times · Nyeri Club</div>
			</div>
			<?php if ( $is_staff ) : ?>
				<a href="<?php echo esc_url( home_url( '/dashboard' ) ); ?>" class="<?php nca_class( 'soft', 'sm' ); ?>"><?php nca_icon( 'layout-dashboard', 'size-4' ); ?>Staff</a>
			<?php endif; ?>
			<button type="button" class="relative inline-flex shrink-0 rounded-full p-0.5 ring-2 ring-white/80 shadow-[0_8px_18px_-10px_rgba(8,58,42,0.75)] transition hover:ring-brand-300 active:scale-95 dark:ring-white/25 dark:hover:ring-brand-400" @click="openProfile" aria-label="Your profile">
				<?php nca_avatar( $user, 'size-11' ); ?>
				<span class="pointer-events-none absolute -bottom-0.5 -right-0.5 grid size-5 place-items-center rounded-full nca-strong ring-2 ring-white dark:ring-[#132d23]" aria-hidden="true"><?php nca_icon( 'chevron-right', 'size-3 rotate-90' ); ?></span>
			</button>
		</div>
	</header>

	<main class="mx-auto w-full max-w-5xl px-4 pb-28 pt-5 lg:pt-8">
		<?php get_template_part( 'template-parts/book-body' ); ?>
	</main>
	<?php get_template_part( 'template-parts/site-footer' ); ?>
	<div x-data="shell"><?php get_template_part( 'template-parts/layout/member-mobile-menu', null, array( 'active' => 'book' ) ); ?></div>
</div>
<?php get_template_part( 'template-parts/modals/profile' ); ?>
<?php get_footer(); ?>

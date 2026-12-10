<?php
/** Member page. One screen: pick a day, pick a slot. */
defined( 'ABSPATH' ) || exit;
get_header();
$user     = wp_get_current_user();
$is_staff = NGB\Core\Roles::is_staff( $user );
if ( $is_staff ) {
	ngt_page_open( 'book', 'Book for myself', 'Pick a day and a slot, the same way members do.' );
	?>
<div x-data="bookPage"><?php get_template_part( 'template-parts/book-body' ); ?></div>
	<?php
	ngt_page_close( 'book' );
	get_footer();
	return;
}
?>
<div x-data="bookPage" class="min-h-dvh">
	<header class="<?php ngc( 'glass' ); ?> sticky top-0 z-20 border-x-0 border-t-0 px-4 pb-3 pt-[calc(env(safe-area-inset-top)+0.75rem)]">
		<div class="mx-auto flex w-full max-w-5xl items-center gap-3">
			<?php ngt_logo( 'size-10' ); ?>
			<div class="min-w-0 flex-1">
				<div class="truncate text-[15px] font-bold leading-tight">Hi, <?php echo esc_html( $user->first_name ?: $user->display_name ); ?></div>
				<div class="truncate text-xs text-slate-500">Nyeri Club golf</div>
			</div>
			<?php if ( $is_staff ) : ?>
				<a href="<?php echo esc_url( home_url( '/dashboard' ) ); ?>" class="<?php ngc( 'soft', 'sm' ); ?>"><?php ngi( 'layout-dashboard', 'size-4' ); ?>Staff</a>
			<?php endif; ?>
			<button type="button" class="rounded-full" @click="openProfile" aria-label="Your profile"><?php ngt_avatar( $user, 'size-11' ); ?></button>
		</div>
	</header>

	<main class="mx-auto w-full max-w-5xl px-4 pb-28 pt-5 lg:pt-8">
		<?php get_template_part( 'template-parts/book-body' ); ?>
	</main>
	<?php get_template_part( 'template-parts/site-footer' ); ?>
</div>
<?php get_template_part( 'template-parts/modals/profile' ); ?>
<?php get_footer(); ?>

<?php
defined( 'ABSPATH' ) || exit;
$active = $args['active'] ?? '';
$nav    = nca_nav();
$tab    = static function ( bool $on ): string {
	return $on ? 'flex flex-1 flex-col items-center gap-1 rounded-2xl bg-brand-50 py-2 text-[11px] font-semibold text-brand-600' : 'flex flex-1 flex-col items-center gap-1 rounded-2xl py-2 text-[11px] font-semibold text-slate-500';
};
// The first three links are the phone tabs. The rest live under More.
$main        = array_slice( $nav, 0, 3 );
$rest        = array_slice( $nav, 3 );
$more_active = false;
foreach ( $rest as $n ) {
	if ( $n['slug'] === $active ) {
		$more_active = true;
	}
}
?>
		<div class="mt-auto"><?php get_template_part( 'template-parts/site-footer' ); ?></div>
	</main>

	<nav class="<?php nca_class( 'glass' ); ?> fixed inset-x-3 bottom-[calc(env(safe-area-inset-bottom)+0.75rem)] z-30 flex gap-1 rounded-[26px] p-1.5 lg:hidden print:hidden" aria-label="Main">
		<?php foreach ( $main as $n ) : ?>
			<a href="<?php echo esc_url( home_url( $n['url'] ) ); ?>" class="<?php echo esc_attr( $tab( $n['slug'] === $active ) ); ?>" <?php echo $n['slug'] === $active ? 'aria-current="page"' : ''; ?>>
				<?php nca_icon( $n['icon'] ); ?><?php echo esc_html( $n['label'] ); ?>
			</a>
		<?php endforeach; ?>
		<button type="button" class="<?php echo esc_attr( $tab( $more_active ) ); ?>" @click="more = true"><?php nca_icon( 'ellipsis' ); ?>More</button>
	</nav>

	<div x-show="more" x-cloak class="<?php nca_class( 'backdrop', 'cloak' ); ?> lg:hidden" @click.self="more = false" @keydown.escape.window="more = false">
		<div class="<?php nca_class( 'sheet' ); ?>" role="dialog" x-trap.noscroll.inert="more" aria-label="More">
			<div class="mb-3 flex items-center justify-between"><h2 class="text-lg font-bold">More</h2><button type="button" class="<?php nca_class( 'icon_btn' ); ?>" @click="more = false" aria-label="Close"><?php nca_icon( 'x' ); ?></button></div>
			<div class="grid gap-1.5">
				<?php foreach ( $rest as $n ) : ?>
					<a href="<?php echo esc_url( home_url( $n['url'] ) ); ?>" class="flex items-center gap-3 rounded-2xl border border-slate-200 bg-surface/80 px-4 py-3.5 text-[15px] font-semibold <?php echo $n['slug'] === $active ? 'text-brand-600' : 'text-ink'; ?>">
						<?php nca_icon( $n['icon'] ); ?><?php echo esc_html( $n['label'] ); ?>
					</a>
				<?php endforeach; ?>
				<button type="button" class="flex items-center gap-3 rounded-2xl border border-slate-200 bg-surface/80 px-4 py-3.5 text-left text-[15px] font-semibold" @click="openProfile"><?php nca_icon( 'circle-user' ); ?>My profile</button>
				<button type="button" class="flex items-center gap-3 rounded-2xl border border-rose-200 bg-rose-50 px-4 py-3.5 text-left text-[15px] font-semibold text-rose-700" @click="logout"><?php nca_icon( 'log-out' ); ?>Sign out</button>
			</div>
		</div>
	</div>
</div>
<?php get_template_part( 'template-parts/modals/profile' ); ?>

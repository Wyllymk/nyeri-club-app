<?php
/** Member phone and tablet menu: as many links as fit stay visible; the rest open under More. */
defined( 'ABSPATH' ) || exit;
$active = $args['active'] ?? '';
$nav    = nca_member_nav();
$total  = count( $nav );
$base   = min( 4, $total );
$active_index = -1;
foreach ( $nav as $i => $n ) {
	if ( $n['slug'] === $active ) {
		$active_index = $i;
		break;
	}
}
$more_active = $active_index >= $base;
?>
<nav data-bottom-nav data-nav-count="<?php echo esc_attr( (string) $total ); ?>" data-nav-min="4" data-nav-active="<?php echo esc_attr( (string) $active_index ); ?>" data-nav-modal="nca-bottom-more" class="<?php nca_class( 'glass' ); ?> fixed inset-x-3 bottom-[calc(env(safe-area-inset-bottom)+0.75rem)] z-30 grid gap-1 rounded-[26px] p-1.5 lg:hidden print:hidden" style="grid-template-columns:repeat(<?php echo esc_attr( (string) ( $base + ( $total > $base ? 1 : 0 ) ) ); ?>,minmax(0,1fr))" aria-label="Main">
	<?php foreach ( $nav as $i => $n ) : ?>
		<?php
		$on     = $n['slug'] === $active;
		$hidden = $i >= $base;
		$label  = $n['short'] ?? $n['label'];
		?>
		<?php if ( 'profile' === $n['slug'] ) : ?>
			<button type="button" data-nav-bar class="nca-tab<?php echo $on ? ' is-on' : ''; ?>" <?php echo $hidden ? 'hidden' : ''; ?> @click="openProfile">
				<?php nca_icon( $n['icon'] ); ?><span><?php echo esc_html( $label ); ?></span>
			</button>
		<?php else : ?>
			<a href="<?php echo esc_url( home_url( $n['url'] ) ); ?>" data-nav-bar class="nca-tab<?php echo $on ? ' is-on' : ''; ?>" <?php echo $hidden ? 'hidden' : ''; ?> <?php echo $on ? 'aria-current="page"' : ''; ?>>
				<?php nca_icon( $n['icon'] ); ?><span><?php echo esc_html( $label ); ?></span>
			</a>
		<?php endif; ?>
	<?php endforeach; ?>
	<button type="button" data-nav-more class="nca-tab<?php echo $more_active ? ' is-on' : ''; ?>" <?php echo $total <= $base ? 'hidden' : ''; ?> @click="more = true"><?php nca_icon( 'ellipsis' ); ?><span>More</span></button>
</nav>

<div id="nca-bottom-more" x-show="more" x-cloak class="<?php nca_class( 'backdrop', 'cloak' ); ?> lg:hidden" @click.self="more = false" @keydown.escape.window="more = false">
	<div class="<?php nca_class( 'sheet' ); ?>" role="dialog" x-trap.noscroll.inert="more" aria-label="More">
		<div class="mb-3 flex items-center justify-between"><h2 class="text-lg font-bold">More</h2><button type="button" class="<?php nca_class( 'icon_btn' ); ?>" @click="more = false" aria-label="Close"><?php nca_icon( 'x' ); ?></button></div>
		<div class="grid gap-1.5">
			<?php foreach ( $nav as $i => $n ) : ?>
				<?php $hidden = $i < $base; ?>
				<a href="<?php echo esc_url( home_url( $n['url'] ) ); ?>" data-nav-more-item <?php echo $hidden ? 'hidden' : ''; ?> class="flex items-center gap-3 rounded-2xl border border-slate-200 bg-surface/80 px-4 py-3.5 text-[15px] font-semibold <?php echo $n['slug'] === $active ? 'text-brand-600' : 'text-ink'; ?>" <?php echo $n['slug'] === $active ? 'aria-current="page"' : ''; ?>>
					<?php nca_icon( $n['icon'] ); ?><?php echo esc_html( $n['label'] ); ?>
				</a>
			<?php endforeach; ?>
			<button type="button" class="flex items-center gap-3 rounded-2xl border border-rose-200 bg-rose-50 px-4 py-3.5 text-left text-[15px] font-semibold text-rose-700" @click="logout" :disabled="busy"><?php nca_icon( 'log-out' ); ?>Sign out</button>
		</div>
	</div>
</div>

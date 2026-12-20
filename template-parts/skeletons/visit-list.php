<?php
/** Skeleton for reciprocal visit rows: name, club and date, pill, action button. Args: rows (int). */
defined( 'ABSPATH' ) || exit;
$rows = $args['rows'] ?? 5;
?>
<ul class="grid gap-1.5" aria-hidden="true">
	<?php for ( $i = 0; $i < $rows; $i++ ) : ?>
		<li class="flex flex-wrap items-center gap-3 rounded-2xl bg-surface/80 p-3">
			<div class="min-w-0 flex-1 space-y-1.5">
				<?php nca_skel( 'h-3.5 w-1/2 !rounded-full' ); ?>
				<?php nca_skel( 'h-2.5 w-2/3 !rounded-full' ); ?>
			</div>
			<?php nca_skel( 'h-6 w-16 shrink-0 !rounded-full' ); ?>
			<?php nca_skel( 'h-9 w-20 shrink-0 !rounded-xl' ); ?>
		</li>
	<?php endfor; ?>
</ul>

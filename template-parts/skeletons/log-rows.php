<?php
/** Skeleton for log rows: icon, title, meta, status pill. Args: rows (int). */
defined( 'ABSPATH' ) || exit;
$rows = $args['rows'] ?? 8;
?>
<div class="grid gap-2.5" aria-hidden="true">
	<?php for ( $i = 0; $i < $rows; $i++ ) : ?>
		<div class="nca-glass flex w-full items-start gap-3.5 rounded-3xl p-3.5">
			<?php nca_skel( 'mt-0.5 size-10 shrink-0 !rounded-2xl' ); ?>
			<div class="min-w-0 flex-1 space-y-2">
				<?php nca_skel( 'h-4 w-1/2 !rounded-full' ); ?>
				<?php nca_skel( 'h-3 w-2/3 !rounded-full' ); ?>
			</div>
			<?php nca_skel( 'h-5 w-16 shrink-0 !rounded-full' ); ?>
		</div>
	<?php endfor; ?>
</div>

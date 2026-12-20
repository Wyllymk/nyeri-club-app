<?php
/** Skeleton for list rows (clubs, people, stays). Matches a real row: avatar, name, status pill, subtitle, chevron. Args: rows (int). */
defined( 'ABSPATH' ) || exit;
$rows = $args['rows'] ?? 6;
?>
<div class="grid gap-2.5 lg:grid-cols-2" aria-hidden="true">
	<?php for ( $i = 0; $i < $rows; $i++ ) : ?>
		<div class="nca-glass flex items-center gap-3.5 rounded-3xl p-3.5">
			<?php nca_skel( 'size-12 shrink-0 !rounded-full' ); ?>
			<div class="min-w-0 flex-1 space-y-2">
				<div class="flex items-start gap-2">
					<?php nca_skel( 'h-4 w-1/2 !rounded-full' ); ?>
					<?php nca_skel( 'ml-auto h-5 w-14 shrink-0 !rounded-full' ); ?>
				</div>
				<?php nca_skel( 'h-3 w-2/3 !rounded-full' ); ?>
			</div>
			<?php nca_skel( 'size-5 shrink-0 !rounded-full' ); ?>
		</div>
	<?php endfor; ?>
</div>

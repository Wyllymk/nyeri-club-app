<?php
/** Skeleton for visitor cards (front desk and visit lists). Args: rows (int). */
defined( 'ABSPATH' ) || exit;
$rows = $args['rows'] ?? 6;
?>
<div class="grid gap-3 md:grid-cols-2 xl:grid-cols-3" aria-hidden="true">
	<?php for ( $i = 0; $i < $rows; $i++ ) : ?>
		<div class="nca-glass flex min-w-0 flex-col rounded-3xl p-4 sm:p-5">
			<div class="flex items-start gap-3">
				<?php nca_skel( 'size-11 shrink-0 !rounded-full sm:size-12' ); ?>
				<div class="min-w-0 flex-1 space-y-2">
					<div class="flex flex-wrap items-center gap-2">
						<?php nca_skel( 'h-4 w-2/5 !rounded-full' ); ?>
						<?php nca_skel( 'h-5 w-16 !rounded-full' ); ?>
					</div>
					<?php nca_skel( 'h-3 w-3/4 !rounded-full' ); ?>
				</div>
			</div>
			<div class="mt-4 flex flex-wrap gap-2">
				<?php nca_skel( 'h-9 min-w-0 flex-1 !rounded-xl' ); ?>
				<?php nca_skel( 'h-9 min-w-0 flex-1 !rounded-xl' ); ?>
			</div>
		</div>
	<?php endfor; ?>
</div>

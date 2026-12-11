<?php
/** Skeleton rows for lists and tables. Args: rows (int), h (class). */
defined( 'ABSPATH' ) || exit;
$rows = $args['rows'] ?? 6;
$h    = $args['h'] ?? 'h-[4.25rem]';
?>
<div class="grid gap-2.5" aria-hidden="true">
	<?php for ( $i = 0; $i < $rows; $i++ ) { nca_skel( $h ); } ?>
</div>

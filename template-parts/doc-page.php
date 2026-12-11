<?php
/** Reading page content: title, intro and sections of expandable items. The frame comes from nca_page_open(). */
defined( 'ABSPATH' ) || exit;
?>
<h1 class="text-3xl font-bold tracking-tight lg:hidden"><?php echo esc_html( $args['title'] ); ?></h1>
<?php if ( ! empty( $args['intro'] ) ) : ?><p class="mt-2 max-w-2xl text-lg text-slate-600"><?php echo esc_html( $args['intro'] ); ?></p><?php endif; ?>
<?php foreach ( $args['sections'] as $sec ) : ?>
	<section class="mt-8">
		<h2 class="mb-3 text-xl font-bold tracking-tight"><?php echo esc_html( $sec['title'] ); ?></h2>
		<div class="grid max-w-3xl gap-2">
			<?php foreach ( $sec['items'] as $item ) : ?>
				<details class="<?php nca_class( 'glass' ); ?> group rounded-2xl px-4 py-3" <?php echo ! empty( $sec['open'] ) ? 'open' : ''; ?>>
					<summary class="flex cursor-pointer list-none items-center justify-between gap-3 text-[15px] font-semibold"><?php echo esc_html( $item[0] ); ?><span class="text-slate-400 transition group-open:rotate-90"><?php nca_icon( 'chevron-right', 'size-4' ); ?></span></summary>
					<div class="mt-2 grid gap-2 text-[15px] leading-relaxed text-slate-600"><?php foreach ( (array) $item[1] as $para ) : ?><p><?php echo esc_html( $para ); ?></p><?php endforeach; ?></div>
				</details>
			<?php endforeach; ?>
		</div>
	</section>
<?php endforeach; ?>

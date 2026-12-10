<?php
/**
 * Class strings used across templates. Tailwind scans this file, so every string here is compiled.
 */
defined( 'ABSPATH' ) || exit;

function ngt( string $key ): string {
	static $m = null;
	if ( null === $m ) {
		$btn = 'inline-flex min-h-11 items-center justify-center gap-2 whitespace-nowrap rounded-2xl px-5 text-sm font-semibold transition active:scale-[0.98] focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-brand-500 disabled:pointer-events-none disabled:opacity-50';
		$g   = 'bg-surface/65 backdrop-blur-xl border border-edge/80 shadow-[0_10px_40px_-12px_rgba(17,93,154,0.18)]';
		$m   = array(
			'glass'       => $g,
			'card'        => $g . ' rounded-3xl',
			'card_pad'    => $g . ' rounded-3xl p-5 sm:p-6',
			'btn'         => $btn,
			'primary'     => $btn . ' bg-brand-500 text-white shadow-[0_8px_20px_-6px_rgba(29,143,225,0.55)] hover:bg-brand-600',
			'soft'        => $btn . ' border border-slate-200 bg-surface/80 text-ink hover:bg-surface',
			'danger'      => $btn . ' border border-rose-200 bg-rose-50 text-rose-700 hover:bg-rose-100',
			'green'       => $btn . ' bg-fairway-500 text-white shadow-[0_8px_20px_-6px_rgba(63,174,73,0.55)] hover:bg-fairway-600',
			'sm'          => '!min-h-9 !px-3.5 !text-[13px]',
			'input'       => 'w-full min-h-12 rounded-2xl border border-slate-200 bg-surface/85 px-4 text-base text-ink placeholder:text-slate-400 focus:border-brand-500 focus:outline-none focus:ring-4 focus:ring-brand-500/15 disabled:bg-slate-100 disabled:text-slate-500',
			'label'       => 'mb-1.5 block text-[13px] font-semibold text-slate-600',
			'err'         => 'mt-1.5 text-[13px] font-medium text-rose-600',
			'hint'        => 'mt-1.5 text-[13px] text-slate-500',
			'pill'        => 'inline-flex items-center gap-1 rounded-full px-2.5 py-1 text-xs font-semibold',
			'skel'        => 'animate-sheen rounded-2xl bg-slate-200/70',
			'backdrop'    => 'fixed inset-0 z-50 flex items-end justify-center bg-black/45 p-0 backdrop-blur-sm sm:items-center sm:p-6',
			'sheet'       => 'motion-safe:animate-rise max-h-[92dvh] w-full overflow-y-auto rounded-t-[28px] border border-edge/80 bg-surface/90 p-5 shadow-[0_-20px_60px_-20px_rgba(11,27,43,0.35)] backdrop-blur-2xl sm:max-w-lg sm:rounded-[28px] sm:p-6',
			'sheet_wide'  => 'motion-safe:animate-rise max-h-[92dvh] w-full overflow-y-auto rounded-t-[28px] border border-edge/80 bg-surface/90 p-5 shadow-[0_-20px_60px_-20px_rgba(11,27,43,0.35)] backdrop-blur-2xl sm:max-w-2xl sm:rounded-[28px] sm:p-6',
			'icon_btn'    => 'inline-flex size-11 items-center justify-center rounded-2xl border border-slate-200 bg-surface/80 text-slate-600 transition hover:bg-surface active:scale-95',
			'cloak'       => '[&[x-cloak]]:hidden',
			'link'        => 'font-semibold text-brand-600 hover:underline',
		);
	}
	return $m[ $key ] ?? '';
}

/** Echo escaped class string(s). Several keys join with a space. */
function ngc( string ...$keys ): void {
	echo esc_attr( implode( ' ', array_map( 'ngt', $keys ) ) );
}

/** Inline icon from the sprite. */
function ngi( string $name, string $size = 'size-5' ): void {
	printf(
		'<svg class="%s shrink-0 fill-none stroke-current stroke-2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><use href="#i-%s"/></svg>',
		esc_attr( $size ),
		esc_attr( $name )
	);
}

function ngt_nav(): array {
	return array(
		array( 'slug' => 'staff', 'label' => 'Dashboard', 'url' => '/dashboard', 'icon' => 'layout-dashboard', 'main' => true ),
		array( 'slug' => 'staff-tee-sheet', 'label' => 'Tee sheet', 'url' => '/tee-sheet', 'icon' => 'calendar-days', 'main' => true ),
		array( 'slug' => 'staff-members', 'label' => 'Members', 'url' => '/members', 'icon' => 'users', 'main' => true ),
		array( 'slug' => 'staff-reciprocal', 'label' => 'Reciprocal', 'url' => '/reciprocal', 'icon' => 'handshake', 'main' => false ),
		array( 'slug' => 'staff-staff', 'label' => 'Staff', 'url' => '/team', 'icon' => 'shield-check', 'main' => false ),
		array( 'slug' => 'staff-settings', 'label' => 'Settings', 'url' => '/settings', 'icon' => 'settings', 'main' => false ),
		array( 'slug' => 'staff-sms-logs', 'label' => 'SMS logs', 'url' => '/sms-logs', 'icon' => 'message-square-text', 'main' => false ),
		array( 'slug' => 'staff-audit-logs', 'label' => 'Audit logs', 'url' => '/audit-logs', 'icon' => 'scroll-text', 'main' => false ),
		array( 'slug' => 'book', 'label' => 'Book for myself', 'url' => '/book', 'icon' => 'flag', 'main' => false ),
		array( 'slug' => 'help', 'label' => 'Help', 'url' => '/help', 'icon' => 'life-buoy', 'main' => false ),
	);
}

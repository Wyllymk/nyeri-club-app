<?php
/**
 * Class strings used across templates. Tailwind scans this file, so every string here is compiled.
 */
defined( 'ABSPATH' ) || exit;

function nca_util( string $key ): string {
	static $m = null;
	if ( null === $m ) {
		$btn = 'inline-flex min-h-11 items-center justify-center gap-2 whitespace-nowrap rounded-xl px-5 text-sm font-semibold transition active:scale-[0.98] focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-brand-500 disabled:pointer-events-none disabled:opacity-70';
		$g   = 'nca-glass';
		$m   = array(
			'glass'       => $g,
			'card'        => $g . ' rounded-2xl',
			'card_pad'    => $g . ' rounded-2xl p-5 sm:p-6',
			'btn'         => $btn,
			'primary'     => $btn . ' bg-gradient-to-br from-brand-600 to-brand-800 text-white shadow-[0_16px_34px_-16px_rgba(15,97,69,0.95)] ring-1 ring-white/25 hover:brightness-[1.06] dark:from-brand-300 dark:to-brand-400 dark:text-brand-900 dark:ring-white/30',
			'soft'        => $btn . ' nca-soft',
			'gold'        => $btn . ' bg-gradient-to-br from-gold-300 to-gold-500 text-brand-900 shadow-[0_16px_34px_-18px_rgba(171,132,56,0.9)] ring-1 ring-white/40 hover:brightness-[1.04]',
			'danger'      => $btn . ' border border-rose-200/80 bg-rose-50/80 text-rose-700 backdrop-blur-xl hover:bg-rose-100 dark:border-rose-700/60 dark:bg-rose-950/40 dark:text-rose-300 dark:hover:bg-rose-900/50',
			'green'       => $btn . ' bg-fairway-700 text-white shadow-[0_8px_20px_-6px_rgba(28,155,107,0.55)] hover:bg-fairway-600 dark:bg-fairway-300 dark:text-brand-900 dark:hover:brightness-105',
			'sm'          => '!min-h-9 !px-3.5 !text-[13px]',
			'input'       => 'nca-field w-full min-h-12 rounded-xl px-4 text-base disabled:opacity-60',
			'label'       => 'mb-1.5 block text-[13px] font-semibold text-slate-700',
			'err'         => 'mt-1.5 text-[13px] font-medium text-rose-700 dark:text-rose-600',
			'hint'        => 'mt-1.5 text-[13px] text-slate-500',
			'pill'        => 'inline-flex items-center gap-1 rounded-full px-2.5 py-1 text-xs font-semibold',
			'skel'        => 'animate-sheen rounded-2xl bg-slate-200/70',
			'backdrop'    => 'fixed inset-0 z-50 flex items-end justify-center bg-black/45 p-0 backdrop-blur-sm sm:items-center sm:p-6',
			'sheet'       => 'nca-sheet motion-safe:animate-rise max-h-[92dvh] w-full overflow-y-auto rounded-t-3xl p-5 sm:max-w-lg sm:rounded-3xl sm:p-6',
			'sheet_wide'  => 'nca-sheet motion-safe:animate-rise max-h-[92dvh] w-full overflow-y-auto rounded-t-3xl p-5 sm:max-w-2xl sm:rounded-3xl sm:p-6',
			'icon_btn'    => 'inline-flex size-11 shrink-0 items-center justify-center rounded-xl border border-brand-700/25 bg-white/90 text-slate-700 shadow-[inset_0_1px_0_rgba(255,255,255,0.98),0_4px_12px_-8px_rgba(8,58,42,0.45)] backdrop-blur-xl transition hover:border-brand-700/45 hover:bg-white hover:text-brand-700 disabled:pointer-events-none disabled:opacity-40 active:scale-95 dark:border-white/20 dark:bg-brand-50 dark:text-ink dark:hover:bg-brand-100 dark:hover:text-ink',
			'icon_btn_on' => 'inline-flex size-11 shrink-0 items-center justify-center rounded-xl border border-brand-300/50 nca-strong shadow-[0_12px_26px_-14px_rgba(15,97,69,0.9)] transition hover:bg-brand-600 active:scale-95 dark:border-brand-400/40 dark:bg-brand-400 dark:text-brand-900',
			'stepper'     => 'inline-flex items-center gap-1 rounded-full border border-brand-700/25 bg-white/90 p-1 shadow-[inset_0_1px_0_rgba(255,255,255,0.98),0_4px_12px_-10px_rgba(8,58,42,0.4)] backdrop-blur-xl dark:border-white/20 dark:bg-brand-50',
			'stepper_btn' => 'inline-flex size-9 shrink-0 items-center justify-center rounded-full text-slate-600 transition hover:bg-white/80 hover:text-brand-700 active:scale-95 disabled:pointer-events-none disabled:opacity-35 dark:text-ink dark:hover:bg-brand-100 dark:hover:text-ink',
			'cloak'       => '[&[x-cloak]]:hidden',
			'link'        => 'font-semibold text-brand-600 hover:underline',
		);
	}
	return $m[ $key ] ?? '';
}

/** A red asterisk that marks a required field. */
function nca_req(): void {
	echo '<span class="nca-req" aria-hidden="true">*</span><span class="sr-only"> required</span>';
}

/** A form label, with the required mark when needed. */
function nca_label( string $text, string $for = '', bool $required = false ): void {
	printf(
		'<label class="%s"%s>%s',
		esc_attr( nca_util( 'label' ) ),
		$for ? ' for="' . esc_attr( $for ) . '"' : '',
		esc_html( $text )
	);
	if ( $required ) {
		nca_req();
	}
	echo '</label>';
}

/** Echo escaped class string(s). Several keys join with a space. */
function nca_class( string ...$keys ): void {
	echo esc_attr( implode( ' ', array_map( 'nca_util', $keys ) ) );
}

/** Inline icon from the sprite. */
function nca_icon( string $name, string $size = 'size-5' ): void {
	printf(
		'<svg class="%s shrink-0 fill-none stroke-current stroke-2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><use href="#i-%s"/></svg>',
		esc_attr( $size ),
		esc_attr( $name )
	);
}

/** True when a plugin module is switched on. Keeps working if the plugin is old. */
function nca_module_on( string $id ): bool {
	return class_exists( 'NCA\\Core\\Modules' ) ? \NCA\Core\Modules::enabled( $id ) : true;
}

/** Member menu, shown in the phone bottom bar. */
function nca_member_nav(): array {
	$items = array(
		array( 'slug' => 'home', 'label' => 'Home', 'url' => '/home', 'icon' => 'layout-dashboard' ),
		array( 'slug' => 'book', 'label' => 'Book', 'url' => '/book', 'icon' => 'flag', 'module' => 'golf' ),
		array( 'slug' => 'my-guests', 'label' => 'My guests', 'url' => '/my-guests', 'icon' => 'users', 'module' => 'guests' ),
		array( 'slug' => 'profile', 'label' => 'Profile', 'url' => '/profile', 'icon' => 'circle-user' ),
		array( 'slug' => 'help', 'label' => 'Help', 'url' => '/help', 'icon' => 'life-buoy' ),
	);
	return array_values(
		array_filter(
			$items,
			static fn( $i ) => empty( $i['module'] ) || nca_module_on( $i['module'] )
		)
	);
}

/** Menu items, each with the capability that shows it. */
function nca_nav(): array {
	$items = array(
		array( 'slug' => 'staff', 'label' => 'Dashboard', 'url' => '/dashboard', 'icon' => 'layout-dashboard', 'caps' => array( 'nca_book_for_others' ) ),
		array( 'slug' => 'desk', 'label' => 'Today', 'url' => '/desk', 'icon' => 'sun', 'caps' => array( 'nca_desk_signin' ) ),
		array( 'slug' => 'staff-visitors', 'label' => 'Front desk', 'url' => '/visitors', 'icon' => 'door-open', 'caps' => array( 'nca_desk_signin' ) ),
		array( 'slug' => 'staff-tee-sheet', 'label' => 'Tee sheet', 'url' => '/tee-sheet', 'icon' => 'calendar-days', 'caps' => array( 'nca_view_sheet' ), 'module' => 'golf' ),
		array( 'slug' => 'staff-guests', 'label' => 'Guests', 'url' => '/guests', 'icon' => 'users', 'caps' => array( 'nca_view_visitors' ), 'module' => 'guests' ),
		array( 'slug' => 'staff-suppliers', 'label' => 'Suppliers', 'url' => '/suppliers', 'icon' => 'truck', 'caps' => array( 'nca_view_visitors' ), 'module' => 'suppliers' ),
		array( 'slug' => 'staff-accommodation', 'label' => 'Accommodation', 'short' => 'Stays', 'url' => '/accommodation', 'icon' => 'bed', 'caps' => array( 'nca_view_visitors' ), 'module' => 'accommodation' ),
		array( 'slug' => 'staff-reciprocal', 'label' => 'Reciprocal Members', 'short' => 'Reciprocal', 'url' => '/reciprocal', 'icon' => 'handshake', 'caps' => array( 'nca_manage_reciprocal' ), 'module' => 'reciprocal' ),
		array( 'slug' => 'staff-clubs', 'label' => 'Clubs', 'url' => '/clubs', 'icon' => 'building-2', 'caps' => array( 'nca_view_visitors' ), 'module' => 'reciprocal' ),
		array( 'slug' => 'staff-members', 'label' => 'Members', 'url' => '/members', 'icon' => 'user-round', 'caps' => array( 'nca_manage_members' ) ),
		array( 'slug' => 'staff-staff', 'label' => 'Staff', 'url' => '/team', 'icon' => 'shield-check', 'caps' => array( 'nca_manage_staff' ) ),
		array( 'slug' => 'staff-reports', 'label' => 'Reports', 'url' => '/reports', 'icon' => 'chart-column', 'caps' => array( 'nca_view_reports' ), 'module' => 'reports' ),
		array( 'slug' => 'staff-settings', 'label' => 'Settings', 'url' => '/settings', 'icon' => 'settings', 'caps' => array( 'nca_manage_settings' ) ),
		array( 'slug' => 'staff-sms-logs', 'label' => 'Message logs', 'short' => 'Messages', 'url' => '/sms-logs', 'icon' => 'message-square-text', 'caps' => array( 'nca_view_logs' ) ),
		array( 'slug' => 'staff-audit-logs', 'label' => 'Audit log', 'short' => 'Audit', 'url' => '/audit-logs', 'icon' => 'scroll-text', 'caps' => array( 'nca_view_logs' ) ),
		array( 'slug' => 'book', 'label' => 'Book for myself', 'short' => 'Book', 'url' => '/book', 'icon' => 'flag', 'caps' => array( 'nca_book_for_others' ), 'module' => 'golf' ),
		array( 'slug' => 'help', 'label' => 'Help', 'url' => '/help', 'icon' => 'life-buoy', 'caps' => array( 'read' ) ),
	);
	return array_values(
		array_filter(
			$items,
			static function ( $i ) {
				if ( ! empty( $i['module'] ) && ! nca_module_on( $i['module'] ) ) {
					return false;
				}
				foreach ( $i['caps'] as $cap ) {
					if ( current_user_can( $cap ) ) {
						return true;
					}
				}
				return false;
			}
		)
	);
}

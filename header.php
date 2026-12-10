<?php defined( 'ABSPATH' ) || exit; ?>
<!doctype html>
<html <?php language_attributes(); ?> class="h-full scroll-smooth">
<head>
<meta charset="<?php bloginfo( 'charset' ); ?>">
<meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
<meta name="theme-color" content="#1d8fe1">
<meta name="color-scheme" content="light dark">
<meta name="mobile-web-app-capable" content="yes">
<meta name="apple-mobile-web-app-capable" content="yes">
<meta name="apple-mobile-web-app-title" content="Nyeri Golf">
<meta name="apple-mobile-web-app-status-bar-style" content="default">
<meta name="format-detection" content="telephone=no">
<link rel="manifest" href="<?php echo esc_url( home_url( '/?ngb_asset=manifest' ) ); ?>">
<link rel="icon" href="<?php echo esc_url( get_theme_file_uri( 'assets/icons/favicon.png' ) ); ?>" type="image/png">
<link rel="apple-touch-icon" href="<?php echo esc_url( get_theme_file_uri( 'assets/icons/apple-touch-icon.png' ) ); ?>">
<?php wp_head(); ?>
</head>
<body class="min-h-dvh bg-mist font-sans text-ink antialiased print:bg-white">
<?php wp_body_open(); ?>
<?php get_template_part( 'template-parts/layout/sprite' ); ?>
<div class="pointer-events-none fixed inset-0 -z-10 overflow-hidden print:hidden" aria-hidden="true">
	<div class="absolute -left-32 -top-32 size-[28rem] rounded-full bg-brand-200/60 blur-3xl"></div>
	<div class="absolute -right-24 top-1/3 size-[26rem] rounded-full bg-fairway-200/50 blur-3xl"></div>
	<div class="absolute -bottom-40 left-1/4 size-[30rem] rounded-full bg-brand-100/80 blur-3xl"></div>
</div>

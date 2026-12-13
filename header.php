<?php defined( 'ABSPATH' ) || exit; ?>
<?php
$nca_icon_file  = get_theme_file_path( 'assets/icons/favicon.png' );
$nca_apple_file = get_theme_file_path( 'assets/icons/apple-touch-icon.png' );
$nca_icon_v     = is_readable( $nca_icon_file ) ? (string) filemtime( $nca_icon_file ) : NCA_THEME_VERSION;
$nca_apple_v    = is_readable( $nca_apple_file ) ? (string) filemtime( $nca_apple_file ) : NCA_THEME_VERSION;
?>
<!doctype html>
<html <?php language_attributes(); ?> class="h-full scroll-smooth">
<head>
<meta charset="<?php bloginfo( 'charset' ); ?>">
<meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
<meta name="theme-color" content="#0f6145">
<meta name="color-scheme" content="light dark">
<meta name="mobile-web-app-capable" content="yes">
<meta name="apple-mobile-web-app-capable" content="yes">
<meta name="apple-mobile-web-app-title" content="Nyeri Club">
<meta name="description" content="Nyeri Club app: tee times, guest visits, the gate desk and club records.">
<meta name="apple-mobile-web-app-status-bar-style" content="black-translucent">
<meta name="format-detection" content="telephone=no">
<link rel="manifest" href="<?php echo esc_url( add_query_arg( 'v', NCA_THEME_VERSION, home_url( '/?nca_asset=manifest' ) ) ); ?>">
<link rel="icon" href="<?php echo esc_url( add_query_arg( 'v', $nca_icon_v, get_theme_file_uri( 'assets/icons/favicon.png' ) ) ); ?>" type="image/png">
<link rel="apple-touch-icon" sizes="180x180" href="<?php echo esc_url( add_query_arg( 'v', $nca_apple_v, get_theme_file_uri( 'assets/icons/apple-touch-icon.png' ) ) ); ?>">
<?php wp_head(); ?>
</head>
<body class="min-h-dvh bg-mist font-sans text-ink antialiased print:bg-white">
<?php wp_body_open(); ?>
<?php get_template_part( 'template-parts/layout/sprite' ); ?>
<div class="nca-aurora print:hidden" aria-hidden="true"></div>
<div class="nca-grain print:hidden" aria-hidden="true"></div>

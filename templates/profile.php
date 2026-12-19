<?php
/** Full profile page. The same form as the profile sheet, on its own page. */
defined( 'ABSPATH' ) || exit;
get_header();
$user = wp_get_current_user();
nca_page_open( 'profile', 'Profile', 'Your details and how we reach you' );
?>
<div x-data="profileModal" x-init="show()" class="grid gap-5">
	<section class="<?php nca_class( 'card_pad' ); ?>">
		<div class="mb-5 flex items-center justify-between gap-3">
			<div>
				<h1 class="text-xl font-bold tracking-tight"><?php echo esc_html( trim( $user->first_name . ' ' . $user->last_name ) ?: $user->display_name ); ?></h1>
				<p class="text-sm text-slate-500"><?php echo esc_html( NCA\Core\Roles::label( $user ) ); ?></p>
			</div>
			<a href="<?php echo esc_url( NCA\Core\Roles::home_for( $user ) ); ?>" class="<?php nca_class( 'soft', 'sm' ); ?>"><?php nca_icon( 'layout-dashboard', 'size-4' ); ?>Home</a>
		</div>
		<?php get_template_part( 'template-parts/profile-body' ); ?>
	</section>
</div>
<?php
nca_page_close( 'profile' );
get_footer();

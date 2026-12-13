<?php defined( 'ABSPATH' ) || exit; ?>
		<?php get_template_part( 'template-parts/site-footer' ); ?>
	</main>
	<?php get_template_part( 'template-parts/layout/member-mobile-menu', null, array( 'active' => $args['active'] ?? '' ) ); ?>
</div>
<?php get_template_part( 'template-parts/modals/profile' ); ?>

<?php
defined( 'ABSPATH' ) || exit;
get_header();
get_template_part( 'template-parts/layout/staff-open', null, array( 'active' => 'staff-reciprocal', 'title' => 'Reciprocal members', 'subtitle' => 'Visitors from other clubs. They do not sign in.' ) );
?>
<p class="mb-4 text-sm text-slate-500">Every visitor belongs to a reciprocating club. <a class="font-semibold text-brand-600" href="<?php echo esc_url( home_url( '/clubs' ) ); ?>">Open Clubs</a> to add a club or one of its members.</p>
<?php
get_template_part( 'template-parts/people-list', null, array( 'type' => 'reciprocal', 'filter' => false, 'can_add' => false, 'read_only' => true ) );
get_template_part( 'template-parts/layout/staff-close', null, array( 'active' => 'staff-reciprocal' ) );
get_footer();

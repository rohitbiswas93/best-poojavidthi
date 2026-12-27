<?php
/**
 * Temple listing: search box, type + state filters and the card grid.
 *
 * Arguments (via get_template_part()'s $args):
 *  - `query`   WP_Query of temples (default: all temples).
 *  - `filters` bool, show the search box and filter pills (default true).
 *
 * @package PoojaVidhi
 */

defined( 'ABSPATH' ) || exit;

$pv_args  = wp_parse_args(
	isset( $args ) && is_array( $args ) ? $args : array(),
	array(
		'query'   => null,
		'filters' => true,
	)
);
$pv_query = $pv_args['query'] instanceof WP_Query ? $pv_args['query'] : PV_Temples::query();

if ( ! $pv_query->have_posts() ) {
	echo '<p class="pg-empty">' . esc_html__( 'No temples have been added yet.', 'pooja-vidhi' ) . '</p>';
	return;
}

$pv_types  = get_terms( array( 'taxonomy' => PV_Temples::TAX_TYPE, 'hide_empty' => true ) );
$pv_states = get_terms( array( 'taxonomy' => PV_Temples::TAX_STATE, 'hide_empty' => true ) );
$pv_types  = is_wp_error( $pv_types ) ? array() : $pv_types;
$pv_states = is_wp_error( $pv_states ) ? array() : $pv_states;
?>
<div data-filter-group>
	<?php if ( $pv_args['filters'] ) : ?>
		<div class="pv-search" data-reveal="up">
			<?php echo pv_icon( 'search', '', 18 ); // phpcs:ignore WordPress.Security.EscapeOutput ?>
			<input type="search" class="form-control" data-filter-search placeholder="<?php esc_attr_e( 'Search temple, city, deity...', 'pooja-vidhi' ); ?>" aria-label="<?php esc_attr_e( 'Search temples', 'pooja-vidhi' ); ?>">
		</div>
		<?php if ( $pv_types ) : ?>
			<div class="pv-pills" role="group" aria-label="<?php esc_attr_e( 'Filter by temple type', 'pooja-vidhi' ); ?>" data-reveal="up">
				<button type="button" class="pv-pill is-active" data-filter="all" aria-pressed="true"><?php esc_html_e( 'All', 'pooja-vidhi' ); ?></button>
				<?php foreach ( $pv_types as $pv_type ) : ?>
					<button type="button" class="pv-pill" data-filter="<?php echo esc_attr( $pv_type->slug ); ?>" aria-pressed="false"><?php echo esc_html( $pv_type->name ); ?> <span class="pv-pill__count"><?php echo esc_html( (string) $pv_type->count ); ?></span></button>
				<?php endforeach; ?>
			</div>
		<?php endif; ?>
	<?php endif; ?>

	<div class="row g-4">
		<?php
		while ( $pv_query->have_posts() ) {
			$pv_query->the_post();
			get_template_part( 'template-parts/temple/card' );
		}
		wp_reset_postdata();
		?>
	</div>
	<p class="pg-empty" data-filter-empty hidden><?php esc_html_e( 'No temples match your search.', 'pooja-vidhi' ); ?></p>
</div>

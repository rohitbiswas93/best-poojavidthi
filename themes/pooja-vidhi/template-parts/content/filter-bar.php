<?php
/**
 * Archive filter: deity + pooja type (plain GET form, works without JS).
 *
 * @package PoojaVidhi
 */

defined( 'ABSPATH' ) || exit;

$pv_filters = array(
	PV_Post_Type::TAX_DEITY => __( 'All deities', 'pooja-vidhi' ),
	PV_Post_Type::TAX_TYPE  => __( 'All pooja types', 'pooja-vidhi' ),
);
?>
<form class="pv-filter" method="get" action="<?php echo esc_url( pv_archive_url() ); ?>">
	<div class="row g-3 align-items-end">
		<?php foreach ( $pv_filters as $pv_tax => $pv_all ) : ?>
			<?php
			$pv_terms = get_terms( array( 'taxonomy' => $pv_tax, 'hide_empty' => true ) );
			$pv_cur   = (string) get_query_var( $pv_tax );
			if ( is_wp_error( $pv_terms ) || ! $pv_terms ) {
				continue;
			}
			?>
			<div class="col-sm-6 col-lg-4">
				<label class="form-label" for="pv-f-<?php echo esc_attr( $pv_tax ); ?>"><?php echo esc_html( get_taxonomy( $pv_tax )->labels->singular_name ); ?></label>
				<select class="form-select" id="pv-f-<?php echo esc_attr( $pv_tax ); ?>" name="<?php echo esc_attr( $pv_tax ); ?>">
					<option value=""><?php echo esc_html( $pv_all ); ?></option>
					<?php foreach ( $pv_terms as $pv_term ) : ?>
						<option value="<?php echo esc_attr( $pv_term->slug ); ?>"<?php selected( $pv_cur, $pv_term->slug ); ?>><?php echo esc_html( $pv_term->name ); ?></option>
					<?php endforeach; ?>
				</select>
			</div>
		<?php endforeach; ?>
		<div class="col-12 col-lg-4 d-flex gap-2 mobile-filter">
			<button type="submit" class="btn btn-saffron"><?php esc_html_e( 'Filter', 'pooja-vidhi' ); ?></button>
			<a class="btn btn-outline-saffron" href="<?php echo esc_url( pv_archive_url() ); ?>"><?php esc_html_e( 'Reset', 'pooja-vidhi' ); ?></a>
		</div>
	</div>
</form>

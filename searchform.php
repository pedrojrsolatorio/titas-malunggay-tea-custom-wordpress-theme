<?php
/**
 * Search form.
 *
 * @package Titas_Malunggay_Tea
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>

<form role="search" method="get" class="search-form" action="<?php echo esc_url( home_url( '/' ) ); ?>">
	<label class="screen-reader-text" for="s"><?php esc_html_e( 'Search for:', 'titas-malunggay-tea' ); ?></label>
	<input type="search" id="s" name="s" value="<?php echo esc_attr( get_search_query() ); ?>" placeholder="<?php esc_attr_e( 'Search…', 'titas-malunggay-tea' ); ?>">
	<button type="submit" class="btn btn-primary"><?php esc_html_e( 'Search', 'titas-malunggay-tea' ); ?></button>
</form>

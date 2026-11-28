<?php
/**
 * Search form.
 *
 * @package Turn_Da_Page
 */

?>
<form role="search" method="get" class="search-form" action="<?php echo esc_url( home_url( '/' ) ); ?>">
	<label class="screen-reader-text" for="s"><?php esc_html_e( 'Search for:', 'turn-da-page' ); ?></label>
	<input type="search" id="s" class="search-field" name="s" placeholder="<?php esc_attr_e( 'Search…', 'turn-da-page' ); ?>" value="<?php echo esc_attr( get_search_query() ); ?>">
	<button type="submit" class="search-submit"><?php esc_html_e( 'Search', 'turn-da-page' ); ?></button>
</form>

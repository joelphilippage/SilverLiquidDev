<?php
/**
 * No results / empty state.
 *
 * @package Turn_Da_Page
 */

?>
<div class="empty-state">
	<?php if ( is_search() ) : ?>
		<h2><?php esc_html_e( 'Nothing matched that search', 'turn-da-page' ); ?></h2>
		<p><?php esc_html_e( 'Try a different keyword, or browse the topics from the menu.', 'turn-da-page' ); ?></p>
		<?php get_search_form(); ?>
	<?php else : ?>
		<h2><?php esc_html_e( 'No posts here yet', 'turn-da-page' ); ?></h2>
		<p><?php esc_html_e( 'Check back soon — there is writing on the way.', 'turn-da-page' ); ?></p>
	<?php endif; ?>
</div>

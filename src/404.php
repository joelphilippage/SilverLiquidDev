<?php
/**
 * 404 template.
 *
 * @package Turn_Da_Page
 */

get_header();
?>

<div class="wrap wrap--narrow">
	<div class="empty-state">
		<span class="eyebrow"><?php esc_html_e( 'Error 404', 'turn-da-page' ); ?></span>
		<h1 class="section-title--bar" style="font-size:clamp(2rem,8vw,3.5rem);">404 — <?php esc_html_e( 'Page not found', 'turn-da-page' ); ?></h1>
		<p><?php esc_html_e( 'That page may have moved or never existed.', 'turn-da-page' ); ?></p>
		<p style="margin-top:1.4rem;">
			<a class="btn btn--primary" href="<?php echo esc_url( home_url( '/' ) ); ?>">
				<?php esc_html_e( 'Back to home', 'turn-da-page' ); ?> <?php echo turn_da_page_icon( 'arrow' ); // phpcs:ignore ?>
			</a>
		</p>
		<div style="max-width:420px;margin:2rem auto 0;">
			<?php get_search_form(); ?>
		</div>
	</div>
</div>

<?php
get_footer();

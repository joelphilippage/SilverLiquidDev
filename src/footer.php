<?php
/**
 * Footer template.
 *
 * @package Turn_Da_Page
 */

?>
	</main><!-- #wp--skip-link--target -->

	<footer class="site-footer">
		<div class="wrap footer-inner">
			<div class="footer-brand">
				<?php bloginfo( 'name' ); ?>
			</div>

			<div class="footer-social">
				<?php
				foreach ( turn_da_page_social_links() as $key => $social ) {
					printf(
						'<a href="%1$s" aria-label="%2$s" rel="noopener"%4$s>%3$s</a>',
						esc_url( $social['url'] ),
						esc_attr( $social['label'] ),
						turn_da_page_icon( $key ), // phpcs:ignore
						( 'rss' === $key ? '' : ' target="_blank"' )
					);
				}
				?>
			</div>
		</div>
		<div class="footer-note">
			© <?php echo esc_html( gmdate( 'Y' ) ); ?> <?php bloginfo( 'name' ); ?>
		</div>
	</footer>
</div><!-- .site -->

<?php wp_footer(); ?>
</body>
</html>

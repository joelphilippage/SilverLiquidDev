<?php
/**
 * Post card used in listings.
 *
 * @package Turn_Da_Page
 */

?>
<article <?php post_class( 'card' ); ?>>
	<div class="card-meta">
		<?php turn_da_page_primary_category(); ?>
		<time datetime="<?php echo esc_attr( get_the_date( 'c' ) ); ?>"><?php echo esc_html( get_the_date( 'M j, Y' ) ); ?></time>
		<span class="sep" aria-hidden="true">·</span>
		<span><?php echo esc_html( turn_da_page_reading_time() ); ?> <?php esc_html_e( 'min read', 'turn-da-page' ); ?></span>
	</div>

	<h3 class="card-title">
		<a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
	</h3>

	<p class="card-excerpt"><?php echo esc_html( wp_trim_words( get_the_excerpt(), 30, '…' ) ); ?></p>

	<div class="card-foot">
		<a class="read-more" href="<?php the_permalink(); ?>" aria-label="<?php echo esc_attr( sprintf( /* translators: %s: post title. */ __( 'Read %s', 'turn-da-page' ), get_the_title() ) ); ?>">
			<?php esc_html_e( 'Read more', 'turn-da-page' ); ?> <?php echo turn_da_page_icon( 'arrow' ); // phpcs:ignore ?>
		</a>
	</div>
</article>

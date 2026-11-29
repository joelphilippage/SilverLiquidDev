<?php
/**
 * Compact card for the front-page Featured section.
 *
 * Follows the Post Cards options (category, date, link text).
 *
 * @package Turn_Da_Page
 */

$show_category = turn_da_page_card_option( 'show_category' );
$show_date     = turn_da_page_card_option( 'show_date' );
$link_text     = turn_da_page_card_option( 'link_text' );
$store_links   = turn_da_page_get_store_links();
?>
<article <?php post_class( 'feature-card' ); ?>>
	<?php if ( has_post_thumbnail() ) : ?>
		<a class="feature-media" href="<?php the_permalink(); ?>" tabindex="-1" aria-hidden="true">
			<?php the_post_thumbnail( 'medium_large', array( 'alt' => '' ) ); ?>
		</a>
	<?php endif; ?>

	<div class="feature-body">
		<?php if ( $show_category || $show_date ) : ?>
			<div class="card-meta">
				<?php
				if ( $show_category ) {
					turn_da_page_primary_category();
				}
				if ( $show_date ) {
					printf(
						'<time datetime="%1$s">%2$s</time>',
						esc_attr( get_the_date( 'c' ) ),
						esc_html( get_the_date( 'M j, Y' ) )
					);
				}
				?>
			</div>
		<?php endif; ?>

		<h3 class="feature-title"><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h3>

		<p class="feature-excerpt"><?php echo esc_html( wp_trim_words( get_the_excerpt(), 24, '…' ) ); ?></p>

		<?php if ( '' !== $link_text || '' !== $store_links ) : ?>
		<div class="feature-foot">
			<?php if ( '' !== $link_text ) : ?>
			<a class="feature-link" href="<?php the_permalink(); ?>" aria-label="<?php echo esc_attr( $link_text . ': ' . get_the_title() ); ?>">
				<?php echo esc_html( $link_text ); ?> <?php echo turn_da_page_icon( 'arrow' ); // phpcs:ignore ?>
			</a>
			<?php endif; ?>
			<?php echo $store_links; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Escaped when built. ?>
		</div>
		<?php endif; ?>
	</div>
</article>

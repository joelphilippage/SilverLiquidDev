<?php
/**
 * Post card used in listings.
 *
 * Which parts are shown is controlled under Appearance > Customize > Post Cards.
 *
 * @package Turn_Da_Page
 */

$show_category = turn_da_page_card_option( 'show_category' );
$show_date     = turn_da_page_card_option( 'show_date' );
$show_reading  = turn_da_page_show_reading_time();
$show_image    = turn_da_page_card_option( 'show_image' ) && has_post_thumbnail();
$link_text     = turn_da_page_card_option( 'link_text' );
$store_links   = turn_da_page_get_store_links();

$meta_parts = array();
if ( $show_date ) {
	$meta_parts[] = sprintf(
		'<time datetime="%1$s">%2$s</time>',
		esc_attr( get_the_date( 'c' ) ),
		esc_html( get_the_date( 'M j, Y' ) )
	);
}
if ( $show_reading ) {
	$meta_parts[] = '<span>' . esc_html( turn_da_page_reading_time() ) . ' ' . esc_html__( 'min read', 'turn-da-page' ) . '</span>';
}
?>
<article <?php post_class( $show_image ? 'card card--media' : 'card' ); ?>>
	<?php if ( $show_image ) : ?>
		<a class="card-media" href="<?php the_permalink(); ?>" tabindex="-1" aria-hidden="true">
			<?php the_post_thumbnail( 'medium_large', array( 'alt' => '' ) ); ?>
		</a>
	<?php endif; ?>

	<div class="card-body">
		<?php if ( $show_category || $meta_parts ) : ?>
			<div class="card-meta">
				<?php
				if ( $show_category ) {
					turn_da_page_primary_category();
				}
				echo implode( '<span class="sep" aria-hidden="true">·</span>', $meta_parts ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Parts are escaped above.
				?>
			</div>
		<?php endif; ?>

		<h3 class="card-title">
			<a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
		</h3>

		<p class="card-excerpt"><?php echo esc_html( wp_trim_words( get_the_excerpt(), 30, '…' ) ); ?></p>

		<?php if ( '' !== $link_text || '' !== $store_links ) : ?>
			<div class="card-foot">
				<?php echo $store_links; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Escaped when built. ?>
				<?php if ( '' !== $link_text ) : ?>
				<a class="read-more" href="<?php the_permalink(); ?>" aria-label="<?php echo esc_attr( $link_text . ': ' . get_the_title() ); ?>">
					<?php echo esc_html( $link_text ); ?> <?php echo turn_da_page_icon( 'arrow' ); // phpcs:ignore ?>
				</a>
				<?php endif; ?>
			</div>
		<?php endif; ?>
	</div>
</article>

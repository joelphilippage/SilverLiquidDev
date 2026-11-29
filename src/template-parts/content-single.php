<?php
/**
 * Single post content.
 *
 * @package Turn_Da_Page
 */

?>
<article <?php post_class( 'article' ); ?>>
	<header class="article-header">
		<div class="article-meta">
			<?php turn_da_page_primary_category(); ?>
			<span class="sep" aria-hidden="true">·</span>
			<time datetime="<?php echo esc_attr( get_the_date( 'c' ) ); ?>"><?php echo esc_html( get_the_date( 'F j, Y' ) ); ?></time>
			<?php if ( turn_da_page_show_reading_time() ) : ?>
				<span class="sep" aria-hidden="true">·</span>
				<span><?php echo esc_html( turn_da_page_reading_time() ); ?> <?php esc_html_e( 'min read', 'turn-da-page' ); ?></span>
			<?php endif; ?>
		</div>
		<h1 class="section-title--bar"><?php the_title(); ?></h1>
		<?php echo turn_da_page_get_store_links(); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Escaped when built. ?>
	</header>

	<?php if ( has_post_thumbnail() ) : ?>
		<figure class="featured-media">
			<?php the_post_thumbnail( 'large' ); ?>
		</figure>
	<?php endif; ?>

	<div class="prose">
		<?php
		the_content();

		wp_link_pages(
			array(
				'before' => '<div class="page-links">' . esc_html__( 'Pages:', 'turn-da-page' ),
				'after'  => '</div>',
			)
		);
		?>
	</div>

	<?php
	$tags = get_the_tags();
	if ( $tags ) :
		?>
		<div class="tags-row">
			<?php foreach ( $tags as $post_tag ) : ?>
				<a class="pill" href="<?php echo esc_url( get_tag_link( $post_tag->term_id ) ); ?>">#<?php echo esc_html( $post_tag->name ); ?></a>
			<?php endforeach; ?>
		</div>
	<?php endif; ?>
</article>

<?php
$prev_post = get_previous_post();
$next_post = get_next_post();
if ( $prev_post || $next_post ) :
	?>
	<nav class="post-nav" aria-label="<?php esc_attr_e( 'Post navigation', 'turn-da-page' ); ?>">
		<?php if ( $prev_post ) : ?>
			<a class="prev" href="<?php echo esc_url( get_permalink( $prev_post ) ); ?>">
				<span class="label">← <?php esc_html_e( 'Previous', 'turn-da-page' ); ?></span>
				<span class="title"><?php echo esc_html( get_the_title( $prev_post ) ); ?></span>
			</a>
		<?php else : ?>
			<span></span>
		<?php endif; ?>

		<?php if ( $next_post ) : ?>
			<a class="next" href="<?php echo esc_url( get_permalink( $next_post ) ); ?>">
				<span class="label"><?php esc_html_e( 'Next', 'turn-da-page' ); ?> →</span>
				<span class="title"><?php echo esc_html( get_the_title( $next_post ) ); ?></span>
			</a>
		<?php endif; ?>
	</nav>
	<?php
endif;

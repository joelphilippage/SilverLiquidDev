<?php
/**
 * Main index / blog listing.
 *
 * @package Turn_Da_Page
 */

get_header();
?>

<div class="wrap">
	<header class="page-hero">
		<span class="eyebrow"><?php esc_html_e( 'News', 'turn-da-page' ); ?></span>
		<h1 class="section-title--bar">
			<?php
			if ( is_home() && ! is_front_page() ) {
				single_post_title();
			} else {
				esc_html_e( 'Blog', 'turn-da-page' );
			}
			?>
		</h1>
		<p><?php esc_html_e( 'News, devlogs, and behind-the-scenes updates from the studio.', 'turn-da-page' ); ?></p>
	</header>

	<div class="layout-with-sidebar">
		<div class="content-area">
			<div class="post-list">
				<?php
				if ( have_posts() ) :
					while ( have_posts() ) :
						the_post();
						get_template_part( 'template-parts/content' );
					endwhile;
				else :
					get_template_part( 'template-parts/content', 'none' );
				endif;
				?>
			</div>

			<?php
			the_posts_pagination(
				array(
					'mid_size'  => 1,
					'prev_text' => '←',
					'next_text' => '→',
				)
			);
			?>
		</div>

		<?php get_sidebar(); ?>
	</div>
</div>

<?php
get_footer();

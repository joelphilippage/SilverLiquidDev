<?php
/**
 * Front page template.
 *
 * @package Turn_Da_Page
 */

get_header();

if ( ! is_home() ) :
	// A static page is set as the front page — render its content (mirrors page.php).
	if ( has_header_image() ) {
		echo '<div class="header-media wrap">';
		the_header_image_tag( array( 'class' => 'header-image' ) );
		echo '</div>';
	}
	?>
	<div class="<?php echo esc_attr( turn_da_page_content_wrap_class() ); ?>">
		<?php
		while ( have_posts() ) :
			the_post();
			?>
			<article <?php post_class( 'article' ); ?>>
				<header class="article-header">
					<h1><?php the_title(); ?></h1>
				</header>

				<?php if ( has_post_thumbnail() ) : ?>
					<figure class="featured-media"><?php the_post_thumbnail( 'large' ); ?></figure>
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
			</article>

			<?php
			if ( comments_open() || get_comments_number() ) {
				comments_template();
			}
		endwhile;
		?>
	</div>
	<?php
	get_footer();
	return;
endif;
?>

<section class="hero wrap">
	<div class="intro-grid<?php echo has_header_image() ? '' : ' intro-grid--single'; ?>">
		<div class="hero-copy">
			<?php
			$display_name = get_bloginfo( 'name' );
			$tagline      = get_bloginfo( 'description' );
			?>
			<h1 class="hero-name"><?php echo esc_html( $display_name ); ?></h1>
			<p class="hero-tag">
				<?php
				echo $tagline
					? esc_html( $tagline )
					: esc_html__( 'An independent game studio. News, devlogs, and updates on what we are making.', 'turn-da-page' );
				?>
			</p>
			<?php
			$front_section = turn_da_page_front_section();
			$show_hero_btn = (bool) get_theme_mod( 'turn_da_page_front_show_hero_button', false );
			$social        = turn_da_page_social_links();
			if ( $show_hero_btn || isset( $social['github'] ) ) :
				?>
				<div class="hero-actions">
					<?php if ( $show_hero_btn ) : ?>
						<a class="btn btn--primary" href="#latest">
							<?php echo esc_html( $front_section['heading'] ); ?> <?php echo turn_da_page_icon( 'arrow' ); // phpcs:ignore ?>
						</a>
					<?php endif; ?>
					<?php if ( isset( $social['github'] ) ) : ?>
						<a class="btn" href="<?php echo esc_url( $social['github']['url'] ); ?>" target="_blank" rel="noopener">
							<?php echo turn_da_page_icon( 'github' ); // phpcs:ignore ?> GitHub
						</a>
					<?php endif; ?>
				</div>
			<?php endif; ?>
		</div>

		<?php if ( has_header_image() ) : ?>
			<div class="hero-visual">
				<?php the_header_image_tag( array( 'class' => 'header-image' ) ); ?>
			</div>
		<?php endif; ?>
	</div>
</section>

<?php
// Topics row (category tags), optional under Theme Options.
$cats = ! get_theme_mod( 'turn_da_page_front_show_topics', false ) ? array() : get_categories(
	array(
		'orderby'    => 'count',
		'order'      => 'DESC',
		'number'     => 12,
		'hide_empty' => true,
	)
);
if ( ! empty( $cats ) ) :
	?>
	<section class="section wrap" aria-label="<?php esc_attr_e( 'Topics', 'turn-da-page' ); ?>">
		<div class="section-head">
			<div>
				<h2><?php esc_html_e( 'Topics', 'turn-da-page' ); ?></h2>
			</div>
		</div>
		<div class="stack-tags">
			<?php foreach ( $cats as $category ) : ?>
				<a href="<?php echo esc_url( get_category_link( $category->term_id ) ); ?>">
					<?php echo esc_html( $category->name ); ?>
				</a>
			<?php endforeach; ?>
		</div>
	</section>
	<?php
endif;
?>

<section class="section wrap" id="latest">
	<div class="section-head">
		<div>
			<h2><?php echo esc_html( $front_section['heading'] ); ?></h2>
		</div>
	</div>

	<div class="post-list">
		<?php
		$latest_args = array(
			'post_type'           => 'post',
			'posts_per_page'      => 6,
			'ignore_sticky_posts' => true,
		);
		if ( $front_section['cat'] ) {
			$latest_args['cat'] = $front_section['cat'];
		}
		$latest = new WP_Query( $latest_args );

		if ( $latest->have_posts() ) :
			while ( $latest->have_posts() ) :
				$latest->the_post();
				get_template_part( 'template-parts/content' );
			endwhile;
			wp_reset_postdata();
		else :
			get_template_part( 'template-parts/content', 'none' );
		endif;
		?>
	</div>

	<div class="section-more">
		<a class="btn btn--primary" href="<?php echo esc_url( $front_section['link'] ); ?>">
			<?php echo esc_html( $front_section['link_text'] ); ?> <?php echo turn_da_page_icon( 'arrow' ); // phpcs:ignore ?>
		</a>
	</div>
</section>

<?php
get_footer();

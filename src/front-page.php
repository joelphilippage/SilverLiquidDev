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
					<h1 class="section-title--bar"><?php the_title(); ?></h1>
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

<?php
$front_section = turn_da_page_front_section();
$hero_heading  = turn_da_page_hero_option( 'hero_heading' );
$hero_heading  = '' !== $hero_heading ? $hero_heading : get_bloginfo( 'name' );
$hero_accent   = turn_da_page_hero_option( 'hero_highlight' );
$hero_text     = turn_da_page_hero_option( 'hero_text' );
if ( '' === $hero_text ) {
	$hero_text = get_bloginfo( 'description' );
	$hero_text = $hero_text ? esc_html( $hero_text ) : esc_html__( 'An independent game studio. News, devlogs, and updates on what we are making.', 'turn-da-page' );
}
$hero_logo     = turn_da_page_hero_option( 'hero_show_logo' ) ? turn_da_page_brand_image( 'hero-logo-image', 192 ) : '';
$show_hero_btn = (bool) get_theme_mod( 'turn_da_page_front_show_hero_button', true );
$hero_btn_text = turn_da_page_hero_option( 'hero_button_text' );
/* translators: %s: front-page posts heading, e.g. "Latest Games". */
$hero_btn_text = '' !== $hero_btn_text ? $hero_btn_text : sprintf( __( 'Explore %s', 'turn-da-page' ), $front_section['heading'] );
$hero_btn_icon = turn_da_page_hero_option( 'hero_button_icon' );
$hero_cta      = turn_da_page_hero_option( 'hero_show_cta' ) ? turn_da_page_cta() : null;
$social        = turn_da_page_social_links();
?>
<section class="hero hero--<?php echo esc_attr( turn_da_page_hero_option( 'hero_font' ) ); ?>">
	<div class="wrap hero-inner">
		<?php if ( $hero_logo ) : ?>
			<div class="hero-logo"><?php echo $hero_logo; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Built from escaped parts. ?></div>
		<?php endif; ?>

		<h1 class="hero-name">
			<?php echo esc_html( $hero_heading ); ?>
			<?php if ( '' !== $hero_accent ) : ?>
				<span class="hero-highlight"><?php echo esc_html( $hero_accent ); ?></span>
			<?php endif; ?>
		</h1>

		<p class="hero-tag"><?php echo wp_kses_post( $hero_text ); ?></p>

		<?php if ( $show_hero_btn || $hero_cta || isset( $social['github'] ) ) : ?>
			<div class="hero-actions">
				<?php if ( $show_hero_btn ) : ?>
					<a class="btn btn--hero" href="#latest">
						<?php echo $hero_btn_icon ? turn_da_page_icon( $hero_btn_icon ) : ''; // phpcs:ignore ?>
						<span><?php echo esc_html( $hero_btn_text ); ?></span>
					</a>
				<?php endif; ?>
				<?php
				if ( $hero_cta ) {
					turn_da_page_cta_button( $hero_cta, 'btn btn--hero-alt' );
				}
				?>
				<?php if ( isset( $social['github'] ) ) : ?>
					<a class="btn btn--hero-alt" href="<?php echo esc_url( $social['github']['url'] ); ?>" target="_blank" rel="noopener">
						<?php echo turn_da_page_icon( 'github' ); // phpcs:ignore ?> <span>GitHub</span>
					</a>
				<?php endif; ?>
			</div>
		<?php endif; ?>
	</div>
</section>

<?php
// Featured posts, picked under Customize > Featured Posts.
$featured = turn_da_page_featured_posts();
if ( $featured ) :
	$featured_note = trim( (string) get_theme_mod( 'turn_da_page_featured_note', '' ) );
	?>
	<section class="section wrap featured">
		<div class="section-head">
			<h2 class="section-title--bar"><?php echo esc_html( get_theme_mod( 'turn_da_page_featured_heading', __( 'Featured', 'turn-da-page' ) ) ); ?></h2>
			<?php if ( '' !== $featured_note ) : ?>
				<p class="featured-note"><?php echo esc_html( str_replace( '%d', (string) count( $featured ), $featured_note ) ); ?></p>
			<?php endif; ?>
		</div>
		<div class="feature-grid">
			<?php
			global $post;
			foreach ( $featured as $post ) : // phpcs:ignore WordPress.WP.GlobalVariablesOverride.Prohibited -- Restored by wp_reset_postdata().
				setup_postdata( $post );
				get_template_part( 'template-parts/content', 'featured' );
			endforeach;
			wp_reset_postdata();
			?>
		</div>
	</section>
	<?php
endif;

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
				<h2 class="section-title--bar"><?php esc_html_e( 'Topics', 'turn-da-page' ); ?></h2>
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
			<h2 class="section-title--bar"><?php echo esc_html( $front_section['heading'] ); ?></h2>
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

<?php
/**
 * Single post template.
 *
 * @package Turn_Da_Page
 */

get_header();
?>

<div class="<?php echo esc_attr( turn_da_page_content_wrap_class() ); ?>">
	<?php
	while ( have_posts() ) :
		the_post();
		get_template_part( 'template-parts/content', 'single' );

		if ( comments_open() || get_comments_number() ) {
			comments_template();
		}
	endwhile;
	?>
</div>

<?php
get_footer();

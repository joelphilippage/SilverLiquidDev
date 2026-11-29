<?php
/**
 * Header template.
 *
 * @package Turn_Da_Page
 */

?>
<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<link rel="profile" href="https://gmpg.org/xfn/11">
	<?php wp_head(); ?>
</head>

<body <?php body_class(); ?>>
<?php wp_body_open(); ?>

<a class="skip-link" href="#wp--skip-link--target"><?php esc_html_e( 'Skip to content', 'turn-da-page' ); ?></a>

<div class="site">
	<header class="site-header">
		<div class="wrap header-inner">
			<a class="brand" href="<?php echo esc_url( home_url( '/' ) ); ?>" rel="home">
				<?php
				// Brand image: custom logo, else Site Icon, else an initials badge.
				$turn_da_page_brand_img = turn_da_page_brand_image( 'brand-image' );
				if ( $turn_da_page_brand_img ) {
					echo $turn_da_page_brand_img; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Built from escaped parts.
				} else {
					// Initials from the first letters of up to three words of the site name.
					$initials = '';
					foreach ( array_slice( preg_split( '/\s+/', trim( get_bloginfo( 'name' ) ) ), 0, 3 ) as $turn_da_page_word ) {
						$initials .= mb_strtoupper( mb_substr( $turn_da_page_word, 0, 1 ) );
					}
					echo '<span class="brand-mark">' . esc_html( $initials ) . '</span>';
				}
				$turn_da_page_subtitle = turn_da_page_hero_option( 'brand_subtitle' );
				?>
				<span class="brand-text">
					<span class="brand-name"><?php bloginfo( 'name' ); ?></span>
					<?php if ( '' !== $turn_da_page_subtitle ) : ?>
						<span class="brand-subtitle"><?php echo esc_html( $turn_da_page_subtitle ); ?></span>
					<?php endif; ?>
				</span>
			</a>

			<nav class="nav primary-nav" id="primary-nav" aria-label="<?php esc_attr_e( 'Primary', 'turn-da-page' ); ?>">
				<?php
				if ( has_nav_menu( 'primary' ) ) {
					wp_nav_menu(
						array(
							'theme_location' => 'primary',
							'container'      => false,
							'menu_class'     => 'menu',
							'depth'          => 2,
							'fallback_cb'    => false,
						)
					);
				} else {
					// Sensible default if no menu is assigned yet.
					echo '<ul class="menu">';
					echo '<li class="menu-item"><a href="' . esc_url( home_url( '/' ) ) . '">' . esc_html__( 'Home', 'turn-da-page' ) . '</a></li>';
					wp_list_pages(
						array(
							'title_li' => '',
							'depth'    => 1,
						)
					);
					echo '</ul>';
				}
				?>
			</nav>

			<div class="header-tools">
				<?php
				$turn_da_page_cta = turn_da_page_cta();
				if ( $turn_da_page_cta ) {
					turn_da_page_cta_button( $turn_da_page_cta, 'btn btn--header-cta' );
				}
				?>
				<?php if ( turn_da_page_show_scheme_toggle() ) : ?>
					<button class="icon-btn theme-toggle" type="button" aria-label="<?php esc_attr_e( 'Toggle dark mode', 'turn-da-page' ); ?>">
						<span class="sun"><?php echo turn_da_page_icon( 'sun' ); // phpcs:ignore ?></span>
						<span class="moon"><?php echo turn_da_page_icon( 'moon' ); // phpcs:ignore ?></span>
					</button>
				<?php endif; ?>
				<button class="icon-btn nav-toggle" type="button" aria-expanded="false" aria-controls="primary-nav" aria-label="<?php esc_attr_e( 'Toggle menu', 'turn-da-page' ); ?>">
					<span class="open-icon"><?php echo turn_da_page_icon( 'menu' ); // phpcs:ignore ?></span>
					<span class="close-icon" hidden><?php echo turn_da_page_icon( 'close' ); // phpcs:ignore ?></span>
				</button>
			</div>
		</div>
	</header>

	<main id="wp--skip-link--target" class="site-main" tabindex="-1">

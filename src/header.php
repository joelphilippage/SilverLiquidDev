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
			<?php
			// Brand image: custom logo, else site icon, else initials badge.
			$turn_da_page_logo_id = get_theme_mod( 'custom_logo' );
			$turn_da_page_icon    = has_site_icon() ? get_site_icon_url( 96 ) : '';
			?>
			<a class="brand" href="<?php echo esc_url( home_url( '/' ) ); ?>" rel="home">
				<?php
				if ( $turn_da_page_logo_id ) {
					echo wp_get_attachment_image(
						$turn_da_page_logo_id,
						'full',
						false,
						array(
							'class' => 'brand-image',
							'alt'   => '',
						)
					);
				} elseif ( $turn_da_page_icon ) {
					printf( '<img class="brand-image" src="%s" alt="" width="40" height="40">', esc_url( $turn_da_page_icon ) );
				} else {
					// Initials from the first letters of up to three words of the site name.
					$initials = '';
					foreach ( array_slice( preg_split( '/\s+/', trim( get_bloginfo( 'name' ) ) ), 0, 3 ) as $turn_da_page_word ) {
						$initials .= mb_strtoupper( mb_substr( $turn_da_page_word, 0, 1 ) );
					}
					echo '<span class="brand-mark">' . esc_html( $initials ) . '</span>';
				}
				?>
				<span class="brand-name"><?php bloginfo( 'name' ); ?></span>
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

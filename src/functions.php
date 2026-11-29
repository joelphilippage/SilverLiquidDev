<?php
/**
 * Turn Da Page theme functions.
 *
 * @package Turn_Da_Page
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( ! defined( 'TURN_DA_PAGE_VERSION' ) ) {
	define( 'TURN_DA_PAGE_VERSION', '1.2.0' );
}

/**
 * Theme setup.
 */
function turn_da_page_setup() {
	load_theme_textdomain( 'turn-da-page', get_template_directory() . '/languages' );

	add_theme_support( 'automatic-feed-links' );
	add_theme_support( 'title-tag' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support(
		'custom-logo',
		array(
			'height'      => 48,
			'width'       => 48,
			'flex-height' => true,
			'flex-width'  => true,
		)
	);
	add_theme_support(
		'html5',
		array(
			'search-form',
			'comment-form',
			'comment-list',
			'gallery',
			'caption',
			'style',
			'script',
		)
	);
	add_theme_support( 'responsive-embeds' );
	add_theme_support( 'align-wide' );
	add_theme_support( 'editor-styles' );
		add_editor_style( 'assets/css/editor-style.css' );
	add_theme_support( 'wp-block-styles' );
	add_theme_support( 'custom-background' );

	add_theme_support(
		'custom-header',
		array(
			'default-image' => '',
			'width'         => 1600,
			'height'        => 400,
			'flex-width'    => true,
			'flex-height'   => true,
			'header-text'   => false,
			'video'         => false,
		)
	);

	// WooCommerce: declare compatibility so shops render inside the theme
	// rather than triggering the "incompatible theme" notice.
	add_theme_support( 'woocommerce' );
	add_theme_support( 'wc-product-gallery-zoom' );
	add_theme_support( 'wc-product-gallery-lightbox' );
	add_theme_support( 'wc-product-gallery-slider' );

	register_nav_menus(
		array(
			'primary' => __( 'Primary Menu', 'turn-da-page' ),
			'footer'  => __( 'Footer Menu', 'turn-da-page' ),
		)
	);

	add_image_size( 'turn-da-page-card', 800, 480, true );
}
add_action( 'after_setup_theme', 'turn_da_page_setup' );

/**
 * Content width.
 */
function turn_da_page_content_width() {
	$GLOBALS['content_width'] = 760;
}
add_action( 'after_setup_theme', 'turn_da_page_content_width', 0 );

/**
 * Cache-busting version for a theme file: theme version plus file mtime.
 *
 * @param string $relative_path Path relative to the theme directory.
 * @return string
 */
function turn_da_page_asset_version( $relative_path ) {
	$mtime = @filemtime( get_template_directory() . '/' . $relative_path ); // phpcs:ignore WordPress.PHP.NoSilencedErrors.Discouraged
	return $mtime ? TURN_DA_PAGE_VERSION . '.' . $mtime : TURN_DA_PAGE_VERSION;
}

/**
 * Enqueue scripts and styles.
 */
function turn_da_page_assets() {
	// Self-hosted webfonts: Space Grotesk (display), IBM Plex Sans (body), JetBrains Mono (code).
	wp_enqueue_style(
		'turn-da-page-fonts',
		get_template_directory_uri() . '/assets/fonts/fonts.css',
		array(),
		TURN_DA_PAGE_VERSION
	);

	// Version the stylesheet and script by file modification time so browsers
	// and caches pick up changes as soon as an updated theme is uploaded.
	wp_enqueue_style( 'turn-da-page-style', get_stylesheet_uri(), array( 'turn-da-page-fonts' ), turn_da_page_asset_version( 'style.css' ) );

	wp_enqueue_script( 'turn-da-page-theme', get_template_directory_uri() . '/assets/js/theme.js', array(), turn_da_page_asset_version( 'assets/js/theme.js' ), true );
	wp_localize_script(
		'turn-da-page-theme',
		'turnDaPage',
		array(
			'copy'   => __( 'Copy', 'turn-da-page' ),
			'copied' => __( 'Copied', 'turn-da-page' ),
		)
	);

	if ( is_singular() && comments_open() && get_option( 'thread_comments' ) ) {
		wp_enqueue_script( 'comment-reply' );
	}
}
add_action( 'wp_enqueue_scripts', 'turn_da_page_assets' );

/**
 * Set the data-theme attribute early to prevent a flash of the wrong theme.
 */
function turn_da_page_color_scheme_script() {
	$default_scheme = get_theme_mod( 'turn_da_page_default_scheme', 'light' );
	// With the toggle hidden, visitors can't change the scheme, so ignore any choice
	// they saved earlier and always use the default.
	$allow_stored = turn_da_page_show_scheme_toggle();
	?>
	<script>
	(function () {
		try {
			var setting = <?php echo wp_json_encode( $default_scheme ); ?>;
			var stored = <?php echo $allow_stored ? 'true' : 'false'; ?> ? localStorage.getItem('turn-da-page-theme') : null;
			var prefersDark = window.matchMedia('(prefers-color-scheme: dark)').matches;
			var fallback = setting === 'light' ? 'light'
				: (setting === 'dark' ? 'dark' : (prefersDark ? 'dark' : 'light'));
			var theme = stored || fallback;
			document.documentElement.setAttribute('data-theme', theme);
		} catch (e) {}
	})();
	</script>
	<?php
}
add_action( 'wp_head', 'turn_da_page_color_scheme_script', 1 );

/**
 * Archive headings show just the name ("Game Reviews"), without WordPress's
 * "Category:", "Tag:", "Author:" etc. prefix.
 */
add_filter( 'get_the_archive_title_prefix', '__return_empty_string' );

/**
 * Whether the header shows the light/dark toggle (Customizer > Theme Options).
 *
 * @return bool
 */
function turn_da_page_show_scheme_toggle() {
	return (bool) get_theme_mod( 'turn_da_page_show_scheme_toggle', false );
}

/**
 * Register widget areas.
 */
function turn_da_page_widgets_init() {
	register_sidebar(
		array(
			'name'          => __( 'Blog Sidebar', 'turn-da-page' ),
			'id'            => 'sidebar-1',
			'description'   => __( 'Shown alongside the blog and archive listings.', 'turn-da-page' ),
			'before_widget' => '<section id="%1$s" class="widget %2$s">',
			'after_widget'  => '</section>',
			'before_title'  => '<h2 class="widget-title">',
			'after_title'   => '</h2>',
		)
	);
}
add_action( 'widgets_init', 'turn_da_page_widgets_init' );

/**
 * Estimated reading time in minutes.
 *
 * @param int|null $post_id Post ID.
 * @return int
 */
function turn_da_page_reading_time( $post_id = null ) {
	$post_id = $post_id ? $post_id : get_the_ID();
	$content = get_post_field( 'post_content', $post_id );
	$words   = str_word_count( wp_strip_all_tags( $content ) );
	return max( 1, (int) ceil( $words / 200 ) );
}

/**
 * Social profiles used in the hero and footer.
 *
 * Set the GitHub, NuGet, and Instagram URLs under Appearance > Customize > Theme Options;
 * an icon is rendered only when its URL is filled in. RSS points at the site's
 * own feed and is always available.
 *
 * @return array
 */
function turn_da_page_social_links() {
	$links = array();

	$github = get_theme_mod( 'turn_da_page_github_url', '' );
	if ( $github ) {
		$links['github'] = array(
			'label' => 'GitHub',
			'url'   => $github,
		);
	}

	$nuget = get_theme_mod( 'turn_da_page_nuget_url', '' );
	if ( $nuget ) {
		$links['nuget'] = array(
			'label' => 'NuGet',
			'url'   => $nuget,
		);
	}

	$instagram = get_theme_mod( 'turn_da_page_instagram_url', '' );
	if ( $instagram ) {
		$links['instagram'] = array(
			'label' => 'Instagram',
			'url'   => $instagram,
		);
	}

	// The site's own feed — not a third-party profile, so always shown.
	$links['rss'] = array(
		'label' => 'RSS',
		'url'   => get_feed_link(),
	);

	return apply_filters( 'turn_da_page_social_links', $links );
}

/**
 * Inline SVG icon helper.
 *
 * @param string $name Icon key.
 * @return string
 */
function turn_da_page_icon( $name ) {
	$icons = array(
		'github' => '<svg viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M12 .5C5.7.5.5 5.7.5 12c0 5.1 3.3 9.4 7.9 10.9.6.1.8-.2.8-.6v-2c-3.2.7-3.9-1.4-3.9-1.4-.5-1.3-1.3-1.7-1.3-1.7-1.1-.7.1-.7.1-.7 1.2.1 1.8 1.2 1.8 1.2 1 1.8 2.8 1.3 3.5 1 .1-.8.4-1.3.7-1.6-2.6-.3-5.3-1.3-5.3-5.7 0-1.3.4-2.3 1.2-3.1-.1-.3-.5-1.5.1-3.1 0 0 1-.3 3.3 1.2a11.5 11.5 0 0 1 6 0C17.3 4.6 18.3 5 18.3 5c.6 1.6.2 2.8.1 3.1.8.8 1.2 1.8 1.2 3.1 0 4.4-2.7 5.4-5.3 5.7.4.4.8 1.1.8 2.2v3.3c0 .4.2.7.8.6 4.6-1.5 7.9-5.8 7.9-10.9C23.5 5.7 18.3.5 12 .5z"/></svg>',
		'nuget'  => '<svg viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M17.4 9.6a2.6 2.6 0 1 0 0 5.2 2.6 2.6 0 0 0 0-5.2zM9 6.2a1.8 1.8 0 1 0 0 3.6 1.8 1.8 0 0 0 0-3.6zM12 1.2 4.2 5.7A4 4 0 0 0 2.2 9.2v5.6a4 4 0 0 0 2 3.5l7.8 4.5a4 4 0 0 0 4 0l7.8-4.5a4 4 0 0 0 2-3.5V9.2a4 4 0 0 0-2-3.5L16 1.2a4 4 0 0 0-4 0z" opacity=".18"/><circle cx="9" cy="8" r="2.4"/><circle cx="16.6" cy="12.4" r="3.4"/></svg>',
		'instagram' => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="3" y="3" width="18" height="18" rx="5"/><circle cx="12" cy="12" r="4"/><circle cx="17.5" cy="6.5" r="0.6" fill="currentColor"/></svg>',
		'rss'    => '<svg viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M4 11a9 9 0 0 1 9 9h2.8A11.8 11.8 0 0 0 4 8.2V11zm0 5a3 3 0 1 0 0 6 3 3 0 0 0 0-6zm0-9a16 16 0 0 1 16 16h2.8A18.8 18.8 0 0 0 4 4.2V7z"/></svg>',
		'arrow'  => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12h14M13 6l6 6-6 6"/></svg>',
		'copy'   => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="9" y="9" width="13" height="13" rx="2"/><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"/></svg>',
		'sun'    => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="12" r="4.5"/><path d="M12 1.8v2.4M12 19.8v2.4M4.2 4.2l1.7 1.7M18.1 18.1l1.7 1.7M1.8 12h2.4M19.8 12h2.4M4.2 19.8l1.7-1.7M18.1 5.9l1.7-1.7"/></svg>',
		'moon'   => '<svg viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M21 12.8A9 9 0 1 1 11.2 3a7 7 0 0 0 9.8 9.8z"/></svg>',
		'menu'   => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" aria-hidden="true"><path d="M4 7h16M4 12h16M4 17h16"/></svg>',
		'close'  => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" aria-hidden="true"><path d="M6 6l12 12M18 6 6 18"/></svg>',
		// Store icons from Simple Icons (CC0).
		'steam' => '<svg viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M11.979 0C5.678 0 .511 4.86.022 11.037l6.432 2.658c.545-.371 1.203-.59 1.912-.59.063 0 .125.004.188.006l2.861-4.142V8.91c0-2.495 2.028-4.524 4.524-4.524 2.494 0 4.524 2.031 4.524 4.527s-2.03 4.525-4.524 4.525h-.105l-4.076 2.911c0 .052.004.105.004.159 0 1.875-1.515 3.396-3.39 3.396-1.635 0-3.016-1.173-3.331-2.727L.436 15.27C1.862 20.307 6.486 24 11.979 24c6.627 0 11.999-5.373 11.999-12S18.605 0 11.979 0zM7.54 18.21l-1.473-.61c.262.543.714.999 1.314 1.25 1.297.539 2.793-.076 3.332-1.375.263-.63.264-1.319.005-1.949s-.75-1.121-1.377-1.383c-.624-.26-1.29-.249-1.878-.03l1.523.63c.956.4 1.409 1.5 1.009 2.455-.397.957-1.497 1.41-2.454 1.012H7.54zm11.415-9.303c0-1.662-1.353-3.015-3.015-3.015-1.665 0-3.015 1.353-3.015 3.015 0 1.665 1.35 3.015 3.015 3.015 1.663 0 3.015-1.35 3.015-3.015zm-5.273-.005c0-1.252 1.013-2.266 2.265-2.266 1.249 0 2.266 1.014 2.266 2.266 0 1.251-1.017 2.265-2.266 2.265-1.253 0-2.265-1.014-2.265-2.265z"/></svg>',
		'googleplay' => '<svg viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M22.018 13.298l-3.919 2.218-3.515-3.493 3.543-3.521 3.891 2.202a1.49 1.49 0 0 1 0 2.594zM1.337.924a1.486 1.486 0 0 0-.112.568v21.017c0 .217.045.419.124.6l11.155-11.087L1.337.924zm12.207 10.065l3.258-3.238L3.45.195a1.466 1.466 0 0 0-.946-.179l11.04 10.973zm0 2.067l-11 10.933c.298.036.612-.016.906-.183l13.324-7.54-3.23-3.21z"/></svg>',
		'itch' => '<svg viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M3.13 1.338C2.08 1.96.02 4.328 0 4.95v1.03c0 1.303 1.22 2.45 2.325 2.45 1.33 0 2.436-1.102 2.436-2.41 0 1.308 1.07 2.41 2.4 2.41 1.328 0 2.362-1.102 2.362-2.41 0 1.308 1.137 2.41 2.466 2.41h.024c1.33 0 2.466-1.102 2.466-2.41 0 1.308 1.034 2.41 2.363 2.41 1.33 0 2.4-1.102 2.4-2.41 0 1.308 1.106 2.41 2.435 2.41C22.78 8.43 24 7.282 24 5.98V4.95c-.02-.62-2.082-2.99-3.13-3.612-3.253-.114-5.508-.134-8.87-.133-3.362 0-7.945.053-8.87.133zm6.376 6.477a2.74 2.74 0 0 1-.468.602c-.5.49-1.19.795-1.947.795a2.786 2.786 0 0 1-1.95-.795c-.182-.178-.32-.37-.446-.59-.127.222-.303.412-.486.59a2.788 2.788 0 0 1-1.95.795c-.092 0-.187-.025-.264-.052-.107 1.113-.152 2.176-.168 2.95v.005l-.006 1.167c.02 2.334-.23 7.564 1.03 8.85 1.952.454 5.545.662 9.15.663 3.605 0 7.198-.21 9.15-.664 1.26-1.284 1.01-6.514 1.03-8.848l-.006-1.167v-.004c-.016-.775-.06-1.838-.168-2.95-.077.026-.172.052-.263.052a2.788 2.788 0 0 1-1.95-.795c-.184-.178-.36-.368-.486-.59-.127.22-.265.412-.447.59a2.786 2.786 0 0 1-1.95.794c-.76 0-1.446-.303-1.948-.793a2.74 2.74 0 0 1-.468-.602 2.738 2.738 0 0 1-.463.602 2.787 2.787 0 0 1-1.95.794h-.16a2.787 2.787 0 0 1-1.95-.793 2.738 2.738 0 0 1-.464-.602zm-2.004 2.59v.002c.795.002 1.5 0 2.373.953.687-.072 1.406-.108 2.125-.107.72 0 1.438.035 2.125.107.873-.953 1.578-.95 2.372-.953.376 0 1.876 0 2.92 2.934l1.123 4.028c.832 2.995-.266 3.068-1.636 3.07-2.03-.075-3.156-1.55-3.156-3.025-1.124.184-2.436.276-3.748.277-1.312 0-2.624-.093-3.748-.277 0 1.475-1.125 2.95-3.156 3.026-1.37-.004-2.468-.077-1.636-3.072l1.122-4.027c1.045-2.934 2.545-2.934 2.92-2.934zM12 12.714c-.002.002-2.14 1.964-2.523 2.662l1.4-.056v1.22c0 .056.56.033 1.123.007.562.026 1.124.05 1.124-.008v-1.22l1.4.055C14.138 14.677 12 12.713 12 12.713z"/></svg>',
		'discord' => '<svg viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M20.317 4.37a19.79 19.79 0 0 0-4.885-1.515.074.074 0 0 0-.079.037c-.21.375-.444.865-.608 1.25a18.27 18.27 0 0 0-5.487 0 12.64 12.64 0 0 0-.617-1.25.077.077 0 0 0-.079-.037A19.74 19.74 0 0 0 3.677 4.37a.07.07 0 0 0-.032.027C.533 9.046-.32 13.58.099 18.058a.082.082 0 0 0 .031.056 19.9 19.9 0 0 0 5.993 3.03.078.078 0 0 0 .084-.028c.462-.63.874-1.295 1.226-1.994a.076.076 0 0 0-.041-.106 13.1 13.1 0 0 1-1.872-.892.077.077 0 0 1-.008-.128c.126-.094.252-.192.372-.291a.074.074 0 0 1 .078-.01c3.928 1.793 8.18 1.793 12.062 0a.074.074 0 0 1 .078.009c.12.1.246.198.373.292a.077.077 0 0 1-.006.127 12.3 12.3 0 0 1-1.873.892.077.077 0 0 0-.041.107c.36.698.772 1.363 1.225 1.993a.076.076 0 0 0 .084.028 19.84 19.84 0 0 0 6.002-3.03.077.077 0 0 0 .032-.054c.5-5.177-.838-9.674-3.549-13.66a.061.061 0 0 0-.031-.03zM8.02 15.331c-1.183 0-2.157-1.085-2.157-2.419 0-1.333.956-2.419 2.157-2.419 1.21 0 2.176 1.095 2.157 2.42 0 1.333-.956 2.418-2.157 2.418zm7.975 0c-1.183 0-2.157-1.085-2.157-2.419 0-1.333.955-2.419 2.157-2.419 1.21 0 2.176 1.095 2.157 2.42 0 1.333-.946 2.418-2.157 2.418z"/></svg>',
	);

	// Outline icons for menus and buttons (Appearance > Menus > Icon, and the Customizer button icon choices).
	$outline = array(
		'gamepad' => '<path d="M6 11h4M8 9v4M15 12h.01M18 10h.01"/><path d="M17.32 5H6.68a4 4 0 0 0-3.98 3.59l-.81 6.4A2.7 2.7 0 0 0 4.57 18c.86 0 1.67-.42 2.17-1.12L8 15h8l1.26 1.88c.5.7 1.31 1.12 2.17 1.12a2.7 2.7 0 0 0 2.68-3.01l-.81-6.4A4 4 0 0 0 17.32 5z"/>',
		'news'    => '<path d="M4 21h15a2 2 0 0 0 2-2V5a2 2 0 0 0-2-2H8a2 2 0 0 0-2 2v14a2 2 0 0 1-2 2zm0 0a2 2 0 0 1-2-2v-8a2 2 0 0 1 2-2h2"/><path d="M10 7h7v4h-7zM10 15h7M10 18h4"/>',
		'user'    => '<circle cx="12" cy="8" r="4"/><path d="M4 21a8 8 0 0 1 16 0"/>',
		'users'   => '<circle cx="9" cy="8" r="3.5"/><path d="M2.5 20a6.5 6.5 0 0 1 13 0M16 4.6a3.5 3.5 0 0 1 0 6.8M18 14.2a6.5 6.5 0 0 1 3.5 5.8"/>',
		'home'    => '<path d="M3 10.5 12 3l9 7.5"/><path d="M5 9.5V21h5v-6h4v6h5V9.5"/>',
		'dice'    => '<rect x="3" y="3" width="18" height="18" rx="3"/><path d="M8 8h.01M16 16h.01M12 12h.01M16 8h.01M8 16h.01" stroke-width="3"/>',
		'cards'   => '<rect x="3" y="6" width="11" height="15" rx="2"/><path d="M8 3.6 9.2 3a2 2 0 0 1 2.6.9l7.4 13.4a2 2 0 0 1-.8 2.7L17 20.6"/>',
		'book'    => '<path d="M4 19.5A2.5 2.5 0 0 1 6.5 17H20V3H6.5A2.5 2.5 0 0 0 4 5.5zM4 19.5A2.5 2.5 0 0 0 6.5 22H20v-5"/>',
		'chat'    => '<path d="M21 12a8 8 0 0 1-11.6 7.1L4 20l1-4.6A8 8 0 1 1 21 12z"/>',
		'mail'    => '<rect x="3" y="5" width="18" height="14" rx="2"/><path d="m3 7 9 6 9-6"/>',
		'star'    => '<path d="M12 3l2.8 5.7 6.2.9-4.5 4.4 1.1 6.2L12 17.3l-5.6 2.9 1.1-6.2L3 9.6l6.2-.9z"/>',
		'trophy'  => '<path d="M8 21h8M12 17v4M7 4h10v5a5 5 0 0 1-10 0zM17 5h3v2a3 3 0 0 1-3 3M7 5H4v2a3 3 0 0 0 3 3"/>',
		'heart'   => '<path d="M12 20s-7-4.4-9-8.6C1.6 8.3 3.5 5 6.8 5c2 0 3.3 1.1 5.2 3 1.9-1.9 3.2-3 5.2-3 3.3 0 5.2 3.3 3.8 6.4C19 15.6 12 20 12 20z"/>',
		'play'    => '<circle cx="12" cy="12" r="9"/><path d="M10 8.5v7l6-3.5z"/>',
		'info'    => '<circle cx="12" cy="12" r="9"/><path d="M12 11v5M12 8h.01"/>',
		'code'    => '<path d="m8 7-5 5 5 5M16 7l5 5-5 5"/>',
		'cart'    => '<circle cx="9" cy="20" r="1.3"/><circle cx="18" cy="20" r="1.3"/><path d="M2 3h3l2.6 12.4a2 2 0 0 0 2 1.6h8.6a2 2 0 0 0 2-1.5L22 7H6"/>',
		'link'    => '<path d="M10 14a5 5 0 0 0 7.1 0l3-3a5 5 0 0 0-7.1-7.1l-1.2 1.2M14 10a5 5 0 0 0-7.1 0l-3 3a5 5 0 0 0 7.1 7.1l1.2-1.2"/>',
	);
	foreach ( $outline as $key => $paths ) {
		$icons[ $key ] = '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">' . $paths . '</svg>';
	}

	return isset( $icons[ $name ] ) ? $icons[ $name ] : '';
}

/**
 * Render the post category as a pill (first category only, for cards).
 */
function turn_da_page_primary_category() {
	$cats = get_the_category();
	if ( empty( $cats ) ) {
		return;
	}
	$cat = $cats[0];
	printf(
		'<a class="pill pill--cat" href="%1$s" style="--pill: %2$s">%3$s</a>',
		esc_url( get_category_link( $cat->term_id ) ),
		esc_attr( turn_da_page_category_color( $cat->term_id ) ),
		esc_html( $cat->name )
	);
}

/**
 * Trim the excerpt "read more" string.
 */
function turn_da_page_excerpt_more() {
	return '…';
}
add_filter( 'excerpt_more', 'turn_da_page_excerpt_more' );

/**
 * Slightly longer excerpts read better in cards.
 */
function turn_da_page_excerpt_length() {
	return 28;
}
add_filter( 'excerpt_length', 'turn_da_page_excerpt_length' );

/**
 * Add a class to <pre> blocks so the JS copy button can attach reliably.
 *
 * @param array $classes Body classes.
 * @return array
 */
function turn_da_page_body_classes( $classes ) {
	if ( is_singular() ) {
		$classes[] = 'singular';
	}
	if ( turn_da_page_is_wide() ) {
		$classes[] = 'content-wide';
	}
	return $classes;
}
add_filter( 'body_class', 'turn_da_page_body_classes' );

/**
 * Whether the current page or single post uses the wide content width
 * (Appearance > Customize > Theme Options > Page / Post width).
 *
 * @return bool
 */
function turn_da_page_is_wide() {
	if ( is_page() ) {
		return 'wide' === get_theme_mod( 'turn_da_page_page_width', 'narrow' );
	}
	if ( is_single() ) {
		return 'wide' === get_theme_mod( 'turn_da_page_post_width', 'narrow' );
	}
	return false;
}

/**
 * Container classes for page / single-post content.
 *
 * @return string
 */
function turn_da_page_content_wrap_class() {
	return turn_da_page_is_wide() ? 'wrap' : 'wrap wrap--narrow';
}

/**
 * Theme Customizer options (accent color, default color scheme).
 */
require get_template_directory() . '/inc/customizer.php';
require get_template_directory() . '/inc/block-styles.php';
require get_template_directory() . '/inc/block-patterns.php';
require get_template_directory() . '/inc/category-options.php';
require get_template_directory() . '/inc/menu-icons.php';
require get_template_directory() . '/inc/hero-header.php';
require get_template_directory() . '/inc/featured.php';
require get_template_directory() . '/inc/store-links.php';

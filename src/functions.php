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
	define( 'TURN_DA_PAGE_VERSION', '1.1.0' );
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
	);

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
		'<a class="pill" href="%s">%s</a>',
		esc_url( get_category_link( $cat->term_id ) ),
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

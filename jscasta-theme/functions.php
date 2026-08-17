<?php
/**
 * JSCASTA theme setup and asset loading.
 *
 * @package JSCASTA
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function jscasta_setup() {
	load_theme_textdomain( 'jscasta', get_template_directory() . '/languages' );

	add_theme_support( 'title-tag' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'custom-logo', array(
		'height'      => 80,
		'width'       => 220,
		'flex-height' => true,
		'flex-width'  => true,
	) );
	add_theme_support( 'wp-block-styles' );
	add_theme_support( 'align-wide' );
	add_theme_support( 'responsive-embeds' );
	add_theme_support( 'editor-styles' );
	add_editor_style( 'assets/css/styles.css' );
	add_theme_support( 'html5', array(
		'search-form',
		'comment-form',
		'comment-list',
		'gallery',
		'caption',
		'style',
		'script',
	) );

	register_nav_menus( array(
		'primary' => __( 'Primary Menu', 'jscasta' ),
		'footer'  => __( 'Footer Menu', 'jscasta' ),
	) );
}
add_action( 'after_setup_theme', 'jscasta_setup' );

function jscasta_enqueue_assets() {
	wp_enqueue_style(
		'jscasta-fonts',
		'https://fonts.googleapis.com/css2?family=Manrope:wght@400;500;600;700;800&family=Oswald:wght@500;600;700&display=swap',
		array(),
		null
	);

	wp_enqueue_style(
		'jscasta-styles',
		get_template_directory_uri() . '/assets/css/styles.css',
		array( 'jscasta-fonts' ),
		filemtime( get_template_directory() . '/assets/css/styles.css' )
	);

	wp_enqueue_script(
		'jscasta-scripts',
		get_template_directory_uri() . '/assets/js/script.js',
		array(),
		filemtime( get_template_directory() . '/assets/js/script.js' ),
		true
	);
}
add_action( 'wp_enqueue_scripts', 'jscasta_enqueue_assets' );

function jscasta_front_page_title( $parts ) {
	if ( is_front_page() ) {
		$parts['title'] = __( 'Corporate Magician Sydney | JSCASTA Strolling Magic', 'jscasta' );
		unset( $parts['site'] );
		unset( $parts['tagline'] );
	}

	return $parts;
}
add_filter( 'document_title_parts', 'jscasta_front_page_title' );

function jscasta_front_page_metadata() {
	if ( ! is_front_page() ) {
		return;
	}

	$description = 'Hire a Sydney corporate magician for interactive strolling magic at corporate events, networking nights, conferences, awards, client functions, and company celebrations.';
	$og_description = 'Interactive strolling magic from a Sydney corporate magician who creates energy, conversation, and memorable shared moments.';
	?>
    <meta name="description" content="<?php echo esc_attr( $description ); ?>" />
    <meta property="og:title" content="<?php echo esc_attr__( 'Corporate Magician Sydney | JSCASTA', 'jscasta' ); ?>" />
    <meta property="og:description" content="<?php echo esc_attr( $og_description ); ?>" />
    <meta property="og:type" content="website" />
    <meta property="og:url" content="<?php echo esc_url( home_url( '/' ) ); ?>" />
    <meta name="twitter:card" content="summary_large_image" />
	<?php
}
add_action( 'wp_head', 'jscasta_front_page_metadata', 5 );

function jscasta_ensure_experiences_page() {
	if ( get_option( 'jscasta_experiences_page_setup_complete' ) ) {
		return;
	}

	$existing_page = get_page_by_path( 'experiences', OBJECT, 'page' );

	if ( $existing_page instanceof WP_Post ) {
		update_option( 'jscasta_experiences_page_setup_complete', 1 );
		return;
	}

	$page_id = wp_insert_post(
		array(
			'post_title'   => __( 'Experiences', 'jscasta' ),
			'post_name'    => 'experiences',
			'post_status'  => 'publish',
			'post_type'    => 'page',
			'post_content' => '',
		),
		true
	);

	if ( ! is_wp_error( $page_id ) ) {
		update_post_meta( $page_id, '_wp_page_template', 'page-experiences.php' );
		update_option( 'jscasta_experiences_page_setup_complete', 1 );
	}
}
add_action( 'after_switch_theme', 'jscasta_ensure_experiences_page' );
add_action( 'admin_init', 'jscasta_ensure_experiences_page' );

function jscasta_widgets_init() {
	register_sidebar( array(
		'name'          => __( 'Sidebar', 'jscasta' ),
		'id'            => 'sidebar-1',
		'description'   => __( 'Optional sidebar for standard pages and posts.', 'jscasta' ),
		'before_widget' => '<section id="%1$s" class="widget %2$s">',
		'after_widget'  => '</section>',
		'before_title'  => '<h2 class="widget-title">',
		'after_title'   => '</h2>',
	) );

	register_sidebar( array(
		'name'          => __( 'Footer Widgets', 'jscasta' ),
		'id'            => 'footer-widgets',
		'description'   => __( 'Optional footer widget area.', 'jscasta' ),
		'before_widget' => '<section id="%1$s" class="footer-widget %2$s">',
		'after_widget'  => '</section>',
		'before_title'  => '<h2 class="widget-title">',
		'after_title'   => '</h2>',
	) );
}
add_action( 'widgets_init', 'jscasta_widgets_init' );

function jscasta_asset_uri( $path ) {
	return esc_url( get_template_directory_uri() . '/assets/' . ltrim( $path, '/' ) );
}

function jscasta_fallback_primary_menu() {
	echo '<ul class="nav-links">';
	echo '<li><a href="' . esc_url( home_url( '/#how-it-works' ) ) . '">' . esc_html__( 'How it works', 'jscasta' ) . '</a></li>';
	echo '<li><a href="' . esc_url( home_url( '/#engagements' ) ) . '">' . esc_html__( 'Formats', 'jscasta' ) . '</a></li>';
	echo '<li><a href="' . esc_url( home_url( '/#events' ) ) . '">' . esc_html__( 'Events', 'jscasta' ) . '</a></li>';
	echo '<li><a href="' . esc_url( home_url( '/#credibility' ) ) . '">' . esc_html__( 'Proof', 'jscasta' ) . '</a></li>';
	echo '<li><a href="' . esc_url( home_url( '/experiences/' ) ) . '">' . esc_html__( 'More work', 'jscasta' ) . '</a></li>';
	echo '</ul>';
}

function jscasta_fallback_footer_menu() {
	$items = array(
		'#home'         => __( 'Home', 'jscasta' ),
		'#how-it-works' => __( 'How it works', 'jscasta' ),
		'#events'       => __( 'Events', 'jscasta' ),
		'#credibility'  => __( 'Proof', 'jscasta' ),
		'experiences'   => __( 'More work', 'jscasta' ),
		'#contact'      => __( 'Contact', 'jscasta' ),
	);

	foreach ( $items as $href => $label ) {
		echo '<a href="' . esc_url( home_url( '/' . $href ) ) . '">' . esc_html( $label ) . '</a>';
	}
}

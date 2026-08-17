<?php
/**
 * JSCASTA Blocks theme setup.
 *
 * @package JSCASTA_Blocks
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function jscasta_blocks_setup() {
	add_editor_style(
		array(
			'assets/css/blocks.css',
			'assets/css/editor.css',
		)
	);
}
add_action( 'after_setup_theme', 'jscasta_blocks_setup' );

function jscasta_blocks_enqueue_styles() {
	wp_enqueue_style(
		'jscasta-blocks-fonts',
		'https://fonts.googleapis.com/css2?family=Manrope:wght@400;500;600;700;800&family=Oswald:wght@500;600;700&display=swap',
		array(),
		null
	);

	wp_enqueue_style(
		'jscasta-blocks-layout',
		get_theme_file_uri( 'assets/css/blocks.css' ),
		array( 'jscasta-blocks-fonts' ),
		filemtime( get_theme_file_path( 'assets/css/blocks.css' ) )
	);

	$carousel_script = get_theme_file_path( 'assets/js/client-name-carousel.js' );

	if ( file_exists( $carousel_script ) ) {
		wp_enqueue_script(
			'jscasta-blocks-client-name-carousel',
			get_theme_file_uri( 'assets/js/client-name-carousel.js' ),
			array(),
			filemtime( $carousel_script ),
			array(
				'in_footer' => true,
				'strategy'  => 'defer',
			)
		);
	}

	$benefit_cards_script = get_theme_file_path( 'assets/js/benefit-cards.js' );

	if ( file_exists( $benefit_cards_script ) ) {
		wp_enqueue_script(
			'jscasta-blocks-benefit-cards',
			get_theme_file_uri( 'assets/js/benefit-cards.js' ),
			array(),
			filemtime( $benefit_cards_script ),
			array(
				'in_footer' => true,
				'strategy'  => 'defer',
			)
		);
	}
}
add_action( 'wp_enqueue_scripts', 'jscasta_blocks_enqueue_styles' );

function jscasta_blocks_enqueue_editor_fonts() {
	wp_enqueue_style(
		'jscasta-blocks-editor-fonts',
		'https://fonts.googleapis.com/css2?family=Manrope:wght@400;500;600;700;800&family=Oswald:wght@500;600;700&display=swap',
		array(),
		null
	);
}
add_action( 'enqueue_block_editor_assets', 'jscasta_blocks_enqueue_editor_fonts' );

function jscasta_blocks_register_pattern_categories() {
	register_block_pattern_category(
		'jscasta/home',
		array(
			'label' => __( 'JSCASTA Homepage', 'jscasta-blocks' ),
		)
	);
}
add_action( 'init', 'jscasta_blocks_register_pattern_categories', 5 );

/**
 * Register theme patterns if the automatic theme-directory scan was cached
 * before the pattern files were added.
 */
function jscasta_blocks_register_pattern_fallbacks() {
	$patterns = array(
		'hero.php'                      => array( 'jscasta/hero', __( 'Homepage hero', 'jscasta-blocks' ) ),
		'hero-mobile-background.php'    => array( 'jscasta/hero-mobile-background', __( 'JSCASTA Mobile Hero Background', 'jscasta-blocks' ) ),
		'experience-section.php'         => array( 'jscasta/experience-section', __( 'Homepage experience media', 'jscasta-blocks' ) ),
		'outcome.php'            => array( 'jscasta/outcome', __( 'Homepage outcome', 'jscasta-blocks' ) ),
		'proof-strip.php'        => array( 'jscasta/proof-strip', __( 'Homepage compact proof strip', 'jscasta-blocks' ) ),
		'client-name-carousel.php' => array( 'jscasta/client-name-carousel', __( 'JSCASTA Client Name Carousel', 'jscasta-blocks' ) ),
		'benefit-cards.php'       => array( 'jscasta/benefit-cards', __( 'What the magic adds to your event', 'jscasta-blocks' ) ),
		'inquiry.php'            => array( 'jscasta/inquiry', __( 'Homepage inquiry shell', 'jscasta-blocks' ) ),
		'how-it-works.php'       => array( 'jscasta/how-it-works', __( 'How strolling magic works', 'jscasta-blocks' ) ),
		'best-fit-events.php'    => array( 'jscasta/best-fit-events', __( 'Best-fit events', 'jscasta-blocks' ) ),
		'organizer-benefits.php' => array( 'jscasta/organizer-benefits', __( 'Organizer benefits', 'jscasta-blocks' ) ),
		'credibility.php'        => array( 'jscasta/credibility', __( 'Homepage credibility', 'jscasta-blocks' ) ),
		'formats.php'            => array( 'jscasta/formats', __( 'Homepage engagement formats', 'jscasta-blocks' ) ),
		'about.php'              => array( 'jscasta/about', __( 'Homepage about', 'jscasta-blocks' ) ),
		'faq.php'                => array( 'jscasta/faq', __( 'Homepage FAQ', 'jscasta-blocks' ) ),
		'home-complete.php'      => array( 'jscasta/home-complete', __( 'Complete corporate homepage', 'jscasta-blocks' ) ),
	);
	$registry = WP_Block_Patterns_Registry::get_instance();

	foreach ( $patterns as $file => $metadata ) {
		list( $slug, $title ) = $metadata;

		if ( $registry->is_registered( $slug ) ) {
			continue;
		}

		$file_path = get_theme_file_path( 'patterns/' . $file );

		if ( ! file_exists( $file_path ) ) {
			continue;
		}

		ob_start();
		include $file_path;
		$content = ob_get_clean();

		if ( empty( trim( $content ) ) ) {
			continue;
		}

		register_block_pattern(
			$slug,
			array(
				'title'      => $title,
				'content'    => $content,
				'categories' => array( 'featured', 'jscasta/home' ),
				'keywords'   => array( 'jscasta', 'corporate', 'homepage' ),
				'inserter'   => true,
			)
		);
	}
}
add_action( 'init', 'jscasta_blocks_register_pattern_fallbacks', 20 );

/**
 * Use the preserved legacy showcase for the existing Experiences page.
 *
 * This is intentionally isolated from Pages > Inicio. It restores the
 * broader More work page while that content is prepared for a future native
 * block migration.
 *
 * @param string $template Resolved WordPress template path.
 * @return string
 */
function jscasta_blocks_use_legacy_experiences_template( $template ) {
	if ( ! is_page( 'experiences' ) ) {
		return $template;
	}

	$legacy_template = get_theme_file_path( 'legacy/experiences-page.php' );

	return file_exists( $legacy_template ) ? $legacy_template : $template;
}
add_filter( 'template_include', 'jscasta_blocks_use_legacy_experiences_template', 99 );

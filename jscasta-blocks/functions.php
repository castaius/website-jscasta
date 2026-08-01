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
		'hero.php'               => array( 'jscasta/hero', __( 'Homepage hero', 'jscasta-blocks' ) ),
		'outcome.php'            => array( 'jscasta/outcome', __( 'Homepage outcome', 'jscasta-blocks' ) ),
		'proof-strip.php'        => array( 'jscasta/proof-strip', __( 'Homepage compact proof strip', 'jscasta-blocks' ) ),
		'client-name-carousel.php' => array( 'jscasta/client-name-carousel', __( 'JSCASTA Client Name Carousel', 'jscasta-blocks' ) ),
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
 * Render the complete homepage pattern into a reusable block-markup string.
 *
 * @return string
 */
function jscasta_blocks_get_homepage_content() {
	$file_path = get_theme_file_path( 'patterns/home-complete.php' );

	if ( ! file_exists( $file_path ) ) {
		return '';
	}

	ob_start();
	include $file_path;
	return (string) ob_get_clean();
}

/**
 * Determine whether a page contains only whitespace or an empty starter block.
 *
 * @param string $content Post content.
 * @return bool
 */
function jscasta_blocks_content_is_empty( $content ) {
	$content = preg_replace( '/<!--[\s\S]*?-->/', '', (string) $content );
	$content = wp_strip_all_tags( $content );

	return '' === trim( $content );
}

/**
 * Seed the configured static homepage once when it is still empty.
 *
 * This deliberately never overwrites existing page content.
 */
function jscasta_blocks_seed_empty_front_page() {
	if ( ! current_user_can( 'edit_pages' ) ) {
		return;
	}

	if ( '1' === get_option( 'jscasta_blocks_homepage_seeded_v1' ) ) {
		return;
	}

	if ( 'page' !== get_option( 'show_on_front' ) ) {
		return;
	}

	$front_page_id = (int) get_option( 'page_on_front' );

	if ( ! $front_page_id ) {
		return;
	}

	$front_page = get_post( $front_page_id );

	if ( ! $front_page || 'page' !== $front_page->post_type ) {
		return;
	}

	if ( ! jscasta_blocks_content_is_empty( $front_page->post_content ) ) {
		return;
	}

	$homepage_content = jscasta_blocks_get_homepage_content();

	if ( '' === trim( $homepage_content ) ) {
		return;
	}

	$result = wp_update_post(
		array(
			'ID'           => $front_page_id,
			'post_content' => wp_slash( $homepage_content ),
		),
		true
	);

	if ( is_wp_error( $result ) ) {
		set_transient(
			'jscasta_blocks_homepage_seed_error',
			$result->get_error_message(),
			MINUTE_IN_SECONDS
		);
		return;
	}

	update_option( 'jscasta_blocks_homepage_seeded_v1', '1', false );
	set_transient( 'jscasta_blocks_homepage_seeded', 1, MINUTE_IN_SECONDS );
}
add_action( 'admin_init', 'jscasta_blocks_seed_empty_front_page', 30 );

/**
 * Apply the approved correction pass to a homepage seeded by the first
 * migration. This only touches known JSCASTA homepage blocks.
 *
 * @param array[] $blocks Parsed WordPress blocks.
 * @return array[]
 */
function jscasta_blocks_correct_homepage_blocks( $blocks ) {
	$corrected = array();

	foreach ( $blocks as $block ) {
		if ( 'core/group' === $block['blockName'] ) {
			$class_name       = isset( $block['attrs']['className'] ) ? $block['attrs']['className'] : '';
			$is_home_section  = false !== strpos( $class_name, 'jscasta-section' );
			$is_proof_section = false !== strpos( $class_name, 'jscasta-proof-strip' );

			if ( $is_home_section || $is_proof_section ) {
				$block['attrs']['lock'] = array( 'remove' => true );
			}
		}

		if ( ! empty( $block['innerBlocks'] ) && ! empty( $block['innerContent'] ) ) {
			$inner_blocks  = array();
			$inner_content = array();
			$child_index   = 0;

			foreach ( $block['innerContent'] as $content_piece ) {
				if ( null !== $content_piece ) {
					$inner_content[] = $content_piece;
					continue;
				}

				if ( ! isset( $block['innerBlocks'][ $child_index ] ) ) {
					++$child_index;
					continue;
				}

				$child = jscasta_blocks_correct_homepage_blocks(
					array( $block['innerBlocks'][ $child_index ] )
				);
				++$child_index;

				if ( empty( $child ) ) {
					continue;
				}

				$inner_blocks[]  = $child[0];
				$inner_content[] = null;
			}

			$block['innerBlocks']  = $inner_blocks;
			$block['innerContent'] = $inner_content;
		}

		$corrected[] = $block;
	}

	return $corrected;
}

/**
 * Correct the existing editable Inicio content once without replacing it.
 */
function jscasta_blocks_correct_seeded_front_page() {
	if ( ! current_user_can( 'edit_pages' ) ) {
		return;
	}

	if ( '1' === get_option( 'jscasta_blocks_homepage_corrected_v2' ) ) {
		return;
	}

	$front_page_id = (int) get_option( 'page_on_front' );
	$front_page    = $front_page_id ? get_post( $front_page_id ) : null;

	if (
		! $front_page
		|| 'page' !== $front_page->post_type
		|| false === strpos( $front_page->post_content, 'jscasta-hero' )
	) {
		return;
	}

	$content = str_replace(
		array(
			'a Sydney corporate magician who gets the room talking.',
			'jscasta-form-shell__status',
		),
		array(
			'A Sydney corporate magician who gets the room talking.',
			'jscasta-inquiry__staging-notice',
		),
		$front_page->post_content
	);

	$content = serialize_blocks(
		jscasta_blocks_correct_homepage_blocks( parse_blocks( $content ) )
	);

	$result = wp_update_post(
		array(
			'ID'           => $front_page_id,
			'post_content' => wp_slash( $content ),
		),
		true
	);

	if ( is_wp_error( $result ) ) {
		set_transient(
			'jscasta_blocks_homepage_correction_error',
			$result->get_error_message(),
			MINUTE_IN_SECONDS
		);
		return;
	}

	update_option( 'jscasta_blocks_homepage_corrected_v2', '1', false );
	set_transient( 'jscasta_blocks_homepage_corrected', 1, MINUTE_IN_SECONDS );
}
add_action( 'admin_init', 'jscasta_blocks_correct_seeded_front_page', 40 );

/**
 * Refresh only untouched legacy header/footer customizations from the earlier
 * block-theme package. Other Site Editor changes remain intact.
 */
function jscasta_blocks_refresh_legacy_template_parts() {
	if ( ! current_user_can( 'edit_theme_options' ) ) {
		return;
	}

	if ( '1' === get_option( 'jscasta_blocks_template_parts_corrected_v1' ) ) {
		return;
	}

	$template_parts = get_block_templates(
		array( 'slug__in' => array( 'header', 'footer' ) ),
		'wp_template_part'
	);

	foreach ( $template_parts as $template_part ) {
		if ( 'custom' !== $template_part->source || empty( $template_part->wp_id ) ) {
			continue;
		}

		$post = get_post( $template_part->wp_id );

		if (
			! $post
			|| false === strpos( $post->post_content, 'wp:site-title' )
			|| false === strpos( $post->post_content, '/experiences/' )
		) {
			continue;
		}

		$slug      = sanitize_key( $template_part->slug );
		$file_path = get_theme_file_path( 'parts/' . $slug . '.html' );

		if ( ! in_array( $slug, array( 'header', 'footer' ), true ) || ! file_exists( $file_path ) ) {
			continue;
		}

		$content = file_get_contents( $file_path );

		if ( false === $content ) {
			continue;
		}

		wp_update_post(
			array(
				'ID'           => $post->ID,
				'post_content' => wp_slash( $content ),
			)
		);
	}

	update_option( 'jscasta_blocks_template_parts_corrected_v1', '1', false );
}
add_action( 'admin_init', 'jscasta_blocks_refresh_legacy_template_parts', 45 );

/**
 * Add a More work link to a controlled Navigation block.
 *
 * @param string $content    Serialized block content.
 * @param string $class_name Navigation block class.
 * @return string
 */
function jscasta_blocks_restore_more_work_navigation_link( $content, $class_name ) {
	if ( false !== strpos( $content, '/experiences/' ) ) {
		return $content;
	}

	$pattern = sprintf(
		'/(<!-- wp:navigation \{[^>]*"className":"%s"[^>]*\} -->[\s\S]*?)(<!-- \/wp:navigation -->)/',
		preg_quote( $class_name, '/' )
	);
	$link    = "\n\t\t\t\t<!-- wp:navigation-link {\"label\":\"More work\",\"type\":\"custom\",\"url\":\"/experiences/\",\"kind\":\"custom\",\"isTopLevelLink\":true} /-->\n\t\t\t";

	return (string) preg_replace( $pattern, '$1' . $link . '$2', $content, 1 );
}

/**
 * Restore the approved More work links without replacing editable content.
 */
function jscasta_blocks_restore_more_work_links() {
	if ( ! current_user_can( 'edit_pages' ) ) {
		return;
	}

	if ( '1' === get_option( 'jscasta_blocks_more_work_restored_v1' ) ) {
		return;
	}

	$front_page_id = (int) get_option( 'page_on_front' );
	$front_page    = $front_page_id ? get_post( $front_page_id ) : null;

	if (
		$front_page
		&& 'page' === $front_page->post_type
		&& false !== strpos( $front_page->post_content, 'jscasta-about__buttons' )
		&& false === strpos( $front_page->post_content, '/experiences/' )
	) {
		$button  = "\n\t\t\t\t<!-- wp:button {\"className\":\"is-style-outline\"} -->\n\t\t\t\t<div class=\"wp-block-button is-style-outline\"><a class=\"wp-block-button__link wp-element-button\" href=\"/experiences/\">Explore more work</a></div>\n\t\t\t\t<!-- /wp:button -->\n\t\t\t";
		$content = preg_replace(
			'/(<!-- wp:buttons \{"className":"jscasta-about__buttons"\} -->[\s\S]*?)(<!-- \/wp:buttons -->)/',
			'$1' . $button . '$2',
			$front_page->post_content,
			1
		);

		if ( $content && $content !== $front_page->post_content ) {
			wp_update_post(
				array(
					'ID'           => $front_page_id,
					'post_content' => wp_slash( $content ),
				)
			);
		}
	}

	$template_parts = get_block_templates(
		array( 'slug__in' => array( 'header', 'footer' ) ),
		'wp_template_part'
	);

	foreach ( $template_parts as $template_part ) {
		if ( 'custom' !== $template_part->source || empty( $template_part->wp_id ) ) {
			continue;
		}

		$post = get_post( $template_part->wp_id );

		if ( ! $post || false !== strpos( $post->post_content, '/experiences/' ) ) {
			continue;
		}

		$class_name = 'header' === $template_part->slug
			? 'jscasta-primary-navigation'
			: 'jscasta-footer-navigation';
		$content    = jscasta_blocks_restore_more_work_navigation_link(
			$post->post_content,
			$class_name
		);

		if ( $content !== $post->post_content ) {
			wp_update_post(
				array(
					'ID'           => $post->ID,
					'post_content' => wp_slash( $content ),
				)
			);
		}
	}

	update_option( 'jscasta_blocks_more_work_restored_v1', '1', false );
}
add_action( 'admin_init', 'jscasta_blocks_restore_more_work_links', 50 );

/**
 * Load the first named block from one homepage pattern.
 *
 * @param string $file Pattern filename.
 * @return array|null
 */
function jscasta_blocks_get_pattern_primary_block( $file ) {
	$file_path = get_theme_file_path( 'patterns/' . sanitize_file_name( $file ) );

	if ( ! file_exists( $file_path ) ) {
		return null;
	}

	ob_start();
	include $file_path;
	$content = (string) ob_get_clean();

	foreach ( parse_blocks( $content ) as $block ) {
		if ( ! empty( $block['blockName'] ) ) {
			return $block;
		}
	}

	return null;
}

/**
 * Replace only the four top-level sections included in conversion pass 1.
 *
 * @param array[] $blocks       Parsed homepage blocks.
 * @param array   $replacements Replacement blocks keyed by section class.
 * @param array   $replaced     Section classes replaced during this pass.
 * @return array[]
 */
function jscasta_blocks_apply_conversion_pass_1_blocks( $blocks, $replacements, &$replaced ) {
	foreach ( $blocks as $index => $block ) {
		if ( 'core/group' !== $block['blockName'] ) {
			continue;
		}

		$class_name = isset( $block['attrs']['className'] )
			? (string) $block['attrs']['className']
			: '';
		$classes    = preg_split( '/\s+/', trim( $class_name ) );

		foreach ( $replacements as $section_class => $replacement ) {
			if ( ! in_array( $section_class, $classes, true ) ) {
				continue;
			}

			$blocks[ $index ]          = $replacement;
			$replaced[ $section_class ] = true;
			break;
		}
	}

	return $blocks;
}

/**
 * Apply landing-page conversion pass 1 to the existing editable Inicio page.
 *
 * The four target sections are replaced in their current positions. The
 * migration stops without writing if any expected section cannot be found.
 */
function jscasta_blocks_apply_conversion_pass_1() {
	if ( ! current_user_can( 'edit_pages' ) ) {
		return;
	}

	if ( '1' === get_option( 'jscasta_blocks_conversion_pass_1_v1' ) ) {
		return;
	}

	$front_page_id = (int) get_option( 'page_on_front' );
	$front_page    = $front_page_id ? get_post( $front_page_id ) : null;

	if (
		! $front_page
		|| 'page' !== $front_page->post_type
		|| false === strpos( $front_page->post_content, 'jscasta-hero' )
	) {
		return;
	}

	$pattern_files = array(
		'jscasta-hero'        => 'hero.php',
		'jscasta-outcome'     => 'outcome.php',
		'jscasta-proof-strip' => 'proof-strip.php',
		'jscasta-inquiry'     => 'inquiry.php',
	);
	$replacements = array();

	foreach ( $pattern_files as $section_class => $file ) {
		$replacement = jscasta_blocks_get_pattern_primary_block( $file );

		if ( ! $replacement ) {
			set_transient(
				'jscasta_blocks_conversion_pass_1_error',
				__( 'One or more conversion-pass patterns could not be loaded. No homepage content was changed.', 'jscasta-blocks' ),
				MINUTE_IN_SECONDS
			);
			return;
		}

		$replacements[ $section_class ] = $replacement;
	}

	$replaced = array();
	$blocks   = jscasta_blocks_apply_conversion_pass_1_blocks(
		parse_blocks( $front_page->post_content ),
		$replacements,
		$replaced
	);

	if ( count( $replaced ) !== count( $replacements ) ) {
		set_transient(
			'jscasta_blocks_conversion_pass_1_error',
			__( 'The four expected Inicio sections were not all found. No homepage content was changed.', 'jscasta-blocks' ),
			MINUTE_IN_SECONDS
		);
		return;
	}

	$result = wp_update_post(
		array(
			'ID'           => $front_page_id,
			'post_content' => wp_slash( serialize_blocks( $blocks ) ),
		),
		true
	);

	if ( is_wp_error( $result ) ) {
		set_transient(
			'jscasta_blocks_conversion_pass_1_error',
			$result->get_error_message(),
			MINUTE_IN_SECONDS
		);
		return;
	}

	update_option( 'jscasta_blocks_conversion_pass_1_v1', '1', false );
	set_transient( 'jscasta_blocks_conversion_pass_1_complete', 1, MINUTE_IN_SECONDS );
}
add_action( 'admin_init', 'jscasta_blocks_apply_conversion_pass_1', 55 );

/**
 * Apply the approved final Hero, Outcome, and early-proof correction.
 *
 * The three target sections are replaced in their current positions. Inquiry
 * and all lower homepage sections remain untouched.
 */
function jscasta_blocks_apply_conversion_pass_1_final_hero() {
	if ( ! current_user_can( 'edit_pages' ) ) {
		return;
	}

	if ( '1' === get_option( 'jscasta_blocks_conversion_pass_1_final_hero_v1' ) ) {
		return;
	}

	$front_page_id = (int) get_option( 'page_on_front' );
	$front_page    = $front_page_id ? get_post( $front_page_id ) : null;

	if (
		! $front_page
		|| 'page' !== $front_page->post_type
		|| false === strpos( $front_page->post_content, 'jscasta-hero' )
	) {
		return;
	}

	$pattern_files = array(
		'jscasta-hero'        => 'hero.php',
		'jscasta-outcome'     => 'outcome.php',
		'jscasta-proof-strip' => 'proof-strip.php',
	);
	$replacements = array();

	foreach ( $pattern_files as $section_class => $file ) {
		$replacement = jscasta_blocks_get_pattern_primary_block( $file );

		if ( ! $replacement ) {
			set_transient(
				'jscasta_blocks_final_hero_error',
				__( 'One or more final-correction patterns could not be loaded. No homepage content was changed.', 'jscasta-blocks' ),
				MINUTE_IN_SECONDS
			);
			return;
		}

		$replacements[ $section_class ] = $replacement;
	}

	$replaced = array();
	$blocks   = jscasta_blocks_apply_conversion_pass_1_blocks(
		parse_blocks( $front_page->post_content ),
		$replacements,
		$replaced
	);

	if ( count( $replaced ) !== count( $replacements ) ) {
		set_transient(
			'jscasta_blocks_final_hero_error',
			__( 'The expected Hero, Outcome, and proof sections were not all found. No homepage content was changed.', 'jscasta-blocks' ),
			MINUTE_IN_SECONDS
		);
		return;
	}

	$result = wp_update_post(
		array(
			'ID'           => $front_page_id,
			'post_content' => wp_slash( serialize_blocks( $blocks ) ),
		),
		true
	);

	if ( is_wp_error( $result ) ) {
		set_transient(
			'jscasta_blocks_final_hero_error',
			$result->get_error_message(),
			MINUTE_IN_SECONDS
		);
		return;
	}

	update_option( 'jscasta_blocks_conversion_pass_1_final_hero_v1', '1', false );
	set_transient( 'jscasta_blocks_final_hero_complete', 1, MINUTE_IN_SECONDS );
}
add_action( 'admin_init', 'jscasta_blocks_apply_conversion_pass_1_final_hero', 60 );

/**
 * Apply conversion pass 2A to the existing editable Inicio page.
 *
 * Outcome and process are replaced in their current positions. The organizer
 * section is removed. The migration stops without writing unless each target
 * appears exactly once, preventing partial updates or duplicate sections.
 */
function jscasta_blocks_apply_conversion_pass_2a() {
	if ( ! current_user_can( 'edit_pages' ) ) {
		return;
	}

	if ( '1' === get_option( 'jscasta_blocks_conversion_pass_2a_v1' ) ) {
		return;
	}

	$front_page_id = (int) get_option( 'page_on_front' );
	$front_page    = $front_page_id ? get_post( $front_page_id ) : null;

	if (
		! $front_page
		|| 'page' !== $front_page->post_type
		|| false === strpos( $front_page->post_content, 'jscasta-outcome' )
	) {
		return;
	}

	$pattern_files = array(
		'jscasta-outcome' => 'outcome.php',
		'jscasta-process' => 'how-it-works.php',
	);
	$replacements = array();

	foreach ( $pattern_files as $section_class => $file ) {
		$replacement = jscasta_blocks_get_pattern_primary_block( $file );

		if ( ! $replacement ) {
			set_transient(
				'jscasta_blocks_conversion_pass_2a_error',
				__( 'One or more conversion-pass patterns could not be loaded. No homepage content was changed.', 'jscasta-blocks' ),
				MINUTE_IN_SECONDS
			);
			return;
		}

		$replacements[ $section_class ] = $replacement;
	}

	$target_counts = array(
		'jscasta-outcome'  => 0,
		'jscasta-process'  => 0,
		'jscasta-benefits' => 0,
	);
	$blocks        = parse_blocks( $front_page->post_content );

	foreach ( $blocks as $block ) {
		if ( 'core/group' !== $block['blockName'] ) {
			continue;
		}

		$class_name = isset( $block['attrs']['className'] )
			? (string) $block['attrs']['className']
			: '';
		$classes    = preg_split( '/\s+/', trim( $class_name ) );

		foreach ( array_keys( $target_counts ) as $section_class ) {
			if ( in_array( $section_class, $classes, true ) ) {
				$target_counts[ $section_class ]++;
			}
		}
	}

	if ( array( 1, 1, 1 ) !== array_values( $target_counts ) ) {
		set_transient(
			'jscasta_blocks_conversion_pass_2a_error',
			__( 'The expected Outcome, process, and organizer sections were not each found exactly once. No homepage content was changed.', 'jscasta-blocks' ),
			MINUTE_IN_SECONDS
		);
		return;
	}

	$updated_blocks = array();

	foreach ( $blocks as $block ) {
		$class_name = isset( $block['attrs']['className'] )
			? (string) $block['attrs']['className']
			: '';
		$classes    = preg_split( '/\s+/', trim( $class_name ) );

		if (
			'core/group' === $block['blockName']
			&& in_array( 'jscasta-benefits', $classes, true )
		) {
			continue;
		}

		$replacement = null;

		if ( 'core/group' === $block['blockName'] ) {
			foreach ( $replacements as $section_class => $replacement_block ) {
				if ( in_array( $section_class, $classes, true ) ) {
					$replacement = $replacement_block;
					break;
				}
			}
		}

		$updated_blocks[] = $replacement ? $replacement : $block;
	}

	$result = wp_update_post(
		array(
			'ID'           => $front_page_id,
			'post_content' => wp_slash( serialize_blocks( $updated_blocks ) ),
		),
		true
	);

	if ( is_wp_error( $result ) ) {
		set_transient(
			'jscasta_blocks_conversion_pass_2a_error',
			$result->get_error_message(),
			MINUTE_IN_SECONDS
		);
		return;
	}

	update_option( 'jscasta_blocks_conversion_pass_2a_v1', '1', false );
	set_transient( 'jscasta_blocks_conversion_pass_2a_complete', 1, MINUTE_IN_SECONDS );
}
add_action( 'admin_init', 'jscasta_blocks_apply_conversion_pass_2a', 65 );

/**
 * Apply conversion pass 2B to the existing editable Inicio page.
 *
 * Four lower-page sections are replaced in their current positions. FAQ is
 * preserved, and one final CTA is placed immediately after it. The migration
 * stops without writing when target sections are missing or duplicated.
 */
function jscasta_blocks_apply_conversion_pass_2b() {
	if ( ! current_user_can( 'edit_pages' ) ) {
		return;
	}

	if ( '1' === get_option( 'jscasta_blocks_conversion_pass_2b_v1' ) ) {
		return;
	}

	$front_page_id = (int) get_option( 'page_on_front' );
	$front_page    = $front_page_id ? get_post( $front_page_id ) : null;

	if (
		! $front_page
		|| 'page' !== $front_page->post_type
		|| false === strpos( $front_page->post_content, 'jscasta-events' )
	) {
		return;
	}

	$pattern_files = array(
		'jscasta-events'      => 'best-fit-events.php',
		'jscasta-credibility' => 'credibility.php',
		'jscasta-formats'     => 'formats.php',
		'jscasta-about'       => 'about.php',
		'jscasta-final-cta'   => 'final-cta.php',
	);
	$replacements = array();

	foreach ( $pattern_files as $section_class => $file ) {
		$replacement = jscasta_blocks_get_pattern_primary_block( $file );

		if ( ! $replacement ) {
			set_transient(
				'jscasta_blocks_conversion_pass_2b_error',
				__( 'One or more lower-page patterns could not be loaded. No homepage content was changed.', 'jscasta-blocks' ),
				MINUTE_IN_SECONDS
			);
			return;
		}

		$replacements[ $section_class ] = $replacement;
	}

	$target_counts = array(
		'jscasta-events'      => 0,
		'jscasta-credibility' => 0,
		'jscasta-formats'     => 0,
		'jscasta-about'       => 0,
		'jscasta-faq'         => 0,
		'jscasta-final-cta'   => 0,
	);
	$blocks        = parse_blocks( $front_page->post_content );

	foreach ( $blocks as $block ) {
		if ( 'core/group' !== $block['blockName'] ) {
			continue;
		}

		$class_name = isset( $block['attrs']['className'] )
			? (string) $block['attrs']['className']
			: '';
		$classes    = preg_split( '/\s+/', trim( $class_name ) );

		foreach ( array_keys( $target_counts ) as $section_class ) {
			if ( in_array( $section_class, $classes, true ) ) {
				$target_counts[ $section_class ]++;
			}
		}
	}

	$required_classes = array(
		'jscasta-events',
		'jscasta-credibility',
		'jscasta-formats',
		'jscasta-about',
		'jscasta-faq',
	);

	foreach ( $required_classes as $section_class ) {
		if ( 1 !== $target_counts[ $section_class ] ) {
			set_transient(
				'jscasta_blocks_conversion_pass_2b_error',
				__( 'The expected lower-page sections were not each found exactly once. No homepage content was changed.', 'jscasta-blocks' ),
				MINUTE_IN_SECONDS
			);
			return;
		}
	}

	if ( $target_counts['jscasta-final-cta'] > 1 ) {
		set_transient(
			'jscasta_blocks_conversion_pass_2b_error',
			__( 'More than one final CTA was found. No homepage content was changed.', 'jscasta-blocks' ),
			MINUTE_IN_SECONDS
		);
		return;
	}

	$updated_blocks = array();
	$final_cta      = $replacements['jscasta-final-cta'];
	unset( $replacements['jscasta-final-cta'] );

	foreach ( $blocks as $block ) {
		$class_name = isset( $block['attrs']['className'] )
			? (string) $block['attrs']['className']
			: '';
		$classes    = preg_split( '/\s+/', trim( $class_name ) );

		if (
			'core/group' === $block['blockName']
			&& in_array( 'jscasta-final-cta', $classes, true )
		) {
			continue;
		}

		$replacement = null;

		if ( 'core/group' === $block['blockName'] ) {
			foreach ( $replacements as $section_class => $replacement_block ) {
				if ( in_array( $section_class, $classes, true ) ) {
					$replacement = $replacement_block;
					break;
				}
			}
		}

		$updated_blocks[] = $replacement ? $replacement : $block;

		if (
			'core/group' === $block['blockName']
			&& in_array( 'jscasta-faq', $classes, true )
		) {
			$updated_blocks[] = $final_cta;
		}
	}

	$result = wp_update_post(
		array(
			'ID'           => $front_page_id,
			'post_content' => wp_slash( serialize_blocks( $updated_blocks ) ),
		),
		true
	);

	if ( is_wp_error( $result ) ) {
		set_transient(
			'jscasta_blocks_conversion_pass_2b_error',
			$result->get_error_message(),
			MINUTE_IN_SECONDS
		);
		return;
	}

	update_option( 'jscasta_blocks_conversion_pass_2b_v1', '1', false );
	set_transient( 'jscasta_blocks_conversion_pass_2b_complete', 1, MINUTE_IN_SECONDS );
}
add_action( 'admin_init', 'jscasta_blocks_apply_conversion_pass_2b', 70 );

/**
 * Confirm the one-time homepage migration in the WordPress dashboard.
 */
function jscasta_blocks_homepage_seed_notice() {
	if ( get_transient( 'jscasta_blocks_homepage_seeded' ) ) {
		delete_transient( 'jscasta_blocks_homepage_seeded' );
		?>
		<div class="notice notice-success is-dismissible">
			<p><?php esc_html_e( 'The JSCASTA corporate homepage blocks were added to the existing front page. Open Pages > Inicio to edit them.', 'jscasta-blocks' ); ?></p>
		</div>
		<?php
	}

	$error = get_transient( 'jscasta_blocks_homepage_seed_error' );

	if ( $error ) {
		delete_transient( 'jscasta_blocks_homepage_seed_error' );
		?>
		<div class="notice notice-error">
			<p>
				<?php
				printf(
					/* translators: %s: WordPress error message. */
					esc_html__( 'The JSCASTA homepage blocks could not be added: %s', 'jscasta-blocks' ),
					esc_html( $error )
				);
				?>
			</p>
		</div>
		<?php
	}

	if ( get_transient( 'jscasta_blocks_homepage_corrected' ) ) {
		delete_transient( 'jscasta_blocks_homepage_corrected' );
		?>
		<div class="notice notice-success is-dismissible">
			<p><?php esc_html_e( 'The approved JSCASTA homepage corrections were applied to Pages > Inicio.', 'jscasta-blocks' ); ?></p>
		</div>
		<?php
	}

	$correction_error = get_transient( 'jscasta_blocks_homepage_correction_error' );

	if ( $correction_error ) {
		delete_transient( 'jscasta_blocks_homepage_correction_error' );
		?>
		<div class="notice notice-error">
			<p>
				<?php
				printf(
					/* translators: %s: WordPress error message. */
					esc_html__( 'The JSCASTA homepage corrections could not be applied: %s', 'jscasta-blocks' ),
					esc_html( $correction_error )
				);
				?>
			</p>
		</div>
		<?php
	}

	if ( get_transient( 'jscasta_blocks_conversion_pass_1_complete' ) ) {
		delete_transient( 'jscasta_blocks_conversion_pass_1_complete' );
		?>
		<div class="notice notice-success is-dismissible">
			<p><?php esc_html_e( 'Landing Page Conversion Pass 1 was applied to Pages > Inicio.', 'jscasta-blocks' ); ?></p>
		</div>
		<?php
	}

	$conversion_error = get_transient( 'jscasta_blocks_conversion_pass_1_error' );

	if ( $conversion_error ) {
		delete_transient( 'jscasta_blocks_conversion_pass_1_error' );
		?>
		<div class="notice notice-error">
			<p>
				<?php
				printf(
					/* translators: %s: WordPress error message. */
					esc_html__( 'Landing Page Conversion Pass 1 could not be applied: %s', 'jscasta-blocks' ),
					esc_html( $conversion_error )
				);
				?>
			</p>
		</div>
		<?php
	}

	if ( get_transient( 'jscasta_blocks_final_hero_complete' ) ) {
		delete_transient( 'jscasta_blocks_final_hero_complete' );
		?>
		<div class="notice notice-success is-dismissible">
			<p><?php esc_html_e( 'The final Hero, Outcome, and proof-strip correction was applied to Pages > Inicio.', 'jscasta-blocks' ); ?></p>
		</div>
		<?php
	}

	$final_hero_error = get_transient( 'jscasta_blocks_final_hero_error' );

	if ( $final_hero_error ) {
		delete_transient( 'jscasta_blocks_final_hero_error' );
		?>
		<div class="notice notice-error">
			<p>
				<?php
				printf(
					/* translators: %s: WordPress error message. */
					esc_html__( 'The final Hero correction could not be applied: %s', 'jscasta-blocks' ),
					esc_html( $final_hero_error )
				);
				?>
			</p>
		</div>
		<?php
	}

	if ( get_transient( 'jscasta_blocks_conversion_pass_2a_complete' ) ) {
		delete_transient( 'jscasta_blocks_conversion_pass_2a_complete' );
		?>
		<div class="notice notice-success is-dismissible">
			<p><?php esc_html_e( 'Landing Page Conversion Pass 2A was applied to Pages > Inicio.', 'jscasta-blocks' ); ?></p>
		</div>
		<?php
	}

	$conversion_pass_2a_error = get_transient( 'jscasta_blocks_conversion_pass_2a_error' );

	if ( $conversion_pass_2a_error ) {
		delete_transient( 'jscasta_blocks_conversion_pass_2a_error' );
		?>
		<div class="notice notice-error">
			<p>
				<?php
				printf(
					/* translators: %s: WordPress error message. */
					esc_html__( 'Landing Page Conversion Pass 2A could not be applied: %s', 'jscasta-blocks' ),
					esc_html( $conversion_pass_2a_error )
				);
				?>
			</p>
		</div>
		<?php
	}

	if ( get_transient( 'jscasta_blocks_conversion_pass_2b_complete' ) ) {
		delete_transient( 'jscasta_blocks_conversion_pass_2b_complete' );
		?>
		<div class="notice notice-success is-dismissible">
			<p><?php esc_html_e( 'Landing Page Conversion Pass 2B was applied to Pages > Inicio.', 'jscasta-blocks' ); ?></p>
		</div>
		<?php
	}

	$conversion_pass_2b_error = get_transient( 'jscasta_blocks_conversion_pass_2b_error' );

	if ( $conversion_pass_2b_error ) {
		delete_transient( 'jscasta_blocks_conversion_pass_2b_error' );
		?>
		<div class="notice notice-error">
			<p>
				<?php
				printf(
					/* translators: %s: WordPress error message. */
					esc_html__( 'Landing Page Conversion Pass 2B could not be applied: %s', 'jscasta-blocks' ),
					esc_html( $conversion_pass_2b_error )
				);
				?>
			</p>
		</div>
		<?php
	}
}
add_action( 'admin_notices', 'jscasta_blocks_homepage_seed_notice' );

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

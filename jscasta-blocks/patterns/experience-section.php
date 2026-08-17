<?php
/**
 * Title: Homepage experience media
 * Slug: jscasta/experience-section
 * Categories: jscasta/home
 * Keywords: jscasta, experience, media, video, homepage
 * Description: Standalone editable 16:9 experience media section for placement after the hero.
 * Inserter: yes
 */
?>

<!-- wp:group {"tagName":"section","align":"full","className":"jscasta-experience-section","lock":{"remove":true},"layout":{"type":"constrained"}} -->
<section class="wp-block-group alignfull jscasta-experience-section">
	<!-- wp:group {"align":"wide","className":"jscasta-experience-section__inner","layout":{"type":"constrained"}} -->
	<div class="wp-block-group alignwide jscasta-experience-section__inner">
		<!-- wp:image {"sizeSlug":"full","linkDestination":"none","className":"jscasta-media-placeholder"} -->
		<figure class="wp-block-image size-full jscasta-media-placeholder"><img src="<?php echo esc_url( wp_make_link_relative( get_theme_file_uri( 'assets/images/video-thumbnail.svg' ) ) ); ?>" alt="Editorial illustration representing a live JSCASTA performance"/><figcaption class="wp-element-caption">Selected live performance moments</figcaption></figure>
		<!-- /wp:image -->
	</div>
	<!-- /wp:group -->
</section>
<!-- /wp:group -->

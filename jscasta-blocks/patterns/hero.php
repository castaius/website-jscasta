<?php
/**
 * Title: Homepage hero
 * Slug: jscasta/hero
 * Categories: featured, jscasta/home
 * Keywords: jscasta, corporate, homepage, hero
 * Description: Corporate strolling magic hero with media placeholder and primary actions.
 * Inserter: yes
 */
?>

<!-- wp:group {"tagName":"section","anchor":"home","align":"full","className":"jscasta-section jscasta-hero","backgroundColor":"midnight","textColor":"off-white","lock":{"remove":true},"layout":{"type":"constrained"}} -->
<section id="home" class="wp-block-group alignfull jscasta-section jscasta-hero has-off-white-color has-midnight-background-color has-text-color has-background">
	<!-- wp:columns {"align":"wide","verticalAlignment":"center","className":"jscasta-hero__grid"} -->
	<div class="wp-block-columns alignwide are-vertically-aligned-center jscasta-hero__grid">
		<!-- wp:column {"verticalAlignment":"center","width":"62%","className":"jscasta-hero__copy"} -->
		<div class="wp-block-column is-vertically-aligned-center jscasta-hero__copy" style="flex-basis:62%">
			<!-- wp:paragraph {"className":"jscasta-eyebrow"} -->
			<p class="jscasta-eyebrow">International corporate magician, based in Sydney</p>
			<!-- /wp:paragraph -->

			<!-- wp:heading {"level":1,"className":"jscasta-hero__title"} -->
			<h1 class="wp-block-heading jscasta-hero__title">Give your guests their own impossible moment.</h1>
			<!-- /wp:heading -->

			<!-- wp:paragraph {"fontSize":"lead","className":"jscasta-hero__subhead"} -->
			<p class="jscasta-hero__subhead has-lead-font-size">JSCASTA combines close-up magic, humour, storytelling, and psychology to create playful encounters that unfold inches away, often in your guests&rsquo; hands.</p>
			<!-- /wp:paragraph -->

			<!-- wp:buttons {"className":"jscasta-hero__buttons"} -->
			<div class="wp-block-buttons jscasta-hero__buttons">
				<!-- wp:button -->
				<div class="wp-block-button"><a class="wp-block-button__link wp-element-button" href="#contact">Tell me about your event</a></div>
				<!-- /wp:button -->
			</div>
			<!-- /wp:buttons -->

			<!-- wp:paragraph {"textColor":"silver","fontSize":"small","className":"jscasta-hero__service-area"} -->
			<p class="jscasta-hero__service-area has-silver-color has-text-color has-small-font-size">Based in Sydney and available across New South Wales. Interstate and international engagements are available by arrangement.</p>
			<!-- /wp:paragraph -->
		</div>
		<!-- /wp:column -->

		<!-- wp:column {"verticalAlignment":"center","width":"38%","className":"jscasta-hero__visual"} -->
		<div class="wp-block-column is-vertically-aligned-center jscasta-hero__visual" style="flex-basis:38%">
			<!-- wp:image {"sizeSlug":"full","linkDestination":"none","className":"jscasta-media-placeholder"} -->
			<figure class="wp-block-image size-full jscasta-media-placeholder"><img src="<?php echo esc_url( wp_make_link_relative( get_theme_file_uri( 'assets/images/video-thumbnail.svg' ) ) ); ?>" alt="Editorial illustration representing a live JSCASTA performance"/><figcaption class="wp-element-caption">Selected live performance moments</figcaption></figure>
			<!-- /wp:image -->
		</div>
		<!-- /wp:column -->
	</div>
	<!-- /wp:columns -->
</section>
<!-- /wp:group -->

<?php
/**
 * Title: Homepage about
 * Slug: jscasta/about
 * Categories: featured, jscasta/home
 * Keywords: jscasta, corporate, homepage, about
 * Description: Personal introduction to Juan Sebastian Castaneda and JSCASTA.
 * Inserter: yes
 */
?>

<!-- wp:group {"tagName":"section","anchor":"about","align":"full","className":"jscasta-section jscasta-about jscasta-section--light","backgroundColor":"off-white","textColor":"ink","lock":{"remove":true},"layout":{"type":"constrained"}} -->
<section id="about" class="wp-block-group alignfull jscasta-section jscasta-about jscasta-section--light has-ink-color has-off-white-background-color has-text-color has-background">
	<!-- wp:columns {"align":"wide","verticalAlignment":"center","className":"jscasta-about__grid"} -->
	<div class="wp-block-columns alignwide are-vertically-aligned-center jscasta-about__grid">
		<!-- wp:column {"verticalAlignment":"center","width":"42%"} -->
		<div class="wp-block-column is-vertically-aligned-center" style="flex-basis:42%">
			<!-- wp:image {"sizeSlug":"full","linkDestination":"none","className":"jscasta-about__portrait"} -->
			<figure class="wp-block-image size-full jscasta-about__portrait"><img src="<?php echo esc_url( wp_make_link_relative( get_theme_file_uri( 'assets/images/about-portrait.svg' ) ) ); ?>" alt="Editorial portrait artwork of JSCASTA"/></figure>
			<!-- /wp:image -->
		</div>
		<!-- /wp:column -->

		<!-- wp:column {"verticalAlignment":"center","width":"58%","className":"jscasta-about__copy"} -->
		<div class="wp-block-column is-vertically-aligned-center jscasta-about__copy" style="flex-basis:58%">
			<!-- wp:paragraph {"className":"jscasta-eyebrow jscasta-eyebrow--dark"} -->
			<p class="jscasta-eyebrow jscasta-eyebrow--dark">About JSCASTA</p>
			<!-- /wp:paragraph -->
			<!-- wp:heading {"level":2,"className":"jscasta-section-title"} -->
			<h2 class="wp-block-heading jscasta-section-title">Curious, quick on his feet, and genuinely interested in people.</h2>
			<!-- /wp:heading -->
			<!-- wp:paragraph {"textColor":"muted-ink","fontSize":"lead"} -->
			<p class="has-muted-ink-color has-text-color has-lead-font-size">Juan Sebasti&aacute;n Casta&ntilde;eda is the magician behind JSCASTA. His style combines close-up magic, humour, and storytelling with close attention to the personalities in front of him.</p>
			<!-- /wp:paragraph -->
			<!-- wp:paragraph {"textColor":"muted-ink"} -->
			<p class="has-muted-ink-color has-text-color">Born in Colombia and now based in Sydney, he performs in English and Spanish for audiences across cultures, industries, and event formats.</p>
			<!-- /wp:paragraph -->

			<!-- wp:buttons {"className":"jscasta-about__buttons"} -->
			<div class="wp-block-buttons jscasta-about__buttons">
				<!-- wp:button -->
				<div class="wp-block-button"><a class="wp-block-button__link wp-element-button" href="#contact">Tell me about your event</a></div>
				<!-- /wp:button -->
				<!-- wp:button {"className":"is-style-outline"} -->
				<div class="wp-block-button is-style-outline"><a class="wp-block-button__link wp-element-button" href="/experiences/">Explore more work</a></div>
				<!-- /wp:button -->
			</div>
			<!-- /wp:buttons -->
		</div>
		<!-- /wp:column -->
	</div>
	<!-- /wp:columns -->
</section>
<!-- /wp:group -->

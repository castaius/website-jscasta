<?php
/**
 * Title: Homepage inquiry shell
 * Slug: jscasta/inquiry
 * Categories: featured, jscasta/home
 * Keywords: jscasta, corporate, homepage, inquiry
 * Description: Non-functional visual shell for the future inquiry form integration.
 * Inserter: yes
 */
?>

<!-- wp:group {"tagName":"section","anchor":"contact","align":"full","className":"jscasta-section jscasta-inquiry","backgroundColor":"black","textColor":"off-white","lock":{"remove":true},"layout":{"type":"constrained"}} -->
<section id="contact" class="wp-block-group alignfull jscasta-section jscasta-inquiry has-off-white-color has-black-background-color has-text-color has-background">
	<!-- wp:columns {"align":"wide","className":"jscasta-split jscasta-inquiry__grid"} -->
	<div class="wp-block-columns alignwide jscasta-split jscasta-inquiry__grid">
		<!-- wp:column {"width":"38%","className":"jscasta-inquiry__intro"} -->
		<div class="wp-block-column jscasta-inquiry__intro" style="flex-basis:38%">
			<!-- wp:paragraph {"className":"jscasta-eyebrow"} -->
			<p class="jscasta-eyebrow">Inquiry</p>
			<!-- /wp:paragraph -->

			<!-- wp:heading {"level":2,"className":"jscasta-section-title jscasta-section-title--major"} -->
			<h2 class="wp-block-heading jscasta-section-title jscasta-section-title--major">Tell me about your event.</h2>
			<!-- /wp:heading -->

			<!-- wp:paragraph {"textColor":"silver","fontSize":"lead"} -->
			<p class="has-silver-color has-text-color has-lead-font-size">Share the basic details and JSCASTA will personally review your event and respond with the best next step.</p>
			<!-- /wp:paragraph -->

			<!-- wp:group {"className":"jscasta-inquiry__fallback","layout":{"type":"constrained"}} -->
			<div class="wp-block-group jscasta-inquiry__fallback">
				<!-- wp:paragraph {"textColor":"silver","fontSize":"small"} -->
				<p class="has-silver-color has-text-color has-small-font-size">Prefer email?</p>
				<!-- /wp:paragraph -->
				<!-- wp:paragraph -->
				<p><a href="mailto:booking@jscasta.com">booking@jscasta.com</a></p>
				<!-- /wp:paragraph -->
			</div>
			<!-- /wp:group -->
		</div>
		<!-- /wp:column -->

		<!-- wp:column {"width":"62%"} -->
		<div class="wp-block-column" style="flex-basis:62%">
			<!-- wp:group {"className":"jscasta-form-shell","layout":{"type":"constrained"}} -->
			<div class="wp-block-group jscasta-form-shell">
				<!-- wp:paragraph {"className":"jscasta-inquiry__staging-notice"} -->
				<p class="jscasta-inquiry__staging-notice">Staging form preview: submissions are not connected.</p>
				<!-- /wp:paragraph -->

				<!-- wp:columns {"className":"jscasta-form-shell__row"} -->
				<div class="wp-block-columns jscasta-form-shell__row">
					<!-- wp:column -->
					<div class="wp-block-column">
						<!-- wp:paragraph {"className":"jscasta-field-label"} -->
						<p class="jscasta-field-label">Name</p>
						<!-- /wp:paragraph -->
						<!-- wp:group {"className":"jscasta-field-shell","layout":{"type":"constrained"}} -->
						<div class="wp-block-group jscasta-field-shell"><!-- wp:paragraph {"textColor":"silver"} --><p class="has-silver-color has-text-color">Your name</p><!-- /wp:paragraph --></div>
						<!-- /wp:group -->
					</div>
					<!-- /wp:column -->

					<!-- wp:column -->
					<div class="wp-block-column">
						<!-- wp:paragraph {"className":"jscasta-field-label"} -->
						<p class="jscasta-field-label">Email</p>
						<!-- /wp:paragraph -->
						<!-- wp:group {"className":"jscasta-field-shell","layout":{"type":"constrained"}} -->
						<div class="wp-block-group jscasta-field-shell"><!-- wp:paragraph {"textColor":"silver"} --><p class="has-silver-color has-text-color">you@example.com</p><!-- /wp:paragraph --></div>
						<!-- /wp:group -->
					</div>
					<!-- /wp:column -->
				</div>
				<!-- /wp:columns -->

				<!-- wp:columns {"className":"jscasta-form-shell__row"} -->
				<div class="wp-block-columns jscasta-form-shell__row">
					<!-- wp:column -->
					<div class="wp-block-column">
						<!-- wp:paragraph {"className":"jscasta-field-label"} -->
						<p class="jscasta-field-label">Company or organisation <small>(optional)</small></p>
						<!-- /wp:paragraph -->
						<!-- wp:group {"className":"jscasta-field-shell","layout":{"type":"constrained"}} -->
						<div class="wp-block-group jscasta-field-shell"><!-- wp:paragraph {"textColor":"silver"} --><p class="has-silver-color has-text-color">Organisation</p><!-- /wp:paragraph --></div>
						<!-- /wp:group -->
					</div>
					<!-- /wp:column -->

					<!-- wp:column -->
					<div class="wp-block-column">
						<!-- wp:paragraph {"className":"jscasta-field-label"} -->
						<p class="jscasta-field-label">Event date <small>(optional)</small></p>
						<!-- /wp:paragraph -->
						<!-- wp:group {"className":"jscasta-field-shell","layout":{"type":"constrained"}} -->
						<div class="wp-block-group jscasta-field-shell"><!-- wp:paragraph {"textColor":"silver"} --><p class="has-silver-color has-text-color">Date</p><!-- /wp:paragraph --></div>
						<!-- /wp:group -->
					</div>
					<!-- /wp:column -->
				</div>
				<!-- /wp:columns -->

				<!-- wp:paragraph {"className":"jscasta-field-label"} -->
				<p class="jscasta-field-label">Event location</p>
				<!-- /wp:paragraph -->
				<!-- wp:group {"className":"jscasta-field-shell","layout":{"type":"constrained"}} -->
				<div class="wp-block-group jscasta-field-shell">
					<!-- wp:paragraph {"textColor":"silver"} -->
					<p class="has-silver-color has-text-color">Sydney, NSW</p>
					<!-- /wp:paragraph -->
				</div>
				<!-- /wp:group -->

				<!-- wp:paragraph {"className":"jscasta-field-label"} -->
				<p class="jscasta-field-label">Tell me a little about the event and the guests</p>
				<!-- /wp:paragraph -->
				<!-- wp:group {"className":"jscasta-field-shell jscasta-field-shell--message","layout":{"type":"constrained"}} -->
				<div class="wp-block-group jscasta-field-shell jscasta-field-shell--message">
					<!-- wp:paragraph {"textColor":"silver"} -->
					<p class="has-silver-color has-text-color">Tell me what you are planning, who will be there, and anything that would help me understand the event.</p>
					<!-- /wp:paragraph -->
				</div>
				<!-- /wp:group -->

				<!-- wp:paragraph {"textColor":"silver","fontSize":"small","className":"jscasta-inquiry__expectations"} -->
				<p class="jscasta-inquiry__expectations has-silver-color has-text-color has-small-font-size">Submitting an inquiry does not reserve the date.<br>JSCASTA normally responds personally within approximately 2–4 working hours.</p>
				<!-- /wp:paragraph -->

				<!-- wp:group {"className":"jscasta-submit-shell","backgroundColor":"gold","textColor":"black","layout":{"type":"constrained"}} -->
				<div class="wp-block-group jscasta-submit-shell has-black-color has-gold-background-color has-text-color has-background">
					<!-- wp:paragraph {"align":"center"} -->
					<p class="has-text-align-center">Tell me about your event</p>
					<!-- /wp:paragraph -->
				</div>
				<!-- /wp:group -->
			</div>
			<!-- /wp:group -->
		</div>
		<!-- /wp:column -->
	</div>
	<!-- /wp:columns -->
</section>
<!-- /wp:group -->

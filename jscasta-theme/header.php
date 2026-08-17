<?php
/**
 * Theme header.
 *
 * @package JSCASTA
 */
?><!doctype html>
<html <?php language_attributes(); ?>>
  <head>
    <meta charset="<?php bloginfo( 'charset' ); ?>" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <?php wp_head(); ?>
  </head>
  <body <?php body_class(); ?>>
    <?php wp_body_open(); ?>
    <a class="skip-link" href="#main"><?php esc_html_e( 'Skip to content', 'jscasta' ); ?></a>
    <div class="custom-cursor" data-cursor aria-hidden="true"></div>

    <header class="site-header" data-header>
      <nav class="nav-shell" aria-label="<?php esc_attr_e( 'Primary navigation', 'jscasta' ); ?>">
        <a class="brand" href="<?php echo esc_url( home_url( '/#home' ) ); ?>" aria-label="<?php esc_attr_e( 'JSCASTA home', 'jscasta' ); ?>">
          <?php if ( has_custom_logo() ) : ?>
            <?php
            echo wp_get_attachment_image(
            	get_theme_mod( 'custom_logo' ),
            	'full',
            	false,
            	array(
            		'class' => 'custom-logo',
            		'alt'   => get_bloginfo( 'name' ),
            	)
            );
            ?>
          <?php else : ?>
            <img src="<?php echo jscasta_asset_uri( 'icons/mark.svg' ); ?>" alt="" width="34" height="34" />
            <span>JSCASTA</span>
          <?php endif; ?>
        </a>

        <button
          class="mobile-toggle"
          type="button"
          aria-label="<?php esc_attr_e( 'Open navigation menu', 'jscasta' ); ?>"
          aria-expanded="false"
          data-menu-toggle
        >
          <span></span>
          <span></span>
        </button>

        <div class="nav-panel" data-menu-panel>
          <ul class="nav-links">
            <li><a href="<?php echo esc_url( home_url( '/#how-it-works' ) ); ?>"><?php esc_html_e( 'How it works', 'jscasta' ); ?></a></li>
            <li><a href="<?php echo esc_url( home_url( '/#engagements' ) ); ?>"><?php esc_html_e( 'Formats', 'jscasta' ); ?></a></li>
            <li><a href="<?php echo esc_url( home_url( '/#events' ) ); ?>"><?php esc_html_e( 'Events', 'jscasta' ); ?></a></li>
            <li><a href="<?php echo esc_url( home_url( '/#credibility' ) ); ?>"><?php esc_html_e( 'Proof', 'jscasta' ); ?></a></li>
            <li><a href="<?php echo esc_url( home_url( '/experiences/' ) ); ?>"><?php esc_html_e( 'More work', 'jscasta' ); ?></a></li>
          </ul>
          <a class="button button-primary nav-cta" href="<?php echo esc_url( home_url( '/#contact' ) ); ?>">
            <?php esc_html_e( 'Tell me about your event', 'jscasta' ); ?>
          </a>
        </div>
      </nav>
    </header>

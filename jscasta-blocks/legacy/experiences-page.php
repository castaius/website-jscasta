<?php
/**
 * Render the preserved static More Work page at /experiences/.
 *
 * @package JSCASTA_Blocks
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$document_path = get_theme_file_path( 'legacy/experiences.html' );

if ( ! file_exists( $document_path ) ) {
	status_header( 404 );
	return;
}

$document = file_get_contents( $document_path );

if ( false === $document ) {
	status_header( 500 );
	return;
}

$base_url = trailingslashit( get_theme_file_uri( 'legacy' ) );
$home_url = home_url( '/' );

$document = str_replace( 'href="styles.css', 'href="' . esc_url( $base_url ) . 'styles.css', $document );
$document = str_replace( 'src="script.js', 'src="' . esc_url( $base_url ) . 'script.js', $document );
$document = str_replace( 'src="assets/', 'src="' . esc_url( $base_url ) . 'assets/', $document );
$document = str_replace( 'srcset="assets/', 'srcset="' . esc_url( $base_url ) . 'assets/', $document );
$document = str_replace( 'data-image="assets/', 'data-image="' . esc_url( $base_url ) . 'assets/', $document );
$document = str_replace( 'data-local-fallback="assets/', 'data-local-fallback="' . esc_url( $base_url ) . 'assets/', $document );
$document = str_replace( 'href="index.html"', 'href="' . esc_url( $home_url ) . '"', $document );
$document = str_replace( '<a class="brand" href="#home"', '<a class="brand" href="' . esc_url( $home_url ) . '"', $document );

status_header( 200 );
header( 'Content-Type: text/html; charset=' . get_bloginfo( 'charset' ) );

// The source is a trusted, repository-owned static document.
echo $document; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped

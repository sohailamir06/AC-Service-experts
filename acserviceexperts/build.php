<?php
/**
 * Build step: concatenates and minifies assets/css/src/*.css into assets/css/main.min.css.
 * Run from the theme folder:  php build.php
 * (No Node/npm needed. Edit the files in assets/css/src, then rebuild.)
 *
 * @package ACSE
 */

if ( 'cli' !== PHP_SAPI ) {
	exit;
}

$order = array( 'tokens', 'base', 'layout', 'components', 'pages', 'content' );
$css   = '';
foreach ( $order as $part ) {
	$css .= file_get_contents( __DIR__ . "/assets/css/src/$part.css" ) . "\n";
}

$min = preg_replace( '#/\*.*?\*/#s', '', $css );            // Comments.
$min = preg_replace( '/\s+/', ' ', $min );                   // Whitespace runs.
$min = preg_replace( '/\s*([{};,>])\s*/', '$1', $min );      // Around punctuation (":" kept: selectors like a :hover).
$min = preg_replace( '/;}/', '}', $min );
$min = trim( $min );

file_put_contents( __DIR__ . '/assets/css/main.min.css', "/* AC Service Experts — Modern theme. Built from assets/css/src. */\n" . $min . "\n" );
printf( "main.min.css: %s KB (from %s KB)\n", round( strlen( $min ) / 1024, 1 ), round( strlen( $css ) / 1024, 1 ) );

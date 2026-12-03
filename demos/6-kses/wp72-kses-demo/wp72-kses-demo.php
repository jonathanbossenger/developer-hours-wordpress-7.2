<?php
/**
 * Plugin Name: WP 7.2 Demo 6: wp_kses() on the HTML API
 * Description: Runs malformed markup through wp_kses_post() and shows the new HTML API output next to the legacy parser's output. Use the [wp72_kses] shortcode.
 * Version:     1.0.0
 */

defined( 'ABSPATH' ) || exit;

/**
 * Stage switch: uncomment this line to put the whole site back on the legacy parser.
 *
 * Core turns the new parser on with add_filter( 'wp_kses_force_legacy_parser', '__return_false' ),
 * so anything that returns true at a later priority opts out again.
 */
// add_filter( 'wp_kses_force_legacy_parser', '__return_true', 20 );

/**
 * Malformed markup, each with something kses has to deal with.
 */
function wp72_kses_demo_samples() {
	return array(
		'A script inside a paragraph'  => '<p>Hello <b>world<script>alert("hi")</script></p>',
		'Text that looks like tags'    => '<div>5 < 6 && 7 > 3</div><script>steal()</script>',
		'A broken-up script tag'       => '<p>Click</p><scr<script>ipt>alert(2)</script>',
		'Unquoted attributes and CSS'  => '<p class=intro>Hello</p ><img src=x onerror=alert(3)><style>body{display:none}</style>',
	);
}

/**
 * Same input, same function: once with the HTML API parser, once with the legacy parser.
 *
 * Priority 99 keeps the comparison the same whether or not the stage switch above is on.
 */
function wp72_kses_demo_run( $input ) {
	add_filter( 'wp_kses_force_legacy_parser', '__return_false', 99 );
	$new = wp_kses_post( $input );
	remove_filter( 'wp_kses_force_legacy_parser', '__return_false', 99 );

	add_filter( 'wp_kses_force_legacy_parser', '__return_true', 99 );
	$legacy = wp_kses_post( $input );
	remove_filter( 'wp_kses_force_legacy_parser', '__return_true', 99 );

	return array( $new, $legacy );
}

add_shortcode( 'wp72_kses', static function () {
	$site_legacy = apply_filters( 'wp_kses_force_legacy_parser', false );

	$html  = '<style>
		.wp72-kses { border-collapse: collapse; width: 100%; font-size: 0.85em; margin-bottom: 2em; }
		.wp72-kses th, .wp72-kses td { border: 1px solid #ccc; padding: 0.5em; vertical-align: top; text-align: left; }
		.wp72-kses code { white-space: pre-wrap; word-break: break-all; }
		.wp72-kses .new { background: #edfaef; }
		.wp72-kses .legacy { background: #fcf0f1; }
	</style>';
	$html .= '<p><strong>This site is using the ' . ( $site_legacy ? 'legacy parser' : 'HTML API parser' ) . '.</strong></p>';

	foreach ( wp72_kses_demo_samples() as $label => $input ) {
		list( $new, $legacy ) = wp72_kses_demo_run( $input );

		$html .= '<h3>' . esc_html( $label ) . '</h3>';
		$html .= '<table class="wp72-kses"><tbody>';
		$html .= '<tr><th>Input</th><td colspan="2"><code>' . esc_html( $input ) . '</code></td></tr>';
		$html .= '<tr><th></th><th class="new">7.2 (HTML API)</th><th class="legacy">Legacy parser</th></tr>';
		$html .= '<tr><th>Output</th><td class="new"><code>' . esc_html( $new ) . '</code></td><td class="legacy"><code>' . esc_html( $legacy ) . '</code></td></tr>';
		$html .= '<tr><th>Rendered</th><td class="new">' . $new . '</td><td class="legacy">' . $legacy . '</td></tr>';
		$html .= '</tbody></table>';
	}

	return $html;
} );

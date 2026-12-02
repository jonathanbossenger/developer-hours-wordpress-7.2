<?php
/**
 * Plugin Name: WP 7.2 Demo 5: Interactivity API
 * Description: A loading bar driven by core/router state.navigating, and trusted HTML rendered with data-wp-html.
 * Version:     1.0.0
 * Requires at least: 7.2
 */

defined( 'ABSPATH' ) || exit;

add_action( 'init', static function () {
	wp_register_script_module(
		'wp72-interactivity-demo',
		plugins_url( 'view.js', __FILE__ ),
		array( '@wordpress/interactivity' ),
		filemtime( __DIR__ . '/view.js' )
	);
} );

/**
 * 1. Loading bar: lives outside the Query Loop's router region, so it stays put
 *    while the router swaps the posts. Its class follows state.isLoading,
 *    which reads core/router's state.navigating (see view.js).
 */
add_action( 'wp_body_open', static function () {
	wp_enqueue_script_module( 'wp72-interactivity-demo' );

	echo wp_interactivity_process_directives(
		'<div data-wp-interactive="wp72Demo" class="wp72-loading-bar" data-wp-class--is-loading="state.isLoading"></div>'
	);
} );

add_action( 'wp_head', static function () {
	?>
	<style>
		.wp72-loading-bar { position: fixed; top: 0; left: 0; z-index: 100000; height: 4px; width: 0; opacity: 0; background: #3858e9; }
		.wp72-loading-bar.is-loading { width: 85%; opacity: 1; transition: width 1.5s ease-out; }
		.wp72-tip { padding: 1em; border: 1px dashed currentColor; min-height: 3em; }
	</style>
	<?php
} );

/**
 * Slow down paginated Query Loop requests so the bar is visible on a fast local site.
 * Demo only.
 */
add_action( 'template_redirect', static function () {
	foreach ( array_keys( $_GET ) as $key ) {
		if ( preg_match( '/^query-\d+-page$/', $key ) ) {
			usleep( 800000 );
			return;
		}
	}
} );

/**
 * 2. data-wp-html: trusted HTML from the server.
 *
 * wp_interactivity_as_dangerous_html() marks the string as trusted. It does NOT sanitize it.
 * Use it as [wp72_tip] in a post.
 */
add_shortcode( 'wp72_tip', static function () {
	wp_enqueue_script_module( 'wp72-interactivity-demo' );

	wp_interactivity_state(
		'wp72Demo',
		array(
			'tip' => wp_interactivity_as_dangerous_html(
				'<p><strong>Server tip:</strong> this HTML was rendered by PHP with <code>wp_interactivity_as_dangerous_html()</code>.</p>'
			),
		)
	);

	// Shortcode output isn't processed for directives automatically, so process it here.
	return wp_interactivity_process_directives( '<div data-wp-interactive="wp72Demo">
		<div class="wp72-tip" data-wp-html="state.tip"></div>
		<p>
			<button type="button" data-wp-on--click="actions.showClientTip">Show a client tip</button>
			<button type="button" data-wp-on--click="actions.showPlainString">Try a plain string</button>
		</p>
	</div>' );
} );

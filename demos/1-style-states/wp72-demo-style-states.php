<?php
/**
 * Plugin Name: WP 7.2 Demo 1 – Style state-aware control
 * Description: Adds a Letter spacing control to the Button block that follows the selected style state (Default, Hover, Focus…).
 * Version:     1.0.0
 * Requires at least: 7.2
 */

defined( 'ABSPATH' ) || exit;

add_action(
	'enqueue_block_editor_assets',
	static function () {
		$asset = require __DIR__ . '/build/index.asset.php';

		wp_enqueue_script(
			'wp72-demo-style-states',
			plugins_url( 'build/index.js', __FILE__ ),
			$asset['dependencies'],
			$asset['version'],
			true
		);
	}
);

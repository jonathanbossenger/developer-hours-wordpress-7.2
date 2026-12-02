<?php
/**
 * Plugin Name: WP 7.2 Demo 3: SVG admin icons
 * Description: A menu page and an admin bar node that use the new core-admin SVG icons, with a Dashicon fallback for earlier versions.
 * Version:     1.0.0
 */

defined( 'ABSPATH' ) || exit;

/**
 * 1. Admin menu: pass a namespaced icon name instead of a Dashicon.
 *
 * 7.2 renders 'core-admin/pin' as an inline SVG. Earlier versions don't know icon
 * names, so fall back to the matching Dashicon there.
 */
add_action( 'admin_menu', static function () {
	$icon = function_exists( 'wp_is_valid_icon_name' ) ? 'core-admin/pin' : 'dashicons-admin-post';

	add_menu_page(
		'Pinned notes',
		'Pinned notes',
		'edit_posts',
		'wp72-pinned-notes',
		'wp72_svg_icons_render_page',
		$icon,
		3
	);
} );

/**
 * 2. Admin bar: the new `icon` argument.
 *
 * 7.2 renders the SVG before the title. The title still carries the old empty
 * Dashicon span, which 7.2 hides when an SVG icon is present, and earlier versions
 * (which ignore `icon`) keep showing. One node, works on both.
 */
add_action( 'admin_bar_menu', static function ( WP_Admin_Bar $wp_admin_bar ) {
	$wp_admin_bar->add_node(
		array(
			'id'    => 'wp72-pinned-notes',
			'title' => '<span class="ab-icon dashicons-before dashicons-admin-post"></span><span class="ab-label">Pinned notes</span>',
			'href'  => admin_url( 'admin.php?page=wp72-pinned-notes' ),
			'icon'  => 'core-admin/pin',
		)
	);
}, 80 );

/**
 * The menu page: shows a few other core-admin icons with wp_get_icon().
 */
function wp72_svg_icons_render_page() {
	echo '<div class="wrap"><h1>Pinned notes</h1>';
	echo '<p>This menu item and the admin bar node both use <code>core-admin/pin</code>.</p>';
	echo '<p style="display:flex;gap:12px;align-items:center">';
	foreach ( array( 'core-admin/pin', 'core-admin/cart', 'core-admin/receipt', 'core-admin/home', 'core-admin/search' ) as $name ) {
		echo '<span title="' . esc_attr( $name ) . '" style="display:inline-flex;width:24px;height:24px">' . wp_get_icon( $name ) . '</span>';
	}
	echo '</p></div>';
}

<?php
/**
 * Plugin Name: WP 7.2 Demo 4: Abilities API
 * Description: An ability that uses required_capabilities (no permission_callback), and shows input validation and number-to-float preparation.
 * Version:     1.0.0
 * Requires at least: 7.2
 */

defined( 'ABSPATH' ) || exit;

add_action( 'wp_abilities_api_categories_init', static function () {
	wp_register_ability_category(
		'wp72-demo',
		array(
			'label'       => 'WP 7.2 demo',
			'description' => 'Abilities for the WordPress 7.2 Developer Hours demo.',
		)
	);
} );

add_action( 'wp_abilities_api_init', static function () {
	wp_register_ability(
		'wp72-demo/order-total',
		array(
			'label'                 => 'Calculate an order total',
			'description'           => 'Multiplies a price by a quantity.',
			'category'              => 'wp72-demo',

			// New in 7.2: every listed capability must pass. No permission_callback needed.
			'required_capabilities' => array( 'edit_posts' ),

			'input_schema'          => array(
				'type'                 => 'object',
				'properties'           => array(
					'price'    => array(
						'type'    => 'number',
						'minimum' => 0,
					),
					'quantity' => array(
						'type'    => 'integer',
						'minimum' => 1,
					),
				),
				'required'             => array( 'price', 'quantity' ),
				'additionalProperties' => false,
			),
			'output_schema'         => array(
				'type'       => 'object',
				'properties' => array(
					'price'         => array( 'type' => 'number' ),
					'price_type'    => array( 'type' => 'string' ),
					'quantity_type' => array( 'type' => 'string' ),
					'total'         => array( 'type' => 'number' ),
				),
			),
			'execute_callback'      => static function ( array $input ) {
				return array(
					'price'         => $input['price'],
					// 7.2 prepares input before this runs: a `number` is always a float now,
					// even when a PHP caller passes 10. Don't check it with is_int() or === 10.
					'price_type'    => gettype( $input['price'] ),
					'quantity_type' => gettype( $input['quantity'] ),
					'total'         => $input['price'] * $input['quantity'],
				);
			},
			'meta'                  => array(
				'show_in_rest' => true,
			),
		)
	);
} );

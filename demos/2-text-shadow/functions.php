<?php
/**
 * Registers the "Callout" Paragraph style. Its design lives in theme.json
 * under styles.blocks.core/paragraph.variations.callout.
 */
add_action(
	'init',
	static function () {
		register_block_style(
			'core/paragraph',
			array(
				'name'  => 'callout',
				'label' => __( 'Callout' ),
			)
		);
	}
);

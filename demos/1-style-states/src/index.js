/**
 * WordPress 7.2 demo: a custom control that follows the selected style state.
 *
 * Select a Button, switch the block to Hover (or Focus) in the inspector,
 * and this control reads and writes letter spacing for that state only.
 */
import { addFilter } from '@wordpress/hooks';
import { createHigherOrderComponent } from '@wordpress/compose';
import { useSelect } from '@wordpress/data';
import {
	InspectorControls,
	getStyleForState,
	setStyleForState,
	store as blockEditorStore,
} from '@wordpress/block-editor';
import {
	PanelBody,
	__experimentalToggleGroupControl as ToggleGroupControl,
	__experimentalToggleGroupControlOption as ToggleGroupControlOption,
} from '@wordpress/components';
import { __, sprintf } from '@wordpress/i18n';

const SPACINGS = [
	{ value: '0', label: __( 'None' ) },
	{ value: '0.05em', label: __( 'Wide' ) },
	{ value: '0.15em', label: __( 'Wider' ) },
	{ value: '0.3em', label: __( 'Widest' ) },
];

function describeState( state ) {
	const parts = [ state?.viewport, state?.pseudo ].filter(
		( part ) => part && part !== 'default'
	);
	return parts.length ? parts.join( ' ' ) : 'default';
}

function LetterSpacingStateControl( { clientId, attributes, setAttributes } ) {
	// 1. Read the state the user picked in the block inspector.
	//    Shape: { viewport: 'default' | '@mobile' | …, pseudo: 'default' | ':hover' | … }
	const selectedState = useSelect(
		( select ) =>
			select( blockEditorStore ).getSelectedBlockStyleState( clientId ),
		[ clientId ]
	);

	// 2. Get the slice of `style` that belongs to that state.
	const stateStyle = getStyleForState( attributes.style, selectedState ) || {};
	const value = stateStyle?.typography?.letterSpacing;

	// 3. Write back into that state only.
	const onChange = ( letterSpacing ) =>
		setAttributes( {
			style: setStyleForState( attributes.style, selectedState, {
				...stateStyle,
				typography: {
					...stateStyle.typography,
					letterSpacing,
				},
			} ),
		} );

	return (
		<PanelBody
			title={ sprintf(
				/* translators: %s: style state, e.g. ":hover" */
				__( 'Letter spacing (%s)' ),
				describeState( selectedState )
			) }
		>
			<ToggleGroupControl
				__next40pxDefaultSize
				isBlock
				isDeselectable
				label={ __( 'Letter spacing' ) }
				value={ value }
				onChange={ onChange }
			>
				{ SPACINGS.map( ( option ) => (
					<ToggleGroupControlOption key={ option.value } { ...option } />
				) ) }
			</ToggleGroupControl>
		</PanelBody>
	);
}

const withLetterSpacingStateControl = createHigherOrderComponent(
	( BlockEdit ) => ( props ) => {
		if ( props.name !== 'core/button' || ! props.isSelected ) {
			return <BlockEdit { ...props } />;
		}

		return (
			<>
				<BlockEdit { ...props } />

				{ /* Shown when the Default state is selected. */ }
				<InspectorControls group="styles">
					<LetterSpacingStateControl { ...props } />
				</InspectorControls>

				{ /* Shown when Hover, Focus, a viewport, etc. is selected. */ }
				<InspectorControls group="style-state">
					<LetterSpacingStateControl { ...props } />
				</InspectorControls>
			</>
		);
	},
	'withLetterSpacingStateControl'
);

addFilter(
	'editor.BlockEdit',
	'wp72-demo/letter-spacing-state-control',
	withLetterSpacingStateControl
);

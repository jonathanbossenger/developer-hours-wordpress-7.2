import { store, asDangerousHTML } from '@wordpress/interactivity';

// The router's store. `navigating` is truthy while a client-side navigation runs,
// and undefined until the first one. Replaces state.navigation.hasStarted / hasFinished.
const { state: routerState } = store( 'core/router' );

const { state } = store( 'wp72Demo', {
	state: {
		get isLoading() {
			return !! routerState.navigating;
		},
	},
	actions: {
		showClientTip() {
			// Trusted markup we wrote ourselves. asDangerousHTML() does not sanitize.
			state.tip = asDangerousHTML(
				'<p><strong>Client tip:</strong> set in the store with <code>asDangerousHTML()</code>.</p>'
			);
		},
		showPlainString() {
			// A plain string is never rendered: the element empties
			// (and SCRIPT_DEBUG logs a warning in the console).
			state.tip = '<p><strong>Plain string:</strong> you should not see this.</p>';
		},
	},
} );

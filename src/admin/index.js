/**
 * Program details panel (admin).
 */
import { createRoot } from '@wordpress/element';
import domReady from '@wordpress/dom-ready';

import ProgramPanel from './components/ProgramPanel';
import './style.scss';

domReady( () => {
	const root = document.getElementById( 'university-program-panel' );
	const input = document.getElementById( 'university-program-data' );

	if ( ! root || ! input ) {
		return;
	}

	let initial = {};
	try {
		initial = JSON.parse( input.value || '{}' );
	} catch ( error ) {
		initial = {};
	}

	createRoot( root ).render(
		<ProgramPanel initial={ initial } input={ input } />
	);
} );

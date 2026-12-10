/**
 * Click tracking.
 *
 * One listener on the document handles every element with data-track, so
 * cards added later by the programme filter work without re-binding.
 * The payload is sent with navigator.sendBeacon (or fetch keepalive), which
 * does not block or delay the click and survives page navigation.
 */
( function () {
	'use strict';

	const config = window.universityTracking;

	if ( ! config || ! config.endpoint ) {
		return;
	}

	/**
	 * Send one payload. Errors are ignored on purpose.
	 *
	 * @param {Object} payload Click payload.
	 */
	function send( payload ) {
		const body = JSON.stringify( payload );

		try {
			if ( window.navigator.sendBeacon ) {
				const blob = new Blob( [ body ], { type: 'application/json' } );
				if ( window.navigator.sendBeacon( config.endpoint, blob ) ) {
					return;
				}
			}

			if ( window.fetch ) {
				window
					.fetch( config.endpoint, {
						method: 'POST',
						body,
						keepalive: true,
						credentials: 'same-origin',
						headers: { 'Content-Type': 'application/json' },
					} )
					.catch( function () {} );
			}
		} catch ( error ) {
			// Tracking must never break the page.
		}
	}

	/**
	 * Read data-track from the clicked element (or its closest parent).
	 *
	 * @param {Event} event Click event.
	 */
	function onClick( event ) {
		// Only primary and middle clicks (middle = open in new tab).
		if ( event.type === 'auxclick' && event.button !== 1 ) {
			return;
		}

		const target = event.target;
		const element =
			target && target.closest ? target.closest( '[data-track]' ) : null;

		if ( ! element ) {
			return;
		}

		let payload;
		try {
			payload = JSON.parse( element.getAttribute( 'data-track' ) );
		} catch ( error ) {
			return; // Invalid JSON: ignore.
		}

		if ( payload && typeof payload === 'object' ) {
			send( payload );
		}
	}

	document.addEventListener( 'click', onClick, true );
	document.addEventListener( 'auxclick', onClick, true );
} )();

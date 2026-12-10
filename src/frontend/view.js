/**
 * Programme listing filter (WordPress Interactivity API).
 *
 * Filter links are normal links. With JavaScript the click is handled here:
 * the URL is updated with history.pushState and the cards are loaded from
 * the REST API (programs/v1/programs) without a page reload.
 */
import { store, getContext, getElement } from '@wordpress/interactivity';

/**
 * True for a plain left click (no new tab / window).
 *
 * @param {MouseEvent} event Click event.
 * @return {boolean} Plain click or not.
 */
const isPlainClick = ( event ) =>
	event.button === 0 &&
	! event.metaKey &&
	! event.ctrlKey &&
	! event.shiftKey &&
	! event.altKey;

const { state, actions } = store( 'university/programmes', {
	state: {
		get isEmpty() {
			return (
				! state.isLoading &&
				! state.hasError &&
				state.groups.every( ( group ) => group.programs.length === 0 )
			);
		},
		get isFilterActive() {
			return getContext().filter.type === state.type;
		},
		get filterCurrent() {
			return state.isFilterActive ? 'page' : false;
		},
		get programmesCrumbCurrent() {
			return state.type === '' ? 'page' : false;
		},
		get documentTitle() {
			return state.titleTemplate.replace( '%s', state.title );
		},
		get currentUrl() {
			return window.location.href;
		},
	},

	actions: {
		/**
		 * Filter link click: update the URL, then load the programmes.
		 *
		 * @param {MouseEvent} event Click event.
		 */
		*selectFilter( event ) {
			if ( ! isPlainClick( event ) ) {
				return;
			}

			event.preventDefault();

			const { type } = getContext().filter;
			if ( type === state.type && ! state.hasError ) {
				return;
			}

			const { ref } = getElement();
			// Keep the existing state: the Interactivity runtime stores its
			// session id there and reloads the page on Back if it is missing.
			window.history.pushState(
				{ ...window.history.state, programmeType: type },
				'',
				ref.href
			);

			yield actions.load( type );
		},

		/**
		 * Load the programmes of one type ('' = all) from the REST API.
		 *
		 * @param {string} type Program type slug.
		 */
		*load( type ) {
			state.type = type;
			state.isLoading = true;
			state.hasError = false;

			try {
				const url = new URL( state.restUrl );
				if ( type ) {
					url.searchParams.set( 'type', type );
				}

				const response = yield window.fetch( url.toString(), {
					headers: { Accept: 'application/json' },
				} );

				if ( ! response.ok ) {
					throw new Error( `HTTP ${ response.status }` );
				}

				const data = yield response.json();

				// A newer filter was chosen while this request was running.
				if ( state.type !== type ) {
					return;
				}

				state.groups = data.groups;
				state.title = data.title;
				state.typeName = data.typeName;
			} catch ( error ) {
				if ( state.type === type ) {
					state.hasError = true;
					state.groups = [];
				}
			} finally {
				if ( state.type === type ) {
					state.isLoading = false;
				}
			}
		},
	},

	callbacks: {
		/**
		 * Remember the first type, so Back can return to it.
		 */
		init() {
			window.history.replaceState(
				{ ...window.history.state, programmeType: state.initialType },
				''
			);
		},

		/**
		 * Browser Back/Forward between filters.
		 *
		 * @param {PopStateEvent} event Event.
		 */
		onPopState( event ) {
			const saved = event.state && event.state.programmeType;
			const type = typeof saved === 'string' ? saved : state.initialType;

			if ( type !== state.type ) {
				actions.load( type );
			}
		},

		updateDocumentTitle() {
			document.title = state.documentTitle;
		},
	},
} );

/**
 * Small helpers for the program panel.
 */

let counter = 0;

/**
 * Unique key for a repeater row (only used by React, never saved).
 *
 * @return {string} Key.
 */
export function rowKey() {
	counter += 1;
	return `row-${ Date.now() }-${ counter }`;
}

/**
 * Empty content section.
 *
 * @return {Object} Section.
 */
export function emptySection() {
	return {
		key: rowKey(),
		title: '',
		description: '',
		image_id: 0,
		image_url: '',
		open: true,
	};
}

/**
 * Move one item in an array.
 *
 * @param {Array}  list Items.
 * @param {number} from Old index.
 * @param {number} to   New index.
 * @return {Array} New array.
 */
export function moveItem( list, from, to ) {
	if ( to < 0 || to >= list.length || from === to ) {
		return list;
	}

	const next = [ ...list ];
	const [ item ] = next.splice( from, 1 );
	next.splice( to, 0, item );
	return next;
}

/**
 * Check the "2025-26" format (an en dash is accepted too). The second year
 * must follow the first.
 *
 * @param {string} value Academic year.
 * @return {boolean} Valid or not.
 */
export function isValidAcademicYear( value ) {
	const match = /^(\d{4})[-–](\d{2})$/.exec( value );

	if ( ! match ) {
		return false;
	}

	return (
		( parseInt( match[ 1 ], 10 ) + 1 ) % 100 === parseInt( match[ 2 ], 10 )
	);
}

/**
 * Data saved in the hidden field. UI-only keys are removed.
 *
 * @param {Object} state Panel state.
 * @return {string} JSON.
 */
export function toPayload( state ) {
	return JSON.stringify( {
		academic_year: state.academicYear.trim().replace( '–', '-' ),
		duration: state.duration.trim(),
		sections: state.sections.map( ( section ) => ( {
			title: section.title.trim(),
			description: section.description.trim(),
			image_id: section.image_id || 0,
		} ) ),
	} );
}

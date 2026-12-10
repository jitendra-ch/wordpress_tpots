/**
 * Root component: keeps the state and writes it to the hidden field.
 */
import { useEffect, useState } from '@wordpress/element';

import FactsCard from './FactsCard';
import SectionsCard from './SectionsCard';
import { rowKey, toPayload } from '../utils';

export default function ProgramPanel( { initial, input } ) {
	const [ academicYear, setAcademicYear ] = useState(
		initial.academic_year || ''
	);
	const [ duration, setDuration ] = useState( initial.duration || '' );
	const [ sections, setSections ] = useState( () =>
		( initial.sections || [] ).map( ( section ) => ( {
			key: rowKey(),
			title: section.title || '',
			description: section.description || '',
			image_id: section.image_id || 0,
			image_url: section.image_url || '',
			open: false,
		} ) )
	);

	useEffect( () => {
		input.value = toPayload( { academicYear, duration, sections } );
	}, [ academicYear, duration, sections, input ] );

	return (
		<div className="up-panel">
			<FactsCard
				academicYear={ academicYear }
				duration={ duration }
				onAcademicYearChange={ setAcademicYear }
				onDurationChange={ setDuration }
			/>
			<SectionsCard sections={ sections } onChange={ setSections } />
		</div>
	);
}

/**
 * Content sections repeater: add, remove, reorder (drag or buttons), collapse.
 */
import { useState } from '@wordpress/element';
import { __, sprintf, _n } from '@wordpress/i18n';

import SectionItem from './SectionItem';
import { emptySection, moveItem } from '../utils';

export default function SectionsCard( { sections, onChange } ) {
	const [ dragIndex, setDragIndex ] = useState( null );
	const [ overIndex, setOverIndex ] = useState( null );

	const update = ( index, changes ) => {
		onChange(
			sections.map( ( section, i ) =>
				i === index ? { ...section, ...changes } : section
			)
		);
	};

	const add = () => onChange( [ ...sections, emptySection() ] );
	const remove = ( index ) =>
		onChange( sections.filter( ( section, i ) => i !== index ) );
	const move = ( from, to ) => onChange( moveItem( sections, from, to ) );
	const toggleAll = ( open ) =>
		onChange( sections.map( ( section ) => ( { ...section, open } ) ) );

	const dragProps = ( index ) => ( {
		onDragStart: ( event ) => {
			setDragIndex( index );
			event.dataTransfer.effectAllowed = 'move';
			event.dataTransfer.setData( 'text/plain', String( index ) );
		},
		onDragOver: ( event ) => {
			if ( dragIndex === null ) {
				return;
			}
			event.preventDefault();
			setOverIndex( index );
		},
		onDrop: ( event ) => {
			event.preventDefault();
			if ( dragIndex !== null ) {
				move( dragIndex, index );
			}
			setDragIndex( null );
			setOverIndex( null );
		},
		onDragEnd: () => {
			setDragIndex( null );
			setOverIndex( null );
		},
	} );

	return (
		<section className="up-card">
			<header className="up-card__header up-card__header--row">
				<div>
					<h3 className="up-card__title">
						{ __( 'Content sections', 'university-programs' ) }
					</h3>
					<p className="up-card__hint">
						{ sprintf(
							/* translators: %d: number of sections. */
							_n(
								'%d section',
								'%d sections',
								sections.length,
								'university-programs'
							),
							sections.length
						) }
					</p>
				</div>
				{ sections.length > 1 && (
					<div className="up-card__tools">
						<button
							type="button"
							className="up-link"
							onClick={ () => toggleAll( true ) }
						>
							{ __( 'Expand all', 'university-programs' ) }
						</button>
						<button
							type="button"
							className="up-link"
							onClick={ () => toggleAll( false ) }
						>
							{ __( 'Collapse all', 'university-programs' ) }
						</button>
					</div>
				) }
			</header>

			{ sections.length === 0 ? (
				<div className="up-empty">
					<p>
						{ __(
							'No content sections yet.',
							'university-programs'
						) }
					</p>
					<p className="up-card__hint">
						{ __(
							'Sections appear on the program page below the main content.',
							'university-programs'
						) }
					</p>
				</div>
			) : (
				<ol className="up-sections">
					{ sections.map( ( section, index ) => (
						<SectionItem
							key={ section.key }
							section={ section }
							index={ index }
							total={ sections.length }
							isDragging={ dragIndex === index }
							isDropTarget={
								overIndex === index && dragIndex !== index
							}
							dragProps={ dragProps( index ) }
							onChange={ ( changes ) => update( index, changes ) }
							onMove={ ( to ) => move( index, to ) }
							onRemove={ () => remove( index ) }
						/>
					) ) }
				</ol>
			) }

			<button
				type="button"
				className="up-button up-button--primary"
				onClick={ add }
			>
				<span aria-hidden="true">+</span>{ ' ' }
				{ __( 'Add section', 'university-programs' ) }
			</button>
		</section>
	);
}

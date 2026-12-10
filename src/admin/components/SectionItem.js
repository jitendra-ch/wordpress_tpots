/**
 * One repeater row.
 */
import { useState } from '@wordpress/element';
import { __, sprintf } from '@wordpress/i18n';

import ImagePicker from './ImagePicker';

export default function SectionItem( {
	section,
	index,
	total,
	isDragging,
	isDropTarget,
	dragProps,
	onChange,
	onMove,
	onRemove,
} ) {
	const [ confirming, setConfirming ] = useState( false );
	const [ draggable, setDraggable ] = useState( false );
	const bodyId = `up-section-body-${ section.key }`;
	const label =
		section.title || __( 'Untitled section', 'university-programs' );
	const missingTitle =
		section.title.trim() === '' && section.description.trim() !== '';

	const classes = [
		'up-section',
		section.open ? 'is-open' : '',
		isDragging ? 'is-dragging' : '',
		isDropTarget ? 'is-drop-target' : '',
	].join( ' ' );

	return (
		<li
			className={ classes }
			draggable={ draggable }
			{ ...dragProps }
			onDragEnd={ ( event ) => {
				setDraggable( false );
				dragProps.onDragEnd( event );
			} }
		>
			<div className="up-section__head">
				<span
					className="up-section__handle"
					title={ __( 'Drag to reorder', 'university-programs' ) }
					onMouseDown={ () => setDraggable( true ) }
					onMouseUp={ () => setDraggable( false ) }
					aria-hidden="true"
				>
					⠿
				</span>
				<span className="up-section__number">{ index + 1 }</span>

				<button
					type="button"
					className="up-section__toggle"
					aria-expanded={ section.open }
					aria-controls={ bodyId }
					onClick={ () => onChange( { open: ! section.open } ) }
				>
					<span className="up-section__label">{ label }</span>
					{ section.image_id > 0 && (
						<span className="up-badge">
							{ __( 'Image', 'university-programs' ) }
						</span>
					) }
					<span className="up-section__chevron" aria-hidden="true" />
				</button>

				<div className="up-section__actions">
					<button
						type="button"
						className="up-icon-button"
						disabled={ index === 0 }
						onClick={ () => onMove( index - 1 ) }
						aria-label={ sprintf(
							/* translators: %s: section title. */
							__( 'Move "%s" up', 'university-programs' ),
							label
						) }
					>
						↑
					</button>
					<button
						type="button"
						className="up-icon-button"
						disabled={ index === total - 1 }
						onClick={ () => onMove( index + 1 ) }
						aria-label={ sprintf(
							/* translators: %s: section title. */
							__( 'Move "%s" down', 'university-programs' ),
							label
						) }
					>
						↓
					</button>
					{ confirming ? (
						<span className="up-confirm">
							<button
								type="button"
								className="up-link up-link--danger"
								onClick={ onRemove }
							>
								{ __( 'Remove', 'university-programs' ) }
							</button>
							<button
								type="button"
								className="up-link"
								onClick={ () => setConfirming( false ) }
							>
								{ __( 'Cancel', 'university-programs' ) }
							</button>
						</span>
					) : (
						<button
							type="button"
							className="up-icon-button up-icon-button--danger"
							onClick={ () => setConfirming( true ) }
							aria-label={ sprintf(
								/* translators: %s: section title. */
								__( 'Remove "%s"', 'university-programs' ),
								label
							) }
						>
							×
						</button>
					) }
				</div>
			</div>

			<div
				id={ bodyId }
				className="up-section__body"
				hidden={ ! section.open }
			>
				<div className="up-section__fields">
					<div
						className={ `up-field${
							missingTitle ? ' has-error' : ''
						}` }
					>
						<label htmlFor={ `${ bodyId }-title` }>
							{ __( 'Title', 'university-programs' ) }
						</label>
						<input
							id={ `${ bodyId }-title` }
							type="text"
							value={ section.title }
							maxLength={ 150 }
							aria-invalid={ missingTitle }
							onChange={ ( event ) =>
								onChange( { title: event.target.value } )
							}
						/>
						{ missingTitle && (
							<span className="up-field__help">
								{ __(
									'Please add a title for this section.',
									'university-programs'
								) }
							</span>
						) }
					</div>

					<div className="up-field">
						<label htmlFor={ `${ bodyId }-description` }>
							{ __( 'Description', 'university-programs' ) }
						</label>
						<textarea
							id={ `${ bodyId }-description` }
							rows={ 5 }
							value={ section.description }
							onChange={ ( event ) =>
								onChange( { description: event.target.value } )
							}
						/>
					</div>
				</div>

				<ImagePicker
					imageId={ section.image_id }
					imageUrl={ section.image_url }
					onChange={ ( image ) => onChange( image ) }
				/>
			</div>
		</li>
	);
}

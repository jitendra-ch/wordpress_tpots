/**
 * Academic year and duration.
 */
import { __ } from '@wordpress/i18n';

import { isValidAcademicYear } from '../utils';

export default function FactsCard( {
	academicYear,
	duration,
	onAcademicYearChange,
	onDurationChange,
} ) {
	const yearError =
		academicYear !== '' && ! isValidAcademicYear( academicYear.trim() );

	return (
		<section className="up-card">
			<header className="up-card__header">
				<h3 className="up-card__title">
					{ __( 'Key facts', 'university-programs' ) }
				</h3>
				<p className="up-card__hint">
					{ __(
						'Shown on the program card and the detail page.',
						'university-programs'
					) }
				</p>
			</header>

			<div className="up-grid">
				<div className={ `up-field${ yearError ? ' has-error' : '' }` }>
					<label htmlFor="up-academic-year">
						{ __( 'Academic Year', 'university-programs' ) }
					</label>
					<input
						id="up-academic-year"
						type="text"
						value={ academicYear }
						placeholder="2025-26"
						maxLength={ 7 }
						aria-invalid={ yearError }
						aria-describedby="up-academic-year-help"
						onChange={ ( event ) =>
							onAcademicYearChange( event.target.value )
						}
					/>
					<span id="up-academic-year-help" className="up-field__help">
						{ yearError
							? __(
									'Use the format 2025–26.',
									'university-programs'
							  )
							: __( 'Format: 2025–26', 'university-programs' ) }
					</span>
				</div>

				<div className="up-field">
					<label htmlFor="up-duration">
						{ __( 'Duration', 'university-programs' ) }
					</label>
					<input
						id="up-duration"
						type="text"
						value={ duration }
						placeholder={ __( '3 Years', 'university-programs' ) }
						maxLength={ 50 }
						onChange={ ( event ) =>
							onDurationChange( event.target.value )
						}
					/>
					<span className="up-field__help">
						{ __( 'Example: 3 Years', 'university-programs' ) }
					</span>
				</div>
			</div>
		</section>
	);
}

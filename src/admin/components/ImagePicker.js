/**
 * Optional image, picked from the media library with wp.media.
 */
import { useRef } from '@wordpress/element';
import { __ } from '@wordpress/i18n';

export default function ImagePicker( { imageId, imageUrl, onChange } ) {
	const frame = useRef( null );

	const open = () => {
		if ( ! window.wp || ! window.wp.media ) {
			return;
		}

		if ( ! frame.current ) {
			frame.current = window.wp.media( {
				title: __( 'Select section image', 'university-programs' ),
				button: { text: __( 'Use this image', 'university-programs' ) },
				library: { type: 'image' },
				multiple: false,
			} );
		}

		// Bind again so the callback always uses the latest onChange.
		frame.current.off( 'select' ).on( 'select', () => {
			const attachment = frame.current
				.state()
				.get( 'selection' )
				.first()
				.toJSON();
			const sizes = attachment.sizes || {};
			const preview = sizes.medium ||
				sizes.full || { url: attachment.url };

			onChange( { image_id: attachment.id, image_url: preview.url } );
		} );

		frame.current.open();
	};

	return (
		<div className="up-image">
			<span className="up-image__label">
				{ __( 'Image (optional)', 'university-programs' ) }
			</span>

			{ imageId > 0 ? (
				<>
					<img
						className="up-image__preview"
						src={ imageUrl }
						alt=""
					/>
					<div className="up-image__actions">
						<button
							type="button"
							className="up-button"
							onClick={ open }
						>
							{ __( 'Replace', 'university-programs' ) }
						</button>
						<button
							type="button"
							className="up-link up-link--danger"
							onClick={ () =>
								onChange( { image_id: 0, image_url: '' } )
							}
						>
							{ __( 'Remove image', 'university-programs' ) }
						</button>
					</div>
				</>
			) : (
				<button
					type="button"
					className="up-image__empty"
					onClick={ open }
				>
					<span aria-hidden="true">+</span>
					{ __( 'Select image', 'university-programs' ) }
				</button>
			) }
		</div>
	);
}

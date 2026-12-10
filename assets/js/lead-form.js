/**
 * "Register your interest" modal.
 *
 * Opens from any element with [data-enquiry-open], filters the dependent
 * selects, sends the form with fetch() and shows the thank you message.
 */
( function () {
	const modal = document.querySelector( '[data-lead-modal]' );

	if ( ! modal || typeof modal.showModal !== 'function' ) {
		return;
	}

	const form = modal.querySelector( '[data-lead-form]' );
	const success = modal.querySelector( '[data-lead-success]' );
	const errorBox = modal.querySelector( '[data-lead-error]' );
	const submit = modal.querySelector( '[data-lead-submit]' );
	const level = form.querySelector( '[data-lead-level]' );
	const programme = form.querySelector( '[data-lead-programme]' );
	const country = form.querySelector( '[data-lead-country]' );
	const city = form.querySelector( '[data-lead-city]' );

	/**
	 * Show only the optgroup that matches the parent select.
	 *
	 * @param {HTMLSelectElement} select    Child select.
	 * @param {string}            attribute Optgroup data attribute.
	 * @param {string}            value     Selected parent value.
	 */
	function filterGroups( select, attribute, value ) {
		select.querySelectorAll( 'optgroup' ).forEach( function ( group ) {
			const match = group.getAttribute( attribute ) === value;
			group.hidden = ! match;
			group.disabled = ! match;
		} );

		const current = select.options[ select.selectedIndex ];
		if ( current && current.parentElement.disabled ) {
			select.value = '';
		}
	}

	function setFieldError( field, message ) {
		const wrapper = field.closest( '.lead-form__field' );
		let note = wrapper.querySelector( '.lead-form__field-error' );

		if ( ! message ) {
			field.removeAttribute( 'aria-invalid' );
			if ( note ) {
				note.remove();
			}
			return;
		}

		if ( ! note ) {
			note = document.createElement( 'span' );
			note.className = 'lead-form__field-error';
			note.id = field.id + '-error';
			wrapper.appendChild( note );
		}

		note.textContent = message;
		field.setAttribute( 'aria-invalid', 'true' );
		field.setAttribute( 'aria-describedby', note.id );
	}

	function showError( message ) {
		errorBox.textContent = message;
		errorBox.hidden = ! message;
	}

	function resetForm() {
		form.reset();
		form.hidden = false;
		success.hidden = true;
		showError( '' );
		form.querySelectorAll( '[aria-invalid]' ).forEach( function ( field ) {
			setFieldError( field, '' );
		} );
		filterGroups( programme, 'data-level', '' );
		filterGroups( city, 'data-country', '' );
	}

	function showSuccess() {
		form.hidden = true;
		success.hidden = false;
		success.focus();
	}

	/**
	 * Open the modal. A trigger can pre-select a programme with data-programme.
	 *
	 * @param {HTMLElement|null} trigger Element that opened the modal.
	 */
	function open( trigger ) {
		resetForm();

		const programmeId = trigger
			? trigger.getAttribute( 'data-programme' )
			: '';
		if ( programmeId ) {
			const option = programme.querySelector(
				'option[value="' + programmeId + '"]'
			);
			if ( option ) {
				level.value = option.parentElement.getAttribute( 'data-level' );
				filterGroups( programme, 'data-level', level.value );
				programme.value = programmeId;
			}
		}

		modal.showModal();
	}

	function close() {
		modal.close();
	}

	document.addEventListener( 'click', function ( event ) {
		const trigger = event.target.closest( '[data-enquiry-open]' );

		if ( trigger ) {
			event.preventDefault();
			open( trigger );
		}
	} );

	modal
		.querySelector( '[data-lead-close]' )
		.addEventListener( 'click', close );

	// Close when the backdrop (outside the dialog box) is clicked.
	modal.addEventListener( 'click', function ( event ) {
		if ( event.target === modal ) {
			close();
		}
	} );

	level.addEventListener( 'change', function () {
		filterGroups( programme, 'data-level', level.value );
	} );

	country.addEventListener( 'change', function () {
		filterGroups( city, 'data-country', country.value );
	} );

	form.addEventListener( 'change', function ( event ) {
		if (
			event.target.hasAttribute( 'aria-invalid' ) &&
			event.target.value
		) {
			setFieldError( event.target, '' );
		}
	} );

	form.addEventListener( 'submit', function ( event ) {
		event.preventDefault();
		showError( '' );

		let firstInvalid = null;
		form.querySelectorAll( '[required]' ).forEach( function ( field ) {
			const empty =
				! field.value.trim() ||
				( field.type === 'tel' &&
					field.value.replace( /\D/g, '' ).length < 10 );
			setFieldError( field, empty ? form.dataset.msgRequired : '' );
			if ( empty && ! firstInvalid ) {
				firstInvalid = field;
			}
		} );

		if ( firstInvalid ) {
			showError( form.dataset.msgCheck );
			firstInvalid.focus();
			return;
		}

		submit.disabled = true;
		submit.classList.add( 'is-loading' );

		// getAttribute(): form.action would return the hidden input named "action".
		window
			.fetch( form.getAttribute( 'action' ), {
				method: 'POST',
				body: new window.FormData( form ),
				credentials: 'same-origin',
				headers: { Accept: 'application/json' },
			} )
			.then( function ( response ) {
				return response.json();
			} )
			.then( function ( result ) {
				if ( result.success ) {
					showSuccess();
					return;
				}

				const data = result.data || {};
				Object.keys( data.errors || {} ).forEach( function ( name ) {
					const field = form.elements[ name ];
					if ( field ) {
						setFieldError( field, data.errors[ name ] );
					}
				} );
				showError( data.message || form.dataset.msgFailed );
			} )
			.catch( function () {
				showError( form.dataset.msgFailed );
			} )
			.finally( function () {
				submit.disabled = false;
				submit.classList.remove( 'is-loading' );
			} );
	} );

	// Support links to #enquire and the no-JS redirect (?enquiry=sent).
	const params = new window.URLSearchParams( window.location.search );
	if ( window.location.hash === '#enquire' ) {
		open( null );
		if ( params.get( 'enquiry' ) === 'sent' ) {
			showSuccess();
		}
	}

	filterGroups( programme, 'data-level', '' );
	filterGroups( city, 'data-country', '' );
} )();

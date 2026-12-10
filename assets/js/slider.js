/**
 * Home page hero slider.
 *
 * Arrows, dots, keyboard support and autoplay that pauses on hover/focus.
 */
( function () {
	const slider = document.querySelector( '[data-slider]' );

	if ( ! slider ) {
		return;
	}

	const slides = slider.querySelectorAll( '[data-slide]' );

	if ( slides.length < 2 ) {
		return;
	}

	const dots = slider.querySelectorAll( '[data-slider-dot]' );
	const delay = 6000;
	let current = 0;
	let timer = null;

	function show( index ) {
		current = ( index + slides.length ) % slides.length;

		slides.forEach( function ( slide, i ) {
			const active = i === current;
			slide.hidden = ! active;
			slide.classList.toggle( 'is-active', active );
			slide.classList.toggle( 'is-entering', active );
		} );

		dots.forEach( function ( dot, i ) {
			const active = i === current;
			dot.classList.toggle( 'is-active', active );
			dot.setAttribute( 'aria-current', active ? 'true' : 'false' );
		} );
	}

	function stop() {
		window.clearInterval( timer );
		timer = null;
	}

	function start() {
		const reduceMotion = window.matchMedia(
			'(prefers-reduced-motion: reduce)'
		).matches;

		if ( ! reduceMotion && ! timer ) {
			timer = window.setInterval( function () {
				show( current + 1 );
			}, delay );
		}
	}

	slider
		.querySelector( '[data-slider-prev]' )
		.addEventListener( 'click', function () {
			show( current - 1 );
		} );

	slider
		.querySelector( '[data-slider-next]' )
		.addEventListener( 'click', function () {
			show( current + 1 );
		} );

	dots.forEach( function ( dot ) {
		dot.addEventListener( 'click', function () {
			show( parseInt( dot.dataset.sliderDot, 10 ) );
		} );
	} );

	slider.addEventListener( 'keydown', function ( event ) {
		if ( event.key === 'ArrowLeft' ) {
			show( current - 1 );
		} else if ( event.key === 'ArrowRight' ) {
			show( current + 1 );
		}
	} );

	slider.addEventListener( 'mouseenter', stop );
	slider.addEventListener( 'mouseleave', start );
	slider.addEventListener( 'focusin', stop );
	slider.addEventListener( 'focusout', start );

	start();
} )();

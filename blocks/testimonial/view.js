( function () {
	'use strict';

	function initSlider( slider ) {
		var track = slider.querySelector( '.testimonial-block__track' );
		var slides = slider.querySelectorAll( '.testimonial-block__slide' );
		var dots = slider.querySelectorAll( '.testimonial-block__dot' );
		var previous = slider.querySelector( '.testimonial-block__button--previous' );
		var next = slider.querySelector( '.testimonial-block__button--next' );
		var current = 0;
		var originalSlideCount = slides.length;
		var isResetting = false;

		if ( ! track || slides.length < 2 ) {
			return;
		}

		function getVisibleSlides() {
			return parseInt( getComputedStyle( slider ).getPropertyValue( '--testimonial-visible' ), 10 ) || 1;
		}

		function updateDots() {
			var visible = getVisibleSlides();
			var lastOriginalIndex = originalSlideCount - visible;
			var activeIndex = current > lastOriginalIndex ? 0 : current;
			dots.forEach( function ( dot, dotIndex ) {
				dot.classList.toggle( 'is-active', dotIndex === activeIndex );
				dot.setAttribute( 'aria-current', dotIndex === activeIndex ? 'true' : 'false' );
			} );
		}

		function showSlide( index, immediate ) {
			var visible = getVisibleSlides();
			var maxIndex = Math.max( 0, slides.length - visible );
			current = Math.min( maxIndex, Math.max( 0, index ) );
			track.style.transition = immediate ? 'none' : '';
			track.style.transform = 'translateX(-' + ( slides[ current ].offsetLeft - slides[ 0 ].offsetLeft ) + 'px)';
			updateDots();
		}

		function resetToFirstSlide() {
			isResetting = true;
			showSlide( 0, true );
			track.offsetHeight;
			track.style.transition = '';
			isResetting = false;
		}

		var initialVisible = getVisibleSlides();
		for ( var cloneIndex = 0; cloneIndex < initialVisible && cloneIndex < originalSlideCount; cloneIndex++ ) {
			track.appendChild( slides[ cloneIndex ].cloneNode( true ) );
		}
		slides = slider.querySelectorAll( '.testimonial-block__slide' );

		previous.addEventListener( 'click', function () {
			var visible = getVisibleSlides();
			showSlide( current <= 0 ? slides.length - visible : current - 1 );
		} );
		next.addEventListener( 'click', function () {
			var visible = getVisibleSlides();
			var lastOriginalIndex = originalSlideCount - visible;
			if ( isResetting ) {
				return;
			}
			if ( current >= lastOriginalIndex ) {
				current++;
				track.style.transform = 'translateX(-' + ( slides[ current ].offsetLeft - slides[ 0 ].offsetLeft ) + 'px)';
				updateDots();
				track.addEventListener( 'transitionend', resetToFirstSlide, { once: true } );
				return;
			}
			showSlide( current + 1 );
		} );
		dots.forEach( function ( dot ) {
			dot.addEventListener( 'click', function () {
				showSlide( parseInt( dot.getAttribute( 'data-slide-to' ), 10 ) || 0 );
			} );
		} );
		showSlide( 0 );
	}

	document.querySelectorAll( '.testimonial-block' ).forEach( initSlider );
}() );

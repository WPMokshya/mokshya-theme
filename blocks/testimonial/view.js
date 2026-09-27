( function () {
	'use strict';

	function initSlider( slider ) {
		var track = slider.querySelector( '.testimonial-block__track' );
		var slides = slider.querySelectorAll( '.testimonial-block__slide' );
		var dots = slider.querySelectorAll( '.testimonial-block__dot' );
		var previous = slider.querySelector( '.testimonial-block__button--previous' );
		var next = slider.querySelector( '.testimonial-block__button--next' );
		var current = 0;

		if ( ! track || slides.length < 2 ) {
			return;
		}

		function getVisibleSlides() {
			return parseInt( getComputedStyle( slider ).getPropertyValue( '--testimonial-visible' ), 10 ) || 1;
		}

		function showSlide( index ) {
			var visible = getVisibleSlides();
			var maxIndex = Math.max( 0, slides.length - visible );
			current = Math.min( maxIndex, Math.max( 0, index ) );
			track.style.transform = 'translateX(-' + ( slides[ current ].offsetLeft - slides[ 0 ].offsetLeft ) + 'px)';
			dots.forEach( function ( dot, dotIndex ) {
				dot.classList.toggle( 'is-active', dotIndex === current );
				dot.setAttribute( 'aria-current', dotIndex === current ? 'true' : 'false' );
			} );
		}

		previous.addEventListener( 'click', function () {
			var visible = getVisibleSlides();
			showSlide( current <= 0 ? slides.length - visible : current - 1 );
		} );
		next.addEventListener( 'click', function () {
			var visible = getVisibleSlides();
			showSlide( current >= slides.length - visible ? 0 : current + 1 );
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

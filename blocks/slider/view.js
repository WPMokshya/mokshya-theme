/**
 * Front-end behaviour for the mokshya/slider block.
 *
 * Vanilla JS, no dependencies. Scroll/snap does the heavy lifting for touch
 * swipe; this file adds arrows, pagination, autoplay and thumbnail nav on
 * top of that native scrolling.
 *
 * @package Mokshya
 */
( function () {
	'use strict';

	var PROGRESS_RING_CIRCUMFERENCE = 81.68;

	function initSlider( root ) {
		var track = root.querySelector( '.slider-block__track' );
		if ( ! track ) {
			return;
		}

		var slides = Array.prototype.slice.call( track.querySelectorAll( ':scope > .slider-block__slide' ) );
		var slideCount = slides.length;
		if ( slideCount === 0 ) {
			return;
		}

		var prevArrow = root.querySelector( '.slider-block__arrow--prev' );
		var nextArrow = root.querySelector( '.slider-block__arrow--next' );
		var paginationEl = root.querySelector( '.slider-block__pagination' );
		var thumbnailsEl = root.querySelector( '.slider-block__thumbnails' );
		var autoplayRing = root.querySelector( '.slider-block__autoplay-ring-fill' );

		var paginationStyle = root.dataset.paginationStyle || 'dots';
		var autoplayEnabled = root.dataset.autoplay === 'true';
		var autoplayInterval = Math.max( 2, parseInt( root.dataset.autoplayInterval, 10 ) || 5 ) * 1000;

		var reducedMotion = window.matchMedia && window.matchMedia( '(prefers-reduced-motion: reduce)' ).matches;
		if ( reducedMotion ) {
			track.style.scrollBehavior = 'auto';
			autoplayEnabled = false;
		}

		var currentIndex = 0;
		var autoplayTimer = null;
		var paginationButtons = [];
		var thumbnailButtons = [];

		function slideOffset( index ) {
			var slide = slides[ index ];
			return slide.getBoundingClientRect().left - track.getBoundingClientRect().left + track.scrollLeft;
		}

		function goToSlide( index ) {
			index = Math.max( 0, Math.min( slideCount - 1, index ) );
			track.scrollTo( { left: slideOffset( index ), behavior: reducedMotion ? 'auto' : 'smooth' } );
		}

		function updateActiveState( index ) {
			currentIndex = index;

			if ( prevArrow ) {
				prevArrow.disabled = index <= 0;
			}
			if ( nextArrow ) {
				nextArrow.disabled = index >= slideCount - 1;
			}

			paginationButtons.forEach( function ( button, buttonIndex ) {
				button.classList.toggle( 'is-active', buttonIndex === index );
				button.setAttribute( 'aria-selected', buttonIndex === index ? 'true' : 'false' );
			} );

			if ( paginationEl && 'progress' === paginationStyle ) {
				var fill = paginationEl.querySelector( '.slider-block__pagination-progress-fill' );
				if ( fill ) {
					fill.style.width = ( ( index + 1 ) / slideCount ) * 100 + '%';
				}
			}

			thumbnailButtons.forEach( function ( button, buttonIndex ) {
				button.classList.toggle( 'is-active', buttonIndex === index );
			} );
		}

		function buildPagination() {
			if ( ! paginationEl ) {
				return;
			}

			if ( 'progress' === paginationStyle ) {
				var fillEl = document.createElement( 'div' );
				fillEl.className = 'slider-block__pagination-progress-fill';
				paginationEl.appendChild( fillEl );
				return;
			}

			slides.forEach( function ( slide, index ) {
				var button = document.createElement( 'button' );
				button.type = 'button';
				button.className = 'slider-block__pagination-dot';
				button.setAttribute( 'role', 'tab' );
				button.setAttribute(
					'aria-label',
					( 'numbered' === paginationStyle ? 'Slide ' : 'Go to slide ' ) + ( index + 1 )
				);
				if ( 'numbered' === paginationStyle ) {
					button.textContent = String( index + 1 );
				}
				button.addEventListener( 'click', function () {
					goToSlide( index );
				} );
				paginationEl.appendChild( button );
				paginationButtons.push( button );
			} );
		}

		function buildThumbnails() {
			if ( ! thumbnailsEl ) {
				return;
			}

			slides.forEach( function ( slide, index ) {
				var button = document.createElement( 'button' );
				button.type = 'button';
				button.className = 'slider-block__thumbnail';
				button.setAttribute( 'role', 'tab' );
				button.setAttribute( 'aria-label', 'Show slide ' + ( index + 1 ) );

				var sourceImage = slide.querySelector( 'img' );
				if ( sourceImage && sourceImage.src ) {
					var thumbImage = document.createElement( 'img' );
					thumbImage.src = sourceImage.src;
					thumbImage.alt = '';
					button.appendChild( thumbImage );
				} else {
					var indexLabel = document.createElement( 'span' );
					indexLabel.className = 'slider-block__thumbnail-index';
					indexLabel.textContent = String( index + 1 );
					button.appendChild( indexLabel );
				}

				button.addEventListener( 'click', function () {
					goToSlide( index );
				} );
				thumbnailsEl.appendChild( button );
				thumbnailButtons.push( button );
			} );
		}

		function startAutoplayCycle() {
			if ( ! autoplayEnabled ) {
				return;
			}

			if ( autoplayRing ) {
				autoplayRing.classList.remove( 'is-animating' );
				autoplayRing.style.transitionDuration = '0s';
				autoplayRing.style.strokeDashoffset = String( PROGRESS_RING_CIRCUMFERENCE );

				window.requestAnimationFrame( function () {
					window.requestAnimationFrame( function () {
						autoplayRing.style.transitionDuration = autoplayInterval / 1000 + 's';
						autoplayRing.classList.add( 'is-animating' );
						autoplayRing.style.strokeDashoffset = '0';
					} );
				} );
			}

			autoplayTimer = window.setTimeout( function () {
				var nextIndex = currentIndex >= slideCount - 1 ? 0 : currentIndex + 1;
				goToSlide( nextIndex );
				startAutoplayCycle();
			}, autoplayInterval );
		}

		function stopAutoplay() {
			if ( autoplayTimer ) {
				window.clearTimeout( autoplayTimer );
				autoplayTimer = null;
			}
			if ( autoplayRing ) {
				autoplayRing.classList.remove( 'is-animating' );
			}
		}

		if ( prevArrow ) {
			prevArrow.addEventListener( 'click', function () {
				goToSlide( currentIndex - 1 );
			} );
		}

		if ( nextArrow ) {
			nextArrow.addEventListener( 'click', function () {
				goToSlide( currentIndex + 1 );
			} );
		}

		root.addEventListener( 'keydown', function ( event ) {
			if ( 'ArrowLeft' === event.key ) {
				event.preventDefault();
				goToSlide( currentIndex - 1 );
			} else if ( 'ArrowRight' === event.key ) {
				event.preventDefault();
				goToSlide( currentIndex + 1 );
			}
		} );

		if ( autoplayEnabled ) {
			root.addEventListener( 'pointerenter', stopAutoplay );
			root.addEventListener( 'focusin', stopAutoplay );
			root.addEventListener( 'pointerleave', startAutoplayCycle );
			root.addEventListener( 'focusout', function ( event ) {
				if ( ! root.contains( event.relatedTarget ) ) {
					startAutoplayCycle();
				}
			} );
		}

		buildPagination();
		buildThumbnails();

		if ( 'IntersectionObserver' in window ) {
			var observer = new IntersectionObserver(
				function ( entries ) {
					entries.forEach( function ( entry ) {
						if ( entry.isIntersecting ) {
							var index = slides.indexOf( entry.target );
							if ( index !== -1 ) {
								updateActiveState( index );
							}
						}
					} );
				},
				{ root: track, threshold: 0.6 }
			);
			slides.forEach( function ( slide ) {
				observer.observe( slide );
			} );
		} else {
			updateActiveState( 0 );
		}

		if ( autoplayEnabled ) {
			startAutoplayCycle();
		}
	}

	function init() {
		var sliders = document.querySelectorAll( '.slider-block' );
		Array.prototype.forEach.call( sliders, initSlider );
	}

	if ( 'loading' === document.readyState ) {
		document.addEventListener( 'DOMContentLoaded', init );
	} else {
		init();
	}
} )();

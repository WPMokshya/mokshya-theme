/**
 * Main JavaScript
 *
 * @package Mokshya
 */

(function($) {
    'use strict';

    // Mobile Menu Toggle
    $('.mobile-menu-toggle').on('click', function() {
        var toggle = $(this);
        var navigation = $('#' + toggle.attr('aria-controls'));
        var isExpanded = toggle.attr('aria-expanded') === 'true';

        toggle.toggleClass('active', !isExpanded);
        toggle.attr('aria-expanded', String(!isExpanded));
        navigation.toggleClass('active', !isExpanded);
        $('body').toggleClass('menu-open', !isExpanded);
    });

    $(document).on('keydown', function(event) {
        if (event.key !== 'Escape') {
            return;
        }

        $('.mobile-menu-toggle[aria-expanded="true"]').each(function() {
            var toggle = $(this);
            var navigation = $('#' + toggle.attr('aria-controls'));

            toggle.removeClass('active').attr('aria-expanded', 'false').trigger('focus');
            navigation.removeClass('active');
            $('body').removeClass('menu-open');
        });
    });

    // Sticky Header
    $(window).on('scroll', function() {
        var scroll = $(window).scrollTop();
        
        if (scroll >= 100) {
            $('header').addClass('sticky');
        } else {
            $('header').removeClass('sticky');
        }
    });

    // Smooth Scroll for Anchor Links
    $('a[href*="#"]').not('[href="#"]').not('[href="#0"]').on('click', function(event) {
        if (location.pathname.replace(/^\//, '') == this.pathname.replace(/^\//, '') && location.hostname == this.hostname) {
            var target = $(this.hash);
            target = target.length ? target : $('[name=' + this.hash.slice(1) + ']');
            
            if (target.length) {
                event.preventDefault();
                $('html, body').animate({
                    scrollTop: target.offset().top - 100
                }, 1000);
            }
        }
    });

    // Search Toggle
    $('.header-search-toggle').on('click', function() {
        $('.header-search-form').toggleClass('active');
    });

    // Close search on outside click
    $(document).on('click', function(e) {
        if (!$(e.target).closest('.header-search').length) {
            $('.header-search-form').removeClass('active');
        }
    });

    // Back to Top Button
    var backToTop = $('<button class="back-to-top" type="button" aria-label="Back to top"><svg class="mokshya-icon mokshya-icon-arrow-up" viewBox="0 0 24 24" aria-hidden="true" focusable="false" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="m5 11 7-7 7 7M12 4v16"></path></svg></button>');
    $('body').append(backToTop);

    $(window).on('scroll', function() {
        if ($(window).scrollTop() > 300) {
            backToTop.addClass('show');
        } else {
            backToTop.removeClass('show');
        }
    });

    backToTop.on('click', function(e) {
        e.preventDefault();
        $('html, body').animate({ scrollTop: 0 }, 500);
    });

    // Initialize on document ready
    $(document).ready(function() {
        // Add fade-in animation to elements
        $('.post-thumbnail, .entry-header').addClass('fade-in');
        
        // Responsive tables
        $('table').wrap('<div class="table-responsive"></div>');
        
        // External links
        $('a[href^="http"]').not('[href*="' + location.hostname + '"]').attr({
            target: '_blank',
            rel: 'noopener noreferrer'
        });
    });

    // Window resize handler
    var resizeTimer;
    $(window).on('resize', function() {
        clearTimeout(resizeTimer);
        resizeTimer = setTimeout(function() {
            // Add responsive adjustments here
            if ($(window).width() > 768) {
                $('.primary-navigation').removeClass('active');
                $('.mobile-menu-toggle').removeClass('active').attr('aria-expanded', 'false');
                $('body').removeClass('menu-open');
            }
        }, 250);
    });

})(jQuery);


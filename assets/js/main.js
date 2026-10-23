/**
 * Main JavaScript
 *
 * @package Mokshya
 */

(function() {
    'use strict';

    var prefersReducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    var backToTop = document.createElement('button');
    var icon = '<svg class="mokshya-icon mokshya-icon-arrow-up" viewBox="0 0 24 24" aria-hidden="true" focusable="false" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="m5 11 7-7 7 7M12 4v16"></path></svg>';
    var scrollTicking = false;

    function closeMobileMenu(restoreFocus) {
        document.querySelectorAll('.mobile-menu-toggle[aria-expanded="true"]').forEach(function(toggle) {
            var navigation = document.getElementById(toggle.getAttribute('aria-controls'));

            toggle.classList.remove('active');
            toggle.setAttribute('aria-expanded', 'false');
            if (navigation) {
                navigation.classList.remove('active');
            }
            if (restoreFocus) {
                toggle.focus();
            }
        });
        document.body.classList.remove('menu-open');
    }

    function updateScrollState() {
        var isScrolled = window.scrollY >= 100;
        var header = document.querySelector('header');

        if (header && header.classList.contains('mokshya-header-sticky')) {
            header.classList.toggle('sticky', isScrolled);
        }
        backToTop.classList.toggle('show', window.scrollY > 300);
        scrollTicking = false;
    }

    document.querySelectorAll('.mobile-menu-toggle').forEach(function(toggle) {
        toggle.addEventListener('click', function() {
            var navigation = document.getElementById(toggle.getAttribute('aria-controls'));
            var isExpanded = toggle.getAttribute('aria-expanded') === 'true';

            toggle.classList.toggle('active', !isExpanded);
            toggle.setAttribute('aria-expanded', String(!isExpanded));
            if (navigation) {
                navigation.classList.toggle('active', !isExpanded);
            }
            document.body.classList.toggle('menu-open', !isExpanded);
        });
    });

    document.addEventListener('keydown', function(event) {
        if (event.key === 'Escape') {
            closeMobileMenu(true);
        }
    });

    window.addEventListener('scroll', function() {
        if (!scrollTicking) {
            window.requestAnimationFrame(updateScrollState);
            scrollTicking = true;
        }
    }, { passive: true });

    document.querySelectorAll('a[href*="#"]:not([href="#"]):not([href="#0"])').forEach(function(link) {
        link.addEventListener('click', function(event) {
            if (location.pathname !== link.pathname || location.hostname !== link.hostname) {
                return;
            }

            var target = document.getElementById(link.hash.slice(1)) || document.querySelector('[name="' + link.hash.slice(1) + '"]');

            if (target) {
                event.preventDefault();
                target.scrollIntoView({ behavior: prefersReducedMotion ? 'auto' : 'smooth' });
            }
        });
    });

    document.querySelectorAll('.header-search-toggle').forEach(function(toggle) {
        toggle.addEventListener('click', function() {
            document.querySelectorAll('.header-search-form').forEach(function(form) {
                form.classList.toggle('active');
            });
        });
    });

    document.addEventListener('click', function(event) {
        if (!event.target.closest('.header-search')) {
            document.querySelectorAll('.header-search-form').forEach(function(form) {
                form.classList.remove('active');
            });
        }
    });

    backToTop.className = 'back-to-top';
    backToTop.type = 'button';
    backToTop.setAttribute('aria-label', (window.mokshyaLocalize && window.mokshyaLocalize.backToTopLabel) || 'Back to top');
    backToTop.innerHTML = icon;
    document.body.appendChild(backToTop);
    backToTop.addEventListener('click', function() {
        window.scrollTo({ top: 0, behavior: prefersReducedMotion ? 'auto' : 'smooth' });
    });

    document.querySelectorAll('table').forEach(function(table) {
        var wrapper = document.createElement('div');
        wrapper.className = 'table-responsive';
        table.parentNode.insertBefore(wrapper, table);
        wrapper.appendChild(table);
    });

    if (!prefersReducedMotion) {
        document.querySelectorAll('.post-thumbnail, .entry-header').forEach(function(element) {
            element.classList.add('fade-in');
        });
    }

    window.addEventListener('resize', function() {
        if (window.innerWidth > 768) {
            closeMobileMenu(false);
        }
    });

    updateScrollState();
})();


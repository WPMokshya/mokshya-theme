/**
 * Customizer Controls
 *
 * @package Mokshya
 */

(function(api, $) {
    'use strict';

    function setPageSelectionDisabled(disabled) {
        ['page_on_front', 'page_for_posts'].forEach(function(controlId) {
            var control = api.control(controlId);

            if (!control) {
                return;
            }

            control.container
                .toggleClass('is-disabled', disabled)
                .attr('aria-disabled', disabled ? 'true' : 'false')
                .find('select')
                .prop('disabled', disabled);
        });
    }

    api('show_on_front', function(setting) {
        setting.bind(function(value) {
            setPageSelectionDisabled(value !== 'page');
        });

        setPageSelectionDisabled(setting.get() !== 'page');
    });
})(wp.customize, jQuery);

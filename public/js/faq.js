(function ($) {
    'use strict';

    $(function () {
        $('.faq-block').each(function () {
            var $block = $(this);

            $block.on('click', '.faq-block__button', function () {
                var $button = $(this);
                var answerId = $button.attr('aria-controls');
                var $answer = $('#' + answerId);
                var isOpen = $button.attr('aria-expanded') === 'true';

                if (!isOpen) {
                    $block.find('.faq-block__button[aria-expanded="true"]').not($button).each(function () {
                        var $otherButton = $(this);
                        var otherAnswerId = $otherButton.attr('aria-controls');

                        $otherButton.attr('aria-expanded', 'false');
                        $otherButton.closest('.faq-block__item').removeClass('faq-block__item--open');
                        $('#' + otherAnswerId)
                            .attr('aria-hidden', 'true')
                            .stop(true, true)
                            .slideUp(200);
                    });
                }

                $button.attr('aria-expanded', isOpen ? 'false' : 'true');
                $button.closest('.faq-block__item').toggleClass('faq-block__item--open', !isOpen);
                $answer
                    .attr('aria-hidden', isOpen ? 'true' : 'false')
                    .stop(true, true)
                    [isOpen ? 'slideUp' : 'slideDown'](200);
            });
        });

        $('.js-product-faq-tab').on('click', function () {
            var faq = document.getElementById('product-faq');

            if (typeof window.checkTabsActive === 'function') {
                window.checkTabsActive('tab-description');
            }

            if (faq) {
                window.setTimeout(function () {
                    faq.scrollIntoView({ behavior: 'smooth', block: 'start' });
                }, 0);
            }
        });
    });
}(jQuery));

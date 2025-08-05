jQuery(document).ready(function($) {
    var $headerDiv = $('.wp-block-site-logo');
    var $logoImg = $('.logo-y-menu .wp-block-site-logo img');
    var offsetOriginal = $headerDiv.offset().top;

    $(window).scroll(function() {
        if ($(window).scrollTop() > offsetOriginal) {
            // Aplica sticky (sin translateX)
            $headerDiv.addClass('fixed-header');
            // Reduce el logo al 50%
            $logoImg.css('transform', 'scale(0.5)');
        } else {
            // Vuelve al estado normal
            $headerDiv.removeClass('fixed-header');
            $logoImg.css('transform', 'scale(1)');
        }
    });
});
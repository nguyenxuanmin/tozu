$(document).ready(function() {
    const csrfToken = $('meta[name="csrf-token"]').attr('content');
    const header = $('.header');

    window.onscroll = function () {
        if (window.pageYOffset > 130) {
            header.addClass('header-fixed');
            $('#scrollToTop').fadeIn();
        } else {
            header.removeClass('header-fixed');
            $('#scrollToTop').fadeOut();
        }
    };

    $('#scrollToTop').click(function() {
        $('html, body').animate({ scrollTop: 0 }, 'smooth');
        return false;
    });

    if ($('.my-slider').length) {
        $('.my-slider').slick({
            slidesToShow: 1,
            slidesToScroll: 1,
            nextArrow:
                '<div class="slick-arrow slick-next"><i class="fa-solid fa-right-long"></i></div>',
            prevArrow:
                '<div class="slick-arrow slick-prev"><i class="fa-solid fa-left-long"></i></div>',
            autoplay: true,
            arrows: true,
            fade: true,
            autoplaySpeed: 2000
        });
    }
});
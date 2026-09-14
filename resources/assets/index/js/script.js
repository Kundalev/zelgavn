$(document).ready(function () {

    "use strict";

    $(window).scroll(function () {
        if ($(window).scrollTop() > 50) {
            $('.header').addClass('fixed');
        }
        else {
            $('.header').removeClass('fixed');
        }
    });

    $('.main__slider').slick({
        infinite: true,
        slidesToShow: 1,
        slidesToScroll: 1,
        autoplay: true,
        autoplaySpeed: 5000,
        adaptiveHeight: false,
        fade: true,
        cssEase: 'linear',
        arrows: false,
        dots: true,
    });

    $('.horizontal-slider').slick({
        infinite: true,
        slidesToShow: 1,
        slidesToScroll: 1,
        adaptiveHeight: true,
        variableWidth: true,
        responsive: [
            {
                breakpoint: 990,
                settings: {
                    arrows: false,
                    dots: false,
                }
            }]
    });

    $('.time-slider').slick({
        infinite: false,
        slidesToShow: 8,
        swipeToSlide: true,
        adaptiveHeight: true,
        variableWidth: true,
        arrows: true,
        responsive: [
            {
                breakpoint: 1380,
                settings: {
                    slidesToShow: 6,
                }
            }]
    });

    $('.house-list .item__slider').slick({
        infinite: true,
        slidesToShow: 1,
        slidesToScroll: 1,
        swipeToSlide: true,
        adaptiveHeight: true,
        arrows: false,
        dots: true,
    });

    $('.genplan-list .item__slider').slick({
        infinite: true,
        slidesToShow: 1,
        slidesToScroll: 1,
        swipeToSlide: true,
        adaptiveHeight: true,
        arrows: false,
        dots: true,
    });

    $('.single__slider').slick({
        infinite: true,
        slidesToShow: 1,
        slidesToScroll: 1,
        swipeToSlide: true,
        adaptiveHeight: true,
        responsive: [
            {
                breakpoint: 576,
                settings: {
                    arrows: false,
                }
            }]
    });

    var winWidth = $(window).width();
    if (winWidth < 768) {
        $('.news__inner_slider').slick({
            infinite: true,
            slidesToShow: 1,
            slidesToScroll: 1,
            adaptiveHeight: true,
            variableWidth: true,
            arrows: false,
            dots: false,
        });
    }

    if (winWidth < 991) {
        $('.realty-type__inner').slick({
            infinite: true,
            slidesToShow: 1,
            slidesToScroll: 1,
            adaptiveHeight: true,
            variableWidth: true,
            arrows: false,
            dots: false,
        });
    }

    svg4everybody();

    // $('.news__more').click(function () {
    //     $(this).css('display', 'none');
    // });

    // var polygonScale = winWidth * 1.325 / 1905;
    // $('.house-fasad .map polygon').css({transform: 'scale(' + polygonScale + ')'});

    $('.house-fasad .map polygon').hover(
        function () {
            $(this).mousemove(function (e) {
                var type = $(this).data("type");
                var address = $(this).data("address");
                var desc = $(this).data("desc");
                var img = $(this).data("img");

                if (!desc && !img) {
                    return
                }

                var mouseX = e.pageX;
                var mouseY = e.pageY - $('.house-fasad').offset().top;
                var top = mouseY - 10;
                var left = mouseX - 260;

                $('.house-info').css({display: 'flex', top: top, left: left});

                $('.house-info__type').html(type);
                $('.house-info__address').html(address);
                $('.house-info__desc').html(desc);
                if (img) {
                    $('.house-info').css({
                        "background": "linear-gradient(180deg, rgba(34, 34, 34, 0.75) 0%, rgba(34, 34, 34, 0.75) 100%), url(" + img + ")",
                        "background-size": "cover",
                        "background-repeat": "no-repeat",
                        "background-position": "center"
                    });
                } else {
                    $('.house-info').css({
                        "background": "linear-gradient(180deg, rgba(34, 34, 34, 0.75) 0%, rgba(34, 34, 34, 0.75) 100%), url('../assets/index/img/house-info.jpg')",
                        "background-size": "cover",
                        "background-repeat": "no-repeat"
                    });
                }
            });
        },
        function () {
            $('.house-info').hide();
        });
});


$(document).on('submit', '.js-form-ajax', sendForm);
$(document).on('click', '.js-show-more', showMore);
$(document).on('change', '.js-form-filter', changeFormFilter);
$(document).on('input', '.js-form-filter js-form-filter-input', changeInputFormFilter);

function showMore (e) {
    e.preventDefault();

    let $button = $(this);
    let url = $(this).data('url');
    let counter = $(this).data('counter');
    let target = $(this).data('target');

    let $wrapper = $(target)

    let data = {};
    data.page = counter;

    $.ajax({
        type: "GET",
        url:url,
        data:data,
        success: function(data) {
            $wrapper.append(data.view)

            if (!data.is_more) {
                $button.remove()
            }
        },
    });

    counter = counter + 1;
    $(this).data('counter', counter)
};

function sendForm (e) {
    e.preventDefault();

    $('.js-error-message').remove();
    $('.input-wrapper_error').removeClass('input-wrapper_error');

    let $form = $(this);

    $replaceSendStart = '<input class="btn-green btn-grey js-button-replace" type="submit" value="Отправка данных">';
    $replaceSendClose = '<input class="btn-green btn-send" type="button" disabled value="Заявка отправлена">';

    let $button = $form.find('.js-button-replace').replaceWith($replaceSendStart)

    $.ajax({
        type: "POST",
        url: $form.attr('action'),
        data: $form.serialize(),
        success: function(data) {
            if ($form.hasClass('js-form-modal')) {
                $form.closest('.modal').modal('hide')
                $('#modal-check').modal('show');
            }

            $form[0].reset()
            $form.find('.js-button-replace').replaceWith($replaceSendClose)
        },
        error: function(data) {
            $.each(data.responseJSON.errors, function (input, errors) {
                var $input = $form.find(':input[name="' + input + '"]');

                if ($input.length) {
                    var $wrapper = $input.closest('.input-wrapper');

                    if ($wrapper.length) {
                        let error= '<span class="js-error-message">Данные некорректны</span>'

                        $wrapper.addClass('input-wrapper_error').prepend(error)
                    }
                }

                $form.find('.js-button-replace').replaceWith($button)
            });
        },
    });
};

var timeOutVar
function changeInputFormFilter (e) {
    e.preventDefault();

    let form = $(this).closest('.js-form-filter')

    clearTimeout(timeOutVar);
    timeOutVar= setTimeout(function(){ sendFormFilter($(form)); }, 350);
}

function changeFormFilter (e) {
    e.preventDefault();

    let $form = $(this)

    sendFormFilter($form)
};

function sendFormFilter ($form) {
    $.ajax({
        type: "GET",
        url: $form.attr('action'),
        data: $form.serialize(),
        success: function(data) {
            let target =  $form.data('target');

            $(target).html(data)
        },
    });
};

function makeDelay(ms) {
    var timer = 0;
    return function(callback){
        clearTimeout (timer);
        timer = setTimeout(callback, ms);
    };
};

function setPolygonFacade() {
    $('.js-polygon').each(function(i,elem) {
        let mapId = $(elem).attr('data-polygon-id');

        let image = document.getElementById('image-map-facade');

        let compensationX = image.naturalWidth / image.width;
        let compensationY = image.naturalHeight / image.height;

        let points = '';

        $('.image-mapper-point[data-map-id="' + mapId + '"]').each(function(i,elem) {
            let realCx = $(elem).attr('data-cx-real');
            let realCy = $(elem).attr('data-cy-real');

            let x = Math.round(realCx / compensationX);
            let y = Math.round(realCy / compensationY);

            let coordinates = x + ',' + y

            points ? points = points + ',' + coordinates : points = points +  coordinates;
        });

        $(elem).attr('points', points);
    });
}

function imageMapInit() {
    if (! document.getElementById('image-map-facade')) {
        return false;
    }

    setPolygonFacade()
}

$('#image-map-facade').on('load', function(){
    imageMapInit()
});

$(window).resize(function() {
    let img = document.getElementById('image-map-facade');

    if(img && img.complete){
        imageMapInit()
    }
});

$("#image-map-facade").one("load", function() {
    // do stuff
}).each(function() {
    if(this.complete) {
        $(this).trigger('load'); // For jQuery < 3.0
    }
});
// $("form").submit(function(){
//   var $link;
//   $link = $('#modal_anwer_link');
//   console.log(123123);
//   console.log($link);
// });





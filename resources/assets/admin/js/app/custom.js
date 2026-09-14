$(document).on('click', '.js-btn-clone', function (e) {
    e.preventDefault()

    let counter = $(this).data('counter');

    let $item = $(this).next('.js-clone-item')

    $itemClone = $item.clone().removeClass('d-none').removeClass('js-clone-item')

    $itemClone.find('input').each(function(i,elem) {
        let name = $(elem).attr('name');

        if (name) {
            name = name.replace('js-clone-counter', counter)
        }

        $(elem).attr('name', name);

        name = $(elem).attr('data-name-before');

        if (name) {
            name = name.replace('js-clone-counter', counter)
        }

        $(elem).attr('data-name-before', name);

        name = $(elem).attr('data-map-id');

        if (name) {
            name = name.replace('js-clone-counter', counter)
        }

        $(elem).attr('data-map-id', name);
    });

    $itemClone.find('button').each(function(i,elem) {
        let name = $(elem).attr('data-map-id');

        if (name) {
            name = name.replace('js-clone-counter', counter)
        }

        $(elem).attr('data-map-id', name);
    });

    $itemClone.find('label').each(function(i,elem) {
        let name = $(elem).attr('for');

        if (name) {
            name = name.replace('js-clone-counter', counter)
        }

        $(elem).attr('for', name);
    });

    $itemClone.find('textarea').each(function(i,elem) {
        let name = $(elem).attr('name');

        if (name) {
            name = name.replace('js-clone-counter', counter)
        }

        $(elem).attr('name', name);
    });

    $itemClone.find('select').each(function(i,elem) {
        let name = $(elem).attr('name');

        if (name) {
            name = name.replace('js-clone-counter', counter)
        }

        $(elem).attr('name', name);
    });


    if ($(this).hasClass('js-btn-clone-first')) {
        $(this).parent().find('.js-btn-clone').first().before($itemClone.html())
    } else {
        $(this).before($itemClone.html())
    }

    $(this).data('counter', counter + 1).siblings(".js-btn-clone").data('counter', counter + 1);

    window.selectize()
    window.wysiwygInit()
});

$(document).on('click', '.js-btn-delete', function (e) {
    e.preventDefault()

    let item = this.closest('.js-remove-item')

    $(item).remove()
});

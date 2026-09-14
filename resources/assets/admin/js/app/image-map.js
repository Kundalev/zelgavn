$(document).ready(function() {
    $('.image-mapper-point').hide();

    var mapId;

    $(window).resize(function () {
        init()
    });

    $(document).on('click', '.js-btn-delete', function (e) {
        let deleteMapId = $(this).attr('data-map-id')

        $('.image-mapper-point[data-map-id="' + deleteMapId + '"]').remove()

        init()
    });

    $(document).on('click', '.js-btn-clone', function (e) {
        let countActive = 0;

        $(".js-map-active").filter(function(i, elem) {
            if ($(elem).closest(".js-clone-item").length === 0) {
                countActive++;

                $(elem).click()
            }
        });

        if (countActive === 0) {
            mapId = null
        }

        init()
    });

    $(document).on('change', '.js-map-active', function (e) {
        e.preventDefault()

        mapId = $(this).attr('data-map-id')

        $('.image-mapper-point').hide()
        $('.image-mapper-point[data-map-id="' + mapId + '"]').show()

        imagePointUpdate()
    });

    $(document).on('click', '.image-mapper-svg', function (e) {
        e.preventDefault()

        if (mapId && !$(event.target).is(".image-mapper-point") && !$(event.target).is(".image-mapper-shape")) {
            let x = e.offsetX === undefined ? e.layerX : e.offsetX;
            let y = e.offsetY === undefined ? e.layerY : e.offsetY;

            document.getElementById("image-mapper-svg").appendChild(createCircle(x, y));

            imagePointUpdate()
        }
    });

    $(document).on('mousedown', '.image-mapper-shape', function (e) {
        e.preventDefault()
        e.stopPropagation()

        onmouseup()

        let eventX = e.offsetX === undefined ? e.layerX : e.offsetX;
        let eventY = e.offsetY === undefined ? e.layerY : e.offsetY;

        $('.image-mapper-point').each(function (i, elem) {
            let x = $(elem).attr('cx');
            let y = $(elem).attr('cy');

            $(elem).attr('data-x-compensation', eventX - x)
            $(elem).attr('data-y-compensation', eventY - y)
        });

        this.ondragstart = function () {
            return false;
        };

        function moveAt(e) {
            let eventX = e.offsetX === undefined ? e.layerX : e.offsetX;
            let eventY = e.offsetY === undefined ? e.layerY : e.offsetY;

            $('.image-mapper-point[data-map-id="' + mapId + '"]').each(function (i, elem) {
                let cx = eventX - $(elem).attr('data-x-compensation');
                let cy = eventY - $(elem).attr('data-y-compensation');

                let wrapperX = $('#image-mapper-svg').width()
                let wrapperY = $('#image-mapper-svg').height()

                if (wrapperY > cy && cy > 0) {
                    $(elem).attr('cy', cy);
                }

                if (wrapperX > cx && cx > 0) {
                    $(elem).attr('cx', cx);
                }
            });

            imagePointUpdate()
        }

        document.onmousemove = function (e) {
            moveAt(e);
        }
    });

    $(document).on('mousedown', '.image-mapper-point', function (e) {
        e.preventDefault()
        e.stopPropagation()

        if (e.ctrlKey) {
            $(this).remove();
            imagePointUpdate();

            return
        }

        onmouseup()

        this.ondragstart = function () {
            return false;
        };

        let $point = $(this)

        function moveAt(e) {
            let x = e.offsetX === undefined ? e.layerX : e.offsetX;
            let y = e.offsetY === undefined ? e.layerY : e.offsetY;

            let wrapperX = $('#image-mapper-svg').width()
            let wrapperY = $('#image-mapper-svg').height()

            if (wrapperX > x && x > 0 && wrapperY > y && y > 0) {
                $point.attr('cx', x)
                $point.attr('cy', y)

                imagePointUpdate()
            }
        }

        document.onmousemove = function (e) {
            moveAt(e);
        }
    });

    function createCircle(cx, cy) {
        let myCircle = document.createElementNS("http://www.w3.org/2000/svg", "circle");
        myCircle.setAttributeNS(null, "cx", cx);
        myCircle.setAttributeNS(null, "cy", cy);
        myCircle.setAttributeNS(null, "data-map-id", mapId);
        myCircle.setAttributeNS(null, "r", 5);
        myCircle.setAttributeNS(null, "class", "image-mapper-point");
        myCircle.setAttributeNS(null, "style", "fill: rgb(255, 255, 255); stroke: rgb(51, 51, 51); stroke-width: 1px; opacity: 0.6; cursor: pointer;");

        return myCircle;
    }

    function imagePointUpdate() {
        let image = document.getElementById('image-map-img');

        let compensationX = image.naturalWidth / image.width;
        let compensationY = image.naturalHeight / image.height;

        let points = '';
        let compensationPoints = '';

        $('.image-mapper-point[data-map-id="' + mapId + '"]').each(function (i, elem) {
            let x = $(elem).attr('cx');
            let y = $(elem).attr('cy');

            let coordinates = x + ',' + y

            points ? points = points + ',' + coordinates : points = points + coordinates;

            $(elem).attr('data-cx-real', Math.round(compensationX * x));
            $(elem).attr('data-cy-real', Math.round(compensationY * y));

            let compensationCoordinates = Math.round((compensationX * x)) + ',' + Math.round((compensationY * y))

            compensationPoints
                ? compensationPoints = compensationPoints + ',' + compensationCoordinates
                : compensationPoints = compensationPoints + compensationCoordinates
        });

        $('.js-map-coordinates[data-map-id="' + mapId + '"]').val(compensationPoints)

        $('.image-mapper-shape').attr('points', points)
    }

    function onmouseup() {
        document.onmouseup = function () {
            document.onmousemove = null;
            this.onmouseup = null;

            imagePointUpdate()
        }
    }

    function init() {
        let image = document.getElementById('image-map-img');

        if (!image) {
            return false
        }

        setAdaptiveCoordinates()

        imagePointUpdate()
    }

    function setAdaptiveCoordinates() {
        let image = document.getElementById('image-map-img');

        let compensationX = image.naturalWidth / image.width;
        let compensationY = image.naturalHeight / image.height;

        $('.image-mapper-point').each(function (i, elem) {
            let realCx = $(elem).attr('data-cx-real');
            let realCy = $(elem).attr('data-cy-real');

            if (realCx && realCy) {
                $(elem).attr('cx', Math.round(realCx / compensationX));
                $(elem).attr('cy', Math.round(realCy / compensationY));
            }
        });
    }


    $('#image-map-img').on('load', function () {
        init()
    });

    $("#image-map-img").one("load", function() {
        // do stuff
    }).each(function() {
        if(this.complete) {
            $(this).trigger('load'); // For jQuery < 3.0
        }
    });

    function initReplaceImage() {
        mapId = null;

        $(".image-mapper-point").remove()

        init()
    }

    window.initReplaceImage = initReplaceImage;
});

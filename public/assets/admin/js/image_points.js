// Инициализация canvas
const fabricCanvas = new fabric.Canvas('fabricCanvas', {
	isDrawingMode: false,
	selection: false,
});

//Кнопка удаления строки
document.addEventListener('click', e => {
	if(e.target.closest('.js-remove-image-point-btn')){
		deleteImagePointRow(e.target.closest('.js-remove-image-point-btn'));
	}
});

// Загрузка изображения
document.querySelector('.fabric-image-input-wrap .js-images__input').addEventListener('image.uploaded', function(e) {
	loadFabricImage(event.detail.images[0].src);
});

// document.addEventListener('DOMContentLoaded', function () {
// 	var imgHolder = document.querySelector('.fabric-image-input-wrap .js-image__img[src]');
// 	if(imgHolder){
// 		loadFabricImage(imgHolder.getAttribute('src'));
// 	}
// });


var pointsLoaded = false;
document.querySelector('[href="#otdelka"]').addEventListener('click', function(e) {
	if(!pointsLoaded){
		setTimeout(function (){
			var src = document.getElementById('fabricCanvas').getAttribute('data-src');
			if(src){
				loadFabricImage(src);
			}
		}, 300);
		pointsLoaded = true;
	}
});

function loadFabricImagePoints(){
	var canvas = document.getElementById('fabricCanvas');
	var height = canvas.getBoundingClientRect().height;
	var width = canvas.getBoundingClientRect().width;
	
	Object.entries(imagePoints).forEach(([rowIndex, value]) => {
		var x = width / 100 * value.left;
		var y = height / 100 * value.top;
		
		setFabricPoint(rowIndex, x, y);
	});
}

function loadFabricImage(src){
	const img = new Image();
    img.src = src;
    img.onload = function() {
        const wrapWidth = document.querySelector('.js-fabric-canvas-wrap').offsetWidth;
        
        fabricCanvas.setWidth(wrapWidth);
        fabricCanvas.setHeight(img.height * (wrapWidth / img.width));

        const fabricImg = new fabric.Image(img, {
            left: 0,
            top: 0,
            scaleX: fabricCanvas.width / img.width,
            scaleY: fabricCanvas.height / img.height,
            selectable: false, // Запрет выделения изображения
            evented: false,   // Запрет взаимодействия с изображением
        });
        fabricCanvas.clear();
        fabricCanvas.add(fabricImg);
        fabricCanvas.renderAll();
        
		if(typeof imagePoints != 'undefined' && imagePoints){
			loadFabricImagePoints();
		}
    };
    img.onerror = function() {
        console.error('Ошибка загрузки изображения');
    };
}

var fabricPoints = [];
fabricCanvas.on('mouse:down', function(options) {
	if (!options.target) {
		var rowIndex = getActiveImagePointIndex();
		if(!rowIndex){
			toastr.error('Нет активной строки');
			return false;
		}
		
		const pointer = fabricCanvas.getPointer(options.e);
		setFabricPoint(rowIndex, pointer.x, pointer.y)
	}
});

function setFabricPoint(rowIndex, x, y){
	if (fabricPoints.hasOwnProperty(rowIndex)) {
		fabricCanvas.remove(fabricPoints[rowIndex]);
	}

	const circle = new fabric.Circle({
		left: x,
		top: y,
		radius: 8,
		fill: '#eee',
		opacity: 0.7,
		stroke:'black',
		strokeWidth: 2,
		selectable: true, // Разрешаем выделение и перемещение
		hasControls: false, // Показываем элементы управления
		hasBorders: true,  // Показываем границы
		_rowIndex: rowIndex
	});

	fabricPoints[rowIndex] = circle;
	
	fabricCanvas.add(circle);

	var topInput = document.querySelector('[name="points['+rowIndex+'][top]"]');
	var leftInput = document.querySelector('[name="points['+rowIndex+'][left]"]');

	var topPercent = parseFloat(circle.top / (fabricCanvas.height / 100)).toFixed(3);
	var leftPercent = parseFloat(circle.left / (fabricCanvas.width / 100)).toFixed(3);

	topInput.value = topPercent;
	leftInput.value = leftPercent;

	circle.on('moving', function() {
		var topPercent =  parseFloat(circle.top / (fabricCanvas.height / 100)).toFixed(3);
		var leftPercent =  parseFloat(circle.left / (fabricCanvas.width / 100)).toFixed(3);

		topInput.value = topPercent;
		leftInput.value = leftPercent;
	});
}

function getActiveImagePointIndex(){
	var radio =  document.querySelector('.js-image-point-radio:checked');
	if(!radio) return false;

	return radio.getAttribute('data-row');
}

const addImagePointBtn = document.querySelector('.js-add-image-point-row');
if(addImagePointBtn){
	var globalMapPointIndex = 1;
	if(document.querySelectorAll('.js-map-point-rows-wrap .js-row-item').length){
		globalMapPointIndex = +document.querySelector('.js-map-point-rows-wrap .js-row-item:last-child').getAttribute('data-row')+1;
	}
	
	addImagePointBtn.addEventListener('click', function(e) {
		var template = document.getElementById('imagePointRow').innerHTML;

		var replacedTemplate = template.replace(/::INDEX::/g, globalMapPointIndex);

		document.querySelector('.js-map-point-rows-wrap').insertAdjacentHTML('beforeEnd', replacedTemplate);

		document.querySelector('.js-image-point-radio[data-row="'+globalMapPointIndex+'"]').click();

		globalMapPointIndex++;
	});
}


function deleteImagePointRow(btn){
	var rowIndex = btn.getAttribute('data-row');

	if (fabricPoints.hasOwnProperty(rowIndex)) {
		fabricCanvas.remove(fabricPoints[rowIndex]);
	}
	
	btn.closest('.js-row-item').remove();
}



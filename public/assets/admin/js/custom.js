document.addEventListener('click', e => {
	if( e.target.closest('.js-add-finishing-block-btn') ) {
		addFinishingVariantBlock();
	}else if( e.target.closest('.js-add-finishing-block-row-btn')) {
		addFinishingVariantBlockRow(e.target.closest('.js-add-finishing-block-row-btn'));
	}else if( e.target.closest('.js-remove-finishing-block-btn')) {
		removeFinishingVariantBlock(e.target.closest('.js-remove-finishing-block-btn'));
	}
});

function removeFinishingVariantBlock($btn){
	$btn.closest('.finishing-block').remove();
}

var globalFinishingBlockIndex = 1;
if(document.querySelectorAll('.finishing-block').length){
	document.querySelectorAll('.finishing-block').forEach(function (el){
		let index = +el.getAttribute('data-index');
		if(index > globalFinishingBlockIndex) globalFinishingBlockIndex = index;
	});
	
	globalFinishingBlockIndex++;
}
	
function addFinishingVariantBlock(){
	var template = document.getElementById('variantsBlock').innerHTML;
	var replacedTemplate = template.replace(/::INDEX::/g, globalFinishingBlockIndex);
	document.querySelector('.js-variants-blocks-wrap').insertAdjacentHTML('beforeEnd', replacedTemplate);
	
	var newRowBtn = document.querySelector('.finishing-block[data-index="'+globalFinishingBlockIndex+'"] .js-add-finishing-block-row-btn');
	addFinishingVariantBlockRow(newRowBtn);
	
	globalFinishingBlockIndex++;
}

function addFinishingVariantBlockRow($btn){
	var block = $btn.closest('.finishing-block');
	var blockIndex = +block.getAttribute('data-index');
	
	var template = document.getElementById('variantsBlockRow').innerHTML;
	var rowIndex = block.querySelectorAll('.js-finishing-block-row').length + 1;
	
	var replacedTemplate = template.replace(/::INDEX::/g, blockIndex).replace(/::ROW_INDEX::/g, rowIndex);
	block.querySelector('.js-variants-block-rows-wrap').insertAdjacentHTML('beforeEnd', replacedTemplate);
}

document.addEventListener('submit', e => {
	if( e.target.closest('._form') ) {
		let $form = e.target;
		e.preventDefault();
		
		let click_timeout = 4000;
		if ($form.getAttribute('data-timeout')) {
			click_timeout = +$form.getAttribute('data-timeout');
		}

		clearFormErrors($form);
		let $submit = $form.querySelector('[type="submit"], .js-submit');
		if($submit) $submit.classList.add('loading');

		var headers = {"X-Requested-With":"XMLHttpRequest"};
		if( document.querySelector('meta[name="csrf-token"]') ) {
			headers['X-CSRF-Token'] = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
		}		

		var formData = new FormData($form);
		if(e.submitter && e.submitter.getAttribute('name')){
			formData.append(e.submitter.getAttribute('name'), e.submitter.value);
		}
		
		let afterSuccess = false;
		if ($form.getAttribute('data-after_success')) {
			afterSuccess = $form.getAttribute('data-after_success');
		}
		
		fetch(
			$form.getAttribute('action'),
			{
				method: 'POST',
				body: formData,
				headers: headers
			}
		).then(
			response => {
				if (response.ok) return response.json();
				return response.json().then(response => {
					if (response.errors) {
						var firstError = false;
						for (var key in response.errors) {
							if (!firstError && response.errors[key][0]) firstError = response.errors[key][0];
							if ($form.querySelector('[name="' + key + '"]')) {
								$form.querySelector('[name="' + key + '"]').classList.add('error');
							}
						}
						if(!response.message) {
							return Promise.reject(Object.values(response.errors)[0])
						}
					}
					
					return Promise.reject(response.message ?? (response.error ?? 'Ошибка'))
				})
			}
		).then(
			response => {
					if($form.getAttribute('data-reset') == 1) {
						$form.reset();
					}
					if (response.refresh || $form.getAttribute('data-refresh') == 1) {
						window.location.reload();
					}
					
					if(afterSuccess){
						if($submit) $submit.classList.remove('loading');
						if(window[afterSuccess]($form, response)) return true;
					}

					if (response.href) {
						if(!response.timeout){
							var win = window.location.href = response.href;
						}else{
							showSuccessMessage($form, response);
							setTimeout(function () {
								var win = window.location.href = response.href;
							}, response.timeout);
						}
					
						
					} else if(response.message_html) {
						if ($form.querySelector('._message')) {
							$form.querySelector('._message').innerHTML = response.message_html;
						} else {
							showErrorMessage($form, response.message);
						}
						
					} else {
						showSuccessMessage($form, response);
						if($form.getAttribute('data-redirect')){
							window.location.href = $form.getAttribute('data-redirect');
						}
						setTimeout(function () {
							if ($form.getAttribute('data-click')) {
								document.querySelector($form.getAttribute('data-click')).click()
							} else if($form.closest('.im-popup')) {
								if($form.closest('.im-popup').querySelector('.b-popup__close')) {
									$form.closest('.im-popup').querySelector('.b-popup__close').click();
								}
							}
						}, click_timeout);
					}
				if($submit) $submit.classList.remove('loading');
			}
		).catch((error) => {
			if($submit) $submit.classList.remove('loading');
			toastr.error(error);
		});
	}
});

function clearFormErrors($form) {
	let errs = $form.querySelectorAll('._err');
	errs.forEach(function (item, i) {
		item.innerHTML = "";
	});

	//убираем класс ошибки с полей
	let err_fields = $form.querySelectorAll('.error');
	err_fields.forEach(function (item, i) {
		item.classList.remove('error');
	});
	if($form.querySelector('._message')){
		$form.querySelector('._message').innerHTML = '';
	}

}

function showErrorMessage($form, message) {
	if(typeof message == 'object'){
		toastr.error(message[0]);
	}else{
		toastr.error(message);
	}
}

function showSuccessMessage($form, response) {
	toastr.success(response.message);
}

if(document.querySelectorAll('.js-variants-blocks-wrap').length){
	document.querySelectorAll('.js-variants-blocks-wrap').forEach(function (list, i) {
		Sortable.create(list, {
			handle: '.drag-btn',
			animation: 150
		})
	});
}

document.addEventListener("DOMContentLoaded", (event) => {
	setTimeout(function (){
		window.wysiwygInit();
	}, 100);
	
	if(document.querySelector('[data-list-autocomplete]')){
		initListAutocomplete('[data-list-autocomplete]')
	}
});
function initListAutocomplete(selector){
	var inputElement = document.querySelector(selector);
	if(!inputElement) return false;
	var options = {
		selector: selector,
		threshold: 2,
		filter: (list) => {
			// Отключаем фильтрацию, возвращаем все результаты
			return list;
		},
		searchEngine: "loose",
		data: {
			src: async (query) => {
				var timer;
				try {
					timer = setTimeout(function (){
						inputElement.classList.add('input-loading');
					}, 500);

					// const source = await fetch(href+'?'+termField+'='+query);
					const source = await fetch(inputElement.getAttribute('data-list-autocomplete'), {
						method: 'POST',
						headers: {
							'Content-Type': 'application/x-www-form-urlencoded',
							'X-CSRF-Token': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
						},
						body: `q=${encodeURIComponent(query)}`
					});

					const data = await source.json();
					inputElement.classList.remove('input-loading');
					clearTimeout(timer);

					return data;
				} catch (error) {
					return error;
				}
			},
			keys: ["label", "slug"]
		},
	};
	var autoCompleteJS = new autoComplete(options);

	autoCompleteJS.input.addEventListener("selection", function (event) {
		const data = event.detail;
		const selection = data.selection.value['label'];
		
		// autoCompleteJS.input.value = selection;
		window.location.href = data.selection.value['href'];
	});
	
	inputElement.addEventListener("keydown", function(e) {
		if (e.key === "Enter") {
			e.preventDefault();
			this.closest("form").submit();
		}
	});
}
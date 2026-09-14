document.addEventListener('DOMContentLoaded', function() {
    // Элементы для слайдера цены
    const priceRange = document.querySelector('.b-range_property[data-currency]');
    const priceSliderElement = priceRange.querySelector('[data-range-slide="true"]');
    const priceMinInput = priceRange.querySelector('input[name="price_m_min"]');
    const priceMaxInput = priceRange.querySelector('input[name="price_m_max"]');
    const priceMinTextValue = priceRange.querySelector('span[data-range="text_value_1"]');
    const priceMaxTextValue = priceRange.querySelector('span[data-range="text_value_2"]');
    const currencyDropdown = document.querySelector('.b-property-filter__cost-wrap .b-dropdown');
    const dropdownLinks = currencyDropdown.querySelectorAll('.b-dropdown__link');
    const currencyInput = currencyDropdown.querySelector('input[name="currency"]');
    const dropdownInputText = currencyDropdown.querySelector('.b-dropdown__input-text');

    // Элементы для слайдера площади
    const squareRange = document.querySelector('.b-range_property:not([data-currency])');
    const squareSliderElement = squareRange.querySelector('[data-range-slide="true"]');
    const squareMinInput = squareRange.querySelector('input[name="min_square"]');
    const squareMaxInput = squareRange.querySelector('input[name="max_square"]');
    const squareMinTextValue = squareRange.querySelector('span[data-range="text_value_1"]');
    const squareMaxTextValue = squareRange.querySelector('span[data-range="text_value_2"]');

    // Инициализация noUiSlider для цены, если он еще не инициализирован
    if (priceSliderElement && !priceSliderElement.noUiSlider) {
        noUiSlider.create(priceSliderElement, {
            start: [parseFloat(priceRange.getAttribute('data-min-start')), parseFloat(priceRange.getAttribute('data-max-start'))],
            connect: true,
            range: {
                'min': parseFloat(priceRange.getAttribute('data-min')),
                'max': parseFloat(priceRange.getAttribute('data-max'))
            },
            step: 1,
            tooltips: true,
            format: {
                to: value => Math.round(value),
                from: value => Number(value)
            }
        });
    }

    // Инициализация noUiSlider для площади, если он еще не инициализирован
    if (squareSliderElement && !squareSliderElement.noUiSlider) {
        noUiSlider.create(squareSliderElement, {
            start: [parseFloat(squareRange.getAttribute('data-min-start')), parseFloat(squareRange.getAttribute('data-max-start'))],
            connect: true,
            range: {
                'min': parseFloat(squareRange.getAttribute('data-min')),
                'max': parseFloat(squareRange.getAttribute('data-max'))
            },
            step: 1,
            tooltips: true,
            format: {
                to: value => Math.round(value),
                from: value => Number(value)
            }
        });
    }

    // Сохраняем текущие значения
    let currentPriceMinValue = priceMinInput.value || priceMinInput.getAttribute('data-default');
    let currentPriceMaxValue = priceMaxInput.value || priceMaxInput.getAttribute('data-default');
    let currentSquareMinValue = squareMinInput.value || squareMinInput.getAttribute('data-default');
    let currentSquareMaxValue = squareMaxInput.value || squareMaxInput.getAttribute('data-default');

    // Обработчик изменения валюты
    dropdownLinks.forEach(link => {
        link.addEventListener('click', function(e) {
            e.preventDefault();

            const currency = this.getAttribute('data-value');
            const minValue = this.getAttribute('data-min');
            const maxValue = this.getAttribute('data-max');
            const minStart = this.getAttribute('data-min-start');
            const maxStart = this.getAttribute('data-max-start');

            // Обновляем валюту
            currencyInput.value = currency;
            dropdownInputText.textContent = currency === 'byn' ? 'BYN' : '$';
            priceRange.setAttribute('data-currency', currency);
            priceRange.setAttribute('data-min', minValue);
            priceRange.setAttribute('data-max', maxValue);
            priceRange.setAttribute('data-min-start', minStart);
            priceRange.setAttribute('data-max-start', maxStart);

            // Обновляем значения инпутов и текстовых полей для цены
            currentPriceMinValue = minStart;
            currentPriceMaxValue = maxStart;
            priceMinInput.value = Math.round(minStart);
            priceMaxInput.value = Math.round(maxStart);
            priceMinTextValue.textContent = Math.round(minStart);
            priceMaxTextValue.textContent = Math.round(maxStart);

            // Обновляем слайдер цены
            const priceSlider = priceSliderElement.noUiSlider;
            priceSlider.updateOptions({
                range: {
                    'min': parseFloat(minValue),
                    'max': parseFloat(maxValue)
                },
                start: [parseFloat(minStart), parseFloat(maxStart)]
            });
        });
    });

    // Обработчик изменения слайдера цены
    const priceSlider = priceSliderElement.noUiSlider;
    priceSlider.on('update', function(values, handle) {
        currentPriceMinValue = values[0];
        currentPriceMaxValue = values[1];
        priceMinInput.value = Math.round(values[0]);
        priceMaxInput.value = Math.round(values[1]);
        priceMinTextValue.textContent = Math.round(values[0]);
        priceMaxTextValue.textContent = Math.round(values[1]);
    });

    // Обработчик изменения слайдера площади
    const squareSlider = squareSliderElement.noUiSlider;
    squareSlider.on('update', function(values, handle) {
        currentSquareMinValue = values[0];
        currentSquareMaxValue = values[1];
        squareMinInput.value = Math.round(values[0]);
        squareMaxInput.value = Math.round(values[1]);
        squareMinTextValue.textContent = Math.round(values[0]);
        squareMaxTextValue.textContent = Math.round(values[1]);
    });
});
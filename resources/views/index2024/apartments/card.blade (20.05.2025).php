@isset($apartment)
    <article class="b-property-card">
        <div class="b-property-card__labels">
            <div class="b-realt-item b-realt-item_green b-property-card__label"> <img class="b-realt-item__icon" style="max-width: 24px; max-height: 24px; height:100%" src="{{ optional($apartment->houseType->image)->getUrl('label', $apartment->houseType) }}" alt="" role="presentation"/><span>{{ $apartment->houseType->title }}</span>
            </div>
            <div class="b-label-icon b-property-card__label"> <span>{{ $apartment->houseType->custom_attributes->complete_term_str }}</span>
            </div>
        </div>
        <div class="b-property-card__info-wrap"> <span class="b-text-icon">
                    <svg class="icon icon-box ">
                      <use xlink:href="/img/sprite.svg#box"></use>
                    </svg><span class="d-max-sm-none">{{ $apartment->formatted_rooms }}</span><span class="d-md-none">{{ $apartment->formatted_rooms }}</span></span><span class="b-text-icon">
                    <svg class="icon icon-square ">
                      <use xlink:href="/img/sprite.svg#square"></use>
                    </svg><span>{{ $apartment->formatted_area }}</span></span><span class="b-text-icon">
                    <svg class="icon icon-layers ">
                      <use xlink:href="/img/sprite.svg#layers"></use>
                    </svg><span>{{ $apartment->floor->floor_number }} этаж</span></span>
        </div>
        <a class="b-property-card__carousel-wrap" href="{{ $apartment->href }}">
            <span class="b-property-card__carousel" data-image-switcher="true">
                <span class="b-property-card__slide">
                    <img height="184" class="b-property-card__img" src="{{ optional($apartment->image)->getUrl('slide') }}" alt="" role="presentation"/>
                </span>
                <span class="b-property-card__slide">
                    <img height="184" class="b-property-card__img" src="{{ optional($apartment->compareImage)->getUrl('slide') }}" alt="" role="presentation"/>
                </span>
                {{-- @if($apartment->sliderImages && $apartment->sliderImages->isNotEmpty()) --}}
                    <span class="b-property-card__slide">
                        <img height="184" class="b-property-card__img" src="{{ optional($apartment->houseType->svgImage)->getUrl('index') }}" alt="" role="presentation"/>
                    </span>
                {{-- @endif --}}
            </span>
        </a>
        <div class="b-property-card__content">
            @if($apartment->show_price)
                <div class="b-property-card__head">
                    <span class="b-property-card__price" data-price-usd="{{ number_format($apartment->price, 0, '.', ' ') }}" data-price-byn="{{ number_format($apartment->price_byn, 0, '.', ' ') }}">
                        {{ number_format($apartment->price, 0, '.', ' ') }}
                </span>                       
                    <div class="b-dropdown" data-dropdown="true">
                        <input type="hidden" value="0"/>
                        <div class="b-dropdown__input" data-dropdown-input="true">
                            <span class="b-dropdown__input-text" data-dropdown-input-text="true">$</span>
                        </div>
                        <div class="b-dropdown__container">
                            <a class="b-dropdown__link" data-dropdown-link="true" data-value="0">$</a>
                            <a class="b-dropdown__link" data-dropdown-link="true" data-value="1">BYN</a>
                        </div>
                    </div>
                </div>
            @endif
            <div class="b-property-card__tags">
                <div class="b-tagging b-tagging_status-{{ $apartment->statusData()->color_class }}"><span>{{ $apartment->statusData()->title }}</span>
                </div>
                    <div class="b-tagging">
                        <svg class="icon icon-trim ">
                            <use xlink:href="/img/sprite.svg#trim"></use>
                        </svg><span>{{ implode(', ', $apartment->apartmentDecorations->pluck('title')->toArray()) }}</span>
                    </div>
                    {{--@isset($apartment->apartmentTypes)
                        @foreach ($apartment->apartmentTypes as $type)
                            <div class="b-tagging">
                                <img src="{{ $type->iconImage->getUrl('index') }}" alt="">
                                <span>{{ $type->short_title }}</span>        
                            </div>  
                        @endforeach
                    @endisset--}}
            </div>
            <div class="b-property-card__btns">
                <a class="b-btn b-btn_lg b-btn_transparent" data-id="{{ $apartment->id }}" href="{{ $apartment->href }}">Подробнее</a>
                <a class="b-btn b-btn_lg b-btn_transparent" href="/{{ $apartment->houseType->map_link }}">
                    <span class="d-max-sm-none">На карте</span>
                    <img class="d-md-none" src="/img/icon-map.svg"/>
                </a>
                <a class="b-btn b-btn_lg b-btn_transparent" href="{{ route('generate-pdf') }}?apartment_id={{ $apartment->id }}" download="download" data-js-download-btn>
                    <img src="/img/download-icon-g.svg"/>
                </a>
            </div>
        </div>
        <a class="b-property-card__link" href="{{ $apartment->href }}"></a>
    </article>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // 1. Получаем валюту из URL
            const urlParams = new URLSearchParams(window.location.search);
            const initialCurrency = urlParams.get('currency') || 'usd';

            // 2. Функция для инициализации dropdown переключателей валют
            function initCurrencyDropdowns() {
                const dropdowns = document.querySelectorAll('.b-dropdown[data-dropdown="true"]:not([data-initialized])');

                dropdowns.forEach(dropdown => {
                    const dropdownLinks = dropdown.querySelectorAll('[data-dropdown-link="true"]');
                    const dropdownInputText = dropdown.querySelector('[data-dropdown-input-text="true"]');
                    const cardContent = dropdown.closest('.b-property-card__content');

                    if (!cardContent) return;

                    const priceElement = cardContent.querySelector('.b-property-card__price');
                    if (!priceElement) return;

                    const priceUSD = priceElement.getAttribute('data-price-usd');
                    const priceBYN = priceElement.getAttribute('data-price-byn');

                    dropdownLinks.forEach(link => {
                        link.addEventListener('click', function(e) {
                            e.preventDefault();
                            const value = this.getAttribute('data-value');

                            if (value === '0') {
                                priceElement.textContent = priceUSD;
                                dropdownInputText.textContent = '$';
                                dropdown.querySelector('input[type="hidden"]').value = '0';
                            } else if (value === '1') {
                                priceElement.textContent = priceBYN;
                                dropdownInputText.textContent = 'BYN';
                                dropdown.querySelector('input[type="hidden"]').value = '1';
                            }
                        });
                    });

                    // Помечаем dropdown как инициализированный
                    dropdown.setAttribute('data-initialized', 'true');
                });
            }

            // 3. Устанавливаем начальную валюту для всех карточек
            function setInitialCurrency() {
                document.querySelectorAll('.b-property-card__price').forEach(priceElement => {
                    const dropdown = priceElement.closest('.b-property-card__head').querySelector('.b-dropdown');
                    const dropdownText = dropdown.querySelector('[data-dropdown-input-text="true"]');

                    if (initialCurrency === 'byn') {
                        priceElement.textContent = priceElement.getAttribute('data-price-byn');
                        dropdownText.textContent = 'BYN';
                        dropdown.querySelector('input[type="hidden"]').value = '1';
                    } else {
                        priceElement.textContent = priceElement.getAttribute('data-price-usd');
                        dropdownText.textContent = '$';
                        dropdown.querySelector('input[type="hidden"]').value = '0';
                    }
                });
            }

            // 4. Инициализируем
            setInitialCurrency();
            initCurrencyDropdowns();

            window.updateCurrencyForNewCards = function() {
                setInitialCurrency();
                initCurrencyDropdowns();
            };
        });
    </script>
@else
    @foreach($apartments as $apartment)
        <article class="b-property-card">
            <div class="b-property-card__labels">
                <div class="b-realt-item b-realt-item_green b-property-card__label"> <img class="b-realt-item__icon" style="max-width: 24px; max-height: 24px; height:100%" src="{{ optional($apartment->houseType->image)->getUrl('label', $apartment->houseType) }}" alt="" role="presentation"/><span>{{ $apartment->houseType->title }}</span>
                </div>
                <div class="b-label-icon b-property-card__label"> <span>{{ $apartment->houseType->custom_attributes->complete_term_str }}</span>
                </div>
            </div>
            <div class="b-property-card__info-wrap"> <span class="b-text-icon">
                    <svg class="icon icon-box ">
                      <use xlink:href="/img/sprite.svg#box"></use>
                    </svg><span class="d-max-sm-none">{{ $apartment->formatted_rooms }}</span><span class="d-md-none">{{ $apartment->formatted_rooms }}</span></span><span class="b-text-icon">
                    <svg class="icon icon-square ">
                      <use xlink:href="/img/sprite.svg#square"></use>
                    </svg><span>{{ $apartment->formatted_area }}</span></span><span class="b-text-icon">
                    <svg class="icon icon-layers ">
                      <use xlink:href="/img/sprite.svg#layers"></use>
                    </svg><span>{{ $apartment->floor->floor_number }} этаж</span></span>
            </div>
            <a class="b-property-card__carousel-wrap" href="{{ $apartment->href }}">
            <span class="b-property-card__carousel" data-image-switcher="true">
                <span class="b-property-card__slide">
                    <img height="184" class="b-property-card__img" src="{{ optional($apartment->image)->getUrl('slide') }}" alt="" role="presentation"/>
                </span>
                <span class="b-property-card__slide">
                    <img height="184" class="b-property-card__img" src="{{ optional($apartment->compareImage)->getUrl('slide') }}" alt="" role="presentation"/>
                </span>
                {{-- @if($apartment->sliderImages && $apartment->sliderImages->isNotEmpty()) --}}
                    <span class="b-property-card__slide">
                        <img height="184" class="b-property-card__img" src="{{ optional($apartment->houseType->svgImage)->getUrl('index') }}" alt="" role="presentation"/>
                    </span>
                {{-- @endif --}}
            </span>
            </a>
            <div class="b-property-card__content">
            @if($apartment->show_price)
                <div class="b-property-card__head">
                    <span class="b-property-card__price" data-price-usd="{{ number_format($apartment->price, 0, '.', ' ') }}" data-price-byn="{{ number_format($apartment->price_byn, 0, '.', ' ') }}">
                        {{ number_format($apartment->price, 0, '.', ' ') }}
                    </span>                       
                    <div class="b-dropdown" data-dropdown="true">
                        <input type="hidden" value="0"/>
                        <div class="b-dropdown__input" data-dropdown-input="true">
                            <span class="b-dropdown__input-text" data-dropdown-input-text="true">$</span>
                        </div>
                        <div class="b-dropdown__container">
                            <a class="b-dropdown__link" data-dropdown-link="true" data-value="0">$</a>
                            <a class="b-dropdown__link" data-dropdown-link="true" data-value="1">BYN</a>
                        </div>
                    </div>
                </div>
            @endif
                <div class="b-property-card__tags">
                    <div class="b-tagging b-tagging_status-{{ $apartment->statusData()->color_class }}"><span>{{ $apartment->statusData()->title }}</span>
                    </div>
                    <div class="b-tagging">
                        <svg class="icon icon-trim ">
                            <use xlink:href="/img/sprite.svg#trim"></use>
                        </svg><span>{{ implode(', ', $apartment->apartmentDecorations->pluck('title')->toArray()) }}</span>
                    </div>
                    @isset($apartment->apartmentTypes)
                        @foreach ($apartment->apartmentTypes as $type)
                            @if($type->iconImage)
                                <div class="b-tagging">
                                    <img src="{{ $type->iconImage->getUrl('index') }}" alt="">
                                    <span>{{ $type->short_title }}</span>        
                                </div>
                            @endif 
                        @endforeach
                    @endisset
            </div>

                <div class="b-property-card__btns">
                    <a class="b-btn b-btn_lg b-btn_transparent" data-id="{{ $apartment->id }}" href="{{ $apartment->href }}">Подробнее</a>
                    <a class="b-btn b-btn_lg b-btn_transparent" href="/{{ $apartment->houseType->map_link }}">
                        <span class="d-max-sm-none">На карте</span>
                        <img class="d-md-none" src="/img/icon-map.svg"/>
                    </a>
                    <a class="b-btn b-btn_lg b-btn_transparent" href="{{ route('generate-pdf') }}?apartment_id={{ $apartment->id }}" download="download" data-js-download-btn>
                        <img src="/img/download-icon-g.svg"/>
                    </a>
                </div>
            <a class="b-property-card__link" href="{{ $apartment->href }}"></a>
        </article>
    @endforeach
@endisset

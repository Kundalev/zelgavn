<div class="loader-custom">
    <div class="loader"></div>
</div>

<div class="snow-wrp">
    <div class="container"></div>
</div>
<header class="header header-dev">
    
    <div class="header-container">
        <div class="header__inner">
            <div class="header__logo">
                <a href="{{ route('index.home.index') }}">
                    {{-- <img src="{{ asset('assets/index/img/logo_NY.svg') }}" style="width: 125px; height: 60px;"/>--}}

                    <svg>
                        <use xlink:href="{{ asset('assets/index/img/vector.svg#logo') }}"></use>
                    </svg>

                    {{-- {!! file_get_contents(asset('assets/index/img/logo_NY.svg')) !!}--}}
                </a>
            </div>
            <div class="header__menu">
                @foreach($headMenu->custom_attributes->menu_items as $text => $link)
                @if(\Auth::check() && $text == 'Генплан')
                    <div class="header__menu-item header__menu-dropdown" data-acc="" >
                        <div class="header__menu-dropdown-head" data-acc-btn="">
                            <div class="header__menu-link">Генплан</div>
                            <div class="header__menu-dropdown-button">
                                <svg class="icon icon-ar-sm-b ">
                                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 12 7" id="ar-sm-b"><path d="M11.12 1.426l-3.3 3.299-.707-.708L10.412.72l.707.707zM5.7 4.017l-.707.708-3.298-3.299.707-.707L5.7 4.017zm1.395 1.395l-.688.688-.688-.688.688-.687.688.687z"></path></svg>
                                </svg>
                            </div>
                        </div>
                        <ul class="header__menu-dropdown-body" data-acc-dropdown="">
                            <li class="header__menu-dropdown-body-item">
                                <a class="header-bottom__menu-dropdown-body-link" rel="nofollow" target="_blank" href="{{ $link }}">Генплан</a>
                            </li>
                            <li class="header__menu-dropdown-body-item">
                                <a class="header-bottom__menu-dropdown-body-link" rel="nofollow" target="_blank" href="{{ route('index.infrastructure.index') }}">Инфраструктура</a>
                            </li>
                        </ul>
                    </div>
				@elseif(!empty($menuRealtyTypes) && $text == 'Недвижимость')
					<div class="header__menu-item header__menu-dropdown" data-acc="" >
						<div class="header__menu-dropdown-head" data-acc-btn="">
							<div class="header__menu-link">{{ $text }}</div>
							<div class="header__menu-dropdown-button">
								<svg class="icon icon-ar-sm-b ">
									<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 12 7" id="ar-sm-b"><path d="M11.12 1.426l-3.3 3.299-.707-.708L10.412.72l.707.707zM5.7 4.017l-.707.708-3.298-3.299.707-.707L5.7 4.017zm1.395 1.395l-.688.688-.688-.688.688-.687.688.687z"></path></svg>
								</svg>
							</div>
						</div>
						<ul class="header__menu-dropdown-body" data-acc-dropdown="">
							@foreach($menuRealtyTypes as $it)
								<li class="header__menu-dropdown-body-item">
                                    <a href="{{ $it->href }}" class="property-modal-menu__item" >
                                        <img src="{{ optional($it->mainImage)->getUrl('menu') }}" class="property-modal-menu__item-img">
                                        <div class="property-modal-menu__item-content">
                                            <span class="property-modal-menu__item-text">{{ $it->title }}</span>
                                        </div>
                                    </a>
								</li>
							@endforeach
							<li class="header__menu-dropdown-body-item">
								<a href="{{ route('index.realty.search.index') }}" class="property-modal-menu__item" >
									<div class="property-modal-menu__item-content property-modal-menu__item-content_only-text">
										<span class="property-modal-menu__item-text">Cмотреть все квартиры</span>
									</div>
								</a>
							</li>
							
						</ul>
					</div>
                @else
                    <div class="header__menu-item">
                        <a href="{{ $link }}" class="header__menu-link">
                            {{ $text }}
                        </a>
                    </div>
                @endif
                @endforeach
                <!-- <div class="header__menu-item">
                    <a href="/pages/online-consult" class="header__menu-link" style="color: #f6ca56;">
                        Online-консультация
                    </a>
                </div>-->

                    <div class="header__menu-item header__menu-dropdown" data-acc="" >
                        <div class="header__menu-dropdown-head" data-acc-btn="">
                            <div class="header__menu-link">Отделка</div>
                            <div class="header__menu-dropdown-button">
                                <svg class="icon icon-ar-sm-b ">
                                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 12 7" id="ar-sm-b"><path d="M11.12 1.426l-3.3 3.299-.707-.708L10.412.72l.707.707zM5.7 4.017l-.707.708-3.298-3.299.707-.707L5.7 4.017zm1.395 1.395l-.688.688-.688-.688.688-.687.688.687z"></path></svg>
                                </svg>
                            </div>
                        </div>
                        <ul class="header__menu-dropdown-body" data-acc-dropdown="">
                         
							 <li class="header__menu-dropdown-body-item">
                                <a class="header-bottom__menu-dropdown-body-link" rel="nofollow" target="_blank" href="https://konstruktorall.zelgavan.by/">Конструктор Lagom</a>
                             </li>
							 <li class="header__menu-dropdown-body-item">
                                <a class="header-bottom__menu-dropdown-body-link" rel="nofollow" target="_blank" href="https://online.zelgavan.by/white_box_new">Отделка White Box</a>
                             </li>
                        </ul>
                    </div>
            </div>
            <div class="header__menu-link_single" >
                <div class="header__menu-item header__menu-dropdown" data-acc="">
                    <div class="header__menu-dropdown-head" data-acc-btn="">
                        <div class="header__menu-link header__menu-link_tour">
                            <img src="https://zelgavan.by/../assets/index/img/3d.svg" class="header__menu-link_icon" />
                            3D Тур
                        </div>
                        <div class="header__menu-dropdown-button">
                            <svg class="icon icon-ar-sm-b ">
                                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 12 7" id="ar-sm-b"><path d="M11.12 1.426l-3.3 3.299-.707-.708L10.412.72l.707.707zM5.7 4.017l-.707.708-3.298-3.299.707-.707L5.7 4.017zm1.395 1.395l-.688.688-.688-.688.688-.687.688.687z"></path></svg>
                            </svg>
                        </div>
                    </div>
                    <ul class="header__menu-dropdown-body" data-acc-dropdown="">
                        <li class="header__menu-dropdown-body-item">
                            <a class="header-bottom__menu-dropdown-body-link" href="/pages/3-d-tour">3D Тур</a>
                        </li>
                        <li class="header__menu-dropdown-body-item">
                            <a class="header-bottom__menu-dropdown-body-link" href="/360/">360° Обзор стройки</a>
                        </li>
                        <li class="header__menu-dropdown-body-item">
                            <a class="header-bottom__menu-dropdown-body-link" href="/construction-progress">Ход строительства</a>
                        </li>
                    </ul>
                </div>
            </div>
{{--            <a href="/pages/3-d-tour" class="header__menu-link header__menu-link_tour">--}}
{{--                <img src="https://zelgavan.by/../assets/index/img/3d.svg" class="header__menu-link_icon" />--}}
{{--                3D Тур--}}
{{--            </a>--}}
            <div class="header__tel">
                <a href="{{ 'tel:' . $settings->custom_attributes->phone_clear }}" class="header__tel-link">
                    {{ $settings->custom_attributes->phone }}
                </a>
                <a href="#" data-toggle="modal" data-target="#modal-call" class="header__menu-link">
                    Заказать звонок
                </a>
                <div class="header__social">
                    <!-- {{--<a href="#" class="header__social-link">
                        <svg width="18" height="11">
                            <use xlink:href="{{ asset('assets/index/img/vector.svg#vk') }}"></use>
                    </svg>
                    </a>--}}
                    <a href="https://www.facebook.com/Квартал-Зеленая-Гавань-1923343714388736" class="header__social-link" target="_blank" rel="nofollow">
                        <svg width="7" height="16">
                            <use xlink:href="{{ asset('assets/index/img/vector.svg#facebook') }}"></use>
                        </svg>
                    </a>
                    <a href="https://www.instagram.com/zelgavan/" class="header__social-link" target="_blank" rel="nofollow">
                        <svg width="16" height="16">
                            <use xlink:href="{{ asset('assets/index/img/vector.svg#instagram') }}"></use>
                        </svg>
                    </a>
                    <a href="https://www.youtube.com/channel/UCiuOCsIGqJvSvPkmEp6zFNw?view_as=subscriber" class="header__social-link" target="_blank" rel="nofollow">
                        <svg fill="white" width="20" height="20" viewBox="0 0 90 90">
                            <use xlink:href="{{ asset('assets/index/img/vector.svg#yt') }}"></use>
                        </svg>
                    </a> -->
                    <a href="https://t.me/Zel_Gavan_bot" class="header__social-link" target="_blank" rel="nofollow">
                        <svg fill="white" width="22" height="24" >
                            <use xlink:href="{{ asset('assets/index/img/vector.svg#telegram') }}"></use>
                        </svg>
                    </a>
                    <a href="viber://pa?chatURI=zelgavan" class="header__social-link" target="_blank" rel="nofollow">
                        <svg fill="white" width="24" height="24" >
                            <use xlink:href="{{ asset('assets/index/img/vector.svg#viber') }}"></use>
                        </svg>
                    </a>
                </div>
            </div>
            <div class="header__nav">
                <a href="/pages/3-d-tour" class="header__menu-link header__menu-link_tour header__menu-link_tour-mob">
                    <img src="https://zelgavan.by/../assets/index/img/3d.svg" class="header__menu-link_icon" />
                </a>
                @auth
                <a class="b-search-btn js-search-btn">
                    <img src="/img/search.svg" class="b-search-btn__icon" />
                </a>
                @endauth
                <div class="header__tel header__tel_mob">
                    <!-- <a href="#" data-toggle="modal" data-target="#modal-call" class="header__menu-link"> -->
                    <a href="{{ 'tel:' . $settings->custom_attributes->phone_clear }}" class="header__tel-link">
                        {{ $settings->custom_attributes->phone }}
{{--                        <img src="https://zelgavan.by/../assets/index/img/bx_bx-phone.svg">--}}
                    </a>
                </div>
                <a href="#" data-toggle="modal" data-target="#modal-property-menu" class="header__nav-toggler">
                    <svg>
                        <use xlink:href="{{ asset('assets/index/img/vector.svg#burger') }}"></use>
                    </svg>
                    <img class="header__nav-toggler_close" src="https://zelgavan.by/../assets/index/img/close_menu.svg">
                </a>
            </div>
        </div>
        <a id="modal_anwer_link" href="#" data-toggle="modal" data-target="#modal-check" style="display: none">Подтверждение отправки формы</a>
    </div>
</header>


<style>
    /*.header-phones{*/
    /*    display: none !important;*/
    /*}*/
    .header__menu-item:last-child a {
        color: #f6ca56;
    }

    .header__menu-item:last-child a:hover {
        color: white;
    }
</style>

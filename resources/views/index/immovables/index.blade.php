@extends('index.root')

@section('content')
    @if($realtyTypeCottages || $realtyTypeTaunhausy || $realtyTypeLinehouses || $realtyTypeUrbanVilla || $realtyTypeCityHouse || $realtyTypeUrbanHouses || $realtyTypeDuplex || $realtyTypeParking)
        <div style="display: none">
            {{ $realtyTypeCityHouse->is_disabled }}
        </div>

        <section class="realty">
            <div class="swiper-container realty-slider" data-slides-view="5">
                <div class="container">
                    <div class="dots-block"></div>
                    <h1 class="title">
                        Недвижимость
                    </h1>
                </div>
                <div class="hover-slider">
                    @if($realtyTypeCottages)
                        <a href="{{ route('index.realty.type.show', ['slug' => $realtyTypeCottages->slug]) }}"
                           class="hover-slider__item">
                            <div class="hover-slider__img">
                                @if($realtyTypeCottages->custom_attributes->promo)
                                    <span class="item__discount">{{ $realtyTypeCottages->custom_attributes->promo }}</span>
                                @endif
                                <img src="{{ optional($realtyTypeCottages->mainImage)->getUrl('index') }}" alt="">
                            </div>
                            <div class="hover-slider__content">
                                <div class="hover-slider__title">
                                    @if($realtyTypeCottages->custom_attributes->square_value)
                                        <div class="custom-tooltip-house__bottom">
                                            <div class="custom-tooltip-house__bottom-l">
                                                <div class="custom-tooltip-house__wrap">
                                                    <span class="custom-tooltip-house__wrap-title">{{$realtyTypeCottages->custom_attributes->square_value}}</span>
                                                </div>
                                            </div>
                                        </div>
                                    @endif
                                        <div class="bg-text">
                                            <div class="bg-text__title">{{ $realtyTypeCottages->title }}</div>
                                        </div>

                                </div>
                                <div class="hover-slider__desc">{{ $realtyTypeCottages->custom_attributes->prev_desc }}</div>
                            </div>
                        </a>
                    @endif

                    @if($realtyTypeUrbanHouses)
                        <a href="{{ route('index.realty.type.show', ['slug' => $realtyTypeUrbanHouses->slug]) }}"
                           class="hover-slider__item">
                            <div class="hover-slider__img">
                                @if($realtyTypeUrbanHouses->custom_attributes->promo)
                                    <span class="item__discount">{{ $realtyTypeUrbanHouses->custom_attributes->promo }}</span>
                                @endif
                                <img src="{{ optional($realtyTypeUrbanHouses->mainImage)->getUrl('index') }}" alt="">
                            </div>
                            <div class="hover-slider__content">
                                <div class="hover-slider__title">
                                    @if($realtyTypeUrbanHouses->custom_attributes->square_value)
                                        <div class="custom-tooltip-house__bottom">
                                            <div class="custom-tooltip-house__bottom-l">
                                                <div class="custom-tooltip-house__wrap">
                                                    <span class="custom-tooltip-house__wrap-title">{{$realtyTypeUrbanHouses->custom_attributes->square_value}}</span>
                                                </div>
                                            </div>
                                        </div>
                                    @endif
                                        <div class="bg-text">
                                            <div class="bg-text__title">{{ $realtyTypeUrbanHouses->title }}</div>
                                        </div>

                                </div>
                                <div class="hover-slider__desc">{{ $realtyTypeUrbanHouses->custom_attributes->prev_desc }}</div>
                            </div>
                        </a>
                    @endif

                    @if($realtyTypeCityHouse)
                        <a href="{{ route('index.realty.type.show', ['slug' => $realtyTypeCityHouse->slug]) }}"
                           class="hover-slider__item">
                            <div class="hover-slider__img">
                                @if($realtyTypeCityHouse->custom_attributes->promo)
                                    <span class="item__discount">{{ $realtyTypeCityHouse->custom_attributes->promo }}</span>
                                @endif
                                <img src="{{ optional($realtyTypeCityHouse->mainImage)->getUrl('index') }}" alt="">
                            </div>
                            <div class="hover-slider__content">
                                <div class="hover-slider__title">
                                    @if($realtyTypeCityHouse->custom_attributes->square_value)
                                        <div class="custom-tooltip-house__bottom">
                                            <div class="custom-tooltip-house__bottom-l">
                                                <div class="custom-tooltip-house__wrap">
                                                    <span class="custom-tooltip-house__wrap-title">{{$realtyTypeCityHouse->custom_attributes->square_value}}</span>
                                                </div>
                                            </div>
                                        </div>
                                    @endif
                                        <div class="bg-text">
                                            <div class="bg-text__title">{{ $realtyTypeCityHouse->title }}</div>
                                        </div>

                                </div>
                                <div class="hover-slider__desc">{{ $realtyTypeCityHouse->custom_attributes->prev_desc }}</div>
                            </div>
                        </a>
                    @endif



                    @if($realtyTypeTaunhausy)
                        <a href="{{ route('index.realty.type.show', ['slug' => $realtyTypeTaunhausy->slug]) }}"
                           class="hover-slider__item">
                            <div class="hover-slider__img">
                                @if($realtyTypeTaunhausy->custom_attributes->promo)
                                    <span class="item__discount">{{ $realtyTypeTaunhausy->custom_attributes->promo }}</span>
                                @endif
                                <img src="{{ optional($realtyTypeTaunhausy->mainImage)->getUrl('index') }}" alt="">
                            </div>
                            <div class="hover-slider__content">
                                <div class="hover-slider__title">
                                    @if($realtyTypeTaunhausy->custom_attributes->square_value)
                                    <div class="custom-tooltip-house__bottom">
                                        <div class="custom-tooltip-house__bottom-l">
                                            <div class="custom-tooltip-house__wrap">
                                                <span class="custom-tooltip-house__wrap-title">{{$realtyTypeTaunhausy->custom_attributes->square_value}}</span>
                                            </div>
                                        </div>
                                    </div>
                                    @endif
                                        <div class="bg-text">
                                            <div class="bg-text__title">{{ $realtyTypeTaunhausy->title }}</div>
                                        </div>

                                </div>
                                <div class="hover-slider__desc">{{ $realtyTypeTaunhausy->custom_attributes->prev_desc }}</div>
                            </div>
                        </a>
                    @endif

                    @if($realtyTypeLinehouses)
                        <a href="{{ route('index.realty.type.show', ['slug' => $realtyTypeLinehouses->slug]) }}"
                           class="hover-slider__item">
                            <div class="hover-slider__img">
                                @if($realtyTypeLinehouses->custom_attributes->promo)
                                    <span class="item__discount">{{ $realtyTypeLinehouses->custom_attributes->promo }}</span>
                                @endif
                                <img src="{{ optional($realtyTypeLinehouses->mainImage)->getUrl('index') }}" alt="">
                            </div>
                            <div class="hover-slider__content">
                                <div class="hover-slider__title">
                                    @if($realtyTypeLinehouses->custom_attributes->square_value)
                                        <div class="custom-tooltip-house__bottom">
                                            <div class="custom-tooltip-house__bottom-l">
                                                <div class="custom-tooltip-house__wrap">
                                                    <span class="custom-tooltip-house__wrap-title">{{$realtyTypeLinehouses->custom_attributes->square_value}}</span>
                                                </div>
                                            </div>
                                        </div>
                                    @endif
                                        <div class="bg-text">
                                            <div class="bg-text__title">{{ $realtyTypeLinehouses->title }}</div>
                                        </div>

                                </div>
                                <div class="hover-slider__desc">{{ $realtyTypeLinehouses->custom_attributes->prev_desc }}</div>
                            </div>
                        </a>
                    @endif
                     @if($realtyTypeDuplex)
                        <a href="{{ route('index.realty.type.show', ['slug' => $realtyTypeDuplex->slug]) }}"
                           class="hover-slider__item">
                            <div class="hover-slider__img">
                                @if($realtyTypeDuplex->custom_attributes->promo)
                                    <span class="item__discount">{{ $realtyTypeDuplex->custom_attributes->promo }}</span>
                                @endif
                                <img src="{{ optional($realtyTypeDuplex->mainImage)->getUrl('index') }}" alt="">
                            </div>
                            <div class="hover-slider__content">
                                <div class="hover-slider__title">
                                    @if($realtyTypeDuplex->custom_attributes->square_value)
                                        <div class="custom-tooltip-house__bottom">
                                            <div class="custom-tooltip-house__bottom-l">
                                                <div class="custom-tooltip-house__wrap">
                                                    <span class="custom-tooltip-house__wrap-title">{{$realtyTypeDuplex->custom_attributes->square_value}}</span>
                                                </div>
                                            </div>
                                        </div>
                                    @endif
                                        <div class="bg-text">
                                            <div class="bg-text__title">{{ $realtyTypeDuplex->title }}</div>
                                        </div>

                                </div>
                                <div class="hover-slider__desc">{{ $realtyTypeDuplex->custom_attributes->prev_desc }}</div>
                            </div>
                        </a>
                    @endif
					@if($realtyTypeParking)
						<a href="{{ $realtyTypeParking->href }}"
						   class="hover-slider__item">
							<div class="hover-slider__img">
								@if($realtyTypeParking->custom_attributes->promo)
									<span class="item__discount">{{ $realtyTypeParking->custom_attributes->promo }}</span>
								@endif
								<img src="{{ optional($realtyTypeParking->mainImage)->getUrl('index') }}" alt="">
							</div>
							<div class="hover-slider__content">
								<div class="hover-slider__title">
									@if($realtyTypeParking->custom_attributes->square_value)
										<div class="custom-tooltip-house__bottom">
											<div class="custom-tooltip-house__bottom-l">
												<div class="custom-tooltip-house__wrap">
													<span class="custom-tooltip-house__wrap-title">{{$realtyTypeParking->custom_attributes->square_value}}</span>
												</div>
											</div>
										</div>
									@endif
									<div class="bg-text">
										<div class="bg-text__title">{{ $realtyTypeParking->title }}</div>
									</div>
								</div>
								<div class="hover-slider__desc">{{ $realtyTypeParking->custom_attributes->prev_desc }}</div>
							</div>
						</a>
					@endif
                </div>
            <!-- <div class="swiper-wrapper">
                    @if($realtyTypeCityHouse)
                <div class="swiper-slide">
                    <div class="realty__item">
                        <div class="realty__img"
                             style="background-image: url({{ optional($realtyTypeCityHouse->mainImage)->getUrl('index') }})">
                                </div>
                                <div class="realty__content">
                                    <div class="realty__status">{{ $realtyTypeCityHouse->custom_attributes->square_value }}</div>
                                    <div class="realty__name">{{ $realtyTypeCityHouse->title }}</div>
                                    <div class="realty__desc">{{ $realtyTypeCityHouse->custom_attributes->prev_desc }}
                        </div>
                    </div>
                    <a href="{{ route('index.realty.type.show', ['slug' => $realtyTypeCityHouse->slug]) }}"
                                   class="realty__link"></a>
                            </div>
                        </div>
                    @endif

            @if($realtyTypeCottages)
                <div class="swiper-slide">
                    <div class="realty__item">
                        <div class="realty__img"
                             style="background-image: url({{ optional($realtyTypeCottages->mainImage)->getUrl('index') }})">
                                </div>
                                <div class="realty__content">
                                    <div class="realty__status">{{ $realtyTypeCottages->custom_attributes->square_value }}</div>
                                    <div class="realty__name">{{ $realtyTypeCottages->title }}</div>
                                    <div class="realty__desc">{{ $realtyTypeCottages->custom_attributes->prev_desc }}
                        </div>
                    </div>
                    <a href="{{ route('index.realty.type.show', ['slug' => $realtyTypeCottages->slug]) }}"
                                   class="realty__link"></a>
                            </div>
                        </div>
                    @endif
            @if($realtyTypeTaunhausy)
                <div class="swiper-slide">
                    <div class="realty__item">
                        <div class="realty__img"
                             style="background-image: url({{ optional($realtyTypeTaunhausy->mainImage)->getUrl('index') }})">
                                </div>
                                <div class="realty__content">
                                    <div class="realty__status">{{ $realtyTypeTaunhausy->custom_attributes->square_value }}</div>
                                    <div class="realty__name">{{ $realtyTypeTaunhausy->title }}</div>
                                    <div class="realty__desc">{{ $realtyTypeTaunhausy->custom_attributes->prev_desc }}
                        </div>
                    </div>
                    <a href="{{ route('index.realty.type.show', ['slug' => $realtyTypeTaunhausy->slug]) }}"
                                   class="realty__link"></a>
                            </div>
                        </div>
                    @endif
            @if($realtyTypeLinehouses)
                <div class="swiper-slide">
                    <div class="realty__item">
                        <div class="realty__img"
                             style="background-image: url({{ optional($realtyTypeLinehouses->mainImage)->getUrl('index') }})">
                                </div>
                                <div class="realty__content">
                                    <div class="realty__status">{{ $realtyTypeLinehouses->custom_attributes->square_value }}</div>
                                    <div class="realty__name">{{ $realtyTypeLinehouses->title }}</div>
                                    <div class="realty__desc">{{ $realtyTypeLinehouses->custom_attributes->prev_desc }}
                        </div>
                    </div>
                    <a href="{{ route('index.realty.type.show', ['slug' => $realtyTypeLinehouses->slug]) }}"
                                   class="realty__link"></a>
                            </div>
                        </div>
                    @endif
            @if($realtyTypeUrbanVilla)
                <div class="swiper-slide">
                    <div class="realty__item">
                        <div class="realty__img"
                             style="background-image: url({{ optional($realtyTypeUrbanVilla->mainImage)->getUrl('index') }})">
                                </div>
                                <div class="realty__content">
                                    <div class="realty__status">{{ $realtyTypeUrbanVilla->custom_attributes->square_value }}</div>
                                    <div class="realty__name">{{ $realtyTypeUrbanVilla->title }}</div>
                                    <div class="realty__desc">{{ $realtyTypeUrbanVilla->custom_attributes->prev_desc }}
                        </div>
                    </div>
                    <a href="{{ route('index.realty.type.show', ['slug' => $realtyTypeUrbanVilla->slug]) }}"
                                   class="realty__link"></a>
                            </div>
                        </div>
                    @endif
            @if($realtyTypeUrbanHouses)
                <div class="swiper-slide">
                    <div class="realty__item">
                        <div class="realty__img"
                             style="background-image: url({{ optional($realtyTypeUrbanHouses->mainImage)->getUrl('index') }})">
                                    </div>
                                    <div class="realty__content">
                                        <div class="realty__status">{{ $realtyTypeUrbanHouses->custom_attributes->square_value }}</div>
                                        <div class="realty__name">{{ $realtyTypeUrbanHouses->title }}</div>
                                        <div class="realty__desc">{{ $realtyTypeUrbanHouses->custom_attributes->prev_desc }}
                        </div>
                    </div>
                    <a href="{{ route('index.realty.type.show', ['slug' => $realtyTypeUrbanHouses->slug]) }}"
                                       class="realty__link"></a>
                                </div>
                            </div>
                        @endif
                    </div> -->
                <!-- <div class="swiper-pagination"></div> -->
                <!-- <div class="swiper-controls">
                            <div class="swiper-button-prev">
                                <svg width="9" height="14" viewBox="0 0 9 14" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <path d="M8 1.08496L2.00005 7.08493L8 13.0849" stroke-width="2" />
                                </svg>
                            </div>
                            <div class="swiper-pagination"></div>
                            <div class="swiper-button-next">
                                <svg width="9" height="14" viewBox="0 0 9 14" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <path d="M1.32812 13.0849L7.32807 7.08493L1.32813 1.08498" stroke-width="2" />
                                </svg>
                            </div>
                        </div> -->
            </div>
            <div class="single-link">
                <a data-toggle="modal" data-target="#modal-viewing-cost" href="#" class="btn-green btn-p">Узнать стоимость</a>
            </div>
            @include('index.components.horizontal_search')
            <div class="container">
                <div class="one-new__content">
                    <div class="one-new__text">
                        {!! $immovablesText->custom_attributes->text !!}
                    </div>
                </div>
            </div>
            @auth
                @include('index.components.horizontal_search')
            @endauth
        </section>

    @endif

    <section class="map">
        <iframe src="https://yandex.ru/map-widget/v1/?um=constructor%3Ab26ddcb3dda438db071a8e521595e13b2a9bcba0938cd696c89b79909ff40699&amp;source=constructor"
                width="100%" height="550" frameborder="0"></iframe>
    </section>
@endsection

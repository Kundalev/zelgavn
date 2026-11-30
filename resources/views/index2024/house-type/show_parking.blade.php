@extends('index2024.layouts.layout', ['body_class' => 'p-housing-type'])

@section('content')
    <style>
        .b-property-filter .b-range[data-range-type="price"] .b-input {
            width: 8ch;
        }
        .b-parking .b-property-filter{
          padding-top: 28px;
        }
        .b-s-property-listings__sort-wrap{
          align-items: start;
        }
        /* .b-parking .b-s-presintation__point[data-status="Забронировано"] rect,
        .b-parking .b-s-presintation__point[data-status="Забронировано"] path,
        .b-parking .b-s-presintation__point[data-status="Забронировано"] polygon {
            fill: #e9c461 !important;
        } */

        .b-cardlist__btns-wrap .b-btn_beige {
            border: 1px solid transparent;
        }

        .b-cardlist__btns-wrap .b-btn_beige:hover {
            border-color: #86807d !important;
            box-shadow: inset 0 0 0 1px #86807d;
        }

        .b-parking-filter-options {
            display: flex;
            flex-direction: column;
            align-items: flex-start;
            gap: 12px;
        }


        .b-parking-floor-filter {
            display: block !important;
            margin: 0 0 20px;
            padding: 0;
            background: transparent;
        }

        .b-parking-floor-filter .b-property-filter__visible-wrap {
            display: block;
        }

        .b-parking-floor-filter .b-property-filter__col {
            width: auto;
            max-width: none;
        }

        .b-parking-floor-filter .b-label {
            display: block;
            margin-bottom: 12px;
        }

        .b-parking-floor-filter .b-row-checkboxes {
            display: flex;
            flex-wrap: wrap;
        }

        .b-parking-empty{
          text-align: center;
        }
        .b-parking .b-parking-tab-container .b-parking-property-desk{
          padding-top: 0;
        }

        @media (max-width: 1024px) {
          .b-parking .b-property-filter{
            padding-left: 15px;
            padding-right: 15px;
          }
          .b-parking-filter-options{
            padding-left: 15px;
            padding-right: 15px;
          }
        }

        @media (max-width: 767px) {
            .b-parking-floor-filter {
                width: 100%;
                text-align: center;
            }

            .b-parking-floor-filter .b-property-filter__visible-wrap,
            .b-parking-floor-filter .b-property-filter__col {
                width: 100%;
            }

            .b-parking-floor-filter .b-label {
                text-align: center;
            }

            .b-parking-floor-filter .b-row-checkboxes {
                justify-content: center;
            }

            .b-mobile-property-filter {
                width: 100%;
                justify-content: center;
            }

            .b-mobile-property-filter .b-parking-filter-options {
                width: 100%;
                align-items: center;
            }

            .b-mobile-property-filter .b-checkbox-electro {
                width: auto;
                max-width: 100%;
            }
        }
    </style>
    @php
        $parkingFloors = $houseType->floors
            ->sortBy(function ($floor) {
                return (int) $floor->floor_number;
            })
            ->values();
        $parkingPublicApartmentsByFloor = $parkingFloors->mapWithKeys(function ($floor) {
            return [
                (int) $floor->floor_number => $floor->apartments
                    ->filter(function ($apartment) {
                        return (int) $apartment->status !== 2 && (int) $apartment->is_disabled === 0;
                    })
                    ->values(),
            ];
        });
        $parkingFloorStatsByFloor = $parkingPublicApartmentsByFloor->map(function ($apartments) {
            $positivePrices = $apartments
                ->map(function ($apartment) {
                    return (float) $apartment->priceUsd;
                })
                ->filter(function ($price) {
                    return $price > 0;
                });

            return [
                'available' => $apartments->filter(function ($apartment) {
                    return (int) $apartment->status === 1;
                })->count(),
                'total' => $apartments->count(),
                'price' => $positivePrices->isEmpty() ? 0 : (int) floor($positivePrices->min()),
            ];
        });
        $initialParkingFloor = $parkingFloors->first();
        $initialParkingFloorNumber = $initialParkingFloor ? (int) $initialParkingFloor->floor_number : null;
        $initialParkingApartments = $initialParkingFloorNumber === null
            ? collect()
            : $parkingPublicApartmentsByFloor->get($initialParkingFloorNumber, collect());
        $initialParkingSquares = $initialParkingApartments->map(function ($apartment) {
            return (float) $apartment->square_value;
        });
        $initialParkingSquareMin = $initialParkingSquares->isEmpty()
            ? 0
            : (int) round($initialParkingSquares->min(), 0, PHP_ROUND_HALF_UP);
        $initialParkingSquareMax = $initialParkingSquares->isEmpty()
            ? 0
            : (int) round($initialParkingSquares->max(), 0, PHP_ROUND_HALF_UP);
        $initialParkingPositivePricesUsd = $initialParkingApartments
            ->map(function ($apartment) {
                return (float) $apartment->priceUsd;
            })
            ->filter(function ($price) {
                return $price > 0;
            });
        $initialParkingPriceUsdMin = $initialParkingPositivePricesUsd->isEmpty()
            ? 0
            : (float) $initialParkingPositivePricesUsd->min();
        $initialParkingPriceUsdMax = $initialParkingPositivePricesUsd->isEmpty()
            ? 0
            : (float) $initialParkingPositivePricesUsd->max();
        $initialParkingBynRate = (float) \App\Http\Controllers\CurrencyController::getBynUsd();
        $initialParkingPriceBynMin = $initialParkingPositivePricesUsd->isEmpty()
            ? 0
            : (int) round($initialParkingPriceUsdMin * $initialParkingBynRate, 0, PHP_ROUND_HALF_UP);
        $initialParkingPriceBynMax = $initialParkingPositivePricesUsd->isEmpty()
            ? 0
            : (int) round($initialParkingPriceUsdMax * $initialParkingBynRate, 0, PHP_ROUND_HALF_UP);
        $initialParkingCount = $initialParkingApartments->count();
        $initialParkingLastTwoDigits = $initialParkingCount % 100;
        if ($initialParkingLastTwoDigits >= 11 && $initialParkingLastTwoDigits <= 19) {
            $initialParkingPlaceWord = 'мест';
        } elseif ($initialParkingCount % 10 === 1) {
            $initialParkingPlaceWord = 'место';
        } elseif (in_array($initialParkingCount % 10, [2, 3, 4], true)) {
            $initialParkingPlaceWord = 'места';
        } else {
            $initialParkingPlaceWord = 'мест';
        }
    @endphp
    <div class="l-container-fix">
        {{ Breadcrumbs::render('house-type.show', $houseType) }}
        <h1 class="b-title-big-2 text-dark-gray"> {{ $houseType->title }}</h1>

        <div class="b-about-label-row">
            @if(optional($houseType->custom_attributes)->finish_date_str)
                <div class="b-about-label b-about-label_transparent">
                    <div class="b-about-label__title-wrap">
                        <span class="text-l-dust">Окончание строительства </span>
                    </div>
                    <div class="b-about-label__title-wrap">
                        <span>{{ optional($houseType->custom_attributes)->finish_date_str }}</span>
                    </div>
                </div>
            @endif
            @if($houseType->quarterTitle)
                <a class="b-btn b-btn_outline-light-green b-about-label-row__btn" @if(optional($houseType->custom_attributes)['latitude']) href="https://zelgavan.by/map?lat={{ optional($houseType->custom_attributes)['latitude'] }}&lng={{ optional($houseType->custom_attributes)['longitude'] }}&zoom={{ optional($houseType->custom_attributes)['map_zoom'] }}" @endif>
                    <span>Квартал «{{ $houseType->quarterTitle }}»</span>
                    <svg class="icon icon-arrow-next ">
                        <use xlink:href="/assets/index2024/img/sprite.svg#arrow-next"></use>
                    </svg>
                </a>
            @endif
            @if(optional($houseType->custom_attributes)->video_btn_title && optional($houseType->custom_attributes)->video_btn_link)
                <a class="b-btn b-btn_outline-light-green b-btn_video b-about-label-row__btn" href="{{ $houseType->custom_attributes->video_btn_link }}" target="_blank" rel="nofollow">
                    <span>{{ $houseType->custom_attributes->video_btn_title }}</span>
                </a>
            @endif
        </div>
    </div>

    <section class="b-s-presintation mb-none">
      <div class="b-btn-circle b-btn-circle_md b-btn-circle_white b-s-presintation__btn-circle">
        <svg class="icon icon-scroll ">
          <use xlink:href="{{ asset('img/sprite.svg#scroll') }}"></use>
        </svg>
      </div>
      <div class="b-s-presintation__apartments-wrap">
        <div class="b-s-presintation__img-wrap b-s-presintation__img-wrap_mob-overflow">
          <img class="b-s-presintation__img b-s-presintation__img_max-height-none" src="{{ optional($houseType->svgImage)->getUrl('index') }}" alt="" role="presentation"/>
          @if(!$parkingFloors->isEmpty())
              <svg class="b-s-presintation__svg-house" width="1520" height="780" viewBox="0 0 1520 780" fill="none" xmlns="http://www.w3.org/2000/svg">
                  @foreach($parkingFloors as $floor)
                      @php($parkingFloorStats = $parkingFloorStatsByFloor->get((int) $floor->floor_number, ['available' => 0, 'total' => 0, 'price' => 0]))
                      <a class="b-s-presintation__point" 
                          data-point-parking="true"
                          data-parking-name="{{ explode(" ", $houseType->title)[1] }}"
                          data-parking-level="{{ $floor->floor_number }}"
                          data-available-spaces="{{ $parkingFloorStats['available'] }}"
                          data-total-spaces="{{ $parkingFloorStats['total'] }}"
                          data-price="{{ $parkingFloorStats['price'] }}"
                          data-currency="$"
                          data-section="A">
                          {!! $floor->svg_content !!}
                      </a>
                  @endforeach
              </svg>
          @endif
          <a class="b-s-presintation__mob-loupe im-popup-link" data-id="parking_item"><span class="b-btn b-btn_round-lg b-btn_transparent-beige"><img src="../img/loupe.svg"></span></a>
        </div>
      </div>
    </section>
    

      <section class="b-parking" data-tabs="true" data-js-api="parking">
        <div class="l-container">
          <span class="b-label-title b-label-title_white-brand b-label-title_text-dust"
            ><img class="b-label-title__icon" src="../img/ico-flower.svg" alt="" role="presentation" /><span
              >Подбор машиномест</span
            ></span
          >
          <div class="b-parking__title-wrap"><span class="b-parking__title">Парковочные места</span></div>
          <div class="b-switch-parking">
            <button class="b-switch-parking__btn js-act" data-tab-link="scheme">
              <svg
                class="b-switch-btn__icon"
                width="20"
                height="20"
                viewBox="0 0 20 20"
                fill="none"
                xmlns="http://www.w3.org/2000/svg">
                <g clip-path="url(#clip0_6338_28601)">
                  <path
                    d="M19.3738 8.74937C19.0288 8.74937 18.7488 9.02935 18.7488 9.37433V16.4514L13.7491 18.4513V11.8742C13.7491 11.5292 13.4692 11.2492 13.1242 11.2492C12.7792 11.2492 12.4992 11.5292 12.4992 11.8742V18.45L7.49953 16.4501V6.54825L10.3956 7.70693C10.7118 7.83442 11.0793 7.67943 11.208 7.3582C11.3368 7.03822 11.1806 6.6745 10.8593 6.54575L7.1183 5.04835H7.11705L7.10706 5.0446C6.9583 4.9846 6.79209 4.9846 6.64333 5.0446L6.63208 5.04835H6.63084L0.392475 7.54444C0.276639 7.59089 0.177357 7.67095 0.107411 7.77431C0.0374642 7.87767 5.54163e-05 7.9996 0 8.1244V19.3737C0 19.5812 0.103744 19.7749 0.274983 19.8912C0.378182 19.9614 0.500148 19.9988 0.624961 19.9987C0.703706 19.9987 0.782451 19.9837 0.857446 19.9537L6.87457 17.5476L12.8804 19.9499H12.8817L12.8929 19.9549C13.0417 20.0149 13.2079 20.0149 13.3567 19.9549L13.3679 19.9499H13.3692L19.6075 17.4551C19.8425 17.3588 19.9987 17.1301 19.9987 16.8739V9.37433C19.9987 9.02935 19.7188 8.74937 19.3738 8.74937ZM6.24961 16.4501L1.24992 18.45V8.54688L6.24961 6.547V16.4501ZM15.624 2.49976C14.5903 2.49976 13.7491 3.34095 13.7491 4.37464C13.7491 5.40832 14.5903 6.24952 15.624 6.24952C16.6577 6.24952 17.4989 5.40832 17.4989 4.37464C17.4989 3.34095 16.6577 2.49976 15.624 2.49976ZM15.624 4.9996C15.279 4.9996 14.9991 4.71962 14.9991 4.37464C14.9991 4.02966 15.279 3.74968 15.624 3.74968C15.969 3.74968 16.249 4.02966 16.249 4.37464C16.249 4.71962 15.969 4.9996 15.624 4.9996Z"
                    fill="#504D4F" />
                  <path
                    d="M15.6247 0C13.2124 0 11.25 1.96238 11.25 4.37473C11.25 6.61959 14.7598 10.5956 15.1598 11.0418C15.2785 11.1731 15.4472 11.2493 15.6247 11.2493C15.8022 11.2493 15.971 11.1731 16.0897 11.0418C16.4897 10.5956 19.9995 6.61959 19.9995 4.37473C19.9995 1.96238 18.0371 0 15.6247 0ZM15.6247 9.67064C14.2598 8.052 12.4999 5.56715 12.4999 4.37473C12.4999 2.65233 13.9023 1.24992 15.6247 1.24992C17.3471 1.24992 18.7495 2.65233 18.7495 4.37473C18.7495 5.5659 16.9896 8.052 15.6247 9.67064Z"
                    fill="#504D4F" />
                </g>
                <defs>
                  <clipPath id="clip0_6338_28601">
                    <rect width="20" height="20" fill="white" />
                  </clipPath>
                </defs></svg
              ><span>Схема</span>
            </button>
            <button class="b-switch-parking__btn" data-tab-link="list">
              <svg
                class="b-switch-btn__icon"
                width="20"
                height="20"
                viewBox="0 0 20 20"
                fill="none"
                xmlns="http://www.w3.org/2000/svg">
                <g clip-path="url(#clip0_6322_22546)">
                  <path
                    d="M19.166 4.73601C19.1639 3.70169 18.7521 2.71033 18.0209 1.97886C17.2896 1.24739 16.2983 0.835386 15.264 0.833008H4.73601C3.70152 0.835122 2.71 1.24701 1.97851 1.97851C1.24701 2.71 0.835122 3.70152 0.833008 4.73601V15.264C0.835122 16.2985 1.24701 17.29 1.97851 18.0215C2.71 18.753 3.70152 19.1649 4.73601 19.167H15.264C16.2983 19.1646 17.2896 18.7526 18.0209 18.0212C18.7521 17.2897 19.1639 16.2983 19.166 15.264V4.73601ZM17.614 4.73601V15.264C17.6169 15.5734 17.5582 15.8802 17.4411 16.1666C17.324 16.453 17.151 16.7132 16.9322 16.9319C16.7134 17.1506 16.4531 17.3235 16.1667 17.4405C15.8803 17.5574 15.5734 17.6161 15.264 17.613H4.73601C4.42659 17.6161 4.11967 17.5574 3.83323 17.4404C3.54678 17.3233 3.28656 17.1504 3.0678 16.9315C2.84905 16.7127 2.67616 16.4524 2.55926 16.1659C2.44236 15.8794 2.3838 15.5724 2.38701 15.263V4.73701C2.38407 4.42763 2.44285 4.12077 2.55992 3.83439C2.67699 3.548 2.85 3.28783 3.06882 3.06911C3.28763 2.85038 3.54787 2.67749 3.83431 2.56054C4.12075 2.44359 4.42763 2.38494 4.73701 2.38801H15.264C15.5734 2.38507 15.8803 2.44385 16.1668 2.56091C16.4532 2.67796 16.7135 2.85095 16.9323 3.06976C17.1511 3.28856 17.3241 3.5488 17.4411 3.83524C17.5582 4.12168 17.6169 4.42858 17.614 4.73801V4.73601Z"
                    fill="#504D4F" />
                  <path
                    d="M15.4159 10C15.416 9.79406 15.3348 9.59639 15.1899 9.45003C15.0436 9.30502 14.8458 9.22378 14.6399 9.22403H5.35987C5.25465 9.21868 5.14944 9.23479 5.05064 9.27138C4.95184 9.30796 4.86151 9.36426 4.78515 9.43684C4.70879 9.50943 4.64798 9.59678 4.60643 9.6936C4.56488 9.79041 4.54346 9.89467 4.54346 10C4.54346 10.1054 4.56488 10.2096 4.60643 10.3065C4.64798 10.4033 4.70879 10.4906 4.78515 10.5632C4.86151 10.6358 4.95184 10.6921 5.05064 10.7287C5.14944 10.7653 5.25465 10.7814 5.35987 10.776H14.6419C14.8473 10.7758 15.0443 10.694 15.1896 10.5487C15.3349 10.4035 15.4166 10.2065 15.4169 10.001L15.4159 10ZM12.6629 6.07803C12.6629 5.87195 12.581 5.67432 12.4353 5.5286C12.2896 5.38289 12.0919 5.30103 11.8859 5.30103H5.35887C5.25683 5.30103 5.15579 5.32112 5.06152 5.36017C4.96725 5.39922 4.88159 5.45645 4.80944 5.5286C4.73729 5.60075 4.68006 5.68641 4.64101 5.78068C4.60196 5.87495 4.58186 5.97599 4.58186 6.07803C4.58186 6.18006 4.60196 6.2811 4.64101 6.37537C4.68006 6.46964 4.73729 6.5553 4.80944 6.62745C4.88159 6.6996 4.96725 6.75683 5.06152 6.79588C5.15579 6.83493 5.25683 6.85503 5.35887 6.85503H11.8859C11.9879 6.85519 12.089 6.83512 12.1832 6.79599C12.2774 6.75685 12.363 6.69942 12.4349 6.62703C12.5074 6.55501 12.5649 6.4693 12.604 6.37489C12.6432 6.28048 12.6632 6.18023 12.6629 6.07803ZM9.99987 13.923C9.99987 13.717 9.918 13.5193 9.77229 13.3736C9.62657 13.2279 9.42894 13.146 9.22286 13.146H5.35887C5.15775 13.1532 4.96727 13.2382 4.82755 13.383C4.68782 13.5279 4.60974 13.7213 4.60974 13.9225C4.60974 14.1238 4.68782 14.3172 4.82755 14.462C4.96727 14.6068 5.15775 14.6918 5.35887 14.699H9.22286C9.32485 14.6992 9.42587 14.6792 9.52013 14.6402C9.6144 14.6013 9.70006 14.5442 9.77223 14.4721C9.84439 14.4 9.90164 14.3144 9.9407 14.2202C9.97976 14.126 9.99987 14.025 9.99987 13.923Z"
                    fill="#504D4F" />
                </g>
                <defs>
                  <clipPath id="clip0_6322_22546">
                    <rect width="20" height="20" fill="white" />
                  </clipPath>
                </defs></svg
              ><span>Список</span>
            </button>
          </div>
          {{-- Десктопный фильтр параметров временно отключён.
          <form class="b-property-filter" data-js-api="parking" data-filter-form="main">
            <div class="b-property-filter__visible-wrap">
              <div class="b-property-filter__col">
                <label class="b-label">Этаж </label>
                <div class="b-row-checkboxes gap-4" data-floor-group="true">
                  @foreach($parkingFloors as $floor)
                  <div class="b-checkbox-custom">
                    <input class="b-checkbox-custom__input" type="radio" name="room" id="room_{{ $loop->iteration }}" data-api-floor="{{ $floor->floor_number }}" @if($loop->first) checked @endif/>
                    <label
                      class="b-checkbox-custom__label b-checkbox-custom__label_md b-checkbox-custom__label_number"
                      for="room_{{ $loop->iteration }}"
                      >{{ $floor->floor_number }}
                    </label>
                  </div>
                  @endforeach
                </div>
              </div>
              <div class="b-property-filter__col">
                <label class="b-label">Площадь, м² </label>
                <div
                  class="b-range b-range_property"
                  data-range-type="square"
                  data-min="{{ $initialParkingSquareMin }}"
                  data-max="{{ $initialParkingSquareMax }}"
                  data-min-start="{{ $initialParkingSquareMin }}"
                  data-max-start="{{ $initialParkingSquareMax }}"
                  data-range="true">
                  <div data-range-slide="true"></div>
                  <div class="b-range__content">
                    <div class="b-range__wrap">
                      <span class="b-range__prefix">от</span
                      ><span class="b-range__text-value" data-range="text_value_1">{{ $initialParkingSquareMin }}</span
                      ><input
                        class="b-input"
                        data-range="input_1"
                        name="from"
                        data-default="0"
                        readonly="readonly"
                        type="text" />
                    </div>
                    <div class="b-range__wrap">
                      <span class="b-range__prefix">до</span
                      ><span class="b-range__text-value" data-range="text_value_2">{{ $initialParkingSquareMax }}</span
                      ><input
                        class="b-input"
                        data-range="input_2"
                        name="to"
                        data-default="1000"
                        readonly="readonly"
                        type="text" />
                    </div>
                  </div>
                </div>
              </div>
              <div class="b-property-filter__col">
                <label class="b-label">Цена</label>
                <div class="b-property-filter__cost-wrap">
                  <div
                    class="b-range b-range_property"
                    data-range-type="price"
                    data-min="{{ $initialParkingPriceBynMin }}"
                    data-max="{{ $initialParkingPriceBynMax }}"
                    data-min-start="{{ $initialParkingPriceBynMin }}"
                    data-max-start="{{ $initialParkingPriceBynMax }}"
                    data-range="true">
                    <div data-range-slide="true"></div>
                    <div class="b-range__content">
                      <div class="b-range__wrap">
                        <span class="b-range__prefix">от</span
                        ><span class="b-range__text-value" data-range="text_value_1">{{ $initialParkingPriceBynMin }}</span
                        ><input
                          class="b-input"
                          data-range="input_1"
                          name="from"
                          data-default="0"
                          readonly="readonly"
                          type="text" />
                      </div>
                      <div class="b-range__wrap">
                        <span class="b-range__prefix">до</span
                        ><span class="b-range__text-value" data-range="text_value_2">{{ $initialParkingPriceBynMax }}</span
                        ><input
                          class="b-input"
                          data-range="input_2"
                          name="to"
                          data-default="1000"
                          readonly="readonly"
                          type="text" />
                      </div>
                    </div>
                  </div>
                  <div class="b-dropdown" data-dropdown="true" data-currency-dropdown="true">
                    <input type="hidden" value="byn" data-reset_value="byn" name="currency" />
                    <div class="b-dropdown__input" data-dropdown-input="true">
                      <span class="b-dropdown__input-text" data-dropdown-input-text="true">
                        <svg class="dropdown-icon__currency-byn" width="10" height="12" viewBox="0 0 10 12" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <g>
                                <path d="M9.99989 8.46962C9.99989 6.5207 8.26007 4.94086 6.11379 4.94086H3.12296V1.33333H8.62439V0H1.7483V7.7957H-0.0012207V9.13172H1.7483V12H3.12186L6.11406 11.9981C8.25896 11.9981 9.99878 10.4183 9.99878 8.46962H9.99989ZM3.1238 7.79489V6.27231C4.11889 6.27231 5.12979 6.27419 6.11462 6.27419C7.50093 6.27419 8.6255 7.25726 8.6255 8.46962C8.6255 9.68199 7.50148 10.6651 6.11462 10.6659H3.1238V9.13091H6.24854V7.79489H3.1238Z" fill="#86807D" />
                            </g>
                            <defs>
                                <clipPath>
                                    <rect width="10" height="12" fill="white" />
                                </clipPath>
                            </defs>
                        </svg>
                      </span>
                    </div>
                    <div class="b-dropdown__container">
                      <a class="b-dropdown__link"
                      data-dropdown-link="true"
                      data-value="byn"
                      data-min=""
                      data-max=""
                      data-min-start=""
                      data-max-start="">
                          <svg class="dropdown-icon__currency-byn" width="10" height="12" viewBox="0 0 10 12" fill="none" xmlns="http://www.w3.org/2000/svg">
                              <g clip-path="url(#clip0_4017_15819)">
                                  <path d="M9.99989 8.46962C9.99989 6.5207 8.26007 4.94086 6.11379 4.94086H3.12296V1.33333H8.62439V0H1.7483V7.7957H-0.0012207V9.13172H1.7483V12H3.12186L6.11406 11.9981C8.25896 11.9981 9.99878 10.4183 9.99878 8.46962H9.99989ZM3.1238 7.79489V6.27231C4.11889 6.27231 5.12979 6.27419 6.11462 6.27419C7.50093 6.27419 8.6255 7.25726 8.6255 8.46962C8.6255 9.68199 7.50148 10.6651 6.11462 10.6659H3.1238V9.13091H6.24854V7.79489H3.1238Z" fill="#86807D" />
                              </g>
                              <defs>
                                  <clipPath id="clip0_4017_15819">
                                      <rect width="10" height="12" fill="white" />
                                  </clipPath>
                              </defs>
                          </svg>
                      </a>
                      <a class="b-dropdown__link"
                      data-dropdown-link="true"
                      data-value="usd"
                      data-min=""
                      data-max=""
                      data-min-start=""
                      data-max-start="">
                        $
                      </a>
                      <a class="b-dropdown__link"
                      data-dropdown-link="true"
                      data-value="rub"
                      data-min=""
                      data-max=""
                      data-min-start=""
                      data-max-start="">
                          <svg class="dropdown-icon__currency-byn" width="11" height="14" viewBox="0 0 11 14" fill="none" xmlns="http://www.w3.org/2000/svg">
                              <path fill-rule="evenodd" clip-rule="evenodd" d="M6.36992 0C7.53772 1.86094e-06 8.65785 0.463353 9.48381 1.28897C10.3097 2.1149 10.7746 3.23584 10.7747 4.40381C10.7746 5.57175 10.3096 6.69184 9.48381 7.5177C8.65787 8.34346 7.53794 8.80859 6.36992 8.80859H3.30982V10.0572H7.09125V11.7967H3.30982V14H1.57231V11.7967H0V10.0572H1.57231V8.80859H0V7.06915H1.57231V1.73751H0V0H6.36992ZM3.30982 7.06915H6.36992C6.71992 7.06915 7.06656 7.00039 7.38996 6.86649C7.71341 6.73251 8.00793 6.53659 8.25535 6.28924C8.50288 6.04169 8.69962 5.74715 8.83356 5.42385C8.9674 5.10061 9.03712 4.75368 9.03718 4.40381C9.03715 4.05402 8.96737 3.70704 8.83356 3.38378C8.69964 3.06051 8.50286 2.76595 8.25535 2.51839C8.00776 2.27085 7.71327 2.07409 7.38996 1.94018C7.06661 1.80632 6.71984 1.73751 6.36992 1.73751H3.30982V7.06915ZM10.5231 4.11567V4.10799C10.5205 4.07464 10.5185 4.04129 10.5154 4.0081C10.5188 4.04382 10.5204 4.07977 10.5231 4.11567Z" fill="#86807D"></path>
                          </svg>
                      </a>
                    </div>
                  </div>
                </div>
              </div>
            </div>
            <div class="b-property-filter__btns">
              <label class="b-checkbox-electro" for="electro"
                ><span class="b-checkbox-electro__wrap"
                  ><img class="b-checkbox-electro__icon" src="/assets/index2024/img/electro.svg" alt="" role="presentation" /><span
                    class="b-checkbox-electro__text"
                    >С зарядной станцией</span
                  ></span
                ><input class="b-checkbox-electro__input" type="checkbox" id="electro" data-api-filter="charge_station" /><span
                  class="b-checkbox-electro__label"></span>
              </label>
              <button
                class="b-btn b-btn_lg b-btn_transparent b-property-filter__reset"
                type="reset"
                data-api-reset-form="true">
                Сбросить
              </button>
              <button
                class="b-btn b-btn_lg b-btn_dust b-property-filter__submit"
                type="button"
                data-desk-filter-apply="true">
                Показать {{ $initialParkingCount }} {{ $initialParkingPlaceWord }}
              </button>
            </div>
          </form>
          --}}
        </div>
        <div class="l-container bg-white l-parking-container">
          <form class="b-property-filter b-parking-floor-filter" data-js-api="parking" data-filter-form="main">
            <div class="b-property-filter__visible-wrap">
              <div class="b-property-filter__col">
                <label class="b-label">Этаж</label>
                <div class="b-row-checkboxes gap-4" data-floor-group="true">
                  @foreach($parkingFloors as $floor)
                    <div class="b-checkbox-custom">
                      <input
                        class="b-checkbox-custom__input"
                        type="radio"
                        name="room"
                        id="room_{{ $loop->iteration }}"
                        data-api-floor="{{ $floor->floor_number }}"
                        @if($loop->first) checked @endif
                      />
                      <label
                        class="b-checkbox-custom__label b-checkbox-custom__label_md b-checkbox-custom__label_number"
                        for="room_{{ $loop->iteration }}"
                      >{{ $floor->floor_number }}</label>
                    </div>
                  @endforeach
                </div>
              </div>
            </div>
          </form>

          <div class="b-mobile-property-filter">
            {{-- Кнопка мобильного фильтра параметров временно отключена.
            <button class="b-btn b-btn_full b-btn_transparent im-popup-link" data-id="parking_filter">
              <img class="b-btn__icon" src="../img/download-icon-g.svg" alt="" role="presentation" /><span
                class="b-btn__name"
                >Параметры</span
              ><span class="b-btn__value"></span>
            </button>
            --}}
            <div class="b-parking-filter-options">
              <label class="b-checkbox-electro" for="parking-mobile-electro">
                <span class="b-checkbox-electro__wrap">
                  <img class="b-checkbox-electro__icon" src="/assets/index2024/img/electro.svg" alt="" role="presentation" />
                  <span class="b-checkbox-electro__text">С зарядной станцией</span>
                </span>
                <input class="b-checkbox-electro__input" type="checkbox" id="parking-mobile-electro" data-api-filter="charge_station" />
                <span class="b-checkbox-electro__label"></span>
              </label>
              <div class="b-checkbox b-checkbox_second">
                <input class="b-checkbox__input" type="checkbox" id="parking-all-sort" data-api-filter="hide_booked" />
                <label class="b-checkbox__label" for="parking-all-sort">Не показывать забронированные </label>
              </div>
            </div>
          </div>
          <div data-js-api="scheme">
            <div class="b-tab-content b-parking-tab js-act" data-tab-content="scheme">
              <div class="b-parking-tab-container">
                <section class="b-s-property-listings b-parking-property-desk">
                  <div class="b-s-property-listings__sort-wrap">
                    <div class="b-s-property-listings__sort-left">
                      <div class="b-parking-filter-options">
                        <label class="b-checkbox-electro" for="parking-scheme-electro">
                          <span class="b-checkbox-electro__wrap">
                            <img class="b-checkbox-electro__icon" src="/assets/index2024/img/electro.svg" alt="" role="presentation" />
                            <span class="b-checkbox-electro__text">С зарядной станцией</span>
                          </span>
                          <input class="b-checkbox-electro__input" type="checkbox" id="parking-scheme-electro" data-api-filter="charge_station" />
                          <span class="b-checkbox-electro__label"></span>
                        </label>
                        <div class="b-checkbox b-checkbox_second">
                          <input class="b-checkbox__input" type="checkbox" id="parking-scheme-sort" data-api-filter="hide_booked"/>
                          <label class="b-checkbox__label" for="parking-scheme-sort"
                            >Не показывать забронированные
                          </label>
                        </div>
                      </div>
                    </div>
                    <div class="b-personal-selection d-max-sm-none">
                      <div class="b-personal-selection__left">
                        <svg class="icon icon-user">
                          <use xlink:href="/img/sprite.svg#user"></use>
                        </svg>
                        <p>Закажите персональный подбор парковочного места</p>
                      </div>
                      <a class="b-btn b-btn_lg b-btn_brand b-personal-selection__btn im-popup-link" data-href="{{ route('index.popup', 'selection') }}" data-form_name="Форма персональный подбор">Персональный подбор</a>
                    </div>
                  </div>
                </section>
                <div class="b-placeholder-circle" data-placeholder-circle="true" data-placeholder-api="true"></div>
                <div class="b-parking-scheme-wrap" data-parking-viewer="data-parking-viewer">
                  <div class="b-parking-controls" data-parking-controls="data-parking-controls">
                    <button class="b-parking-controls__btn" type="button" data-action="zoom-in" title="Увеличить">
                      <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path
                          d="M13.734 9.534H10.986V6.78C10.991 6.68666 10.977 6.59328 10.9448 6.50555C10.9125 6.41782 10.8627 6.33757 10.7984 6.26972C10.7341 6.20187 10.6567 6.14783 10.5708 6.1109C10.485 6.07397 10.3925 6.05492 10.299 6.05492C10.2055 6.05492 10.113 6.07397 10.0272 6.1109C9.9413 6.14783 9.86386 6.20187 9.79957 6.26972C9.73528 6.33757 9.6855 6.41782 9.65325 6.50555C9.621 6.59328 9.60696 6.68666 9.612 6.78V9.533H6.865C6.485 9.533 6.178 9.658 6.178 10.038C6.178 10.418 6.485 10.91 6.865 10.91H9.613V13.662C9.613 13.8442 9.68538 14.0189 9.81422 14.1478C9.94306 14.2766 10.1178 14.349 10.3 14.349C10.4822 14.349 10.6569 14.2766 10.7858 14.1478C10.9146 14.0189 10.987 13.8442 10.987 13.662V10.91H13.735C13.9176 10.91 14.0927 10.8375 14.2218 10.7083C14.351 10.5792 14.4235 10.4041 14.4235 10.2215C14.4235 10.0389 14.351 9.86378 14.2218 9.73466C14.0927 9.60554 13.9176 9.533 13.735 9.533L13.734 9.534ZM22.791 21.804L17.111 16.214C18.598 14.598 19.511 12.461 19.511 10.109C19.512 5.078 15.369 1 10.257 1C5.144 1 1 5.078 1 10.109C1 15.139 5.144 19.218 10.256 19.218C12.3729 19.2218 14.4279 18.504 16.082 17.183L21.784 22.795C21.8674 22.876 21.9691 22.9356 22.0806 22.9687C22.192 23.0019 22.3098 23.0075 22.4239 22.9852C22.538 22.9629 22.645 22.9133 22.7357 22.8407C22.8265 22.768 22.8983 22.6744 22.945 22.568C22.9993 22.4398 23.0136 22.2982 22.9861 22.1617C22.9586 22.0252 22.8906 21.9002 22.791 21.803V21.804ZM10.256 17.816C5.931 17.816 2.424 14.366 2.424 10.109C2.424 5.852 5.931 2.4 10.256 2.4C14.581 2.4 18.088 5.851 18.088 10.108C18.088 14.364 14.581 17.816 10.256 17.816Z"
                          fill="#86807D" />
                      </svg>
                    </button>
                    <button class="b-parking-controls__btn" type="button" data-action="zoom-out" title="Уменьшить">
                      <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path
                          d="M22.791 21.804L17.111 16.214C18.598 14.598 19.511 12.461 19.511 10.109C19.512 5.078 15.369 1 10.257 1C5.144 1 1 5.078 1 10.109C1 15.139 5.144 19.218 10.256 19.218C12.3729 19.2218 14.4279 18.504 16.082 17.183L21.784 22.795C21.8674 22.876 21.9691 22.9356 22.0806 22.9687C22.192 23.0019 22.3098 23.0075 22.4239 22.9852C22.538 22.9629 22.645 22.9133 22.7357 22.8407C22.8265 22.768 22.8983 22.6744 22.945 22.568C22.9993 22.4398 23.0136 22.2982 22.9861 22.1617C22.9586 22.0252 22.8906 21.9002 22.791 21.803V21.804ZM10.256 17.816C5.931 17.816 2.424 14.366 2.424 10.109C2.424 5.852 5.931 2.4 10.256 2.4C14.581 2.4 18.088 5.851 18.088 10.108C18.088 14.364 14.581 17.816 10.256 17.816Z"
                          fill="#86807D" />
                        <path
                          d="M13.735 10.91C13.9176 10.91 14.0927 10.8375 14.2218 10.7083C14.351 10.5792 14.4235 10.4041 14.4235 10.2215C14.4235 10.0389 14.351 9.86378 14.2218 9.73466C14.0927 9.60554 13.9176 9.533 13.735 9.533L13.734 9.534L6.865 9.533C6.6824 9.533 6.50728 9.60554 6.37816 9.73466C6.24904 9.86378 6.1765 10.0389 6.1765 10.2215C6.1765 10.4041 6.24904 10.5792 6.37816 10.7083C6.50728 10.8375 6.6824 10.91 6.865 10.91H13.735Z"
                          fill="#86807D" />
                      </svg>
                    </button>
                    <button
                      class="b-parking-controls__btn"
                      type="button"
                      data-action="fullscreen"
                      title="На весь экран">
                      <svg
                        class="b-parking-controls__icon-fullscreen"
                        width="24"
                        height="24"
                        viewBox="0 0 24 24"
                        fill="none"
                        xmlns="http://www.w3.org/2000/svg">
                        <path
                          d="M7.5 21H3V16.5M16.5 21H21V16.5M21 7.5V3H16.5M7.5 3H3V7.5"
                          stroke="#86807D"
                          stroke-width="1.5" />
                      </svg>
                      <svg
                        xmlns="http://www.w3.org/2000/svg"
                        width="24"
                        height="24"
                        fill="none"
                        viewBox="0 0 18 18"
                        class="b-parking-controls__icon-fullscreen-exit">
                        <path
                          stroke="currentColor"
                          stroke-linecap="round"
                          stroke-width="1.6"
                          d="M5.8.8v5h-5M11.8.8v5h5M5.8 16.8v-5h-5M11.8 16.8v-5h5"></path>
                      </svg>
                    </button>
                  </div>
                  @if(optional(optional($initialParkingFloor)->image)->getUrl('index'))
                  <div class="b-parking-scheme" data-parking-fullscreen="data-parking-fullscreen">
                    <div class="b-parking-scheme__wrapper" data-parking-wrapper="data-parking-wrapper">
                      <img
                        class="b-parking-scheme__img"
                        src="{{ $initialParkingFloor->image->getUrl('index')}}"
                        alt=""
                        role="presentation" 
                        data-get-img-size="parking"/>
                      <svg
                        class="b-s-presintation__svg-parking"
                        width="3000"
                        height="2075"
                        viewBox="0 0 3000 2075"
                        fill="none"
                        xmlns="http://www.w3.org/2000/svg"
                        data-svg-resize="parking">
                        @if($initialParkingFloor)
                        @foreach($initialParkingApartments as $apartment)
                          @php($parkingPlaceLabel = str_starts_with((string) $apartment->slug, 'veloboks-') || str_starts_with((string) $apartment->title, 'Велобокс') ? 'Веломесто' : 'Машиноместо')
                          @if($apartment->svg_content)
                          <a
                            class="b-s-presintation__point"
                            data-point-parking-filter="true"
                            data-parking-id="{{  $apartment->id }}"
                            data-parking-name="{{  explode(" ", $houseType->title)[1] }}"
                            data-parking-type="{{ $parkingPlaceLabel }}"
                            data-parking-level="{{ $apartment->floor->floor_number }}"
                            data-price="{{ $apartment->status != 5 && $apartment->showPrice ? ($apartment->priceUsd ? "$ ".number_format($apartment->priceUsd, 0,'.', ',')."/byn ".number_format($apartment->priceByn, 0,'.', ',') : '') : '' }}"
                            data-currency="$"
                            data-square="{{ $apartment->square_value }}"
                            data-charge-station="{{ $apartment->charged_station ? 'true' : 'false' }}"
                            data-status="{{ $apartment->statusData() ? $apartment->statusData()->title : '' }}"
                            data-section="A">
                            {!!  $apartment->svg_content !!}
                          </a>
                          @endif
                        @endforeach
                        @endif
                      </svg>
                    </div>
                  </div>
                  @endif
                </div>
                <div class="b-personal-selection b-parking-personal-selection-mob">
                  <div class="l-container">
                    <div class="b-personal-selection__left">
                      <svg class="icon icon-user">
                        <use xlink:href="/img/sprite.svg#user"></use>
                      </svg>
                      <p>Закажите персональный подбор парковочного места</p>
                    </div>
                    <a class="b-btn b-btn_lg b-btn_brand b-personal-selection__btn im-popup-link" data-href="{{ route('index.popup', 'selection') }}" data-form_name="Форма персональный подбор">Персональный подбор</a>
                  </div>
                </div>
              </div>
            </div>
            <div class="b-tab-content b-parking-tab" data-tab-content="list">
              <div class="b-parking-list">
                <section class="b-s-property-listings">
                  <div class="b-s-property-listings__sort-wrap">
                    <div class="b-s-property-listings__sort-left">
                      <!--<div class="b-dropdown b-dropdown_sort" data-dropdown="true">
                        <input type="hidden" value="0" />
                        <div class="b-dropdown__input" data-dropdown-input="true">
                          <span class="b-dropdown__input-text" data-dropdown-input-text="true">Сортировать</span>
                        </div>
                        <div class="b-dropdown__container">
                          <a class="b-dropdown__link" data-dropdown-link="true" data-value="0">Сортировать</a
                          ><a class="b-dropdown__link" data-dropdown-link="true" data-value="1">Сортировать</a>
                        </div>
                      </div> -->
                      <div class="b-parking-filter-options">
                        <label class="b-checkbox-electro" for="parking-list-electro">
                          <span class="b-checkbox-electro__wrap">
                            <img class="b-checkbox-electro__icon" src="/assets/index2024/img/electro.svg" alt="" role="presentation" />
                            <span class="b-checkbox-electro__text">С зарядной станцией</span>
                          </span>
                          <input class="b-checkbox-electro__input" type="checkbox" id="parking-list-electro" data-api-filter="charge_station" />
                          <span class="b-checkbox-electro__label"></span>
                        </label>
                        <div class="b-checkbox b-checkbox_second">
                          <input class="b-checkbox__input" type="checkbox" id="parking-list-sort" data-api-filter="hide_booked" />
                          <label class="b-checkbox__label" for="parking-list-sort">Не показывать забронированные </label>
                        </div>
                      </div>
                    </div>
                    <div class="b-personal-selection">
                      <div class="b-personal-selection__left">
                        <svg class="icon icon-user">
                          <use xlink:href="/img/sprite.svg#user"></use>
                        </svg>
                        <p>Закажите персональный подбор парковочного места</p>
                      </div>
                      <a class="b-btn b-btn_lg b-btn_brand b-personal-selection__btn im-popup-link" data-href="{{ route('index.popup', 'selection') }}" data-form_name="Форма персональный подбор">Персональный подбор</a>
                    </div>
                  </div>
                </section>
                <div class="b-parking-list-inner" data-list-container="true">     
                  @if($initialParkingFloor)
                  @foreach($initialParkingApartments as $apartment)
                  @php($parkingPlaceLabel = str_starts_with((string) $apartment->slug, 'veloboks-') || str_starts_with((string) $apartment->title, 'Велобокс') ? 'Веломесто' : 'Машиноместо')
                  <div class="b-cardlist" data-apartment-id="{{ $apartment->id }}">
                    <div class="b-cardlist__params">
                      <div class="b-cardlist__top">
                        <div class="b-cardlist__name-wrap">
                          @if($apartment->charged_station)
                          <img class="b-cardlist__icon" src="/assets/index2024/img/electro.svg" alt="" role="presentation" />
                          @endif
                          <div class="b-cardlist__name">{{ $parkingPlaceLabel }} {{ $apartment->id }}, {{ $apartment->square_value }} м²</div>
                          @if($apartment->charged_station)
                          <img class="b-cardlist__icon-mobile" src="/assets/index2024/img/electro.svg" alt="" role="presentation" />
                          @endif
                        </div>
                        <div class="b-cardlist__price-wrap">
                          <span
                            ><svg
                              width="22"
                              height="24"
                              viewBox="0 0 22 24"
                              fill="none"
                              xmlns="http://www.w3.org/2000/svg">
                              <g clip-path="url(#clip0_7915_126)">
                                <path
                                  fill-rule="evenodd"
                                  clip-rule="evenodd"
                                  d="M16.9436 2.90794H6.96386V9.33755H12.1959C16.1859 9.33791 19.4396 12.3997 19.4396 16.1995V16.3935H19.4318C19.3229 20.1024 16.1153 23.0613 12.1959 23.0614L4.08278 23.0645V17.6447H0.908203V14.7321H4.08278V3.05176e-05H16.9436V2.90794ZM6.96545 14.7305H12.6345V17.6432H6.96545V20.1551H12.1975C14.6233 20.1531 16.5584 18.3663 16.5586 16.1995C16.5586 14.0324 14.6224 12.2443 12.1975 12.2439C11.3044 12.2439 10.3986 12.2432 9.49152 12.2423C8.64919 12.2415 7.80407 12.2408 6.96545 12.2407V14.7305Z"
                                  fill="#504D4F" />
                              </g>
                              <defs>
                                <clipPath id="clip0_7915_126">
                                  <rect width="21.6667" height="23.0645" fill="white" />
                                </clipPath>
                              </defs></svg></span
                          ><span>$</span><span>&#x20bd;</span><span>{{ $apartment->status != 5 && $apartment->showPrice ? ($apartment->priceUsd ? "$ ".number_format($apartment->priceUsd, 0,'.', ',')."/byn ".number_format($apartment->priceByn, 0,'.', ',') : '') : '' }}</span>
                        </div>
                        <div class="b-cardlist__mob-wrap">
                          <div class="b-cardlist__price-wrap-mob">
                            <i class="currency-icon nbrb-icon">BYN</i><i class="currency-icon usd-icon">$</i
                            ><i class="currency-icon rub-icon">&#x20bd;</i><span>15 260</span>
                          </div>
                          <span class="b-cardlist__status">{{ $apartment->statusData() ? $apartment->statusData()->title : '' }}</span>
                        </div>
                      </div>
                      <div class="b-cardlist__bottom">
                        <div class="b-cardlist__info">
                          <a class="b-info-link" href="#"
                            ><img
                              class="b-info-link__img"
                              src="https://placehold.co/80x80"
                              alt=""
                              role="presentation" /><span>{{ $houseType->title }}</span></a
                          ><a class="b-info-link b-info-link_center" href="#"
                            ><span>Квартал «Земляничная поляна»</span></a
                          ><a class="b-info-link b-info-link_center" href="#"><span>{{ $apartment->floor->floor_number }} этаж</span></a>
                          @if($apartment->charged_station)
                          <a class="b-info-link b-info-link_center b-info-link_green" href="#"
                            ><img src="/assets/index2024/img/electro-w.svg" /><span>Зарядная станция</span></a>
                          @endif
                        </div>
                        <span class="b-cardlist__status b-status-desk-hidden">В ПРОДАЖЕ</span>
                      </div>
                    </div>
                    <div class="b-cardlist__btns-wrap">
                      <a class="b-btn b-btn_lg b-btn_full b-btn_beige im-popup-link" data-href="{{ route('index.popup', 'selection') }}" data-form_name="Форма персональный подбор">Консультация</a>
                      <button class="b-btn b-btn_lg b-btn_full b-btn_transparent" data-show-on-scheme="{{ $apartment->id }}">
                        <span>Схема</span
                        ><svg
                          class="b-switch-btn__icon"
                          width="20"
                          height="20"
                          viewBox="0 0 20 20"
                          fill="none"
                          xmlns="http://www.w3.org/2000/svg">
                          <g clip-path="url(#clip0_6338_28601)">
                            <path
                              d="M19.3738 8.74937C19.0288 8.74937 18.7488 9.02935 18.7488 9.37433V16.4514L13.7491 18.4513V11.8742C13.7491 11.5292 13.4692 11.2492 13.1242 11.2492C12.7792 11.2492 12.4992 11.5292 12.4992 11.8742V18.45L7.49953 16.4501V6.54825L10.3956 7.70693C10.7118 7.83442 11.0793 7.67943 11.208 7.3582C11.3368 7.03822 11.1806 6.6745 10.8593 6.54575L7.1183 5.04835H7.11705L7.10706 5.0446C6.9583 4.9846 6.79209 4.9846 6.64333 5.0446L6.63208 5.04835H6.63084L0.392475 7.54444C0.276639 7.59089 0.177357 7.67095 0.107411 7.77431C0.0374642 7.87767 5.54163e-05 7.9996 0 8.1244V19.3737C0 19.5812 0.103744 19.7749 0.274983 19.8912C0.378182 19.9614 0.500148 19.9988 0.624961 19.9987C0.703706 19.9987 0.782451 19.9837 0.857446 19.9537L6.87457 17.5476L12.8804 19.9499H12.8817L12.8929 19.9549C13.0417 20.0149 13.2079 20.0149 13.3567 19.9549L13.3679 19.9499H13.3692L19.6075 17.4551C19.8425 17.3588 19.9987 17.1301 19.9987 16.8739V9.37433C19.9987 9.02935 19.7188 8.74937 19.3738 8.74937ZM6.24961 16.4501L1.24992 18.45V8.54688L6.24961 6.547V16.4501ZM15.624 2.49976C14.5903 2.49976 13.7491 3.34095 13.7491 4.37464C13.7491 5.40832 14.5903 6.24952 15.624 6.24952C16.6577 6.24952 17.4989 5.40832 17.4989 4.37464C17.4989 3.34095 16.6577 2.49976 15.624 2.49976ZM15.624 4.9996C15.279 4.9996 14.9991 4.71962 14.9991 4.37464C14.9991 4.02966 15.279 3.74968 15.624 3.74968C15.969 3.74968 16.249 4.02966 16.249 4.37464C16.249 4.71962 15.969 4.9996 15.624 4.9996Z"
                              fill="#504D4F"></path>
                            <path
                              d="M15.6247 0C13.2124 0 11.25 1.96238 11.25 4.37473C11.25 6.61959 14.7598 10.5956 15.1598 11.0418C15.2785 11.1731 15.4472 11.2493 15.6247 11.2493C15.8022 11.2493 15.971 11.1731 16.0897 11.0418C16.4897 10.5956 19.9995 6.61959 19.9995 4.37473C19.9995 1.96238 18.0371 0 15.6247 0ZM15.6247 9.67064C14.2598 8.052 12.4999 5.56715 12.4999 4.37473C12.4999 2.65233 13.9023 1.24992 15.6247 1.24992C17.3471 1.24992 18.7495 2.65233 18.7495 4.37473C18.7495 5.5659 16.9896 8.052 15.6247 9.67064Z"
                              fill="#504D4F"></path>
                          </g>
                          <defs>
                            <clipPath id="clip0_6338_28601">
                              <rect width="20" height="20" fill="white"></rect>
                            </clipPath>
                          </defs>
                        </svg>
                      </button>
                    </div>
                  </div>
                  @endforeach
                  @endif
                </div>
              </div>
            </div>
          </div>
        </div>
      </section>

      <?php
        $parkingContentTabs = collect(optional($houseType->custom_attributes)->tabs ?? [])
            ->filter(static function ($tab) {
                return !empty($tab['title']) && !empty($tab['content']);
            })
            ->values();
      ?>

      <section class="b-object-info">
        <div class="l-container-fix-r">
          <div class="b-object-info__wrap-lg">
            <p class="b-object-info__text">
              {{ $houseType->custom_attributes['content_first'] ?? '' }}
            </p>
          </div>
          <div class="b-object-info__wrap">
            <span class="b-label-title b-label-title_beige">
              <img class="b-label-title__icon" src="../img/flower.svg" alt="" role="presentation"/>
              <span>{{ $houseType->title }}</span>
            </span>
            <div class="b-object-info__base">
              <?php if ($parkingContentTabs->isNotEmpty()): ?>
                <div class="b-side-categories-grid content_tabs" data-tabs="true">
                  <div class="b-side-categories-grid__side">
                    <div class="b-category-links-cl">
                      <?php foreach ($parkingContentTabs as $tabIndex => $tab): ?>
                        <div class="b-category-links-cl__wrap-gr">
                          <a class="b-link-icon<?= $tabIndex === 0 ? ' js-act' : '' ?>" data-tab-link="<?= $tabIndex ?>">
                            <svg class="b-link-icon__icon-ws" width="13" height="24" viewBox="0 0 13 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                              <path d="M6.5 12.8241C6.48699 12.8828 6.48072 12.9507 6.47469 13.0079L6.46993 13.0486C6.36519 13.8266 6.18206 14.5849 5.87483 15.3105C5.58728 15.9871 5.20484 16.608 4.68496 17.1343C4.17525 17.6507 3.57032 18.0331 2.91016 18.3274C2.25635 18.6183 1.57017 18.8046 0.863993 18.9124C0.720536 18.9341 0.577397 18.9489 0.43394 18.9627L0.37205 18.9686C0.277787 18.9777 0.183524 18.9867 0.0892618 18.9974C0.0591104 19.0003 0.037211 18.9963 0.0226114 18.9852C0.00388581 18.9712 -0.00277923 18.9459 0.00102936 18.9091C0.00638361 18.8618 0.0108002 18.8144 0.0152097 18.7671L0.0153116 18.766L0.0238809 18.6749C0.0359415 18.5437 0.048002 18.4127 0.0664102 18.2816C0.161308 17.5789 0.340946 16.899 0.612309 16.242C0.883671 15.5851 1.24327 14.9804 1.73013 14.4574C2.16495 13.9933 2.67498 13.6304 3.23706 13.3428C4.11621 12.895 5.05122 12.6466 6.02845 12.5322C6.05796 12.5291 6.08748 12.5253 6.11731 12.5214L6.1573 12.5162L6.21792 12.5093C6.16936 12.4943 6.11954 12.4858 6.06971 12.4793C6.03289 12.4746 5.99607 12.471 5.95989 12.4669C5.28006 12.3818 4.61641 12.2316 3.97561 11.9896C3.22723 11.7053 2.53755 11.3195 1.9523 10.7672C1.49146 10.3325 1.12234 9.82256 0.841142 9.25388C0.749418 9.0676 0.661186 8.88124 0.582792 8.69171C0.367289 8.16548 0.21685 7.61957 0.121952 7.06066C0.0813272 6.81535 0.0546671 6.56616 0.0280069 6.31609L0.00420319 6.09641C-0.00563568 6.00486 0.0076944 5.9951 0.0991006 6.00161C0.31143 6.0212 0.524076 6.03755 0.736405 6.06706C1.63523 6.19447 2.50169 6.44295 3.31228 6.86454C3.78296 7.10969 4.22095 7.41362 4.6034 7.783C5.07408 8.23736 5.43684 8.77335 5.72122 9.35844C6.04495 10.0219 6.26045 10.7214 6.38487 11.447C6.42168 11.6601 6.44993 11.8731 6.47818 12.0862L6.49913 12.2413L6.52198 12.0878C6.55022 11.8748 6.57847 11.6618 6.61529 11.4487C6.7397 10.7231 6.9552 10.0236 7.27893 9.36011C7.56331 8.77501 7.92608 8.23902 8.39676 7.78467C8.7792 7.41529 9.21719 7.11135 9.68787 6.86621C10.4985 6.44462 11.3649 6.19614 12.2637 6.06873C12.4761 6.03921 12.6887 6.02287 12.9011 6.00328C12.9452 6.0001 12.9709 6.00074 12.9848 6.01248C12.9998 6.02517 13.001 6.05064 12.996 6.09808L12.9721 6.31776C12.9455 6.56783 12.9188 6.81702 12.8782 7.06232C12.7833 7.62124 12.6329 8.16715 12.4174 8.69338C12.339 8.88291 12.2507 9.06927 12.159 9.25555C11.8778 9.82422 11.5087 10.3342 11.0479 10.7689C10.4626 11.3212 9.77293 11.7069 9.02454 11.9913C8.38374 12.2332 7.7201 12.3835 7.04026 12.4685C6.9552 12.4783 6.86697 12.4848 6.78223 12.511C6.81524 12.5143 6.84729 12.5184 6.87903 12.5226L6.88284 12.5231C6.91267 12.5269 6.94219 12.5307 6.97171 12.5338C7.94893 12.6482 8.88394 12.8966 9.76309 13.3445C10.3252 13.6321 10.8352 13.995 11.27 14.4591C11.7569 14.982 12.1165 15.5867 12.3878 16.2436C12.6592 16.9007 12.8388 17.5805 12.9337 18.2833C12.9442 18.3584 12.9528 18.4335 12.9604 18.5085C12.9661 18.5645 12.9712 18.6205 12.9763 18.6765C12.9836 18.7546 12.9906 18.8327 12.9991 18.9108C13.0023 18.9421 12.9979 18.9651 12.9848 18.9799C12.9709 18.9961 12.9468 19.0025 12.9109 18.9991C12.8166 18.9884 12.7224 18.9794 12.6281 18.9703L12.5662 18.9644C12.4228 18.9506 12.2796 18.9358 12.1362 18.9141C11.43 18.8062 10.7438 18.62 10.09 18.329C9.42984 18.0348 8.82491 17.6524 8.31519 17.136C7.79532 16.6097 7.41287 15.9887 7.12532 15.3122C6.81809 14.5866 6.63496 13.8283 6.53023 13.0503L6.52547 13.0096C6.51944 12.9524 6.51301 12.8845 6.5 12.8241Z" fill="white" />
                            </svg>
                            <span><?= e($tab['title']) ?></span>
                          </a>
                        </div>
                      <?php endforeach; ?>
                    </div>
                  </div>
                  <div class="b-side-categories-grid__content">
                    <?php foreach ($parkingContentTabs as $tabIndex => $tab): ?>
                      <div class="b-side-categories-grid__content-inner<?= $tabIndex === 0 ? ' js-act' : '' ?>" data-tab-content="<?= $tabIndex ?>">
                        <?= $tab['content'] ?>
                      </div>
                    <?php endforeach; ?>
                  </div>
                </div>
              <?php else: ?>
                {!! $houseType->custom_attributes['content'] ?? '' !!}
              <?php endif; ?>
            </div>
          </div>
        </div>
      </section>

      @if($houseType->sliderTopImages->isNotEmpty())
      <section class="b-s-presintation mb-none"> 
        <div class="b-s-presintation__slider-wrap"> 
          <div class="b-quantity b-s-presintation__quantity" data-quantity-presintation="true"> <span class="b-quantity__current" data-current="true"> </span><span class="b-quantity__total" data-total="true"> </span>
          </div>
          <div class="b-nav-slider" data-presintation-nav="true"> 
            <button class="b-btn b-btn_beige b-btn_lg b-s-presintation__nav-btn"><img class="b-btn__icon" src="../img/arr-l-dust.svg" alt="" role="presentation"/>
            </button>
            <button class="b-btn b-btn_beige b-btn_lg b-s-presintation__nav-btn"><img class="b-btn__icon" src="../img/arr-r-dust.svg" alt="" role="presentation"/>
            </button>
          </div>
          <div class="b-s-presintation__slider" data-presintation-slider="true" data-timeout="7000"> 
            @foreach($houseType->sliderTopImages as $index => $image)
            <div> 
              <div class="b-s-presintation__img-wrap">
                <img class="b-s-presintation__img b-s-presintation__img_center" src="{{ $image->getUrl('index')}}" alt="" role="presentation"/>
                <a class="b-s-presintation__mob-loupe im-popup-link" data-id="parking_gallery" data-to-slide="0">
                  <span class="b-btn b-btn_round-lg b-btn_transparent-beige">
                    <img src="../img/loupe.svg">
                  </span>
                </a>
              </div>
            </div>
            @endforeach
          </div>
        </div>
      </section>
      @endif

      @include('index2024.partials.callback')
      @include('index2024.partials.construction_progress')

      {{--<section class="b-s-callback">
        <div class="l-container-fix">
          <div class="b-s-callback__title-wrap"><img class="b-s-callback__title-icon" src="../img/flower-big.svg" alt="" role="presentation"/><span class="b-title-3 text-dark-green b-s-callback__title"><span class="text-l-green">С удовольствием</span><br> расскажем больше</span>
          </div>
          <form class="b-form b-s-callback__form">
            <p class="b-form__top-caption">Заполните форму и выберите предпочтительный способ связи
            </p>
            <div class="b-form__grid">
              <div class="b-form__grid-col"><input class="b-input" type="text" placeholder="Ваше имя"/>
              </div>
              <div class="b-form__grid-col">
                <div class="b-tel" data-js-tel="true">
                  <div class="b-tel-dropdown" data-tel-dropdown="true" aria-expanded="false"><span class="b-tel-dropdown__value" data-tel-dropdown-value="+375">+375</span>
                    <div class="b-tel-dropdown__container" data-tel-dropdown-container="true" aria-expanded="false"><span class="b-tel-dropdown__item active" data-input-mask="(99) 999-99-99" data-placeholder="_________" data-max-string="9">+375</span><span class="b-tel-dropdown__item" data-input-mask="(999) 999-99-99" data-placeholder="__________" data-max-string="10">+7</span>
                    </div>
                  </div><input class="b-input b-input_tel" type="text" placeholder="Телефон" data-mask="(99) 999-99-99" data-input-tel="true" inputmode="text" name="phone" required>
                </div>
              </div>
            </div>
            <div class="b-form__btm">
              <button class="b-btn b-btn_lg b-btn_lg-pad b-btn_brand" type="submit">Отправить заявку
              </button>
              <p class="b-form__caption">Нажимая на кнопку, вы принимаете<br> <a href='#'>условия обработки персональных данных</a>	
              </p>
            </div>
          </form>
        </div>
      </section>
      <section class="b-s-tour-more">
        <div class="l-container-fix b-s-tour-more__container"><span class="b-label-title b-label-title_blur"><img class="b-label-title__icon" src="../img/flower.svg" alt="" role="presentation"/><span>3D-ТУР</span></span><span class="b-title-big-2 b-s-tour-more__title">Ход строительства</span><a class="b-btn b-btn_lg b-btn_lg-pad b-btn_beige" href="#"><span>Смотреть</span><img class="b-btn__icon" src="../img/arr-r-dust.svg" alt="" role="presentation"/></a>
        </div>
      </section>--}}

      
      <div class="class="im-popups"">
        <div class="im-popup im-popup_full" id="parking_item" data-close-popup="true" data-static="true">
          <div class="im-popup-inside">
            <div class="b-popup b-popup_no-pads"><a class="b-popup__close">&#10008;</a>
              <section class="b-s-presintation mb-none" data-presintation-popup="true" data-apart-static-tooltip="true">
                <div class="b-s-presintation__apartments-wrap">
                  <div class="b-s-presintation__img-wrap b-s-presintation__img-wrap_h-scroll">
                    <img class="b-s-presintation__img b-s-presintation__img_max-height-none" src="{{ optional($houseType->svgImage)->getUrl('index') }}" alt="" role="presentation"/>
                      @if(!$parkingFloors->isEmpty())
                          <svg class="b-s-presintation__svg-house" width="1520" height="780" viewBox="0 0 1520 780" fill="none" xmlns="http://www.w3.org/2000/svg">
                              @foreach($parkingFloors as $floor)
                                  @php($parkingFloorStats = $parkingFloorStatsByFloor->get((int) $floor->floor_number, ['available' => 0, 'total' => 0, 'price' => 0]))
                                  <a class="b-s-presintation__point" 
                                      data-point-parking="true"
                                      data-parking-name="{{ explode(" ", $houseType->title)[1] }}"
                                      data-parking-level="{{ $floor->floor_number }}"
                                      data-available-spaces="{{ $parkingFloorStats['available'] }}"
                                      data-total-spaces="{{ $parkingFloorStats['total'] }}"
                                      data-price="{{ $parkingFloorStats['price'] }}"
                                      data-currency="$"
                                      data-section="A">
                                      {!! $floor->svg_content !!}
                                  </a>
                              @endforeach
                          </svg>
                      @endif
                  </div>
                  <div class="b-animated-arrows b-s-presintation__arrows"><span class="b-btn b-btn_round-md b-btn_transparent-beige"><img src="../img/arr-l-dust.svg"></span><span class="b-animated-arrows__sep"></span><span class="b-btn b-btn_round-md b-btn_transparent-beige"><img src="../img/arr-r-dust.svg"></span>
                  </div>
                </div>
              </section>
            </div>
          </div>
        </div>

        {{-- Мобильный фильтр параметров временно отключён.
        <div class="im-popup im-popup_full" id="parking_filter" data-close-popup="true" data-static="true" data-js-api="parking">
          <div class="im-popup-inside">
            <div class="b-popup b-popup_no-pads">
              <a class="b-popup__close">&#10008;</a>
              <form class="b-property-filter" data-js-api="parking" data-filter-form="mobile">
                <div class="b-popup-title-wrap"><span class="b-popup-title">Параметры</span></div>
                <div class="b-property-filter__visible-wrap">
                  <div class="b-property-filter__col">
                    <label class="b-label">Этаж </label>
                    <div class="b-row-checkboxes gap-4" data-floor-group="true">
                      @foreach($parkingFloors as $floor)
                      <div class="b-checkbox-custom">
                        <input class="b-checkbox-custom__input" type="radio" name="mob-room" id="mob-room_{{ $loop->iteration }}" data-api-floor="{{ $floor->floor_number }}" @if($loop->first) checked @endif>
                        <label class="b-checkbox-custom__label b-checkbox-custom__label_md b-checkbox-custom__label_number" for="mob-room_{{ $loop->iteration }}">{{ $floor->floor_number }}</label>
                      </div>
                      @endforeach
                    </div>
                  </div>
                  <div class="b-property-filter__col">
                    <label class="b-label">Площадь, м² </label>
                    <div
                      class="b-range b-range_property"
                      data-range-type="square"
                      data-min="{{ $initialParkingSquareMin }}"
                      data-max="{{ $initialParkingSquareMax }}"
                      data-min-start="{{ $initialParkingSquareMin }}"
                      data-max-start="{{ $initialParkingSquareMax }}"
                      data-range="true">
                      <div data-range-slide="true"></div>
                      <div class="b-range__content">
                        <div class="b-range__wrap">
                          <span class="b-range__prefix">от</span>
                          <span class="b-range__text-value" data-range="text_value_1">{{ $initialParkingSquareMin }}</span>
                          <input class="b-input" data-range="input_1" name="from" data-default="0" readonly="readonly" type="text">
                        </div>
                        <div class="b-range__wrap">
                          <span class="b-range__prefix">до</span>
                          <span class="b-range__text-value" data-range="text_value_2">{{ $initialParkingSquareMax }}</span>
                          <input class="b-input" data-range="input_2" name="to" data-default="1000" readonly="readonly" type="text">
                        </div>
                      </div>
                    </div>
                  </div>
                  <div class="b-property-filter__col">
                    <label class="b-label">Цена</label>
                    <div class="b-property-filter__cost-wrap">
                      <div
                        class="b-range b-range_property"
                        data-range-type="price"
                        data-min="{{ $initialParkingPriceBynMin }}"
                        data-max="{{ $initialParkingPriceBynMax }}"
                        data-min-start="{{ $initialParkingPriceBynMin }}"
                        data-max-start="{{ $initialParkingPriceBynMax }}"
                        data-range="true">
                        <div data-range-slide="true"></div>
                        <div class="b-range__content">
                          <div class="b-range__wrap">
                            <span class="b-range__prefix">от</span>
                            <span class="b-range__text-value" data-range="text_value_1">{{ $initialParkingPriceBynMin }}</span>
                            <input class="b-input" data-range="input_1" name="from" data-default="0" readonly="readonly" type="text">
                          </div>
                          <div class="b-range__wrap">
                            <span class="b-range__prefix">до</span>
                            <span class="b-range__text-value" data-range="text_value_2">{{ $initialParkingPriceBynMax }}</span>
                            <input class="b-input" data-range="input_2" name="to" data-default="1000" readonly="readonly" type="text">
                          </div>
                        </div>
                      </div>
                      <div class="b-dropdown" data-dropdown="true" data-currency-dropdown="true">
                        <input type="hidden" value="byn" data-reset_value="byn" name="currency" />
                        <div class="b-dropdown__input" data-dropdown-input="true">
                          <span class="b-dropdown__input-text" data-dropdown-input-text="true">
                            <svg class="dropdown-icon__currency-byn" width="10" height="12" viewBox="0 0 10 12" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <g>
                                    <path d="M9.99989 8.46962C9.99989 6.5207 8.26007 4.94086 6.11379 4.94086H3.12296V1.33333H8.62439V0H1.7483V7.7957H-0.0012207V9.13172H1.7483V12H3.12186L6.11406 11.9981C8.25896 11.9981 9.99878 10.4183 9.99878 8.46962H9.99989ZM3.1238 7.79489V6.27231C4.11889 6.27231 5.12979 6.27419 6.11462 6.27419C7.50093 6.27419 8.6255 7.25726 8.6255 8.46962C8.6255 9.68199 7.50148 10.6651 6.11462 10.6659H3.1238V9.13091H6.24854V7.79489H3.1238Z" fill="#86807D" />
                                </g>
                                <defs>
                                    <clipPath>
                                        <rect width="10" height="12" fill="white" />
                                    </clipPath>
                                </defs>
                            </svg>
                          </span>
                        </div>
                        <div class="b-dropdown__container">
                          <a class="b-dropdown__link"
                          data-dropdown-link="true"
                          data-value="byn"
                          data-min=""
                          data-max=""
                          data-min-start=""
                          data-max-start="">
                              <svg class="dropdown-icon__currency-byn" width="10" height="12" viewBox="0 0 10 12" fill="none" xmlns="http://www.w3.org/2000/svg">
                                  <g clip-path="url(#clip0_4017_15819)">
                                      <path d="M9.99989 8.46962C9.99989 6.5207 8.26007 4.94086 6.11379 4.94086H3.12296V1.33333H8.62439V0H1.7483V7.7957H-0.0012207V9.13172H1.7483V12H3.12186L6.11406 11.9981C8.25896 11.9981 9.99878 10.4183 9.99878 8.46962H9.99989ZM3.1238 7.79489V6.27231C4.11889 6.27231 5.12979 6.27419 6.11462 6.27419C7.50093 6.27419 8.6255 7.25726 8.6255 8.46962C8.6255 9.68199 7.50148 10.6651 6.11462 10.6659H3.1238V9.13091H6.24854V7.79489H3.1238Z" fill="#86807D" />
                                  </g>
                                  <defs>
                                      <clipPath id="clip0_4017_15819">
                                          <rect width="10" height="12" fill="white" />
                                      </clipPath>
                                  </defs>
                              </svg>
                          </a>
                          <a class="b-dropdown__link"
                          data-dropdown-link="true"
                          data-value="usd"
                          data-min=""
                          data-max=""
                          data-min-start=""
                          data-max-start="">
                            $
                          </a>
                          <a class="b-dropdown__link"
                          data-dropdown-link="true"
                          data-value="rub"
                          data-min=""
                          data-max=""
                          data-min-start=""
                          data-max-start="">
                              <svg class="dropdown-icon__currency-byn" width="11" height="14" viewBox="0 0 11 14" fill="none" xmlns="http://www.w3.org/2000/svg">
                                  <path fill-rule="evenodd" clip-rule="evenodd" d="M6.36992 0C7.53772 1.86094e-06 8.65785 0.463353 9.48381 1.28897C10.3097 2.1149 10.7746 3.23584 10.7747 4.40381C10.7746 5.57175 10.3096 6.69184 9.48381 7.5177C8.65787 8.34346 7.53794 8.80859 6.36992 8.80859H3.30982V10.0572H7.09125V11.7967H3.30982V14H1.57231V11.7967H0V10.0572H1.57231V8.80859H0V7.06915H1.57231V1.73751H0V0H6.36992ZM3.30982 7.06915H6.36992C6.71992 7.06915 7.06656 7.00039 7.38996 6.86649C7.71341 6.73251 8.00793 6.53659 8.25535 6.28924C8.50288 6.04169 8.69962 5.74715 8.83356 5.42385C8.9674 5.10061 9.03712 4.75368 9.03718 4.40381C9.03715 4.05402 8.96737 3.70704 8.83356 3.38378C8.69964 3.06051 8.50286 2.76595 8.25535 2.51839C8.00776 2.27085 7.71327 2.07409 7.38996 1.94018C7.06661 1.80632 6.71984 1.73751 6.36992 1.73751H3.30982V7.06915ZM10.5231 4.11567V4.10799C10.5205 4.07464 10.5185 4.04129 10.5154 4.0081C10.5188 4.04382 10.5204 4.07977 10.5231 4.11567Z" fill="#86807D"></path>
                              </svg>
                          </a>
                        </div>
                      </div>
                    </div>
                  </div>
                </div>
                <div class="b-property-filter__btns">
                  <label class="b-checkbox-electro" for="electro-mob">
                    <span class="b-checkbox-electro__wrap">
                      <img class="b-checkbox-electro__icon" src="/assets/index2024/img/electro.svg" alt="" role="presentation">
                      <span class="b-checkbox-electro__text">С зарядной станцией</span>
                    </span>
                    <input class="b-checkbox-electro__input" type="checkbox" id="electro-mob" data-api-filter="charge_station">
                    <span class="b-checkbox-electro__label"></span>
                  </label>
                  <div class="b-popup-filter-btn-wrap">
                    <button class="b-btn b-btn_transparent b-property-filter__reset" type="reset" data-api-reset-form="true">Сбросить</button>
                    <button class="b-btn b-btn_brand b-property-filter__submit" type="button" data-mob-filter-apply="true">Применить</button>
                  </div>
                </div>
              </form>
            </div>
          </div>
        </div>
        --}}

        <div class="im-popup im-popup_full" id="parking_gallery" data-close-popup="true" data-static="true">
          <div class="im-popup-inside">
            <div class="b-popup b-popup_no-pads b-popup_transparent"><a class="b-popup__close">&#10008;</a>
              <section class="b-s-presintation mb-none">
                <div class="b-s-presintation__slider-wrap">
                  <div class="b-quantity b-s-presintation__quantity b-s-presintation__quantity_popup" data-quantity-presintation="true"><span class="b-quantity__current" data-current="true"></span><span class="b-quantity__total" data-total="true"></span>
                  </div>
                  <div class="b-nav-slider" data-presintation-nav="true">
                    <button class="b-btn b-btn_beige b-btn_md b-s-presintation__nav-btn-popup"><img class="b-btn__icon" src="../img/arr-l-dust.svg" alt="" role="presentation"/>
                    </button>
                    <button class="b-btn b-btn_beige b-btn_md b-s-presintation__nav-btn-popup"><img class="b-btn__icon" src="../img/arr-r-dust.svg" alt="" role="presentation"/>
                    </button>
                  </div>
                  <div class="b-s-presintation__slider" data-presintation-slider="true" data-timeout="7000" data-touch-drag-no="true">
                  @foreach($houseType->sliderTopImages as $index => $image)
                    <div>
                      <div class="b-s-presintation__img-wrap b-s-presintation__img-wrap_h-scroll">
                        <img class="b-s-presintation__img b-s-presintation__img_max-height-none b-s-presintation__img_height-popup-slider" src="{{ $image->getUrl('index')}}" alt="" role="presentation"/>
                      </div>
                    </div>
                  @endforeach
                  </div>
                  <div class="b-animated-arrows b-s-presintation__arrows b-s-presintation__arrows_popup"><span class="b-btn b-btn_round-md b-btn_transparent-beige"><img src="../img/arr-l-dust.svg"></span><span class="b-animated-arrows__sep"></span><span class="b-btn b-btn_round-md b-btn_transparent-beige"><img src="../img/arr-r-dust.svg"></span>
                  </div>
                </div>
              </section>
            </div>
          </div>
        </div>
      </div>
      

    {{-- dd(optional($houseType->floors->first()->image)->getUrl('index')) --}}
    {{-- dd($houseType->floors->first()->svg_content) --}}
@endsection

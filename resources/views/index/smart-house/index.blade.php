@extends('index.root')

{{--@section('pageTitle', $page->custom_attributes->title)--}}

@section('content')
    <link rel="stylesheet" type="text/css" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datetimepicker/4.17.43/css/bootstrap-datetimepicker.min.css"> 
    <link rel="stylesheet" type="text/css" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datetimepicker/4.17.43/css/bootstrap-datetimepicker-standalone.css"> 


    <section class="one-new">
        <div class="container">
            <div class="row">
                <div class="col-md-6"><h2 class="title">{{ $smartHouse->custom_attributes->title }}</h2></div>
            </div>
            <div class="row smart-house-text">
                <div class="col-md-6 smart-house-text__col">
                    {!! $smartHouse->custom_attributes->content !!}
                </div>
                <div class="col-md-6 smart-house-text__col">
                    <img src="{{ asset('/img/screen-app.png') }}" class="smart-house-text__big-img">
                    <div class="btns-row">
                        @if($smartHouse->custom_attributes->google_play)
                            <div class="btns-row__col">
                                <a href="{{ $smartHouse->custom_attributes->google_play }}" class="download-btn" target="_blank">
                                    <img src="{{ asset('/img/download-appstore.png') }}" />
                                </a>
                            </div>
                        @endif
                        @if($smartHouse->custom_attributes->app_store)
                            <div class="btns-row__col">
                                <a href="{{ $smartHouse->custom_attributes->app_store }}" class="download-btn" target="_blank">
                                    <img src="{{ asset('/img/download-google.png') }}" />
                                </a>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
            <section class="form-block_margins s-how-it-works">
                <div class="row justify-content-center smart-house__text-wrap">
                    <div class="col-md-8 text-center">
                        <h5 class="row__text-title">Как это работает?</h5>
                        <p>Устройства Perenio устанавливаются в уязвимые места здания и подключаются в единую сеть. В случае обнаружения угрозы, вы получите уведомление на смартфон.</p>
                    </div>
                </div>
                <div class="row-smart-house">
                    <div class="row-smart-house__col">
                        <div class="smart-house" data-width="810" data-height="648">
                            <div class="smart-house__tooltip tooltip-dot js-change-phone-img" data-id="open" style="top: 35.9568%; left: 15.0617%;" data-tooltip="<img class='custom-tooltip__img' src='{{ asset('img/sensors/open.png') }}' /><span class='custom-tooltip__title-sm'>Датчик открытия</span><p class='custom-tooltip__text-sm'>Датчик открытия реагирует на открытие и закрытие двери/окна, на которое установлен. Устройство используется центром управления.</p>" data-position="static" data-top="233" data-left="122"></div>
                            <div class="smart-house__tooltip tooltip-dot js-change-phone-img" data-id="cam" style="top: 26.8519%; left: 29.7531%;" data-tooltip="<img class='custom-tooltip__img' src='{{ asset('img/sensors/cam.png') }}' /><span class='custom-tooltip__title-sm'>Поворотная камера</span><p class='custom-tooltip__text-sm'>Поворотные камеры Perenio предназначены для контроля ситуации в помещении. В режиме “Охрана” при обнаружении движения автоматически включается запись и видео.</p>" data-position="static" data-top="174" data-left="241"></div>
                            <div class="smart-house__tooltip tooltip-dot js-change-phone-img" data-id="motion" style="top: 33.9506%; left: 29.7531%;" data-tooltip="<img class='custom-tooltip__img' src='{{ asset('img/sensors/motion.png') }}' /><span class='custom-tooltip__title-sm'>Датчик движения</span><p class='custom-tooltip__text-sm'>Датчик движения реагирует на перемещение тепловых объектов.</p>" data-position="static" data-top="220" data-left="241"></div>
                            <div class="smart-house__tooltip tooltip-dot js-change-phone-img" data-id="valve" style="top: 22.0679%; left: 51.9753%;" data-tooltip="<img class='custom-tooltip__img' src='{{ asset('img/sensors/valve.png') }}' /><span class='custom-tooltip__title-sm'>Кран перекрытия</span><p class='custom-tooltip__text-sm'>Кран для перекрытия воды - автоматически перекрывает воду в случае обнаружения протечки.</p>" data-position="static" data-top="143" data-left="421"></div>
                            <div class="smart-house__tooltip tooltip-dot js-change-phone-img" data-id="water" style="top: 29.321%; left: 51.7284%;" data-tooltip="<img class='custom-tooltip__img' src='{{ asset('img/sensors/water.png') }}' /><span class='custom-tooltip__title-sm'>Датчик протечки</span><p class='custom-tooltip__text-sm'>Датчик протечки уведомляет пользователей об утечке воды.</p>" data-position="static" data-top="190" data-left="419"></div>
                            <div class="smart-house__tooltip tooltip-dot js-change-phone-img" data-id="power-socket" style="top: 66.5123%; left: 13.2099%;" data-tooltip="<img class='custom-tooltip__img' src='{{ asset('img/sensors/power-socket.png') }}' /><span class='custom-tooltip__title-sm'>Умная розетка</span><p class='custom-tooltip__text-sm'>Умная розетка позволяет управлять техникой удаленно, настраивать расписание работы и экономить электроэнергию. Защищает бытовые приборы от скачков напряжения.</p>" data-position="static" data-top="431" data-left="107"></div>
                            <div class="smart-house__tooltip tooltip-dot js-change-phone-img" data-id="iot" style="top: 52.3148%; left: 38.642%;" data-tooltip="<img class='custom-tooltip__img' src='{{ asset('img/sensors/iot.png') }}' /><span class='custom-tooltip__title-sm'>IoT маршрутизатор</span><p class='custom-tooltip__text-sm'>IoT роутер Perenio® – устройство, объединяющее в себе функции Wi-Fi/LTE-роутера и центра управления. Осуществляет мониторинг и контроль работы подключенных к нему датчиков «умного дома».</p>" data-position="static" data-top="339" data-left="313"></div>
                            <div class="smart-house__tooltip tooltip-dot js-change-phone-img" data-id="ik" style="top: 57.2531%; left: 39.0123%;" data-tooltip="<img class='custom-tooltip__img' src='{{ asset('img/sensors/ik.png') }}' /><span class='custom-tooltip__title-sm'>Инфракрасный пульт</span><p class='custom-tooltip__text-sm'>Инфракрасный пульт Red Atom предназначен для управления со смартфона ИК-совместимыми бытовыми приборами (телевизор, кондиционер, LED-освещение) с ИК-портом.</p>" data-position="static" data-top="371" data-left="316"></div>
{{--                            <div class="smart-house__tooltip tooltip-dot" style="top: 58.3333%; left: 42.5926%;" data-tooltip="<img class='custom-tooltip__img' src='{{ asset('img/sensors/center.png') }}' /><span class='custom-tooltip__title-sm'>Центр управления</span><p class='custom-tooltip__text-sm'>Центр управления системой собирает и анализирует информацию всех датчиков, связывает их между собой и позволяет управлять действиями системы через мобильное приложение Perenio Smart.</p>" data-position="static" data-top="378" data-left="345"></div>--}}
                            <div class="smart-house__tooltip tooltip-dot js-change-phone-img" data-id="motion" style="top: 88.5802%; left: 48.7654%;" data-tooltip="<img class='custom-tooltip__img' src='{{ asset('img/sensors/motion.png') }}' /><span class='custom-tooltip__title-sm'>Датчик движения</span><p class='custom-tooltip__text-sm'>Датчик движения реагирует на перемещение тепловых объектов.</p>" data-position="static" data-top="574" data-left="395"></div>
                            <div class="smart-house__tooltip tooltip-dot js-change-phone-img" data-id="power-socket" style="top: 33.9506%; left: 59.8765%;" data-tooltip="<img class='custom-tooltip__img' src='{{ asset('img/sensors/power-socket.png') }}' /><span class='custom-tooltip__title-sm'>Умная розетка</span><p class='custom-tooltip__text-sm'>Умная розетка позволяет управлять техникой удаленно, настраивать расписание работы и экономить электроэнергию. Защищает бытовые приборы от скачков напряжения.</p>" data-position="static" data-top="220" data-left="485"></div>
                            <div class="smart-house__tooltip tooltip-dot js-change-phone-img" data-id="valve" style="top: 41.358%; left: 62.0988%;" data-tooltip="<img class='custom-tooltip__img' src='{{ asset('img/sensors/valve.png') }}' /><span class='custom-tooltip__title-sm'>Кран перекрытия</span><p class='custom-tooltip__text-sm'>Кран для перекрытия воды - автоматически перекрывает воду в случае обнаружения протечки.</p>" data-position="static" data-top="268" data-left="503"></div>
                            <div class="smart-house__tooltip tooltip-dot js-change-phone-img" data-id="smoke-detector" style="top: 42.284%; left: 82.3457%;" data-tooltip="<img class='custom-tooltip__img' src='{{ asset('img/sensors/smoke-detector.png') }}' /><span class='custom-tooltip__title-sm'>Датчик дыма</span><p class='custom-tooltip__text-sm'>Датчик дыма обеспечивает обнаружение видимых частиц дыма.</p>" data-position="static" data-top="274" data-left="667"></div>
                            <div class="smart-house__tooltip tooltip-dot js-change-phone-img" data-id="open" style="top: 58.7963%; left: 85.8025%;" data-tooltip="<img class='custom-tooltip__img' src='{{ asset('img/sensors/open.png') }}' /><span class='custom-tooltip__title-sm'>Датчик открытия</span><p class='custom-tooltip__text-sm'>Датчик открытия реагирует на открытие и закрытие двери/окна, на которое установлен. Устройство используется центром управления.</p>" data-position="static" data-top="381" data-left="695"></div>
                            <img src="{{ asset('/img/smart-house.png') }}">
                        </div>
                    </div>
                    <div class="row-smart-house__col">
                        <img class="row-smart-house__img js-act" data-id="preview" src="{{ asset('/img/app-preview.webp') }}">
                        <img class="row-smart-house__img" data-id="center" src="{{ asset('/img/sensors/phones/centr-upravleniya.webp') }}">
                        <img class="row-smart-house__img" data-id="smoke-detector" src="{{ asset('/img/sensors/phones/datchik-dyma.webp') }}">
                        <img class="row-smart-house__img" data-id="open" src="{{ asset('/img/sensors/phones/datchik-otkrytiya.webp') }}">
                        <img class="row-smart-house__img" data-id="water" src="{{ asset('/img/sensors/phones/datchik-protechki.webp') }}">
                        <img class="row-smart-house__img" data-id="iot" src="{{ asset('/img/sensors/phones/marshrutizator.png') }}">
                        <img class="row-smart-house__img" data-id="cam" src="{{ asset('/img/sensors/phones/povorotnaya-kamera.webp') }}">
                        <img class="row-smart-house__img" data-id="scam" src="{{ asset('/img/sensors/phones/stacionarnaya-kamera.webp') }}">
                        <img class="row-smart-house__img" data-id="power-socket" src="{{ asset('/img/sensors/phones/umnaya-rozetka.png') }}">
                    </div>
                </div>
            </section>
            <section class="form-block_margins">
                <div class="row justify-content-center system-list-text">
                    <div class="col-md-8 text-center">
                        <h5 class="row__text-title">Дополняйте систему и делайте ваш дом еще умнее!</h5>
                        <p>При необходимости вы всегда сможете подключить к системе другие элементы, дополнив ее новыми функциями, такими как контроль отопления, освещения, видеонаблюдения и другими.</p>
                    </div>
                </div>
                <div class="row systems-list">
                    <div class="col-sm-6 col-md-4 col-lg-3">
                        <span href="#" class="system-item">
                            <img class="system-item__img" src="{{ asset('img/sensors/power-socket.png') }}" />
                            <span class="system-item__title">Умная розетка</span>
                            <p class="system-item__text">Умная розетка позволяет управлять техникой удаленно, настраивать расписание работы и экономить электроэнергию. Защищает бытовые приборы от скачков напряжения.</p>
                        </span>
                    </div>
                    <div class="col-sm-6 col-md-4 col-lg-3">
                        <span href="#" class="system-item">
                            <img class="system-item__img" src="{{ asset('img/sensors/smoke-detector.png') }}" />
                            <span class="system-item__title">Датчик дыма</span>
                            <p class="system-item__text">Датчик дыма обеспечивает обнаружение видимых частиц дыма.</p>
                        </span>
                    </div>
{{--                    <div class="col-sm-6 col-md-4 col-lg-3">--}}
{{--                        <span href="#" class="system-item">--}}
{{--                            <img class="system-item__img" src="{{ asset('img/sensors/center.png') }}" />--}}
{{--                            <span class="system-item__title">Центр управления</span>--}}
{{--                            <p class="system-item__text">Центр управления системой собирает и анализирует информацию всех датчиков, связывает их между собой и позволяет управлять действиями системы через мобильное приложение Perenio Smart.</p>--}}
{{--                        </span>--}}
{{--                    </div>--}}
                    <div class="col-sm-6 col-md-4 col-lg-3">
                        <span href="#" class="system-item">
                            <img class="system-item__img" src="{{ asset('img/sensors/iot.png') }}" />
                            <span class="system-item__title">IoT маршрутизатор</span>
                            <p class="system-item__text">IoT роутер Perenio® – устройство, объединяющее в себе функции Wi-Fi/LTE-роутера и центра управления. Осуществляет мониторинг и контроль работы подключенных к нему датчиков «умного дома».</p>
                        </span>
                    </div> 
                    <div class="col-sm-6 col-md-4 col-lg-3">
                        <span href="#" class="system-item">
                            <img class="system-item__img" src="{{ asset('img/sensors/motion.png') }}" />
                            <span class="system-item__title">Датчик движения</span>
                            <p class="system-item__text">Датчик движения реагирует на перемещение тепловых объектов.</p>
                        </span>
                    </div>
                    <div class="col-sm-6 col-md-4 col-lg-3">
                        <span href="#" class="system-item">
                            <img class="system-item__img" src="{{ asset('img/sensors/open.png') }}" />
                            <span class="system-item__title">Датчик открытия</span>
                            <p class="system-item__text">Датчик открытия реагирует на открытие и закрытие двери/окна, на которое установлен. Устройство используется центром управления.</p>
                        </span>
                    </div>
                    <div class="col-sm-6 col-md-4 col-lg-3">
                        <span href="#" class="system-item">
                            <img class="system-item__img" src="{{ asset('img/sensors/water.png') }}" />
                            <span class="system-item__title">Датчик протечки</span>
                            <p class="system-item__text">Датчик протечки уведомляет пользователей об утечке воды.</p>
                        </span>
                    </div>
                    <div class="col-sm-6 col-md-4 col-lg-3">
                        <span href="#" class="system-item">
                            <img class="system-item__img" src="{{ asset('img/sensors/ik.png') }}" />
                            <span class="system-item__title">Инфракрасный пульт</span>
                            <p class="system-item__text">Инфракрасный пульт Red Atom предназначен для управления со смартфона ИК-совместимыми бытовыми приборами (телевизор, кондиционер, LED-освещение) с ИК-портом.</p>
                        </span>
                    </div>
                    <div class="col-sm-6 col-md-4 col-lg-3">
                        <span href="#" class="system-item">
                            <img class="system-item__img" src="{{ asset('img/sensors/cam.png') }}" />
                            <span class="system-item__title">Поворотная камера</span>
                            <p class="system-item__text">Поворотные камеры Perenio предназначены для контроля ситуации в помещении. В режиме “Охрана” при обнаружении движения автоматически включается запись и видео.</p>
                        </span>
                    </div>
{{--                    <div class="col-sm-6 col-md-4 col-lg-3">--}}
{{--                        <span href="#" class="system-item">--}}
{{--                            <img class="system-item__img" src="{{ asset('img/sensors/scam.png') }}" />--}}
{{--                            <span class="system-item__title">Стационарная камера</span>--}}
{{--                            <p class="system-item__text">Стационарная камера фиксирует все события в разрешении Full HD.</p>--}}
{{--                        </span>--}}
{{--                    </div>--}}
                    <div class="col-sm-6 col-md-4 col-lg-3">
                        <span href="#" class="system-item">
                            <img class="system-item__img" src="{{ asset('img/sensors/valve.png') }}" />
                            <span class="system-item__title">Кран перекрытия</span>
                            <p class="system-item__text">Кран для перекрытия воды - автоматически перекрывает воду в случае обнаружения протечки.</p>
                        </span>
                    </div>
                </div>
            </section>
        </div>
    </section>


    @include('index.components.forms.form-name-phone');
@endsection



<style>
    .bootstrap-datetimepicker-widget{
     background: #333336 !important;
    }
    .input-consultation{
     border-radius: 0px !important;   
    }
    .input-consultation:active{
    background: #333336!important;   
    }
     .input-consultation:focus{
    background: #333336!important; 
    border-color: none!important;
    outline: 0!important;
    box-shadow: none!important;
     color: white!important;
    }
    .teatarea-consultation{
    border-radius: 0px!important;background: #333336!important;border: 0!important;
    }
    .teatarea-consultation:focus{
    background: #333336!important; 
    border-color: none!important;
    outline: 0!important;
    box-shadow: none!important;
    color: white!important;  
    }
    .teatarea-consultation:active{
        color: white!important; 
    }
</style>


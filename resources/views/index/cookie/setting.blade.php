@extends('index.root')

@section('pageTitle', 'Cookies')

@section('content')
{{--	@auth--}}
<link rel="stylesheet" href="{{ asset('assets/index/css/cookies.css') }}">

        <div class="cookies-start">
            <div class="form marketing-popup">
                <div class="popup-text-info__wrapper">
                    <div class="popup-text-info__text font_14">
                        Для улучшения работы сайта и его взаимодействия с посетителем мы используем файлы cookie. Продолжая работу с сайтом, Вы разрешаете использование cookie-файлов.
                        <a href="#" class="cookies-settings" onclick="openCookies();">Подробнее об этом</a>
                    </div>
                </div>

                <div class="popup-text-info__btn">
                    <span class="btn btn-default js-close-cookies">Принимаю</span>
                    <span class="btn btn-transparent-border js-ignore-cookies">Отклонить</span>
                </div>
            </div>
        </div>


        <div class="cookies">
            <form method="post" action="{{route('setting.cookie')}}" class="cookies__wrapper">
                @csrf
                <a href="" class="cookies-close">
                    <svg width="14" height="14" viewBox="0 0 12 11" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path d="M1 0.513672L11 10.5137M11 0.513672L1 10.5137" stroke="#828282"/>
                    </svg>
                </a>

                <img src="" alt="" title="логотип" data-src="">
                <p class="cookies__title">НАСТРОЙТЕ ПАРАМЕТРЫ ИСПОЛЬЗОВАНИЯ ФАЙЛОВ COOKIE</p>
                <div class="cookies-text">
                    <p>
                        Вы можете настроить использование каждой категории файлов cookie, за исключением категории «технические (обязательные) cookie», для которой ваше согласие не требуется.
                    </p>
                    <p>
                        Сайт zelgavan.by запоминает Ваш выбор настроек на 1 год. По окончании этого периода сайт zelgavan.by снова запросит Ваше согласие. Вы вправе изменить свой выбор настроек cookie (в т.ч. отозвать согласие) в любое время в интерфейсе сайта.
                    </p>
                    <p>
                        Перед тем как совершить выбор настроек параметров использования файлов cookie Вы можете ознакомиться с нормами <a href="/pages/politika-obrabotki-fajlov-cookie" target="_blank">Политики в отношении файлов Cookie</a>, регулирующих обработку персональных данных.
                    </p>
                </div>
                <div class="cookies__checkboxes">
                    <div class="cookies__check-wrap">
                        <div class="cookies__check">
                            <label>
                                <input name="teh-cookies" class="cookies__check_inp"  type="checkbox" disabled checked>
                                <span class="cookies__check_sq"></span>
                            </label>
                            <div class="cookies__check_content">
                                <p class="cookies__check_title">
                                    Технические (обязательные) cookie-файлы
                                </p>
                                <p class="cookies__check_text">
                                    Данный тип файлов cookie требуется для обеспечения функционирования сайта и не подлежит отключению. Эти сookie-файлы не сохраняют какую-либо информацию о пользователе, которая может быть использована в маркетинговых целях или для учета посещаемых сайтов в сети Интернет. Такие данные пользователей не передаются в сторонние аналитические системы. Со списком данных файлов Вы можете ознакомиться <a href="/pages/politika-obrabotki-fajlov-cookie" target="_blank">здесь.</a>
                                </p>
                            </div>
                        </div>
                    </div>

                    <div class="cookies__check-wrap">
                        <div class="cookies__notification">
                            <p>
                                Отключение функциональных куки может привести к ограничению пользователя в доступе к определенным функциональным возможностям сайта.
                            </p>
                        </div>
                        <div class="cookies__check">
                            <label>
                                <input class="cookies__check_inp" name="func-cookies" data-type="func-cookies" type="checkbox" checked>
                                <span class="cookies__check_sq"></span>
                            </label>
                            <div class="cookies__check_content">
                                <p class="cookies__check_title">
                                    Функциональные cookie-файлы
                                </p>
                                <p class="cookies__check_text">
                                    Данный тип файлов cookie является критически важным для работы отдельных страниц сайта и позволяет обеспечивать работу полезных функций сайта (например, использовать функции Яндекс Карт), запомнить предпочтения посетителей сайта, выбранные ими настройки, а также оценить работу веб-сайта и усовершенствовать взаимодействие пользователя с сайтом. Запретить хранение данного типа cookie-файлов можно непосредственно на интернет-сайте Общества либо в настройках браузера. Со списком данных файлов Вы можете ознакомиться
                                    <a href="/pages/politika-obrabotki-fajlov-cookie" target="_blank">здесь.</a>
                                </p>
                            </div>
                        </div>
                    </div>

                    <div class="cookies__check-wrap">
                        <div class="cookies__notification">
                            <p>
                                Отключение аналитических/целевых куки не позволяет определять предпочтения пользователей сайта, в том числе наиболее и наименее популярные страницы и принимать меры по совершенствованию работы сайта исходя из предпочтений пользователей.
                            </p>
                        </div>
                        <div class="cookies__check">
                            <label>
                                <input class="cookies__check_inp" name="analit-cookies" data-type="analit-cookies" type="checkbox" checked>
                                <span class="cookies__check_sq"></span>
                            </label>
                            <div class="cookies__check_content">
                                <p class="cookies__check_title">
                                    Аналитические/целевые cookie-файлы
                                </p>
                                <p class="cookies__check_text">
                                    Данные cookie-файлы позволяют подсчитывать количество и длительность посещений сайта, анализировать как посетители используют веб-сайт, что помогает нам оценивать и улучшать работу нашего веб-сайта, отображать актуальную для посетителей сайта рекламу. Запретить хранение данного типа cookie-файлов можно непосредственно на интернет-сайте Общества либо в настройках браузера. Со списком данных файлов Вы можете ознакомиться
                                    <a href="/pages/politika-obrabotki-fajlov-cookie" target="_blank">здесь.</a>
                                </p>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="cookies-btn__list">
                    <button class="btn btn-default js-close-cookies">Сохранить мой выбор</button>
                </div>
            </form>
        </div>

<script src="{{ asset('assets/index/js/libs/0-jquery-3.2.1.min.js') }}"></script>
<script src="{{ asset('assets/index/js/cookies.js') }}"></script>

{{--	@endauth--}}
@endsection

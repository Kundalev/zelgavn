
<div class="loader-custom">
    <div class="loader"></div>
</div>

{{--<div class="snow-wrp"><div class="container"></div></div>--}}
<header class="header">

    <div class="cookie _hidden" >
        <div class="cookie-info">
            <span>Мы используем файлы cookie, чтобы сделать наш сайт  максимально удобным для вас.  Узнайте об этом</span>
            <a href="/pages/cookie/">подробнее</a>
        </div>
        <a href="javascript:void(0);" class="cookie-btn">Все понятно</a>
    </div>
    <div class="container">
        <div class="header__inner">
            <a href="/pages/3-d-tour" class="header__menu-link xxs-show">
                3D Тур
            </a>
            <div class="header__nav">
                @auth
                    <a class="b-search-btn js-search-btn">
                        <img src="/img/search.svg" class="b-search-btn__icon" />
                    </a>
                @endauth
                @auth
                    <a href="#" data-toggle="modal" data-target="#modal-property-menu" class="header__nav-toggler">
                        <svg>
                            <use xlink:href="{{ asset('assets/index/img/vector.svg#burger') }}"></use>
                        </svg>
                        <span class="xxs-hide">Меню</span>
                    </a>
                @else
                     <a href="#" data-toggle="modal" data-target="#modal-menu" class="header__nav-toggler">
                        <svg>
                            <use xlink:href="{{ asset('assets/index/img/vector.svg#burger') }}"></use>
                        </svg>
                        <span class="xxs-hide">Меню</span>
                     </a>
                @endauth
            </div>
            <div class="header__logo">
                <a  href="{{ route('index.home.index') }}">
{{--                    <img src="{{ asset('assets/index/img/logo_NY.svg') }}" style="width: 125px; height: 60px;"/>--}}

                    <svg>
                        <use xlink:href="{{ asset('assets/index/img/vector.svg#logo') }}"></use>
                    </svg>

{{--                    {!! file_get_contents(asset('assets/index/img/logo_NY.svg')) !!}--}}
                </a>
            </div>
            <div class="header__menu">
                @foreach($headMenu->custom_attributes->menu_items as $text => $link)
                    <div class="header__menu-item">
                        <a href="{{ $link }}" class="header__menu-link">
                           {{ $text }}
                        </a>
                    </div>
                @endforeach
               <!-- <div class="header__menu-item">
                    <a href="/pages/online-consult" class="header__menu-link" style="color: #f6ca56;">
                        Online-консультация
                    </a>
                </div>-->
            </div>
            <div class="header__tel">
                <a href="{{ 'tel:' . $settings->custom_attributes->phone_clear }}" class="header__tel-link">
                    {{ $settings->custom_attributes->phone }}
                </a>
                 <a href="#" data-toggle="modal" data-target="#modal-call" class="header__menu-link" style="padding: 5px 0 0 15px;font-weight: 300;">
                        Заказать звонок
                 </a>
            </div>

        </div>
        <a id="modal_anwer_link" href="#" data-toggle="modal" data-target="#modal-check" style="display: none">Подтверждение отправки формы</a>
    </div>
</header>

<div class="header-phones"><a class="header-phones__call" href="#">
        <img class="ico-one" src="https://zelgavan.by/../assets/index/img/social/call.svg">
        <img class="ico-two"
             src="https://zelgavan.by/../assets/index/img/social/message.svg"
        >
    </a>
    <div class="header-phones__drop">
        <ul class="header-phones__list call-menu">
            <li class="call-menu__item"><a class="call-menu__link" data-toggle="modal" data-target="#modal-call" href="#">
                    <img src="https://zelgavan.by/../assets/index/img/social/phone.svg">
                    <span>Перезвоните мне</span></a></li>
            <li class="call-menu__item">
                <!--noindex-->
                <a rel="nofollow"  class="call-menu__link" href="viber://pa?chatURI=zelgavan">
                    <img src="https://zelgavan.by/../assets/index/img/social/viber.svg">
                    <span>Начать беседу в viber</span>
                </a>
                <!--/noindex-->
            </li>
            <li class="call-menu__item">
                <!--noindex-->
                <a rel="nofollow"  target="_blank" class="call-menu__link" href="https://t.me/Zel_Gavan_bot">
                    <img src="https://zelgavan.by/../assets/index/img/social/telegram.svg">
                    <span>Начать беседу в telegram</span></a>
                <!--/noindex-->
            </li>
            <li style="display: none" class="call-menu__item"><a class="call-menu__link" href="#">
                    <img src="https://zelgavan.by/../assets/index/img/social/whatsApp.svg">
                    <span>Начать беседу в WhatsApp</span></a></li>
            <li class="call-menu__item"><a class="call-menu__link" data-toggle="modal" data-target="#modal-online_consultation" href="#">
                    <img src="https://zelgavan.by/../assets/index/img/social/consult.svg">
                    <span>Записаться на консультацию</span></a></li>
        </ul>
    </div>
</div>
<style>
    /*.header-phones{*/
    /*    display: none !important;*/
    /*}*/
.header__menu-item:last-child a{
        color: #f6ca56;
    }
    .header__menu-item:last-child a:hover{
        color: white;
    }
</style>

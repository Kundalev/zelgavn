@extends('index.root')

@section('pageTitle', 'Контакты')

@section('content')
    <section class="contacts">
        <div class="container">
            <h1 class="title">
                Контакты
            </h1>
            <div class="contacts__inner">
                <div class="contacts__item item">
                    <div class="item__img">
                        <svg width="18" height="27">
                            <use xlink:href="{{ asset('assets/index/img/vector.svg#location') }}"></use>
                        </svg>
                    </div>
                    <div class="item__text">
                        {!! $setting->custom_attributes->address !!}
                    </div>
                </div>
                <div class="contacts__item item">
                    <div class="item__img item__img_center">
                        <svg width="30" height="27">
                            <use xlink:href="{{ asset('assets/index/img/vector.svg#time') }}"></use>
                        </svg>
                    </div>
                    <div class="item__text">
                        {!! $setting->custom_attributes->work_time !!}
                    </div>
                </div>
                <div class="contacts__item item">
                    <div class="item__img">
                        <svg width="27" height="27">
                            <use xlink:href="{{ asset('assets/index/img/vector.svg#phone') }}"></use>
                        </svg>
                    </div>
                    <div class="item__text">
                        <a href="{{ 'tel:' . $setting->custom_attributes->phone_clear }}">
                            {{ $setting->custom_attributes->phone }}
                        </a>
                    </div>
                </div>
             <!--   <div class="contacts__item item">
                    <div class="item__img">
                        <svg width="27" height="20">
                            <use xlink:href="{{ asset('assets/index/img/vector.svg#email') }}"></use>
                        </svg>
                    </div>
                    <div class="item__text">
                        <a href="{{ 'mailto:' . $setting->custom_attributes->email }}">
                            {{ $setting->custom_attributes->email }}
                        </a>
                    </div> -->
                </div>
            </div>
        </div>
    </section>

    <section class="contacts-form">
        <div class="dots-block"></div>
        <div class="container">
            <div class="dots-block"></div>
{{--            {!! Form::open(['route' => 'index.user.request.store', 'class' => 'form js-form-ajax']) !!}--}}
            {!! Form::open(['route' => 'index.user.request.store', 'class' => 'form _form','data-success_popup'=>'true']) !!}
            <input type="hidden" name="formData" value="Контакты">
            <h2 class="title">
                {{ $textComponent->custom_attributes->title }}
            </h2>
            <div class="one-new__content">
                <div class="one-new__text">
                    {!! $textComponent->custom_attributes->content !!}
                </div>
            </div>
            <h2 class="title">
                    Оставьте заявку
                </h2>
                <div class="form__subtitle">
                    В ближайшее время с вами свяжется наш менеджер и ответит на все ваши вопросы.
                </div>
                <div class="form__inner">
                    <div class="input-wrapper required--input">
                        {{ Form::text('name', null, ['placeholder' => "Ваше имя"]) }}
                    </div>
                    <div class="input-wrapper num--inset input--mask input--mask--required required js-phone">
                        <div class="input-country">
                            <select class="styler js-value">
                                <option data-mask="(99) 999-99-99" data-value="(99) 999-99-99" data-placeholder="(__) ___-__-__" data-img="/img/belarus.svg">+375</option>
                                <option data-mask="(999) 999-99-99" data-value="(999) 999-99-99" data-placeholder="(___) ___-__-__" data-img="/img/russia.svg">+7</option>
                                <option class="no-mask">Другая</option>
                            </select>
                            <input class="form-control phone input--main js-value input-contacts" type="tel" data-mask="(99) 999-99-99" data-placeholder="(__) ___-__-__" placeholder="(__) ___-__-__">
                            {{ Form::tel('phone', null, ['class' => "input--hidden"]) }}
                        </div>

                    </div>
                    {{ Form::textarea('message', null, ['placeholder' => "Сообщение"]) }}

                    <div class="form-group required--check check-contacts">
                        <div class="jq-checkbox styler" id="test-checkbox-styler"><input id="test-checkbox" class="styler" name="personal_data" type="checkbox"><div class="jq-checkbox__div"></div></div>
                        <label for="test-checkbox">Я согласен(а) с условиями обработки <a style="color: #8e9b6d;" href="/pages/usloviya-obrabotki" target="_blank">персональных данных</a>.</label>
                    </div>

                </div>
                <button class="btn-green required--sbmt js-button-replace m0" type="submit" value="Оставить заявку">Оставить заявку</button>
                <br/>
                @include('index.layouts.messengers_promo')
            {!! Form::close() !!}
        </div>

    </section>

    <section class="map">
        <iframe src="https://yandex.ru/map-widget/v1/?um=constructor%3Ab26ddcb3dda438db071a8e521595e13b2a9bcba0938cd696c89b79909ff40699&amp;source=constructor" width="100%" height="550" frameborder="0"></iframe>
    </section>
@endsection

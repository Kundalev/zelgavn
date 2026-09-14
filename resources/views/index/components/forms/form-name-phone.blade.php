<section class="form-block">
    <div class="container" >
        <h3>
            Здесь можно оставить вашу заявку
        </h3>
        <div class="form-block__subtitle">
            В ближайшее время с вами свяжется наш менеджер и ответит на все ваши вопросы.
        </div>
{{--        {!! Form::open(['route' => 'index.user.request.store', 'class' => 'js-form-ajax','data-layer'=>'send_request']) !!}--}}
        {!! Form::open(['route' => 'index.user.request.store', 'class' => '_form','data-layer'=>'send_request', 'data-success_popup'=>'true']) !!}
            <div class="input-wrapper__group">
                <input type="hidden" name="formData" value="Заказать звонок ">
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
                        <input class="phone input--main js-value" type="tel" data-mask="(99) 999-99-99" data-placeholder="(__) ___-__-__" placeholder="(__) ___-__-__">
                        {{ Form::tel('phone', null, ['class' => "input--hidden"]) }}
                    </div>
                </div>
                <div class="form-group required--check">

                    <input id="test-checkbox" class="styler" name="personal_data" type="checkbox">
                    <label for="test-checkbox">
                        Я согласен(а) с условиями обработки <a style="color: #8e9b6d;" href="/pages/usloviya-obrabotki" target="_blank">персональных данных</a>.
                    </label>
                </div>
            </div>
            <div class="input-wrapper">
{{--                <input class="btn-green required--sbmt js-button-replace" type="submit" value="Оставить заявку">--}}
                <button class="btn-green required--sbmt js-button-replace" type="submit" value="Оставить заявку">Оставить заявку</button>
            </div>
        {!! Form::close() !!}
        @include('index.layouts.messengers_promo')
    </div>
</section>
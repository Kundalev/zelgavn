<div class="modal fade" id="modal-viewing" tabindex="-1" role="dialog">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                <svg>
                    <use xlink:href="{{ asset('assets/index/img/vector.svg#close') }}"></use>
                </svg>
            </button>
            <div class="modal__title">
                Записаться на экскурсию
            </div>
            <div class="modal__subtitle">
                В ближайшее время с вами свяжется наш менеджер и ответит на все ваши вопросы.
            </div>

            {!! Form::open(['route' => 'index.user.request.store', 'class' => 'form js-form-ajax', 'data-layer'=>'send_consultation']) !!}
            <div class="input-wrapper">
                <div class="row">
                    <div class="col-md-6 col-sm-12 required--input" style="margin-bottom: 1rem;">
                        <input type="hidden" name="formData" value="Записаться на экскурсию">
                        {{ Form::text('name', null, ['placeholder' => "Представьтесь, пожалуйста", 'class' => "name form-control input-consultation"]) }}
                    </div>
                    <div class="col-md-6 col-sm-12 num--inset input--mask input--mask--required required js-phone">
                        <div class="input-country">
                            <select class="styler js-value">
                                <option data-mask="(99) 999-99-99" data-value="(99) 999-99-99" data-placeholder="(__) ___-__-__" data-img="/img/belarus.svg">+375</option>
                                <option data-mask="(999) 999-99-99" data-value="(999) 999-99-99" data-placeholder="(___) ___-__-__" data-img="/img/russia.svg">+7</option>
                                <option class="no-mask">Другая</option>
                            </select>
                            <input class="form-control phone input--main js-value" type="tel" data-mask="(99) 999-99-99" data-placeholder="(__) ___-__-__" placeholder="(__) ___-__-__">
                            {{ Form::tel('phone', null, ['class' => "input--hidden"]) }}
                        </div>
                    </div>
                </div>
            </div>

            <div class="form-group">
                {{ Form::textarea('message', null, ['placeholder' => "Укажите предпочтительное время",'rows' => "5",'id' => "message",'class' => "message form-control teatarea-consultation"]) }}
            </div>
            <div class="form-group required--check">
                <input id="test-checkbox" class="styler" name="personal_data" type="checkbox">
                <label for="test-checkbox">Нажимая на кнопку, я принимаю условия соглашения</label>
            </div>
            <input class="btn-green required--sbmt js-button-replace" style="padding: 19px 60px;" type="submit" value="Записаться на экскурсию">
            {!! Form::close() !!}
        </div>
    </div>
</div>

<div class="modal fade" id="modal-call" tabindex="-1" role="dialog">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                <svg>
                    <use xlink:href="{{ asset('assets/index/img/vector.svg#close') }}"></use>
                </svg>
            </button>
            <div class="modal__title">
                Заказать звонок
            </div>
            <div class="modal__subtitle">
                В ближайшее время с вами свяжется наш менеджер и ответит на все ваши вопросы.
            </div>
                {!! Form::open(['route' => 'index.user.request.store', 'class' => 'js-form-ajax js-form-modal', 'data-layer'=>'order_call']) !!}
                    <div class="input-wrapper">
                        <input type="hidden" name="formData" value="Заказать звонок">
                        <div class="row">
                            <div class="col-md-6 col-sm-12 required--input" style="margin-bottom: 1rem;">
                                {{ Form::text('name', null, ['placeholder' => "Ваше имя",'class' => "form-control input-consultation"]) }}
                            </div>
                            <div class="col-md-6 col-sm-12 num--inset input--mask input--mask--required required js-phone" style="margin-bottom: 1rem;">
                                <div class="input-country">
                                    <select class="styler js-value">
                                        <option data-mask="(99) 999-99-99" data-value="(99) 999-99-99" data-placeholder="(__) ___-__-__" data-img="/img/belarus.svg">+375</option>
                                        <option data-mask="(999) 999-99-99" data-value="(999) 999-99-99" data-placeholder="(___) ___-__-__" data-img="/img/russia.svg">+7</option>
                                        <option class="no-mask">Другая</option>
                                    </select>
                                    <input class="form-control phone input--main js-value" type="tel" data-mask="(99) 999-99-99" data-placeholder="(__) ___-__-__" placeholder="(__) ___-__-__">
                                    {{ Form::tel('phone', null, ['class' => "input--hidden"]) }}
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="form-group required--check">
                        <input id="test-checkbox" class="styler" name="personal_data" type="checkbox">
                        <label for="test-checkbox">Нажимая на кнопку, я принимаю условия соглашения.</label>
                    </div>
                    <input class="btn-green required--sbmt js-button-replace" style="padding: 19px 60px;" type="submit" value="Оставить заявку">
                {!! Form::close() !!}
        </div>
    </div>
</div>

<div class="modal fade" id="modal-ind_tour" tabindex="-1" role="dialog">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                <svg>
                    <use xlink:href="{{ asset('assets/index/img/vector.svg#close') }}"></use>
                </svg>
            </button>
            <div class="modal__title">
                Записаться на индивидуальную экскурсию
            </div>
            <div class="modal__subtitle">
                В ближайшее время с вами свяжется наш менеджер и ответит на все ваши вопросы.
            </div>

            {!! Form::open(['route' => 'index.user.request.store', 'class' => 'form js-form-ajax', 'data-layer'=>'send_consultation']) !!}
            <div class="input-wrapper">
                <div class="row">
                    <div class="col-md-6 col-sm-12 required--input" style="margin-bottom: 1rem;">
                        <input type="hidden" name="formData" value="Записаться на индивидуальную экскурсию">
                        {{ Form::text('name', null, ['placeholder' => "Представьтесь, пожалуйста", 'class' => "name form-control input-consultation"]) }}
                    </div>
                    <div class="col-md-6 col-sm-12 num--inset input--mask input--mask--required required js-phone">
                        <div class="input-country">
                            <select class="styler js-value">
                                <option data-mask="(99) 999-99-99" data-value="(99) 999-99-99" data-placeholder="(__) ___-__-__" data-img="/img/belarus.svg">+375</option>
                                <option data-mask="(999) 999-99-99" data-value="(999) 999-99-99" data-placeholder="(___) ___-__-__" data-img="/img/russia.svg">+7</option>
                                <option class="no-mask">Другая</option>
                            </select>
                            <input class="form-control phone input--main js-value" type="tel" data-mask="(99) 999-99-99" data-placeholder="(__) ___-__-__" placeholder="(__) ___-__-__">
                            {{ Form::tel('phone', null, ['class' => "input--hidden"]) }}
                        </div>
                    </div>
                </div>
            </div>

            <div class="form-group">
                {{ Form::textarea('message', null, ['placeholder' => "Укажите предпочтительное время",'rows' => "5",'id' => "message",'class' => "message form-control teatarea-consultation"]) }}
            </div>
            <div class="form-group required--check">
                <input id="test-checkbox" class="styler" name="personal_data" type="checkbox">
                <label for="test-checkbox">Нажимая на кнопку, я принимаю условия соглашения.</label>
            </div>
            <input class="btn-green required--sbmt js-button-replace" style="padding: 19px 60px;" type="submit" value="Записаться на экскурсию">
            {!! Form::close() !!}
        </div>
    </div>
</div>

<div class="modal fade" id="modal-group_tour" tabindex="-1" role="dialog">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                <svg>
                    <use xlink:href="{{ asset('assets/index/img/vector.svg#close') }}"></use>
                </svg>
            </button>
            <div class="modal__title">
                Записаться на групповую экскурсию
            </div>
            <div class="modal__subtitle">
                В ближайшее время с вами свяжется наш менеджер и ответит на все ваши вопросы.
            </div>

            {!! Form::open(['route' => 'index.user.request.store', 'class' => 'form js-form-ajax', 'data-layer'=>'send_consultation']) !!}
            <div class="input-wrapper">
                <div class="row">
                    <div class="col-md-6 col-sm-12 required--input" style="margin-bottom: 1rem;">
                        <input type="hidden" name="formData" value="Записаться на групповую экскурсию">
                        {{ Form::text('name', null, ['placeholder' => "Представьтесь, пожалуйста", 'class' => "name form-control input-consultation"]) }}
                    </div>
                    <div class="col-md-6 col-sm-12 num--inset input--mask input--mask--required required js-phone">
                        <div class="input-country">
                            <select class="styler js-value">
                                <option data-mask="(99) 999-99-99" data-value="(99) 999-99-99" data-placeholder="(__) ___-__-__" data-img="/img/belarus.svg">+375</option>
                                <option data-mask="(999) 999-99-99" data-value="(999) 999-99-99" data-placeholder="(___) ___-__-__" data-img="/img/russia.svg">+7</option>
                                <option class="no-mask">Другая</option>
                            </select>
                            <input class="form-control phone input--main js-value" type="tel" data-mask="(99) 999-99-99" data-placeholder="(__) ___-__-__" placeholder="(__) ___-__-__">
                            {{ Form::tel('phone', null, ['class' => "input--hidden"]) }}
                        </div>
                    </div>
                </div>
            </div>

            <div class="form-group">
                {{ Form::textarea('message', null, ['placeholder' => "Укажите предпочтительное время",'rows' => "5",'id' => "message",'class' => "message form-control teatarea-consultation"]) }}
            </div>
            <div class="form-group required--check">
                <input id="test-checkbox" class="styler" name="personal_data" type="checkbox">
                <label for="test-checkbox">Нажимая на кнопку, я принимаю условия соглашения.</label>
            </div>
            <input class="btn-green required--sbmt js-button-replace" style="padding: 19px 60px;" type="submit" value="Записаться на экскурсию">
            {!! Form::close() !!}
        </div>
    </div>
</div>

<div class="modal fade" id="modal-price" tabindex="-1" role="dialog">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                <svg>
                    <use xlink:href="{{ asset('assets/index/img/vector.svg#close') }}"></use>
                </svg>
            </button>
            <div class="modal__title">
                Узнать стоимость
            </div>
            <div class="modal__subtitle">
                В ближайшее время с вами свяжется наш менеджер и ответит на все ваши вопросы.
            </div>

            {!! Form::open(['route' => 'index.user.request.store', 'class' => 'form js-form-ajax', 'data-layer'=>'send_consultation']) !!}
            <div class="input-wrapper">
                <div class="row">
                    <div class="col-md-6 col-sm-12 required--input" style="margin-bottom: 1rem;">
                        <input type="hidden" name="formData" value="Узнать стоимость">
                        {{ Form::text('name', null, ['placeholder' => "Представьтесь, пожалуйста", 'class' => "name form-control input-consultation"]) }}
                    </div>
                    <div class="col-md-6 col-sm-12 num--inset input--mask input--mask--required required js-phone">
                        <div class="input-country">
                            <select class="styler js-value">
                                <option data-mask="(99) 999-99-99" data-value="(99) 999-99-99" data-placeholder="(__) ___-__-__" data-img="/img/belarus.svg">+375</option>
                                <option data-mask="(999) 999-99-99" data-value="(999) 999-99-99" data-placeholder="(___) ___-__-__" data-img="/img/russia.svg">+7</option>
                                <option class="no-mask">Другая</option>
                            </select>
                            <input class="form-control phone input--main js-value" type="tel" data-mask="(99) 999-99-99" data-placeholder="(__) ___-__-__" placeholder="(__) ___-__-__">
                            {{ Form::tel('phone', null, ['class' => "input--hidden"]) }}
                        </div>
                    </div>
                </div>
            </div>
            <div class="form-group required--check">
                <input id="test-checkbox" class="styler" name="personal_data" type="checkbox">
                <label for="test-checkbox">Нажимая на кнопку, я принимаю условия соглашения.</label>
            </div>
            <input class="btn-green required--sbmt js-button-replace" style="padding: 19px 60px;" type="submit" value="Оставить заявку">
            {!! Form::close() !!}
        </div>
    </div>
</div>

 
<div class="modal fade" id="modal-check" tabindex="-1" role="dialog">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                <svg>
                    <use xlink:href="../assets/index/img/vector.svg#close"></use>
                </svg>
            </button>
            <div class="modal__check-img">
                <img src="{{ asset('assets/index/img/check.svg') }}" alt="">
            </div>
            <div class="modal__title modal__title-check">
                Заявка отправлена
            </div>
            <div class="modal__subtitle">
                В ближайшее время мы с вами свяжемся.
            </div>
        </div>
    </div>
</div>



{{--<button class="phone-modal" data-toggle="modal" data-target="#modal-call">
    <svg width="28" height="28">
        <use xlink:href="{{ asset('assets/index/img/vector.svg#phone-modal') }}"></use>
</svg>
</button>--}}
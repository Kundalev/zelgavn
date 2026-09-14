@if(empty($_COOKIE['cookies_application']))
    @include('index.components.popups.auto-callback')
@endif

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

			<form class="form _form" action="{{ route('index.user.request.store') }}" method="POST" data-layer="send_excursion">
            
            <div class="input-wrapper">
                <div class="row">
                    <div class="col-md-6 col-sm-12 required--input" style="margin-bottom: 1rem;">
                        <input type="hidden" name="formData" value="Записаться на экскурсию">
                        <input placeholder="Представьтесь, пожалуйста" class="name form-control input-consultation" name="name" type="text">
                    </div>
                    <div class="col-md-6 col-sm-12 num--inset input--mask input--mask--required required js-phone">
                        <div class="input-country">
                            <select class="styler js-value">
                                <option data-mask="(99) 999-99-99" data-value="(99) 999-99-99" data-placeholder="(__) ___-__-__" data-img="/img/belarus.svg">+375</option>
                                <option data-mask="(999) 999-99-99" data-value="(999) 999-99-99" data-placeholder="(___) ___-__-__" data-img="/img/russia.svg">+7</option>
                                <option class="no-mask">Другая</option>
                            </select>
                            <input class="form-control phone input--main js-value" type="tel" data-mask="(99) 999-99-99" data-placeholder="(__) ___-__-__" placeholder="(__) ___-__-__">
                            <input class="input--hidden" name="phone" type="tel">
                        </div>
                    </div>
                </div>
            </div>

            <div class="form-group">
                <textarea placeholder="Укажите предпочтительное время" rows="2" id="message" class="message form-control teatarea-consultation" name="message" cols="50"></textarea>
            </div>
            <div class="form-group required--check">
                <input id="test-checkbox" class="styler" name="personal_data" type="checkbox">
                <label for="test-checkbox">Я согласен(а) с условиями обработки <a style="color: #8e9b6d;" href="/pages/usloviya-obrabotki" target="_blank">персональных данных</a>.</label>
            </div>
{{--            <input class="btn-green required--sbmt js-button-replace" style="padding: 19px 60px;" type="submit" value="Записаться на экскурсию">--}}
            <input class="form-control" type="text" name="uncommon_field">
            <button class="btn-green required--sbmt js-button-replace w-100" style="padding: 19px 60px;" type="submit" value="Записаться на экскурсию">Записаться на экскурсию</button>
            @include('index.layouts.messengers_promo', ['popup' => true])
            </form>
        </div>
    </div>
</div>

<div class="modal fade" id="modal-viewing-cost" tabindex="-1" role="dialog">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                <svg>
                    <use xlink:href="{{ asset('assets/index/img/vector.svg#close') }}"></use>
                </svg>
            </button>
            <div class="modal__title">
                Получить консультацию
            </div>
            <div class="modal__subtitle">
                В ближайшее время с вами свяжется наш менеджер и ответит на все ваши вопросы.
            </div>
            <form class="form _form" action="{{ route('index.user.request.store') }}" method="POST" data-layer="send_excursion">
            
            <div class="input-wrapper">
                <div class="row">
                    <div class="col-md-6 col-sm-12 required--input" style="margin-bottom: 1rem;">
                        <input type="hidden" name="formData" value="Записаться на экскурсию">
                        <input placeholder="Представьтесь, пожалуйста" class="name form-control input-consultation" name="name" type="text">
                    </div>
                    <div class="col-md-6 col-sm-12 num--inset input--mask input--mask--required required js-phone">
                        <div class="input-country">
                            <select class="styler js-value">
                                <option data-mask="(99) 999-99-99" data-value="(99) 999-99-99" data-placeholder="(__) ___-__-__" data-img="/img/belarus.svg">+375</option>
                                <option data-mask="(999) 999-99-99" data-value="(999) 999-99-99" data-placeholder="(___) ___-__-__" data-img="/img/russia.svg">+7</option>
                                <option class="no-mask">Другая</option>
                            </select>
                            <input class="form-control phone input--main js-value" type="tel" data-mask="(99) 999-99-99" data-placeholder="(__) ___-__-__" placeholder="(__) ___-__-__">
                            <input class="input--hidden" name="phone" type="tel">
                        </div>
                    </div>
                </div>
            </div>

            <div class="form-group">
                <textarea placeholder="Укажите предпочтительное время" rows="2" id="message" class="message form-control teatarea-consultation" name="message" cols="50"></textarea>
            </div>
            <div class="form-group required--check">
                <input id="test-checkbox" class="styler" name="personal_data" type="checkbox">
                <label for="test-checkbox">Я согласен(а) с условиями обработки <a style="color: #8e9b6d;" href="/pages/usloviya-obrabotki" target="_blank">персональных данных</a>.</label>
            </div>
{{--            <input class="btn-green required--sbmt js-button-replace" style="padding: 19px 60px;" type="submit" value="Получить консультацию">--}}
            <input class="form-control" type="text" name="uncommon_field">
            <button class="btn-green required--sbmt js-button-replace w-100" style="padding: 19px 60px;" type="submit" value="Получить консультацию">Получить консультацию</button>
            @include('index.layouts.messengers_promo', ['popup' => true])
            </form>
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
                 <form class="_form" action="{{ route('index.user.request.store') }}" method="POST" data-layer="order_call">
                
                    <div class="input-wrapper">
                        <input type="hidden" name="formData" value="Заказать звонок">
                        <div class="row">
                            <div class="col-md-6 col-sm-12 required--input" style="margin-bottom: 1rem;">
                                <input placeholder="Ваше имя" class="form-control input-consultation" name="name" type="text">
                            </div>
                            <div class="col-md-6 col-sm-12 num--inset input--mask input--mask--required required js-phone" style="margin-bottom: 1rem;">
                                <div class="input-country">
                                    <select class="styler js-value">
                                        <option data-mask="(99) 999-99-99" data-value="(99) 999-99-99" data-placeholder="(__) ___-__-__" data-img="/img/belarus.svg">+375</option>
                                        <option data-mask="(999) 999-99-99" data-value="(999) 999-99-99" data-placeholder="(___) ___-__-__" data-img="/img/russia.svg">+7</option>
                                        <option class="no-mask">Другая</option>
                                    </select>
                                    <input class="form-control phone input--main js-value" type="tel" data-mask="(99) 999-99-99" data-placeholder="(__) ___-__-__" placeholder="(__) ___-__-__">
                                   
                                    <input class="input--hidden" name="phone" type="tel">
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <div class="form-group required--check">
                        <input id="test-checkbox" class="styler" name="personal_data" type="checkbox">
                        <label for="test-checkbox">Я согласен(а) с условиями обработки <a style="color: #8e9b6d;" href="/pages/usloviya-obrabotki" target="_blank">персональных данных</a>.</label>
                    </div>

{{--                    <input class="btn-green required--sbmt js-button-replace" style="padding: 19px 60px;" type="submit" value="Оставить заявку">--}}
                     <input class="form-control" type="text" name="uncommon_field">
                     <button class="btn-green required--sbmt js-button-replace w-100" style="padding: 19px 60px;" type="submit">Оставить заявку</button>
                    @include('index.layouts.messengers_promo', ['popup' => true])
                </form>
        </div>
    </div>
</div>

<div class="modal fade" id="modal-credit" tabindex="-1" role="dialog">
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
             <form class="js-form-ajax js-form-modal" action="{{ route('index.user.request.store') }}" method="POST" data-layer="send_credit">
            
            <div class="input-wrapper">
                <input type="hidden" name="formData" value="Заказать звонок">
                <div class="row">
                    <div class="col-md-6 col-sm-12 required--input" style="margin-bottom: 1rem;">
                        <input placeholder="Ваше имя" class="form-control input-consultation" name="name" type="text">
                    </div>
                    <div class="col-md-6 col-sm-12 num--inset input--mask input--mask--required required js-phone" style="margin-bottom: 1rem;">
                        <div class="input-country">
                            <select class="styler js-value">
                                <option data-mask="(99) 999-99-99" data-value="(99) 999-99-99" data-placeholder="(__) ___-__-__" data-img="/img/belarus.svg">+375</option>
                                <option data-mask="(999) 999-99-99" data-value="(999) 999-99-99" data-placeholder="(___) ___-__-__" data-img="/img/russia.svg">+7</option>
                                <option class="no-mask">Другая</option>
                            </select>
                            <input class="form-control phone input--main js-value" type="tel" data-mask="(99) 999-99-99" data-placeholder="(__) ___-__-__" placeholder="(__) ___-__-__">
                            <input class="input--hidden" name="phone" type="tel">
                        </div>
                    </div>
                </div>
            </div>
            <div class="form-group required--check">
                <input id="test-checkbox" class="styler" name="personal_data" type="checkbox">
                <label for="test-checkbox">Я согласен(а) с условиями обработки <a style="color: #8e9b6d;" href="/pages/usloviya-obrabotki" target="_blank">персональных данных</a>.</label>
            </div>
            <input class="form-control" type="text" name="uncommon_field">
            <input class="btn-green required--sbmt js-button-replace" style="padding: 19px 60px;" type="submit" value="Оставить заявку">
            @include('index.layouts.messengers_promo', ['popup' => true])
            </form>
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

            <form class="form _form" action="{{ route('index.user.request.store') }}" method="POST" data-layer="send_excursion">
            
            <div class="input-wrapper">
                <div class="row">
                    <div class="col-md-6 col-sm-12 required--input" style="margin-bottom: 1rem;">
                        <input type="hidden" name="formData" value="Записаться на индивидуальную экскурсию">
                        <input placeholder="Представьтесь, пожалуйста" class="name form-control input-consultation" name="name" type="text">
                    </div>
                    <div class="col-md-6 col-sm-12 num--inset input--mask input--mask--required required js-phone">
                        <div class="input-country">
                            <select class="styler js-value">
                                <option data-mask="(99) 999-99-99" data-value="(99) 999-99-99" data-placeholder="(__) ___-__-__" data-img="/img/belarus.svg">+375</option>
                                <option data-mask="(999) 999-99-99" data-value="(999) 999-99-99" data-placeholder="(___) ___-__-__" data-img="/img/russia.svg">+7</option>
                                <option class="no-mask">Другая</option>
                            </select>
                            <input class="form-control" type="text" name="uncommon_field">
                            <input class="form-control phone input--main js-value" type="tel" data-mask="(99) 999-99-99" data-placeholder="(__) ___-__-__" placeholder="(__) ___-__-__">
                            <input class="input--hidden" name="phone" type="tel">
                        </div>
                    </div>
                </div>
            </div>

            <div class="form-group">
                <textarea placeholder="Укажите предпочтительное время" rows="2" id="message" class="message form-control teatarea-consultation" name="message" cols="50"></textarea>
            </div>
            <div class="form-group required--check">
                <input id="test-checkbox" class="styler" name="personal_data" type="checkbox">
                <label for="test-checkbox">Я согласен(а) с условиями обработки <a style="color: #8e9b6d;" href="/pages/usloviya-obrabotki" target="_blank">персональных данных</a>.</label>
            </div>
{{--            <input class="btn-green required--sbmt js-button-replace" style="padding: 19px 60px;" type="submit" value="Записаться на экскурсию">--}}
            <input class="form-control" type="text" name="uncommon_field">
            <button class="btn-green required--sbmt js-button-replace w-100" style="padding: 19px 60px;" type="submit" value="Записаться на экскурсию">Записаться на экскурсию</button>
            @include('index.layouts.messengers_promo', ['popup' => true])
            </form>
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

            <form class="form js-form-ajax" action="{{ route('index.user.request.store') }}" method="POST" data-layer="send_excursion">
            
            <div class="input-wrapper">
                <div class="row">
                    <div class="col-md-6 col-sm-12 required--input" style="margin-bottom: 1rem;">
                        <input type="hidden" name="formData" value="Записаться на групповую экскурсию">
                        <input placeholder="Представьтесь, пожалуйста" class="name form-control input-consultation" name="name" type="text">
                    </div>
                    <div class="col-md-6 col-sm-12 num--inset input--mask input--mask--required required js-phone">
                        <div class="input-country">
                            <select class="styler js-value">
                                <option data-mask="(99) 999-99-99" data-value="(99) 999-99-99" data-placeholder="(__) ___-__-__" data-img="/img/belarus.svg">+375</option>
                                <option data-mask="(999) 999-99-99" data-value="(999) 999-99-99" data-placeholder="(___) ___-__-__" data-img="/img/russia.svg">+7</option>
                                <option class="no-mask">Другая</option>
                            </select>
                            <input class="form-control phone input--main js-value" type="tel" data-mask="(99) 999-99-99" data-placeholder="(__) ___-__-__" placeholder="(__) ___-__-__">
                            <input class="input--hidden" name="phone" type="tel">
                        </div>
                    </div>
                </div>
            </div>

            <div class="form-group">
                <textarea placeholder="Укажите предпочтительное время" rows="2" id="message" class="message form-control teatarea-consultation" name="message" cols="50"></textarea>
            </div>
            <div class="form-group required--check">
                <input id="test-checkbox" class="styler" name="personal_data" type="checkbox">
                <label for="test-checkbox">Я согласен(а) с условиями обработки <a style="color: #8e9b6d;" href="/pages/usloviya-obrabotki" target="_blank">персональных данных</a>.</label>
            </div>
            <input class="form-control" type="text" name="uncommon_field">
            <input class="btn-green required--sbmt js-button-replace" style="padding: 19px 60px;" type="submit" value="Записаться на экскурсию">
            @include('index.layouts.messengers_promo', ['popup' => true])
            </form>
        </div>
    </div>
</div>

<div class="modal fade" id="modal-online_consultation" tabindex="-1" role="dialog">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                <svg>
                    <use xlink:href="{{ asset('assets/index/img/vector.svg#close') }}"></use>
                </svg>
            </button>
            <div class="modal__title">
                Записаться на онлайн-консультацию
            </div>
            <div class="modal__subtitle">
                В ближайшее время с вами свяжется наш менеджер и ответит на все ваши вопросы.
            </div>
             <form class="form js-form-ajax" action="{{ route('index.user.request.store') }}" method="POST" data-layer="send_consultation">
            
            <div class="input-wrapper">
                <div class="row">
                    <div class="col-md-6 col-sm-12 required--input" style="margin-bottom: 1rem;">
                        <input type="hidden" name="formData" value="Записаться на онлайн-консультацию">
					   <input placeholder="Представьтесь, пожалуйста" class="name form-control input-consultation" name="name" type="text">
                    </div>
                    <div class="col-md-6 col-sm-12 num--inset input--mask input--mask--required required js-phone">
                        <div class="input-country">
                            <select class="styler js-value">
                                <option data-mask="(99) 999-99-99" data-value="(99) 999-99-99" data-placeholder="(__) ___-__-__" data-img="/img/belarus.svg">+375</option>
                                <option data-mask="(999) 999-99-99" data-value="(999) 999-99-99" data-placeholder="(___) ___-__-__" data-img="/img/russia.svg">+7</option>
                                <option class="no-mask">Другая</option>
                            </select>
                            <input class="form-control phone input--main js-value" type="tel" data-mask="(99) 999-99-99" data-placeholder="(__) ___-__-__" placeholder="(__) ___-__-__">
                            <input class="input--hidden" name="phone" type="tel">
                        </div>
                    </div>
                </div>
            </div>

            <div class="form-group">
                <textarea placeholder="Укажите предпочтительное время" rows="2" id="message" class="message form-control teatarea-consultation" name="message" cols="50"></textarea>
            </div>
            <div class="form-group required--check">
                <input id="test-checkbox" class="styler" name="personal_data" type="checkbox">
                <label for="test-checkbox">Я согласен(а) с условиями обработки <a style="color: #8e9b6d;" href="/pages/usloviya-obrabotki" target="_blank">персональных данных</a>.</label>
            </div>
            <input class="form-control" type="text" name="uncommon_field">
            <input class="btn-green required--sbmt js-button-replace" style="padding: 19px 60px;" type="submit" value="Записаться на экскурсию">
            @include('index.layouts.messengers_promo', ['popup' => true])
            </form>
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
                Получить консультацию
            </div>
            <div class="modal__subtitle">
                В ближайшее время с вами свяжется наш менеджер и ответит на все ваши вопросы.
            </div>

            <form class="form _form" action="{{ route('index.user.request.store') }}" method="POST" data-layer="send_price">
            
            <div class="input-wrapper">
                <div class="row">
                    <div class="col-md-6 col-sm-12 required--input" style="margin-bottom: 1rem;">
                        <input type="hidden" name="formData" value="Получить консультацию">
                        <input placeholder="Представьтесь, пожалуйста" class="name form-control input-consultation" name="name" type="text">
                    </div>
                    <div class="col-md-6 col-sm-12 num--inset input--mask input--mask--required required js-phone">
                        <div class="input-country">
                            <select class="styler js-value">
                                <option data-mask="(99) 999-99-99" data-value="(99) 999-99-99" data-placeholder="(__) ___-__-__" data-img="/img/belarus.svg">+375</option>
                                <option data-mask="(999) 999-99-99" data-value="(999) 999-99-99" data-placeholder="(___) ___-__-__" data-img="/img/russia.svg">+7</option>
                                <option class="no-mask">Другая</option>
                            </select>
                            <input class="form-control phone input--main js-value" type="tel" data-mask="(99) 999-99-99" data-placeholder="(__) ___-__-__" placeholder="(__) ___-__-__">
                            <input class="input--hidden" name="phone" type="tel">
                        </div>
                    </div>
                </div>
            </div>
            <div class="form-group required--check">
                <input id="test-checkbox" class="styler" name="personal_data" type="checkbox">
                <label for="test-checkbox">Я согласен(а) с условиями обработки <a style="color: #8e9b6d;" href="/pages/usloviya-obrabotki" target="_blank">персональных данных</a>.</label>
            </div>
            <input class="form-control" type="text" name="uncommon_field">
            <button class="btn-green required--sbmt js-button-replace w-100" style="padding: 19px 60px;" type="submit" value="Оставить заявку">Оставить заявку</button>
{{--            <input class="btn-green required--sbmt js-button-replace" style="padding: 19px 60px;" type="submit" value="Оставить заявку">--}}
            @include('index.layouts.messengers_promo', ['popup' => true])
            </form>
        </div>
    </div>
</div>

<div class="modal fade" id="modal-carplace-request" tabindex="-1" role="dialog">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                <svg>
                    <use xlink:href="{{ asset('assets/index/img/vector.svg#close') }}"></use>
                </svg>
            </button>
            <div class="modal__title">
                Получить консультацию
            </div>
            <div class="modal__subtitle">
                В ближайшее время с вами свяжется наш менеджер и ответит на все ваши вопросы.
            </div>

            <form class="form _form" action="{{ route('index.user.request.store') }}" method="POST" data-layer="send_price">
            
            <div class="input-wrapper">
                <div class="row">
                    <div class="col-md-6 col-sm-12 required--input" style="margin-bottom: 1rem;">
                        <input type="hidden" name="formData" value="Получить консультацию">
                        <input placeholder="Представьтесь, пожалуйста" class="name form-control input-consultation" name="name" type="text">
                    </div>
                    <div class="col-md-6 col-sm-12 num--inset input--mask input--mask--required required js-phone">
                        <div class="input-country">
                            <select class="styler js-value">
                                <option data-mask="(99) 999-99-99" data-value="(99) 999-99-99" data-placeholder="(__) ___-__-__" data-img="/img/belarus.svg">+375</option>
                                <option data-mask="(999) 999-99-99" data-value="(999) 999-99-99" data-placeholder="(___) ___-__-__" data-img="/img/russia.svg">+7</option>
                                <option class="no-mask">Другая</option>
                            </select>
                            <input class="form-control phone input--main js-value" type="tel" data-mask="(99) 999-99-99" data-placeholder="(__) ___-__-__" placeholder="(__) ___-__-__">
                            <input class="input--hidden" name="phone" type="tel">
                        </div>
                    </div>
                </div>
            </div>
            <div class="form-group required--check">
                <input id="test-checkbox" class="styler" name="personal_data" type="checkbox">
                <label for="test-checkbox">Я согласен(а) с условиями обработки <a style="color: #8e9b6d;" href="/pages/usloviya-obrabotki" target="_blank">персональных данных</a>.</label>
            </div>
            <input type="hidden" name="message">
            <input type="hidden" name="formData">
            <input class="form-control" type="text" name="uncommon_field">
            <button class="btn-green required--sbmt js-button-replace w-100" style="padding: 19px 60px;" type="submit" value="Оставить заявку">Оставить заявку</button>
{{--            <input class="btn-green required--sbmt js-button-replace" style="padding: 19px 60px;" type="submit" value="Оставить заявку">--}}
            @include('index.layouts.messengers_promo', ['popup' => true])
            </form>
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
                Спасибо, ваша заявка получена
            </div>
            <div class="modal__subtitle">
                В ближайшее время с вами свяжется наш специалист.
            </div>
        </div>
    </div>
</div>



{{--<button class="phone-modal" data-toggle="modal" data-target="#modal-call">
    <svg width="28" height="28">
        <use xlink:href="{{ asset('assets/index/img/vector.svg#phone-modal') }}"></use>
</svg>
</button>--}}

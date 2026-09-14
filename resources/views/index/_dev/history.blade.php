@extends('index.root')

@section('pageTitle', 'awards')

@section('content')
    @auth
        <!-- <a href="#" data-toggle="modal" data-target="#submit_application" class="open-submit-application" style="margin-top: 100px; display: inline-block">Popup</a> -->
        @include('index.components.popups.auto-callback')

        <section class="history">
            <div class="container">
                <div class="dots-block history__dots-top"></div>
                <div class="dots-block history__dots-bottom"></div>
                <h2 class="title">ИСТОРИИ ЗЕЛЕНОЙ ГАВАНИ</h2>
                <div class="history__slider slider horizontal-slider-content">
                    <div class="horizontal-slider-content__item">
                        <img src="https://placehold.co/970x560">
                        <div class="horizontal-slider-content__content">
                            <p class="history-slider__content-top">АНТОН И АННА:</p>
                            <p class="history-slider__content-bottom">ЗЕЛЕНАЯ ГАВАНЬ – ЭТО МЕСТО, ГДЕ МЫ СРАЗУ ПОЧУВСТВОВАЛИ СЕБЯ ДОМА.</p>
                        </div>
                    </div>
                    <div class="horizontal-slider-content__item">
                        <img src="https://placehold.co/970x560">
                        <div class="horizontal-slider-content__content">
                            <p class="history-slider__content-top">АНТОН И АННА:</p>
                            <p class="history-slider__content-bottom">ЗЕЛЕНАЯ ГАВАНЬ – ЭТО МЕСТО, ГДЕ МЫ СРАЗУ ПОЧУВСТВОВАЛИ СЕБЯ ДОМА.</p>
                        </div>
                    </div>
                    <div class="horizontal-slider-content__item">
                        <img src="https://placehold.co/970x560">
                        <div class="horizontal-slider-content__content">
                            <p class="history-slider__content-top">АНТОН И АННА:</p>
                            <p class="history-slider__content-bottom">ЗЕЛЕНАЯ ГАВАНЬ – ЭТО МЕСТО, ГДЕ МЫ СРАЗУ ПОЧУВСТВОВАЛИ СЕБЯ ДОМА.</p>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <section class="history-card">
            <div class="container">
                <div class="label-subcaption label-subcaption_yellow history-card__subcaption">АНТОН И АННА:</div>
                <h2 class="title">ЗЕЛЕНАЯ ГАВАНЬ – ЭТО МЕСТО, ГДЕ МЫ СРАЗУ ПОЧУВСТВОВАЛИ СЕБЯ ДОМА.</h2>
                <section class="section-content history-card__section-content">
                    <div class="dots-block section-content__dots-top"></div>
                    <div class="section-content__grid">
                        <img src="https://placehold.co/270x270">
                        <div class="section-content__col">
                            <p>Молодая семья из Бреста, Анна и Антон, еще в студенческие годы мечтали о том, чтобы жить в таунхаусе, объединяющем в себе плюсы городской квартиры и загородного жилого дома. С течением времени мечта стала целью.
                                «‎Зелёная Гавань – это место, где мы сразу почувствовали себя дома. Первый раз мы познакомились с кварталом 3 года назад на экскурсии, – тогда здесь были только коттеджи, лайнхаусы и таунхаусы, – и нам хотелось возвращаться сюда снова и снова»,
                                – вспоминают жители.  Анна и Антон постоянно наблюдали за строительством: у них вызвало восхищение, как архитекторы вписывают жилые дома в окружение природы.  «‎Таунхаус 3.3.1 запал нам в душу, и судьба подсказывала, что именно этот таунхаус будет нашим.
                                Он был на брони, но спустя пару дней после нашего обращения, по счастливому стечению обстоятельств, все-таки нам удалось забронировать его, а уже спустя неделю подписать договор».  Недавно новые жители Зеленой Гавани сыграли свадьбу, и с переездом планируют завести собаку – таунхаус располагает к этому.
                                «Мы очень счастливы, что будем жить в лесу с городским комфортом», – делится пара.  Антон и Анна надеются, что уже 1 января вместе с родителями они смогут выпить шампанское в своём новом доме.</p>
                        </div>
                    </div>
                </section>
            </div>
        </section>

        <section class="content-section">
            <div class="container">
                <div class="dots-block content-section__dots"></div>
                <div class="wide__slider slider horizontal-slider">
                    <div class="horizontal-slider__item">
                        <img src="https://placehold.co/870x420" alt="">
                    </div>
                    <div class="horizontal-slider__item">
                        <img src="https://placehold.co/870x420" alt="">
                    </div>
                    <div class="horizontal-slider__item">
                        <img src="https://placehold.co/870x420" alt="">
                    </div>
                </div>
            </div>
        </section>

        <section class="content-wrap content-wrap_pb">
            <div class="container">
                <div class="b-awards">
                    <div class="row">
                        <div class="col-12 col-md-4 b-awards__top-col">
                            <p class="b-awards__top-subtitle">Награды</p>
                            <div class="subtitle b-awards__subtitle">Мы выйграли награды в номинациях</div>
                        </div>
                        <div class="col-12 col-md-8">
                            <div class="b-awards-list">
                                <div class="b-awards-list__item">
                                    <img class="b-awards-list__img" src="https://zelgavan.by/assets/index/img/award-big.png">
                                </div>
                                <div class="b-awards-list__item">
                                    <img class="b-awards-list__img" src="https://zelgavan.by/assets/index/img/awards_residetial_1.png">
                                </div>
                                <div class="b-awards-list__item">
                                    <img class="b-awards-list__img" src="https://zelgavan.by/assets/index/img/awards_residential_2.png">
                                </div>
                                <div class="b-awards-list__item">
                                    <img class="b-awards-list__img" src="https://zelgavan.by/assets/index/img/awards_winner_1.png">
                                </div>
                                <div class="b-awards-list__item">
                                    <img class="b-awards-list__img" src="https://zelgavan.by/assets/index/img/awards_winner_2.png">
                                </div>
                                <div class="b-awards-list__item">
                                    <img class="b-awards-list__img" src="https://zelgavan.by/assets/index/img/awards_winner_3.png">
                                </div>
                                <div class="b-awards-list__item">
                                    <img class="b-awards-list__img" src="https://zelgavan.by/assets/index/img/awards_winner_4.png">
                                </div>
                                <div class="b-awards-list__item">
                                    <img class="b-awards-list__img" src="https://zelgavan.by/assets/index/img/awards_apartment.png">
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

            </div>

        </section>



        @include('index.components.forms.form-name-phone')
    @endauth
@endsection
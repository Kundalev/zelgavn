@extends('index.root')

@section('content')
    <section class="one-new">
        <div class="container">
            <h1 class="title">
                {{ $purchaseTerm->title }}
            </h1>
            @if($purchaseTerm->image)
                <div class="one-new__img" style="width: 100%">
                    <div class="dots-block"></div>
                    <img src="{{ optional($purchaseTerm->image)->getUrl('index') }}" alt="">
                </div>
            @endif
            <div class="one-new__content">
                <div class="subtitle">
                    {!! $purchaseTerm->short_content !!}
                </div>
                <div class="one-new__text">
                    {!! $purchaseTerm->content !!}
                </div>
            </div>
        </div>
    </section>

    @if($purchaseTerm->bankOffers->isNotEmpty());
    <section class="bank-offers">
        <div class="container">
            <h2 class="title">
                Предложения банков
            </h2>
            <div class="accordion" id="offers">
                @foreach($purchaseTerm->bankOffers as $bankOffer)
                    <div class="accordion__item item">
                        <div class="item__head collapsed" id="heading{{ $loop->iteration }}" data-toggle="collapse" data-target="#offer{{ $loop->iteration }}"
                             aria-expanded="false" aria-controls="offer1">
                            <div class="item__bank">
                                @if($bankOffer->image));
                                    <img src="{{ optional($bankOffer->image)->getUrl('index') }}" alt="">
                                @endif
                                {{ $bankOffer->title }}
                            </div>
                            <div class="item__term">
                                <div class="item__subtitle">Срок</div>
                                {{ $bankOffer->term }}
                            </div>
                            <div class="item__rate">
                                <div class="item__subtitle">Ставка</div>
                                {{ $bankOffer->rate }}
                            </div>
                            <div class="item__site">
                                <div class="item__subtitle">Сайт банка</div>
                                <a href="{{ $bankOffer->site_url }}" target="_blank" rel="nofollow">{{ $bankOffer->site_name }}</a>
                            </div>
                        </div>
                        <div id="offer{{ $loop->iteration }}" class="item__content collapse" aria-labelledby="heading{{
                        $loop->iteration }}" data-parent="#offers">
                            <table class="item__table">
                                @foreach($bankOffer->custom_attributes->details as $name => $value)
                                    <tr>
                                        <td>{{ $name }}</td>
                                        <td>{{ $value }}</td>
                                    </tr>
                                @endforeach
                                <tr>
                                    <td colspan="2">
                                        <a href="#" data-toggle="modal" data-target="#modal-credit" class="btn-green">
                                            Оставить заявку
                                        </a>
                                    </td>
                                </tr>
                            </table>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>
    @endif

    @include('index.components.forms.form-name-phone')
@endsection

@extends('index.root')

@section('pageTitle', 'Условия покупки')

@section('content')
    <section class="purchase-terms">
        <div class="container">
            <h1 class="title">
                Условия покупки
            </h1>
            @include('index.components.purchase-terms')

            <h2 class="title">
                {{ $textComponent->custom_attributes->title }}
            </h2>
            <div class="one-new__content">
                <div class="one-new__text">
                    {!! $textComponent->custom_attributes->content !!}
                </div>
            </div>
        </div>
    </section>

    @include('index.components.forms.form-name-phone')

@endsection

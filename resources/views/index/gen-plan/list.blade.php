@extends('index.root')

@section('pageTitle', 'Генплан')

@section('content')
    <section class="genplan-list">
        <div class="container">
            <div class="houses-top">
                <h1 class="main-title">
                    Генплан
                </h1>
                <div class="view">
                    <div class="item">
                        <a href="#">
                            <svg height="24" width="14" viewBox="0 0 20 20">
                                <use xlink:href="../assets/index/img/vector.svg#location"></use>
                            </svg>
                            <span class="item__text">На карте</span>
                        </a>
                    </div>
                    <div class="item item_active">
                        <a href="#">
                            <svg height="24" width="24">
                                <use xlink:href="../assets/index/img/vector.svg#list"></use>
                            </svg>
                            <span class="item__text">Список</span>
                        </a>
                    </div>
                </div>
            </div>
        </div>
        <div class="genplan-list__main">
            <div class="container">
                <div class="genplan-list__inner">
                    @include('index.gen-plan.components.list-filter')
                    <div class="genplan-list__houses" id="genplan-list">
                        @include('index.gen-plan.components.list-houses')
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection


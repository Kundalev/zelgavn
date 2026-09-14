@extends('index.root')

@section('pageTitle', 'Фасад')

@section('content')
    <section class="house-list">
        <div class="container">
            @include('index.gen-plan.components.houses-top')
            <div class="house-list__inner">
                @foreach($genPlanObjects as $genPlanObject)
                    <a href="{{ route('index.gen-plan.object', ['slug' => $genPlanObject->slug]) }}" class="item">
                        <div>
                            @foreach($genPlanObject->images->take(1) as $image)
                                <img src="{{ optional($image)->getUrl('gen-plan-list') }}" alt="">
                            @endforeach
                        </div>
                        <div class="item__top">
                            <div class="item__name">
                                {{ $genPlanObject->title }}
                            </div>
                        </div>
                        <div class="item__bottom">
                            <table>
                                @foreach($genPlanObject->custom_attributes->specifications as $name => $value)
                                    <tr>
                                        <td>{{ $name }}</td>
                                        <td>{{ $value }}</td>
                                    </tr>
                                @endforeach
                            </table>
                        </div>
                    </a>
                @endforeach
            </div>
        </div>
    </section>

@endsection

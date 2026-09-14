@foreach($genPlanObjects as $genPlanObject)
    <a href="{{ route('index.gen-plan.object', ['slug' => $genPlanObject->slug]) }}" class="item">
        <div class="item__slider">
            @foreach($genPlanObject->images->take(1) as $image)
                <img src="{{ optional($image)->getUrl('genplan-list') }}" alt="">
            @endforeach
        </div>
        <div class="item__content">
            <div class="item__top">
                <div class="item__left">
                    <div class="item__address">
                        {{ $genPlanObject->title }}
                    </div>
                </div>
                <div class="item__type">{{ optional($genPlanObject->genPlanCategory)->title }}</div>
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
        </div>
    </a>
@endforeach


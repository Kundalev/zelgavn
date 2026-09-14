<div class="map-scroll">
    <img id='image-map-facade' class="house-fasad__img" src="{{ optional($schema->image)->getUrl() }}" alt="">
    <svg class="map" data-mobile-prevent-click="true">
        <defs>
            @if($infrastructureTypes)
                @foreach($infrastructureTypes as $key => $infrastructureTitle)
                    <pattern id="map-{{ $key }}" x="0%" y="0%" height="100%" width="100%" viewBox="0 0 24 24">
                        <image x="0%" y="0%" width="24" height="24" xlink:href="/img/map-{{ $key }}.svg"></image>
                    </pattern>
                @endforeach
            @endif
    {{--        <pattern id="map-cafe" x="0%" y="0%" height="100%" width="100%" viewBox="0 0 24 24">--}}
    {{--            <image x="0%" y="0%" width="24" height="24" xlink:href="/img/map-cafe.svg"></image>--}}
    {{--        </pattern>--}}
    {{--        <pattern id="map-gym" x="0%" y="0%" height="100%" width="100%" viewBox="0 0 24 24">--}}
    {{--            <image x="0%" y="0%" width="24" height="24" xlink:href="/img/map-gym.svg"></image>--}}
    {{--        </pattern>--}}
    {{--        <pattern id="map-health" x="0%" y="0%" height="100%" width="100%" viewBox="0 0 24 24">--}}
    {{--            <image x="0%" y="0%" width="24" height="24" xlink:href="/img/map-health.svg"></image>--}}
    {{--        </pattern>--}}
    {{--        <pattern id="map-edu" x="0%" y="0%" height="100%" width="100%" viewBox="0 0 24 24">--}}
    {{--            <image x="0%" y="0%" width="24" height="24" xlink:href="/img/map-edu.svg"></image>--}}
    {{--        </pattern>--}}
    {{--        <pattern id="map-kid" x="0%" y="0%" height="100%" width="100%" viewBox="0 0 24 24">--}}
    {{--            <image x="0%" y="0%" width="24" height="24" xlink:href="/img/map-kid.svg"></image>--}}
    {{--        </pattern>--}}
    {{--        <pattern id="map-game" x="0%" y="0%" height="100%" width="100%" viewBox="0 0 24 24">--}}
    {{--            <image x="0%" y="0%" width="24" height="24" xlink:href="/img/map-game.svg"></image>--}}
    {{--        </pattern>--}}
    {{--        <pattern id="map-list" x="0%" y="0%" height="100%" width="100%" viewBox="0 0 24 24">--}}
    {{--            <image x="0%" y="0%" width="24" height="24" xlink:href="/img/map-list.svg"></image>--}}
    {{--        </pattern>        --}}
        </defs>    
        @php($counter = 1)
        @foreach($schema->coordinatesCircles() as $coordinatesCircles)
            @foreach($coordinatesCircles as $coordinatesCircle)
                <circle data-cx-real="{{$coordinatesCircle['x']}}" data-cy-real="{{$coordinatesCircle['y']}}" data-map-id="{{$counter}}" r="5" class="image-mapper-point d-none"></circle>
            @endforeach
            @php($counter++)
        @endforeach
        @foreach($schema->genPlanRelationSchemeTypes as $schemeType)
            @if($schemeType->genplanschemeable_type == 'App\Models\HousType')
                    <a {!!  $schemeType->genplanschemeable->is_disabled ? '' : 'href="'.$schemeType->genplanschemeable->showlink().'"' !!} class="js-load-genplan-houstype" data-id="{{ $schemeType->genplanschemeable->id }}">
                        <polygon
                            data-tooltip-class="tooltip-house"
                            data-tooltip='<div class="custom-tooltip-house tooltip-loading"></div>'

                            data-position="static-house"
                            data-polygon-id="{{$loop->iteration}}"
                            data-filter-id="{{ $schemeType->genplanschemeable->getRealityTypeId() }}"
                            points=""
                            class="js-polygon polygon-{{ $schemeType->genplanschemeable->getRealityTypeId() }} filter-act"
                            alt=""
                        />
                    </a>
            @elseif($schemeType->genplanschemeable_type == 'App\Models\Infrastructure')
                <a class="map-place-item">
                    <circle 
                        class="js-circle" 
                        cx="0"
                        cy="0"
                        r="12"
                        fill="url(#map-{{ optional($schemeType->genplanschemeable->custom_attributes)->type }})"
                        data-filter-id="places_{{ optional($schemeType->genplanschemeable->custom_attributes)->type }}"
                        data-polygon-id="{{$loop->iteration}}"
                        data-tooltip-class="custom-tooltip-sm"
                        data-tooltip="<span>{{ $schemeType->genplanschemeable->title }}</span>"
                        data-position="center">
                    </circle>
                </a>                
            @elseif($schemeType->genplanschemeable_type == 'App\Models\GenPlanLink' && $schemeType->genplanschemeable->custom_attributes->title)
                {{--ссылка с названием--}}
                <a href="{{ $schemeType->showlink() }}">
                    <polygon data-polygon-id="{{$loop->iteration}}"
                        points=""
                        class="js-polygon"
                        alt=""
                        data-img="{{ optional($schemeType->genplanschemeable->image)->getUrl('house-info') }}"
                        data-desc="{{ $schemeType->genplanschemeable->title }}"
                        data-gradient="0deg, rgba(119, 255, 165, 0.4), rgba(119, 255, 165, 0.4)"
                        data-tooltip-class="custom-tooltip-sm"
                        data-position="center"
                        data-tooltip="<span>{{ $schemeType->genplanschemeable->custom_attributes->title }}</span>"
                    />
                </a>
            @else
                <a href="{{ $schemeType->showlink() }}">
                    <polygon data-polygon-id="{{$loop->iteration}}"
                        points=""
                        class="js-polygon"
                        alt=""
                        data-img="{{ optional($schemeType->genplanschemeable->image)->getUrl('house-info') }}"
                        data-desc="{{ $schemeType->genplanschemeable->title }}"
                        data-gradient="0deg, rgba(0, 0, 0, 0.6), rgba(0, 0, 0, 0.6)"
                       @if($schemeType->genplanschemeable->id == 5)
                           data-status="Застроено"
    {{--                       data-caption="застроенный в 2021"--}}
                       @endif
                    />
                </a>
            @endif
        @endforeach
    </svg>

    @foreach($schema->genPlanRelationSchemeTypes as $schemeType)
        @if($schemeType->genplanschemeable_type == 'App\Models\HousType')
        @elseif($schemeType->genplanschemeable_type == 'App\Models\Infrastructure')
        @elseif($schemeType->genplanschemeable_type == 'App\Models\GenPlanLink' && $schemeType->genplanschemeable->custom_attributes->title)
        @else
            <div class="tooltip-house-short" data-trigger-hover="true" data-static-show-tooltip="true" style="display: none;" data-id="{{$loop->iteration}}">
                <span class="custom-tooltip-house__top-title">{!! str_replace(' "', '<br>"', $schemeType->genplanschemeable->title) !!}</span>
                <a class="custom-tooltip-house__btn-link" href="{{ $schemeType->showlink() }}">Подробнее</a>
            </div>
        @endif
    @endforeach


{{--    <div class="house-info">--}}
{{--        <div class="custom-tooltip-house__top">--}}
{{--            <span class="custom-tooltip-house__top-caption"></span>--}}
{{--            <span class="custom-tooltip-house__top-title"></span>--}}
{{--        </div>--}}
{{--        <div class="custom-tooltip-house__bottom">--}}
{{--            <div class="custom-tooltip-house__bottom-l">--}}
{{--                <div class="custom-tooltip-house__wrap">--}}
{{--                    <span class="custom-tooltip-house__wrap-title"></span>--}}
{{--                </div>--}}
{{--            </div>--}}
{{--        </div>--}}
{{--        <!-- <div class="house-info__desc"></div> -->--}}
{{--    </div>--}}
</map>

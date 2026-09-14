@include('index.gen-plan.components.breadcrumbs', [
     'model' => $schema,
])
<div class="houses-top">
    <h2 class="title">
        {{ $schema->title }}
    </h2>
{{--    <div class="view">--}}
{{--        <div class="item {{ request()->route()->getName() == 'index.gen-plan.facade' ? 'item_active' : ''  }}">--}}
{{--            <a href="{{ route('index.gen-plan.facade', ['slug' => $schema->slug]) }}">--}}
{{--                <svg height="20" width="16">--}}
{{--                    <use xlink:href="{{ asset('assets/index/img/vector.svg#house-fasad') }}"></use>--}}
{{--                </svg>--}}
{{--                <span class="item__text">Фасад</span>--}}
{{--            </a>--}}
{{--        </div>--}}
{{--        <div style="display: none" class="item {{ request()->route()->getName() == 'index.gen-plan.tile' ? 'item_active' : ''  }}">--}}
{{--            <a href="{{ route('index.gen-plan.tile', ['slug' => $schema->slug]) }}">--}}
{{--                <svg height="20" width="20">--}}
{{--                    <use xlink:href="{{ asset('assets/index/img/vector.svg#house-list') }}"></use>--}}
{{--                </svg>--}}
{{--                <span class="item__text">Плитка</span>--}}
{{--            </a>--}}
{{--        </div>--}}
{{--    </div>--}}
</div>

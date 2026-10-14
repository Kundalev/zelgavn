@if(optional($entity->custom_attributes)->life_content)
	<section class="b-s-comfortable-territory overflow-h">
		<div class="b-s-comfortable-territory__top-content">
			<div class="l-container-fix">
				<span class="b-label-title b-label-title_light-green">
					<img class="b-label-title__icon" src="/assets/index2024/img/flower.svg" alt="" role="presentation"/>
					<span>Забота о комфорте</span>
				</span>
				
				<span class="b-title-2 b-title-2_content-md">
					@if(optional($entity->custom_attributes)->life_title)
						{!! optional($entity->custom_attributes)->life_title !!}
					@else
						Благоустроенная <span class="text-l-beige">территория</span>
					@endif
				</span>
				<div class="b-s-comfortable-territory__text">
					@php
						$amenities = \App\Services\TerritoryAmenitiesPresenter::itemsFor($entity->slug ?? null, optional($entity->custom_attributes)->life_content);
					@endphp
					@if($amenities)
						@include('index2024.partials.territory-amenities', ['amenities' => $amenities])
					@else
						@if(strpos(optional($entity->custom_attributes)->life_content, 'data-territory-amenities') !== false)
							@push('styles')
								<link rel="stylesheet" href="/assets/index2024/css/territory-amenities.css?v={{ filemtime(public_path('assets/index2024/css/territory-amenities.css')) }}">
							@endpush
						@endif
						{!! optional($entity->custom_attributes)->life_content !!}
					@endif
				</div>
				<div class="b-s-comfortable-territory__btn-row">
					<a class="b-btn b-btn_brand b-btn_lg im-popup-link snow-bg snow-top-first" data-href="/popups/callback" data-form_name="Экскурсия со страницы дома">Записаться на экскурсию</a>
					@if(optional($entity->custom_attributes)->life_btn_side_text)
						<span class="b-s-comfortable-territory__caption">{!! nl2br(optional($entity->custom_attributes)->life_btn_side_text) !!}</span>
					@endif
				</div>
			</div>
		</div>

		@if($entity->lifeImages)
			<div class="b-s-comfortable-territory__gallery-wrap">
				<div class="b-territory-gallery" data-territory-gallery="true" data-play="true" data-timeout="3000">
					@foreach($entity->lifeImages as $image)
						<a href="{{ $image->getUrl('index') }}" data-fancybox="territory">
							<img class="b-territory-gallery__img" src="{{ $image->getUrl('size480_480')}}" alt="" role="presentation"/>
						</a>
					@endforeach
{{--					@php--}}
{{--						$arr = [];--}}
{{--						--}}
{{--						foreach ($entity->lifeImages as $key => $image) {--}}
{{--							$arr[] = $image;--}}
{{--						}--}}
{{--						if(count($arr) > 1 && count($arr)%2) unset ($arr[count($arr) -1]);--}}
{{--					@endphp--}}
{{--					@foreach($arr as $image)--}}
{{--						<a href="{{ $image->getUrl('index') }}" data-fancybox="territory">--}}
{{--							@if($loop->odd)--}}
{{--								<img class="b-territory-gallery__img" src="{{ $image->getUrl('size480_360')}}" alt="" role="presentation"/>--}}
{{--							@else--}}
{{--								<img class="b-territory-gallery__img" src="{{ $image->getUrl('size480_480')}}" alt="" role="presentation"/>--}}
{{--							@endif--}}
{{--						</a>--}}
{{--					@endforeach--}}
				</div>
			</div>
		@endif
	</section>
@endif
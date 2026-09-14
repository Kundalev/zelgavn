@extends('index2024.layouts.layout', ['body_class' => 'p-composite'])

@section('content')
	<div class="l-container-fix">
		{{ Breadcrumbs::render('finishings.show', $article) }}
		<h1 class="b-title-big-2 b-title-big-2_content text-dark-gray">
			{{ $article->title }}
		</h1>
	</div>

	<section class="b-s-presintation">
		@include('index2024.partials.top_slider', ['images' => $article->sliderImages])
	</section>
	<div class="l-container-fix">
		<div class="b-composite-group">
			<div class="b-composite-item">
				@if(optional($article->custom_attributes)->content_label)
					<span class="b-label-title b-label-title_beige">
						<img class="b-label-title__icon" src="/assets/index2024/img/flower.svg" alt="" role="presentation"/>
						<span>{{ $article->custom_attributes->content_label }}</span>
					</span>
				@endif
				@if(optional($article->custom_attributes)->content_title)
					<span class="b-title-big-3 text-dark-gray mb-32">{{ $article->custom_attributes->content_title }}</span>
				@endif
				@if(optional($article->custom_attributes)->content_first)
					{!! $article->custom_attributes->content_first !!}
				@endif
			</div>
			@if(optional($article->custom_attributes)->stats->isNotEmpty())
				<div class="b-composite-item">
					@if(optional($article->custom_attributes)->triggers_title)
						<span class="b-title-3 text-dark-gray m-y-64">{{ optional($article->custom_attributes)->triggers_title }}</span>
					@endif
					<div class="b-steps-info">
						@foreach($article->custom_attributes->stats as $stat)
							<div class="b-step-info">
								<span class="b-title-big-1 b-step-info__number text-beige">{{ $stat['value'] ?? $loop->index }}</span>
								@if($stat['title'])
									<span class="b-title-4 b-step-info__title text-dark-gray">{{ $stat['title'] }}</span>
								@endif
								@if($stat['text'])
									<p class="b-step-info__text">{!! nl2br($stat['text']) !!}</p>
								@endif
							</div>
						@endforeach
					</div>
				</div>
			@endif

			@php
                $videoUrl = $article->file->url ?? '';
                $hasLinks = false;

                foreach ($article->custom_attributes->links_3d as $link) {
                    if ($link['title'] && $link['link']) {
                        $hasLinks = true;
                        break;
                    }
                }
			@endphp

			@if($hasLinks)
                <div class="b-room-tour">
                    <video class="b-room-tour__bg-interactive" src="{{ $videoUrl }}" autoplay="autoplay" muted="muted" playsinline="playsinline" loop="loop" type="video/mp4" preload="auto">
                    </video>
                    <span class="b-room-tour__title">Прогуляйтесь по квартире онлайн</span>
                    <div class="b-room-tour__items">
                        @foreach ($article->custom_attributes->links_3d as $link)
                            @if ($link['title'] && $link['link'])
                                <a class="b-btn b-btn_lg b-btn_beige" target="_blank" href="{{ $link['link'] }}">
                                    <span>{{ $link['title'] }}</span>
                                    <img class="b-btn__icon" src="../img/arr-r-dust.svg" alt="" role="presentation"/>
                                </a>
                            @endif
                        @endforeach
                    </div>
                </div>

                <div class="b-btns-row">
                    <a class="b-btn b-btn_lg b-btn_brand w-full-xsm im-popup-link snow-bg snow-top-first" data-href="{{ route('index.popup', 'callback') }}" data-form_name="Форма консультации по отделке">Получить консультацию</a>
                    <a class="b-btn b-btn_lg b-btn_transparent w-full-xsm" href="#apartmentsListWithFilters" data-anchor="true">Выбрать квартиру</a>
                </div>
							</div>
			@endif

			@if($article->finishing && $article->points)
				<div class="b-composite-item">
					@if(optional($article->custom_attributes)->finishings_title)
						<span class="b-title-3 text-dark-gray mb-32">{{ optional($article->custom_attributes)->finishings_title }}</span>
					@else
						<span class="b-title-3 text-dark-gray mb-32">Отделка стен</span>
					@endif
					<div class="b-space-description">
						<div class="b-space-description__img-wrap">
							<img class="b-space-description__img" src="{{ optional($article->finishing)->getUrl('finishing') }}" alt="" role="presentation"/>
							@foreach($article->points as $point)
								<span class="b-space-description__point" style="position: absolute; left: {{  $point['left'] }}%; top: {{  $point['top'] }}%;" data-point-title="{{ $point['text'] }}">
									<svg class="icon icon-plus ">
										<use xlink:href="/assets/index2024/img/sprite.svg#plus"></use>
									</svg>
									<span class="b-space-description__mob-title">{{ $loop->index+1 }}</span>
								</span>
							@endforeach
						</div>
						<div class="b-space-description__mob-list">
							@foreach($article->points as $point)
								<div class="b-space-description__list-item">
									<span class="b-space-description__list-count">{{ $loop->index+1 }}</span>
									<span class="b-space-description__list-title">{{ $point['text'] }}</span>
								</div>
							@endforeach
						</div>
					</div>
				</div>
			@endif
			@if($finishingBlocks)
				@foreach($finishingBlocks as $blockIndex => $block)
					@if($block['rows'])
						<div class="b-composite-item">
							@if($block['title'])
								<span class="b-title-3 text-dark-gray mb-32">{{ $block['title'] }}</span>
							@endif
							<div class="b-collection-grid">
								<div class="b-collection-grid__img-wrap">
									@foreach($block['rows'] as $rowIndex => $row)
										@if($row['image'])
											<img class="b-collection-grid__img {{ $loop->first ? 'js-act' : '' }}" src="{{ $row['image']->getUrl('index') }}" data-tab-img="ft_{{ $blockIndex }}_{{ $rowIndex }}" alt="" role="presentation"/>
										@endif
									@endforeach
								</div>
								<div class="b-collection-grid__col">
									@foreach($block['rows'] as $rowIndex => $row)
										<div class="b-radiobox b-radiobox_customs">
											<input class="b-radiobox__input" type="radio" id="ftr_{{ $blockIndex }}_{{ $rowIndex }}" name="ft_{{ $blockIndex }}" data-change-img="ft_{{ $blockIndex }}_{{ $rowIndex }}" {{ $loop->first ? 'checked' : '' }}/>
											@if($row['title'])
												<label class="b-radiobox__label" for="ftr_{{ $blockIndex }}_{{ $rowIndex }}">{{ $row['title'] }}</label>
											@endif
											@if($row['text'])
												<div class="b-radiobox__content">{{ $row['text'] }}</div>
											@endif
										</div>
									@endforeach
								</div>
							</div>
						</div>
					@endif
				@endforeach
			@endif
			@include('index2024.partials.apartments_list_with_filters', ['wide' => true])


		</div>
	</div>
	{{-- @if($article->galleryImages)
		<section class="b-s-territory b-s-territory_terraces">
			<div class="b-s-territory__bottom">
				<div class="l-container-fix-r">
					<div class="b-composite-item">
						<div class="b-territory-gallery" data-territory-gallery="true" data-play="true" data-timeout="3000">
							@php
								$arr = [];

								foreach ($article->galleryImages as $key => $image) {
									$arr[] = $image;
								}
								if(count($arr) > 1 && count($arr)%2) unset ($arr[count($arr) -1]);
							@endphp
							@foreach($arr as $image)
								<div>
									@if($loop->odd)
										<img class="b-territory-gallery__img" src="{{ $image->getUrl('size1200_900')}}" alt="" role="presentation"/>
									@else
										<img class="b-territory-gallery__img" src="{{ $image->getUrl('size1200_1200')}}" alt="" role="presentation"/>
									@endif
								</div>
							@endforeach
						</div>
					</div>
				</div>
			</div>
		</section>
	@endif --}}


	@include('index2024.partials.callback')
	@include('index2024.partials.construction_progress')
@endsection

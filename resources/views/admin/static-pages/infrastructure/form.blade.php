@extends('admin.layouts.main')

@push('title', 'Инфраструктура')

@section('content')
    <h1>Инфраструктура</h1>

{{--    <div class="row row-cards row-deck">--}}
{{--        <div class="col-12">--}}
{{--            <div class="card">--}}
{{--                <div class="card-header">--}}
{{--                    <ul class="nav nav-tabs border-0 flex-column flex-lg-row" id="myTab" role="tablist">--}}
{{--                        <li class="nav-item">--}}
{{--                            <a class="nav-link active" id="home-tab" data-toggle="tab" href="#main" role="tab" aria-controls="home"--}}
{{--                               aria-selected="true">Основное--}}
{{--                            </a>--}}
{{--                        </li>--}}
{{--                    </ul>--}}
{{--                </div>--}}
{{--            </div>--}}
{{--        </div>--}}
{{--    </div>--}}
    <div class="tab-content" id="myTabContent">
		<div class="row tab-pane fade show active" id="main">
			<div class="col-12">
				{!! Form::open(['route' => ['admin.page-components.store', $component->slug], 'class' => 'card js-form js-form--slug js-form--back']) !!}
				@php(Form::setModel($component))
	
				<div class="card-header">
					<h3 class="card-title">
						{{ __('sections.page-components.' . $component->slug . '.' . ($component->exists ? 'edit' : 'add')) }}
						@yield('title')
					</h3>
				</div>
				<div class="card-body">
					<div class="mb-5">
						@component('admin.partials.components.tabs')
							@slot('header', ['Основные', 'Позиции инфраструктуры', 'SEO'])
							@slot('tab0')
								<div class="row">
									<div class="col-12">
										{{ Form::adminText('custom_attributes[title]', $component->custom_attributes->title, [], __('labels.title')) }}
									</div>
			
									<div class="col-12">
										{{ Form::adminText('custom_attributes[subtitle]', $component->custom_attributes->subtitle, [], __('labels.subtitle')) }}
									</div>
								</div>
								<div class="row">
									<div class="col-12">
										{{ Form::adminWysiwyg('custom_attributes[content]', optional($component->custom_attributes)->content, [], __('labels.content')) }}
									</div>
								</div>
								
								<div class="row">
									<div class="col-12">
										{{ Form::adminImages('images', $component->images, false, 'main') }}
									</div>
								</div>
								
								<div class="row">
									<div class="col-12">
										{{ Form::adminImages('images', $component->images, true, 'slider', null, 'Изображение в слайдер') }}
									</div>
								</div>
								
{{--								new--}}
								<label class="form-label js-form__input-label">Преимущества</label>
									<div class="row">
										<div class="col-12">
											{{ Form::adminText('custom_attributes[stats_title]', $component->custom_attributes->stats_title, [], 'Заголовок') }}
										</div>
										@for ($i = 0; $i < 3; $i++)
											<div class="col-4">
												<div class="row">
													<div class="col-8">
														{{ Form::adminText("custom_attributes[stats][{$i}][value]", null, [], 'Значение') }}
														{{ Form::adminText("custom_attributes[stats][{$i}][title]", null, [], 'Текст') }}
													</div>
												</div>
											</div>
										@endfor
									</div>
							@endslot
							@slot('tab1')
								<div class="card">
									<div class="card-status bg-blue"></div>
									<div class="card-header">
										<div class="row justify-content-between d-flex flex-grow-1">
											<div class="col">
												<h3 class="card-title">
													<div class="tag tag-primary tag-upper">Позиции инфраструктуры</div>
												</h3>
											</div>
											<div class="col text-right">
												@if($component->id)
													<a class="btn btn-sm btn-success" href="{{ route('admin.infrastructure-items.add') }}">
														<i class="fe fe-plus"></i>
														Добавить позицию инфраструктуры
													</a>
												@else
													Перед добавлением позиции инфраструктуры необходимо сохранить дом
												@endif
											</div>
										</div>
									</div>
									@if(!$infrastructureItems->isEmpty())
										<div class="table-responsive">
											<table class="table table-hover table-outline table-vcenter text-nowrap card-table">
												<thead>
												<tr>
													<th class="text-center w-1">#</th>
													<th>Заголовок</th>
													<th>Создан</th>
													<th class="text-center"></th>
												</tr>
												</thead>
												<tbody>
												@foreach($infrastructureItems as $it)
													<tr class="js-fast__wrapper" data-fast-link="#">
														<td class="text-center">
															<div class="small text-muted">{{ $it->id }}</div>
														</td>
														<td>
															<div style="max-width: 360px; overflow: hidden; text-overflow: ellipsis;">
																<a href="{{ route('admin.infrastructure-items.edit', $it->id) }}">
																	{{ $it->title }}
																</a>
															</div>
														</td>
														<td>
															<div class="small text-muted">{{ $it->created_at->format('d.m.Y H:i') }}</div>
														</td>
														<td class="text-center">
															<div class="item-action text-right">
																<a href="{{ route('admin.infrastructure-items.edit', $it->id) }}" class="ml-2" data-toggle="tooltip" title="" data-original-title="Редактировать">
																	<i class="fe fe-edit-2"></i>
																</a>
																<a href="{{ route('admin.infrastructure-items.delete', $it->id) }}" class="ml-2 js-confirm-delete" data-toggle="tooltip" title="" data-original-title="Удалить">
																	<i class="fe fe-trash text-danger"></i>
																</a>
															</div>
														</td>
													</tr>
												@endforeach
												</tbody>
											</table>
										</div>
									@else
										<div style="padding: .5rem 1.5rem">
											<p>Позиций нет</p>
										</div>
									@endif
								</div>
							@endslot
						@endcomponent
					</div>
					
				</div>
				<div class="card-footer text-right">
					@include('admin.partials.entity.form.back')
					@include('admin.partials.entity.form.submit')
				</div>
				{!! Form::close() !!}
			</div>
		</div>
    </div>
@endsection

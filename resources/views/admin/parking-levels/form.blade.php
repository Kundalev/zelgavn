@php($model = $parkingLevel)
@extends('admin.layouts.main')

{{--@push('title', __($sectionPath . '.title'))--}}

@section('content')
    <div class="row">
        <div class="col-12">
            <form method="POST" action="{{ route('admin.parking-levels.store', ['parking_id' => $model->parking_id, 'parking_level_id' => $model->id]) }}" accept-charset="UTF-8" class="card js-form js-form--slug js-form--back">
                @csrf
            <div class="card-header">
                <h3 class="card-title">
                    @if($model->exists)
                        Редактировани уровня
                    @else
                        Создание уровня
                    @endif
                   
                </h3>
            </div>
            <div class="card-body">
                @php(Form::setModel($model))
                <div class="mb-5">
                    @component('admin.partials.components.tabs')
                        @slot('header', ['Основные', 'Машиноместа', 'SEO'])
                        @slot('tab0')
                            <div class="row">
                                <div class="col">
                                    {{ Form::adminText('title') }}
                                </div>
                                <div class="col">
                                    {{ Form::adminSlug('slug', $model->slug, ['title'], $model->exists) }}
                                </div>
                            </div>
                            <div class="row">
                                <div class="col">
                                    {{ Form::adminNumber("level_number", $model->level_number, ['step' =>1], 'Номер уровня') }}
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-12">
                                   {{ Form::adminImages('images', $model->images, false) }}
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-12">
                                    {{ Form::adminTextarea('svg_content') }}
                                </div>
                            </div>
                       
                        @endslot
                        @slot('tab1')
                        	@if(!$model->exists)
						        <p>Перед добавлением машиномест необходимо сохранить уровень</p>
							@else
								<div class="card">
									<div class="card-status bg-blue"></div>
									<div class="card-header">
										<div class="row justify-content-between d-flex flex-grow-1">
											<div class="col">
												<h3 class="card-title">
													<div class="tag tag-primary tag-upper">Машиноместа</div>
												</h3>
											</div>
											<div class="col text-right">
												<a class="btn btn-sm btn-success" href="{{ route('admin.carplaces.add', ['parking_level_id' => $model->id]) }}">
													<i class="fe fe-plus"></i>
													Добавить Машиноместо
												</a>
											</div>
										</div>
									</div>
									@php($carplaces = $model->carplacesAll()->orderBy('id')->get())
									@if(!$carplaces->isEmpty())
										<div class="table-responsive">
											<table class="table table-hover table-outline table-vcenter text-nowrap card-table">
												<thead>
												<tr>
													<th class="text-center w-1">#</th>
													<th>Заголовок</th>
													<th class="text-center">{{ __("labels.is_disabled") }}</th>
													<th>Создан</th>
													<th class="text-center"></th>
												</tr>
												</thead>
												<tbody>
												@foreach($carplaces as $carplace)
													<tr class="js-fast__wrapper" data-fast-link="{{ route('admin.carplaces.fast', ['parking_level_id' => $model->id, 'carplace_id' => $carplace->id]) }}">
														<td class="text-center">
															<div class="small text-muted">{{ $carplace->id }}</div>
														</td>
														<td>
															<div style="max-width: 360px; overflow: hidden; text-overflow: ellipsis;">
																<a href="{{ route('admin.carplaces.edit', ['parking_level_id' => $model->id, 'carplace_id' => $carplace->id]) }}">
																	{{ $carplace->title }}
																	@if($carplace->infoTitle)
																		({{ $carplace->infoTitle }})
																	@endif
																</a>
															</div>
														</td>
														<td align="center">
															<label class="custom-switch">
																<input type="checkbox" name="is_disabled" class="custom-switch-input js-fast__input" value="1" {{ $carplace->is_disabled? 'checked' : '' }}>
																<span class="custom-switch-indicator"></span>
															</label>
														</td>
														<td>
															<div class="small text-muted">{{ $carplace->created_at->format('d.m.Y H:i') }}</div>
														</td>
														<td class="text-center">
															<div class="item-action text-right">
																<a href="{{ route('admin.carplaces.edit', ['parking_level_id' => $model->id, 'carplace_id' => $carplace->id]) }}" class="ml-2" data-toggle="tooltip" title="" data-original-title="Редактировать">
																	<i class="fe fe-edit-2"></i>
																</a>
																<a href="{{ route('admin.carplaces.delete', ['parking_level_id' => $model->id, 'carplace_id' => $carplace->id]) }}" class="ml-2 js-confirm-delete" data-toggle="tooltip" title="" data-original-title="Удалить">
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
											<p>Машиномест нет</p>
										</div>
									@endif
								</div>
							@endif
                        @endslot
                    @endcomponent
                </div>
            </div>
            <div class="card-footer text-right">
                <a href="https://zelgavan.by/admin/parkings/{{ $model->parking_id }}/edit?tab=urovni" class="pjax js-back btn btn-default">
                    <i class="fe fe-chevron-left"></i>
                    Назад
                </a>
                @include('admin.partials.entity.form.submit')
            </div>
            {!! Form::close() !!}
        </div>
    </div>
@endsection

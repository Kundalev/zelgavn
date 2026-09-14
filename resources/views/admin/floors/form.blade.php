@php($model = $floor)
@extends('admin.layouts.main')

{{--@push('title', __($sectionPath . '.title'))--}}

@section('content')
    <div class="row">
        <div class="col-12">
            <form method="POST" action="/admin/hous-types/{{ $model->hous_type_id }}/floor/store{{ ($model->exists) ? '/'.$model->id : ''}}" accept-charset="UTF-8" class="card js-form js-form--slug js-form--back">
                @csrf
            <div class="card-header">
                <h3 class="card-title">
                    @if($model->exists)
                        Редактировани этажа
                    @else
                        Создание этажа
                    @endif
                   
                </h3>
            </div>
            <div class="card-body">
                @php(Form::setModel($model))
                <div class="mb-5">
                    @component('admin.partials.components.tabs')
                        @slot('header', ['Основные', 'Квартиры', 'SEO'])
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
                                    {{ Form::adminNumber("entrance_number", $model->entrance_number, ['step' =>1], __('labels.entrance_number')) }}
                                </div>
                                <div class="col">
                                    {{ Form::adminNumber("floor_number", $model->floor_number, ['step' => 1], __('labels.floor_number')) }}
                                </div>
                                
                            </div>
                            <div class="row">
                                <div class="col">
                                    {{ Form::adminText('full_square_name') }}
                                </div>
                                <div class="col">
                                    {{ Form::adminText('full_square_value') }}
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-12">
{{--                                    {{ dd($model->mainImages()) }}--}}
                                   {{ Form::adminImages('images', $model->images, false) }}
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-6">
                                   {{ Form::adminImages('images', $model->compassImages, false, 'compass', null, 'Компас') }}
                                </div>
                                <div class="col-6">
                                    {{ Form::adminText('azimut', $model->azimut, [], 'Азимут') }}
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-12">
                                    {{ Form::adminTextarea('svg_content') }}
                                </div>
                            </div>
                       
                        @endslot
                        @slot('tab1')
                            <div class="card">
                                <div class="card-status bg-blue"></div>
                                <div class="card-header">
                                    <div class="row justify-content-between d-flex flex-grow-1">
                                        <div class="col">
                                            <h3 class="card-title">
                                                <div class="tag tag-primary tag-upper">Квартиры</div>
                                            </h3>
                                        </div>
                                        <div class="col text-right">
                                        	@if($model->id)
												<a class="btn btn-sm btn-success" href="{{ route('admin.apartments.add', ['floor_id' => $model->id]) }}">
													<i class="fe fe-plus"></i>
													Добавить Квартиру
												</a>
                                            @else
                                            	Перед добавлением квартир необходимо сохранить этаж
                                            @endif
                                        </div>
                                    </div>
                                </div>
                                @php($apartments = $model->apartmentsAll()->orderBy('id')->get())
                                @if(!$apartments->isEmpty())
                                    <div class="table-responsive">
                                        <table class="table table-hover table-outline table-vcenter text-nowrap card-table">
                                            <thead>
                                            <tr>
                                                <th class="text-center w-1">#</th>
                                                <th>Заголовок</th>
                                                <th>ID из ExportCRM365</th>
                                                <th class="text-center">{{ __("labels.is_disabled") }}</th>
                                                <th>Создан</th>
                                                <th class="text-center"></th>
                                            </tr>
                                            </thead>
                                            <tbody>
                                            @foreach($apartments as $apartment)
                                                <tr class="js-fast__wrapper" data-fast-link="{{ route('admin.apartments.fast', ['floor_id' => $model->id, 'apartment_id' => $apartment->id]) }}">
                                                    <td class="text-center">
                                                        <div class="small text-muted">{{ $apartment->id }}</div>
                                                    </td>
                                                    <td>
                                                        <div style="max-width: 360px; overflow: hidden; text-overflow: ellipsis;">
                                                            <a href="{{ route('admin.apartments.edit', ['floor_id' => $model->id, 'apartment_id' => $apartment->id]) }}">
                                                                {{ $apartment->title }}
                                                                @if($apartment->infoTitle)
                                                                    ({{ $apartment->infoTitle }})
                                                                @endif
                                                            </a>
                                                        </div>
                                                    </td>
                                                    <td>{{ $apartment->ecrm_api_id }}</td>
                                                    <td>
                                                        <label class="custom-switch">
                                                            <input type="checkbox" name="is_disabled" class="custom-switch-input js-fast__input" value="1" {{ $apartment->is_disabled? 'checked' : '' }}>
                                                            <span class="custom-switch-indicator"></span>
                                                        </label>
                                                    </td>
                                                    <td>
                                                        <div class="small text-muted">{{ $apartment->created_at->format('d.m.Y H:i') }}</div>
                                                    </td>
                                                    <td class="text-center">
                                                        <div class="item-action text-right">
                                                            <a href="{{ route('admin.apartments.edit', ['floor_id' => $model->id, 'apartment_id' => $apartment->id]) }}" class="ml-2" data-toggle="tooltip" title="" data-original-title="Редактировать">
                                                                <i class="fe fe-edit-2"></i>
                                                            </a>
                                                            <a href="{{ route('admin.apartments.delete', ['floor_id' => $model->id, 'apartment_id' => $apartment->id]) }}" class="ml-2 js-confirm-delete" data-toggle="tooltip" title="" data-original-title="Удалить">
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
                                        <p>Квартир нет</p>
                                    </div>
                                @endif
                            </div>
                        @endslot
                    @endcomponent
                </div>
            </div>
            <div class="card-footer text-right">
                <a href="/admin/hous-types/{{ $model->hous_type_id }}/edit?tab=etazhi" class="pjax js-back btn btn-default">
                    <i class="fe fe-chevron-left"></i>
                    Назад
                </a>
                @include('admin.partials.entity.form.submit')
            </div>
            {!! Form::close() !!}
        </div>
    </div>
@endsection

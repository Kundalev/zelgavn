@php($model = $infrastructure)

@extends('admin.partials.entity.form')

@section('form')
    @php(Form::setModel($model))
    <div class="row">
        <div class="col">
            {{ Form::adminText('title') }}
        </div>
        <div class="col">
            {{ Form::adminText('address') }}
        </div>
        <div class="col">
            {{ Form::adminSlug('slug', $model->slug, ['title'], $model->exists) }}
        </div>
    </div>
    <div class="row">
    	<div class="col-6">
            {{ Form::adminNumber('year') }}
        </div>
        <div class="col-6">
            {{ Form::adminSelect('infrastructure_category_id', ['' => 'Без категории'] + $categories, $model->infrastructure_category_id, ['required' => 'required'], 'Категория') }}
        </div>
    </div>
    <div class="row">
		<div class="col-12">
			{{ Form::adminImages('images', $model->mainImages, false, 'main', '', 'Изображение') }}
		</div>
	</div>

<div class="card mb-3">
    <div class="card-header">
        <h5>Часы работы</h5>
    </div>
    <div class="card-body">
        <div class="card">
            <div class="form-check">
                <input type="checkbox" 
                    name="work_time[no_work_time]" 
                    id="no_work_time"
                    class="form-check-input" 
                    value="1"
                    {{ isset($model->work_time['no_work_time']) && $model->work_time['no_work_time'] ? 'checked' : '' }}>
                <label class="form-check-label" for="no_work_time">
                    Без времени работы
                </label>
            </div>
        </div>
        <div class="row">
            @foreach($days as $key => $dayName)
                <div class="col-md-6 mb-3">
                    <div class="card">
                        <div class="card-body">
                            <h6>{{ $dayName }}</h6>
                            <div class="row">
                                <div class="col-3">
                                    <div class="form-check">
                                        <input type="checkbox" 
                                               name="work_time[{{ $key }}][closed]" 
                                               id="closed_{{ $key }}"
                                               class="form-check-input day-closed" 
                                               value="1"
                                               data-day="{{ $key }}"
                                               {{ isset($model->work_time[$key]['closed']) && $model->work_time[$key]['closed'] ? 'checked' : '' }}>
                                        <label class="form-check-label" for="closed_{{ $key }}">
                                            Выходной
                                        </label>
                                    </div>
                                </div>
                                <div class="col-3">
                                    <div class="form-check">
                                        <input type="checkbox" 
                                               name="work_time[{{ $key }}][24h]" 
                                               id="24h_{{ $key }}"
                                               class="form-check-input day-24h" 
                                               value="1"
                                               data-day="{{ $key }}"
                                               {{ isset($model->work_time[$key]['24h']) && $model->work_time[$key]['24h'] ? 'checked' : '' }}>
                                        <label class="form-check-label" for="24h_{{ $key }}">
                                            24/7
                                        </label>
                                    </div>
                                </div>
                                <div class="col-3">
                                    <input type="time" 
                                           name="work_time[{{ $key }}][open]" 
                                           class="form-control form-control-sm"
                                           placeholder="Открытие"
                                           value="{{ $model->work_time[$key]['open'] ?? '09:00' }}"
                                           {{ (isset($model->work_time[$key]['closed']) && $model->work_time[$key]['closed']) || (isset($model->work_time[$key]['24h']) && $model->work_time[$key]['24h']) ? 'disabled' : '' }}>
                                </div>
                                <div class="col-3">
                                    <input type="time" 
                                           name="work_time[{{ $key }}][close]" 
                                           class="form-control form-control-sm"
                                           placeholder="Закрытие"
                                           value="{{ $model->work_time[$key]['close'] ?? '21:00' }}"
                                           {{ (isset($model->work_time[$key]['closed']) && $model->work_time[$key]['closed']) || (isset($model->work_time[$key]['24h']) && $model->work_time[$key]['24h']) ? 'disabled' : '' }}>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</div>
    <div class="row">
        <div class="col-12">
            {{ Form::adminRadios('status', [0 => 'Закрыто', 1 => 'Открыто',  2 => 'Проектируется', 3 => 'Строится', 4 => 'Скоро открытие'], $model->status,  null, 'Статус')}}
        </div>
    </div>
@endsection

@php($model = $redirect)
@extends('admin.partials.entity.form')

@section('form')
    @php(Form::setModel($model))

    <div class="mb-5">
        @component('admin.partials.components.tabs')
            @slot('header', ['Основные'])
            @slot('tab0')
                <div class="row">
                    <div class="col">
                        {{ Form::adminText("from_url", $model->from_url, [], 'Откуда') }}
                    </div>
                    <div class="col">
                        {{ Form::adminText("to_url", $model->to_url, [], 'Куда') }}
                    </div>
                </div>
                <div class="row">
                    <div class="col">
					<i>В оба поля необходимо вводить относительные ссылки, пример: /immovables</i>
					</div>
				</div>
            @endslot
        @endcomponent
    </div>
@endsection

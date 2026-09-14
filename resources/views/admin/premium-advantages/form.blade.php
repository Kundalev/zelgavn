{{-- resources/views/admin/promo-pages/form.blade.php --}}
@php($model = $premiumAdvantages)
@extends('admin.partials.entity.form')

@section('form')
    @php(Form::setModel($model))

    <div class="mb-5">
                <div class="row">
                    <div class="col">
                        {{ Form::adminText('title') }}
                    </div>
                </div>
                <div class="row">
                    <div class="col">
                        {{ Form::adminWysiwyg('description', $model->description, [], 'Описание') }}
                    </div>
                </div>
                <div class="row">
                    <div class="col">
                        {{ Form::adminImages('images', $model->images, false) }}
                    </div>
                </div>
    </div>
@endsection
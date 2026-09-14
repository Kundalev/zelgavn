@php($model = $apartmentDecoration)
@extends('admin.partials.entity.form')

@section('form')
	<div class="mb-5">
		@php(Form::setModel($model))
		<div class="row">
			<div class="col">
				{{ Form::adminText('title') }}
			</div>
		</div>
        <div class="row">
            <div style ="margin-bottom: 15px;" class="col">
                <label class="form-label" for="parent_id">Родительская отделка</label>
                <select name="parent_id" id="parent_id" class="form-control">
                    <option value="">Нет</option>
                    @foreach (\App\Models\ApartmentDecoration::whereNull('parent_id')->get() as $parent)
                        <option value="{{ $parent->id }}" @if($model->parent_id == $parent->id) selected @endif>
                            {{ $parent->title }}
                        </option>
                    @endforeach
                </select>
            </div>
        </div>
		<div class="row">
			<div class="col-12">
				{{ Form::adminWysiwyg('content', $model->content, [], 'Контент') }}
			</div>
		</div>
	</div>
@endsection

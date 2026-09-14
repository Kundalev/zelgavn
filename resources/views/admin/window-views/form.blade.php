@php($model = $windowView)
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
			<div class="col-12">
				{{ Form::adminWysiwyg('content', $model->content, [], 'Контент') }}
			</div>
		</div>
	</div>
@endsection

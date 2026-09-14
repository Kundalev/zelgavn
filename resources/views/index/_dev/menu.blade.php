@extends('index.root')

@section('pageTitle', 'awards')

@section('content')
	@auth
		@include('index.layouts.modal-main-menu')

	@endauth
@endsection
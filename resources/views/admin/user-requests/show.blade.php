@extends('admin.partials.entity.show', ['model' => $userRequest])

@section('form')
    <div class="card-body">
        <div class="row">
            <div class="col-6">
                <ul>
                    <li><b>{{ __("labels.name") }}:</b> {{ $userRequest->name }}</li>
                    <li><b>{{ __("labels.phone") }}:</b> {{ $userRequest->phone }}</li>
                    <li><b>{{ __("labels.email") }}:</b> {{ $userRequest->email }}</li>
                </ul>
            </div>

            <div class="col-6">
                <p><b>{{ __("labels.message") }}:</b></p>
                <p>{{ $userRequest->message }}</p>
            </div>
        </div>
        <hr>
        <h3>Согласие на рекламные сообщения</h3>
        @include('admin.user-requests.partials.marketing-consent', ['requestModel' => $userRequest])
    </div>
@endsection


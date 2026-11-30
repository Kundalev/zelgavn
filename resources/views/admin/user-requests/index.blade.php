@php($models = $userRequests)

@extends('admin.partials.entity.index')

@section('table')
    <div class="table-responsive">
        <table class="table table-hover table-outline table-vcenter text-nowrap card-table">
            <thead>
            <tr>
                <th class="text-center w-1">#</th>
                <th>{{ __("labels.name") }}</th>
                <th>{{ __("labels.phone") }}</th>
                <th>{{ __("labels.email") }}</th>
                <th>{{ __("labels.message") }}</th>
                <th>Рекламные согласия</th>
                <th>{{ __("labels.source") }}</th>
                <th>{{ __("labels.created_at") }}</th>
                <th class="text-center"></th>
            </tr>
            </thead>
            <tbody>
            @foreach($models as $model)
                <tr>
                    <td class="text-center">
                        @include('admin.partials.entity.table.id')
                    </td>
                    <td>{{ $model->name }}</td>
                    <td>{{ $model->phone }}</td>
                    <td>{{ $model->email }}</td>
                    <td>
                        @if(strlen($model->message) > 70)
                            {{ mb_strimwidth($model->message, 0, 70, "...") }}
                        @else
                            {{ $model->message }}
                        @endif
                    </td>
                    <td style="white-space: normal; min-width: 220px;">
                        @include('admin.user-requests.partials.marketing-consent', ['requestModel' => $model, 'compact' => true])
                    </td>
                    <td>
                        @if($model->referer)
                            <a href="{{ $model->referer }}" target="_blank">{{ $model->referer }}</a>
                        @endif
                    </td>
                    <td>
                        @include('admin.partials.entity.table.date')
                    </td>
                    <td class="text-center">
                        <div class="item-action text-right">
                            @include('admin.partials.entity.actions.dropdown-show')
                            @include('admin.partials.entity.actions.dropdown-delete')
                        </div>
                    </td>
                </tr>
            @endforeach
            </tbody>
        </table>
    </div>
    @include('admin.partials.entity.partials.paginator')
@endsection
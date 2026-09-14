@php($models = $housTypes)

@extends('admin.partials.entity.index')

@section('table')
    <div class="table-responsive">
        <table class="table table-hover table-outline table-vcenter text-nowrap card-table">
            <thead>
            <tr>
                <th class="text-center w-1">#</th>
                <th>{{ __("labels.title") }}</th>
                <th class="text-center">{{ __("labels.is_disabled") }}</th>
                <th>{{ __("labels.created_at") }}</th>

                <th class="text-center"></th>
            </tr>
            </thead>
            <tbody>
            @foreach($models as $model)
                <tr class="js-fast__wrapper" data-fast-link="{{ route($routeName . '.fast', $model) }}" >
                    <td class="text-center">
                        @include('admin.partials.entity.table.id')
                    </td>
                    <td>
                        @include('admin.partials.entity.table.title', ['title' => $model->title])
                    </td>
                    <td class="text-center">
                        @include('admin.partials.entity.actions.fast')
                    </td>
                    <td>
                        @include('admin.partials.entity.table.date')
                    </td>
                    
                    <td class="text-center">
                       
                        <div class="item-action text-right">
                            @if($model->ecrm_api_id)
                            	<a class="btn btn-sm btn-outline-info" href="{{ route('admin.housetype.crmsend.apartments.href', ['hous_type_id' => $model->id]) }}" title="Передать ссылки квартир в exportCRM" style="margin-right: 10px">
                                    <i class="fe fe-anchor"></i>
                                </a>
                                
                                <a class="btn btn-sm btn-outline-info" href="{{ route('admin.housetype.crmsync', ['hous_type_id' => $model->id]) }}" title="Синхронизировать id квартир с exportCRM" style="margin-right: 10px">
                                    <i class="fe fe-arrow-down-circle"></i>
                                </a>

								<form method="POST" action="{{ route('admin.housetype.crmsync.data', ['hous_type_id' => $model->id]) }}" class="d-inline-block" style="margin-right: 10px">
									@csrf
									<button type="submit" class="btn btn-sm btn-outline-info" title="Обновить цены и статусы сейчас">
										<i class="fe fe-refresh-cw"></i>
									</button>
								</form>
                            @endif
                            @include('admin.partials.entity.actions.dropdown-edit')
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

@section('actions')
	<form class="form-group table-autocomplete" method="get" style="width:450px">
		<label class="form-label">Искать</label>
		<input class="form-control form-control-sm" type="text" name="q" value="{{ request()->get('q') }}" data-list-autocomplete="{{ route('admin.hous-types.ajax-autocomplete') }}">
	</form>
@endsection

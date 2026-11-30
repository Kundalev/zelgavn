@extends('admin.layouts.main', ['breadcrumbs' => false])

@push('title', 'Редактирование карты')

@section('content')
    <div class="container-fluid">
        <div class="row">
            <div class="col-12">
                <form class="card _form" action="{{ route('admin.map.objects') }}" method="POST">
                    <div class="card-header">
                        <h3 class="card-title">Редактирование карты</h3>
                    </div>
                    <div class="card-body">

                        <!-- Карта -->
                        <div class="row">
                            <div class="col-12">
                                <div id="admin-map"></div>
                            </div>
                        </div>

                        <!-- Список точек -->
                        <div class="row">
                            <div class="col-12 js-points-wrap">
                                <div class="mt-6 row js-map-objects-header">
                                    <div class="col-1 text-center"><b>Активный</b></div>
                                    <div class="col-1 text-center"><b>№</b></div>
                                    <div class="col-1"><b>Тип</b></div>
                                    <div class="col-3"><b>Связанная сущность</b></div>
                                    <div class="col-1"><b>Номер на генплане</b></div>
                                    <div class="col-2"><b>Объекты в группе</b></div>
                                    <div class="col-2"><b>URL</b></div>
                                    <div class="col-1"></div>
                                </div>

                                @if ($points->isNotEmpty())
                                    @foreach ($points as $key => $point)
                                        @php $index = $key + 1; @endphp
                                        <div class="row js-row js-remove-item mt-2">
                                            <!-- Активный -->
                                            <div class="text-center col-1">
                                                <label class="custom-control custom-radio custom-control-inline mr-0 mt-2">
                                                    <input class="custom-control-input js-map-active-input" 
                                                           name="active" 
                                                           type="radio" 
                                                           value="1" 
                                                           data-index="{{ $index }}" 
                                                           data-id="{{ $point->id }}">
                                                    <span class="custom-control-label">Да</span>
                                                </label>
                                            </div>
                                            <!-- Номер -->
                                            <div class="text-center col-1">{{ $index }}</div>
                                            <!-- Тип -->
                                            <div class="col-1">
                                                <div class="mt-2">
                                                    @if ($point->type == 'Infrastructure')
                                                        Инфраструктура
                                                    @elseif($point->type == 'InfrastructureGroup')
                                                        Группа
                                                    @elseif($point->type == 'HousType')
                                                        Дом
                                                    @endif
                                                </div>
                                            </div>
                                            <!-- Связанная сущность -->
                                            <div class="col-3">
                                                @if ($point->type == 'InfrastructureGroup')
                                                    <input type="text" class="form-control"
                                                        name="points[{{ $index }}][title]"
                                                        value="{{ $point->objectable ? $point->objectable->title : '' }}"
                                                        placeholder="Название группы">
                                                    <input type="hidden" name="points[{{ $index }}][object_id]"
                                                        value="{{ $point->objectable ? $point->objectable->id : '' }}">
                                                @elseif($point->type == 'Infrastructure')
                                                    {{ Form::select('points[' . $index . '][item_id]', $infrastructuresSelect, $point->objectable_id, ['class' => 'form-control js-form__input js-input-selectize js-point-object-select']) }}
                                                @elseif($point->type == 'HousType')
                                                    {{ Form::select('points[' . $index . '][item_id]', $housTypesSelect, $point->objectable_id, ['class' => 'form-control js-form__input js-input-selectize js-point-object-select']) }}
                                                @endif

                                                <input type="hidden" class="js-map-coordinates"
                                                    name="points[{{ $index }}][coordinates]"
                                                    value='@json($point->coordinates)'>
                                                <input type="hidden" class="js-map-coordinates-real"
                                                    name="points[{{ $index }}][coordinates_real]"
                                                    value='@json($point->coordinates_real)'>
                                                <input type="hidden" name="points[{{ $index }}][type]"
                                                    value="{{ $point->type }}">
                                                <input type="hidden" name="points[{{ $index }}][id]"
                                                    value="{{ $point->id }}">
                                            </div>
                                            <div class="col-1"><input type="text" class="form-control" inputmode="decimal" maxlength="32" pattern="[0-9]+([.][0-9]+)*" name="points[{{ $index }}][display_number]" value="{{ $point->display_number ?? '' }}" placeholder="7.12" title="Номер на генплане. Если пусто — прежнее обозначение."></div>
                                            <!-- Объекты в группе -->
                                            <div class="col-2">
                                                @if($point->type == 'InfrastructureGroup')
                                                    @php
                                                        $groupData = $groupsData[$point->objectable->id] ?? null;
                                                        $availableSelect = $groupData ? $groupData['available_infrastructures'] : [];
                                                    @endphp
                                                    {{ Form::select(
                                                        'points[' . $index . '][infrastructure_ids][]',
                                                        $availableSelect,
                                                        $point->objectable && $point->objectable->infrastructures ? $point->objectable->infrastructures->pluck('id')->toArray() : [],
                                                        ['class' => 'form-control js-form__input js-input-selectize js-grouped-infrastructures', 'multiple' => true, 'placeholder' => 'Выберите объекты для объединения'],
                                                    ) }}
                                                @endif
                                            </div>
                                            <!-- URL -->
                                            <div class="col-2">
                                                <input type="text" class="form-control"
                                                    name="points[{{ $index }}][url]"
                                                    value="{{ $point->url ?? '' }}" 
                                                    placeholder="URL">
                                            </div>
                                            <!-- Удаление -->
                                            <div class="col-1 mt-2">
                                                <button type="button" class="btn btn-error js-btn-delete-row">
                                                    <i class="fa fa-trash"></i>
                                                </button>
                                            </div>
                                        </div>
                                    @endforeach
                                @endif
                            </div>
                        </div>

                        <!-- Кнопки добавления новых объектов -->
                        <div class="row" style="margin-top: 50px">
                            <div class="col-12 buttons-wrap">
                                <button type="button" class="btn btn-pink ml-2 js-map-add-template-btn" data-type="house">
                                    <i class="fa fa-plus"></i> Добавить дом
                                </button>
                                <button type="button" class="btn btn-cyan js-map-add-template-btn" data-type="infrastructure">
                                    <i class="fa fa-plus"></i> Добавить инфраструктуру
                                </button>
                                <button type="button" class="btn btn-warning js-map-add-template-btn" data-type="group">
                                    <i class="fa fa-plus"></i> Добавить группу
                                </button>
                            </div>
                        </div>

                    </div>

                    <!-- ==================== ШАБЛОНЫ ДЛЯ ДОБАВЛЕНИЯ ==================== -->
                    <div>
                        <!-- Шаблон для группы -->
                        <template data-type="group">
                            <div class="row js-row js-remove-item mt-2">
                                <div class="text-center col-1">
                                    <label class="custom-control custom-radio custom-control-inline mr-0 mt-2">
                                        <input class="custom-control-input js-map-active-input" 
                                               name="active" 
                                               type="radio" 
                                               value="1" 
                                               data-index="[:INDEX:]" 
                                               data-id="[:ID:]">
                                        <span class="custom-control-label">Да</span>
                                    </label>
                                </div>
                                <div class="text-center col-1">[:INDEX:]</div>
                                <div class="col-1">
                                    <div class="mt-2">Группа</div>
                                </div>
                                <div class="col-3">
                                    <input type="text" class="form-control" 
                                           name="points[[:INDEX:]][title]" 
                                           placeholder="Название группы">
                                    <input type="hidden" class="js-map-coordinates"
                                        name="points[[:INDEX:]][coordinates]">
                                    <input type="hidden" class="js-map-coordinates-real"
                                        name="points[[:INDEX:]][coordinates_real]">
                                    <input type="hidden" name="points[[:INDEX:]][type]" value="InfrastructureGroup">
                                    <input type="hidden" name="points[[:INDEX:]][id]" value="">
                                </div>
                                <div class="col-1"><input type="text" class="form-control" inputmode="decimal" maxlength="32" pattern="[0-9]+([.][0-9]+)*" name="points[[:INDEX:]][display_number]" value="" placeholder="7.12" title="Номер на генплане. Если пусто — прежнее обозначение."></div>
                                <div class="col-2">
                                    {{ Form::select(
                                        'points[[:INDEX:]][infrastructure_ids][]',
                                        $freeInfrastructures ?? [],
                                        [],
                                        ['class' => 'form-control js-form__input js-input-selectize js-grouped-infrastructures', 'multiple' => true, 'placeholder' => 'Выберите объекты для объединения'],
                                    ) }}
                                    <small class="text-muted">Выберите объекты для объединения</small>
                                </div>
                                <div class="col-2">
                                    <input type="text" class="form-control" 
                                           name="points[[:INDEX:]][url]" 
                                           placeholder="URL">
                                </div>
                                <div class="col-1 mt-2">
                                    <button type="button" class="btn btn-error js-btn-delete-row">
                                        <i class="fa fa-trash"></i>
                                    </button>
                                </div>
                            </div>
                        </template>

                        <!-- Шаблон для инфраструктуры -->
                        <template data-type="infrastructure">
                            <div class="row js-row js-remove-item mt-2">
                                <div class="text-center col-1">
                                    <label class="custom-control custom-radio custom-control-inline mr-0 mt-2">
                                        <input class="custom-control-input js-map-active-input" 
                                               name="active" 
                                               type="radio" 
                                               value="1" 
                                               data-index="[:INDEX:]" 
                                               data-id="[:ID:]">
                                        <span class="custom-control-label">Да</span>
                                    </label>
                                </div>
                                <div class="text-center col-1">[:INDEX:]</div>
                                <div class="col-1">
                                    <div class="mt-2">Инфраструктура</div>
                                </div>
                                <div class="col-3">
                                    {{ Form::select('points[[:INDEX:]][item_id]', $infrastructuresSelect, null, ['class' => 'form-control js-form__input js-input-selectize js-point-object-select']) }}
                                    <input type="hidden" class="js-map-coordinates"
                                        name="points[[:INDEX:]][coordinates]">
                                    <input type="hidden" class="js-map-coordinates-real"
                                        name="points[[:INDEX:]][coordinates_real]">
                                    <input type="hidden" name="points[[:INDEX:]][type]" value="Infrastructure">
                                    <input type="hidden" name="points[[:INDEX:]][id]" value="">
                                </div>
                                <div class="col-1"><input type="text" class="form-control" inputmode="decimal" maxlength="32" pattern="[0-9]+([.][0-9]+)*" name="points[[:INDEX:]][display_number]" value="" placeholder="7.12" title="Номер на генплане. Если пусто — прежнее обозначение."></div>
                                <div class="col-2"></div>
                                <div class="col-2">
                                    <input type="text" class="form-control" 
                                           name="points[[:INDEX:]][url]" 
                                           placeholder="URL">
                                </div>
                                <div class="col-1 mt-2">
                                    <button type="button" class="btn btn-error js-btn-delete-row">
                                        <i class="fa fa-trash"></i>
                                    </button>
                                </div>
                            </div>
                        </template>

                        <!-- Шаблон для дома -->
                        <template data-type="house">
                            <div class="row js-row js-remove-item mt-2">
                                <div class="text-center col-1">
                                    <label class="custom-control custom-radio custom-control-inline mr-0 mt-2">
                                        <input class="custom-control-input js-map-active-input" 
                                               name="active" 
                                               type="radio" 
                                               value="1" 
                                               data-index="[:INDEX:]" 
                                               data-id="[:ID:]">
                                        <span class="custom-control-label">Да</span>
                                    </label>
                                </div>
                                <div class="text-center col-1">[:INDEX:]</div>
                                <div class="col-1">
                                    <div class="mt-2">Дом</div>
                                </div>
                                <div class="col-3">
                                    {{ Form::select('points[[:INDEX:]][item_id]', $housTypesSelect, null, ['class' => 'form-control js-form__input js-input-selectize js-point-object-select']) }}
                                    <input type="hidden" class="js-map-coordinates"
                                        name="points[[:INDEX:]][coordinates]">
                                    <input type="hidden" class="js-map-coordinates-real"
                                        name="points[[:INDEX:]][coordinates_real]">
                                    <input type="hidden" name="points[[:INDEX:]][type]" value="HousType">
                                    <input type="hidden" name="points[[:INDEX:]][id]" value="">
                                </div>
                                <div class="col-1"><input type="text" class="form-control" inputmode="decimal" maxlength="32" pattern="[0-9]+([.][0-9]+)*" name="points[[:INDEX:]][display_number]" value="" placeholder="7.12" title="Номер на генплане. Если пусто — прежнее обозначение."></div>
                                <div class="col-2"></div>
                                <div class="col-2"></div>
                                <div class="col-1 mt-2">
                                    <button type="button" class="btn btn-error js-btn-delete-row">
                                        <i class="fa fa-trash"></i>
                                    </button>
                                </div>
                            </div>
                        </template>
                    </div>

                    <div class="card-footer text-right">
                        <a href="/admin" class="pjax js-back btn btn-default">
                            <i class="fe fe-chevron-left"></i> Назад
                        </a>
                        <button type="submit" class="btn btn-primary">
                            <i class="fe fe-save"></i> Сохранить
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <link rel="stylesheet" href="https://unpkg.com/leaflet/dist/leaflet.css" />
    <script src="https://unpkg.com/leaflet/dist/leaflet.js"></script>
    <script src="{{ timed_asset('/assets/admin/js/map.js') }}"></script>
@endpush
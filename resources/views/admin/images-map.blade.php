@component('admin.partials.form.components.wrapper', ['name' => $name, 'labelName' => 'd', 'wrapped' => false])
    @php($type = is_null($type) ? 'main' : $type)
    @php($multiple = is_null($multiple) ? true : $multiple)
    @php($customAttributes = $customAttributes ? $customAttributes : [])
    <input name="{{ $name }}[{{ $type }}][present]" value="1" type="hidden">
    <div class="row gutters-sm js-images__wrapper" data-images-type="{{ $type }}" data-images-is-multiple="{{ $multiple }}">
        <div class="col-12 mb-3">
            <div class="custom-file">
                <input type="file" class="custom-file-input js-images__input" {{ $multiple ? 'multiple="multiple"' : '' }}>
                <label class="custom-file-label">Изображение</label>
            </div>
        </div>
        @php($key = 0)
        @php($images = $value->where('type', $type))
        @php($images = $multiple ? $images : $images->take(1))
        @foreach($images as $image)
            <div class="col-12 js-image">
                <input class="imagecheck-input js-image__is-main" name="{{ $name }}[{{ $type }}][main_index]" value="{{ $key }}" {{ $image->is_main ? 'checked' : '' }} type="radio">
                <div class="col-12 col-sm-12 js-map-col-with-objects">
                    <div class="row">
                        <div id="image-map-container" class="col-8" style="width: 100%">
                            <div id="image-map" style="width: 100%" class="image-mapper">
                                <img id="image-map-img"  style="width: 100%" class="image-mapper-img js-image__img"  src="{{ $image->getUrl() }}"  alt="">
                                <svg id="image-mapper-svg" class="image-mapper-svg" style="width: 100%;">
                                    <polygon points="" class="image-mapper-shape" data-area-index="0"
                                             style="fill: rgb(102, 102, 102); stroke: rgb(51, 51, 51); stroke-width: 1px; opacity: 0.6; cursor: pointer;"></polygon>

                                    @php($counter = 1)
                                    @foreach($model->coordinatesCircles() as $coordinatesCircles)
                                        @foreach($coordinatesCircles as $coordinatesCircle)
                                            <circle data-cx-real="{{$coordinatesCircle['x']}}" data-cy-real="{{$coordinatesCircle['y']}}" data-map-id="{{$counter}}" r="5" class="image-mapper-point" style="fill: rgb(255, 255, 255); stroke: rgb(51, 51, 51); stroke-width: 1px; opacity: 0.6; cursor: pointer;"></circle>
                                        @endforeach
                                        @php($counter++)
                                    @endforeach
                                </svg>
                            </div>
                        </div>
                        <div class="col-4">
                            <ul>
                                <li><b>Удалить точку</b>: ctrl + click</li>
                            </ul>
                        </div>
                    </div>
                    <div class="js-map-objects-wrap">
                        
                    
                        <div class="mt-6 row js-map-objects-header">
                        <div class="col-1 text-center">
                            <b>Активный</b>
                        </div>
                        <div class="col-1">
                            <b>Тип</b>
                        </div>
                        <div class="col-9">
                            <b>Связанная сущность</b>
                        </div>
                    </div>
                        @php($counter = 1)
                        @foreach($model->genPlanRelationSchemeTypes as $genPlanSchemeType)
                            <div class="row js-remove-item mt-2">
                                <div class="text-center col-1">
                                    <label class="custom-control custom-radio custom-control-inline mr-0 mt-2">
                                        <input data-map-id="{{$counter}}" class="js-form__input custom-control-input js-map-active" name="active" type="radio" value="1">
                                        <span class="custom-control-label">Да</span>
                                    </label>
                                </div>
                                <div class="col-1">
                                    <div class="mt-2">
                                        {{ $genPlanSchemeType->typeName() }}
                                    </div>
                                </div>
                                <div class="col-9">
                                    @if ($genPlanSchemeType->genplanschemeable_type == \App\Models\GenPlanObject::class)
                                        {{ Form::select("genPlanRelations[$counter][genPlanObject]", $genPlanObjects, $genPlanSchemeType->genplanschemeable_id, ['class' => 'form-control js-form__input js-input-selectize']) }}
                                    @elseif($genPlanSchemeType->genplanschemeable_type == \App\Models\GenPlanLink::class)
                                        <div class="row">
                                            <div class="col-6">
                                                {{ Form::text("genPlanRelations[$counter][genPlanLink][custom_attributes][title]", $genPlanSchemeType->genplanschemeable->custom_attributes->title, ['class' => 'form-control js-form__input', 'placeholder' => 'Название']) }}
                                            </div>
                                            <div class="col-6">
                                                {{ Form::text("genPlanRelations[$counter][genPlanLink][custom_attributes][href]", $genPlanSchemeType->genplanschemeable->custom_attributes->href, ['class' => 'form-control js-form__input', 'placeholder' => 'Ссылка']) }}
                                            </div>
                                        </div>
                                    @elseif($genPlanSchemeType->genplanschemeable_type == \App\Models\HousType::class)
                                        {{ Form::select("genPlanRelations[$counter][genPlanHousType]", $housTypes, $genPlanSchemeType->genplanschemeable_id, ['class' => 'form-control js-form__input js-input-selectize']) }}
                                    @elseif($genPlanSchemeType->genplanschemeable_type == \App\Models\Infrastructure::class)
                                        {{ Form::select("genPlanRelations[$counter][genPlanInfrastructure]", $infrastructures, $genPlanSchemeType->genplanschemeable_id, ['class' => 'form-control js-form__input js-input-selectize']) }}
                                    @else
                                        {{ Form::select("genPlanRelations[$counter][genPlanScheme]", $genPlanSchemes, $genPlanSchemeType->genplanschemeable_id, ['class' => 'form-control js-form__input js-input-selectize']) }}
                                    @endif
                                    <input value="{{$genPlanSchemeType->coordinates}}" class="js-map-coordinates" data-map-id="{{$counter}}" type="hidden" name="genPlanRelations[{{$counter}}][coordinates]"  >
                                </div>
                                <div class="col-1">
                                    <button data-map-id="{{$counter}}" type="submit" class="btn btn-error js-btn-delete">
                                        <i class="fa fa-trash"></i>
                                    </button>
                                </div>
                            </div>
                            @php($counter++)
                        @endforeach
                        <button type="button" class="btn btn-success js-btn-clone js-btn-clone-first mt-2" data-counter="{{ $counter }}">
                            <i class="fa fa-plus"></i>
                            Добавить обьект
                        </button>
                        <div class="d-none js-clone-item">
                            <div class="row js-remove-item mt-2">
                                <div class="text-center col-1">
                                    <label class="custom-control custom-radio custom-control-inline mr-0 mt-2">
                                        <input data-map-id="js-clone-counter" class="js-form__input custom-control-input js-map-active" name="active" type="radio" value="1">
                                        <span class="custom-control-label">Да</span>
                                    </label>
                                </div>
                                <div class="col-1">
                                    <div class="mt-2">
                                        {{ __('labels.object') }}
                                    </div>
                                </div>
                                <div class="col-9">
                                    {{ Form::select('genPlanRelations[js-clone-counter][genPlanObject]', $genPlanObjects, null, ['class' => 'form-control js-form__input js-input-selectize']) }}
                                    <input class="js-map-coordinates" data-map-id="js-clone-counter" type="hidden" name="genPlanRelations[js-clone-counter][coordinates]"  >
                                </div>
                                <div class="col-1 mt-2">
                                    <button type="button" class="btn btn-error js-btn-delete" data-map-id="js-clone-counter">
                                        <i class="fa fa-trash"></i>
                                    </button>
                                </div>
                            </div>
                        </div>
                        <button type="button" class="btn btn-pink js-btn-clone js-btn-clone-first mt-2 ml-2" data-counter="{{ $counter }}">
                            <i class="fa fa-plus"></i>
                            Добавить тип жилья
                        </button>
                        <div class="d-none js-clone-item">
                            <div class="row js-remove-item mt-2">
                                <div class="text-center col-1">
                                    <label class="custom-control custom-radio custom-control-inline mr-0 mt-2">
                                        <input data-map-id="js-clone-counter" class="js-form__input custom-control-input js-map-active" name="active" type="radio" value="1">
                                        <span class="custom-control-label">Да</span>
                                    </label>
                                </div>
                                <div class="col-1">
                                    <div class="mt-2">
                                        {{ __('labels.house_type') }}
                                    </div>
                                </div>
                                <div class="col-9">
                                    {{ Form::select('genPlanRelations[js-clone-counter][genPlanHousType]', $housTypes, null, ['class' => 'form-control js-form__input js-input-selectize']) }}
                                    <input class="js-map-coordinates" data-map-id="js-clone-counter" type="hidden" name="genPlanRelations[js-clone-counter][coordinates]"  >
                                </div>
                                <div class="col-1 mt-2">
                                    <button type="button" class="btn btn-error js-btn-delete" data-map-id="js-clone-counter">
                                        <i class="fa fa-trash"></i>
                                    </button>
                                </div>
                            </div>
                        </div>
                        <button type="button" class="btn btn-cyan js-btn-clone js-btn-clone-first mt-2 ml-2" data-counter="{{ $counter }}">
                            <i class="fa fa-plus"></i>
                            Добавить инфраструктуру
                        </button>
                        <div class="d-none js-clone-item">
                            <div class="row js-remove-item mt-2">
                                <div class="text-center col-1">
                                    <label class="custom-control custom-radio custom-control-inline mr-0 mt-2">
                                        <input data-map-id="js-clone-counter" class="js-form__input custom-control-input js-map-active" name="active" type="radio" value="1">
                                        <span class="custom-control-label">Да</span>
                                    </label>
                                </div>
                                <div class="col-1">
                                    <div class="mt-2">
                                        Инфр.
                                    </div>
                                </div>
                                <div class="col-9">
                                    {{ Form::select('genPlanRelations[js-clone-counter][genPlanInfrastructure]', $infrastructures, null, ['class' => 'form-control js-form__input js-input-selectize']) }}
                                    <input class="js-map-coordinates" data-map-id="js-clone-counter" type="hidden" name="genPlanRelations[js-clone-counter][coordinates]"  >
                                </div>
                                <div class="col-1 mt-2">
                                    <button type="button" class="btn btn-error js-btn-delete" data-map-id="js-clone-counter">
                                        <i class="fa fa-trash"></i>
                                    </button>
                                </div>
                            </div>
                        </div>
                        <button type="button" class="btn btn-azure js-btn-clone js-btn-clone-first mt-2 ml-2" data-counter="{{ $counter }}">
                            <i class="fa fa-plus"></i>
                            Добавить схему
                        </button>
                        <div class="d-none js-clone-item">
                            <div class="row js-remove-item mt-2">
                                <div class="text-center col-1">
                                    <label class="custom-control custom-radio custom-control-inline mr-0 mt-2">
                                        <input data-map-id="js-clone-counter" class="js-form__input custom-control-input js-map-active" name="active" type="radio" value="1">
                                        <span class="custom-control-label">Да</span>
                                    </label>
                                </div>
                                <div class="col-1">
                                    <div class="mt-2">
                                        {{ __('labels.scheme') }}
                                    </div>
                                </div>
                                <div class="col-9">
                                    {{ Form::select('genPlanRelations[js-clone-counter][genPlanScheme]', $genPlanSchemes, null, ['class' => 'form-control js-form__input js-input-selectize']) }}
                                    <input class="js-map-coordinates" data-map-id="js-clone-counter" type="hidden" name="genPlanRelations[js-clone-counter][coordinates]"  >
                                </div>
                                <div class="col-1 mt-2">
                                    <button type="button" class="btn btn-error js-btn-delete" data-map-id="js-clone-counter">
                                        <i class="fa fa-trash"></i>
                                    </button>
                                </div>
                            </div>
                        </div>
                        <button type="button" class="btn btn-warning js-btn-clone js-btn-clone-first mt-2 ml-2" data-counter="{{ $counter }}">
                            <i class="fa fa-plus"></i>
                            Добавить ссылку
                        </button>
                        <div class="d-none js-clone-item">
                            <div class="row js-remove-item mt-2">
                                <div class="text-center col-1">
                                    <label class="custom-control custom-radio custom-control-inline mr-0 mt-2">
                                        <input data-map-id="js-clone-counter" class="js-form__input custom-control-input js-map-active" name="active" type="radio" value="1">
                                        <span class="custom-control-label">Да</span>
                                    </label>
                                </div>
                                <div class="col-1">
                                    <div class="mt-2">
                                       Ссылка
                                    </div>
                                </div>
                                <div class="col-9">
                                    <div class="row">
                                        <div class="col-6">
                                            {{ Form::text('genPlanRelations[js-clone-counter][genPlanLink][custom_attributes][title]', null, ['class' => 'form-control js-form__input', 'placeholder' => 'Название']) }}
                                        </div>
                                        <div class="col-6">
                                            {{ Form::text('genPlanRelations[js-clone-counter][genPlanLink][custom_attributes][href]', null, ['class' => 'form-control js-form__input', 'placeholder' => 'Ссылка']) }}
                                        </div>
                                    </div>
                                   <input class="js-map-coordinates" data-map-id="js-clone-counter" type="hidden" name="genPlanRelations[js-clone-counter][coordinates]"  >
                                </div>
                                <div class="col-1 mt-2">
                                    <button type="button" class="btn btn-error js-btn-delete" data-map-id="js-clone-counter">
                                        <i class="fa fa-trash"></i>
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <input class="js-image__path" type="hidden" data-name-before="{{ $name }}[{{ $type }}][values]" name="{{ $name }}[{{ $type }}][values][{{ $key }}][path]" data-name-after="[path]" value="{{ $image->path }}">
                <input class="js-image__is-new" type="hidden" data-name-before="{{ $name }}[{{ $type }}][values]" name="{{ $name }}[{{ $type }}][values][{{ $key }}][is_new]" data-name-after="[is_new]" value="0">
                <a href="#" class="imagecheck-remove js-image__remove"><span class="fe fe-x"></span></a>
                @include('admin.partials.form.components.image-custom-attributes', ['name' => $name, 'type' => $type, 'customAttributes' => $customAttributes, 'key' => $key, 'image' => $image])
            </div>
            @php($key++)
        @endforeach
        <div class="col-12 js-image js-image--clone">
            <input class="imagecheck-input js-image__is-main" name="{{ $name }}[{{ $type }}][main_index]" value="{{ $key }}" type="radio" disabled>
            <div class="col-12 col-sm-12 js-map-col-with-objects">
                <div class="row">
                    <div id="image-map-container" class="col-8" style="width: 100%">
                        <div id="image-map" style="width: 100%" class="image-mapper">
                            <img id="image-map-img"  style="width: 100%" class="image-mapper-img js-image__img" src="" alt="">
                            <svg id="image-mapper-svg" class="image-mapper-svg" style="width: 100%;">
                                <polygon points="" class="image-mapper-shape" data-area-index="0"
                                         style="fill: rgb(102, 102, 102); stroke: rgb(51, 51, 51); stroke-width: 1px; opacity: 0.6; cursor: pointer;"></polygon>
                            </svg>
                        </div>
                    </div>
                    <div class="col-4">
                        <ul>
                            <li><b>Удалить точку</b>: ctrl + click</li>
                        </ul>
                    </div>
                </div>
                <div class="js-map-objects-wrap">
                    <div class="mt-6 row js-map-objects-header">
                        <div class="col-1 text-center">
                            Активный
                        </div>
                        <div class="col-10">
                            Связанная сущность
                        </div>
                    </div>
                    @php($counter = 1)
                    <button type="button" class="btn btn-success js-btn-clone js-btn-clone-first mt-2" data-counter="{{ $counter }}">
                        <i class="fa fa-plus"></i>
                        Добавить обьект
                    </button>
                    <div class="d-none js-clone-item">
                        <div class="row js-remove-item mt-2">
                            <div class="text-center col-1">
                                <label class="custom-control custom-radio custom-control-inline mr-0 mt-2">
                                    <input data-map-id="js-clone-counter" class="js-form__input custom-control-input js-map-active" name="active" type="radio" value="1">
                                    <span class="custom-control-label">Да</span>
                                </label>
                            </div>
                            <div class="col-1">
                                <div class="mt-2">
                                    {{ __('labels.object') }}
                                </div>
                            </div>
                            <div class="col-9">
                                {{ Form::select('genPlanRelations[js-clone-counter][genPlanObject]', $genPlanObjects, null, ['class' => 'form-control js-form__input js-input-selectize']) }}
                                <input class="js-map-coordinates" data-map-id="js-clone-counter" type="hidden" name="genPlanRelations[js-clone-counter][coordinates]"  >
                            </div>
                            <div class="col-1 mt-2">
                                <button type="button" class="btn btn-error js-btn-delete" data-map-id="js-clone-counter">
                                    <i class="fa fa-trash"></i>
                                </button>
                            </div>
                        </div>
                    </div>
                    <button type="button" class="btn btn-azure js-btn-clone js-btn-clone-first mt-2 ml-2" data-counter="{{ $counter }}">
                        <i class="fa fa-plus"></i>
                        Добавить схему
                    </button>
                    <div class="d-none js-clone-item">
                        <div class="row js-remove-item mt-2">
                            <div class="text-center col-1">
                                <label class="custom-control custom-radio custom-control-inline mr-0 mt-2">
                                    <input data-map-id="js-clone-counter" class="js-form__input custom-control-input js-map-active" name="active" type="radio" value="1">
                                    <span class="custom-control-label">Да</span>
                                </label>
                            </div>
                            <div class="col-1">
                                <div class="mt-2">
                                    {{ __('labels.scheme') }}
                                </div>
                            </div>
                            <div class="col-9">
                                {{ Form::select('genPlanRelations[js-clone-counter][genPlanScheme]', $genPlanSchemes, null, ['class' => 'form-control js-form__input js-input-selectize']) }}
                                <input class="js-map-coordinates" data-map-id="js-clone-counter" type="hidden" name="genPlanRelations[js-clone-counter][coordinates]"  >
                            </div>
                            <div class="col-1 mt-2">
                                <button type="button" class="btn btn-error js-btn-delete" data-map-id="js-clone-counter">
                                    <i class="fa fa-trash"></i>
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <input class="js-image__path" type="hidden" data-name-before="{{ $name }}[{{ $type }}][values]" name="{{ $name }}[{{ $type }}][values][{{ $key }}][path]" data-name-after="[path]" value="" disabled>
            <input class="js-image__is-new" type="hidden" data-name-before="{{ $name }}[{{ $type }}][values]" name="{{ $name }}[{{ $type }}][values][{{ $key }}][is_new]" data-name-after="[is_new]" value="1" disabled>
            <a href="#" class="imagecheck-remove js-image__remove"><span class="fe fe-x"></span></a>
            @include('admin.partials.form.components.image-custom-attributes', ['name' => $name, 'type' => $type, 'customAttributes' => $customAttributes, 'key' => $key, 'image' => null])
        </div>
    </div>
@endcomponent

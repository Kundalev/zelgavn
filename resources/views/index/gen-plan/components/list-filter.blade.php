{!! Form::open(['route' => 'index.gen-plan.list', 'class' => 'js-form-filter', 'data-target' => '#genplan-list']) !!}
    <div class="filter">
        <div class="item">
            <div class="item__title">
                Тип жилья
            </div>
            @foreach($genPlanCategories as $genPlanCategory)
                <div class="checkbox">
                    {{ Form::checkbox('filter[gen_plan_categories][]', $genPlanCategory->id, null, ['id' => 'cb' . $loop->iteration]) }}
                    <label for="{{ 'cb' . $loop->iteration}}">{{ $genPlanCategory->title }}</label>
                </div>
            @endforeach
        </div>
        <div class="item">
            <div class="item__title">
                Площадь
            </div>
            <div class="input-wrapper">
                {{ Form::text('filter[square_from]', null, ['placeholder' => "от", 'class' => 'js-form-filter-input']) }}
                {{ Form::text('filter[square_to]', null, ['placeholder' => "до", 'class' => 'js-form-filter-input']) }}
            </div>
        </div>
    </div>
{!! Form::close() !!}

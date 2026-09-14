@php($model = $credit)

@extends('admin.partials.entity.form')

@section('form')
    @php(Form::setModel($model))
    <div class="row">
        <div class="col">
            {{ Form::adminText('title') }}
        </div>
    </div>
    <div class="row">
        <div class="col-2">
              {{ Form::adminSelect('bank_id', $model->banks(), null, [], 'Банк') }}
        </div>
    </div>
  
    <!-- <div class="row">
        <div class="col-2">
            {{ Form::adminNumber("min_duration", $model->min_duration, ['step' => 1], 'Минимальный срок кредита') }}
        </div>
         <div class="col-2">
             {{ Form::adminNumber("max_duration", $model->max_duration, ['step' => 1], 'Максимальный срок кредита') }}
         </div>
    </div>
    <div class="row">
        <div class="col-2">
            {{ Form::adminNumber("min_deposit", $model->min_deposit, ['step' => 1], 'Минимальный первоначальный взнос') }}
        </div>
         <div class="col-2">
             {{ Form::adminNumber("max_deposit", $model->max_deposit, ['step' => 1], 'Максимальный первоначальный взнос') }}
         </div>
    </div> -->
    <div class="row">
        <div class="col-2">
            {{ Form::adminNumber("deposit", $model->deposit, [], 'Первоначальный взнос (в процентах)') }}
        </div>
    </div>
    <div class="row">
        <div class="col-2">
            {{ Form::adminNumber("duration", $model->duration, [], 'Срок кредита (кол-во месяцев)') }}
        </div>
    </div>
        <div class="row">
        <div class="col-2">
            {{ Form::adminNumber("delay", $model->delay, [], 'Отсрочка платежа (кол-во месяцев)') }}
        </div>
    </div>

    <div class="row">
        <div class="col">
            {{ Form::adminWysiwyg('description') }}
        </div>
    </div>

    <div class="row">
        <div class="col">
            <div class="form-group">
                <div class="form-check">
                    {{ Form::checkbox('is_annuity', 1, $model->is_annuity ?? false, ['class' => 'form-check-input', 'id' => 'is_annuity']) }}
                    {{ Form::label('is_annuity', 'Аннуитетные платежи', ['class' => 'form-check-label']) }}
                </div>
                <div class="form-check">
                    {{ Form::checkbox('is_differentiated', 1, $model->is_differentiated ?? false, ['class' => 'form-check-input', 'id' => 'is_differentiated']) }}
                    {{ Form::label('is_differentiated', 'Дифференцированные платежи', ['class' => 'form-check-label']) }}
                </div>
            </div>
        </div>
    </div>

    
    <hr>
    <h5>Период 1</h5>
    <div class="row">
        <div class="col-2">
            {{ Form::adminNumber("p1_duration", $model->p1_duration, [], 'Кол-во месяцев выплат') }}
        </div>
        <div class="col-2">
            {{ Form::adminNumber("p1_percent", $model->p1_percent, ['step' => 0.001], 'Ставка по кредиту') }}
        </div>
    </div>
    <h5>Период 2</h5>
    <div class="row">
        <div class="col-2">
            {{ Form::adminNumber("p2_duration", $model->p2_duration, [], 'Кол-во месяцев выплат') }}
        </div>
        <div class="col-2">
            {{ Form::adminNumber("p2_percent", $model->p2_percent, ['step' => 0.001], 'Ставка по кредиту') }}
        </div>
    </div>
    
    
@endsection

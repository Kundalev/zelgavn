@extends('admin.layouts.main')

@push('title', __($sectionPath . '.title'))

@section('content')
        <div class="row row-cards row-deck">
        <div class="col-12">
            <div class="card">
                <div class="card-header mb-5">
                    <div class="row justify-content-between d-flex flex-grow-1">
                        <div class="col">
                            <h3 class="card-title">{{ __($sectionPath . '.title') }}</h3>
                        </div>
                        <div class="col text-right">
                            <a class="btn btn-sm btn-primary" href="{{ url()->previous() }}">
                                <i class="fe fe-chevron-left"></i>
                                Назад
                            </a>
                        </div>
                    </div>
                </div>
                @if($component->custom_attributes->$keyItems)
                    @include('admin.partials.components.order.list-menu-items', ['level' => 1, 'component' => $component])
                @else
                    <div class="card-footer">
                        <div class="text-muted">{{ __('labels.not_found') }}</div>
                    </div>
                @endif
            </div>
        </div>
    </div>
@endsection

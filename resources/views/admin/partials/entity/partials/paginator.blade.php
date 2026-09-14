@if($models->lastPage() > 1)
    <div class="card-footer">
        <nav>
            {{ $models->links('admin.partials.entity.partials.paginator_links') }}
        </nav>
    </div>
@endif
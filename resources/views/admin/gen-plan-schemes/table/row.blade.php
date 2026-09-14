<tr>
    <td class="text-center w-1">
        @include('admin.partials.entity.table.id')
    </td>
    <td>
        <div>
            @include('admin.partials.entity.table.title', ['level' => $level, 'title' => $model->title])
        </div>
    </td>
    <td>
        @include('admin.partials.entity.table.date')
    </td>
    <td class="text-center">
        <div class="item-action text-right">
            @include('admin.partials.entity.actions.dropdown-edit')
            @include('admin.partials.entity.actions.dropdown-delete', ['wrapRelation' => !$model->parent_id])
        </div>
    </td>
</tr>

@foreach($model->scheme_childs as $child)
    @include('admin.gen-plan-schemes.table.row', [
        'model' => $child->genplanschemeable,
        'level' => $level + 1,
    ])
@endforeach

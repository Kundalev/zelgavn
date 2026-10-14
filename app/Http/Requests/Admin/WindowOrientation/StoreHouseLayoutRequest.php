<?php

namespace App\Http\Requests\Admin\WindowOrientation;

use App\Http\Requests\Request;

class StoreHouseLayoutRequest extends Request
{
    public function rules(): array
    {
        return [
            'horizontal_layout' => ['nullable', 'array', 'required_without:map_placement'],
            'horizontal_layout.layers' => ['required_with:horizontal_layout', 'array', 'max:100'],
            'horizontal_layout.layers.*.sourceFloorId' => ['required', 'integer', 'min:1'],
            'horizontal_layout.layers.*.geometryHash' => ['required', 'regex:/^[a-f0-9]{64}$/i'],
            'horizontal_layout.layers.*.x' => ['required', 'numeric', 'between:-100000,100000'],
            'horizontal_layout.layers.*.y' => ['required', 'numeric', 'between:-100000,100000'],
            'horizontal_layout.layers.*.rotation' => ['required', 'numeric', 'between:-360,360'],
            'horizontal_layout.layers.*.scale' => ['required', 'numeric', 'between:0.05,20'],
            'horizontal_layout.layers.*.flipX' => ['required', 'boolean'],
            'horizontal_layout.layers.*.flipY' => ['required', 'boolean'],

            'map_placement' => ['nullable', 'array', 'required_without:horizontal_layout'],
            'map_placement.lat' => ['required_with:map_placement', 'numeric', 'between:-100000,100000'],
            'map_placement.lng' => ['required_with:map_placement', 'numeric', 'between:-100000,100000'],
            'map_placement.zoom' => ['required_with:map_placement', 'numeric', 'between:0,20'],
            'map_placement.corners' => ['required_with:map_placement', 'array', 'size:4'],
            'map_placement.corners.*.x' => ['required', 'numeric', 'between:-100000,100000'],
            'map_placement.corners.*.y' => ['required', 'numeric', 'between:-100000,100000'],
            'map_placement.floorVector' => ['nullable', 'array'],
            'map_placement.floorVector.x' => ['required_with:map_placement.floorVector', 'numeric', 'between:-1000,1000'],
            'map_placement.floorVector.y' => ['required_with:map_placement.floorVector', 'numeric', 'between:-1000,1000'],
            'map_placement.heightReferenceFloorNumber' => ['nullable', 'integer', 'between:1,200'],
            'map_placement.heightReferenceEntranceKey' => ['nullable', 'string', 'max:60'],
            'map_placement.occluders' => ['nullable', 'array', 'max:20'],
            'map_placement.occluders.*.label' => ['nullable', 'string', 'max:100'],
            'map_placement.occluders.*.points' => ['required', 'array', 'min:3', 'max:80'],
            'map_placement.occluders.*.points.*.x' => ['required', 'numeric', 'between:-100000,100000'],
            'map_placement.occluders.*.points.*.y' => ['required', 'numeric', 'between:-100000,100000'],
            'map_placement.heightTop' => ['nullable', 'array'],
            'map_placement.heightTop.x' => ['required_with:map_placement.heightTop', 'numeric', 'between:-1000,1000'],
            'map_placement.heightTop.y' => ['required_with:map_placement.heightTop', 'numeric', 'between:-1000,1000'],
            'map_placement.heightBottom' => ['nullable', 'array'],
            'map_placement.heightBottom.x' => ['required_with:map_placement.heightBottom', 'numeric', 'between:-1000,1000'],
            'map_placement.heightBottom.y' => ['required_with:map_placement.heightBottom', 'numeric', 'between:-1000,1000'],
        ];
    }
}

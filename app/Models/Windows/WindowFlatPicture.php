<?php

namespace App\Models\Windows;

use Illuminate\Database\Eloquent\Model;

/** W-13: how an apartment's own picture lies against the floor plan (see FlatPictureFit). */
class WindowFlatPicture extends Model
{
    protected $fillable = ['apartment_id', 'image_id', 'image_path', 'rot', 'mirror', 'scale', 'cx', 'cy', 'tx', 'ty', 'width', 'height', 'score', 'second', 'walls', 'reliable', 'computed_at'];

    protected $casts = [
        'rot' => 'integer', 'mirror' => 'boolean', 'reliable' => 'boolean',
        'scale' => 'float', 'cx' => 'float', 'cy' => 'float', 'tx' => 'float', 'ty' => 'float', 'score' => 'float', 'second' => 'float', 'walls' => 'float',
        'computed_at' => 'datetime',
    ];

    /** the fit as FlatPictureFit::map() takes it */
    public function fit(): array
    {
        return $this->only(['rot', 'mirror', 'scale', 'cx', 'cy', 'tx', 'ty']);
    }
}

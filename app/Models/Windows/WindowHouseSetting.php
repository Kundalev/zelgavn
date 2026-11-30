<?php

namespace App\Models\Windows;

use App\Models\HousType;
use Illuminate\Database\Eloquent\Model;

/** W-13: the north of a house and what lies beyond each side of its entrances. */
class WindowHouseSetting extends Model
{
    protected $fillable = ['hous_type_id', 'north', 'labels'];

    protected $casts = [
        'north' => 'float',
        'labels' => 'array',
    ];

    public function house()
    {
        return $this->belongsTo(HousType::class, 'hous_type_id');
    }

    /** the label of a side (N, E, S, W) of an entrance; an entrance without its own takes the house's ("*") */
    public function label(?int $entrance, string $side): string
    {
        $labels = $this->labels ?? [];
        $own = trim((string) ($labels[(string) $entrance][$side] ?? ''));
        return $own !== '' ? $own : trim((string) ($labels['*'][$side] ?? ''));
    }
}

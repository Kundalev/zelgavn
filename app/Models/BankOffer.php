<?php

namespace App\Models;

use App\FieldTypes\MenuItemType;
use App\Models\CustomAttributes\CustomAttributableInterface;
use App\Models\CustomAttributes\CustomAttributableTrait;
use App\Models\CustomAttributes\CustomAttributesScheme;
use App\Models\Image\ImageableTrait;
use Illuminate\Database\Eloquent\Model;

class BankOffer extends Model implements CustomAttributableInterface
{
    use ImageableTrait;
    use CustomAttributableTrait;

    protected $fillable = [
        'id',
        'title',
        'term',
        'rate',
        'site_name',
        'site_url',
    ];

    public function purchaseTerms()
    {
        $this->belongsToMany(PurchaseTerm::class);
    }

    public function getCustomAttributesScheme()
    {
        return (new CustomAttributesScheme())
            ->add('details', new MenuItemType());
    }

    public function imagesConfig()
    {
        return [
            'main' => [
                'index' => [
                    'width' => 37,
                    'height' => 35,
                ],
            ],
        ];
    }
}

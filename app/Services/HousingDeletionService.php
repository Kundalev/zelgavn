<?php

namespace App\Services;

use App\Models\Apartment;
use App\Models\Floor;
use App\Models\Image\Image;
use Illuminate\Database\Eloquent\Model;
use RuntimeException;

final class HousingDeletionService
{
    public function deleteApartment(Apartment $apartment): bool
    {
        return $apartment->getConnection()->transaction(function () use ($apartment): bool {
            $current = $apartment->newQuery()->whereKey($apartment->getKey())->lockForUpdate()->first();
            if (!$current) {
                return false;
            }
            $db = $current->getConnection();
            foreach (['apartment_apartment_type', 'apartment_apartment_extra', 'apartment_apartment_decoration', 'apartment_finishing', 'apartment_purchase_term', 'window_orientation_results', 'window_orientation_wall_marks'] as $table) {
                $db->table($table)->where('apartment_id', $current->getKey())->delete();
            }
            foreach (['apartment_2_room', 'apartment_3_room', 'apartment_4_room', 'apartment_townhouse'] as $column) {
                $db->table('promo_pages')->where($column, $current->getKey())->update([$column => null]);
            }
            $this->deleteOwnedMetadata($current);
            if ($current->delete() === false) {
                throw new RuntimeException('Apartment deletion was refused: '.$current->getKey());
            }
            return true;
        });
    }

    public function deleteFloor(Floor $floor): bool
    {
        return $floor->getConnection()->transaction(function () use ($floor): bool {
            $current = $floor->newQuery()->whereKey($floor->getKey())->lockForUpdate()->first();
            if (!$current) {
                return false;
            }
            $apartments = Apartment::on($current->getConnectionName())
                ->where('floor_id', $current->getKey())->orderBy('id')->lockForUpdate()->get();
            foreach ($apartments as $apartment) {
                $this->deleteApartment($apartment);
            }
            $db = $current->getConnection();
            $configIds = $db->table('window_orientation_floor_configs')->where('floor_id', $current->getKey())->pluck('id');
            foreach (['window_orientation_results', 'window_orientation_wall_marks'] as $table) {
                $db->table($table)->whereIn('floor_config_id', $configIds)->delete();
            }
            $db->table('window_orientation_floor_configs')->where('floor_id', $current->getKey())->delete();
            $this->deleteOwnedMetadata($current);
            if ($current->delete() === false) {
                throw new RuntimeException('Floor deletion was refused: '.$current->getKey());
            }
            return true;
        });
    }

    private function deleteOwnedMetadata(Model $owner): void
    {
        $db = $owner->getConnection();
        $imageIds = $db->table('images')->where('imageable_type', $owner->getMorphClass())
            ->where('imageable_id', $owner->getKey())->pluck('id');
        $imageType = (new Image())->getMorphClass();
        $db->table('custom_attributes')->where('attributable_type', $imageType)->whereIn('attributable_id', $imageIds)->delete();
        $db->table('seo_tags')->where('seotagsable_type', $imageType)->whereIn('seotagsable_id', $imageIds)->delete();

        // Remove ownership records, not physical files which may be shared or needed for recovery.
        foreach ([
            'custom_attributes' => 'attributable',
            'seo_tags' => 'seotagsable',
            'images' => 'imageable',
            'files' => 'fileable',
            'components' => 'componentable',
            'map_points' => 'objectable',
            'gen_plan_scheme_types' => 'genplanschemeable',
        ] as $table => $prefix) {
            $db->table($table)->where($prefix.'_type', $owner->getMorphClass())
                ->where($prefix.'_id', $owner->getKey())->delete();
        }
    }
}

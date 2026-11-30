<?php

namespace App\Http\Controllers\Admin;

use App\Models\Infrastructure;
use App\Models\HousType;
use App\Models\MapPoint;
use App\Models\InfrastructureGroup;
use Illuminate\Routing\Controller as BaseController;
use Illuminate\Validation\ValidationException;
use DB;

class MapController extends BaseController
{
    public function indexObjects()
    {
        $allInfrastructures = Infrastructure::query()
            ->orderBy('title', 'ASC')
            ->get();

        $infrastructuresSelect = $allInfrastructures->pluck('title', 'id')
            ->prepend('-Не выбран-', '')
            ->toArray();

        $housTypesSelect = HousType::query()
            ->orderBy('title', 'ASC')
            ->pluck('title', 'id')
            ->prepend('-Не выбран-', '')
            ->toArray();

        $points = MapPoint::with('objectable')->get();

        $groupsData = [];
        foreach ($points as $point) {
            if ($point->objectable instanceof InfrastructureGroup) {
                $group = $point->objectable;
                $group->load('infrastructures');

                $occupiedInOtherGroups = Infrastructure::whereNotNull('infrastructure_group_id')
                    ->where('infrastructure_group_id', '!=', $group->id)
                    ->pluck('id')
                    ->toArray();

                $availableInfrastructures = $allInfrastructures
                    ->whereNotIn('id', $occupiedInOtherGroups)
                    ->pluck('title', 'id')
                    ->toArray();

                $groupsData[$group->id] = [
                    'group' => $group,
                    'available_infrastructures' => $availableInfrastructures
                ];
            }
        }

        $freeInfrastructures = Infrastructure::whereNull('infrastructure_group_id')
            ->orderBy('title', 'ASC')
            ->pluck('title', 'id')
            ->toArray();

        return view('admin.map.objects', compact(
            'points',
            'infrastructuresSelect',
            'housTypesSelect',
            'groupsData',
            'freeInfrastructures'
        ));
    }

    public function storeObjects()
    {
        request()->validate([
            'points.*.item_id' => 'nullable|integer',
            'points.*.type' => 'required|string|in:Infrastructure,HousType,InfrastructureGroup',
            'points.*.coordinates' => 'required|string',
            'points.*.coordinates_real' => 'required|string',
            'points.*.id' => 'nullable|integer',
            'points.*.title' => 'nullable|string|max:255',
            'points.*.object_id' => 'nullable|integer',
            'points.*.display_number' => ['nullable', 'string', 'max:32', 'regex:/\A[0-9]+(?:\.[0-9]+)*\z/'],
            'points.*.url' => 'nullable|string',
            'points.*.infrastructure_ids' => 'nullable|array',
            'points.*.infrastructure_ids.*' => 'nullable|exists:infrastructures,id',
        ]);

        DB::transaction(function () {
            $requestPoints = request()->input('points', []);
            $usedPointIds = [];

            foreach ($requestPoints as $index => $it) {

                if ($it['type'] === 'InfrastructureGroup') {
                    if (empty($it['title'] ?? '')) {
                        throw ValidationException::withMessages(["points.{$index}.title" => 'Укажите название группы в строке №' . $index]);
                    }

                    $point = $this->findOrCreateMapPoint($it['id'] ?? null);

                    $point->coordinates = json_decode($it['coordinates']);
                    $point->coordinates_real = json_decode($it['coordinates_real']);

                    if (array_key_exists('display_number', $it)) {
                        $point->display_number = $it['display_number'];
                    }
                    $point->url = $it['url'] ?? null;

                    $group = $this->findOrCreateInfrastructureGroup($it['object_id'] ?? null, $it['title']);
                    $this->syncInfrastructureGroupRelations($group->id, $it['infrastructure_ids'] ?? []);

                    $point->objectable()->associate($group);
                    $point->save();

                    $usedPointIds[] = $point->id;
                    continue;
                }

                if (empty($it['item_id'])) {
                    if (!empty($it['id'])) {
                        $this->deleteMapPoint($it['id']);
                    }
                    continue;
                }

                $point = $this->findOrCreateMapPoint($it['id'] ?? null);

                $point->coordinates = json_decode($it['coordinates']);
                $point->coordinates_real = json_decode($it['coordinates_real']);

                if (array_key_exists('display_number', $it)) {
                    $point->display_number = $it['display_number'];
                }

                if ($it['type'] === 'Infrastructure') {
                    $point->url = $it['url'] ?? null;
                }

                $point->save();

                $objectModel = 'App\\Models\\' . $it['type'];
                $object = app($objectModel)::find($it['item_id']);

                if (!$object) {
                    throw ValidationException::withMessages(["points.{$index}.item_id" => 'Не найдена сущность в строке №' . $index]);
                }

                $object->mapPoint()->save($point);

                $usedPointIds[] = $point->id;
            }

            if (!empty($usedPointIds)) {
                MapPoint::whereNotIn('id', $usedPointIds)->delete();
            } else {
                MapPoint::query()->delete();
            }

            $this->cleanupOrphanedGroups();
        });

        return response()->json(['message' => 'Сохранено', 'refresh' => 1]);
    }


    private function findOrCreateMapPoint(?int $id): MapPoint
    {
        if ($id) {
            $point = MapPoint::find($id);
            if ($point) return $point;
        }
        return new MapPoint();
    }

    private function findOrCreateInfrastructureGroup(?int $id, string $title): InfrastructureGroup
    {
        if ($id) {
            $group = InfrastructureGroup::find($id);
            if ($group) {
                $group->title = $title;
                $group->save();
                return $group;
            }
        }

        $group = new InfrastructureGroup();
        $group->title = $title;
        $group->save();
        return $group;
    }

    private function syncInfrastructureGroupRelations(int $groupId, array $infrastructureIds): void
    {
        $infrastructureIds = array_filter($infrastructureIds ?? [], fn($id) => !empty($id) && $id !== '');
        $infrastructureIds = array_values($infrastructureIds);

        Infrastructure::where('infrastructure_group_id', $groupId)
            ->whereNotIn('id', $infrastructureIds)
            ->update(['infrastructure_group_id' => null]);

        if (!empty($infrastructureIds)) {
            Infrastructure::whereIn('id', $infrastructureIds)
                ->update(['infrastructure_group_id' => $groupId]);
        }
    }

    private function deleteMapPoint(?int $pointId): void
    {
        if (!$pointId) return;

        $point = MapPoint::find($pointId);
        if (!$point) return;

        if ($point->objectable_type === 'App\\Models\\InfrastructureGroup') {
            $group = $point->objectable;
            if ($group) {
                Infrastructure::where('infrastructure_group_id', $group->id)
                    ->update(['infrastructure_group_id' => null]);
                $group->delete();
            }
        }

        $point->delete();
    }

    private function cleanupOrphanedGroups(): void
    {
        $orphanedGroups = InfrastructureGroup::whereDoesntHave('mapPoint')->get();

        foreach ($orphanedGroups as $group) {
            Infrastructure::where('infrastructure_group_id', $group->id)
                ->update(['infrastructure_group_id' => null]);
            $group->delete();
        }
    }

    public function indexQuarters()
    {
        $infrastructuresSelect = Infrastructure::query()
            ->orderBy('title', 'ASC')
            ->pluck('title', 'id')
            ->prepend('-Не выбран-', '')
            ->toArray();

        $housTypesSelect = HousType::query()
            ->orderBy('title', 'ASC')
            ->pluck('title', 'id')
            ->prepend('-Не выбран-', '')
            ->toArray();

        $points = MapPoint::get();

        return view('admin.map.quarters', compact('points', 'infrastructuresSelect', 'housTypesSelect'));
    }
}
<?php

require '/var/www/zelgavan/vendor/autoload.php';
$app = require '/var/www/zelgavan/bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

$house = App\Models\HousType::query()->findOrFail(98);
$data = app(App\Services\WindowOrientation\WindowOrientationLabService::class)->dashboard($house);

echo json_encode([
    'house' => $data['house'],
    'compass' => [
        'northAngleDeg' => $data['compass']['northAngleDeg'],
        'configured' => $data['compass']['configured'],
    ],
    'entranceCount' => count($data['entrances']),
    'floorCount' => array_sum(array_map(static fn (array $entrance): int => count($entrance['floors']), $data['entrances'])),
    'previewCount' => array_sum(array_map(static fn (array $entrance): int => count(array_filter(
        $entrance['floors'],
        static fn (array $floor): bool => is_array($floor['preview'] ?? null)
            && count($floor['preview']['apartments'] ?? []) > 0
    )), $data['entrances'])),
    'markedWallsInPreviews' => array_sum(array_map(static fn (array $entrance): int => array_sum(array_map(
        static fn (array $floor): int => count($floor['preview']['markedWalls'] ?? []),
        $entrance['floors']
    )), $data['entrances'])),
    'directionsInPreviews' => array_sum(array_map(static fn (array $entrance): int => array_sum(array_map(
        static fn (array $floor): int => count($floor['preview']['directions'] ?? []),
        $entrance['floors']
    )), $data['entrances'])),
    'layoutGroups' => array_map(static fn (array $group): array => [
        'floorCount' => $group['floorCount'],
        'representativeFloorId' => $group['representativeFloorId'],
        'status' => $group['status'],
        'savedFloorCount' => $group['savedFloorCount'],
        'calculatedFloorCount' => $group['calculatedFloorCount'],
    ], $data['layoutGroups']),
    'databaseCounts' => [
        'entrance_configs' => App\Models\WindowOrientation\EntranceConfig::query()->count(),
        'floor_configs' => App\Models\WindowOrientation\FloorConfig::query()->count(),
        'marks' => App\Models\WindowOrientation\WallMark::query()->count(),
        'results' => App\Models\WindowOrientation\Result::query()->count(),
    ],
], JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT) . PHP_EOL;

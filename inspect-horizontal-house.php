<?php

require '/var/www/zelgavan/vendor/autoload.php';
$app = require '/var/www/zelgavan/bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

$house = App\Models\HousType::query()->findOrFail(98);
$builder = app(App\Services\WindowOrientation\FloorGeometryBuilder::class);
$floors = $house->floors()->orderBy('entrance_number')->orderBy('floor_number')->get()
    ->groupBy(fn ($floor) => (string) $floor->entrance_number)
    ->map->first();

$output = [];
foreach ($floors as $floor) {
    $geometry = $builder->build($house, $floor);
    $boxes = array_column($geometry['apartments'], 'bbox');
    $minX = min(array_column($boxes, 'minX'));
    $minY = min(array_column($boxes, 'minY'));
    $maxX = max(array_map(fn ($box) => $box['minX'] + $box['width'], $boxes));
    $maxY = max(array_map(fn ($box) => $box['minY'] + $box['height'], $boxes));
    $output[] = [
        'entrance' => $floor->entrance_number,
        'floor_id' => $floor->id,
        'floor_number' => $floor->floor_number,
        'viewBox' => $geometry['viewBox'],
        'occupiedBBox' => compact('minX', 'minY', 'maxX', 'maxY'),
        'apartments' => array_map(fn ($apartment) => [
            'id' => $apartment['apartmentId'],
            'label' => $apartment['label'],
            'bbox' => $apartment['bbox'],
        ], $geometry['apartments']),
    ];
}

echo json_encode($output, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT) . PHP_EOL;

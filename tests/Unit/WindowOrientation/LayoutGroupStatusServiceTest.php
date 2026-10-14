<?php

namespace Tests\Unit\WindowOrientation;

use App\Services\WindowOrientation\LayoutGroupStatusService;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

class LayoutGroupStatusServiceTest extends TestCase
{
    #[DataProvider('statuses')]
    public function test_it_summarizes_the_whole_layout_group(array $floors, array $expected): void
    {
        $this->assertSame($expected, (new LayoutGroupStatusService())->summarize($floors));
    }

    public static function statuses(): array
    {
        return [
            'all new' => [
                [['status' => 'new', 'stale' => false], ['status' => 'new', 'stale' => false]],
                ['status' => 'new', 'statusLabel' => 'Не размечено', 'savedFloorCount' => 0, 'calculatedFloorCount' => 0],
            ],
            'partially saved legacy group' => [
                [['status' => 'marked', 'stale' => false], ['status' => 'new', 'stale' => false]],
                ['status' => 'draft', 'statusLabel' => 'Черновик', 'savedFloorCount' => 1, 'calculatedFloorCount' => 0],
            ],
            'all saved but not calculated' => [
                [['status' => 'marked', 'stale' => false], ['status' => 'partial', 'stale' => false]],
                ['status' => 'draft', 'statusLabel' => 'Черновик', 'savedFloorCount' => 2, 'calculatedFloorCount' => 0],
            ],
            'all calculated' => [
                [['status' => 'calculated', 'stale' => false], ['status' => 'calculated', 'stale' => false]],
                ['status' => 'ready', 'statusLabel' => 'Готово', 'savedFloorCount' => 2, 'calculatedFloorCount' => 2],
            ],
            'stale wins' => [
                [['status' => 'calculated', 'stale' => false], ['status' => 'calculated', 'stale' => true]],
                ['status' => 'stale', 'statusLabel' => 'Устарело', 'savedFloorCount' => 2, 'calculatedFloorCount' => 2],
            ],
        ];
    }
}

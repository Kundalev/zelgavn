<?php

namespace Tests\Unit\WindowOrientation;

use App\Services\WindowOrientation\SharedWallClassifier;
use PHPUnit\Framework\TestCase;

class SharedWallClassifierTest extends TestCase
{
    public function test_matches_coincident_segments_independent_of_direction_and_within_tolerance(): void
    {
        $result = (new SharedWallClassifier())->classify([
            ['apartmentId' => 1, 'segments' => [$this->segment(0, 0, 10, 0, 'a')]],
            ['apartmentId' => 2, 'segments' => [$this->segment(10.004, 0.003, 0.004, 0.003, 'b')]],
        ], 0.01);

        $this->assertTrue($result[1][0]['shared']);
        $this->assertSame([2], $result[1][0]['shared_with']);
        $this->assertTrue($result[2][0]['shared']);
        $this->assertSame([1], $result[2][0]['shared_with']);
    }

    public function test_does_not_match_parallel_or_same_apartment_duplicates(): void
    {
        $result = (new SharedWallClassifier())->classify([
            ['apartmentId' => 1, 'segments' => [
                $this->segment(0, 0, 10, 0, 'a'),
                $this->segment(10, 0, 0, 0, 'duplicate'),
            ]],
            ['apartmentId' => 2, 'segments' => [$this->segment(0, 1, 10, 1, 'b')]],
        ], 0.01);

        $this->assertFalse($result[1][0]['shared']);
        $this->assertFalse($result[1][1]['shared']);
        $this->assertFalse($result[2][0]['shared']);
    }

    private function segment(float $x1, float $y1, float $x2, float $y2, string $key): array
    {
        return compact('x1', 'y1', 'x2', 'y2') + ['segment_key' => $key, 'length' => hypot($x2 - $x1, $y2 - $y1)];
    }
}

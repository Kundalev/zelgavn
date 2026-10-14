<?php

namespace Tests\Unit\WindowOrientation;

use App\Services\WindowOrientation\PublicApartmentViewPayloadBuilder;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

class PublicApartmentViewPayloadBuilderTest extends TestCase
{
    public function test_complete_public_view_is_returned_for_one_apartment(): void
    {
        if (!class_exists(PublicApartmentViewPayloadBuilder::class)) {
            $this->fail('Public apartment view payload builder is missing.');
        }

        $payload = (new PublicApartmentViewPayloadBuilder())->build($this->readyCandidate());

        $this->assertNotNull($payload);
        $this->assertSame(3673, $payload['apartment']['id']);
        $this->assertSame('Квартира №99', $payload['apartment']['title']);
        $this->assertCount(1, $payload['apartment']['polygons']);
        $this->assertCount(2, $payload['apartment']['directions']);
        $this->assertSame('/assets/map/{z}/{x}x{y}.jpg', $payload['map']['tileUrl']);
        $this->assertSame(8, $payload['house']['topFloorNumber']);
        $this->assertSame(7, $payload['house']['floorNumber']);
        $this->assertSame(683, $payload['house']['layers'][0]['sourceFloorId']);
        $this->assertSame(689, $payload['house']['layers'][0]['levelFloorId']);
        $this->assertSame(7, $payload['house']['layers'][0]['levelFloorNumber']);
        $this->assertTrue($payload['house']['layers'][0]['activeAtLevel']);
        $this->assertSame(7, $payload['house']['layers'][0]['topFloorNumber']);
        $this->assertCount(1, $payload['house']['layers'][0]['levelPolygons']);
    }


    public function test_inactive_entrance_keeps_reference_geometry_without_level_blockers(): void
    {
        $candidate = $this->readyCandidate();
        $candidate['house']['layers'][] = [
            'entranceKey' => 'number:2',
            'sourceFloorId' => 677,
            'levelFloorId' => null,
            'levelFloorNumber' => null,
            'activeAtLevel' => false,
            'topFloorNumber' => 6,
            'x' => 203.35,
            'y' => 811.29,
            'rotation' => 0.0,
            'scale' => 1.0,
            'flipX' => false,
            'flipY' => false,
            'viewBox' => ['minX' => 0.0, 'minY' => 0.0, 'width' => 100.0, 'height' => 100.0],
            'polygons' => [[['x' => 0.0, 'y' => 0.0], ['x' => 100.0, 'y' => 0.0], ['x' => 100.0, 'y' => 100.0]]],
            'levelPolygons' => [],
        ];

        $payload = (new PublicApartmentViewPayloadBuilder())->build($candidate);

        $this->assertNotNull($payload);
        $this->assertFalse($payload['house']['layers'][1]['activeAtLevel']);
        $this->assertNotEmpty($payload['house']['layers'][1]['polygons']);
        $this->assertSame([], $payload['house']['layers'][1]['levelPolygons']);
    }

    #[DataProvider('incompleteCandidateProvider')]
    public function test_incomplete_or_disabled_public_view_is_hidden(callable $mutate): void
    {
        if (!class_exists(PublicApartmentViewPayloadBuilder::class)) {
            $this->fail('Public apartment view payload builder is missing.');
        }

        $candidate = $this->readyCandidate();
        $mutate($candidate);

        $this->assertNull((new PublicApartmentViewPayloadBuilder())->build($candidate));
    }

    public static function incompleteCandidateProvider(): array
    {
        return [
            'house switch is off' => [static function (array &$candidate): void {
                $candidate['enabled'] = false;
            }],
            'map placement has fewer than four corners' => [static function (array &$candidate): void {
                array_pop($candidate['placement']['corners']);
            }],
            'house has no point on the map' => [static function (array &$candidate): void {
                $candidate['map']['configured'] = false;
            }],
            'house composition is empty' => [static function (array &$candidate): void {
                $candidate['house']['layers'] = [];
            }],
            'house has no global height grid' => [static function (array &$candidate): void {
                unset($candidate['house']['topFloorNumber']);
            }],
            'house has no selected physical floor' => [static function (array &$candidate): void {
                unset($candidate['house']['floorNumber']);
            }],
            'layer has no reference floor' => [static function (array &$candidate): void {
                unset($candidate['house']['layers'][0]['sourceFloorId']);
            }],
            'layer has no activity flag' => [static function (array &$candidate): void {
                unset($candidate['house']['layers'][0]['activeAtLevel']);
            }],
            'active layer is not tied to the selected floor' => [static function (array &$candidate): void {
                unset($candidate['house']['layers'][0]['levelFloorId'], $candidate['house']['layers'][0]['levelFloorNumber']);
            }],
            'layer has no entrance height' => [static function (array &$candidate): void {
                unset($candidate['house']['layers'][0]['topFloorNumber']);
            }],
            'active layer has no physical-floor polygons' => [static function (array &$candidate): void {
                $candidate['house']['layers'][0]['levelPolygons'] = [];
            }],
            'selected apartment has no polygon' => [static function (array &$candidate): void {
                $candidate['apartment']['polygons'] = [];
            }],
            'selected apartment has no calculated view' => [static function (array &$candidate): void {
                $candidate['apartment']['directions'] = [];
            }],
        ];
    }

    private function readyCandidate(): array
    {
        return [
            'enabled' => true,
            'map' => [
                'configured' => true,
                'tileUrl' => '/assets/map/{z}/{x}x{y}.jpg',
                'imageWidth' => 12000,
                'imageHeight' => 4444,
                'minZoom' => 3,
                'maxZoom' => 7,
            ],
            'placement' => [
                'lat' => 83.8,
                'lng' => -123.8,
                'zoom' => 8,
                'corners' => [
                    ['x' => -203.0, 'y' => 111.0],
                    ['x' => -129.0, 'y' => -131.0],
                    ['x' => 316.0, 'y' => -133.0],
                    ['x' => 316.0, 'y' => 135.0],
                ],
                'heightTop' => ['x' => -11.0, 'y' => 89.5],
                'heightBottom' => ['x' => -9.09, 'y' => 261.46],
            ],
            'house' => [
                'floorNumber' => 7,
                'topFloorNumber' => 8,
                'layers' => [[
                    'entranceKey' => 'number:3',
                    'sourceFloorId' => 683,
                    'levelFloorId' => 689,
                    'levelFloorNumber' => 7,
                    'activeAtLevel' => true,
                    'topFloorNumber' => 7,
                    'x' => 3.35,
                    'y' => 811.29,
                    'rotation' => 0.0,
                    'scale' => 1.0,
                    'flipX' => false,
                    'flipY' => false,
                    'viewBox' => ['minX' => 0.0, 'minY' => 0.0, 'width' => 100.0, 'height' => 100.0],
                    'polygons' => [[['x' => 0.0, 'y' => 0.0], ['x' => 100.0, 'y' => 0.0], ['x' => 100.0, 'y' => 100.0]]],
                    'levelPolygons' => [[['x' => 0.0, 'y' => 0.0], ['x' => 100.0, 'y' => 0.0], ['x' => 100.0, 'y' => 100.0]]],
                ]],
            ],
            'apartment' => [
                'id' => 3673,
                'title' => 'Квартира №99',
                'entranceKey' => 'number:3',
                'floorNumber' => 7,
                'topFloorNumber' => 7,
                'polygons' => [[['x' => 20.0, 'y' => 20.0], ['x' => 40.0, 'y' => 20.0], ['x' => 40.0, 'y' => 40.0]]],
                'directions' => [
                    ['direction' => 'W', 'midpoint' => ['x' => 20.0, 'y' => 20.0], 'normal' => ['x' => 0.0, 'y' => -1.0]],
                    ['direction' => 'W', 'midpoint' => ['x' => 40.0, 'y' => 20.0], 'normal' => ['x' => 0.0, 'y' => -1.0]],
                ],
            ],
        ];
    }
}

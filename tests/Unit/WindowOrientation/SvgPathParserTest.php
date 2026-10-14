<?php

namespace Tests\Unit\WindowOrientation;

use App\Services\WindowOrientation\SvgParseException;
use App\Services\WindowOrientation\SvgPathParser;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

class SvgPathParserTest extends TestCase
{
    private SvgPathParser $parser;

    protected function setUp(): void
    {
        parent::setUp();
        $this->parser = new SvgPathParser();
    }

    public function test_parses_absolute_and_relative_line_commands_and_implicit_pairs(): void
    {
        $result = $this->parser->parse(
            '<svg><path d="M 10 10 30 10 H 40 V 30 L 10 30 Z" />'
            . '<path d="m 50 50 20 0 h 10 v 20 l -30 0 z" /></svg>',
            0.01
        );

        $this->assertCount(2, $result['polygons']);
        $this->assertSame(
            [[10.0, 10.0], [30.0, 10.0], [40.0, 10.0], [40.0, 30.0], [10.0, 30.0]],
            $this->pointPairs($result['polygons'][0]['points'])
        );
        $this->assertSame(
            [[50.0, 50.0], [70.0, 50.0], [80.0, 50.0], [80.0, 70.0], [50.0, 70.0]],
            $this->pointPairs($result['polygons'][1]['points'])
        );
        $this->assertCount(5, $result['polygons'][0]['segments']);
        $this->assertTrue($result['polygons'][0]['closed']);
    }

    public function test_flattens_absolute_and_relative_cubics_deterministically(): void
    {
        $svg = '<path d="M0 0 C 0 100 100 100 100 0 c 0 -100 100 -100 100 0 L 0 0 Z" />';

        $first = $this->parser->parse($svg, 0.5);
        $second = $this->parser->parse($svg, 0.5);

        $this->assertSame($first, $second);
        $this->assertCount(1, $first['polygons']);
        $this->assertGreaterThan(8, count($first['polygons'][0]['points']));
        $this->assertSame([0.0, 0.0], $this->pointPairs($first['polygons'][0]['points'])[0]);
        $this->assertContains([100.0, 0.0], $this->pointPairs($first['polygons'][0]['points']));
        $this->assertContains([200.0, 0.0], $this->pointPairs($first['polygons'][0]['points']));
    }

    public function test_removes_micro_segments_and_normalizes_negative_zero(): void
    {
        $result = $this->parser->parse(
            '<path d="M -0 -0 L .00001 0 L 10 0 L 10 10 L 0 10 Z" />',
            0.001
        );

        $points = $this->pointPairs($result['polygons'][0]['points']);
        $this->assertSame([0.0, 0.0], $points[0]);
        $this->assertCount(4, $points);
        $this->assertCount(4, $result['polygons'][0]['segments']);
    }

    #[DataProvider('unsupportedCommands')]
    public function test_rejects_unobserved_commands_explicitly(string $command): void
    {
        $this->expectException(SvgParseException::class);
        $this->expectExceptionMessage('Неподдерживаемая SVG-команда');

        $this->parser->parse("<path d=\"M0 0 {$command} 10 10 20 20 Z\" />", 0.01);
    }

    public static function unsupportedCommands(): array
    {
        return [['Q'], ['S'], ['T'], ['A']];
    }

    #[DataProvider('invalidPaths')]
    public function test_rejects_broken_or_non_finite_paths(string $path): void
    {
        $this->expectException(SvgParseException::class);
        $this->parser->parse($path, 0.01);
    }

    public static function invalidPaths(): array
    {
        return [
            ['<path d="L 1 2 Z" />'],
            ['<path d="M 0 0 L 10 Z" />'],
            ['<path d="M 0 0 L 1e309 10 Z" />'],
            ['<path d="M 0 0 L 10 0" />'],
            ['<path d="M 0 0 X 10 10 Z" />'],
        ];
    }

    public function test_segment_keys_are_direction_independent(): void
    {
        $a = $this->parser->parse('<path d="M0 0 L10 0 L10 10 L0 10 Z" />', 0.01);
        $b = $this->parser->parse('<path d="M10 0 L0 0 L0 -10 L10 -10 Z" />', 0.01);

        $this->assertSame(
            $a['polygons'][0]['segments'][0]['segment_key'],
            $b['polygons'][0]['segments'][0]['segment_key']
        );
    }

    private function pointPairs(array $points): array
    {
        return array_map(
            static fn (array $point): array => [$point['x'], $point['y']],
            $points
        );
    }
}

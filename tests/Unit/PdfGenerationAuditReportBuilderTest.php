<?php

namespace Tests\Unit;

use App\Services\PdfGenerationAuditReportBuilder;
use PHPUnit\Framework\TestCase;

class PdfGenerationAuditReportBuilderTest extends TestCase
{
    public function test_it_separates_generated_existing_and_failed_apartments(): void
    {
        $builder = new PdfGenerationAuditReportBuilder();
        $apartments = [
            $this->apartment(10, 1),
            $this->apartment(11, 2),
            $this->apartment(12, 5),
        ];
        $output = <<<'OUTPUT'
Processing: (ID: 10) 1 of 3
  ✓ Generated
Processing: (ID: 11) 2 of 3
  ✓ Already exists
Processing: (ID: 12) 3 of 3
  ✗ Error: Connection refused
    /var/www/zelgavan/app/Services/ApartmentPdfService.php:174
OUTPUT;

        $report = $builder->build($apartments, $output, 1, '2026-09-10T21:00:00+03:00', '2026-09-10T21:20:00+03:00');

        $this->assertSame(1, $report['summary']['generated']);
        $this->assertSame(2, $report['summary']['not_generated']);
        $this->assertSame('generated', $report['items'][0]['result']);
        $this->assertSame('not_generated', $report['items'][1]['result']);
        $this->assertSame('Файл на текущую дату уже существовал', $report['items'][1]['reason']);
        $this->assertSame('Connection refused', $report['items'][2]['reason']);
    }

    public function test_it_records_exact_reason_for_every_apartment_excluded_before_generation(): void
    {
        $builder = new PdfGenerationAuditReportBuilder();
        $apartments = [
            $this->apartment(20, 3),
            $this->apartment(21, null),
            $this->apartment(22, 1, true),
            $this->apartment(23, 1, false, true),
            $this->apartment(24, 1, false, false, false),
        ];

        $report = $builder->build($apartments, '', 0, '2026-09-10T21:00:00+03:00', '2026-09-10T21:00:01+03:00');

        $this->assertSame(0, $report['summary']['generated']);
        $this->assertSame(5, $report['summary']['not_generated']);
        $this->assertSame('Статус 3 исключён из ночной генерации', $report['items'][0]['reason']);
        $this->assertSame('Статус не задан', $report['items'][1]['reason']);
        $this->assertSame('Квартира отключена', $report['items'][2]['reason']);
        $this->assertSame('Дом отключён', $report['items'][3]['reason']);
        $this->assertSame('Дом не найден', $report['items'][4]['reason']);
    }

    private function apartment(
        int $id,
        ?int $status,
        bool $isDisabled = false,
        bool $houseIsDisabled = false,
        bool $hasHouse = true
    ): array {
        return [
            'id' => $id,
            'title' => 'Квартира №' . $id,
            'house_title' => $hasHouse ? 'Дом 1' : null,
            'status' => $status,
            'status_name' => null,
            'is_disabled' => $isDisabled,
            'house_is_disabled' => $hasHouse ? $houseIsDisabled : null,
            'has_house' => $hasHouse,
        ];
    }
}

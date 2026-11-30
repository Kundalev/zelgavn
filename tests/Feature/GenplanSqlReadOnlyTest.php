<?php
namespace Tests\Feature;

use App\Http\Controllers\Index\MapController;
use App\Services\PageComponents;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class GenplanSqlReadOnlyTest extends TestCase
{
    protected function setUp(): void
    {
        if (getenv('GENPLAN_READONLY_LIVE_TEST') !== '1') {
            $this->markTestSkipped('Opt-in read-only audit against current server data.');
        }
        parent::setUp();
    }

    public function test_genplan_keeps_its_payload_with_a_bounded_number_of_queries(): void
    {
        if (getenv('GENPLAN_READONLY_LIVE_TEST') !== '1') {
            $this->markTestSkipped('Opt-in read-only audit against current server data.');
        }
        $db = DB::connection();
        $db->statement('SET SESSION TRANSACTION READ ONLY');
        $db->beginTransaction();
        $db->enableQueryLog();
        try {
            $view = app(MapController::class)->index(app(PageComponents::class));
            $queryCount = count($db->getQueryLog());
            $data = $view->getData();
            $payload = [
                'quarters' => json_decode($data['quartersDataJson'], true),
                'points' => json_decode($data['mapPointsDataJson'], true),
            ];
            $baseline = getenv('GENPLAN_BASELINE_PAYLOAD');
            $this->assertNotEmpty($baseline, 'A fresh pre-change payload is required.');
            $this->assertSame(json_decode(file_get_contents($baseline), true), $payload,
                'Coordinates, marker/card HTML, prices, counts and links must not change.');
            $this->assertLessThan(150, $queryCount,
                'Genplan SQL must be batched, not repeated for each house and floor.');
        } finally {
            $db->disableQueryLog();
            $db->rollBack();
        }
            $db->disconnect();
    }
}

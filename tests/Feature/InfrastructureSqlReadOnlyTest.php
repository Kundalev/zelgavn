<?php
namespace Tests\Feature;
use App\Http\Controllers\Index\InfrastructureController;
use App\Services\PageComponents;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;
class InfrastructureSqlReadOnlyTest extends TestCase
{
 protected function setUp():void {
  if(getenv('INFRASTRUCTURE_READONLY_TEST')!=='1')$this->markTestSkipped('Opt-in read-only server audit.');
  parent::setUp();
 }
 public function test_infrastructure_keeps_all_payloads_with_batched_sql():void {
  $db=DB::connection();$db->statement('SET SESSION TRANSACTION READ ONLY');$db->beginTransaction();$db->enableQueryLog();
  try {
   $view=app(InfrastructureController::class)->index(app(PageComponents::class));
   $count=count($db->getQueryLog());$data=$view->getData();$payload=[];
   foreach(['categoriesJson','mapPointsDataJson','filtersJson']as$key)$payload[$key]=json_decode($data[$key],true);
   $path=getenv('INFRASTRUCTURE_BASELINE_PAYLOAD');
   $this->assertNotEmpty($path);
   $this->assertSame(json_decode(file_get_contents($path),true),$payload,'Category order, icons, groups, counts, markers, cards, prices, statuses and filters must remain identical.');
   $this->assertLessThan(150,$count,'Infrastructure SQL must be batched.');
  }finally{$db->disableQueryLog();$db->rollBack();$db->disconnect();}
 }
}

<?php
namespace Tests\Feature;

use App\Services\ApartmentPdfService;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Mockery;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class PdfNoIndexTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();
        Carbon::setTestNow(Carbon::parse('2026-11-27 12:00:00', 'Europe/Minsk'));
    }

    protected function tearDown(): void
    {
        Carbon::setTestNow();
        parent::tearDown();
    }

    public static function pdfUrls(): array
    {
        $cases = [];
        foreach (['generate_pdf' => 'generate', 'test_pdf' => 'test'] as $path => $method) {
            foreach ([
                [],
                ['apartment_id' => '3564'],
                ['apartment_id' => '3564', 'utm_source' => 'header-check', 'x' => '1'],
                ['apartment_id' => '3565', 'mode' => 'print'],
                ['unknown' => ['a' => 'b']],
            ] as $i => $query) {
                $cases[$path.'-'.$i] = [$path, $method, $query];
            }
        }
        return $cases;
    }

    #[DataProvider('pdfUrls')]
    public function test_pdf_routes_add_noindex_for_any_query_without_changing_response(string $path, string $method, array $query): void
    {
        $body = "%PDF-1.4\nheader-fixture\n%%EOF";
        $service = Mockery::mock(ApartmentPdfService::class);
        $service->shouldReceive($method)->once()
            ->with(Mockery::on(fn ($request) => $request instanceof Request && $request->query() === $query))
            ->andReturn(response($body, 200, [
                'Content-Type' => 'application/pdf',
                'Content-Disposition' => 'inline; filename="header-fixture.pdf"',
                'X-Pdf-Fixture' => 'unchanged',
            ]));
        $this->app->instance(ApartmentPdfService::class, $service);
        $url = '/'.$path.($query ? '?'.http_build_query($query) : '');
        $response = $this->get($url);
        $response->assertOk()
            ->assertHeader('X-Robots-Tag', 'noindex')
            ->assertHeader('Content-Type', 'application/pdf')
            ->assertHeader('Content-Disposition', 'inline; filename="header-fixture.pdf"')
            ->assertHeader('X-Pdf-Fixture', 'unchanged')
            ->assertContent($body);
    }

    public function test_test_pdf_html_preview_is_also_noindex(): void
    {
        $service = Mockery::mock(ApartmentPdfService::class);
        $service->shouldReceive('test')->once()->andReturn(response('<html><body>preview</body></html>', 200));
        $this->app->instance(ApartmentPdfService::class, $service);
        $this->get('/test_pdf?apartment_id=3564&preview=1')
            ->assertOk()->assertHeader('X-Robots-Tag', 'noindex');
    }

    public function test_pdf_noindex_middleware_is_not_attached_to_other_routes(): void
    {
        $targets = [];
        foreach ($this->app['router']->getRoutes() as $route) {
            if (in_array(\App\Http\Middleware\NoIndexPdf::class, $route->gatherMiddleware(), true)) {
                $targets[] = $route->uri();
            }
        }
        sort($targets);
        $this->assertSame(['generate_pdf', 'test_pdf'], $targets);
    }
}

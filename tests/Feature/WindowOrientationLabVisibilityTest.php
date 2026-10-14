<?php

namespace Tests\Feature;

use App\Http\Middleware\EnsureWindowOrientationLabEnabled;
use Illuminate\Config\Repository;
use Illuminate\Container\Container;
use Illuminate\Http\Request;
use PHPUnit\Framework\TestCase;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;

class WindowOrientationLabVisibilityTest extends TestCase
{
    private string $projectRoot;

    protected function setUp(): void
    {
        parent::setUp();
        $this->projectRoot = dirname(__DIR__, 2);
    }

    protected function tearDown(): void
    {
        Container::setInstance(null);
        parent::tearDown();
    }

    public function test_feature_flag_defaults_to_false(): void
    {
        $path = $this->projectRoot . '/config/window_orientation_lab.php';

        $this->assertFileExists($path);
        $config = require $path;

        $this->assertFalse($config['enabled']);
    }

    public function test_house_tab_partial_guards_flag_and_saved_model(): void
    {
        $path = $this->projectRoot . '/resources/views/admin/hous-types/partials/window_orientation_lab.blade.php';

        $this->assertFileExists($path);
        $source = file_get_contents($path);

        $this->assertStringContainsString("config('window_orientation_lab.enabled')", $source);
        $this->assertStringContainsString('$model->exists', $source);
        $this->assertStringContainsString('data-window-orientation-lab', $source);
        $this->assertStringContainsString('data-house-id="{{ $model->id }}"', $source);
    }

    public function test_lab_middleware_returns_not_found_when_disabled(): void
    {
        $this->installConfig(false);

        $this->expectException(NotFoundHttpException::class);

        (new EnsureWindowOrientationLabEnabled())->handle(
            Request::create('/admin/window-orientation-lab'),
            fn () => new Response('ok')
        );
    }

    public function test_house_form_and_admin_root_integrate_the_module_conditionally(): void
    {
        $form = file_get_contents($this->projectRoot . '/resources/views/admin/hous-types/form.blade.php');
        $root = file_get_contents($this->projectRoot . '/resources/views/admin/root.blade.php');

        $this->assertStringContainsString("\$houseTabs[] = 'Ориентация окон — TEST'", $form);
        $this->assertStringContainsString("@include('admin.hous-types.partials.window_orientation_lab'", $form);
        $this->assertStringContainsString("config('window_orientation_lab.enabled')", $root);
        $this->assertStringContainsString('window-orientation-lab-house-svg.css', $root);
        $this->assertStringContainsString('window-orientation-lab-house-svg.js', $root);
    }

    public function test_house_tabs_use_blade_directives_supported_by_this_project(): void
    {
        $form = file_get_contents($this->projectRoot . '/resources/views/admin/hous-types/form.blade.php');

        $this->assertStringContainsString('@php($houseTabs =', $form);
        $this->assertDoesNotMatchRegularExpression('/@php\s*\R\s*\$houseTabs/', $form);
    }

    public function test_lab_middleware_allows_request_when_enabled(): void
    {
        $this->installConfig(true);

        $response = (new EnsureWindowOrientationLabEnabled())->handle(
            Request::create('/admin/window-orientation-lab'),
            fn () => new Response('ok')
        );

        $this->assertSame(200, $response->getStatusCode());
        $this->assertSame('ok', $response->getContent());
    }

    private function installConfig(bool $enabled): void
    {
        $container = new Container();
        $container->instance('config', new Repository([
            'window_orientation_lab' => ['enabled' => $enabled],
        ]));
        Container::setInstance($container);
    }
}

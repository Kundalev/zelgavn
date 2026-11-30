<?php
namespace Tests\Feature;

use App\Models\Credit;
use Illuminate\Support\Facades\Blade;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class EmbeddedCreditDelayTest extends TestCase
{
    public static function bankDelays(): array
    {
        $cases = [];
        foreach ([
            'apartment' => 'index2024.apartments.show',
            'selection' => 'index2024.promo.full_apartment',
            'standalone' => 'index2024.credit-calculator.index',
        ] as $name => $view) {
            foreach ([12, 18, 24, 0, null] as $delay) {
                $cases[$name.'-'.($delay === null ? 'unset' : $delay)] = [$view, $delay, (string) ($delay ?? 0)];
            }
        }
        return $cases;
    }

    #[DataProvider('bankDelays')]
    public function test_bank_radio_passes_grace_months_and_preserves_other_terms(string $view, ?int $delay, string $expected): void
    {
        $path = app('view')->getFinder()->find($view);
        preg_match_all("~<input\\b(?:\"[^\"]*\"|'[^']*'|[^'\">])*>~s", file_get_contents($path), $matches);
        $radios = array_values(array_filter($matches[0], fn ($html) => str_contains($html, 'data-p1_percent')));
        $this->assertCount(1, $radios, 'Expected the actual bank radio element.');
        $credit = new Credit([
            'id' => 19, 'p1_percent' => 1, 'p1_duration' => 24, 'p2_percent' => 15.4,
            'duration' => 240, 'deposit' => 10, 'is_annuity' => 1, 'is_differentiated' => 0,
            'delay' => $delay,
        ]);
        $html = Blade::render($radios[0], ['credit' => $credit, 'apartment' => (object) ['id' => 2422]]);
        $dom = new \DOMDocument();
        @$dom->loadHTML('<?xml encoding="UTF-8">'.$html);
        $radio = (new \DOMXPath($dom))->query('//input[@name="radio"]')->item(0);
        $this->assertNotNull($radio);
        $this->assertTrue($radio->hasAttribute('data-delay'), 'Delay is displayed in the card but missing from calculation data.');
        $this->assertSame($expected, $radio->getAttribute('data-delay'));
        $this->assertSame('1', $radio->getAttribute('data-p1_percent'));
        $this->assertSame('24', $radio->getAttribute('data-p1_duration'));
        $this->assertSame('15.4', $radio->getAttribute('data-p2_percent'));
        $this->assertSame('20', $radio->getAttribute('data-duration'));
        $this->assertSame('annuit', $radio->getAttribute('data-payment_type'));
        $this->assertSame('10', $radio->getAttribute('data-deposit'));
        $this->assertFalse($radio->hasAttribute('checked'));
    }
}

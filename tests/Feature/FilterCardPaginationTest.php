<?php

namespace Tests\Feature;

use Illuminate\Pagination\LengthAwarePaginator;
use Tests\TestCase;

class FilterCardPaginationTest extends TestCase
{
    public function test_filter_card_accepts_a_plain_apartment_collection(): void
    {
        $html = view('index2024.partials.filter_card', [
            'apartments' => collect(),
        ])->render();

        $this->assertStringContainsString('data-next-page=""', $html);
    }

    public function test_filter_card_keeps_the_next_page_url_for_a_paginator(): void
    {
        $apartments = new LengthAwarePaginator([], 2, 1, 1, [
            'path' => '/apartment-types/test',
        ]);

        $html = view('index2024.partials.filter_card', compact('apartments'))->render();

        $this->assertStringContainsString(
            'data-next-page="/apartment-types/test?page=2"',
            $html
        );
    }
}

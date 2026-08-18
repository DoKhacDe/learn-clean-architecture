<?php

declare(strict_types=1);

namespace Tests\Feature\Product;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

final class CreateProductTest extends TestCase
{
    use RefreshDatabase;

    public function test_it_creates_a_product_through_the_api(): void
    {
        $response = $this->postJson('/api/products', [
            'name' => 'Clean Architecture Book',
            'price_amount' => 250000,
            'currency' => 'VND',
        ]);

        $response
            ->assertCreated()
            ->assertJsonPath('data.name', 'Clean Architecture Book')
            ->assertJsonPath('data.price_amount', 250000)
            ->assertJsonPath('data.currency', 'VND');

        $this->assertDatabaseHas('products', [
            'name' => 'Clean Architecture Book',
            'price_amount' => 250000,
            'currency' => 'VND',
        ]);
    }

    public function test_it_returns_a_business_error_for_a_duplicate_name(): void
    {
        $payload = [
            'name' => 'Clean Architecture Book',
            'price_amount' => 250000,
            'currency' => 'VND',
        ];

        $this->postJson('/api/products', $payload)->assertCreated();

        $this->postJson('/api/products', $payload)
            ->assertUnprocessable()
            ->assertJsonPath('message', 'A product named "Clean Architecture Book" already exists.');
    }
}

<?php

namespace Tests\Feature;

use App\Models\Currency;
use App\Models\Product;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;

class ProductApiTest extends TestCase
{
    use RefreshDatabase;

    protected Currency $currency;
    protected Currency $secondCurrency;

    protected function setUp(): void
    {
        parent::setUp();
        //run seeders
         // Seed currencies
        $this->currency = Currency::create([
            'name' => 'USD',
            'symbol' => '$',
            'exchange_rate' => 1
        ]);

        $this->secondCurrency = Currency::create([
            'name' => 'EUR',
            'symbol' => '€',
            'exchange_rate' => 0.9
        ]);
    }

    /** @test */
    public function it_can_create_a_product()
    {
        $response = $this->postJson('/api/products', [
            'name' => 'Test Product',
            'description' => 'Test description',
            'price' => 100,
            'currency_id' => $this->currency->id,
            'tax_cost' => 10,
            'manufacturing_cost' => 50,
        ]);

        $response->assertStatus(201)
            ->assertJsonFragment([
                'name' => 'Test Product',
                'price' => 100
            ]);

        $this->assertDatabaseHas('products', [
            'name' => 'Test Product'
        ]);
    }

    /** @test */
    public function it_can_list_products()
    {
        Product::factory()->count(3)->create([
            'currency_id' => $this->currency->id
        ]);

        $response = $this->getJson('/api/products');

        $response->assertOk()
            ->assertJsonStructure([
                'data'
            ]);
    }

    /** @test */
    public function it_can_get_a_single_product()
    {
        $product = Product::factory()->create([
            'currency_id' => $this->currency->id
        ]);

        $response = $this->getJson("/api/products/{$product->id}");

        $response->assertOk()
            ->assertJsonFragment([
                'id' => $product->id,
                'name' => $product->name
            ]);
    }

    /** @test */
    public function it_can_update_a_product()
    {
        $product = Product::factory()->create([
            'currency_id' => $this->currency->id
        ]);

        $response = $this->putJson("/api/products/{$product->id}", [
            'name' => 'Updated Product',
            'description' => 'Updated description',
            'price' => 150,
            'currency_id' => $this->currency->id,
            'tax_cost' => 15,
            'manufacturing_cost' => 60,
        ]);

        $response->assertOk()
            ->assertJsonFragment([
                'name' => 'Updated Product',
                'price' => 150
            ]);

        $this->assertDatabaseHas('products', [
            'name' => 'Updated Product'
        ]);
    }

    /** @test */
    public function it_can_create_a_price_for_a_product()
    {
        $product = Product::factory()->create([
            'currency_id' => $this->currency->id
        ]);

        $response = $this->postJson("/api/products/{$product->id}/prices", [
            'currency_id' => $this->secondCurrency->id,
            'price' => 130,
        ]);

        $response->assertStatus(201)
            ->assertJsonFragment([
                'price' => 130
            ]);

        $this->assertDatabaseHas('product_prices', [
            'product_id' => $product->id,
            'currency_id' => $this->secondCurrency->id
        ]);
    }

    /** @test */
    public function it_can_list_product_prices()
    {
        $product = Product::factory()->create([
            'currency_id' => $this->currency->id
        ]);

        $product->prices()->create([
            'currency_id' => $this->secondCurrency->id,
            'price' => 200
        ]);

        $response = $this->getJson("/api/products/{$product->id}/prices");

        $response->assertOk()
            ->assertJsonStructure([
                'data' => [
                    '*' => [
                        'currency',
                        'price'
                    ]
                ]
            ]);
    }

    /** @test */
    public function it_can_delete_a_product()
    {
        $product = Product::factory()->create([
            'currency_id' => $this->currency->id
        ]);

        $response = $this->deleteJson("/api/products/{$product->id}");

        $response->assertOk()
            ->assertJsonFragment([
                'message' => 'Product deleted successfully'
            ]);

        $this->assertDatabaseMissing('products', [
            'id' => $product->id
        ]);
    }
}

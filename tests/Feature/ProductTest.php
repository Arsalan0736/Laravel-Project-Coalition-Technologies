<?php

namespace Tests\Feature;

use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class ProductTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();
        Storage::fake('local');
    }

    public function test_can_retrieve_empty_products()
    {
        $response = $this->getJson('/api/products');

        $response->assertStatus(200);
        $response->assertExactJson([]);
    }

    public function test_can_store_product_with_validation()
    {
        $response = $this->postJson('/api/products', [
            'product_name' => '',
            'quantity_in_stock' => -5,
            'price_per_item' => 'invalid_price'
        ]);

        $response->assertStatus(422);
        $response->assertJsonValidationErrors(['product_name', 'quantity_in_stock', 'price_per_item']);

        $response = $this->postJson('/api/products', [
            'product_name' => 'Logitech G Pro',
            'quantity_in_stock' => 10,
            'price_per_item' => 99.99
        ]);

        $response->assertStatus(201);
        $response->assertJson([
            'success' => true,
            'message' => 'Product added successfully!'
        ]);
        
        $response->assertJsonStructure([
            'success',
            'message',
            'product' => [
                'id',
                'product_name',
                'quantity_in_stock',
                'price_per_item',
                'datetime_submitted'
            ]
        ]);

        Storage::disk('local')->assertExists('products.json');
        $this->assertCount(1, json_decode(Storage::disk('local')->get('products.json'), true));
    }

    public function test_can_update_existing_product()
    {
        $storeResponse = $this->postJson('/api/products', [
            'product_name' => 'Logitech G Pro',
            'quantity_in_stock' => 10,
            'price_per_item' => 99.99
        ]);

        $id = $storeResponse->json('product.id');

        $updateResponse = $this->putJson("/api/products/{$id}", [
            'product_name' => 'Logitech G Pro X Superlight',
            'quantity_in_stock' => 12,
            'price_per_item' => 149.99
        ]);

        $updateResponse->assertStatus(200);
        $updateResponse->assertJson([
            'success' => true,
            'message' => 'Product updated successfully!'
        ]);

        $allResponse = $this->getJson('/api/products');
        $allResponse->assertStatus(200);
        $allResponse->assertJsonFragment([
            'id' => $id,
            'product_name' => 'Logitech G Pro X Superlight',
            'quantity_in_stock' => 12,
            'price_per_item' => 149.99
        ]);
    }
}



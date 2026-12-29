<?php

namespace Tests\Feature;

use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class VashiStreetCatalogTest extends TestCase
{
    use RefreshDatabase;

    public function test_catalog_preview_and_repeat_import_preserve_stock_and_galleries(): void
    {
        config(['shop.currency' => 'INR']);
        $this->artisan('catalog:vashi-street')->assertSuccessful();
        $this->assertDatabaseCount('categories', 0);
        $vendor = User::factory()->create(['email' => 'vendor@vashistreet.test', 'role' => 'vendor', 'is_active' => true]);
        $vendor->vendorProfile()->create(['business_name' => 'Vashi Street', 'status' => 'approved']);
        $this->artisan('catalog:vashi-street --apply')->assertSuccessful();
        $this->assertDatabaseHas('products', ['sku' => 'VASHI-p101', 'stock' => 22, 'price' => 1890]);
        Product::where('sku', 'VASHI-p101')->update(['stock' => 3]);
        $this->artisan('catalog:vashi-street --apply')->assertSuccessful();
        $this->assertDatabaseHas('products', ['sku' => 'VASHI-p101', 'stock' => 3]);
        $this->assertDatabaseCount('products', 11);
        $this->assertDatabaseMissing('products', ['sku' => 'VASHI-p107']);
        $this->getJson('/api/v1/products?per_page=50')->assertOk()->assertJsonCount(10, 'data')->assertJsonMissing(['name' => 'Petal tint cheek colour']);
        $this->assertDatabaseHas('products', ['sku' => 'VASHI-p112', 'status' => 'pending', 'price' => 850, 'stock' => 9]);
        $this->assertDatabaseCount('product_images', 11);
        $this->getJson('/api/v1/categories')->assertOk()->assertJsonCount(8, 'data');
        $this->assertDatabaseCount('categories', 32);
        $this->getJson('/api/v1/products?category=tops')->assertOk()->assertJsonCount(1, 'data');
        $this->getJson('/api/v1/products?category=beauty')->assertOk()->assertJsonCount(1, 'data');
        $this->getJson('/api/v1/products?category=clothing')->assertOk()->assertJsonCount(3, 'data');
        $this->getJson('/api/v1/products?category=footwear')->assertOk()->assertJsonCount(0, 'data');
    }
}

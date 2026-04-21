<?php

use App\Models\Category;
use App\Models\Product;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

it('returns paginated products with required fields', function (): void {
    $category = Category::factory()->create();

    Product::factory()->count(25)->create([
        'category_id' => $category->id,
        'name' => 'Тестовый товар',
    ]);

    $response = $this->getJson('/api/products');

    $response->assertOk();
    $response->assertJsonStructure([
        'current_page',
        'per_page',
        'total',
        'data' => [
            [
                'id',
                'name',
                'price',
                'category_id',
                'in_stock',
                'rating',
                'created_at',
                'updated_at',
            ],
        ],
    ]);
    $response->assertJsonPath('per_page', 20);
    $response->assertJsonCount(20, 'data');
    $response->assertJsonPath('total', 25);
});

it('filters products by q parameter', function (): void {
    $category = Category::factory()->create();

    Product::factory()->create([
        'category_id' => $category->id,
        'name' => 'Красный телефон',
    ]);
    Product::factory()->create([
        'category_id' => $category->id,
        'name' => 'Синий планшет',
    ]);

    $response = $this->getJson('/api/products?q=Красный');

    $response->assertOk();
    $response->assertJsonPath('total', 1);
    $response->assertJsonCount(1, 'data');
    $response->assertJsonPath('data.0.name', 'Красный телефон');
});

it('searches q by escaped wildcard characters literally', function (): void {
    $category = Category::factory()->create();

    Product::factory()->create([
        'category_id' => $category->id,
        'name' => 'Товар_100%',
    ]);
    Product::factory()->create([
        'category_id' => $category->id,
        'name' => 'Обычный товар',
    ]);

    $response = $this->getJson('/api/products?q=' . rawurlencode('Товар_100%'));

    $response->assertOk();
    $response->assertJsonPath('total', 1);
    $response->assertJsonPath('data.0.name', 'Товар_100%');
});

it('filters products by price_from and price_to', function (): void {
    $category = Category::factory()->create();

    Product::factory()->create([
        'category_id' => $category->id,
        'name' => 'Дешевый товар',
        'price' => 50,
    ]);
    Product::factory()->create([
        'category_id' => $category->id,
        'name' => 'Средний товар',
        'price' => 150,
    ]);
    Product::factory()->create([
        'category_id' => $category->id,
        'name' => 'Дорогой товар',
        'price' => 250,
    ]);

    $response = $this->getJson('/api/products?price_from=100&price_to=200');

    $response->assertOk();
    $response->assertJsonPath('total', 1);
    $response->assertJsonPath('data.0.name', 'Средний товар');
});

it('filters products by category_id', function (): void {
    $electronics = Category::factory()->create(['name' => 'Электроника']);
    $books = Category::factory()->create(['name' => 'Книги']);

    Product::factory()->create(['category_id' => $electronics->id, 'name' => 'Телефон']);
    Product::factory()->create(['category_id' => $books->id, 'name' => 'Книга']);

    $response = $this->getJson("/api/products?category_id={$electronics->id}");

    $response->assertOk();
    $response->assertJsonPath('total', 1);
    $response->assertJsonPath('data.0.name', 'Телефон');
});

it('filters products by in_stock flag', function (): void {
    $category = Category::factory()->create();

    Product::factory()->create([
        'category_id' => $category->id,
        'name' => 'В наличии',
        'in_stock' => true,
    ]);
    Product::factory()->create([
        'category_id' => $category->id,
        'name' => 'Нет в наличии',
        'in_stock' => false,
    ]);

    $response = $this->getJson('/api/products?in_stock=false');

    $response->assertOk();
    $response->assertJsonPath('total', 1);
    $response->assertJsonPath('data.0.name', 'Нет в наличии');
});

it('validates boolean in_stock values', function (): void {
    $category = Category::factory()->create();

    Product::factory()->create([
        'category_id' => $category->id,
        'name' => 'В наличии',
        'in_stock' => true,
    ]);
    Product::factory()->create([
        'category_id' => $category->id,
        'name' => 'Нет в наличии',
        'in_stock' => false,
    ]);

    $response = $this->getJson('/api/products?in_stock=true');

    $response->assertOk();
    $response->assertJsonPath('total', 1);
    $response->assertJsonPath('data.0.name', 'В наличии');
});

it('filters products by rating_from', function (): void {
    $category = Category::factory()->create();

    Product::factory()->create([
        'category_id' => $category->id,
        'name' => 'Низкий рейтинг',
        'rating' => 2.3,
    ]);
    Product::factory()->create([
        'category_id' => $category->id,
        'name' => 'Высокий рейтинг',
        'rating' => 4.8,
    ]);

    $response = $this->getJson('/api/products?rating_from=4');

    $response->assertOk();
    $response->assertJsonPath('total', 1);
    $response->assertJsonPath('data.0.name', 'Высокий рейтинг');
});

it('sorts products by price and rating', function (): void {
    $category = Category::factory()->create();

    Product::factory()->create([
        'category_id' => $category->id,
        'name' => 'Дешево',
        'price' => 100,
        'rating' => 4.1,
    ]);
    Product::factory()->create([
        'category_id' => $category->id,
        'name' => 'Дорого',
        'price' => 500,
        'rating' => 2.2,
    ]);
    Product::factory()->create([
        'category_id' => $category->id,
        'name' => 'Срочно',
        'price' => 300,
        'rating' => 4.9,
    ]);

    $response = $this->getJson('/api/products?sort=price_asc');
    $response->assertOk();
    $response->assertJsonPath('data.0.name', 'Дешево');

    $response = $this->getJson('/api/products?sort=price_desc');
    $response->assertOk();
    $response->assertJsonPath('data.0.name', 'Дорого');

    $response = $this->getJson('/api/products?sort=rating_desc');
    $response->assertOk();
    $response->assertJsonPath('data.0.name', 'Срочно');
});

it('sorts products by newest', function (): void {
    $category = Category::factory()->create();

    Product::factory()->create([
        'category_id' => $category->id,
        'name' => 'Старый товар',
        'created_at' => Carbon::parse('2025-01-01 10:00:00'),
        'updated_at' => Carbon::parse('2025-01-01 10:00:00'),
    ]);
    Product::factory()->create([
        'category_id' => $category->id,
        'name' => 'Новый товар',
        'created_at' => Carbon::parse('2025-01-10 10:00:00'),
        'updated_at' => Carbon::parse('2025-01-10 10:00:00'),
    ]);

    $response = $this->getJson('/api/products?sort=newest');

    $response->assertOk();
    $response->assertJsonPath('data.0.name', 'Новый товар');
});

it('returns paginated pages by page and per_page parameters', function (): void {
    $category = Category::factory()->create();

    Product::factory()->count(25)->create([
        'category_id' => $category->id,
    ]);

    $response = $this->getJson('/api/products?per_page=10&page=2');

    $response->assertOk();
    $response->assertJsonPath('current_page', 2);
    $response->assertJsonPath('per_page', 10);
    $response->assertJsonPath('total', 25);
    $response->assertJsonCount(10, 'data');
});

it('validates request parameters', function (): void {
    $this->getJson('/api/products?in_stock=maybe')
        ->assertStatus(422)
        ->assertJsonValidationErrors(['in_stock']);

    $this->getJson('/api/products?sort=bad_sort')
        ->assertStatus(422)
        ->assertJsonValidationErrors(['sort']);

    $this->getJson('/api/products?price_from=100&price_to=10')
        ->assertStatus(422)
        ->assertJsonValidationErrors(['price_to']);

    $this->getJson('/api/products?per_page=0')
        ->assertStatus(422)
        ->assertJsonValidationErrors(['per_page']);

    $this->getJson('/api/products?per_page=101')
        ->assertStatus(422)
        ->assertJsonValidationErrors(['per_page']);
});

it('applies rate limiting to the products endpoint', function (): void {
    cache()->flush();
    config(['products.rate_limit_per_minute' => 1]);

    $this->getJson('/api/products')->assertOk();
    $this->getJson('/api/products')->assertStatus(429);
});

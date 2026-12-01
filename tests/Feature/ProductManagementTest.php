<?php

use App\Models\Brand;
use App\Models\Category;
use App\Models\Product;
use App\Models\Seller;
use App\Models\Tag;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Spatie\Permission\Models\Role;

uses(RefreshDatabase::class);

function productAdmin(): User
{
    $admin = User::factory()->create();
    $admin->assignRole(Role::findOrCreate('admin'));

    return $admin;
}

/**
 * @param  array<string, mixed>  $overrides
 * @return array<string, mixed>
 */
function validProductPayload(array $overrides = []): array
{
    return array_merge([
        'name' => 'Seramik Kupa',
        'description' => 'El yapımı seramik kupa.',
        'price' => '149.90',
        'stock' => 25,
        'is_active' => '1',
        'categories' => [Category::factory()->create()->id],
    ], $overrides);
}

test('admin can see the paginated product list', function () {
    Product::factory()->count(16)->create();

    $this->actingAs(productAdmin())
        ->get(route('management.products.index'))
        ->assertOk()
        ->assertViewHas('products', fn ($products) => $products->count() === 15 && $products->total() === 16);
});

test('admin can create a product with categories, brand, approved seller and tags', function () {
    $categories = Category::factory()->count(2)->create();
    $brand = Brand::query()->create(['name' => 'Nexora Home', 'is_active' => true]);
    $seller = Seller::factory()->approved()->create();
    $tag = Tag::query()->create(['name' => ['en' => 'handmade', 'tr' => 'handmade']]);

    $this->actingAs(productAdmin())
        ->post(route('management.products.store'), validProductPayload([
            'brand_id' => $brand->id,
            'seller_id' => $seller->id,
            'categories' => $categories->pluck('id')->all(),
            'tags' => [$tag->id],
        ]))
        ->assertRedirect(route('management.products.index'))
        ->assertSessionHas('status');

    $product = Product::query()->sole();

    expect($product->name)->toBe('Seramik Kupa')
        ->and($product->slug)->toBe('seramik-kupa')
        ->and($product->price)->toBe('149.90')
        ->and($product->stock)->toBe(25)
        ->and($product->is_active)->toBeTrue()
        ->and($product->brand_id)->toBe($brand->id)
        ->and($product->seller_id)->toBe($seller->id)
        ->and($product->categories->pluck('id')->sort()->values()->all())->toBe($categories->pluck('id')->sort()->values()->all())
        ->and($product->tags->pluck('id')->all())->toBe([$tag->id]);
});

test('products with the same name get unique slugs', function () {
    $first = Product::factory()->create(['name' => 'Seramik Kupa']);
    $first->delete();
    $second = Product::factory()->create(['name' => 'Seramik Kupa']);

    expect($first->slug)->toBe('seramik-kupa')
        ->and($second->slug)->toBe('seramik-kupa-2');
});

test('admin can update a product and resync its relations', function () {
    $oldCategory = Category::factory()->create();
    $newCategory = Category::factory()->create();
    $tag = Tag::query()->create(['name' => ['en' => 'gift', 'tr' => 'gift']]);
    $product = Product::factory()->create(['name' => 'Eski Ad']);
    $product->categories()->attach($oldCategory);
    $product->tags()->attach($tag);

    $this->actingAs(productAdmin())
        ->put(route('management.products.update', $product), validProductPayload([
            'name' => 'Yeni Ad',
            'price' => '89.50',
            'stock' => 0,
            'categories' => [$newCategory->id],
        ]))
        ->assertRedirect(route('management.products.index'))
        ->assertSessionHas('status');

    $product->refresh();

    expect($product->name)->toBe('Yeni Ad')
        ->and($product->slug)->toBe('yeni-ad')
        ->and($product->price)->toBe('89.50')
        ->and($product->stock)->toBe(0)
        ->and($product->categories->pluck('id')->all())->toBe([$newCategory->id])
        ->and($product->tags)->toBeEmpty();
});

test('updating one product does not touch the others', function () {
    $product = Product::factory()->create(['name' => 'Hedef']);
    $other = Product::factory()->create(['name' => 'Diğer']);

    $this->actingAs(productAdmin())
        ->put(route('management.products.update', $product), validProductPayload(['name' => 'Güncel']))
        ->assertRedirect();

    expect($other->refresh()->name)->toBe('Diğer');
});

test('admin soft deletes a product', function () {
    $product = Product::factory()->create();

    $this->actingAs(productAdmin())
        ->delete(route('management.products.destroy', $product))
        ->assertRedirect(route('management.products.index'))
        ->assertSessionHas('status');

    $this->assertSoftDeleted($product);
});

test('a passive product is stored in the database', function () {
    $this->actingAs(productAdmin())
        ->post(route('management.products.store'), validProductPayload(['is_active' => '0']))
        ->assertRedirect(route('management.products.index'));

    $this->assertDatabaseHas('products', ['name' => 'Seramik Kupa', 'is_active' => false, 'deleted_at' => null]);
});

test('a product without categories returns 422', function () {
    $this->actingAs(productAdmin())
        ->postJson(route('management.products.store'), validProductPayload(['categories' => []]))
        ->assertUnprocessable()
        ->assertJsonValidationErrors('categories');

    expect(Product::query()->count())->toBe(0);
});

test('invalid price, stock and unapproved seller are rejected', function (array $overrides, string $field) {
    $this->actingAs(productAdmin())
        ->postJson(route('management.products.store'), validProductPayload($overrides))
        ->assertUnprocessable()
        ->assertJsonValidationErrors($field);
})->with([
    'zero price' => fn () => [['price' => '0'], 'price'],
    'negative price' => fn () => [['price' => '-5'], 'price'],
    'negative stock' => fn () => [['stock' => -1], 'stock'],
    'fractional stock' => fn () => [['stock' => 1.5], 'stock'],
    'pending seller' => fn () => [['seller_id' => Seller::factory()->pending()->create()->id], 'seller_id'],
    'suspended seller' => fn () => [['seller_id' => Seller::factory()->suspended()->create()->id], 'seller_id'],
]);

test('guests are redirected to login', function () {
    $this->get('/management/products')->assertRedirect(route('login'));
});

test('non admin users cannot access product management', function () {
    $this->actingAs(User::factory()->create())
        ->get('/management/products')
        ->assertForbidden();
});

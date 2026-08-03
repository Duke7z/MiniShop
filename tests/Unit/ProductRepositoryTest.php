<?php

declare(strict_types=1);

namespace Tests\Unit;

use App\Model\ProductRepository;
use Nette\Database\Explorer;
use Tests\Support\UnitTester;

class ProductRepositoryTest extends \Codeception\Test\Unit
{
    protected UnitTester $tester;
    private ProductRepository $repository;

    protected function _before(): void
    {
        // Get database from Nette container
        $container = $GLOBALS['container'];
        $database = $container->getByType(\Nette\Database\Explorer::class);
        $this->repository = new ProductRepository($database);
    }

    public function testFindAllReturnsProducts(): void
    {
        $products = $this->repository->findAll();

        $this->assertNotEmpty($products);
        $this->assertCount(7, $products); // 7 products in seed data

        // Verify all products have required fields
        foreach ($products as $product) {
            $this->assertNotNull($product->id);
            $this->assertNotEmpty($product->name);
            $this->assertGreaterThan(0, $product->price);
        }
    }

    public function testFindByCategoryReturnsFilteredProducts(): void
    {
        $electronicsProducts = $this->repository->findByCategory(1);

        $this->assertNotEmpty($electronicsProducts);
        $this->assertCount(3, $electronicsProducts); // 3 electronics products

        foreach ($electronicsProducts as $product) {
            $this->assertEquals(1, $product->category_id);
        }
    }

    public function testFindBySlugReturnsProduct(): void
    {
        $product = $this->repository->findBySlug('wireless-headphones');

        $this->assertNotNull($product);
        $this->assertEquals('Wireless Headphones', $product->name);
        $this->assertEquals(89.99, $product->price);
    }

    public function testFindBySlugReturnsNullForNonexistent(): void
    {
        $product = $this->repository->findBySlug('nonexistent-product');

        $this->assertNull($product);
    }

    public function testFindByIdReturnsProduct(): void
    {
        $product = $this->repository->findById(1);

        $this->assertNotNull($product);
        $this->assertEquals('Wireless Headphones', $product->name);
    }

    public function testFindByIdReturnsNullForNonexistent(): void
    {
        $product = $this->repository->findById(999);

        $this->assertNull($product);
    }

    public function testInsertCreatesNewProduct(): void
    {
        $data = [
            'category_id' => 1,
            'name' => 'Test Product',
            'slug' => 'test-product',
            'description' => 'Test description',
            'price' => 99.99,
            'stock' => 10,
        ];

        $product = $this->repository->insert($data);

        $this->assertNotNull($product);
        $this->assertEquals('Test Product', $product->name);
        $this->assertEquals(99.99, $product->price);

        // Verify it's in database
        $found = $this->repository->findBySlug('test-product');
        $this->assertNotNull($found);
    }

    public function testUpdateModifiesProduct(): void
    {
        $product = $this->repository->findBySlug('wireless-headphones');
        $originalPrice = $product->price;

        $updated = $this->repository->update($product->id, ['price' => 79.99]);

        $this->assertEquals(1, $updated); // 1 row affected

        $product = $this->repository->findById($product->id);
        $this->assertEquals(79.99, $product->price);
        $this->assertNotEquals($originalPrice, $product->price);
    }

    public function testDeleteRemovesProduct(): void
    {
        $product = $this->repository->insert([
            'category_id' => 1,
            'name' => 'Product to Delete',
            'slug' => 'product-to-delete',
            'price' => 10.00,
            'stock' => 5,
        ]);

        $deleted = $this->repository->delete($product->id);

        $this->assertEquals(1, $deleted); // 1 row affected

        $found = $this->repository->findById($product->id);
        $this->assertNull($found);
    }
}

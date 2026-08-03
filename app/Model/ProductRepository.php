<?php

declare(strict_types=1);

namespace App\Model;

use Nette\Database\Explorer;

class ProductRepository
{
    public function __construct(
        private Explorer $database
    ) {
    }

    /**
     * @return array<\Nette\Database\Table\ActiveRow>
     */
    public function findAll(): array
    {
        return $this->database->table('products')
            ->order('created_at DESC')
            ->fetchAll();
    }

    /**
     * Find products with pagination
     * @return array<\Nette\Database\Table\ActiveRow>
     */
    public function findAllPaginated(int $limit, int $offset): array
    {
        return $this->database->table('products')
            ->order('created_at DESC')
            ->limit($limit, $offset)
            ->fetchAll();
    }

    /**
     * Get total count of products
     */
    public function countAll(): int
    {
        return $this->database->table('products')->count();
    }

    /**
     * Search products with filters and pagination
     * @param array<string, mixed> $filters
     * @return array<\Nette\Database\Table\ActiveRow>
     */
    public function search(array $filters, int $limit, int $offset): array
    {
        $query = $this->database->table('products');

        if (!empty($filters['search'])) {
            $query->where('name LIKE ? OR description LIKE ?', "%{$filters['search']}%", "%{$filters['search']}%");
        }

        if (!empty($filters['category'])) {
            $query->where('category_id', $filters['category']);
        }

        if (!empty($filters['minPrice'])) {
            $query->where('price >= ?', $filters['minPrice']);
        }

        if (!empty($filters['maxPrice'])) {
            $query->where('price <= ?', $filters['maxPrice']);
        }

        return $query->order('created_at DESC')
            ->limit($limit, $offset)
            ->fetchAll();
    }

    /**
     * Count products with filters
     * @param array<string, mixed> $filters
     */
    public function countSearch(array $filters): int
    {
        $query = $this->database->table('products');

        if (!empty($filters['search'])) {
            $query->where('name LIKE ? OR description LIKE ?', "%{$filters['search']}%", "%{$filters['search']}%");
        }

        if (!empty($filters['category'])) {
            $query->where('category_id', $filters['category']);
        }

        if (!empty($filters['minPrice'])) {
            $query->where('price >= ?', $filters['minPrice']);
        }

        if (!empty($filters['maxPrice'])) {
            $query->where('price <= ?', $filters['maxPrice']);
        }

        return $query->count();
    }

    /**
     * @return array<\Nette\Database\Table\ActiveRow>
     */
    public function findByCategory(int $categoryId): array
    {
        return $this->database->table('products')
            ->where('category_id', $categoryId)
            ->order('created_at DESC')
            ->fetchAll();
    }

    public function findBySlug(string $slug): ?\Nette\Database\Table\ActiveRow
    {
        return $this->database->table('products')
            ->where('slug', $slug)
            ->fetch();
    }

    public function findById(int $id): ?\Nette\Database\Table\ActiveRow
    {
        return $this->database->table('products')
            ->get($id);
    }

    /**
     * @param array<string, mixed> $data
     */
    public function insert(array $data): \Nette\Database\Table\ActiveRow
    {
        return $this->database->table('products')->insert($data);
    }

    /**
     * @param array<string, mixed> $data
     */
    public function update(int $id, array $data): int
    {
        return $this->database->table('products')
            ->where('id', $id)
            ->update($data);
    }

    public function delete(int $id): int
    {
        return $this->database->table('products')
            ->where('id', $id)
            ->delete();
    }
}

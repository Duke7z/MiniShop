<?php

declare(strict_types=1);

namespace App\Model;

use Nette\Database\Explorer;

class CategoryRepository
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
        return $this->database->table('categories')
            ->order('name ASC')
            ->fetchAll();
    }

    public function findById(int $id): ?\Nette\Database\Table\ActiveRow
    {
        return $this->database->table('categories')->get($id);
    }

    /**
     * @return array<int, string>
     */
    public function findPairs(): array
    {
        return $this->database->table('categories')
            ->order('name ASC')
            ->fetchPairs('id', 'name');
    }
}

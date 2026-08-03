<?php

declare(strict_types=1);

namespace App\Presenters;

use Nette\Application\UI\Presenter;
use App\Model\ProductRepository;
use App\Model\CategoryRepository;
use Nette\Application\Responses\JsonResponse;

final class ApiPresenter extends Presenter
{
    public function __construct(
        private ProductRepository $productRepository,
        private CategoryRepository $categoryRepository,
    ) {
        parent::__construct();
    }

    public function startup(): void
    {
        parent::startup();
        // Disable layout for API responses
        $this->setLayout(false);
    }

    /**
     * GET /api/products - List all products
     */
    public function actionProducts(): void
    {
        $products = $this->productRepository->findAll();

        $data = array_map(function ($product) {
            return [
                'id' => $product->id,
                'name' => $product->name,
                'slug' => $product->slug,
                'description' => $product->description,
                'price' => (float) $product->price,
                'stock' => $product->stock,
                'category' => [
                    'id' => $product->category->id,
                    'name' => $product->category->name,
                ],
                'created_at' => $product->created_at->format('Y-m-d H:i:s'),
            ];
        }, $products);

        $this->sendJsonResponse([
            'status' => 'success',
            'data' => $data,
            'count' => count($data),
        ]);
    }

    /**
     * GET /api/product/{id} - Get single product
     */
    public function actionProduct(int $id): void
    {
        $product = $this->productRepository->findById($id);

        if (!$product) {
            $this->sendJsonResponse([
                'status' => 'error',
                'message' => 'Product not found',
            ], 404);
            return;
        }

        $this->sendJsonResponse([
            'status' => 'success',
            'data' => [
                'id' => $product->id,
                'name' => $product->name,
                'slug' => $product->slug,
                'description' => $product->description,
                'price' => (float) $product->price,
                'stock' => $product->stock,
                'category' => [
                    'id' => $product->category->id,
                    'name' => $product->category->name,
                ],
                'created_at' => $product->created_at->format('Y-m-d H:i:s'),
                'updated_at' => $product->updated_at->format('Y-m-d H:i:s'),
            ],
        ]);
    }

    /**
     * GET /api/categories - List all categories
     */
    public function actionCategories(): void
    {
        $categories = $this->categoryRepository->findAll();

        $data = array_map(function ($category) {
            return [
                'id' => $category->id,
                'name' => $category->name,
                'slug' => $category->slug,
            ];
        }, $categories);

        $this->sendJsonResponse([
            'status' => 'success',
            'data' => $data,
            'count' => count($data),
        ]);
    }

    /**
     * GET /api/search?q={query} - Search products
     */
    public function actionSearch(?string $q = null): void
    {
        if (!$q) {
            $this->sendJsonResponse([
                'status' => 'error',
                'message' => 'Query parameter "q" is required',
            ], 400);
            return;
        }

        $filters = ['search' => $q];
        $products = $this->productRepository->search($filters, 100, 0);

        $data = array_map(function ($product) {
            return [
                'id' => $product->id,
                'name' => $product->name,
                'slug' => $product->slug,
                'price' => (float) $product->price,
                'stock' => $product->stock,
            ];
        }, $products);

        $this->sendJsonResponse([
            'status' => 'success',
            'data' => $data,
            'count' => count($data),
        ]);
    }

    private function sendJsonResponse(array $data, int $httpCode = 200): void
    {
        $this->getHttpResponse()->setCode($httpCode);
        $this->sendResponse(new JsonResponse($data));
    }
}

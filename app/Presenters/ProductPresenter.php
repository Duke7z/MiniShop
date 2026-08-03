<?php

declare(strict_types=1);

namespace App\Presenters;

use Nette\Application\UI\Presenter;
use App\Model\ProductRepository;

final class ProductPresenter extends Presenter
{
    public function __construct(
        private ProductRepository $productRepository,
    ) {
        parent::__construct();
    }

    public function renderDetail(string $slug): void
    {
        $product = $this->productRepository->findBySlug($slug);

        if (!$product) {
            $this->error('Product not found');
        }

        $this->template->product = $product;
    }
}

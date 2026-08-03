<?php

declare(strict_types=1);

namespace App\Presenters;

use Nette\Application\UI\Presenter;
use Nette\Application\Responses\JsonResponse;

final class CartPresenter extends Presenter
{
    public function renderDefault(): void
    {
        $session = $this->getSession('cart');
        $cart = $session->cart ?? [];

        $this->template->cart = $cart;
        $this->template->total = array_sum(array_map(
            fn($item) => $item['price'] * $item['quantity'],
            $cart
        ));
    }

    public function actionAdd(int $id, string $name, float $price): void
    {
        $session = $this->getSession('cart');
        $cart = $session->cart ?? [];

        if (isset($cart[$id])) {
            $cart[$id]['quantity']++;
        } else {
            $cart[$id] = [
                'id' => $id,
                'name' => $name,
                'price' => $price,
                'quantity' => 1,
            ];
        }

        $session->cart = $cart;

        if ($this->isAjax()) {
            $this->sendJson([
                'success' => true,
                'message' => 'Product added to cart',
                'cartCount' => count($cart),
                'total' => $this->calculateTotal($cart),
            ]);
        } else {
            $this->flashMessage('Product added to cart', 'success');
            $this->redirect('Cart:default');
        }
    }

    public function actionRemove(int $id): void
    {
        $session = $this->getSession('cart');
        $cart = $session->cart ?? [];

        unset($cart[$id]);

        $session->cart = $cart;

        if ($this->isAjax()) {
            $this->sendJson([
                'success' => true,
                'message' => 'Product removed from cart',
                'cartCount' => count($cart),
                'total' => $this->calculateTotal($cart),
            ]);
        } else {
            $this->flashMessage('Product removed from cart', 'success');
            $this->redirect('Cart:default');
        }
    }

    public function actionUpdateQuantity(int $id, int $quantity): void
    {
        $session = $this->getSession('cart');
        $cart = $session->cart ?? [];

        if (isset($cart[$id])) {
            if ($quantity > 0) {
                $cart[$id]['quantity'] = $quantity;
            } else {
                unset($cart[$id]);
            }
        }

        $session->cart = $cart;

        if ($this->isAjax()) {
            $itemTotal = isset($cart[$id]) ? $cart[$id]['price'] * $cart[$id]['quantity'] : 0;

            $this->sendJson([
                'success' => true,
                'message' => 'Cart updated',
                'itemTotal' => $itemTotal,
                'total' => $this->calculateTotal($cart),
            ]);
        } else {
            $this->flashMessage('Cart updated', 'success');
            $this->redirect('Cart:default');
        }
    }

    /**
     * @param array<int, array<string, mixed>> $cart
     */
    private function calculateTotal(array $cart): float
    {
        return array_sum(array_map(
            fn($item) => $item['price'] * $item['quantity'],
            $cart
        ));
    }
}

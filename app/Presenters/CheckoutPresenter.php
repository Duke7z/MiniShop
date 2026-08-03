<?php

declare(strict_types=1);

namespace App\Presenters;

use Nette\Application\UI\Presenter;
use Nette\Application\UI\Form;
use App\Model\OrderRepository;
use App\Model\ProductRepository;

final class CheckoutPresenter extends Presenter
{
    public function __construct(
        private OrderRepository $orderRepository,
        private ProductRepository $productRepository,
    ) {
        parent::__construct();
    }

    public function renderDefault(): void
    {
        $session = $this->getSession('cart');
        $cart = $session->cart ?? [];

        if (empty($cart)) {
            $this->redirect('Homepage:');
        }

        $this->template->cart = $cart;
        $this->template->total = array_sum(array_map(
            fn($item) => $item['price'] * $item['quantity'],
            $cart
        ));
    }

    protected function createComponentCheckoutForm(): Form
    {
        $form = new Form();

        $form->addText('name', 'Full Name:')
            ->setRequired('Please enter your name');

        $form->addEmail('email', 'Email:')
            ->setRequired('Please enter your email');

        $form->addText('phone', 'Phone:')
            ->setRequired('Please enter your phone');

        $form->addTextArea('address', 'Address:')
            ->setRequired('Please enter your address');

        $form->addSubmit('send', 'Place Order');

        $form->onSuccess[] = [$this, 'checkoutFormSucceeded'];

        return $form;
    }

    public function checkoutFormSucceeded(Form $form, \stdClass $values): void
    {
        $session = $this->getSession('cart');
        $cart = $session->cart ?? [];

        // Check stock availability before processing order
        foreach ($cart as $item) {
            $product = $this->productRepository->findById($item['id']);

            if (!$product) {
                $this->flashMessage("Product '{$item['name']}' not found", 'danger');
                return;
            }

            if ($product->stock < $item['quantity']) {
                $message = "Insufficient stock for '{$item['name']}'. " .
                    "Available: {$product->stock}, requested: {$item['quantity']}";
                $this->flashMessage($message, 'danger');
                return;
            }
        }

        $total = array_sum(array_map(
            fn($item) => $item['price'] * $item['quantity'],
            $cart
        ));

        $orderData = [
            'customer_name' => $values->name,
            'email' => $values->email,
            'phone' => $values->phone,
            'address' => $values->address,
            'total' => $total,
            'status' => 'new',
        ];

        $items = [];
        foreach ($cart as $item) {
            $items[] = [
                'product_id' => $item['id'],
                'name' => $item['name'],
                'quantity' => $item['quantity'],
                'price' => $item['price'],
            ];
        }

        try {
            $orderId = $this->orderRepository->createOrder($orderData, $items);

            // Reduce stock for each ordered product
            foreach ($cart as $item) {
                $product = $this->productRepository->findById($item['id']);
                if ($product) {
                    $newStock = $product->stock - $item['quantity'];
                    $this->productRepository->update($item['id'], ['stock' => $newStock]);
                }
            }

            // Clear cart after successful order
            $session->cart = [];

            $this->flashMessage('Order #' . $orderId . ' created successfully!', 'success');
            $this->redirect('Homepage:');
        } catch (\Exception $e) {
            // Only show error message if there's actual error text
            if ($e->getMessage()) {
                $this->flashMessage('Order failed: ' . $e->getMessage(), 'danger');
            }
            $this->redirect('Checkout:default');
        }
    }
}

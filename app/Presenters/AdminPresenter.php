<?php

declare(strict_types=1);

namespace App\Presenters;

use Nette\Application\UI\Presenter;
use Nette\Application\UI\Form;
use App\Model\ProductRepository;
use App\Model\CategoryRepository;
use App\Model\OrderRepository;
use Nette\Security\User;

final class AdminPresenter extends Presenter
{
    public function __construct(
        private ProductRepository $productRepository,
        private CategoryRepository $categoryRepository,
        private User $user,
        private OrderRepository $orderRepository,
    ) {
        parent::__construct();
    }

    protected function startup(): void
    {
        parent::startup();

        if (!$this->user->isLoggedIn()) {
            $this->redirect('Sign:in');
        }
    }

    public function renderDefault(): void
    {
        $this->template->products = $this->productRepository->findAll();
    }

    public function renderEdit(int $id): void
    {
        $product = $this->productRepository->findById($id);

        if (!$product) {
            $this->error('Product not found');
        }

        $this->template->product = $product;
        $this['productForm']->setDefaults([
            'name' => $product->name,
            'slug' => $product->slug,
            'description' => $product->description,
            'price' => $product->price,
            'stock' => $product->stock,
            'category_id' => $product->category_id,
        ]);
    }

    public function renderCreate(): void
    {
        $this->template->product = null;
    }

    protected function createComponentProductForm(): Form
    {
        $form = new Form();

        $categories = $this->categoryRepository->findAll();
        $categoryOptions = [];
        foreach ($categories as $cat) {
            $categoryOptions[$cat->id] = $cat->name;
        }

        $form->addSelect('category_id', 'Category:', $categoryOptions)
            ->setRequired('Please select a category')
            ->setHtmlAttribute('class', 'form-select');

        $form->addText('name', 'Product Name:')
            ->setRequired('Please enter product name')
            ->setHtmlAttribute('class', 'form-control')
            ->setHtmlAttribute('placeholder', 'Wireless Headphones');

        $form->addText('slug', 'Slug:')
            ->setRequired('Please enter slug')
            ->setHtmlAttribute('class', 'form-control')
            ->setHtmlAttribute('placeholder', 'wireless-headphones');

        $form->addTextArea('description', 'Description:')
            ->setRequired('Please enter description')
            ->setHtmlAttribute('class', 'form-control')
            ->setHtmlAttribute('rows', '4')
            ->setHtmlAttribute('placeholder', 'Product description...');

        $form->addText('price', 'Price:')
            ->setRequired('Please enter price')
            ->setHtmlType('number')
            ->setHtmlAttribute('step', '0.01')
            ->setHtmlAttribute('min', '0')
            ->setHtmlAttribute('class', 'form-control')
            ->addRule($form::FLOAT, 'Price must be a number');

        $form->addInteger('stock', 'Stock:')
            ->setRequired('Please enter stock quantity')
            ->setHtmlAttribute('class', 'form-control')
            ->setHtmlAttribute('min', '0')
            ->addRule($form::INTEGER, 'Stock must be an integer')
            ->addRule($form::MIN, 'Stock must be at least 0', 0);

        $form->addSubmit('submit', 'Save Product')
            ->setHtmlAttribute('class', 'btn btn-primary');

        $form->onSuccess[] = [$this, 'productFormSucceeded'];

        return $form;
    }

    /**
     * @param array<string, mixed> $data
     */
    public function productFormSucceeded(Form $form, array $data): void
    {
        $productId = $this->getParameter('id');

        if ($productId) {
            // Update existing product
            $this->productRepository->update((int) $productId, [
                'category_id' => $data['category_id'],
                'name' => $data['name'],
                'slug' => $data['slug'],
                'description' => $data['description'],
                'price' => $data['price'],
                'stock' => $data['stock'],
            ]);

            $this->flashMessage('Product updated successfully', 'success');
        } else {
            // Create new product
            $this->productRepository->insert([
                'category_id' => $data['category_id'],
                'name' => $data['name'],
                'slug' => $data['slug'],
                'description' => $data['description'],
                'price' => $data['price'],
                'stock' => $data['stock'],
            ]);

            $this->flashMessage('Product created successfully', 'success');
        }

        $this->redirect('Admin:default');
    }

    public function actionDelete(int $id): void
    {
        $product = $this->productRepository->findById($id);

        if (!$product) {
            $this->error('Product not found');
        }

        $this->productRepository->delete($id);
        $this->flashMessage('Product deleted successfully', 'success');
        $this->redirect('Admin:default');
    }

    public function renderOrders(?string $status = null): void
    {
        $this->template->orders = $this->orderRepository->findAll($status);
        $this->template->selectedStatus = $status;
    }

    public function renderOrderDetail(int $id): void
    {
        $order = $this->orderRepository->findById($id);

        if (!$order) {
            $this->error('Order not found');
        }

        $this->template->order = $order;
        $this->template->items = $this->orderRepository->findOrderItems($id);
    }

    public function actionUpdateOrderStatus(int $id, string $status): void
    {
        $validStatuses = ['new', 'processing', 'shipped', 'completed', 'cancelled'];

        if (!in_array($status, $validStatuses, true)) {
            $this->flashMessage('Invalid status', 'danger');
            $this->redirect('Admin:orders');
        }

        // Get current order status before updating
        $order = $this->orderRepository->findById($id);
        $previousStatus = $order->status;

        // If changing to cancelled and order was not previously cancelled, restore stock
        if ($status === 'cancelled' && $previousStatus !== 'cancelled') {
            $items = $this->orderRepository->findOrderItems($id);

            foreach ($items as $item) {
                $product = $this->productRepository->findById($item->product_id);
                if ($product) {
                    $newStock = $product->stock + $item->quantity;
                    $this->productRepository->update($item->product_id, ['stock' => $newStock]);
                }
            }

            $this->flashMessage('Order cancelled and stock restored', 'success');
        } else {
            $this->flashMessage('Order status updated', 'success');
        }

        $this->orderRepository->updateStatus($id, $status);
        $this->redirect('Admin:orderDetail', $id);
    }
}

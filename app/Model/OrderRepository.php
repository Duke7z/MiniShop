<?php

declare(strict_types=1);

namespace App\Model;

use Nette\Database\Explorer;

class OrderRepository
{
    public function __construct(
        private Explorer $database
    ) {
    }

    /**
     * @param array<string, mixed> $orderData
     * @param array<int, array<string, mixed>> $items
     */
    public function createOrder(array $orderData, array $items): int
    {
        $this->database->beginTransaction();

        try {
            $order = $this->database->table('orders')->insert($orderData);
            $orderId = $order->id;

            foreach ($items as $item) {
                $this->database->table('order_items')->insert([
                    'order_id' => $orderId,
                    'product_id' => $item['product_id'],
                    'product_name' => $item['name'],
                    'quantity' => $item['quantity'],
                    'price' => $item['price'],
                ]);
            }

            $this->database->commit();
            return $orderId;
        } catch (\Exception $e) {
            $this->database->rollBack();
            throw $e;
        }
    }

    /**
     * @return array<\Nette\Database\Table\ActiveRow>
     */
    public function findAll(?string $status = null): array
    {
        $query = $this->database->table('orders');

        if ($status !== null) {
            $query->where('status', $status);
        }

        return $query->order('created_at DESC')->fetchAll();
    }

    public function findById(int $id): ?\Nette\Database\Table\ActiveRow
    {
        return $this->database->table('orders')->get($id);
    }

    /**
     * @return array<\Nette\Database\Table\ActiveRow>
     */
    public function findOrderItems(int $orderId): array
    {
        return $this->database->table('order_items')
            ->where('order_id', $orderId)
            ->fetchAll();
    }

    public function updateStatus(int $orderId, string $status): int
    {
        return $this->database->table('orders')
            ->where('id', $orderId)
            ->update(['status' => $status]);
    }
}

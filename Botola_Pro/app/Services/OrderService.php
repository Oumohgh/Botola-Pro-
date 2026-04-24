<?php

namespace App\Services;

use App\Models\Order;
use App\Repositories\OrderRepository;

class OrderService
{
    public function __construct(private  OrderRepository $orderRepository)
    {
    }

    public function createOrder(array $data, int $userId): Order
    {
        return $this->orderRepository->createOrder([
            'user_id' => $userId,
            'total_amount' => $data['total_amount'],
            'status' => 'pending',
            'items' => $data['items'],
        ]);
    }
}

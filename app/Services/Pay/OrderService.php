<?php

namespace App\Services;

use App\Models\Order;


class OrderService
{
    public function __construct()
    {
    }

    public function create(
        int $userId,
        string $planCode
    ): Order {
        // ищет тариф
        // создает заказ
        // возвращает Order
    }
}

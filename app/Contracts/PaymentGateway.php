<?php

namespace App\Contracts;

use App\Models\Order;

interface PaymentGateway
{
    /**
     * @return array{authority: string, redirect_url: string}
     */
    public function request(Order $order): array;

    public function verify(Order $order): ?string;
}

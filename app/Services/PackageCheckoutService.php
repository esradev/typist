<?php

namespace App\Services;

use App\Contracts\PaymentGateway;
use App\Exceptions\PaymentGatewayException;
use App\Models\Order;
use App\Models\Package;
use App\Models\User;
use Illuminate\Support\Str;

class PackageCheckoutService
{
    public function __construct(private PaymentGateway $gateway) {}

    public function start(User $user, Package $package): string
    {
        if (! $package->is_active || $package->price_irr < 10000) {
            abort(404);
        }

        $order = $user->orders()->create([
            'package_id' => $package->id,
            'order_number' => (string) Str::ulid(),
            'package_name' => $package->name,
            'package_access_days' => $package->access_days,
            'amount_irr' => $package->price_irr,
            'status' => Order::STATUS_PENDING,
            'gateway' => 'zarinpal',
        ]);

        try {
            $payment = $this->gateway->request($order);
        } catch (PaymentGatewayException $exception) {
            $order->update(['status' => Order::STATUS_FAILED]);

            throw $exception;
        }

        $order->update(['authority' => $payment['authority']]);

        return $payment['redirect_url'];
    }
}

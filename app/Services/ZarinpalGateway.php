<?php

namespace App\Services;

use App\Contracts\PaymentGateway;
use App\Exceptions\PaymentGatewayException;
use App\Models\Order;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Http\Client\RequestException;
use Illuminate\Http\Client\Response;
use Illuminate\Support\Facades\Http;

class ZarinpalGateway implements PaymentGateway
{
    /**
     * @return array{authority: string, redirect_url: string}
     */
    public function request(Order $order): array
    {
        $merchantId = config('services.zarinpal.merchant_id');

        if (! is_string($merchantId) || $merchantId === '') {
            throw new PaymentGatewayException('Zarinpal merchant ID is not configured.');
        }

        $order->loadMissing('user');
        $response = $this->post('/pg/v4/payment/request.json', [
            'merchant_id' => $merchantId,
            'amount' => $order->amount_irr,
            'currency' => 'IRR',
            'description' => 'خرید '.$order->package_name.' - سفارش '.$order->order_number,
            'callback_url' => route('payments.zarinpal.callback', $order->order_number),
            'metadata' => [
                'email' => $order->user->email,
                'order_id' => $order->order_number,
            ],
        ]);

        $data = $response->json('data');
        $code = is_array($data) ? filter_var($data['code'] ?? null, FILTER_VALIDATE_INT) : false;
        $authority = is_array($data) ? ($data['authority'] ?? null) : null;

        if (
            $code !== 100
            || ! is_string($authority)
            || preg_match('/^[A-Za-z0-9]+$/D', $authority) !== 1
        ) {
            throw new PaymentGatewayException('Zarinpal did not return a valid payment authority.');
        }

        return [
            'authority' => $authority,
            'redirect_url' => $this->baseUrl().'/pg/StartPay/'.rawurlencode($authority),
        ];
    }

    public function verify(Order $order): ?string
    {
        $merchantId = config('services.zarinpal.merchant_id');

        if (! is_string($merchantId) || $merchantId === '' || $order->authority === null) {
            throw new PaymentGatewayException('The payment cannot be verified without its merchant ID and authority.');
        }

        $response = $this->post('/pg/v4/payment/verify.json', [
            'merchant_id' => $merchantId,
            'amount' => $order->amount_irr,
            'authority' => $order->authority,
        ]);

        $data = $response->json('data');
        $code = is_array($data) ? filter_var($data['code'] ?? null, FILTER_VALIDATE_INT) : false;

        if (! in_array($code, [100, 101], true)) {
            return null;
        }

        $referenceId = $data['ref_id'] ?? null;

        if (! is_string($referenceId) && ! is_int($referenceId)) {
            throw new PaymentGatewayException('Zarinpal returned a verified payment without a reference ID.');
        }

        return (string) $referenceId;
    }

    /**
     * @param  array<string, mixed>  $payload
     */
    private function post(string $path, array $payload): Response
    {
        try {
            return Http::acceptJson()
                ->asJson()
                ->connectTimeout(3)
                ->timeout(10)
                ->post($this->baseUrl().$path, $payload)
                ->throw();
        } catch (ConnectionException|RequestException $exception) {
            throw new PaymentGatewayException('Zarinpal is temporarily unavailable.', previous: $exception);
        }
    }

    private function baseUrl(): string
    {
        return config('services.zarinpal.sandbox')
            ? 'https://sandbox.zarinpal.com'
            : 'https://payment.zarinpal.com';
    }
}

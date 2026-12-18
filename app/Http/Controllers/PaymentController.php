<?php

namespace App\Http\Controllers;

use App\Contracts\PaymentGateway;
use App\Exceptions\PaymentGatewayException;
use App\Models\Order;
use App\Models\Package;
use App\Models\User;
use App\Services\PackageCheckoutService;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PaymentController extends Controller
{
    public function checkout(Package $package, PackageCheckoutService $checkout): RedirectResponse
    {
        $user = auth()->user();

        abort_unless($user instanceof User, 403);

        try {
            $redirectUrl = $checkout->start($user, $package);
        } catch (PaymentGatewayException $exception) {
            report($exception);

            return back()->withErrors([
                'checkout' => 'در حال حاضر اتصال به درگاه پرداخت برقرار نشد. کمی بعد دوباره تلاش کنید.',
            ]);
        }

        return redirect()->away($redirectUrl);
    }

    public function callback(Request $request, Order $order, PaymentGateway $gateway): RedirectResponse
    {
        $authority = $request->query('Authority');

        abort_unless(
            is_string($authority)
            && $order->authority !== null
            && hash_equals($order->authority, $authority),
            404,
        );

        if ($order->isPaid() || $order->status !== Order::STATUS_PENDING) {
            return redirect()->route('payments.result', $order);
        }

        $status = $request->query('Status');

        if ($status === 'NOK') {
            $this->markFailed($order);

            return redirect()->route('payments.result', $order);
        }

        abort_unless($status === 'OK', 400);

        try {
            $referenceId = $gateway->verify($order);
        } catch (PaymentGatewayException $exception) {
            report($exception);

            return redirect()
                ->route('payments.result', $order)
                ->with('payment_message', 'تأیید پرداخت موقتاً در دسترس نیست؛ نتیجه هنوز نهایی نشده است.');
        }

        if ($referenceId === null) {
            $this->markFailed($order);

            return redirect()->route('payments.result', $order);
        }

        DB::transaction(function () use ($order, $authority, $referenceId): void {
            $lockedOrder = Order::query()->lockForUpdate()->findOrFail($order->id);

            if (
                $lockedOrder->status !== Order::STATUS_PENDING
                || $lockedOrder->authority !== $authority
            ) {
                return;
            }

            $lockedOrder->update([
                'status' => Order::STATUS_PAID,
                'reference_id' => $referenceId,
                'paid_at' => now(),
                'expires_at' => $lockedOrder->package_access_days === null
                    ? null
                    : now()->addDays($lockedOrder->package_access_days),
            ]);
        });

        return redirect()->route('payments.result', $order);
    }

    public function result(Order $order): View
    {
        return view('payments.result', ['order' => $order]);
    }

    private function markFailed(Order $order): void
    {
        DB::transaction(function () use ($order): void {
            $lockedOrder = Order::query()->lockForUpdate()->findOrFail($order->id);

            if ($lockedOrder->status === Order::STATUS_PENDING) {
                $lockedOrder->update(['status' => Order::STATUS_FAILED]);
            }
        });
    }
}

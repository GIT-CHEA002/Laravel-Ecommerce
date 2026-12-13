<?php

namespace App\Services\Payments;

use App\Models\Order;
use App\Models\Payment;
use Override;
use Illuminate\Support\Str;

class FakeGateway implements PaymentGateway
{
  #[Override]
  public function initiate(Order $order): Payment
  {
    return Payment::createOrFirst([
      'order_id' => $order->order_id,
      'method' => $order->payment_methods,
      'provider' => 'fake',
      'amount' => $order->total_amount,
      'currency' => $order->currency,
      'status' => Payment::PENDING,
      'reference' => 'FAKE-' . Str::upper(Str::random(10)),
      'meta' => ['simulated' => true],
      'expires_at' => now()->addMinutes(15)
    ]);
  }
}

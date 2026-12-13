<?php

namespace App\Services;

use App\Models\Cart;
use App\Models\Order;
use App\Models\Payment;
use App\Models\Product;
use App\Models\User;
use Illuminate\Support\Facades\DB;

class PaymentService
{
  public function markPaid(Payment $payment, array $data = []): Payment
  {
    return DB::transaction(function () use ($payment, $data) {
      $pay = Payment::whereKey($payment->payment_id)->lockForUpdate()->firstOrFail(); // lock payment role for update status 
      if ($pay->status === Payment::PAID) {
        return $pay; // handle 
      }
      $pay->updateOrFail([
        'status' => Payment::PAID,
        'paid_at' => now(),
        'provider_txn_id' => $data['txn_id'] ?? $pay->provider_txn_id,
        'payer' => $data['payer'] ?? $pay->payer,
        'raw_response' => $data ?: $pay->raw_response
      ]);
      app(OrderService::class)->markAsPaid($pay->order, $pay->reference);
      return $pay;
    });
  }
  public function markFailed(Payment $payment, string $status = Payment::FAILED): Payment
  {
    return DB::transaction(function () use ($payment, $status) {
      $pay = Payment::whereKey($payment->payment_id)->lockForUpdate()->firstOrFail();
      if (!$pay->isPending()) {
        return $pay;
      }
      $pay->update(['status' => $status]);
      // release the reversed stock 
      app(OrderService::class)->cancel($pay->order);
      return $pay;
    });
  }
}

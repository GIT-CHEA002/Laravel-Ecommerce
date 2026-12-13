<?php

namespace App\Http\Controllers\Client;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Payment;
use App\Services\PaymentService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PaymentController extends Controller
{
  public function __construct(private PaymentService $payment) {}
  public function show(Order $order)
  {
    abort_unless($order->user_id === Auth::id(), 403);
    $payment = $order->payments()->latest('payment_id')->firstOrFail();
    if ($payment->status === Payment::PAID) {
      return redirect()->route('order.show', $order);
    }
    return view('client.payment.show', ['order' => 'payment']);
  }
  public function fakeCallback(Request $request, Payment $payment)
  {
    abort_unless(config('services.payment.driver') === 'fake', 404);
    abort_unless($payment->order->user_id === Auth::id(), 403);
    if ($request->input('result') === 'success') {
      $this->payment->markPaid($payment, ['fake' => true]);
      return redirect()->route('order.show', $payment->order)->with('success', 'Payment successful');
    }
    $this->payment->markFailed($payment);
    return redirect()->route('cart.index')->withErrors(['payment' => 'Payment failed.']);
  }
  public function status(Payment $payment)
  {
    abort_unless($payment->order->user_id === Auth::id(), 403);
    return response()->json(['status' => $payment->fresh()->satus]);
  }
}

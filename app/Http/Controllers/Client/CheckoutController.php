<?php

namespace App\Http\Controllers\Client;

use App\Http\Controllers\Controller;
use App\Http\Requests\CheckoutRequest;
use App\Models\User;
use App\Services\OrderService;
use App\Services\Payments\PaymentGateway;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CheckoutController extends Controller
{
  public function __construct(private OrderService $order, private PaymentGateway $paymentGateway) {}
  public function show()
  {
    /**
     * @var  User $user 
     */
    $user = Auth::user();
    $cart = $user->cart()
      ->with('cartItems.product.productImages')
      ->first();
    if (! $cart || $cart->cartItems->isEmpty()) {
      return redirect()
        ->route('cart.index');
    }
    $subtotal = $cart->cartItems->sum(function ($item) {
      $item->product->price * $item->quantity;
    });
    return view('client.checkout.index', [
      'user' => $user,
      'address' => $user->addresses()?->first(),
      'cart' => $cart,
      'items' => $cart->cartItems,
      'subtotal' => $subtotal
    ]);
  }
  public function store(CheckoutRequest $checkoutRequest)
  {
    $user = Auth::user();
    try {
      $order = $this->order->place($user, $checkoutRequest->validated());
      $this->paymentGateway->initiate($order);
    } catch (Exception $e) {
      report($e);
      return back()->withInput()->withErrors(['carts' => $e->getMessage()]);
    }

    return redirect()
      ->route('payment.show', $order)   // or any page that doesn't read the cart
      ->with('success', 'Your order has been placed successfully.');
  }
}

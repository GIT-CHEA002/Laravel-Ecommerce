<?php

namespace App\Http\Controllers\Client;

use App\Http\Controllers\Controller;
use App\Http\Requests\CheckoutRequest;
use App\Models\Cart;
use App\Models\CartItem;
use App\Models\Product;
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
      ->where('is_placed', false)
      ->with('cartItems.product.productImages')
      ->first();
    if (! $cart || $cart->cartItems->isEmpty()) {
      return redirect()->route('cart.index')
        ->withErrors(['cart' => 'Your cart is empty.']);
    }
    $subtotal = $cart->cartItems->sum(function ($item) {
      $item->product->price * $item->quantity;
    });
    // dd($user->addresses()->first());
    // dd($cart->cartItems);
    return view('client.checkout.index', [
      'user' => $user,
      'address' => $user->addresses()?->first(),
      'cart' => $cart,
      'items' => $cart->cartItems,
      'subtotal' => $subtotal
    ]);
  }
  public function store(CheckoutRequest $request)
  {
    // get the purchase user 
    $user = Auth::user();
    try {
      $order = $this->order->place($user, $request->validated());
      $this->paymentGateway->initiate($order);
    } catch (Exception $e) {
      report($e);
      return back()->withInput()->withErrors(['carts' => $e->getMessage()]);
    }
    // return redirect()->route('payment.show',$order)
    return "Order create success";
  }
}

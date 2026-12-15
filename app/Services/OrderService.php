<?php

namespace App\Services;

use App\Models\Cart;
use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use Illuminate\Support\Facades\DB;

class OrderService
{
  public function place(User $user, array $data): Order
  {
    $shipping = $data['shipping'];
    $shippingFee = match ($data['delivery_method']) {
      'express' => 14.99,
      default => 0
    };
    return DB::transaction(function () use ($shipping, $shippingFee, $user, $data) {
      // 1. find the active cart
      $cart = $user->cart()
        ->with('cartItems')
        ->lockForUpdate()
        ->first();

      if (! $cart || $cart->cartItems->isEmpty()) {
        throw new \DomainException('Your cart is empty.');
      }

      // 2. lock the products so two buyers can't take the last stock
      $products = Product::whereIn('product_id', $cart->cartItems->pluck('product_id'))
        ->lockForUpdate()
        ->get()
        ->keyBy('product_id');

      // 3. validate every cart item first
      foreach ($cart->cartItems as $item) {
        $product = $products[$item->product_id] ?? null;

        if (! $product || ! $product->is_on_market) {
          throw new \DomainException('A product in your cart is no longer available.');
        }

        if ($product->stock_quantity < $item->quantity) {
          throw new \DomainException("{$product->name} only has {$product->stock_quantity} left.");
        }
      }

      // 4. create the order ONCE
      $order = Order::create([
        'user_id'          => $user->user_id,
        'status'           => 'pending',
        'payment_status'   => 'unpaid',
        'currency'         => 'USD',
        'subtotal'         => 0,
        'discount_amount'  => 0,
        'shipping_fee'     => $shippingFee,
        'tax_amount'       => 0,
        'total_amount'     => 0,
        'payment_method'  => $data['payment_method'],
        'shipping_name'    => $shipping['fullname'],
        'shipping_phone'   => $shipping['phone'],
        'shipping_address' => implode(', ', array_filter([
          $shipping['address_line'],
          $shipping['city'],
          $shipping['state'],
          $shipping['postal_code'],
        ])),
        'shipping_note'    => $data['shipping_note'] ?? null,
      ]);

      // 5. order lines (price snapshot) + reduce stock
      foreach ($cart->cartItems as $item) {
        $product = $products[$item->product_id];

        $order->orderProduct()->create([
          'product_id'   => $product->product_id,
          'product_name' => $product->name,
          'product_sku'  => $product->stock_quantity,
          'unit_price'   => $product->price,
          'quantity'     => $item->quantity,
          'line_total'   => round($product->price * $item->quantity, 2),
        ]);

        $product->decrement('stock_quantity', $item->quantity);
      }

      // 6. totals from the saved order lines
      $order->reCalculateTotalAmount();

      // 7. close the cart
      /**
       * @var Cart $cart
       */
      $cart->cartItems()->delete();

      return $order;
    });
  }
  public function cancel(Order $order): Order
  {
    return DB::transaction(function () use ($order) {
      if ($order->status !== 'pending') {
        throw new \DomainException('Only pending orders can be cancelled.');
      }
      foreach ($order->orderProduct as $line) {
        Product::where('product_id', $line->product_id)
          ->increment('stock_quantity', $line->quantity);
      }

      $order->update([
        'status'       => 'cancelled',
        'cancelled_at' => now(),
      ]);

      return $order;
    });
  }

  public function updateStatus(Order $order, string $status): Order
  {
    $timestamps = [
      'shipping'  => 'shipping_at',
      'delivered' => 'delivered_at',
      'cancelled' => 'cancelled_at',
    ];

    $data = ['status' => $status];

    if (isset($timestamps[$status])) {
      $data[$timestamps[$status]] = now();
    }

    $order->update($data);

    return $order;
  }

  public function markAsPaid(Order $order, ?string $reference = null): Order
  {
    $order->update([
      'payment_status'    => 'paid',
      'payment_reference' => $reference,
      'paid_at'           => now(),
    ]);

    return $order;
  }
}

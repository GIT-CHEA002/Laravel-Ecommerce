<?php

namespace App\Http\Controllers\Client;

use App\Http\Controllers\Controller;
use App\Models\Cart;
use App\Models\CartItem;
use App\Models\Product;
use App\Models\User;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CartController extends Controller
{
    // Get the logged-in user's cart, creating an empty one if needed
    private function currentCart(): Cart
    {
        $user = Auth::user();
        $cart = Cart::firstOrCreate(['user_id' => $user->user_id]);
        return $cart;
    }

    public function index()
    {
        /** @var User $user */
        $user = Auth::user();

        $cart = $user->carts()
            // ->where('is_placed', false)
            ->with('cartItem.product.productImages')
            ->first();

        return view('client.cart.index', [
            'carts'     => $cart,
            'cartItem' => $cart?->cartItem ?? collect(),
        ]);
    }

    public function store(Product $product)
    {
        $cart = $this->currentCart();

        $cartItem = CartItem::where('cart_id', $cart->cart_id)
            ->where('product_id', $product->product_id)
            ->first();
        if ($cartItem) {
            $cartItem->increment('quantity');
        } else {
            CartItem::create([
                'cart_id'    => $cart->cart_id,
                'product_id' => $product->product_id,
                'quantity'   => 1,
            ]);
        }
        return back()->with('success', 'Product added to cart.');
    }

    public function update(Request $request, CartItem $item)
    {

        abort_unless($item->cart->user_id === Auth::user()->user_id, 403);
        $validated =   $request->validate([
            'productQuantity' => [
                'required',
                'integer',
                'min:1',
                'max:' . $item->product->stock_quantity,
            ],
        ]);
        try {
            $item->update(['quantity' => $validated['productQuantity']]);
        } catch (Exception $e) {
            return back()
                ->with('error', 'Can not update product cart quantity.');
        }
        return back()->with('success', 'Cart quantity updated.');
    }
    public function destroy(CartItem $item)
    {
        $user = Auth::user();
        abort_unless($item->cart->user_id === $user->user_id, 403);

        $item->deleteOrFail();

        return back()->with('success', 'Product removed from cart.');
    }

    public function clear()
    {
        $this->currentCart()->cartItems()->delete();

        return back()->with('success', 'Cart cleared.');
    }
}

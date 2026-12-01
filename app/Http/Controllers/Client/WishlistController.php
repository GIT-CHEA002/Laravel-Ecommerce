<?php

namespace App\Http\Controllers\Client;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use Illuminate\Support\Facades\Auth;

class WishlistController extends Controller
{
  public function index()
  {
    /**
     * @var User $user
     */
    $user = Auth::user();
    $wishlist = $user
      ->wishlist()
      ->get();
    // dd($wishlist);
    return view('client.profile.wishlist.index', ['wishlist' => $wishlist]);
  }
  public function destroy() {}
  public function attach() {}
  public function toggle(Product $product)
  {
    /**
     * @var User $user
     */
    $user = Auth::user();
    $result = $user->wishlist()->toggle($product->getKey());
    $message = count($result['attached']) ?
      'Added to your wishlist.' :
      'Removed from your wishlist.';
    $wishlistIds = Auth::check() ? $user->wishlist()->pluck('products.product_id')->all() : [];
    return back()->with('success', $message);
  }
}

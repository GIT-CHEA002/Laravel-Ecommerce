<?php

namespace App\Http\Controllers\Client;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use Illuminate\Support\Facades\Auth;

class ProfileController extends Controller
{
  /**
   * Display a listing of the resource.
   */
  public function index()
  {
    /**
     * @var User  $user
     */
    $user = Auth::user();
    $recentOrder = $user->orders()
      ->latest()
      ->get(['order_number', 'created_at', 'status', 'total_amount']);
    $addresses = $user->addresses;
    return view(
      'client.profile.index',
      ['user' => $user, 'recentOrder' => $recentOrder, 'addresses' => $addresses]
    );
  }
  public function address()
  {
    $user = Auth::user();
    $addresses = $user->addresses;
    return view(
      'client.profile.address',
      ['addresses' => $addresses]
    );
  }
  public function wishlist()
  {
    /**
     * @var User $user
     */
    $user = Auth::user();
    $wishlist = $user->wishlist()->get();
    return view('client.profile.wishlist', ['wishlist' => $wishlist]);
  }
}

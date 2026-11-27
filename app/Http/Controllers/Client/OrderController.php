<?php

namespace App\Http\Controllers\Client;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class OrderController extends Controller
{
    //
    use AuthorizesRequests;
    public function index()
    {
        /**
         * @var User $user
         */
        $user = Auth::user();
        $orders = $user->orders()
            ->with('orderProduct.products')
            ->get();
        return view('client.profile.my-order', ['orders' => $orders]);
    }
    // delete order history
    public function destroy() {}
}

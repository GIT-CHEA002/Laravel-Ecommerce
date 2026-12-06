<?php

namespace App\Http\Controllers\Client;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\User;
use App\services\OrderService;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class OrderController extends Controller
{
    //
    use AuthorizesRequests;
    public function __construct(private OrderService $order)
    {
        throw new \Exception('Not implemented');
    }

    // create the order
    public function store() {
        
    }


    public function index()
    {
        /**
         * @var User $user
         */
        $user = Auth::user();
        $orders = $user->orders()
            ->with('orderProduct.products')
            ->get();
        return view('client.profile.my-order.index', ['orders' => $orders]);
    }
    public function show(Order $order)
    {
        return view('client.profile.my-order.order-detail', ['order' => $order]);
    }
    // delete order history
    public function destroy() {}
}

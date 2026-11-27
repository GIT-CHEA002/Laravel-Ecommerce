<?php

namespace App\Http\Controllers\Client;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class OrderController extends Controller
{
    //
    public function index()
    {
        /**
         * @var User $user
         */
        $user = Auth::user();
        $orders = $user->orders()
            ->with('orderProduct.products')
            ->get();
        return $orders;
        return view('admin.profile.index');
    }
}

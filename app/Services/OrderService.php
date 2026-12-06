<?php

namespace App\services;

use App\Models\Order;
use App\Models\User;
use Illuminate\Support\Facades\DB;

class OrderService
{
  public function place(User $user, array $data): Order
  {
    return DB::transaction(function () use ($user) {
     
      
    });
  }
  public function cancel() {}
  public function updateStatus() {}
}

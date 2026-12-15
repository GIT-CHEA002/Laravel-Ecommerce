<?php

namespace App\Http\Controllers\Auth;

use App\Enums\Role;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Http\Requests\auth\RegisterRequest;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rules\Email;
use Illuminate\Validation\Rules\Password;

class RegisteredUserController extends Controller
{
    public function create()
    {
        return view('auth.register');
    }
    public function store(RegisterRequest $registerRequest)
    {
        $validated = $registerRequest->validated();
        // log the user in with DB transactions
        $user = DB::transaction(function () use ($validated) {
            $user = User::create([
                'first_name' => $validated['firstname'],
                'last_name' => $validated['lastname'],
                'email' => $validated['email'],
                'password' => $validated['password'],
                'role_id' => 2
            ]);
            return $user;
        });
        Auth::login($user);
        $landing = $registerRequest->user()->isAdmin() ? route('admin.dashboard') : route('client.home');
        return redirect()->intended($landing);
    }
}

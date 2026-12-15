<?php

namespace App\Http\Controllers\Auth;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Http\Requests\auth\LoginRequest;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rules\Email;
use Illuminate\Validation\Rules\Password;
use Illuminate\Validation\ValidationException;

class SessionController extends Controller
{
    //
    public function create()
    {
        return view('auth.login');
    }
    public function store(LoginRequest $loginRequest)
    {
        $validated = $loginRequest->validated();
        if (!Auth::attempt($validated)) {
            throw ValidationException::withMessages([
                'email' => 'These credentials do not match our records.',
            ]);
        }
        $loginRequest->session()->regenerate();
        $landing = $loginRequest->user()->isAdmin() ? route('admin.dashboard') : route('client.home');
        return redirect()->intended($landing);
    }
    public function destroy(Request $request)
    {
        $isAdmin = $request->user()?->isAdmin() ?? false;
        Auth::guard('web')->logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        if ($isAdmin) {
            return redirect()->route('auth.login');
        } else {
            return redirect('/');
        }
    }
}

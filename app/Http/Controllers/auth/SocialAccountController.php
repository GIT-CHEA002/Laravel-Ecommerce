<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Exception;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Laravel\Socialite\Facades\Socialite;

class SocialAccountController extends Controller
{
    public function redirect(String $provider)
    {
        $this->ensureSupported($provider);
        try {
            $driver = Socialite::driver($provider);
            if ($provider == 'google') {
                /** @var \Laravel\Socialite\Two\GoogleProvider $driver */
                $driver->with(['prompt' => 'select_account']);
            }
            return $driver->redirect();
        } catch (Exception $e) {
            report($e);
            abort(404);
        }
    }

    public function callback(String $provider): RedirectResponse
    {
        $this->ensureSupported($provider);
        try {
            $socialUser = Socialite::driver($provider)->user();
        } catch (Exception $e) {
            report($e);
            return $this->fail('Login failed. Please Try again');
        }
        if (! $socialUser->getEmail()) {
            return $this->fail('We could not get your email. please allow email access or use another methods.');
        }

        // 1. already links (mean account already use) : find its user
        $user = User::whereHas('socialAccount', function ($query) use ($provider, $socialUser) {
            $query->where('provider', $provider)
                ->where('provider_id', $socialUser->getId());
        })->first();

        if (!$user) {
            $user = DB::transaction(function () use ($provider, $socialUser) {
                // get only 2 word of name : like chhun sokchea -> namepart = chhun + sokchea
                $fullName = $socialUser->getName() ?? $socialUser->getNickname() ?? 'Unknown Name';
                $nameParts = explode(' ', trim($fullName), 2);

                // 2. Same email : use that user
                $user = User::where('email', $socialUser->getEmail())->first();

                // 3. if don't have, create one
                if (!$user) {
                    $user = User::create([
                        'first_name' => $socialUser->user['given_name'] ?? $nameParts[0],
                        'last_name' => $socialUser->user['family_name'] ?? ($nameParts[1] ?? ''),
                        'email' => $socialUser->getEmail(),
                        'avatar' => $socialUser->getAvatar(),
                        'password' => $socialUser,
                        'email_verified_at' => now()
                    ]);
                }
                // link social account (for both case 2 and 3)
                $user->socialAccount()->updateOrCreate(
                    ['provider' => $provider],
                    [
                        'provider_id' => $socialUser->getId(),
                        'email' => $socialUser->getEmail(),
                        'avatar' => $socialUser->getAvatar(),
                    ]
                );
                return $user;
            });
        }
        // loged the user in 
        Auth::login($user, remember: true);
        request()
            ->session()
            ->regenerate();
        return redirect()
            ->intended('/');
    }
    // check if the service register or not
    private function ensureSupported(String $provider): void
    {
        abort_unless(config("services.{$provider}.login") === true, 404);
    }
    private function fail(String $message): RedirectResponse
    {
        return redirect()
            ->route('auth.login')
            ->with('error', $message);
    }
}

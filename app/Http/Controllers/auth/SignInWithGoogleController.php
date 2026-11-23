<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Exception;
use Illuminate\Support\Facades\Auth;
use Laravel\Socialite\Socialite;

class SignInWithGoogleController extends Controller
{
  // if there are more account of social just duplicate and use as dynamically 
  public function redirect()
  {
    try {
      /** @var \Laravel\Socialite\Two\GoogleProvider $driver */
      $driver = Socialite::driver('google');
      return $driver->with(['prompt' => 'select_account'])->redirect();
    } catch (Exception $e) {
      report($e);
      abort(404);
    }
  }
  public function callback()
  {


    $googleUser = null;
    try {
      // slient the warning
      /**
       * @var \Laravel\Socialite\Two\User $googleUser
       */
      $googleUser = Socialite::driver('google')->user();
    } catch (Exception $e) {
      report($e);
      exit;
    }

    // if find exist email , just merge them and if not register new
    $user = User::where('google_id', $googleUser->getId())
      ->orWhere('email', $googleUser->getEmail())
      ->first();
    if ($user) {
      $user->update([
        'google_id' => $googleUser->getId(),
        'avatar' => $googleUser->getAvatar()
      ]);
    } else {

      $user = User::create([
        'first_name' => $googleUser->user['given_name'] ?? 'Jonh',
        'last_name' => $googleUser->user['family_name'],
        'google_id' => $googleUser->getId(),
        'email' => $googleUser->getEmail(),
        'avatar' => $googleUser->getAvatar(),
        'password' => null,
        'email_verified_at' => now()
      ]);
    }
    Auth::login($user, remember: true);
    request()->session()->regenerate(); // regenerate remember token
    return redirect()
      ->intended('/');
  }
}

<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Exception;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;

class ChangePasswordController extends Controller
{
  use AuthorizesRequests;

  public function edit(Request $request)
  {
    $view = $request->user()->isAdmin()
      ? 'admin.profile.change-password'
      : 'auth.reset-password';

    // Users who registered with Google/GitHub have password = null,
    // so $hasPassword will be false for them.
    return view($view, [
      'hasPassword' => $request->user()->password !== null,
    ]);
  }

  public function update(Request $request)
  {
    $hasPassword = $request->user()->password !== null;
    $rules = [
      'new_password' => ['required', 'confirmed', Password::defaults()],
    ];

    // For a social user, "current_password" would always fail
    // because there is nothing to compare with.
    if ($hasPassword) {
      $rules['old_password'] = ['required', 'current_password'];
    }

    // CHANGED: validate with $rules instead of the fixed array.
    $attributes = $request->validate($rules);

    try {
      // remove Hash::make() here, or the password gets hashed twice
      // and login will fail.
      $request->user()->update([
        'password' => Hash::make($attributes['new_password'])
      ]);

      $redirect =  $request->user()->isAdmin()
        ? 'admin.profile.index'
        : 'client.profile.index';

      return redirect()
        ->route($redirect)
        // CHANGED: message depends on whether it was a first-time set or a change.
        ->with('success', $hasPassword ? 'Password update successfull' : 'Password set successfully');
    } catch (Exception $e) {
      report($e);
      return back()
        ->with('error', 'Can not update current password');
    }
  }
}

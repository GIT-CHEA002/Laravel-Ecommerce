<?php

namespace App\Http\Controllers\Client;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\UserAddress;
use Exception;
use Illuminate\Database\QueryException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class AddressController extends Controller
{
  /**
   * Display a listing of the resource.
   */
  public function index()
  {
    /**
     * @var User $user
     */
    $user = Auth::user();

    $addresses = $user
      ->addresses()
      ->orderByDesc('is_default')
      ->latest()
      ->get();

    return view(
      'client.profile.address.index',
      ['addresses' => $addresses]
    );
  }

  public function create()
  {
    return view('client.profile.address.create');
  }

  public function store(Request $request)
  {
    $validated = $request->validate([
      'address_line'  => ['required', 'string', 'min:10', 'max:255'],
      'address_phone' => ['nullable', 'string', 'max:20'],
      'city'          => ['required', 'string', 'min:3', 'max:100'],
      'postal_code'   => ['nullable', 'string', 'max:20'],
      'is_default'    => ['sometimes', 'boolean'],
      'address_type' => ['nullable', 'string']
    ]);
    unset($validated['is_default']);
    $user = Auth::user();

    try {
      DB::transaction(function () use ($user, $validated, $request) {
        /**
         * @var User $user
         */
        $is_default = $request->boolean('is_default') || !$user->addresses()->exists();

        if ($is_default) {
          $user->addresses()
            ->where('is_default', true)
            ->update(['is_default' => false]);
        }

        $user->addresses()
          ->create([
            'address_line' => $validated['address_line'],
            'city'         => $validated['city'],
            'postal_code'  => $validated['postal_code'],
            'is_default'   => $is_default,
            'address_type' => $validated['address_type'],
            'address_phone' => $validated['address_phone']
          ]);
      });

      return redirect()
        ->route('profile.address')
        ->with('success', 'Address add successfully');
    } catch (Exception $e) {
      return back()
        ->with('error', 'Fail to create new address');
    }
  }

  public function edit(UserAddress $address)
  {
    return view('client.profile.address.edit', ['address' => $address]);
  }

  public function update(Request $request, UserAddress $address)
  {
    $validated = $request->validate([
      'address_line'  => ['required', 'string', 'min:10', 'max:255'],
      'address_phone' => ['nullable', 'string', 'max:20'],
      'city'          => ['required', 'string', 'min:3', 'max:100'],
      'postal_code'   => ['nullable', 'string', 'max:20'],
      'is_default'    => ['sometimes', 'boolean'],
      'address_type'  => ['nullable', 'string']
    ]);
    unset($validated['is_default']);
    $user = Auth::user();

    try {
      DB::transaction(function () use ($address, $user, $validated, $request) {
        /**
         * @var User $user
         */
        $is_default = $request->boolean('is_default') || !$user->addresses()->exists();

        if ($is_default) {
          $user->addresses()
            ->where('is_default', true)
            ->update(['is_default' => false]);
        }

        $address->updateOrFail([
          'address_line' => $validated['address_line'],
          'city'         => $validated['city'],
          'postal_code'  => $validated['postal_code'],
          'is_default'   => $is_default,
          'address_phone' => $validated['address_phone'],
          'address_type' => $validated['address_type']
        ]);
      });

      return redirect()
        ->route('profile.address')
        ->with('success', 'Address update successfully');
    } catch (Exception $e) {
      return back()
        ->with('error', 'Fail to update new address');
    }
  }

  public function destroy(UserAddress $address)
  {
    abort_unless($address->user_id === Auth::id(), 403);

    if ($address->is_default) {
      return back()->with(
        'error',
        'You cannot delete this address because it is your default. Please set another address as default first.'
      );
    }

    try {
      $address->delete();
    } catch (QueryException $e) {
      report($e);

      return back()->with('error', 'Cannot delete this address.');
    }

    return redirect()
      ->route('profile.address')
      ->with('success', 'Address deleted successfully.');
  }
}

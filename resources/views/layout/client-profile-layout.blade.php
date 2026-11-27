@php
  $links = [
    [
      'href' => route('profile'),
      'icon' => 'user', // or 'user-circle' (for a single user profile)
      'name' => 'Profile',
      'active' => request()->is('client/profile*'),
    ],
    [
      'href' => route('order'),
      'icon' => 'shopping-bag', // or 'archive-box' / 'clipboard-document-list'
      'name' => 'My Orders',
      'active' => request()->is('client/order*'),
    ],
    [
      'href' => route('profile'),
      'icon' => 'map-pin', // or 'home'
      'name' => 'Address',
      'active' => request()->is('client/address*'),
    ],
    [
      'href' => route('profile'),
      'icon' => 'heart', // or 'bookmark'
      'name' => 'Wishlist',
      'active' => request()->is('client/wishlist*'),
    ],
    [
      'href' => route('profile'),
      'icon' => 'cog-6-tooth', // standard Heroicon v2 settings gear
      'name' => 'Setting',
      'active' => request()->is('client/settings*'),
    ],
  ];
@endphp
@extends('layout.client-layout')

@section('content')
  <div class="min-h-screen default-padding flex justify-between items-start gap-6">
    {{-- profile sidebars --}}
    <aside class="w-60 shrink-0 bg-indigo-50 shadow-sm rounded-md h-full p-3 flex flex-col justify-start ">
      {{-- brand --}}
      <div class="mt-2">
        <div class="flex justify-center ">
          <img src="{{'https://placehold.co/100x100?text=No+Image'}}" alt="{{ $user->first_name }}"
            class="w-12 h-12 rounded-md border border-indigo-700 border-spacing-1 object-cover ">
        </div>
        <div class="text-center py-2 border-b border-slate-600 border-opacity-70">
          <h1 class=" capitalize tracking-wide font-semibold">
            {{ $user->first_name }} {{ $user->last_name }}
          </h1>
        </div>
      </div>

      {{-- links --}}
      <div class="py-2 space-y-4 block flex-1">
        @foreach ($links as $link)
          <x-links.link-tab class=" uppercase" href="{{ $link['href'] }}" name="{{$link['name']}}"
            active="{{ $link['active'] }}" icon="{{ $link['icon'] }}" />
        @endforeach
      </div>

      {{-- logout button --}}
      <div class=" py-3  border-t border-slate-600 border-opacity-70 ">
        <div x-data="{isLogoutDialog : false}">
          <button type="button" @click="isLogoutDialog = true"
            class=" w-full flex items-center text-sm tracking-wide gap-2 font-medium px-2 md:px-4 lg:px-6 py-1.5 rounded-md text-red-700 dark:text-red-500 hover:bg-red-700 dark:hover:bg-red-500 hover:text-white/90 dark:hover:text-white/90 hover:scale-[1.01] hover:shadow-sm transition duration-300">
            <x-heroicon-o-arrow-right-start-on-rectangle class="w-5 h-5" />
            <span>Logout</span>
          </button>
          <template x-teleport="body">
            <x-shared.confirm-dialog show="isLogoutDialog" title="Confirm Logout"
              message="You need to be sign in again after log out ? " action="{{ route('auth.logout') }}"
              confirmText="Log Out" />
          </template>
        </div>
      </div>
    </aside>
    <div class="p-3 grow rounded-md">
      @yield('profile-content')
    </div>
  </div>
@endsection
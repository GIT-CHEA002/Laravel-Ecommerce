@php
  $links = [
    [
      'href' => route('profile.index'),
      'icon' => 'user', // or 'user-circle' (for a single user profile)
      'name' => 'Profile',
      'active' => request()->is('client/profile'),
    ],
    [
      'href' => route('profile.order'),
      'icon' => 'shopping-bag', // or 'archive-box' / 'clipboard-document-list'
      'name' => 'My Orders',
      'active' => request()->is('client/profile/order*'),
    ],
    [
      'href' => route('profile.address'),
      'icon' => 'map-pin', // or 'home'
      'name' => 'Address',
      'active' => request()->is('client/profile/address*'),
    ],
    [
      'href' => route('profile.wishlist'),
      'icon' => 'heart', // or 'bookmark'
      'name' => 'Wishlist',
      'active' => request()->is('client/profile/wishlist*'),
    ],
  ];
@endphp
@extends('layout.client-layout')

@section('content')
  <div class="min-h-[90vh] default-padding flex items-start gap-6">
    {{-- profile sidebars --}}
    <aside class="w-52 hidden md:flex border shrink-0 flex-col justify-start sticky top-20 h-[calc(100vh-6rem)] overflow-y-auto
                  bg-indigo-50 dark:bg-slate-800 shadow-sm rounded-md p-3 ">
      {{-- brand --}}
      <div class="mt-2">
        <div class="flex justify-center ">
          <img src="{{'https://placehold.co/100x100?text=No+Image'}}" alt="{{ auth()->user()->first_name }}"
            class="w-12 h-12 rounded-md border border-indigo-700 border-spacing-1 object-cover ">
        </div>
        <div class="text-center py-2 border-b border-slate-600 border-opacity-70">
          <h1 class=" capitalize tracking-wide font-semibold">
            {{auth()->user()->first_name }} {{auth()->user()->last_name }}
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
    {{-- content section --}}
    <div class="grow rounded-md min-w-0">
      @yield('profile-content')
    </div>
  </div>
@endsection
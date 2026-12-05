@extends('layout.client-profile-layout')

@section('title', 'Profile - Wishlist')
@section('favicon', asset('images/favicons/register.png'))

@section('profile-content')
  <div class="h-full rounded-md sm:ps-4">
    <div class="flex justify-between items-center border-b-2 pb-2 ">
      <div class="block">
        <x-shared.section-header>My Wishlist</x-shared.section-header>
        <p class="tracking-wide text-base ">{{ $wishlist->count() }} items saved for later
        </p>
      </div>
      <x-button.primary-button href="{{ route('product.index') }}">
        <x-heroicon-s-heart class="w-4 h-4 " />
        <span>Find more wish items</span>
      </x-button.primary-button>
    </div>
    <div class="grid grid-cols-3 gap-8 pt-6">
      @foreach ($wishlist as $product)
        @include('client.profile.wishlist.wishlist-card', ['badgeTag' => 'low'])
      @endforeach
    </div>
  </div>
@endsection
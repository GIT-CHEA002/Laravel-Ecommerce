@extends('layout.client-profile-layout')

@section('title', 'Profile')
@section('favicon', asset('images/favicons/register.png'))

@section('profile-content')
  <div class="h-full rounded-md sm:ps-4">
    <div class="flex justify-between items-center">
      <div class="block">
        <x-shared.section-header>Save Address</x-shared.section-header>
        <p class="tracking-wide text-base ">Welcome back to your dashboard. Here's an overview of your recent activity.
        </p>
      </div>
      <x-button.primary-button href="{{ route('profile.address.create') }}">
        <x-heroicon-s-plus class="w-4 h-4 " />
        <span>Add New Address</span>
      </x-button.primary-button>
    </div>
    <div class="grid grid-cols-2 gap-6 auto-rows-auto mt-3">
      @foreach ($addresses as $address)
        @include('client.profile.address.address-card')
      @endforeach
    </div>

  </div>
@endsection
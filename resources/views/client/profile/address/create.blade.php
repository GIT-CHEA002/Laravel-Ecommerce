@extends('layout.client-profile-layout')

@section('title', 'Profile')
@section('favicon', asset('images/favicons/register.png'))
@php
  $breadcrumpLink = [
    ['label' => 'Address', 'url' => route('profile.address')],
    ['label' => 'Create'],
  ];
@endphp
@section('profile-content')
  <div class="h-full rounded-md sm:ps-4">
    <x-shared.breadcrumb :items="$breadcrumpLink" />
    <div class="flex justify-between items-center">
      <div class="block">
        <x-shared.section-header>Add New Address</x-shared.section-header>
        <p class="tracking-wide text-base">create new delivery address for easy way of purchase
        </p>
      </div>
    </div>
    <div class="">
      <x-form.form method="POST" action="{{ route('profile.address.store') }}" class="space-y-4 pt-4">
        <x-form.field name="address_line" label="Address Line" placeholder="371 Solar Street..." is-text-area />
        <div class="flex justify-between items-start  gap-4">
          <x-form.field name="address_phone" label="Phone" type="tel" placeholder="012 345 678..." class="flex-1" />
          <x-form.field name="city" label="City" placeholder="Phnom Penh..." class="flex-1" />
        </div>
        <div class="flex items-start justify-between gap-4">
          <x-form.field name="postal_code" label="Postal Code" placeholder="12000..." class="flex-1" />
          <x-form.field name="address_type" label="Address Type" placeholder="home, office..." class="flex-1" />
        </div>
        <x-form.checkbox name="is_default" label="Set as default address" value="1" :checked="(bool) old('default', false)" />


        <div class="text-end flex justify-end">
          <div class="w-1/4 ">
            <x-form.button class="rounded-md capitalize">Add New Product</x-form.button>
          </div>
        </div>
      </x-form.form>
    </div>
  </div>
@endsection
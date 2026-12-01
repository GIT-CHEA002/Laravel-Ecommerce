@extends('layout.client-profile-layout')

@section('title', 'Profile - My orders')
@section('favicon', asset('images/favicons/register.png'))

@php
  $breadcrumpLink = [
    ['label' => 'My order', 'url' => route('profile.order')],
    ['label' => $order->order_number],
  ];
@endphp
@section('profile-content')

  <div class="ps-4 grow rounded-md h-full text-gray-900 dark:text-gray-100">
    <x-shared.breadcrumb :items="$breadcrumpLink" />
    <div class="flex justify-between items-center">
      <div class="block">
        <x-shared.section-header>Your Recent Order</x-shared.section-header>
        <p class="tracking-wide text-base ">
          Review your order and place another one.
        </p>
      </div>
      <x-button.primary-button href="#">Buy Again</x-button.primary-button>
    </div>
    <div class="p-4 bg-white rounded-md mt-6">
      <div class="flex  justify-between items-center">
        <x-shared.section-header class="tracking-wide">Items in This Shipment</x-shared.section-header>
        <span class="text-sm tracking-wide font-medium">SKU Records: 3</span>
      </div>
    </div>

  </div>

@endsection
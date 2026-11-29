@extends('layout.client-profile-layout')

@section('title', 'Profile - My orders')
@section('favicon', asset('images/favicons/register.png'))

@section('profile-content')
  <div class="ps-4 grow rounded-md h-full text-gray-900 dark:text-gray-100">
    <h1 class="tracking-wide font-medium">Hello, {{ auth()->user()->first_name }}</h1>
    <p class="tracking-wide text-gray-600 dark:text-gray-400">
      Review your order and place another one
    </p>
    {{-- order card --}}
    <div class="space-y-4">
      @foreach ($orders as $order)
        <div
          class="border mt-2 rounded-md overflow-hidden border-indigo-200 bg-white dark:bg-slate-900 dark:border-indigo-500/30">
          <div class="p-4">
            {{-- header --}}
            <div class="flex justify-between items-start border-b border-gray-200 dark:border-gray-700">
              <div class="flex-1 pb-2">
                <h1 class="text-base tracking-wide text-gray-700 dark:text-gray-300">Order : #{{ $order->order_number }}
                </h1>
                <h2 class="text-base tracking-wide font-semibold text-gray-900 dark:text-white">Place on :
                  {{ $order->created_at->format('D d M Y') }}
                </h2>
                {{-- order product --}}
                @php
                  $orderProduct = $order->orderProduct;
                  // dd($orderProduct->first()?->productImages?->first()?->image_url);
                @endphp
                <div class="flex justify-start items-center gap-4 mt-1">
                  @foreach ($order->orderProduct as $line)
                    <img
                      src="{{ $line->products?->productImages?->first()?->image_url ?? 'https://placehold.co/200x200?text=No+Image' }}"
                      alt="{{ $line->product_name }}" title="{{ $line->product_name }} x{{ $line->quantity }}"
                      class="w-16 h-16 rounded-md border border-gray-200 dark:border-gray-700">
                  @endforeach
                </div>
              </div>
              <x-shared.badge-tag>Delivered</x-shared.badge-tag>
            </div>

            {{-- footer --}}
            <div class="flex justify-between items-center mt-4">
              <div>
                <h1 class="tracking-wide text-sm font-medium capitalize text-gray-600 dark:text-gray-400">Total amount</h1>
                <h1 class="text-lg font-bold tracking-wide text-gray-900 dark:text-white">$
                  {{ number_format($order->total_amount, 2) }}
                </h1>
              </div>
              {{-- through order --}}
              <x-button.tertiary-button href="{{ route('profile.order.show', $order) }}">
                Order
                Details
              </x-button.tertiary-button>
            </div>
          </div>
        </div>
      @endforeach
    </div>
  </div>
@endsection
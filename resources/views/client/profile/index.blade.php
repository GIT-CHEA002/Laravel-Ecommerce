@extends('layout.client-profile-layout')

@section('title', 'Profile')
@section('favicon', asset('images/favicons/register.png'))

@section('profile-content')
  <div class="h-full rounded-md sm:ps-4">
    <h1 class="font-medium tracking-wide">Hello, {{ $user->first_name }}</h1>
    <p class="tracking-wide">Welcome back to your dashboard. Here's an overview of your recent activity.</p>

    {{-- table and title --}}
    <div class="mt-4 h-fit rounded-md pb-4 shadow-md dark:bg-slate-800 border">
      {{-- title section --}}
      <div class="flex items-center justify-between p-4">
        <span class="text-xl font-bold">Recent Orders</span>
        <a href="{{ route('profile.order') }}"
          class="text-sm font-bold capitalize tracking-wide text-indigo-700 dark:text-indigo-500">
          view all
        </a>
      </div>

      {{-- table section --}}
      @if ($recentOrder != null)
        <div class=" overflow-x-auto">
          <table class="w-full text-left text-sm dark:text-white text-nowrap">
            <thead class="border-y border-slate-400 bg-indigo-100 text-xs uppercase tracking-wide dark:bg-slate-700">
              <tr class="font-light">
                @foreach (['Order Number', 'Date', 'Status', 'Total', 'Action'] as $heading)
                  <th class="px-3 py-2">{{ $heading }}</th>
                @endforeach
              </tr>
            </thead>

            {{-- display the real data of some order --}}
            <tbody class="divide-y">
              @foreach ($recentOrder as $order)
                @php
                  $badge = match ($order->status) {
                    'pending' => ['bg-red-100', 'text-red-600'],
                    'processing' => ['bg-blue-100', 'text-blue-600'],
                    'shipping' => ['bg-amber-100', 'text-amber-600'],
                    'delivered' => ['bg-green-100', 'text-green-600'],
                    'cancelled' => ['bg-gray-100', 'text-gray-600'],
                    'refunded' => ['bg-purple-100', 'text-purple-600'],
                    default => ['bg-gray-100', 'text-gray-500'],
                  };
                @endphp
                <tr>
                  <td class="px-3 py-2">{{ $order->order_number }}</td>
                  <td class="px-3 py-2">{{ $order->created_at->format('d-M-Y') }}</td>
                  <td class="px-3 py-2">
                    <x-shared.badge-tag :bgColor="$badge[0]" :textColor="$badge[1]">
                      {{ ucfirst($order->status ?? 'unknown') }}
                    </x-shared.badge-tag>
                  </td>
                  <td class="px-3 py-2">$ {{ number_format($order->total_amount, 2) }}</td>
                  <td class="px-3 py-2">
                    <x-heroicon-o-eye class="h-5 w-5 text-indigo-700 dark:text-indigo-500" />
                  </td>
                </tr>
              @endforeach
            </tbody>
          </table>
        </div>
      @else
        <h1 class="text-lg font-semibold tracking-wide">You haven't purchase an order yet</h1>
      @endif
    </div>
    <div class="mt-4 block space-y-4 sm:space-y-0 sm:flex items-stretch justify-between gap-4">
      {{-- default address --}}
      <div class="flex-1 rounded-md border p-4 shadow-md dark:bg-slate-800">
        <div class="flex items-center justify-between border-b py-3">
          <x-shared.section-header class="flex items-center">
            <x-heroicon-o-map-pin class="h-6 w-6 text-indigo-700 dark:text-indigo-500" />
            <span class="ps-2 text-lg font-normal">Default Address</span>
          </x-shared.section-header>
        </div>

        <div class="mt-2 block space-y-4 md:space-y-0 md:flex justify-between gap-4">
          <div class="flex-1 rounded-md bg-white px-3 py-2 shadow-sm dark:bg-slate-700">
            <h1 class="text-base font-semibold tracking-wide underline underline-offset-2">Shipping</h1>
            <p class="text-sm tracking-wide py-1">{{ $addresses->first()->address_line }}</p>
          </div>
          <div class="flex-1 rounded-md bg-white px-3 py-2 shadow-sm dark:bg-slate-700">
            <h1 class="text-base font-semibold tracking-wide underline underline-offset-2">Billings</h1>
            <p class="text-sm tracking-wide py-1">{{ $addresses->last()->address_line }}</p>
          </div>
        </div>
      </div>
      {{-- quick actions --}}
      <div class="flex-1 rounded-md border p-4 shadow-md dark:bg-slate-800">
        <div class="flex items-center justify-between border-b py-3">
          <x-shared.section-header class="flex items-center">
            <x-heroicon-o-bolt class="h-6 w-6 text-indigo-700 dark:text-indigo-500" />
            <span class="ps-2 text-lg font-normal">Quick Actions</span>
          </x-shared.section-header>
        </div>
        @php
          $quickActions = [
            [
              'href' => route('profile.wishlist'),
              'icon' => 'heart',
              'label' => 'View Wishlist'
            ],
            [
              'href' => route('profile.index'),
              'icon' => 'cog-6-tooth',
              'label' => 'Account Settings'
            ],
            [
              'href' => '#',
              'icon' => 'credit-card',
              'label' => 'Payment Methods'
            ],
            [
              'href' => '#',
              'icon' => 'lifebuoy',
              'label' => 'Contact Support'
            ],
          ];
        @endphp
        <div class="mt-2 grid grid-cols-1 md:grid-cols-2 gap-4">
          @foreach ($quickActions as $link)
            <x-button.primary-button href="{{ $link['href'] }}">
              <x-dynamic-component :component="'heroicon-o-' . $link['icon']" class="w-4 h-4" />
              <span>{{ $link['label'] }}</span>
            </x-button.primary-button>
          @endforeach
        </div>
      </div>
    </div>
  </div>
@endsection
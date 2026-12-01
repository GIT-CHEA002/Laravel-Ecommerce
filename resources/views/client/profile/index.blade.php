@extends('layout.client-profile-layout')

@section('title', 'Profile')
@section('favicon', asset('images/favicons/register.png'))

@section('profile-content')
  <div class="h-full rounded-md sm:ps-4">
    <h1 class="font-medium tracking-wide text-lg">Hello, {{ auth()->user()->first_name }} {{ auth()->user()->last_name }}
    </h1>
    <p class="tracking-wide">Welcome back to your dashboard. Here's an overview of your recent activity.</p>
    <div class="mt-4 h-fit rounded-md pb-4 shadow-md dark:bg-slate-800 border">
      {{-- title section --}}
      <div class="flex items-center justify-between p-4">
        <span class="text-xl font-bold">Recent Orders</span>
        @unless ($recentOrder->isEmpty())
          <a href="{{ route('profile.order') }}"
            class="text-sm font-bold capitalize tracking-wide text-indigo-700 dark:text-indigo-500">
            view all
          </a>
        @endunless
      </div>
      {{-- table section --}}
      @php
        $badgeColors = [
          'pending' => ['bg-red-100', 'text-red-600'],
          'processing' => ['bg-blue-100', 'text-blue-600'],
          'shipping' => ['bg-amber-100', 'text-amber-600'],
          'delivered' => ['bg-green-100', 'text-green-600'],
          'cancelled' => ['bg-gray-100', 'text-gray-600'],
          'refunded' => ['bg-purple-100', 'text-purple-600'],
        ];
      @endphp
      @if ($recentOrder->isNotEmpty())
        <div class="overflow-x-auto">
          <table class="w-full text-left text-sm text-nowrap dark:text-white">
            <thead class="border-y border-slate-400 bg-indigo-100 text-xs uppercase tracking-wide dark:bg-slate-700">
              <tr class="font-light">
                @foreach (['Order Number', 'Date', 'Status', 'Total', 'Action'] as $heading)
                  <th class="px-3 py-2">{{ $heading }}</th>
                @endforeach
              </tr>
            </thead>
            <tbody class="divide-y">
              @foreach ($recentOrder as $order)
                @php
                  [$bgColor, $textColor] = $badgeColors[$order->status] ?? ['bg-gray-100', 'text-gray-500'];
                @endphp
                <tr>
                  <td class="px-3 py-2">{{ $order->order_number }}</td>
                  <td class="px-3 py-2">{{ $order->created_at->format('d-M-Y') }}</td>
                  <td class="px-3 py-2">
                    <x-shared.badge-tag :bgColor="$bgColor" :textColor="$textColor">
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
        <p class="pt-4 text-center text-sm tracking-wide border-t animate-pulse">You haven't placed any orders yet.</p>
      @endif
    </div>
    <div class="mt-6 block space-y-4 sm:space-y-0 sm:flex items-stretch justify-between gap-4">
      {{-- default address --}}
      <div class="flex-1 rounded-md border p-4 shadow-md dark:bg-slate-800">
        <div class="flex items-center justify-between border-b py-3">
          <x-shared.section-header class="flex items-center">
            <x-heroicon-o-map-pin class="h-6 w-6 text-indigo-700 dark:text-indigo-500" />
            <span class="ps-2 text-lg font-normal">Default Address</span>
          </x-shared.section-header>
        </div>
        <div class="mt-2 block space-y-4 md:space-y-0 md:flex justify-between gap-4">
          @forelse ($addresses as $address)
            <div class="flex-1 rounded-md bg-white p-3 shadow-sm dark:bg-slate-700">
              <h1 class="text-base font-semibold tracking-wide capitalize">{{$address->address_type}}</h1>
              <p class="text-sm tracking-wide py-1">{{ $address?->address_line }}</p>
              <p class="text-sm tracking-wide py-1">{{ $address?->address_phone }}</p>
            </div>
          @empty
            <div class="flex-1 pt-8">
              <p class="text-center text-sm tracking-wide animate-pulse">
                You haven't set your address yet.
              </p>
              <div class="mt-3 flex justify-end">
                <x-links.tertiary-link href="{{ route('profile.address.create') }}">
                  Add address
                </x-links.tertiary-link>
              </div>
            </div>
          @endforelse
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
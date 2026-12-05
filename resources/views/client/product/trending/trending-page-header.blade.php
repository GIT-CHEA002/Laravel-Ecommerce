@php
  $breadcrumpLink = [
    ['label' => 'Home', 'url' => route('client.home')],
    ['label' => 'Shop'],
  ];
@endphp

<x-shared.breadcrumb :items="$breadcrumpLink" />
<div class=" block md:flex justify-between  items-center border-b-2 border-indigo-700 dark:border-indigo-500 ">
  <div class="flex-1">
    <x-shared.section-header class="my-2">Trending Now & Hot Releases</x-shared.section-header>
    <x-shared.intro-text>
      Explore the most coveted workspace gear, audio engineering essentials, and viral tech accessories moving fast
      today.
    </x-shared.intro-text>
  </div>
</div>
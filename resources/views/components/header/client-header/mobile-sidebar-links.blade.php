@php
  $isProfileActive = request()->is('client/profile*');
@endphp
@props(['links', 'profileLinks'])
<div x-show="isSidebarOpen" x-transition:enter="transform transition ease-out duration-300"
  x-transition:enter-start="translate-x-full" x-transition:enter-end="translate-x-0"
  x-transition:leave="transform transition ease-in duration-300" x-transition:leave-start="translate-x-0"
  x-transition:leave-end="translate-x-full"
  class=" fixed right-0 top-0 h-screen overflow-scroll [&::-webkit-scrollbar]:hidden w-[300px] bg-white dark:bg-slate-900 z-50 shadow-xl border-l flex flex-col">
  {{-- header --}}
  <div class="flex px-4 py-4 sm:px-8 md:px-12 md:py-6 border-b mt-1 justify-between items-center">
    <a href="/" class="inline-flex items-center gap-2 text-sm font-extrabold
                   capitalize tracking-widest text-indigo-700
                   dark:text-indigo-500 md:text-base lg:text-lg">
      LaraStore
    </a>
    {{-- dispose btn --}}
    <button @click="isSidebarOpen = !isSidebarOpen" class="text-indigo-700 dark:text-indigo-500 font-bold">
      <x-heroicon-o-x-mark class="w-6 h-6 font-bold" />
    </button>
  </div>
  <div class="grow flex flex-col justify-between py-4 px-4 ">
    <div class="space-y-2">
      <div class="py-0.5 space-y-4">
        @foreach ($links as $link)
          <x-header.client-header.nav-link-mobile href="{{ $link['href'] }}" icon="{{$link['icon']}}"
            name="{{ $link['name'] }}" :active="$link['active']" />
        @endforeach
      </div>

      <div x-data="{ isProfileOpen: false }" @click.outside="isProfileOpen = false" class="relative">
        <button type="button" @click="isProfileOpen = !isProfileOpen" :aria-expanded="isProfileOpen" class="cursor-pointer flex justify-between w-full items-center gap-2 rounded capitalize text-xs sm:text-sm md:text-sm py-3 px-2 font-semibold tracking-wide leading-none transition-all ease-in-out
           hover:text-indigo-700/90 hover:bg-indigo-50 dark:hover:bg-white/5
           hover:border-l-2 hover:border-indigo-700 dark:hover:border-indigo-500 dark:hover:text-indigo-500/90" :class="(isProfileOpen || @js($isProfileActive))
      ? 'border-l-2 text-indigo-700 bg-indigo-50 dark:bg-white/5 dark:text-indigo-500 border-indigo-700 dark:border-indigo-500'
      : ''">

          <span class="text-xs tracking-wide">Profile</span>
          <x-heroicon-o-chevron-down x-show="!isProfileOpen" class="h-5 w-5" />
          <x-heroicon-o-chevron-up x-show="isProfileOpen" x-cloak class="h-5 w-5" />
        </button>

        <div x-show="isProfileOpen" x-cloak x-transition:enter="transition ease-out duration-200"
          x-transition:enter-start="opacity-0 -translate-y-2" x-transition:enter-end="opacity-100 translate-y-0"
          x-transition:leave="transition ease-in duration-150" x-transition:leave-start="opacity-100 translate-y-0"
          x-transition:leave-end="opacity-0 -translate-y-2" class="absolute right-0 top-full z-50 mt-2  space-y-3 rounded-lg border border-indigo-200
           bg-white p-4 shadow-lg intro-text-color w-full
           dark:border-slate-700 dark:bg-slate-800">
          @foreach ($profileLinks as $link)
            <x-header.client-header.nav-link-mobile href="{{ $link['href'] }}" icon="{{ $link['icon'] }}"
              name="{{ $link['name'] }}" :active="$link['active']" />
          @endforeach
        </div>
      </div>
    </div>

    <div class="flex gap-4 items-center">
      <x-shared.toggle-theme class="flex-1 bg-transparent rounded-full" />
      {{-- <x-form.form method="DELETE" class="flex-1">
        <x-form.log-out-button>Log out</x-form.log-out-button>
      </x-form.form> --}}
    </div>
  </div>
</div>
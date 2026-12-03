@php
  $links = [
    [
      'href' => '/',
      'icon' => 'home',
      'name' => 'Home',
      'active' => request()->is('/'),
    ],
    [
      'href' => '/client/product',
      'icon' => 'shopping-bag',
      'name' => 'Shop',
      'active' => request()->is('client/product') || preg_match('#^client/product/\d+$#', request()->path()),
    ],
    [
      'href' => '/client/category',
      'icon' => 'squares-2x2',
      'name' => 'Category',
      'active' => request()->is('client/category'),
    ],
    [
      'href' => '/client/product/trending',
      'icon' => 'squares-2x2',
      'name' => 'Trending',
      'active' => request()->is('client/product/trending'),
    ],
  ];
  $profileLinks = [
    [
      'href' => route('profile.index'),
      'icon' => 'user',
      'name' => 'My Profile',
      'active' => request()->is('client/profile'),
    ],
    [
      'href' => route('profile.order'),
      'icon' => 'clipboard-document-list',
      'name' => 'My Orders',
      'active' => request()->is('client/order*'),
    ],
    [
      'href' => route('cart.index'),
      'icon' => 'shopping-cart',
      'name' => 'Shopping Cart',
      'active' => request()->is('client/cart'),
    ],
    [
      'href' => route('profile.wishlist'),
      'icon' => 'heart',
      'name' => 'Wishlist',
      'active' => request()->is('client/wishlist'),
    ],
    [
      'href' => '/client/settings',
      'icon' => 'cog-6-tooth',
      'name' => 'Settings',
      'active' => request()->is('client/settings'),
    ],
  ];
@endphp
<header x-data="{isSidebarOpen : false, isLogoutDialog:false}" {{ $attributes->merge([
  'class' => 'sticky top-0 z-50 max-w-7xl default-padding
           bg-indigo-100 dark:bg-slate-900 shadow-md'
]) }}>
  <nav class="flex items-center justify-between">
    <a href="/" class="drop-shadow-md inline-flex items-center gap-2 text-sm font-extrabold
                   capitalize tracking-wide text-indigo-700
                   dark:text-indigo-500 md:text-base lg:text-lg">
      <x-heroicon-o-shopping-bag class="h-6 w-6" />
      LaraStore
    </a>
    {{-- desktop links --}}
    <x-header.client-header.desktop-links :links="$links" />
    <div class="flex items-center justify-end gap-4">
      <x-shared.toggle-theme class="hidden md:block" />
      {{-- user sections --}}
      @auth
        {{-- list drop down --}}
        <div x-data="{ isProfileOpen: false }" @click.outside="isProfileOpen = false" class="relative">
          <button type="button" @click="isProfileOpen = !isProfileOpen" :aria-expanded="isProfileOpen" class="relative hidden w-fit md:flex cursor-pointer items-center justify-center gap-1
                                           rounded-md border border-indigo-200 bg-indigo-50 px-2 py-1 text-indigo-700
                                           transition hover:bg-indigo-100
                                           dark:border-slate-700 dark:bg-slate-800 dark:text-indigo-500">
            <span class="text-xs tracking-wide">Profile</span>
            <x-heroicon-o-chevron-down x-show="!isProfileOpen" class="h-5 w-5" />
            <x-heroicon-o-chevron-up x-show="isProfileOpen" x-cloak class="h-5 w-5" />
          </button>
          <div x-show="isProfileOpen" x-cloak x-transition:enter="transition ease-out duration-200"
            x-transition:enter-start="opacity-0 -translate-y-2" x-transition:enter-end="opacity-100 translate-y-0"
            x-transition:leave="transition ease-in duration-150" x-transition:leave-start="opacity-100 translate-y-0"
            x-transition:leave-end="opacity-0 -translate-y-2" class="absolute hidden md:block right-0 top-full z-50 mt-2 w-52 space-y-3 rounded-lg border border-indigo-200
                                           bg-white p-4 shadow-lg intro-text-color
                                           dark:border-slate-700 dark:bg-slate-800">
            @foreach ($profileLinks as $link)
              <x-header.client-header.nav-link-mobile href="{{ $link['href'] }}" icon="{{$link['icon']}}"
                name="{{ $link['name'] }}" :active="$link['active']" />
            @endforeach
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
        </div>
      @endauth
      @guest
        <a href="{{ route('auth.login') }}"
          class="flex w-fit items-center justify-center gap-1 rounded-md border border-indigo-200 bg-indigo-50 px-2 py-1 text-indigo-700 transition hover:bg-indigo-100 dark:border-slate-700 dark:bg-slate-800 dark:text-indigo-500">
          <span class="text-xs tracking-wide">Login</span>
          <x-heroicon-o-user class="h-5 w-5" />
        </a>
      @endguest
      {{-- bar to get the mobile menu --}}
      <button @click="isSidebarOpen = !isSidebarOpen"
        class="h-6 w-6 block md:hidden text-indigo-700 dark:text-indigo-500 cursor-pointer">
        <x-heroicon-o-bars-3 />
      </button>
      <x-header.client-header.mobile-sidebar-links :links="$links" :profileLinks="$profileLinks" />
    </div>
  </nav>
</header>
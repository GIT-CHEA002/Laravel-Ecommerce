<div
  class="flex h-full min-w-64 flex-col overflow-hidden rounded-md border border-indigo-700 bg-indigo-50/90 dark:bg-slate-900/90 sm:p-4 md:p-0">

  {{-- image --}}
  <div class="group relative aspect-[4/3] p-3">
    <a href="{{ $target }}" class="relative block h-full w-full">
      <img src="{{ $product?->productImages?->first()?->image_url ?? 'https://picsum.photos/500/400' }}"
        alt="{{ $product->name ?? 'Electronics category' }}"
        class="h-full w-full cursor-pointer rounded-md object-cover transition-transform duration-300 group-hover:scale-105">

      {{-- badge --}}
      <div class="absolute left-3 top-3 z-10">
        <x-shared.badge-tag bgColor="bg-green-100">{{ $badgeTag }}</x-shared.badge-tag>
      </div>

      {{-- hover overlay --}}
      <div
        class="absolute inset-0 flex h-full w-full items-end rounded-lg bg-gradient-to-t from-black/50 via-transparent to-transparent p-3 opacity-0 transition-opacity duration-300 group-hover:opacity-100">
        <span class="text-sm font-medium text-white">Click the picture to view details</span>
      </div>
    </a>

    {{-- wishlist button (sibling of <a>, not nested inside it) --}}
      @auth
        @php
          $inWishlist = auth()->user()->hasInWishList($product);
          $label = $inWishlist ? 'Remove from wishlist' : 'Add to wishlist';
        @endphp

        <x-form.form method="POST" action="{{ route('profile.wishlist.toggle', $product) }}">
          <button type="submit" aria-label="{{ $label }}" @class([
            'group/wish absolute right-4 top-4 z-20 rounded-full p-1.5 shadow transition-colors',
            'bg-red-100 text-red-500 hover:bg-red-200' => $inWishlist,
            'bg-indigo-100 text-black hover:bg-indigo-200' => !$inWishlist,
          ])>
            @if ($inWishlist)
              <x-heroicon-s-heart class="h-4 w-4" />
            @else
              <x-heroicon-o-heart class="h-4 w-4" />
            @endif

            <span
              class="pointer-events-none absolute right-0 top-full mt-2 whitespace-nowrap rounded bg-slate-800 px-2 py-1 text-xs text-white opacity-0 shadow transition-opacity duration-200 group-hover/wish:opacity-100 group-focus-visible/wish:opacity-100">
              {{ $label }}
            </span>
          </button>
        </x-form.form>
      @else
        <a href="{{ route('auth.login') }}" aria-label="Log in to add to wishlist"
          class="group/wish absolute right-4 top-4 z-20 rounded-full bg-indigo-100 p-1.5 text-black shadow transition-colors hover:bg-indigo-200">
          <x-heroicon-o-heart class="h-4 w-4" />
          <span
            class="pointer-events-none absolute right-0 top-full mt-2 whitespace-nowrap rounded bg-slate-800 px-2 py-1 text-xs text-white opacity-0 shadow transition-opacity duration-200 group-hover/wish:opacity-100 group-focus-visible/wish:opacity-100">
            Add to wishlist
          </span>
        </a>
      @endauth
  </div>

  {{-- details --}}
  <div class="flex flex-1 flex-col justify-between p-3">
    <div>
      {{-- category --}}
      @if ($product->category)
        <span class="intro-text-color text-sm font-semibold tracking-wide">{{ $product->category->name }}</span>
      @endif

      {{-- title --}}
      <h2 class="line-clamp-2 text-base font-bold tracking-wide text-slate-800 dark:text-white">
        {{ $product->name }}
      </h2>
    </div>

    {{-- rating + sale badge --}}
    <div class="flex items-center justify-between border-b-2 pb-2">
      <x-shared.rating-star class="gap-0 space-x-0.5" color="text-amber-500" :count="60" />
      <x-shared.badge-tag bgColor="bg-red-100" textColor="text-red-500">Sale</x-shared.badge-tag>
    </div>

    {{-- price + add to cart --}}
    <div class="flex items-center justify-between gap-2 py-3">
      <div class="flex items-baseline gap-2">
        <span class="text-xl font-bold leading-none tracking-wide">${{ number_format($product->price, 2) }}</span>
        <span class="text-sm font-bold leading-none tracking-wide line-through opacity-75">
          ${{ number_format($product->price + 50, 2) }}
        </span>
      </div>

      @auth
        <form method="POST" action="{{ route('cart.store', $product) }}" class="m-0 flex shrink-0 items-center">
          @csrf
          <button type="submit"
            class="inline-flex h-8 items-center gap-1 rounded-md bg-indigo-600 px-3 text-xs font-medium text-white hover:bg-indigo-700">
            <span class="capitalize">Add</span>
            <x-heroicon-o-shopping-cart class="h-4 w-4" />
          </button>
        </form>
      @else
        <button type="button" x-on:click="$dispatch('login-required')"
          class="inline-flex h-8 shrink-0 items-center gap-1 rounded-md bg-indigo-600 px-3 text-xs font-medium text-white hover:bg-indigo-700">
          <span class="capitalize">Add</span>
          <x-heroicon-o-shopping-cart class="h-4 w-4" />
        </button>
      @endauth
    </div>
  </div>
</div>
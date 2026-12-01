@php
  $product = $item->product;
  $productQuantity = $item->quantity;
@endphp
<div class="flex flex-col md:flex-row justify-between md:items-center border-b-2 pb-3">
  {{-- Image and title --}}
  <div class="flex-1 p-2 flex items-start gap-2">
    <div class="w-[80px] h-[80px] rounded-md overflow-hidden shadow-sm">
      <img src="{{$product->productImages?->first()?->image_url ?: 'https://picsum.photos/200/300' }}"
        alt="{{ $product->description }}" class="h-full w-full object-cover">
    </div>
    <div class="pt-2">
      <h1 class="capitalize font-semibold text-lg tracking-wide">{{ $product->name }}</h1>
      <p class="text-xs tracking-wide bg-indigo-100 px-2 rounded-md text-black w-fit">{{$product->slug}}</p>
    </div>
  </div>
  {{-- Price, quantity, and remove button --}}
  <div class="flex-1 space-y-3 md:space-y-0 md:flex justify-between items-center gap-4 p-2">
    <div class="flex flex-1 items-center justify-between">
      <span class="text-slate-500 line-through text-sm">${{ number_format($product->price + 50, 2) }}</span>
      <x-form.form method="POST" action="{{ route('cart.update', $item) }}">
        @method('PATCH')
        <x-button.quantity-selector name="productQuantity" :initial="$productQuantity" :min="1"
          :max="$product->stock_quantity" />
      </x-form.form>
    </div>
    <div class="flex flex-1 items-center justify-between">
      <span class="font-semibold text-sm">${{ number_format($product->price, 2) }}</span>
      <x-form.form method="POST" action="{{ route('cart.destroy', $item) }}">
        @method('DELETE')
        <button type="submit" class="text-red-500 dark:text-red-600 hover:text-red-700 transition">
          <x-heroicon-o-trash class="h-4 w-4" />
        </button>
      </x-form.form>
    </div>
  </div>
</div>
@stack('scripts')
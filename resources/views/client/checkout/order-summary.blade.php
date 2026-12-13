@php
  $shipping = 0;
  $subtotal = $items->sum(fn($item) => $item->product->price * $item->quantity) + $shipping;
@endphp
<div class="bg-white dark:bg-slate-800 rounded-md shadow-md p-6 h-fit">
  <div class="py-3 flex justify-between items-start">
    <h1 class=" tracking-wide text-lg font-semibold">Order Summary</h1>
    {{-- <span class="capitalize text-sm tracking-wide">fill your shipping address or use by default</span> --}}
  </div>
  <div class="space-y-4 border-b py-2 ">
    @foreach ($items as $item)
      @php
        $itemtotal = $item->product->price * $item->quantity;
      @endphp
      <div class="flex items-center justify-between">
        <div class="flex flex-1 items-center gap-2">
          <img src="{{ $item->product->primaryImageUrl() }}" alt="Studio ANC Wireless Headphones"
            class="h-12 w-12 rounded-md bg-blue-400">
          <div class="space-y-0.5 text-sm tracking-wide">
            <h3 class="font-medium capitalize">{{ $item->product->name }}</h3>
            <p>Quantity: {{ $item->quantity }}</p>
          </div>
        </div>
        <span class="text-sm font-medium tracking-wide">${{ number_format($itemtotal, 2) }}</span>
      </div>
    @endforeach
  </div>
  <div class="py-3 space-y-1 text-sm tracking-wide border-b">
    <div class="flex justify-between items-start">
      <span>Subtotal</span>
      <span class="font-semibold">${{ number_format($subtotal, 2) }}</span>
    </div>
    <div class="flex justify-between items-start">
      <span>Shipping</span>
      <span class="font-semibold capitalize text-green-700">free</span>
    </div>
    <div class="flex justify-between items-start">
      <span>Estimated Tax</span>
      <span class="font-semibold capitalize">${{ number_format(42.56, 2) }}</span>
    </div>
  </div>
  <div class="border-b py-3 space-y-1">
    <div class="flex justify-between items-start">
      <span class=" font-medium text-lg ">Total</span>
      <span
        class="font-semibold capitalize text-indigo-700 dark:text-indigo-500 text-lg">${{ number_format($subtotal, 2) }}</span>
    </div>
    <x-button.primary-button class="w-full" href="#">Place Order</x-button.primary-button>
  </div>
  <h1 class="text-center mt-3 text-xs tracking-wide  font-semibold">256-bit SSL Encrypted </h1>
</div>
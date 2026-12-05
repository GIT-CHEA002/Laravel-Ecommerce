<div class="md:col-span-2 lg:col-span-3 auto-rows-auto">
  {{-- Heading + product count --}}
  <div class="bg-violet-50 dark:bg-gray-900 pb-1 border-b">
    <div class="flex flex-col md:flex-row md:items-end  mb-6 gap-4">
      <div class="flex-1">
        <x-form.field form="product-query" name="search" label="Search" placeholder="Search product..."
          onchange="this.form.submit()" :value="request('search', '')" />
      </div>

      <div class="flex items-end justify-end">
        <div class="w-40">
          <x-form.select form="product-query" name="sort" label="Sort by"
            onchange="document.getElementById('search').value='';this.form.submit()" :options="['category' => 'Category', 'price' => 'Price', 'trending' => 'Trending']" />
        </div>
        <div class="w-40">
          <x-form.select form="product-query" name="order" label="Order"
            onchange="document.getElementById('search').value='';this.form.submit()" :options="['asc' => 'Ascending', 'desc' => 'Descending']" />
        </div>
      </div>
    </div>
  </div>

  <div class="pb-2 flex flex-nowrap items-stretch overflow-x-auto sm:grid sm:grid-cols-2 lg:grid-cols-3 gap-5">
    @foreach ($products as $product)
      <div class="flex-shrink-0 w-64 sm:w-auto">
        @include('client.product.index.product-listing-card', [
          'product' => $product,
          'target' => route('product.show', $product),
          'badgeTag' => 'New',
        ])
      </div>
    @endforeach
  </div>

  <div class="mt-8">
    {{ $products->links() }}
  </div>
</div>
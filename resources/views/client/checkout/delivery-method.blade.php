<div x-data="{
    deliveries : @js($deliveries),
    deliveryMethod : $persist(@js($deliveries[0]['id']))
}" class="bg-white dark:bg-slate-800 rounded-md shadow-md p-6    h-fit">
  <div class="py-3 flex justify-between items-start">
    <x-shared.section-header class="flex items-center">
      <x-heroicon-s-cube class="w-6 h-6 text-indigo-700 dark:text-indigo-500" />
      <span>Delivery methods</span>
    </x-shared.section-header>
  </div>
  <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
    {{-- template work well on loop with alpine data --}}
    <template x-for="delivery in deliveries" :key="delivery.id">
      <div @click="deliveryMethod = delivery.id" :class="deliveryMethod === delivery.id
              ? 'border-indigo-700 bg-indigo-50 ring-indigo-700 dark:border-indigo-500 dark:bg-slate-900'
              : 'border-slate-300 hover:border-indigo-700 dark:hover:border-indigo-500'"
        class="flex cursor-pointer tracking-wide items-start gap-3 rounded-lg border-2 p-4 transition">

        {{-- custom radio dot --}}
        <span class="mt-1 flex h-4 w-4 items-center justify-center rounded-full border-2"
          :class="deliveryMethod === delivery.id ? 'border-indigo-700' : 'border-slate-400'">
          <span x-show="deliveryMethod === delivery.id" class="h-2 w-2 rounded-full bg-indigo-700"></span>
        </span>

        {{-- delivery data --}}
        <div class="flex-1">
          <div class="flex justify-between text-sm font-semibold">
            <span x-text="delivery.title"></span>
            <span x-text="delivery.price" :class="delivery.price === 'Free' ? 'text-green-700' : ''"></span>
          </div>
          <p class="text-sm text-slate-500" x-text="delivery.desc"></p>
        </div>
      </div>
    </template>
  </div>
  <input type="hidden" name="delivery_method" :value="deliveryMethod">
</div>
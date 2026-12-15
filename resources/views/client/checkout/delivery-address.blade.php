<div class="bg-white dark:bg-slate-800 rounded-md shadow-md p-6 h-fit">
  <div class="py-3 flex justify-between items-start">
    <x-shared.section-header class="flex items-center">
      <x-heroicon-s-truck class="w-6 h-6 text-indigo-700 dark:text-indigo-500" />
      <span>Shipping Address</span>
    </x-shared.section-header>
    <span class="capitalize text-sm tracking-wide">fill your shipping address or use by default</span>
  </div>
  <div class="py-2 space-y-4">
    <div class="flex items-start justify-between gap-3">
      <x-form.field class="flex-1" name="shipping[fullname]" label="Full Name" placeholder="Enter your full name"
        :value="trim($user->first_name . ' ' . $user->last_name)" />

      <x-form.field class="flex-1" name="shipping[phone]" label="Phone Number" placeholder="e.g. 012 345 678"
        :value="$address?->address_phone" />
    </div>

    <x-form.field class="flex-1" name="shipping[email]" label="Email Address" placeholder="you@example.com"
      :value="$user->email" />

    <x-form.field class="flex-1" name="shipping[address_line]" label="Street Address"
      placeholder="House no., street, sangkat/commune" :value="$address?->address_line" />

    <div class="flex items-start justify-between gap-3">
      <x-form.field class="flex-1" name="shipping[city]" label="City" placeholder="e.g. Phnom Penh"
        :value="$address?->city" />

      <x-form.field class="flex-1" name="shipping[state]" label="State" placeholder="e.g. Cambodia"
        :value="$address?->state ?? 'Cambodia'" />

      <x-form.field class="flex-1" name="shipping[postal_code]" label="Postal Code" placeholder="e.g. 12000"
        :value="$address?->postal_code" />
    </div>
  </div>
</div>
<div x-data="{
    payments : @js($payments),
    paymentMethod : $persist(@js($payments[0]['id']))
}" class="bg-white dark:bg-slate-800 rounded-md shadow-md p-6 h-fit">
  <div class="py-3 flex justify-between items-start">
    <x-shared.section-header class="flex items-center">
      <x-heroicon-s-cube class="w-6 h-6 text-indigo-700 dark:text-indigo-500" />
      <span>Payment methods</span>
    </x-shared.section-header>
  </div>

  <div class="grid grid-cols-2 gap-4">
    <template x-for="payment in payments" :key="payment.id">
      <div @click="paymentMethod = payment.id" :class="paymentMethod === payment.id
          ? 'border-indigo-700 bg-indigo-50 ring-indigo-700 dark:border-indigo-500 dark:bg-slate-900'
          : 'border-slate-300 hover:border-indigo-700 dark:hover:border-indigo-500'"
        class="flex cursor-pointer tracking-wide gap-3 rounded-lg border-2 p-4 transition">
        <div :class="paymentMethod === payment.id ? 'text-indigo-700' : ''"
          class="text-center w-full flex items-center justify-center space-x-1">
          <template x-if="payment.icon === 'credit-card'">
            <x-heroicon-o-credit-card class="h-5 w-5 text-indigo-700 dark:text-indigo-400" />
          </template>
          <template x-if="payment.icon === 'qr-code'">
            <x-heroicon-o-qr-code class="h-5 w-5 text-indigo-700 dark:text-indigo-400" />
          </template>
          <span x-text="payment.label" class="text-sm font-semibold text-slate-800 dark:text-slate-100"></span>
        </div>
      </div>
    </template>
  </div>

  {{-- CARD: single root element inside the template --}}
  <template x-if="paymentMethod === 'card'">
    <div class="pt-3 space-y-5">
      <x-form.field name="card_number" label="Card Number" value="2345678902345678" />
      <div class="flex justify-between items-start gap-3">
        <x-form.field class="flex-1" name="expires_date" label="Expiration Date" value="08/27" />
        <x-form.field class="flex-1" name="cvv" label="CVV" value="***" />
      </div>
      <x-form.field name="name_card" label="Name on Card" value="Chhun Sokchea" />
    </div>
  </template>

  {{-- KHQR: also a single root --}}
  <template x-if="paymentMethod === 'khqr'">
    <div class="pt-3 tracking-wide">
      <div
        class="flex flex-col items-center rounded-2xl border border-dashed border-slate-200 bg-slate-50/60 px-6 py-10 text-center dark:border-slate-700 dark:bg-slate-900/40">
        <div
          class="flex h-16 w-16 items-center justify-center rounded-2xl border border-indigo-100 bg-indigo-50 dark:border-indigo-900 dark:bg-indigo-950">
          <x-heroicon-o-qr-code class="h-8 w-8 text-indigo-400 dark:text-indigo-300" />
        </div>
        <p class="mt-6 max-w-xs text-sm leading-relaxed text-slate-600 dark:text-slate-300">
          Scan to pay with any Bakong-supported banking app
        </p>
        <div class="my-6 h-px w-40 bg-slate-200 dark:bg-slate-700"></div>
        <span class="text-sm font-medium uppercase tracking-wider text-slate-400 dark:text-slate-500">
          Order total
        </span>
        <span class="mt-1 text-4xl font-medium tracking-tight text-slate-900 dark:text-white">
          ${{ number_format($total ?? 0, 2) }}
        </span>
        <span class="text-slate-600 dark:text-slate-300 text-sm leading-relaxed pt-1">
          We support ABA, ACLEDA, Wing, Canadia, Sathapana & all Bakong member banks
        </span>
      </div>
    </div>
  </template>

  {{-- always submitted, outside any x-if --}}
  <input type="hidden" name="payment_method" :value="paymentMethod">
</div>
@props([
  'name' => 'price_range',
  'label' => false,
  'min' => 10,
  'max' => 10000,
  'step' => 100,
  'default' => 2000,
  'value' => null,
  'prefix' => '$',
  'form' => null,
])

<div x-data="{ value: {{ (int) ($value ?? request($name, $default)) }} }"
  class="border-b border-indigo-700 dark:border-indigo-500 py-4">
  @if ($label)
    <h1 class="text-base tracking-wide uppercase">{{ $label }}</h1>
  @endif

  <div class="py-2">
    <input @if ($form) form="{{ $form }}" @endif x-model="value" @change="$el.form.submit()" type="range"
      name="{{ $name }}" id="{{ $name }}" min="{{ $min }}" max="{{ $max }}" step="{{ $step }}" class="
                w-full h-1 bg-slate-200 rounded-lg appearance-none cursor-pointer accent-indigo-600
                [&::-webkit-slider-thumb]:appearance-none [&::-webkit-slider-thumb]:h-3 [&::-webkit-slider-thumb]:w-3
                [&::-webkit-slider-thumb]:rounded-full [&::-webkit-slider-thumb]:bg-indigo-600 [&::-webkit-slider-thumb]:ring-4
                [&::-webkit-slider-thumb]:transition-all
                [&::-moz-range-thumb]:border-none [&::-moz-range-thumb]:h-3 [&::-moz-range-thumb]:w-3
                [&::-moz-range-thumb]:rounded-full [&::-moz-range-thumb]:bg-indigo-600 [&::-moz-range-thumb]:ring-4
                [&::-moz-range-thumb]:transition-all
            " />

    <div class="flex justify-between items-center tracking-wide">
      <span>{{ $prefix }} {{ number_format($min) }}</span>
      <span class="font-semibold" x-text="'{{ $prefix }}' + Number(value).toLocaleString()"></span>
      <span>{{ $prefix }} {{ number_format($max) }}</span>
    </div>
  </div>
</div>
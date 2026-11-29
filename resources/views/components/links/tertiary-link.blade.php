@props([
  'textColor' => 'text-indigo-700 dark:text-indigo-500',
  'hoverStyle' => 'transition-all duration-300 hover:scale-105 hover:opacity-90',
])

<a {{ $attributes->class(['text-sm font-bold tracking-wide', $textColor, $hoverStyle]) }}>
  {{ $slot }}
</a>
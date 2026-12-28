@props([
  'href' => null,
])

<a
  href="{{ $href ?: home_url('/') }}"
  {{ $attributes->class(['wordmark']) }}
>
  {{ $slot->isEmpty() ? 'Bellagio Wear' : $slot }}
</a>

@props([
  'href' => null,
  'size' => 'default',
])

@php
  $size = $size === 'footer' ? 'footer' : 'default';
@endphp

<a
  href="{{ $href ?: home_url('/') }}"
  {{ $attributes->class(['wordmark', 'wordmark--footer' => $size === 'footer']) }}
>
  {{ $slot->isEmpty() ? 'Bellagio Wear' : $slot }}
</a>

@props([
  'shop' => false,
])

<ul {{ $attributes->class(['product-grid', 'product-grid--shop' => (bool) $shop]) }}>
  {{ $slot }}
</ul>

@props([
  'href' => '#',
])

<a href="{{ $href }}" {{ $attributes->class(['text-link']) }}>
  {{ $slot }}
</a>

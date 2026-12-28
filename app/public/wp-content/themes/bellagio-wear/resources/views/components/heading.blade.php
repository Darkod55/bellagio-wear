@props([
  'level' => 'h2',
  'size' => null,
])

@php
  $level = in_array($level, ['h1', 'h2', 'h3'], true) ? $level : 'h2';
  $size = in_array($size, ['h1', 'h2', 'h3', 'product'], true) ? $size : $level;
@endphp

<{{ $level }} {{ $attributes->class(['heading', 'heading--'.$size]) }}>
  {{ $slot }}
</{{ $level }}>

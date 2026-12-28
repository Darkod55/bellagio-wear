@props([
  'selected' => false,
  'soldOut' => false,
  'type' => 'button',
])

@php
  $soldOut = (bool) $soldOut;
  $selected = (bool) $selected && ! $soldOut;
@endphp

<button
  type="{{ $type }}"
  {{ $attributes->class([
    'size-option',
    'is-selected' => $selected,
    'is-sold-out' => $soldOut,
  ])->merge([
    'disabled' => $soldOut,
    'aria-pressed' => $soldOut ? null : ($selected ? 'true' : 'false'),
  ]) }}
>
  {{ $slot }}
</button>

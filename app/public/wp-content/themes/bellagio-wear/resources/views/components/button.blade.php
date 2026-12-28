@props([
  'href' => null,
  'type' => 'button',
  'full' => false,
  'disabled' => false,
  'loading' => false,
])

@php
  $isDisabled = (bool) $disabled || (bool) $loading;
  $classes = ['button', 'button--full' => (bool) $full, 'is-loading' => (bool) $loading];
@endphp

@if ($href)
  <a
    @if (! $isDisabled) href="{{ $href }}" @endif
    {{ $attributes->class($classes)->merge([
      'aria-disabled' => $isDisabled ? 'true' : null,
      'aria-busy' => $loading ? 'true' : null,
      'tabindex' => $isDisabled ? '-1' : null,
      'role' => $isDisabled ? 'link' : null,
    ]) }}
  >
    {{ $slot }}
  </a>
@else
  <button
    type="{{ $type }}"
    {{ $attributes->class($classes)->merge([
      'disabled' => $isDisabled,
      'aria-busy' => $loading ? 'true' : null,
    ]) }}
  >
    {{ $slot }}
  </button>
@endif

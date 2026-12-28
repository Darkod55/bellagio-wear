@props([
  'summary' => '',
  'open' => false,
])

<details {{ $attributes->class(['disclosure']) }} @if ($open) open @endif>
  <summary class="disclosure__summary">
    <span>{{ $summary }}</span>
    <span class="disclosure__icon" aria-hidden="true"></span>
  </summary>
  <div class="disclosure__content">
    {{ $slot }}
  </div>
</details>

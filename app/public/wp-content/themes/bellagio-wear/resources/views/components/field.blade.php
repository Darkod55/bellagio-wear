@props([
  'label' => '',
  'name' => null,
  'id' => null,
  'as' => 'input',
  'type' => 'text',
  'help' => null,
  'error' => null,
  'value' => null,
  'disabled' => false,
])

@php
  $as = in_array($as, ['input', 'select', 'textarea'], true) ? $as : 'input';
  $id = $id ?: ($name ? 'field-'.$name : 'field-'.uniqid());
  $helpId = $help ? $id.'-help' : null;
  $errorId = $error ? $id.'-error' : null;
  $describedBy = trim(implode(' ', array_filter([$helpId, $errorId])));
  $controlClass = 'field__control'.($as === 'textarea' ? ' field__control--textarea' : '');
@endphp

<div {{ $attributes->class(['field', 'field--error' => filled($error)])->except(['id']) }}>
  @if ($label !== '')
    <label class="field__label" for="{{ $id }}">{{ $label }}</label>
  @endif

  @if ($as === 'textarea')
    <textarea
      id="{{ $id }}"
      name="{{ $name }}"
      class="{{ $controlClass }}"
      @disabled($disabled)
      @if ($describedBy !== '') aria-describedby="{{ $describedBy }}" @endif
      @if ($error) aria-invalid="true" @endif
    >{{ $value ?? $slot }}</textarea>
  @elseif ($as === 'select')
    <select
      id="{{ $id }}"
      name="{{ $name }}"
      class="{{ $controlClass }}"
      @disabled($disabled)
      @if ($describedBy !== '') aria-describedby="{{ $describedBy }}" @endif
      @if ($error) aria-invalid="true" @endif
    >
      {{ $slot }}
    </select>
  @else
    <input
      id="{{ $id }}"
      name="{{ $name }}"
      type="{{ $type }}"
      class="{{ $controlClass }}"
      value="{{ $value }}"
      @disabled($disabled)
      @if ($describedBy !== '') aria-describedby="{{ $describedBy }}" @endif
      @if ($error) aria-invalid="true" @endif
    >
  @endif

  @if ($help)
    <p class="field__help" id="{{ $helpId }}">{{ $help }}</p>
  @endif

  @if ($error)
    <p class="field__error" id="{{ $errorId }}">{{ $error }}</p>
  @endif
</div>

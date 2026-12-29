@props([
  'src' => null,
  'alt' => '',
  'width' => 800,
  'height' => 1000,
  'attachmentId' => 0,
  'size' => 'bellagio_card',
  'sizes' => '(max-width: 51.24rem) 50vw, 25vw',
  'loading' => 'lazy',
  'fetchpriority' => null,
  'ratio' => 'card',
])

@php
  $attachmentId = (int) $attachmentId;
  $ratio = in_array($ratio, ['card', 'square', 'wide', 'hero'], true) ? $ratio : 'card';
  $loading = $loading === 'eager' ? 'eager' : 'lazy';
@endphp

<figure {{ $attributes->class(['product-image', 'product-image--'.$ratio]) }}>
  @if ($attachmentId > 0)
    {!! wp_get_attachment_image($attachmentId, $size, false, array_filter([
      'class' => 'product-image__img',
      'alt' => $alt,
      'sizes' => $sizes,
      'loading' => $loading,
      'decoding' => 'async',
      'fetchpriority' => $fetchpriority,
    ])) !!}
  @elseif ($src)
    <img
      class="product-image__img"
      src="{{ $src }}"
      alt="{{ $alt }}"
      width="{{ $width }}"
      height="{{ $height }}"
      loading="{{ $loading }}"
      decoding="async"
      @if ($fetchpriority) fetchpriority="{{ $fetchpriority }}" @endif
    >
  @else
    <div
      class="product-image__placeholder"
      role="img"
      aria-label="{{ $alt }}"
    ></div>
  @endif
</figure>

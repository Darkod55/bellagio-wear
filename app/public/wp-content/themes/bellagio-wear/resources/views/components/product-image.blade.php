@props([
  'src' => null,
  'alt' => '',
  'width' => 800,
  'height' => 1000,
])

<figure {{ $attributes->class(['product-image']) }}>
  @if ($src)
    <img
      class="product-image__img"
      src="{{ $src }}"
      alt="{{ $alt }}"
      width="{{ $width }}"
      height="{{ $height }}"
    >
  @else
    <div
      class="product-image__placeholder"
      role="img"
      aria-label="{{ $alt }}"
    ></div>
  @endif
</figure>

@props([
  'product' => null,
  'eager' => false,
])

@php
  $product = $product instanceof \WC_Product ? $product : null;
@endphp

@if ($product)
  @php
    $permalink = get_permalink($product->get_id());
    $name = $product->get_name();
    $soldOut = ! $product->is_in_stock();
    $colours = \App\bellagio_product_colour_names($product);
    $meta = \App\bellagio_card_meta_text($soldOut, $colours);
    $imageId = (int) $product->get_image_id();
    $eager = (bool) $eager;
  @endphp

  <a class="product-card" href="{{ esc_url($permalink) }}">
    <x-product-image
      :attachment-id="$imageId"
      :alt="$name"
      size="bellagio_card"
      sizes="(max-width: 51.24rem) calc((100vw - 2 * var(--spacing-gutter) - var(--spacing-grid-x-phone)) / 2), (max-width: 90rem) 33vw, 25vw"
      :loading="$eager ? 'eager' : 'lazy'"
      :fetchpriority="$eager ? 'high' : null"
    />

    <span class="product-card__body">
      <span class="product-card__name">{{ $name }}</span>
      <span class="product-card__meta">
        <span class="product-card__price price">{!! $product->get_price_html() !!}</span>
        @if ($meta !== '')
          <span class="product-card__detail">{{ $meta }}</span>
        @endif
      </span>
    </span>
  </a>
@endif

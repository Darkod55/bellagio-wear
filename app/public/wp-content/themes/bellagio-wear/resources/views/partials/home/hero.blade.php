@php
  $product = $home['hero_product'] ?? null;
@endphp

@if (empty($home['hero_off']) && $product instanceof \WC_Product)
  @php
    $imageId = (int) $product->get_image_id();
    $phoneId = (int) ($home['hero_phone_image'] ?: $imageId);
    $focalX = max(0, min(100, (float) $home['hero_focal_x']));
    $focalY = max(0, min(100, (float) $home['hero_focal_y']));
    $linkLabel = $home['hero_link'] !== '' ? $home['hero_link'] : sprintf(__('Shop the %s', 'sage'), $product->get_name());
    $priceLine = \App\bellagio_product_price_line($product);
  @endphp

  <section class="home-hero focus-on-dark">
    <div class="home-hero__media">
      @if ($imageId)
        {!! wp_get_attachment_image($imageId, 'bellagio_hero', false, [
          'class' => 'home-hero__image home-hero__image--desktop',
          'alt' => $product->get_name(),
          'sizes' => '100vw',
          'loading' => 'eager',
          'fetchpriority' => 'high',
          'style' => 'object-position: '.$focalX.'% '.$focalY.'%;',
        ]) !!}
      @else
        <div class="home-hero__placeholder" role="img" aria-label="{{ $product->get_name() }}"></div>
      @endif

      @if ($phoneId)
        {!! wp_get_attachment_image($phoneId, 'bellagio_card', false, [
          'class' => 'home-hero__image home-hero__image--phone',
          'alt' => $product->get_name(),
          'sizes' => '100vw',
          'loading' => 'eager',
        ]) !!}
      @endif
    </div>

    <div class="home-hero__copy">
      <h1 class="home-hero__title">{{ $product->get_name() }}</h1>
      @if ($priceLine !== '')
        <p class="home-hero__meta">{{ $priceLine }}</p>
      @endif
      <a class="home-hero__link" href="{{ esc_url(get_permalink($product->get_id())) }}">{{ $linkLabel }}</a>
    </div>
  </section>
@endif

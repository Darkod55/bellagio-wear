@php
  $product = $home['feature_product'] ?? null;
@endphp

@if (empty($home['feature_off']) && $product instanceof \WC_Product)
  @php
    $ids = array_values(array_filter(array_merge([(int) $product->get_image_id()], $product->get_gallery_image_ids())));
    $left = $ids[0] ?? 0;
    $right = $ids[1] ?? $left;
    $text = $home['feature_text'] !== '' ? $home['feature_text'] : wp_strip_all_tags($product->get_short_description());
    $linkLabel = $home['feature_link'] !== '' ? $home['feature_link'] : sprintf(__('View the %s', 'sage'), $product->get_name());
    $priceLine = \App\bellagio_product_price_line($product);
  @endphp

  <section class="home-feature">
    <div class="home-feature__photos">
      @foreach ([$left, $right] as $photoId)
        <div class="home-feature__photo">
          @if ($photoId)
            {!! wp_get_attachment_image($photoId, 'bellagio_wide', false, [
              'class' => 'home-feature__image',
              'alt' => $product->get_name(),
              'sizes' => '(max-width: 51.24rem) 100vw, 50vw',
              'loading' => 'lazy',
            ]) !!}
          @else
            <div class="home-feature__placeholder" role="img" aria-label="{{ $product->get_name() }}"></div>
          @endif
        </div>
      @endforeach
    </div>

    <div class="home-feature__copy site-shell">
      <h2 class="home-section__title">{{ $product->get_name() }}</h2>
      <div class="home-feature__detail">
        @if ($text !== '')
          <p>{{ $text }}</p>
        @endif
        @if ($priceLine !== '')
          <p class="home-feature__meta">{{ $priceLine }}</p>
        @endif
        <a href="{{ esc_url(get_permalink($product->get_id())) }}">{{ $linkLabel }}</a>
      </div>
    </div>
  </section>
@endif

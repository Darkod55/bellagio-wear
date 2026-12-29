@php
  $product = $home['feature_product'] ?? null;
@endphp

@if (empty($home['feature_off']) && $product instanceof \WC_Product)
  @php
    $ids = array_values(array_filter(array_merge([(int) $product->get_image_id()], $product->get_gallery_image_ids())));
    $photos = array_slice($ids, 0, 2);
    $text = $home['feature_text'] !== '' ? $home['feature_text'] : wp_strip_all_tags($product->get_short_description());
    $linkLabel = $home['feature_link'] !== '' ? $home['feature_link'] : sprintf(__('View the %s', 'sage'), $product->get_name());
  @endphp

  <section class="home-section home-feature site-shell">
    <div class="home-feature__photos{{ count($photos) < 2 ? ' home-feature__photos--single' : '' }}">
      @forelse ($photos as $photoId)
        <a class="home-photo home-photo--feature" href="{{ esc_url(get_permalink($product->get_id())) }}">
          {!! wp_get_attachment_image($photoId, 'large', false, [
            'class' => 'home-photo__image',
            'alt' => $product->get_name(),
            'sizes' => '(max-width: 51.24rem) 46vw, 28vw',
            'loading' => 'lazy',
          ]) !!}
        </a>
      @empty
        <div class="home-photo home-photo--feature">
          <span class="home-photo__placeholder" role="img" aria-label="{{ $product->get_name() }}"></span>
        </div>
      @endforelse
    </div>

    <div class="home-feature__copy">
      <h2 class="home-section__title">{{ $product->get_name() }}</h2>
      @if ($text !== '')
        <p class="home-feature__text">{{ $text }}</p>
      @endif
      <p class="home-feature__price price">{!! $product->get_price_html() !!}</p>
      <a class="home-feature__link" href="{{ esc_url(get_permalink($product->get_id())) }}">{{ $linkLabel }}</a>
    </div>
  </section>
@endif

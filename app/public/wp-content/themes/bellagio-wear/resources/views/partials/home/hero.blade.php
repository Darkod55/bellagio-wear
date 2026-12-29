@php
  $products = $home['hero_products'] ?? [];
  $links = $home['hero_links'] ?? [];
@endphp

@if (empty($home['hero_off']))
  <section class="home-hero site-shell">
    <div class="home-hero__copy">
      <h1 class="home-hero__title">{{ $home['hero_heading'] }}</h1>
      @if (($home['hero_text'] ?? '') !== '')
        <p class="home-hero__text">{{ $home['hero_text'] }}</p>
      @endif
      @if ($links !== [])
        <p class="home-hero__links">
          @foreach ($links as $link)
            <a href="{{ esc_url($link['url']) }}">{{ $link['label'] }}</a>
          @endforeach
        </p>
      @endif
    </div>

    @if ($products !== [])
      <div class="home-hero__photos">
        @foreach ($products as $index => $product)
          @php($imageId = (int) $product->get_image_id())
          <a class="home-photo" href="{{ esc_url(get_permalink($product->get_id())) }}">
            @if ($imageId)
              {!! wp_get_attachment_image($imageId, 'large', false, [
                'class' => 'home-photo__image',
                'alt' => $product->get_name(),
                'sizes' => '(max-width: 51.24rem) 46vw, 22vw',
                'loading' => $index === 0 ? 'eager' : 'lazy',
                'fetchpriority' => $index === 0 ? 'high' : null,
              ]) !!}
            @else
              <span class="home-photo__placeholder" role="img" aria-label="{{ $product->get_name() }}"></span>
            @endif
            <span class="home-photo__name">{{ $product->get_name() }}</span>
          </a>
        @endforeach
      </div>
    @endif
  </section>
@endif

@php
  $products = $home['accessory_products'] ?? [];
  $category = $home['accessories'] ?? null;
@endphp

@if (empty($home['accessories_off']) && $products !== [])
  <section class="home-section site-shell">
    <div class="home-section__head">
      <h2 class="home-section__title">{{ $home['accessories_heading'] }}</h2>
      @if ($category instanceof \WP_Term)
        @php($link = get_term_link($category))
        @if (is_string($link))
          <a class="home-section__more" href="{{ esc_url($link) }}">{{ __('View all', 'sage') }}</a>
        @endif
      @endif
    </div>

    <x-product-grid>
      @foreach ($products as $product)
        <li>
          <x-product-card :product="$product" />
        </li>
      @endforeach
    </x-product-grid>
  </section>
@endif

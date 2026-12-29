@php
  $products = $home['new_products'] ?? [];
@endphp

@if (empty($home['new_off']) && $products !== [])
  <section class="home-section site-shell">
    <div class="home-section__head">
      <h2 class="home-section__title">{{ $home['new_heading'] }}</h2>
      <a class="home-section__more" href="{{ esc_url(\App\bellagio_shop_url()) }}">{{ __('View all', 'sage') }}</a>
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

@php
  $products = $home['category_products'] ?? [];
  $category = $home['category'] ?? null;
@endphp

@if (empty($home['category_off']) && $products !== [] && $category instanceof \WP_Term)
  @php($link = get_term_link($category))

  <section class="home-section home-category site-shell">
    <div class="home-category__intro">
      <h2 class="home-section__title">{{ $home['category_heading'] }}</h2>
      @if (is_string($link))
        <a class="home-section__more" href="{{ esc_url($link) }}">{{ sprintf(__('View all %s', 'sage'), $category->name) }}</a>
      @endif
    </div>

    <div class="home-category__cards">
      @foreach ($products as $product)
        <x-product-card :product="$product" />
      @endforeach
    </div>
  </section>
@endif

@php
  $products = $home['category_products'] ?? [];
  $category = $home['category'] ?? null;
@endphp

@if (empty($home['category_off']) && $products !== [] && $category instanceof \WP_Term)
  @php
    $large = $products[0];
    $rest = array_slice($products, 1, 2);
    $link = get_term_link($category);
  @endphp

  <section class="home-section home-category site-shell">
    <div class="home-category__large">
      <x-product-card :product="$large" />
    </div>

    <div class="home-category__side">
      <div class="home-section__head">
        <h2 class="home-section__title">{{ $home['category_heading'] }}</h2>
        @if (is_string($link))
          <a class="home-section__more" href="{{ esc_url($link) }}">{{ sprintf(__('View all %s', 'sage'), $category->name) }}</a>
        @endif
      </div>

      @if ($rest !== [])
        <div class="home-category__pair">
          @foreach ($rest as $product)
            <x-product-card :product="$product" />
          @endforeach
        </div>
      @endif
    </div>
  </section>
@endif

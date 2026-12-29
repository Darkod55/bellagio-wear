@php
  $shopConfig = $shopConfig ?? null;
  $catalogTitle = $catalogTitle ?? __('The collection', 'sage');
@endphp

@if ($shopConfig)
  <div
    class="mpx-shop"
    x-data="mpxShopFilters({!! \Illuminate\Support\Js::from($shopConfig) !!})"
    :class="{ 'is-filters-open': filtersOpen }"
    @popstate.window="onPopState()"
    @keydown.escape.window="closeFilters()"
  >
    <div
      class="mpx-shop__filters-backdrop"
      x-show="filtersOpen"
      x-cloak
      x-transition.opacity
      @click="closeFilters()"
    ></div>

    <aside
      id="mpx-shop-filters-panel"
      class="mpx-shop__sidebar"
      :class="{ 'is-open': filtersOpen }"
      aria-label="{{ __('Product filters', 'sage') }}"
      :aria-hidden="isDesktop ? 'false' : (filtersOpen ? 'false' : 'true')"
      :inert="! isDesktop && ! filtersOpen"
    >
      <div class="mpx-shop__filters-panel-header">
        <h2 class="mpx-shop__filters-panel-title">{{ __('Filters', 'sage') }}</h2>
        <button
          type="button"
          class="mpx-shop__filters-close"
          @click="closeFilters()"
          aria-label="{{ __('Close filters', 'sage') }}"
        >
          <span aria-hidden="true">@svgIcon('close'|20|20)</span>
        </button>
      </div>

      <div class="mpx-shop__filters-panel-body">
        @include('woocommerce.shop.filters', [
          'facets' => $shopConfig['facets'],
          'search' => $shopConfig['search'],
          'selectedCategories' => $shopConfig['categories'],
          'selectedAttributes' => $shopConfig['attributes'],
        ])
      </div>

      <div class="mpx-shop__filters-panel-footer">
        <button
          type="button"
          class="mpx-shop__filters-apply button"
          @click="closeFilters()"
        >
          {{ __('Show results', 'sage') }}
        </button>
      </div>
    </aside>

    <div class="mpx-shop__main">
      <header class="mpx-shop__header">
        <h1 class="mpx-shop__title">{{ $catalogTitle }}</h1>

        <div class="mpx-shop__header-actions">
          <button
            type="button"
            class="mpx-shop__filters-toggle"
            @click="openFilters()"
            :aria-expanded="filtersOpen.toString()"
            aria-controls="mpx-shop-filters-panel"
          >
            <span>{{ __('Filters', 'sage') }}</span>
            <span
              class="mpx-shop__filters-toggle-count"
              x-show="activeFilterCount() > 0"
              x-text="activeFilterCount()"
              x-cloak
            ></span>
          </button>
        </div>
      </header>

      @php
        do_action('woocommerce_archive_description');
      @endphp

      <div
        class="mpx-shop__results"
        :class="{ 'is-loading': loading }"
        aria-live="polite"
      >
        <div class="mpx-shop__products" x-ref="products">
          @if (woocommerce_product_loop())
            @php
              do_action('woocommerce_before_shop_loop');
              woocommerce_product_loop_start();
            @endphp

            @if (wc_get_loop_prop('total'))
              @while (have_posts())
                @php
                  the_post();
                  do_action('woocommerce_shop_loop');
                  wc_get_template_part('content', 'product');
                @endphp
              @endwhile
            @endif

            @php
              woocommerce_product_loop_end();
              do_action('woocommerce_after_shop_loop');
            @endphp
          @else
            @php
              do_action('woocommerce_no_products_found');
            @endphp
          @endif
        </div>

        <div
          class="mpx-shop__pagination"
          x-ref="pagination"
          @click="onPaginationClick($event)"
        >
          @php
            $shopQuery = $GLOBALS['wp_query'] ?? null;
            if ($shopQuery instanceof \WP_Query) {
              echo \App\Shop\ShopCatalog::instance()->renderPaginationHtml(
                $shopQuery,
                \App\Shop\ShopCatalog::instance()->parseRequest(
                  \App\Shop\ShopCatalog::instance()->currentRequestParams(),
                  \App\Shop\ShopCatalog::instance()->currentScopeSlug()
                )
              );
            }
          @endphp
        </div>
      </div>
    </div>
  </div>
@endif

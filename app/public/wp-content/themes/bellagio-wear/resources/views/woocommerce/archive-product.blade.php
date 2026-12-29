{{--
The Template for displaying product archives, including the main shop page which is a post type archive

@see https://docs.woocommerce.com/document/template-structure/
@package WooCommerce/Templates
@version 3.4.0
--}}

@extends('layouts.app-wide')

@section('content')
  @php
    do_action('get_header', 'shop');
    do_action('woocommerce_before_main_content');

    $isShop = function_exists('is_shop') && is_shop();
    $isCategory = function_exists('is_product_category') && is_product_category();
    $isTaxonomy = function_exists('is_product_taxonomy') && is_product_taxonomy();
    $useCatalog = $isShop || $isCategory;
    $shopConfig = $useCatalog ? \App\Shop\ShopCatalog::instance()->getClientConfig() : null;
    $catalogTitle = $isShop
      ? __('The collection', 'sage')
      : ($isCategory ? single_term_title('', false) : '');
    $shopUrl = function_exists('wc_get_page_permalink')
      ? (string) wc_get_page_permalink('shop')
      : home_url('/shop/');
  @endphp

  @if ($useCatalog && $shopConfig)
    @include('woocommerce.shop.catalog', [
      'shopConfig' => $shopConfig,
      'catalogTitle' => $catalogTitle,
    ])
  @elseif ($isTaxonomy)
    <div class="mpx-tax-archive">
      <header class="mpx-tax-archive__header">
        @if (apply_filters('woocommerce_show_page_title', true))
          <h1 class="mpx-tax-archive__title">{{ kogler_title_case(woocommerce_page_title(false)) }}</h1>
        @endif

        <a class="mpx-tax-archive__back btn btn-primary" href="{{ esc_url($shopUrl) }}">
          {{ __('Back to shop', 'sage') }}
        </a>
      </header>

      @php
        do_action('woocommerce_archive_description');
      @endphp

      @if (have_posts())
        @php
          do_action('woocommerce_before_shop_loop');
          woocommerce_product_loop_start();
        @endphp

        @while (have_posts())
          @php
            the_post();
            do_action('woocommerce_shop_loop');
            wc_get_template_part('content', 'product');
          @endphp
        @endwhile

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
  @else
    <header class="woocommerce-products-header">
      @if (apply_filters('woocommerce_show_page_title', true))
        <h1 class="woocommerce-products-header__title page-title">{{ kogler_title_case(woocommerce_page_title(false)) }}</h1>
      @endif

      @php
        do_action('woocommerce_archive_description');
      @endphp
    </header>

    @if (have_posts())
      @php
        do_action('woocommerce_before_shop_loop');
        woocommerce_product_loop_start();
      @endphp

      @while (have_posts())
        @php
          the_post();
          do_action('woocommerce_shop_loop');
          wc_get_template_part('content', 'product');
        @endphp
      @endwhile

      @php
        woocommerce_product_loop_end();
        do_action('woocommerce_after_shop_loop');
      @endphp
    @else
      @php
        do_action('woocommerce_no_products_found');
      @endphp
    @endif
  @endif

  @php
    do_action('woocommerce_after_main_content');
  @endphp
@endsection

{{--
  Product card — shop loop, related products, and product blocks.
  @see https://woocommerce.com/document/template-structure/
  @version 9.4.0
--}}

@php
  defined('ABSPATH') || exit;

  global $product;

  if (! $product instanceof \WC_Product || ! $product->is_visible()) {
    return;
  }

  $loop = function_exists('wc_get_loop_prop') ? (int) wc_get_loop_prop('loop', 0) : 0;
  $loop++;
  if (function_exists('wc_set_loop_prop')) {
    wc_set_loop_prop('loop', $loop);
  }

  $eager = $loop === 1 && ! (function_exists('is_product') && is_product());
@endphp

<li {!! wc_product_class('product-card-item', $product) !!}>
  <x-product-card :product="$product" :eager="$eager" />
</li>

@extends('layouts.app-wide')

@php
  $mainQuery = $GLOBALS['wp_query'];
  $query = get_search_query();
  $isProductSearch = isset($_GET['post_type']) && sanitize_key(wp_unslash($_GET['post_type'])) === 'product'; // phpcs:ignore WordPress.Security.NonceVerification.Recommended
  $foundPosts = (int) $mainQuery->found_posts;
  if ($foundPosts < 1) {
      $foundPosts = (int) $mainQuery->post_count;
  }
@endphp

@section('content')
  <section class="site-shell home-section">
    <h1 class="home-section__title">
      @if ($query !== '')
        {{ sprintf(__('Results for “%s”', 'sage'), $query) }}
      @else
        {{ __('Search', 'sage') }}
      @endif
    </h1>

    @if (! $mainQuery->have_posts())
      <p>{{ __('Nothing here for this selection.', 'sage') }}</p>
      <a href="{{ esc_url(\App\bellagio_shop_url()) }}">{{ __('Show everything', 'sage') }}</a>
    @elseif ($isProductSearch)
      <x-product-grid shop>
        @while (have_posts())
          @php(the_post())
          @php(wc_get_template_part('content', 'product'))
        @endwhile
      </x-product-grid>
    @else
      <div class="search-results-list">
        @while (have_posts())
          @php(the_post())
          @include('partials.content-search')
        @endwhile
      </div>
    @endif
  </section>
@endsection

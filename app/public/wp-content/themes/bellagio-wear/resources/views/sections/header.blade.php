@php
  $overlay = \App\bellagio_is_overlay_header();
  $cartCount = \App\bellagio_cart_count();
  $cartUrl = \App\bellagio_cart_url();
  $accountUrl = \App\bellagio_account_url();
  $shopUrl = \App\bellagio_shop_url();
  $searchAction = home_url('/');
  $searchValue = function_exists('get_search_query') ? get_search_query() : '';
@endphp

<header
  class="site-header{{ $overlay ? ' site-header--overlay focus-on-dark' : '' }}"
  x-data="siteHeader"
  @keydown.escape.window="closeMenu()"
>
  <div class="site-shell">
    <div class="site-header__bar">
      <div class="site-header__start">
        <nav class="site-header__nav" aria-label="{{ __('Primary', 'sage') }}">
          @if (has_nav_menu('primary_navigation'))
            {!! wp_nav_menu([
              'theme_location' => 'primary_navigation',
              'menu_class' => 'site-nav__list',
              'container' => false,
              'depth' => 1,
              'echo' => false,
              'fallback_cb' => false,
            ]) !!}
          @else
            @include('partials.nav-fallback', [
              'location' => 'primary_navigation',
              'menuClass' => 'site-nav__list',
            ])
          @endif
        </nav>

        <button
          type="button"
          class="site-header__menu-btn nav-link"
          x-ref="menuButton"
          @click="openMenu()"
          :aria-expanded="menuOpen.toString()"
          aria-controls="site-menu-panel"
        >
          {{ __('Menu', 'sage') }}
        </button>
      </div>

      <div class="site-header__brand">
        <x-wordmark />
      </div>

      <div class="site-header__end">
        <div class="site-header__actions">
          <button
            type="button"
            class="site-header__action nav-link"
            @click="toggleSearch()"
            :aria-expanded="searchOpen.toString()"
            aria-controls="site-header-search"
          >
            {{ __('Search', 'sage') }}
          </button>

          <a class="site-header__action nav-link" href="{{ esc_url($accountUrl) }}">
            {{ __('Account', 'sage') }}
          </a>

          <a class="site-header__action site-header__bag nav-link" href="{{ esc_url($cartUrl) }}">
            {{ __('Bag', 'sage') }}
            (<span class="bag-count">{{ $cartCount }}</span>)
          </a>
        </div>

        <a class="site-header__bag-phone nav-link" href="{{ esc_url($cartUrl) }}">
          {{ __('Bag', 'sage') }}
          (<span class="bag-count">{{ $cartCount }}</span>)
        </a>
      </div>
    </div>

    <form
      id="site-header-search"
      class="site-header__search"
      role="search"
      method="get"
      action="{{ esc_url($searchAction) }}"
      x-show="searchOpen"
      x-cloak
      :class="{ 'is-open': searchOpen }"
    >
      <input type="hidden" name="post_type" value="product">
      <label class="site-header__search-label" for="site-header-search-field">
        {{ __('Search products', 'sage') }}
      </label>
      <input
        id="site-header-search-field"
        class="site-header__search-input"
        type="search"
        name="s"
        value="{{ esc_attr($searchValue) }}"
        x-ref="searchField"
      >
      <button type="submit" class="site-header__search-submit nav-link">
        {{ __('Search', 'sage') }}
      </button>
    </form>
    <noscript>
      <form class="site-header__search site-header__search--noscript" role="search" method="get" action="{{ esc_url($searchAction) }}">
        <input type="hidden" name="post_type" value="product">
        <label class="site-header__search-label" for="site-header-search-noscript">
          {{ __('Search products', 'sage') }}
        </label>
        <input
          id="site-header-search-noscript"
          class="site-header__search-input"
          type="search"
          name="s"
          value="{{ esc_attr($searchValue) }}"
        >
        <button type="submit" class="site-header__search-submit nav-link">
          {{ __('Search', 'sage') }}
        </button>
      </form>
    </noscript>
  </div>

  <div
    id="site-menu-panel"
    class="site-menu"
    x-show="menuOpen"
    x-cloak
    :class="{ 'is-open': menuOpen }"
    x-ref="menuPanel"
    role="dialog"
    aria-modal="true"
    aria-label="{{ __('Menu', 'sage') }}"
    @keydown.tab="trapFocus($event)"
  >
    <div class="site-shell site-menu__bar">
      <button
        type="button"
        class="site-header__menu-btn nav-link"
        @click="closeMenu()"
      >
        {{ __('Close', 'sage') }}
      </button>
      <x-wordmark />
      <a class="site-header__bag-phone nav-link" href="{{ esc_url($cartUrl) }}">
        {{ __('Bag', 'sage') }}
        (<span class="bag-count">{{ $cartCount }}</span>)
      </a>
    </div>

    <nav class="site-shell site-menu__nav" aria-label="{{ __('Primary', 'sage') }}">
      @if (has_nav_menu('primary_navigation'))
        {!! wp_nav_menu([
          'theme_location' => 'primary_navigation',
          'menu_class' => 'site-menu__list',
          'container' => false,
          'depth' => 1,
          'echo' => false,
          'fallback_cb' => false,
        ]) !!}
      @else
        @include('partials.nav-fallback', [
          'location' => 'primary_navigation',
          'menuClass' => 'site-menu__list',
        ])
      @endif

      <div class="site-menu__secondary">
        <button
          type="button"
          class="nav-link site-header__search-submit"
          @click="closeMenu(); toggleSearch()"
        >
          {{ __('Search', 'sage') }}
        </button>
        <a class="nav-link" href="{{ esc_url($accountUrl) }}">{{ __('Account', 'sage') }}</a>
      </div>
    </nav>
  </div>
</header>

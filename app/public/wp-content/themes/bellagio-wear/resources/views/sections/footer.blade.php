@php
  $columns = [
    'footer_shop' => __('Shop', 'sage'),
    'footer_help' => __('Help', 'sage'),
    'footer_account' => __('Account', 'sage'),
    'footer_legal' => __('Legal', 'sage'),
  ];
@endphp

<footer class="site-footer">
  <div class="site-shell site-footer__inner">
    <x-wordmark size="footer" />

    <div class="site-footer__columns">
      @foreach ($columns as $location => $heading)
        <nav class="site-footer__column" aria-label="{{ $heading }}">
          <h2 class="site-footer__heading">{{ $heading }}</h2>
          @if (has_nav_menu($location))
            {!! wp_nav_menu([
              'theme_location' => $location,
              'menu_class' => 'site-footer__list',
              'container' => false,
              'depth' => 1,
              'echo' => false,
              'fallback_cb' => false,
            ]) !!}
          @else
            @include('partials.nav-fallback', [
              'location' => $location,
              'menuClass' => 'site-footer__list',
            ])
          @endif
        </nav>
      @endforeach
    </div>
  </div>
</footer>

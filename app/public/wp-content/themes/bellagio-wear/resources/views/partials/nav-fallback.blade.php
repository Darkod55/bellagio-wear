@php
  $items = \App\bellagio_fallback_menu_items($location ?? '');
  $menuClass = $menuClass ?? 'site-nav__list';
@endphp

@if ($items !== [])
  <ul class="{{ $menuClass }}">
    @foreach ($items as $item)
      <li class="menu-item">
        <a class="nav-link" href="{{ esc_url($item['url']) }}">{{ $item['label'] }}</a>
      </li>
    @endforeach
  </ul>
@endif

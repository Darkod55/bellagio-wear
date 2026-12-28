{{--
  One product tile. Expects $tile, $brand (from the brand map) and $n (1-based).
  The whole tile is one link. Nothing inside it is a link or a button.
--}}
@php
    $logoUrl = function_exists('wp_get_attachment_url') ? (string) wp_get_attachment_url((int) $brand['logo_id']) : '';

    $photo = '';

    if ((int) $tile['image_id'] > 0 && function_exists('wp_get_attachment_image')) {
        $photo = (string) wp_get_attachment_image((int) $tile['image_id'], 'large', false, [
            'class' => 'absolute inset-0 h-full w-full ' . $brand['fit'] . ' ' . $tile['position'],
            'alt' => '',
            'loading' => 'lazy',
            'decoding' => 'async',
        ]);
    }

    $isTall = (bool) $tile['tall'];
    $tileClass = 'group relative flex min-h-[360px] flex-col gap-5 rounded-[20px] p-[26px] text-white no-underline transition-transform duration-200 hover:-translate-y-1 motion-reduce:transition-none motion-reduce:hover:translate-y-0 focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-dark-blue min-[721px]:min-h-[400px] ' . $brand['bg'];

    if ($isTall) {
        $tileClass .= ' min-[721px]:col-span-2 min-[721px]:min-h-[460px] min-[981px]:col-span-1 min-[981px]:row-span-2 min-[981px]:min-h-[400px]';
    }
@endphp
<a
  href="{{ esc_url($tile['link']) }}"
  class="{{ $tileClass }}"
  aria-labelledby="tile-{{ $n }}-logo tile-{{ $n }}-title"
  aria-describedby="tile-{{ $n }}-copy"
>
  @if ($logoUrl !== '')
    <img
      id="tile-{{ $n }}-logo"
      src="{{ esc_url($logoUrl) }}"
      alt="{{ $brand['name'] }}"
      width="{{ $brand['logo_w'] }}"
      height="{{ $brand['logo_h'] }}"
      class="block h-[30px] w-auto max-w-[180px] object-contain object-left"
    >
  @else
    <span id="tile-{{ $n }}-logo" class="sr-only">{{ $brand['name'] }}</span>
  @endif

  <div class="relative min-h-[150px] flex-1 overflow-hidden rounded-[14px] {{ $brand['panel'] }}">
    @if ($photo !== '')
      {!! $photo !!}
    @endif
  </div>

  <div class="flex items-end justify-between gap-4">
    <div>
      <h3 id="tile-{{ $n }}-title" class="m-0 font-fraunces font-semibold leading-[1.15] text-white {{ $isTall ? 'text-[32px]' : 'text-2xl' }}">{{ $tile['title'] }}</h3>
      @if ($tile['copy'] !== '')
        <p id="tile-{{ $n }}-copy" class="mb-0 mt-2 text-[15px] leading-[1.55] text-white/86">{{ $tile['copy'] }}</p>
      @endif
    </div>
    <span aria-hidden="true" class="grid size-11 shrink-0 place-items-center rounded-full border-[1.5px] border-white/60 transition-colors group-hover:bg-white group-hover:text-dark-blue">
      <svg class="size-[18px]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
        <path d="M5 12h14M13 6l6 6-6 6" />
      </svg>
    </span>
  </div>
</a>

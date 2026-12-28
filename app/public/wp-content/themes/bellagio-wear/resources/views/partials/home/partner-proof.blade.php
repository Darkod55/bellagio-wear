{{--
  Homepage partner proof. Sits directly after the Made in the USA teaser.
  Option A: logo row from the partner_logos repeater. The whole section is
  hidden until at least four logos are entered. Use a logo only with the
  distributor's permission (client to confirm per logo).
  Option B: up to two quotes from partner_quotes. Real quotes only, used with
  permission. Nothing renders when the repeater is empty.
--}}
@php
    $logos = [];
    $quotes = [];

    if (function_exists('get_field')) {
        $savedLogos = get_field('partner_logos');

        if (is_array($savedLogos)) {
            foreach ($savedLogos as $row) {
                if (! is_array($row) || count($logos) >= 12) {
                    continue;
                }

                $logo = $row['logo'] ?? 0;
                $id = is_array($logo) ? (int) ($logo['ID'] ?? 0) : (int) $logo;
                $name = trim((string) ($row['name'] ?? ''));

                if ($id < 1 || $name === '' || ! function_exists('wp_get_attachment_image_src')) {
                    continue;
                }

                $src = wp_get_attachment_image_src($id, 'medium_large');

                if (! is_array($src)) {
                    continue;
                }

                $logos[] = [
                    'src' => (string) $src[0],
                    'w' => (int) $src[1],
                    'h' => (int) $src[2],
                    'name' => $name,
                    'url' => trim((string) ($row['url'] ?? '')),
                ];
            }
        }

        $savedQuotes = get_field('partner_quotes');

        if (is_array($savedQuotes)) {
            foreach ($savedQuotes as $row) {
                if (! is_array($row) || count($quotes) >= 2) {
                    continue;
                }

                $quote = trim((string) ($row['quote'] ?? ''));
                $name = trim((string) ($row['name'] ?? ''));

                if ($quote === '' || $name === '') {
                    continue;
                }

                $role = implode(', ', array_filter([
                    trim((string) ($row['title'] ?? '')),
                    trim((string) ($row['company'] ?? '')),
                ]));

                $quotes[] = ['quote' => $quote, 'name' => $name, 'role' => $role];
            }
        }
    }

    $logoCount = count($logos);
    $quoteCount = count($quotes);
@endphp
@if ($logoCount >= 4)
  <section class="bg-light px-clamp py-28">
    <div class="container">
      <h2 class="m-0 max-w-[760px] font-fraunces text-[clamp(34px,3.8vw,54px)] font-semibold leading-[1.06] tracking-[-0.8px] text-dark-blue">
        Trusted by Distributors <em class="font-medium italic text-primary">Who Keep America Moving</em>
      </h2>

      <ul
        aria-label="{{ __('Distributor partners', 'sage') }}"
        class="m-0 mt-12 grid list-none grid-cols-2 gap-y-6 border-y border-dark-blue/15 p-0 py-7 min-[721px]:grid-cols-3 min-[981px]:grid-cols-[repeat(var(--partner-cols),minmax(0,1fr))]"
        style="--partner-cols: {{ min($logoCount, 6) }}"
      >
        @foreach ($logos as $logo)
          <li class="m-0 flex items-center justify-center px-2 min-[721px]:border-l min-[721px]:border-dark-blue/15 min-[721px]:px-5 min-[721px]:max-[980px]:nth-[3n+1]:border-l-0 min-[721px]:max-[980px]:nth-[3n+1]:pl-0 min-[721px]:max-[980px]:nth-[3n]:pr-0 min-[981px]:nth-[6n+1]:border-l-0 min-[981px]:nth-[6n+1]:pl-0 min-[981px]:nth-[6n]:pr-0 min-[981px]:last:pr-0">
            @php
                $img = '<img src="' . esc_url($logo['src']) . '" alt="' . ($logo['url'] !== '' ? '' : esc_attr($logo['name'])) . '" width="' . $logo['w'] . '" height="' . $logo['h'] . '" loading="lazy" decoding="async" class="max-h-16 w-auto max-w-full object-contain opacity-80 grayscale transition group-hover:opacity-100 group-hover:grayscale-0 motion-reduce:transition-none">';
            @endphp
            @if ($logo['url'] !== '')
              <a
                href="{{ esc_url($logo['url']) }}"
                target="_blank"
                rel="noopener"
                aria-label="{{ $logo['name'] }}"
                class="group flex items-center justify-center focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-dark-blue"
              >{!! $img !!}</a>
            @else
              <span class="group flex items-center justify-center">{!! $img !!}</span>
            @endif
          </li>
        @endforeach
      </ul>

      @if ($quoteCount > 0)
        <div class="mt-12 grid grid-cols-1 gap-10 {{ $quoteCount > 1 ? 'min-[981px]:grid-cols-2' : 'max-w-[820px]' }}">
          @foreach ($quotes as $q)
            <figure class="m-0">
              <blockquote class="m-0 font-fraunces text-[26px] font-medium leading-[1.35] text-dark-blue">
                <p class="m-0">“{{ $q['quote'] }}”</p>
              </blockquote>
              <figcaption class="mt-5 text-base">
                <strong class="font-bold">{{ $q['name'] }}</strong>@if ($q['role'] !== '')<span class="text-dark-blue/70"> · {{ $q['role'] }}</span>@endif
              </figcaption>
            </figure>
          @endforeach
        </div>
      @endif
    </div>
  </section>
@endif

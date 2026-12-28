{{--
  Homepage "How to Get Kogler". Sits directly after the product tiles.
  Two lanes in one block: buy (left) and sell (right). The audience line is a
  normal sentence under the heading, not an eyebrow label.
  Defaults are used until the buy_sell group on the front page has values.
--}}
@php
    $lanes = [
        'buy' => [
            'heading' => 'Find It Near You',
            'audience' => 'For fleets, repair shops and owner-operators',
            'body' => 'Our distributor partners stock Kogler mattresses and Goliath Steel parts close to where you are, so you get the part today, not next week.',
            'button' => 'Find a Distributor',
            'url' => \App\helpers()->pageUrlBySlug('find-a-distributor'),
        ],
        'sell' => [
            'heading' => 'Carry Kogler',
            'audience' => 'For distributors, dealers and retailers',
            'body' => 'Our distributor programs are built with the customer in mind: unbeatable value, stock that ships fast, and a sales team that supports you every step of the way.',
            'button' => 'Become a Distributor',
            'url' => \App\helpers()->pageUrlBySlug('become-a-distributor'),
        ],
    ];

    if (function_exists('get_field')) {
        $saved = get_field('buy_sell');

        foreach (['buy', 'sell'] as $key) {
            $row = is_array($saved) && is_array($saved[$key] ?? null) ? $saved[$key] : [];

            foreach (['heading', 'audience', 'body'] as $field) {
                $value = trim((string) ($row[$field] ?? ''));

                if ($value !== '') {
                    $lanes[$key][$field] = $value;
                }
            }

            $button = $row['button'] ?? null;

            if (is_array($button)) {
                $label = trim((string) ($button['title'] ?? ''));
                $url = trim((string) ($button['url'] ?? ''));

                if ($label !== '') {
                    $lanes[$key]['button'] = $label;
                }

                if ($url !== '') {
                    $lanes[$key]['url'] = $url;
                }
            }
        }
    }

    $laneClass = 'flex flex-col items-start px-8 py-12 min-[981px]:min-h-[440px] min-[981px]:px-14 min-[981px]:pb-[60px] min-[981px]:pt-16';
@endphp
<section class="bg-light px-clamp py-[120px]">
  <div class="container">
    <h2 class="m-0 font-fraunces text-[clamp(38px,4.4vw,62px)] font-semibold leading-[1.02] tracking-[-1px] text-dark-blue">
      How to Get <em class="font-medium italic text-primary">Kogler</em>
    </h2>

    <div class="mt-12 grid grid-cols-1 overflow-hidden rounded-[28px] bg-dark-blue text-white min-[981px]:grid-cols-[minmax(0,1fr)_3px_minmax(0,1fr)]">
      @foreach (['buy', 'sell'] as $key)
        @php $lane = $lanes[$key]; @endphp
        @if ($key === 'sell')
          <div aria-hidden="true" class="lane-v lane-rule my-10 hidden min-[981px]:block"></div>
          <div aria-hidden="true" class="lane-h lane-rule mx-8 h-[3px] min-[981px]:hidden"></div>
        @endif
        <div class="{{ $laneClass }}{{ $key === 'sell' ? ' bg-darker-blue' : '' }}">
          <h3 id="buy-sell-{{ $key }}" class="m-0 font-fraunces text-[clamp(34px,3.4vw,48px)] font-semibold leading-[1.05] tracking-[-0.8px]">{{ $lane['heading'] }}</h3>
          <p class="mb-0 mt-3.5 text-base font-semibold text-secondary">{{ $lane['audience'] }}</p>
          <p class="mb-9 mt-5 max-w-[480px] text-[17px] leading-[1.7] text-white/84">{{ $lane['body'] }}</p>
          <a
            href="{{ esc_url($lane['url']) }}"
            aria-describedby="buy-sell-{{ $key }}"
            class="mt-auto inline-flex items-center gap-2.5 rounded-full bg-white px-[30px] py-[17px] text-base font-bold text-dark-blue no-underline transition-transform duration-150 hover:-translate-y-px motion-reduce:transform-none motion-reduce:transition-none focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-white whitespace-nowrap max-[400px]:px-5 max-[480px]:w-full max-[480px]:justify-center"
          >
            {{ $lane['button'] }}
            <svg class="size-[18px]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
              <path d="M5 12h14M13 6l6 6-6 6" />
            </svg>
          </a>
        </div>
      @endforeach
    </div>
  </div>
</section>

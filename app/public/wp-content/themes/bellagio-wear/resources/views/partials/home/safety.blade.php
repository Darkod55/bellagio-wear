{{--
  Homepage "Built for Safety". Sits directly after the buy / sell section.
  Four points from the safety_points repeater on the front page. Defaults are
  used until it has four rows. Photos are Media Library attachment IDs.
  PENDING CLIENT CONFIRMATION (keep these editable in ACF, not hard-coded in markup):
  the CertiPUR-US / low-VOC claim in point 2, and "stainless steel clips" in point 3.
  No CertiPUR-US logo until the client supplies the approved artwork.
--}}
@php
    $points = [
        [
            'title' => 'Rested Drivers Are Safer Drivers.',
            'body' => 'A good night’s sleep in the cab means drivers start every shift alert, focused and ready for whatever the road throws at them.',
            'image_id' => 398,
            'fit' => 'cover',
        ],
        [
            'title' => 'Clean Foam, Cleaner Air.',
            'body' => 'Our mattresses are made with CertiPUR-US certified foam, tested for low VOC emissions and made without heavy metals, formaldehyde and other harmful chemicals.',
            'image_id' => 399,
            'fit' => 'contain',
        ],
        [
            'title' => 'Hookups You Can Trust.',
            'body' => 'Goliath Steel 3-in-1 assemblies are reinforced where they wear hardest, made with stainless steel clips and lines that are easy to identify at a glance.',
            'image_id' => 406,
            'fit' => 'contain',
        ],
        [
            'title' => 'A Grip That Doesn’t Quit.',
            'body' => 'Goliath Steel 8 mil diamond grip gloves are built for life in the heavy-duty world, with added texture for a sure hold and support on every job.',
            'image_id' => 413,
            'fit' => 'cover',
        ],
    ];

    // Object position per photo, keyed by attachment ID.
    $positions = [398 => 'object-[center_60%]'];

    $buttonLabel = 'See Distributor Programs';
    $buttonUrl = \App\helpers()->pageUrlBySlug('become-a-distributor');

    if (function_exists('get_field')) {
        $saved = get_field('safety_points');
        $rows = [];

        if (is_array($saved)) {
            foreach ($saved as $row) {
                if (! is_array($row) || count($rows) >= 4) {
                    continue;
                }

                $title = trim((string) ($row['title'] ?? ''));

                if ($title === '') {
                    continue;
                }

                $image = $row['image'] ?? 0;

                $rows[] = [
                    'title' => $title,
                    'body' => trim((string) ($row['body'] ?? '')),
                    'image_id' => is_array($image) ? (int) ($image['ID'] ?? 0) : (int) $image,
                    'fit' => ($row['image_fit'] ?? '') === 'contain' ? 'contain' : 'cover',
                ];
            }
        }

        if (count($rows) === 4) {
            $points = $rows;
        }

        $button = get_field('safety_button');

        if (is_array($button)) {
            $label = trim((string) ($button['title'] ?? ''));
            $url = trim((string) ($button['url'] ?? ''));

            if ($label !== '') {
                $buttonLabel = $label;
            }

            if ($url !== '') {
                $buttonUrl = $url;
            }
        }
    }
@endphp
<section class="bg-white px-clamp py-[120px]">
  <div class="container">
    <div class="flex flex-wrap items-end justify-between gap-x-16 gap-y-6">
      <h2 class="m-0 max-w-[640px] font-fraunces text-[clamp(38px,4.4vw,62px)] font-semibold leading-[1.02] tracking-[-1px] text-dark-blue">
        Safety Starts <em class="font-medium italic text-primary">Before the Key Turns</em>
      </h2>
      <p class="m-0 max-w-[460px] text-[18px] leading-[1.7] text-dark-blue/75">
        A rested driver, a secure hookup and a sure grip are key when operating or working on a truck. We build every product with that in mind.
      </p>
    </div>

    <ol class="m-0 mt-14 grid list-none grid-cols-1 gap-x-6 gap-y-10 p-0 min-[721px]:grid-cols-2 min-[981px]:grid-cols-4 min-[981px]:gap-7">
      @foreach ($points as $index => $point)
        @php
            $contain = $point['fit'] === 'contain';
            $photo = '';

            if ((int) $point['image_id'] > 0 && function_exists('wp_get_attachment_image')) {
                $photo = (string) wp_get_attachment_image((int) $point['image_id'], 'large', false, [
                    'class' => 'h-full w-full ' . ($contain ? 'object-contain' : 'object-cover ' . ($positions[(int) $point['image_id']] ?? '')),
                    'alt' => '',
                    'loading' => 'lazy',
                    'decoding' => 'async',
                ]);
            }
        @endphp
        <li class="m-0 flex flex-col">
          <div class="aspect-[4/3] overflow-hidden rounded-2xl border border-dark-blue/8 {{ $contain ? 'bg-white p-[18px]' : 'bg-dark-blue/5' }}">
            @if ($photo !== '')
              {!! $photo !!}
            @endif
          </div>
          <span aria-hidden="true" class="mt-[22px] grid size-8 place-items-center rounded-full bg-dark-blue text-[13px] font-bold text-white">{{ $index + 1 }}</span>
          <h3 class="mb-0 mt-4 font-fraunces text-[23px] font-semibold leading-[1.2] text-dark-blue">{{ $point['title'] }}</h3>
          @if ($point['body'] !== '')
            <p class="mb-0 mt-2.5 text-[15px] leading-[1.65] text-dark-blue/75">{{ $point['body'] }}</p>
          @endif
        </li>
      @endforeach
    </ol>

    <div class="mt-14 flex flex-col items-start gap-6 min-[721px]:flex-row min-[721px]:items-center min-[721px]:gap-8">
      <div aria-hidden="true" class="lane-h lane-rule lane-primary-soft h-[3px] w-full min-[721px]:w-auto min-[721px]:flex-1"></div>
      <a
        href="{{ esc_url($buttonUrl) }}"
        class="inline-flex shrink-0 items-center gap-2.5 whitespace-nowrap rounded-full bg-dark-blue px-[30px] py-[17px] text-base font-bold text-white no-underline transition-transform duration-150 hover:-translate-y-px motion-reduce:transform-none motion-reduce:transition-none focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-dark-blue"
      >
        {{ $buttonLabel }}
        <svg class="size-[18px]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
          <path d="M5 12h14M13 6l6 6-6 6" />
        </svg>
      </a>
    </div>
  </div>
</section>

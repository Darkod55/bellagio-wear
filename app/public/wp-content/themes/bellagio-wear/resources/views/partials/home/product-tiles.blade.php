{{--
  Homepage product tiles ("What We Offer"). Sits directly after the proof strip.
  Five tiles from the product_tiles repeater on the front page. Defaults are
  used until it has rows. Logos and photos are Media Library attachment IDs.
  Tile 1 is the tall one. The RV & Marine tile uses the same placeholder photo as
  the Kögler Outdoor page (190) until the client sends final photos.
--}}
@php
    // Brand tile colours and logos. Logo dimensions are the SVG viewBox size.
    $brands = [
        'sleep' => [
            'name' => 'Kögler Sleep',
            'slug' => 'kogler-sleep',
            'bg' => 'bg-primary',
            'panel' => 'bg-white',
            'fit' => 'object-contain',
            'logo_id' => 395,
            'logo_w' => 1292,
            'logo_h' => 599,
        ],
        'goliath' => [
            'name' => 'Goliath Steel',
            'slug' => 'goliath-steel',
            'bg' => 'bg-goliath-900',
            'panel' => 'bg-goliath-800',
            'fit' => 'object-cover',
            'logo_id' => 397,
            'logo_w' => 756,
            'logo_h' => 296,
        ],
        'outdoor' => [
            'name' => 'Kögler Outdoor',
            'slug' => 'kogler-outdoor',
            'bg' => 'bg-outdoor-900',
            'panel' => 'bg-outdoor-700',
            'fit' => 'object-cover',
            'logo_id' => 396,
            'logo_w' => 1292,
            'logo_h' => 599,
        ],
    ];

    $tiles = [
        [
            'title' => 'Sleeper Cab Mattresses',
            'brand' => 'sleep',
            'copy' => 'Replacement mattresses sized to fit OE sleeper cabs',
            'link' => '',
            'image_id' => 401,
            'position' => '',
            'tall' => true,
        ],
        [
            'title' => '3-in-1 Air & Electrical Assemblies',
            'brand' => 'goliath',
            'copy' => '12′ and 15′ lines in stock, built for daily coupling and uncoupling.',
            'link' => '',
            'image_id' => 405,
            'position' => '',
            'tall' => false,
        ],
        [
            'title' => 'ABS Cables',
            'brand' => 'goliath',
            'copy' => 'ABS cables that hold up to road salt, heat and vibration.',
            'link' => '',
            'image_id' => 407,
            'position' => '',
            'tall' => false,
        ],
        [
            'title' => 'Work Gloves',
            'brand' => 'goliath',
            'copy' => 'Nitrile gloves for the people doing the work.',
            'link' => '',
            'image_id' => 414,
            'position' => 'object-[center_40%]',
            'tall' => false,
        ],
        [
            'title' => 'RV & Marine Mattresses',
            'brand' => 'outdoor',
            'copy' => 'Comfort for campers, RVs and boats.',
            'link' => '',
            'image_id' => 190,
            'position' => '',
            'tall' => false,
        ],
    ];

    if (function_exists('get_field')) {
        $saved = get_field('product_tiles');
        $rows = [];

        if (is_array($saved)) {
            foreach ($saved as $row) {
                if (! is_array($row) || count($rows) >= 5) {
                    continue;
                }

                $brand = (string) ($row['brand'] ?? '');
                $title = trim((string) ($row['title'] ?? ''));

                if (! isset($brands[$brand]) || $title === '') {
                    continue;
                }

                $link = $row['link'] ?? [];
                $image = $row['image'] ?? 0;

                $rows[] = [
                    'title' => $title,
                    'brand' => $brand,
                    'copy' => trim((string) ($row['copy'] ?? '')),
                    'link' => is_array($link) ? trim((string) ($link['url'] ?? '')) : trim((string) $link),
                    'image_id' => is_array($image) ? (int) ($image['ID'] ?? 0) : (int) $image,
                    'position' => '',
                    'tall' => ! empty($row['tall']) && $rows === [],
                ];
            }
        }

        if (count($rows) === 5) {
            $tiles = $rows;
        }
    }

    foreach ($tiles as $index => $tile) {
        if ($tile['link'] === '') {
            $tiles[$index]['link'] = \App\helpers()->brandPageUrl($brands[$tile['brand']]['slug']);
        }
    }
@endphp
<section class="bg-white px-clamp pb-[120px] pt-28">
  <div class="container">
    <div class="flex flex-wrap items-end justify-between gap-x-16 gap-y-6">
      <h2 class="m-0 font-fraunces text-[clamp(38px,4.4vw,62px)] font-semibold leading-[1.02] tracking-[-1px] text-dark-blue">
        What We <em class="font-medium italic text-primary">Offer</em>
      </h2>
      <p class="m-0 max-w-[440px] text-[18px] leading-[1.7] text-dark-blue/75">
        Quality products with driver safety and comfort in mind.
      </p>
    </div>

    <div class="mt-14 grid grid-cols-1 gap-4 min-[721px]:grid-cols-2 min-[981px]:grid-cols-[minmax(0,1.15fr)_minmax(0,1fr)_minmax(0,1fr)] min-[981px]:grid-rows-2">
      @foreach ($tiles as $index => $tile)
        @include('partials.home.product-tile', [
            'tile' => $tile,
            'brand' => $brands[$tile['brand']],
            'n' => $index + 1,
        ])
      @endforeach
    </div>
  </div>
</section>

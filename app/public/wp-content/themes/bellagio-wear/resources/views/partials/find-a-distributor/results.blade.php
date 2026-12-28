{{--
  Find a Distributor — filters, cards, and map.
  Locations are published distributor_location posts. Filtering happens
  in the browser. The map uses the ACF Google Maps key and is omitted
  when that key is missing or Maps does not load.
--}}
@php
    $finder = \App\DistributorLocations::instance()->finderData();

    // Brand logos shown on a card for the categories a branch stocks.
    // Sleep is a white SVG drawn as a mask in the brand colour; Goliath is full colour.
    $finder['brands'] = [];

    foreach ([
        'sleep' => ['id' => 395, 'name' => 'Kögler Sleep', 'w' => 1292, 'h' => 599, 'mask' => true],
        'goliath' => ['id' => 397, 'name' => 'Goliath Steel', 'w' => 756, 'h' => 296, 'mask' => false],
    ] as $key => $brand) {
        $url = function_exists('wp_get_attachment_url') ? (string) wp_get_attachment_url($brand['id']) : '';

        if ($url !== '') {
            $finder['brands'][$key] = ['url' => $url, 'name' => $brand['name'], 'w' => $brand['w'], 'h' => $brand['h'], 'mask' => $brand['mask']];
        }
    }
    $count = count($finder['locations']);
    $countLabel = $count === 1 ? '1 location' : $count . ' locations';
@endphp
<section class="bg-light p-clamp-xl text-dark-blue" x-data="distributorFinder()" x-init="$nextTick(() => boot($refs.payload))">
  <script type="application/json" x-ref="payload">
    @json($finder)
  </script>

  <div class="container">
    <form class="grid gap-4 min-[1000px]:grid-cols-[minmax(0,1.4fr)_minmax(7rem,0.45fr)_minmax(7rem,0.5fr)_minmax(10rem,0.9fr)_auto] min-[1000px]:items-end" role="search" @submit.prevent>
      <div>
        <label class="block text-sm font-semibold" for="distributor-search">Search</label>
        <input id="distributor-search" class="mt-2 w-full rounded-xl border border-dark-blue/10 bg-white px-4 py-3 text-dark-blue focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-primary" type="search" placeholder="Find a Distributor" x-model="query" autocomplete="off">
      </div>

      <div>
        <label class="block text-sm font-semibold" for="distributor-zip">ZIP Code</label>
        <input id="distributor-zip" class="mt-2 w-full rounded-xl border border-dark-blue/10 bg-white px-4 py-3 text-dark-blue focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-primary" type="text" inputmode="numeric" autocomplete="postal-code" maxlength="10" spellcheck="false" x-model="zip" @blur="padZip()" :aria-invalid="zipNote !== '' ? 'true' : 'false'" aria-describedby="distributor-zip-note">
      </div>

      <div>
        <label class="block text-sm font-semibold" for="distributor-state">State</label>
        <select id="distributor-state" class="mt-2 w-full rounded-xl border border-dark-blue/10 bg-white px-4 py-3 text-dark-blue focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-primary" x-model="state">
          <option value="">State</option>
          <template x-for="item in states" :key="item">
            <option :value="item" x-text="item"></option>
          </template>
        </select>
      </div>

      <div>
        <label class="block text-sm font-semibold" for="distributor-group">Distributor</label>
        <select id="distributor-group" class="mt-2 w-full rounded-xl border border-dark-blue/10 bg-white px-4 py-3 text-dark-blue focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-primary" x-model="distributor">
          <option value="">Distributor</option>
          <template x-for="item in distributors" :key="item">
            <option :value="item" x-text="item"></option>
          </template>
        </select>
      </div>

      <div class="flex flex-wrap items-center gap-4">
        <button class="inline-flex items-center justify-center rounded-full border border-dark-blue/10 bg-white px-5 py-3 text-sm font-semibold text-dark-blue focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-primary" type="button" @click="clear()">Clear</button>
        <p class="m-0 text-sm font-semibold" aria-live="polite" x-text="countLabel">{{ $countLabel }}</p>
      </div>

      <div class="col-span-full flex flex-wrap items-end gap-x-6 gap-y-4" x-show="hasStock" x-cloak>
        <div class="w-full min-[560px]:w-auto min-[560px]:min-w-[14rem]">
          <label class="block text-sm font-semibold" for="distributor-category">Category</label>
          <select id="distributor-category" class="mt-2 w-full rounded-xl border border-dark-blue/10 bg-white px-4 py-3 text-dark-blue focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-primary" x-model="category">
            <option value="">All Categories</option>
            <option value="sleep">Kögler Sleep</option>
            <option value="goliath">Goliath Steel</option>
          </select>
        </div>

        <label class="flex min-h-12 cursor-pointer items-center gap-3 text-sm font-semibold" for="distributor-stocking">
          <input id="distributor-stocking" class="peer sr-only" type="checkbox" role="switch" x-model="stockingOnly">
          <span class="relative inline-block h-7 w-12 shrink-0 rounded-full border border-dark-blue/20 bg-white transition-colors after:absolute after:left-0.5 after:top-0.5 after:size-5 after:rounded-full after:bg-dark-blue/40 after:transition-transform after:content-[''] peer-checked:border-primary peer-checked:bg-primary peer-checked:after:translate-x-5 peer-checked:after:bg-white peer-focus-visible:outline-2 peer-focus-visible:outline-offset-2 peer-focus-visible:outline-primary motion-reduce:transition-none motion-reduce:after:transition-none" aria-hidden="true"></span>
          Stocking Distributors Only
        </label>
      </div>

      <p id="distributor-zip-note" class="col-span-full m-0 text-sm font-semibold" x-show="zipNote" x-cloak role="status" x-text="zipNote"></p>
    </form>

    {{--
      The map canvas is a separate div from the sticky box. The Maps
      JavaScript API sets position:relative and overflow:hidden on the
      element it is given. Those inline styles beat the sticky class, and
      the top offset then pushes that relative box down by the header height.
    --}}
    <div class="mt-8 grid grid-cols-1 gap-6" :class="showMap && 'min-[1000px]:grid-cols-2'">
      <div class="order-2 min-w-0 min-[1000px]:order-1">
        <div class="grid grid-cols-1 gap-4 min-[1000px]:grid-cols-2" id="distributor-results">
          <template x-for="loc in shown" :key="loc.id">
            <article
              class="flex scroll-mt-[calc(var(--site-header-h,7rem)+1rem)] flex-col rounded-3xl bg-white p-6 outline outline-2 outline-offset-2"
              :id="'distributor-card-' + loc.id"
              :class="active === loc.id ? 'outline-primary' : 'outline-transparent'"
              @click="select(loc.id)"
            >
              <p class="m-0 text-sm font-semibold text-primary" x-show="loc.distributor" x-text="loc.distributor"></p>
              <h6 class="mb-2 mt-1 text-dark-blue" x-text="loc.name"></h6>
              <p class="m-0 mb-3 text-sm font-semibold text-dark-blue/70" x-show="loc.miles != null" x-text="milesLabel(loc.miles)"></p>
              <p class="mb-4 text-dark-blue/80" x-show="loc.address" x-text="loc.address"></p>
              <div class="mt-auto flex items-end justify-between gap-4">
                <div class="min-w-0">
                  <p class="mb-3" x-show="loc.phone && loc.tel">
                    <a class="font-semibold text-dark-blue no-underline hover:underline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-primary" :href="'tel:' + loc.tel" x-text="loc.phone" @click.stop></a>
                  </p>
                  <p class="m-0" x-show="loc.directions">
                    <a class="font-semibold text-primary no-underline hover:underline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-primary" :href="loc.directions" target="_blank" rel="noopener noreferrer" @click.stop>
                      Directions<span class="sr-only"> {{ __('(opens in a new tab)', 'sage') }}</span>
                    </a>
                  </p>
                </div>
                <ul class="m-0 flex shrink-0 list-none flex-col items-end gap-2 p-0" x-show="stockLogos(loc).length" aria-label="{{ __('Stocks', 'sage') }}">
                  <template x-for="logo in stockLogos(loc)" :key="logo.key">
                    <li class="m-0 flex items-center justify-end">
                      <template x-if="logo.mask">
                        <span class="block h-6 bg-primary" role="img" :aria-label="logo.name" :style="`aspect-ratio: ${logo.w} / ${logo.h}; -webkit-mask: url(${logo.url}) center / contain no-repeat; mask: url(${logo.url}) center / contain no-repeat`"></span>
                      </template>
                      <template x-if="! logo.mask">
                        <img class="block h-6 w-auto" :src="logo.url" :alt="logo.name" :width="logo.w" :height="logo.h" loading="lazy" decoding="async">
                      </template>
                    </li>
                </template>
                  </ul>
              </div>
            </article>
          </template>
          <div x-ref="more" class="col-span-full h-px" x-show="drawn < visible.length" aria-hidden="true"></div>
        </div>
      </div>

      <div class="order-1 min-w-0 min-[1000px]:order-2" x-show="showMap" x-cloak>
        <div class="aspect-[4/3] w-full min-[1000px]:sticky min-[1000px]:top-[calc(var(--site-header-h,7rem)+1rem)]">
          <div class="relative h-full w-full">
            <div
              class="h-full w-full overflow-hidden rounded-3xl bg-light-blue"
              x-ref="map"
              role="region"
              aria-label="{{ __('Map', 'sage') }}"
            ></div>
            <div
              x-ref="popup"
              x-show="popupLocations.length"
              x-cloak
              class="absolute z-20 flex max-h-[70%] w-[min(100%,16rem)] flex-col rounded-2xl border border-dark-blue/10 bg-white text-xs text-dark-blue"
              @mouseenter="holdPopup()"
              @mouseleave="scheduleHidePopup()"
              @click.stop
            >
              <button
                type="button"
                class="absolute top-1.5 right-1.5 grid size-6 place-items-center rounded-full text-dark-blue hover:bg-light focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-primary"
                @click="hidePopup()"
                aria-label="{{ __('Close', 'sage') }}"
              >
                <span aria-hidden="true">×</span>
              </button>
              <div class="overflow-y-auto p-3 pr-8">
                <template x-for="loc in popupLocations" :key="loc.id">
                  <div class="border-t border-dark-blue/10 pt-2 first:border-t-0 first:pt-0">
                    <p class="m-0 font-semibold text-primary" x-show="loc.distributor" x-text="loc.distributor"></p>
                    <p class="mt-0.5 mb-1 font-semibold text-dark-blue" x-show="loc.name" x-text="loc.name"></p>
                    <ul class="m-0 mb-1 flex list-none flex-wrap items-center gap-x-3 gap-y-1 p-0" x-show="stockLogos(loc).length" aria-label="{{ __('Stocks', 'sage') }}">
                      <template x-for="logo in stockLogos(loc)" :key="logo.key">
                        <li class="m-0 flex items-center">
                          <template x-if="logo.mask">
                            <span class="block h-6 bg-primary" role="img" :aria-label="logo.name" :style="`aspect-ratio: ${logo.w} / ${logo.h}; -webkit-mask: url(${logo.url}) center / contain no-repeat; mask: url(${logo.url}) center / contain no-repeat`"></span>
                          </template>
                          <template x-if="! logo.mask">
                            <img class="block h-6 w-auto" :src="logo.url" :alt="logo.name" :width="logo.w" :height="logo.h" loading="lazy" decoding="async">
                          </template>
                        </li>
                      </template>
                    </ul>
                    <p class="mb-1 text-dark-blue/80" x-show="loc.address" x-text="loc.address"></p>
                    <p class="mb-1" x-show="loc.phone && loc.tel">
                      <a class="font-semibold text-dark-blue no-underline hover:underline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-primary" :href="'tel:' + loc.tel" x-text="loc.phone"></a>
                    </p>
                    <p class="m-0" x-show="loc.directions">
                      <a class="font-semibold text-primary no-underline hover:underline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-primary" :href="loc.directions" target="_blank" rel="noopener noreferrer">
                        Directions<span class="sr-only"> {{ __('(opens in a new tab)', 'sage') }}</span>
                      </a>
                    </p>
                  </div>
                </template>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

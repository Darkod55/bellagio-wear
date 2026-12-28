{{--
  Homepage hero. Sits under the site header. The proof strip follows
  in the front-page template. Title and intro are ACF fields on the front
  page when that plugin is installed.

  Playlist videos are Media Library attachment IDs. Set them in $videoIds
  below (video 1, video 2, video 3). Optional posters are $posterIds in the
  same order. 0, a missing attachment, or a non-video is skipped.
--}}
@php
    $line1 = \App\helpers()->pageField('hero_title_line_1', 'Built for the Road.');
    $line2 = \App\helpers()->pageField('hero_title_line_2', 'Priced for the Business.');
    $text = \App\helpers()->pageField('hero_text', 'Kogler sleeper mattresses and Goliath Steel parts, made and stocked in the USA and sold through distributors who keep trucks moving.');

    // Button from an ACF link field, with a default label and URL.
    $heroButton = static function (string $field, string $label, string $slug): array {
        $url = \App\helpers()->pageUrlBySlug($slug);

        if (function_exists('get_field')) {
            $value = get_field($field);

            if (is_array($value)) {
                $valueLabel = trim((string) ($value['title'] ?? ''));
                $valueUrl = trim((string) ($value['url'] ?? ''));

                if ($valueLabel !== '') {
                    $label = $valueLabel;
                }

                if ($valueUrl !== '') {
                    $url = $valueUrl;
                }

                return ['label' => $label, 'url' => $url, 'target' => (string) ($value['target'] ?? '')];
            }
        }

        return ['label' => $label, 'url' => $url, 'target' => ''];
    };

    $primary = $heroButton('hero_button_primary', 'Find a Distributor', 'find-a-distributor');
    $secondary = $heroButton('hero_button_secondary', 'Become a Distributor', 'become-a-distributor');

    // TODO: set video 1 to its Media Library attachment ID.
    // While it stays 0, the homepage mp4 below plays so the hero is not blank.
    // Leave video 2 and video 3 at 0 until those files are in the library.
    $videoIds = [367, 439];

    // Optional poster image ID for the video in the same slot. 0 means none.
    // Video 1 keeps the current cover while its poster ID is 0.
    $posterIds = [369];

    $attachmentUrl = static function (int $id, string $prefix): string {
        if ($id < 1 || ! function_exists('wp_get_attachment_url') || ! function_exists('get_post_mime_type')) {
            return '';
        }

        $mime = (string) get_post_mime_type($id);

        if ($mime === '' || ! str_starts_with($mime, $prefix)) {
            return '';
        }

        $url = wp_get_attachment_url($id);

        return is_string($url) ? $url : '';
    };

    $fallbackVideo = function_exists('content_url')
        ? content_url('uploads/2026/11/kogler-new-video-homepage.mp4')
        : '';
    $fallbackPoster = function_exists('content_url')
        ? content_url('uploads/2026/11/kogler-new-video-homepage-cover.webp')
        : '';

    $clips = [];

    foreach ($videoIds as $index => $id) {
        $id = (int) $id;
        $src = $attachmentUrl($id, 'video/');
        $usingFallback = false;

        if ($src === '' && $index === 0 && $id === 0) {
            $src = $fallbackVideo;
            $usingFallback = true;
        }

        if ($src === '') {
            continue;
        }

        $posterId = (int) ($posterIds[$index] ?? 0);
        $poster = $attachmentUrl($posterId, 'image/');

        if ($poster === '' && $usingFallback && $posterId === 0) {
            $poster = $fallbackPoster;
        }

        $clips[] = [
            'src' => $src,
            'poster' => $poster,
        ];
    }

    $clipCount = count($clips);
    $posterUrl = $clips[0]['poster'] ?? ($videoIds[0] === 0 ? $fallbackPoster : '');
@endphp
<section
  class="relative overflow-hidden bg-darker-blue text-white"
  style="height: calc(100vh - var(--site-header-h, 7rem)); height: calc(100svh - var(--site-header-h, 7rem));"
  x-data="heroPlaylist({{ (int) $clipCount }})"
>
  <div
    class="absolute inset-0 bg-darker-blue bg-cover bg-center"
    @if ($posterUrl !== '') style="background-image: url('{{ esc_url($posterUrl) }}')" @endif
  >
    @foreach ($clips as $index => $clip)
      <video
        x-ref="clip{{ $index }}"
        class="absolute inset-0 h-full w-full object-cover{{ $clipCount > 1 ? ' transition-opacity duration-1000 motion-reduce:transition-none' : '' }}"
        @if ($clipCount > 1)
          style="opacity: {{ $index === 0 ? '1' : '0' }}; z-index: {{ $index === 0 ? '10' : '0' }}"
          :style="{ opacity: active === {{ (int) $index }} ? 1 : 0, zIndex: active === {{ (int) $index }} ? 10 : 0 }"
        @endif
        src="{{ esc_url($clip['src']) }}"
        @if ($clip['poster'] !== '') poster="{{ esc_url($clip['poster']) }}" @endif
        @if ($index === 0) autoplay @endif
        muted
        playsinline
        @if ($clipCount === 1) loop @endif
        preload="{{ $clipCount === 1 ? 'metadata' : ($index <= 1 ? 'auto' : 'none') }}"
        @if ($clipCount > 1)
          x-on:timeupdate="onTime($event, {{ (int) $index }})"
          x-on:ended="onEnded({{ (int) $index }})"
        @endif
        aria-hidden="true"
        tabindex="-1"
      ></video>
    @endforeach
  </div>

  <div class="relative z-10 flex h-full flex-col justify-end px-clamp pb-16 min-[641px]:pb-[88px]">
    {{-- Scrim: full-bleed wash anchored bottom left, under the copy and the actions. --}}
    <div
      class="pointer-events-none absolute inset-0 -z-10"
      aria-hidden="true"
      style="background: radial-gradient(ellipse 90% 85% at 25% 100%, color-mix(in srgb, var(--color-darker-blue) 88%, transparent) 0%, color-mix(in srgb, var(--color-darker-blue) 74%, transparent) 58%, transparent 100%)"
    ></div>
    <div class="container">
      <div class="relative">
        <h1 class="m-0 max-w-[1100px] text-balance font-fraunces text-[clamp(48px,6.2vw,88px)] font-semibold leading-[0.98] tracking-[-1.5px] text-white">
          {{ $line1 }}<br>
          <em class="font-medium italic text-secondary">{{ $line2 }}</em>
        </h1>

        <div class="mt-8 grid grid-cols-1 items-end gap-6 min-[1025px]:grid-cols-[minmax(0,560px)_auto] min-[1025px]:justify-between min-[1025px]:gap-x-12 min-[1025px]:gap-y-7">
          <p class="m-0 font-jakarta text-lg leading-[1.65] text-white/90">{{ $text }}</p>
          <div class="flex flex-wrap items-center gap-4">
            <a
              class="inline-flex items-center justify-center rounded-full bg-white px-[30px] py-[17px] text-base font-bold text-dark-blue no-underline transition-transform duration-150 hover:-translate-y-px motion-reduce:transform-none motion-reduce:transition-none focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-white max-[480px]:w-full"
              href="{{ esc_url($primary['url']) }}"
              @if ($primary['target'] !== '') target="{{ esc_attr($primary['target']) }}" rel="noopener" @endif
            >{{ $primary['label'] }}</a>
            <a
              class="inline-flex items-center justify-center rounded-full border-[1.5px] border-white/70 bg-transparent px-[30px] py-[17px] text-base font-bold text-white no-underline transition-colors duration-150 hover:border-white hover:bg-white/10 motion-reduce:transition-none focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-white max-[480px]:w-full"
              href="{{ esc_url($secondary['url']) }}"
              @if ($secondary['target'] !== '') target="{{ esc_attr($secondary['target']) }}" rel="noopener" @endif
            >{{ $secondary['label'] }}</a>
            <button
              type="button"
              class="ml-2 grid size-12 place-items-center rounded-full border-[1.5px] border-white/55 text-white hover:bg-white/10 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-white max-[480px]:ml-0"
              @click="toggle()"
              :aria-label="playing ? 'Pause background video' : 'Play background video'"
              :aria-pressed="(! playing).toString()"
            >
              <svg x-show="playing" class="size-4" viewBox="0 0 16 16" fill="currentColor" aria-hidden="true">
                <rect x="3" y="2" width="3.5" height="12" rx="1" />
                <rect x="9.5" y="2" width="3.5" height="12" rx="1" />
              </svg>
              <svg x-show="! playing" x-cloak class="size-4" viewBox="0 0 16 16" fill="currentColor" aria-hidden="true">
                <path d="M4.5 2.8a1 1 0 0 1 1.5-.86l7 4.2a1 1 0 0 1 0 1.72l-7 4.2A1 1 0 0 1 4.5 13.2z" />
              </svg>
            </button>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

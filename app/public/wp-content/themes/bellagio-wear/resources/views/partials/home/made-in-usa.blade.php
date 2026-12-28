{{--
  Homepage Made in the USA teaser. Sits directly after Built for Safety.
  Left: plant photo with the Process & Warranty video teaser. Right: copy.
  Image 339 is the Cleveland plant photo from Who We Are. Its top and bottom
  edges are curved and transparent, so the img is scaled up 20% to crop them. Video 111 is the
  mattress video already in the library. With no video, the play row is hidden.
  The full manufacturing story stays on Who We Are.
--}}
@php
    $attachmentId = static function ($value): int {
        if (is_numeric($value)) {
            return (int) $value;
        }

        if (is_array($value)) {
            return (int) ($value['ID'] ?? $value['id'] ?? 0);
        }

        return 0;
    };

    $line1 = \App\helpers()->pageField('usa_title_line_1', 'Built in Tennessee.');
    $line2 = \App\helpers()->pageField('usa_title_line_2', 'Backed by People Who Know Trucks.');
    $text = \App\helpers()->pageField('usa_text', 'Our Cleveland, TN plant builds 300+ sleeper mattresses a day! Our team has spent their careers in the heavy-duty aftermarket, dedicating their craft to making sure drivers stay rested.');

    $imageId = 339;
    $videoId = 111;
    $linkLabel = 'Meet Kogler-USA';
    $linkUrl = \App\helpers()->pageUrlBySlug('who-we-are');

    if (function_exists('get_field')) {
        $savedImage = $attachmentId(get_field('usa_image'));
        $savedVideo = $attachmentId(get_field('usa_video'));
        $imageId = $savedImage > 0 ? $savedImage : $imageId;
        $videoId = $savedVideo > 0 ? $savedVideo : $videoId;

        $link = get_field('usa_link');

        if (is_array($link)) {
            $label = trim((string) ($link['title'] ?? ''));
            $url = trim((string) ($link['url'] ?? ''));

            if ($label !== '') {
                $linkLabel = $label;
            }

            if ($url !== '') {
                $linkUrl = $url;
            }
        }
    }

    $imageUrl = '';
    $imageAlt = '';
    $imageW = 0;
    $imageH = 0;

    if ($imageId > 0 && function_exists('wp_get_attachment_image_src')) {
        $src = wp_get_attachment_image_src($imageId, 'full');

        if (is_array($src)) {
            [$imageUrl, $imageW, $imageH] = [(string) $src[0], (int) $src[1], (int) $src[2]];
            $imageAlt = trim(wp_strip_all_tags((string) get_post_meta($imageId, '_wp_attachment_image_alt', true)));
        }
    }

    if ($imageAlt === '') {
        $imageAlt = 'Kogler team building sleeper mattresses in Cleveland, TN';
    }

    $videoUrl = '';

    if ($videoId > 0 && function_exists('wp_get_attachment_url')) {
        $resolved = wp_get_attachment_url($videoId);
        $videoUrl = is_string($resolved) ? $resolved : '';
    }

    if ($videoUrl === '' && function_exists('content_url')) {
        $videoUrl = content_url('uploads/2026/08/kogler-video-mattress.mp4');
    }
@endphp
<section class="bg-dark-blue px-clamp py-[120px] text-white">
  <div class="container grid grid-cols-1 items-center gap-10 min-[981px]:grid-cols-[minmax(0,7fr)_minmax(0,5fr)] min-[981px]:gap-[72px]">
    <div x-data="{ playing: false }" class="relative aspect-[4/3] overflow-hidden rounded-[22px] bg-darker-blue min-[641px]:aspect-[16/10]">
      <div x-show="! playing" class="absolute inset-0">
        @if ($imageUrl !== '')
          <img
            src="{{ esc_url($imageUrl) }}"
            alt="{{ $imageAlt }}"
            @if ($imageW > 0 && $imageH > 0) width="{{ $imageW }}" height="{{ $imageH }}" @endif
            class="absolute inset-0 h-full w-full scale-[1.2] object-cover"
            loading="lazy"
            decoding="async"
          >
        @endif
        <div
          class="pointer-events-none absolute inset-0"
          aria-hidden="true"
          style="background: linear-gradient(180deg, transparent 45%, color-mix(in srgb, var(--color-darker-blue) 85%, transparent) 100%)"
        ></div>
        @if ($videoUrl !== '')
          <div class="absolute bottom-[26px] left-7 right-7 flex items-center gap-4">
            <button
              type="button"
              class="grid size-14 shrink-0 place-items-center rounded-full bg-white text-dark-blue transition-transform hover:-translate-y-px motion-reduce:transform-none motion-reduce:transition-none focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-white min-[641px]:size-16"
              @click="playing = true; $nextTick(() => $refs.v.play())"
              aria-label="{{ __('Play the Process and Warranty video', 'sage') }}"
            >
              <svg class="size-[22px]" viewBox="0 0 28 28" fill="currentColor" aria-hidden="true">
                <path d="M10 7.2a1.2 1.2 0 0 1 1.8-1.04l9 5.8a1.2 1.2 0 0 1 0 2.08l-9 5.8A1.2 1.2 0 0 1 10 18.8z" />
              </svg>
            </button>
            <span class="text-base font-semibold">Watch: Process &amp; Warranty</span>
          </div>
        @endif
      </div>

      @if ($videoUrl !== '')
        <video
          x-ref="v"
          x-show="playing"
          x-cloak
          class="absolute inset-0 h-full w-full bg-darker-blue object-cover"
          src="{{ esc_url($videoUrl) }}"
          @if ($imageUrl !== '') poster="{{ esc_url($imageUrl) }}" @endif
          controls
          playsinline
          preload="none"
        ></video>
      @endif
    </div>

    <div class="min-w-0">
      <h2 class="m-0 font-fraunces text-[clamp(36px,3.8vw,54px)] font-semibold leading-[1.06] tracking-[-0.8px]">
        {{ $line1 }} <em class="font-medium italic text-secondary">{{ $line2 }}</em>
      </h2>
      <p class="mb-0 mt-6 max-w-[500px] text-[18px] leading-[1.7] text-white/84">{{ $text }}</p>
      <div aria-hidden="true" class="lane-h lane-rule lane-secondary-soft mt-10 h-[3px] max-w-[500px]"></div>
      <a
        href="{{ esc_url($linkUrl) }}"
        class="mt-7 inline-flex items-center gap-2.5 border-b-2 border-secondary pb-1 text-base font-bold text-white no-underline hover:text-secondary focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-white"
      >
        {{ $linkLabel }}
        <svg class="size-[18px]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
          <path d="M5 12h14M13 6l6 6-6 6" />
        </svg>
      </a>
    </div>
  </div>
</section>

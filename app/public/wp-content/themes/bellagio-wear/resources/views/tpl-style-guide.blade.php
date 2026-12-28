{{--
  Template Name: Style guide
--}}

@extends('layouts.style-guide')

@section('content')
  @php
    $colours = [
      ['name' => 'white', 'hex' => '#ffffff'],
      ['name' => 'ink', 'hex' => '#161514'],
      ['name' => 'ink-soft', 'hex' => '#3a3835'],
      ['name' => 'muted', 'hex' => '#65625d'],
      ['name' => 'disabled', 'hex' => '#757169'],
      ['name' => 'field', 'hex' => '#8c8882'],
      ['name' => 'line', 'hex' => '#dad9d6'],
      ['name' => 'stone', 'hex' => '#ecedee'],
      ['name' => 'error', 'hex' => '#9b2c1f'],
      ['name' => 'focus', 'hex' => '#4a6e9c'],
    ];
  @endphp

  <div class="style-guide">
    <header class="style-guide__header">
      <x-wordmark />
      <p class="style-guide__kicker">Brand foundations</p>
    </header>

    <x-heading level="h1" size="h1">Style guide</x-heading>

    <section class="style-guide__section" aria-labelledby="sg-colour">
      <x-heading id="sg-colour" level="h2" size="h2">Colour</x-heading>
      <ul class="style-guide__swatches">
        @foreach ($colours as $colour)
          <li class="style-guide__swatch">
            <span class="style-guide__chip style-guide__chip--{{ $colour['name'] }}" aria-hidden="true"></span>
            <span class="style-guide__swatch-name">{{ $colour['name'] }}</span>
            <span class="style-guide__swatch-hex">{{ $colour['hex'] }}</span>
          </li>
        @endforeach
      </ul>
    </section>

    <section class="style-guide__section" aria-labelledby="sg-type">
      <x-heading id="sg-type" level="h2" size="h2">Type</x-heading>

      <div class="style-guide__type">
        <p class="style-guide__meta">wordmark · Forum · text-wordmark</p>
        <x-wordmark />
      </div>

      <div class="style-guide__type">
        <p class="style-guide__meta">h1 · Forum · text-h1</p>
        <x-heading level="h1" size="h1">Chloé ruffled lavallière blouse in check silk habotai</x-heading>
      </div>

      <div class="style-guide__type">
        <p class="style-guide__meta">h2 · Forum · text-h2</p>
        <x-heading level="h2" size="h2">Givenchy Shark Pinch boots in leather</x-heading>
      </div>

      <div class="style-guide__type">
        <p class="style-guide__meta">h3 · Forum · text-h3</p>
        <x-heading level="h3" size="h3">Miu Miu cashmere cardigan</x-heading>
      </div>

      <div class="style-guide__type">
        <p class="style-guide__meta">product · Forum · text-product</p>
        <x-heading level="h1" size="product">Givenchy Boudoir heeled mules in laminated leather</x-heading>
      </div>

      <div class="style-guide__type">
        <p class="style-guide__meta">h1 level with h2 size</p>
        <x-heading level="h1" size="h2">ISABEL MARANT Myza top</x-heading>
      </div>

      <div class="style-guide__type">
        <p class="style-guide__meta">sm · Hanken Grotesk · text-sm</p>
        <p class="style-guide__sample-sm">ISABEL MARANT small Yenky bag</p>
      </div>

      <div class="style-guide__type">
        <p class="style-guide__meta">button · Hanken Grotesk · text-button</p>
        <p class="style-guide__sample-button">Diesel mini shirt dress with metallic effect</p>
      </div>

      <div class="style-guide__type">
        <p class="style-guide__meta">base · Hanken Grotesk · text-base</p>
        <p class="style-guide__sample-base">Diesel regular high waist 1971 D-Sent jeans. Chloé Jelly mules. Miu Miu leather pumps.</p>
      </div>
    </section>

    <section class="style-guide__section" aria-labelledby="sg-wordmark">
      <x-heading id="sg-wordmark" level="h2" size="h2">Wordmark</x-heading>
      <div class="style-guide__row">
        <x-wordmark />
      </div>
      <div class="style-guide__dark focus-on-dark">
        <x-wordmark />
      </div>
    </section>

    <section class="style-guide__section" aria-labelledby="sg-heading">
      <x-heading id="sg-heading" level="h2" size="h2">Heading</x-heading>
      <div class="style-guide__stack">
        <x-heading level="h1" size="h1">Chloé ruffled lavallière blouse in check silk habotai</x-heading>
        <x-heading level="h2" size="h2">Givenchy Shark Pinch boots in leather</x-heading>
        <x-heading level="h3" size="h3">Miu Miu cashmere cardigan</x-heading>
        <x-heading level="h2" size="product">Givenchy Boudoir heeled mules in laminated leather</x-heading>
      </div>
    </section>

    <section class="style-guide__section" aria-labelledby="sg-button">
      <x-heading id="sg-button" level="h2" size="h2">Button</x-heading>
      <div class="style-guide__stack">
        <p class="style-guide__meta">Default button</p>
        <x-button>Add to bag</x-button>
        <p class="style-guide__meta">Link button</p>
        <x-button href="{{ home_url('/') }}">Continue shopping</x-button>
        <p class="style-guide__meta">Full width</p>
        <x-button :full="true">Checkout</x-button>
        <p class="style-guide__meta">Disabled</p>
        <x-button :disabled="true">Sold out</x-button>
        <p class="style-guide__meta">Loading</p>
        <x-button :loading="true">Adding to bag</x-button>
        <p class="style-guide__meta">Disabled link</p>
        <x-button href="{{ home_url('/') }}" :disabled="true">Unavailable link</x-button>
      </div>
    </section>

    <section class="style-guide__section" aria-labelledby="sg-text-link">
      <x-heading id="sg-text-link" level="h2" size="h2">Text link</x-heading>
      <p class="style-guide__sample-base">
        Read the
        <x-text-link href="#sg-text-link">care notes</x-text-link>
        for this piece.
      </p>
      <nav aria-label="Sample">
        <a class="nav-link" href="#sg-text-link">Nav link, underline on hover</a>
      </nav>
    </section>

    <section class="style-guide__section" aria-labelledby="sg-field">
      <x-heading id="sg-field" level="h2" size="h2">Field</x-heading>
      <div class="style-guide__fields">
        <x-field
          label="Email"
          name="email"
          type="email"
          help="We send order notes to this address."
        />
        <x-field
          label="Country"
          name="country"
          as="select"
        >
          <option value="">Choose a country</option>
          <option value="it">Italy</option>
          <option value="fr">France</option>
        </x-field>
        <x-field
          label="Note"
          name="note"
          as="textarea"
          help="Optional delivery note."
        />
        <x-field
          label="Postcode"
          name="postcode"
          error="Enter a postcode."
        />
        <x-field
          label="Disabled"
          name="disabled-field"
          value="Unavailable"
          :disabled="true"
        />
      </div>
    </section>

    <section class="style-guide__section" aria-labelledby="sg-size">
      <x-heading id="sg-size" level="h2" size="h2">Size option</x-heading>
      <div class="style-guide__sizes" role="group" aria-label="Size">
        <x-size-option>36</x-size-option>
        <x-size-option :selected="true">38</x-size-option>
        <x-size-option>40</x-size-option>
        <x-size-option :sold-out="true">42</x-size-option>
      </div>
    </section>

    <section class="style-guide__section" aria-labelledby="sg-disclosure">
      <x-heading id="sg-disclosure" level="h2" size="h2">Disclosure</x-heading>
      <x-disclosure summary="Details">
        <p>Chloé ruffled lavallière blouse in check silk habotai. Dry clean only.</p>
      </x-disclosure>
      <x-disclosure summary="Delivery and returns" :open="true">
        <p>Complimentary delivery on orders over the stated threshold. Returns accepted within 14 days.</p>
      </x-disclosure>
    </section>

    <section class="style-guide__section" aria-labelledby="sg-card">
      <x-heading id="sg-card" level="h2" size="h2">Product card and grid</x-heading>
      @php
        $styleGuideProducts = [];

        if (function_exists('wc_get_products')) {
          $styleGuideProducts = wc_get_products([
            'status' => 'publish',
            'limit' => 8,
            'orderby' => 'date',
            'order' => 'DESC',
            'return' => 'objects',
          ]);
        }
      @endphp

      @if ($styleGuideProducts !== [])
        <x-product-grid>
          @foreach ($styleGuideProducts as $index => $styleGuideProduct)
            @if ($styleGuideProduct instanceof \WC_Product)
              <li>
                <x-product-card :product="$styleGuideProduct" :eager="$index === 0" />
              </li>
            @endif
          @endforeach
        </x-product-grid>
      @else
        <p class="style-guide__meta">Publish products to preview the card and grid.</p>
        <x-product-image alt="Missing product photo" />
      @endif
    </section>

    <section class="style-guide__section" aria-labelledby="sg-image">
      <x-heading id="sg-image" level="h2" size="h2">Product image</x-heading>
      <div class="style-guide__images">
        <figure class="style-guide__image-card">
          <x-product-image alt="Chloé Jelly mules" />
          <figcaption class="style-guide__meta">Chloé Jelly mules</figcaption>
        </figure>
        <figure class="style-guide__image-card">
          <x-product-image alt="Miu Miu leather pumps" />
          <figcaption class="style-guide__meta">Miu Miu leather pumps</figcaption>
        </figure>
        <figure class="style-guide__image-card">
          <x-product-image alt="ISABEL MARANT small Yenky bag" />
          <figcaption class="style-guide__meta">ISABEL MARANT small Yenky bag</figcaption>
        </figure>
      </div>
    </section>
  </div>
@endsection

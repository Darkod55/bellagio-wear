{{--
  Homepage proof strip. Sits flush under the hero. No heading, no links.
  Five facts: big text, optional unit, small text. Defaults are used until
  the proof_strip repeater on the front page has rows.
  TODO: "Next day" is pending client confirmation (2027 catalogue says 3–5 days).
--}}
@php
    $items = [
        ['big' => 'Made in the USA', 'unit' => '', 'small' => 'Mattresses built in our own plant in Cleveland, TN'],
        ['big' => '300+', 'unit' => '', 'small' => 'Quality mattresses built every day'],
        ['big' => 'Next day', 'unit' => '', 'small' => 'Our standard product ships next day for fast, on-demand delivery'],
        ['big' => '50+', 'unit' => 'Yrs in HD', 'small' => 'Our leadership understands what you and your customers need'],
        ['big' => '1000+', 'unit' => 'Fleets', 'small' => 'A trusted brand for fleets nationwide'],
    ];

    if (function_exists('get_field')) {
        $saved = get_field('proof_strip');
        $rows = [];

        if (is_array($saved)) {
            foreach ($saved as $row) {
                if (! is_array($row) || count($rows) >= 5) {
                    continue;
                }

                $big = trim((string) ($row['big'] ?? ''));
                $small = trim((string) ($row['small'] ?? ''));

                if ($big === '' && $small === '') {
                    continue;
                }

                $rows[] = [
                    'big' => $big,
                    'unit' => trim((string) ($row['unit'] ?? '')),
                    'small' => $small,
                ];
            }
        }

        if ($rows !== []) {
            $items = $rows;
        }
    }
@endphp
<section aria-label="{{ __('Kogler at a glance', 'sage') }}" class="m-0 bg-white px-clamp">
  <div class="container border-b border-dark-blue/15">
    <ul class="m-0 grid list-none grid-cols-2 p-0 min-[981px]:grid-cols-[minmax(0,1.35fr)_repeat(4,minmax(0,1fr))]">
      @foreach ($items as $item)
        <li class="flex min-w-0 flex-col gap-2.5 border-l border-dark-blue/15 px-7 py-[38px] text-left min-[981px]:max-[1199px]:px-5 min-[981px]:max-[1199px]:first:pl-0 min-[981px]:max-[1199px]:last:pr-0 first:border-l-0 first:pl-0 last:pr-0 max-[980px]:border-l-0 max-[980px]:border-t max-[980px]:py-7 max-[980px]:pl-0 max-[980px]:pr-4 max-[980px]:first:col-span-2 max-[980px]:first:border-t-0 max-[980px]:last:pr-4">
          <strong class="font-fraunces text-[32px] max-[419px]:text-[28px] min-[981px]:max-[1199px]:text-[28px] font-semibold leading-[1.05] tracking-[-0.5px] text-dark-blue whitespace-nowrap max-[720px]:whitespace-normal">
            {{ $item['big'] }}@if ($item['unit'] !== '') <span class="text-[19px] max-[419px]:text-[17px] min-[981px]:max-[1199px]:text-[17px] font-medium tracking-normal text-primary">{{ $item['unit'] }}</span>@endif
          </strong>
          @if ($item['small'] !== '')
            <span class="text-sm leading-[1.5] text-dark-blue/72">{{ $item['small'] }}</span>
          @endif
        </li>
      @endforeach
    </ul>
  </div>
</section>

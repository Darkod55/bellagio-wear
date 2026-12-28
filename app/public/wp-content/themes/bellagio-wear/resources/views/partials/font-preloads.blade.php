@php
  $forumLatin = Illuminate\Support\Facades\Vite::asset('resources/fonts/forum-latin-400-normal.woff2');
  $hankenLatin = Illuminate\Support\Facades\Vite::asset('resources/fonts/hanken-grotesk-latin-wght-normal.woff2');
@endphp
<link rel="preload" href="{{ $forumLatin }}" as="font" type="font/woff2" crossorigin>
<link rel="preload" href="{{ $hankenLatin }}" as="font" type="font/woff2" crossorigin>

@extends('layouts.app-wide')

@section('content')
  @include('partials.home.hero')
  @include('partials.home.proof-strip')
  @include('partials.home.product-tiles')
  @include('partials.home.buy-sell')
  @include('partials.home.safety')
  @include('partials.home.made-in-usa')
  @include('partials.home.partner-proof')
  @include('partials.home.contact')
@endsection

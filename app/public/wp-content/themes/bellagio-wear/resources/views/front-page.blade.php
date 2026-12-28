@extends('layouts.app-wide')

@section('content')
  @php($home = \App\bellagio_home_context())

  @include('partials.home.hero', ['home' => $home])
  @include('partials.home.new-in', ['home' => $home])
  @include('partials.home.feature', ['home' => $home])
  @include('partials.home.category', ['home' => $home])
  @include('partials.home.accessories', ['home' => $home])
@endsection

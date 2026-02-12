@extends('frontend.layouts.app')

@section('title', 'Mellogia | Dashboard')

@section('content')
   @include('frontend.partials.banner')
   <div class="body__content">
      @include('frontend.partials.sections.latest-songs')
      @include('frontend.partials.sections.recommended')
      @include('frontend.partials.sections.popular-artists')
      @include('frontend.partials.sections.podcasts')
   </div>
@endsection

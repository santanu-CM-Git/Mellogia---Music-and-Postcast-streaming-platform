@extends('frontend.layouts.app')

@section('title', 'Mellogia | Dashboard')

@section('content')
   <div class="main__banner">
      <div class="main__banner__content">
         <h2>The Song platform <span>empowering artists.</span></h2>
         <p>Lorem ipsum dolor sit amet consectetur. Feugiat quisque amet euismod bibendum <br>posuere molestie convallis sit. Ullamcorper ut ullamcorper adipiscing tincidunt. Sed amet.</p>
         <a class="btn__wrap mr__top__24" href="#">Upload your Song for FREE</a>
      </div>
   </div>
   <div class="body__content">
      @include('frontend.partials.sections.latest-songs')
      @include('frontend.partials.sections.recommended')
      @include('frontend.partials.sections.popular-artists')
      @include('frontend.partials.sections.new-albums')
      @include('frontend.partials.sections.podcasts')
   </div>
@endsection

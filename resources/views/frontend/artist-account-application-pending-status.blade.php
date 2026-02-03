@extends('frontend.layouts.artist')

@section('title', 'Mellogia | Pending Status')

@section('content')
   <div class="body__content">
      <div class="content__six mr__top__30">
         <div class="heading__wrap">
            <h2 class="f__h2__large">My Artist Profile</h2>
            <p class="">Your artist profile represents you on Mellogia. We're currently reviewing your details to ensure authenticity and quality before making it live.</p>
         </div>
         <div class="pending__status">
            @if(file_exists(public_path('frontend/assets/images/pending.svg')))
               <i class="icon__box"><img src="{{ asset('frontend/assets/images/pending.svg') }}" alt=""/></i>
            @else
               <div class="icon__box" style="width: 80px; height: 80px; margin: 0 auto 1rem; background: rgba(245, 158, 11, 0.2); border-radius: 50%; display: flex; align-items: center; justify-content: center;">
                  <svg width="40" height="40" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                     <circle cx="12" cy="12" r="10" stroke="#F59E0B" stroke-width="2"/>
                     <path d="M12 6v6l4 2" stroke="#F59E0B" stroke-width="2" stroke-linecap="round"/>
                  </svg>
               </div>
            @endif
            <h2 class="f__h2 mr__top__24">Status Pending</h2>
            <p class="mr__top__24">Thanks for applying! We're reviewing your artist profile and will notify you once the process is complete.</p>
         </div>
      </div>
   </div>

   @if(session('success'))
   <script>
      alert({{ json_encode(session('success')) }});
   </script>
   @endif
@endsection

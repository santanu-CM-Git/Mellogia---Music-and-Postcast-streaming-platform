@extends('frontend.layouts.artist')

@section('title', 'Mellogia | Application for Artist Account')

@section('content')
   <div class="body__content">
      <div class="content__six mr__top__30">
         <div class="heading__wrap">
            <h2 class="f__h2__large">My Artist Profile</h2>
            <p class="">Your artist profile showcases who you are and your Songal identity</p>
         </div>
         <div class="form__wrapper">
            <div class="form__section form__section__wo__bg mr__top__24">
               <form action="{{ route('artist-profile.store') }}" method="POST" enctype="multipart/form-data">
                  @csrf
                  <div class="form-group form__group">
                     <label for="artist__name">Artist Name</label>
                     <div class="two__col__wrap">
                        <div class="input-group input__group">
                           <input class="form-control form__control" type="text" name="artist_name" id="artist__name" placeholder="Jhon Doe" aria-label="artist__name" value="{{ old('artist_name') }}" required>
                        </div>
                        <a href="#"><i class="icon__box"><img src="{{ asset('frontend/assets/images/edit-white.svg') }}" alt=""/></i></a>
                     </div>
                     @error('artist_name')
                        <p class="text-danger small mt-1">{{ $message }}</p>
                     @enderror
                  </div>

                  <div class="form-group form__group">
                     <label for="artist-bio">Bio</label>
                     <div class="input-group input__group">
                        <textarea class="form-control form__control" name="bio" id="artist-bio" placeholder="I'm an independent hip-hop artist from Dubai..." aria-label="artist-bio" rows="6">{{ old('bio') }}</textarea>
                     </div>
                     @error('bio')
                        <p class="text-danger small mt-1">{{ $message }}</p>
                     @enderror
                  </div>
                  <div class="form-group form__group upload__group">
                     <label>Upload Your File</label>
                     <div class="upload__wrapper">
                        <div class="upload__box" id="artworkUploadBox">
                           <input type="file" id="artworkUpload" name="image" accept="image/*" hidden>
                           <label for="artworkUpload" class="upload__label">
                              <i class="upload__icon" id="uploadIcon">
                                 <svg width="12" height="12" viewBox="0 0 12 12" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <path d="M2 6V10C2 10.2652 2.10536 10.5196 2.29289 10.7071C2.48043 10.8946 2.73478 11 3 11H9C9.26522 11 9.51957 10.8946 9.70711 10.7071C9.89464 10.5196 10 10.2652 10 10V6" stroke="white" stroke-linecap="round" stroke-linejoin="round"></path>
                                    <path d="M8 3L6 1L4 3" stroke="white" stroke-linecap="round" stroke-linejoin="round"></path>
                                    <path d="M6 1V7.5" stroke="white" stroke-linecap="round" stroke-linejoin="round"></path>
                                 </svg>
                              </i>
                              <span class="upload__btn" id="uploadFileName">Select an image file</span>
                              <p id="uploadHint">Or drag image file here to upload</p>
                              <img src="" alt="Image Preview" id="artworkPreview" style="max-width: 200px; max-height: 200px; object-fit: cover; border-radius: 8px; display: none; margin-top: 10px;">
                           </label>
                        </div>
                        <div class="upload__info">
                           <div class="two__col__wrap">
                              <svg width="16" height="16" viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg">
                                 <g clip-path="url(#clip0_561_2100)">
                                    <path d="M8.00013 0.160156C1.9649 0.160156 -1.80712 6.69349 1.2105 11.9202C4.22811 17.1468 11.7722 17.1468 14.7898 11.9202C15.4779 10.7283 15.8401 9.37636 15.8401 8.00016C15.8356 3.67214 12.3282 0.164731 8.00013 0.160156ZM7.6986 3.77862C8.39497 3.77859 8.8302 4.53241 8.48203 5.13551C8.13388 5.7386 7.26341 5.73864 6.9152 5.13558C6.83578 4.99805 6.79398 4.84204 6.79398 4.68323C6.79398 4.18364 7.199 3.77864 7.6986 3.77862ZM8.60321 12.2217C7.93705 12.2217 7.39706 11.6817 7.39706 11.0155V8.00016C6.93281 8.00016 6.64265 7.49759 6.87478 7.09554C6.9825 6.90896 7.18161 6.79401 7.39706 6.794C8.06318 6.79403 8.60321 7.33404 8.60321 8.00016V11.0155C9.06746 11.0155 9.35762 11.5181 9.12549 11.9202C9.01777 12.1067 8.81866 12.2217 8.60321 12.2217Z" fill="#FCA62B"/>
                                 </g>
                                 <defs>
                                    <clipPath id="clip0_561_2100">
                                       <rect width="16" height="16" fill="white"/>
                                    </clipPath>
                                 </defs>
                              </svg>
                              <p class="note">After submitting your application, our admin team will review it. You'll be notified once your artist account is approved.</p>
                           </div>
                           <h4 class="mr__top__24">Once approved, you'll be able to:</h4>
                           <ul>
                              <li>Upload your own songs</li>
                              <li>Set songs as private or public</li>
                              <li>Manage your Song catalog</li>
                              <li>Listen to other artists' songs (subscription required)</li>
                           </ul>
                        </div>
                     </div>
                     @error('image')
                        <p class="text-danger small mt-1">{{ $message }}</p>
                     @enderror
                  </div>

                  <div class="links__wrap">
                     <button type="submit" class="btn__wrap submit__btn right__auto mr__top__48">Submit application</button>
                  </div>
               </form>
            </div>
         </div>
      </div>
   </div>
@endsection

@push('scripts')
<script>
document.getElementById('artworkUpload').addEventListener('change', function(e) {
    var file = e.target.files[0];
    if (file) {
        // Validate it's an image
        if (!file.type.startsWith('image/')) {
            alert('Please select a valid image file.');
            this.value = '';
            return;
        }

        var reader = new FileReader();
        reader.onload = function(e) {
            var preview = document.getElementById('artworkPreview');
            var icon = document.getElementById('uploadIcon');
            var fileName = document.getElementById('uploadFileName');
            var hint = document.getElementById('uploadHint');

            preview.src = e.target.result;
            preview.style.display = 'block';

            if (icon) icon.style.display = 'none';
            if (fileName) fileName.textContent = file.name;
            if (hint) hint.textContent = 'Click to change image';
        };
        reader.readAsDataURL(file);
    }
});
</script>
@endpush

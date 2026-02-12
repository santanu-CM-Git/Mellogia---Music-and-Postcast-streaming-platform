@extends('frontend.layouts.artist')

@section('title', 'Mellogia | Edit Artist Profile')

@section('content')
<div class="body__content">
   <div class="content__six mr__top__30">
      <div class="heading__wrap">
         <h2 class="f__h2__large">Edit Profile</h2>
      </div>

      <div class="form__wrapper">
         <form action="{{ route('artist-profile.update') }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            <!-- Cover Photo Section -->
            <div class="form__section form__section__wo__bg mr__top__24">
               <h3 class="section__title">Cover Photo</h3>
               <div class="form-group form__group upload__group mr__top__16">
                  <div class="upload__wrapper">
                     <div class="upload__box">
                        <div class="current__cover mr__bottom__16">
                           @if($profile->cover_photo)
                              <img src="{{ $profile->cover_photo }}" alt="Cover Photo" id="coverPreview" class="cover__preview__img" style="max-width: 100%; max-height: 200px; border-radius: 12px; object-fit: cover;"/>
                           @else
                              <img src="{{ asset('frontend/assets/images/img-13.webp') }}" alt="Cover Photo" id="coverPreview" class="cover__preview__img" style="max-width: 100%; max-height: 200px; border-radius: 12px; object-fit: cover;"/>
                           @endif
                        </div>
                        <input type="file" id="coverUpload" name="cover_photo" accept="image/jpeg,image/png,image/webp" hidden>
                        <label for="coverUpload" class="upload__label">
                           <i class="upload__icon mr__top__20">
                              <svg width="12" height="12" viewBox="0 0 12 12" fill="none" xmlns="http://www.w3.org/2000/svg">
                                 <path d="M2 6V10C2 10.2652 2.10536 10.5196 2.29289 10.7071C2.48043 10.8946 2.73478 11 3 11H9C9.26522 11 9.51957 10.8946 9.70711 10.7071C9.89464 10.5196 10 10.2652 10 10V6" stroke="white" stroke-linecap="round" stroke-linejoin="round"/>
                                 <path d="M8 3L6 1L4 3" stroke="white" stroke-linecap="round" stroke-linejoin="round"/>
                                 <path d="M6 1V7.5" stroke="white" stroke-linecap="round" stroke-linejoin="round"/>
                              </svg>
                           </i>
                           <span class="upload__btn" id="coverBtnText">Change Cover Photo</span>
                        </label>
                     </div>
                     <div class="upload__info">
                        <h4>Cover Photo</h4>
                        <ul>
                           <li>Recommended: 1500 x 500 pixels</li>
                           <li>Format: JPG, PNG, or WebP</li>
                           <li>Max file size: 4 MB</li>
                        </ul>
                     </div>
                  </div>
                  @error('cover_photo')
                     <span class="text-danger">{{ $message }}</span>
                  @enderror
               </div>
            </div>

            <!-- Profile Image Section -->
            <div class="form__section form__section__wo__bg mr__top__24">
               <h3 class="section__title">Profile Image</h3>
               <div class="form-group form__group upload__group mr__top__16">
                  <div class="upload__wrapper">
                     <div class="upload__box">
                        <div class="current__cover mr__bottom__16" style="display: flex; justify-content: center;">
                           @if($profile->image)
                              <img src="{{ $profile->image }}" alt="Profile Image" id="imagePreview" style="width: 150px; height: 150px; border-radius: 50%; object-fit: cover;"/>
                           @else
                              <img src="{{ asset('frontend/assets/images/Rectangle-2.webp') }}" alt="Profile Image" id="imagePreview" style="width: 150px; height: 150px; border-radius: 50%; object-fit: cover;"/>
                           @endif
                        </div>
                        <input type="file" id="imageUpload" name="image" accept="image/jpeg,image/png,image/webp" hidden>
                        <label for="imageUpload" class="upload__label">
                           <i class="upload__icon mr__top__20">
                              <svg width="12" height="12" viewBox="0 0 12 12" fill="none" xmlns="http://www.w3.org/2000/svg">
                                 <path d="M2 6V10C2 10.2652 2.10536 10.5196 2.29289 10.7071C2.48043 10.8946 2.73478 11 3 11H9C9.26522 11 9.51957 10.8946 9.70711 10.7071C9.89464 10.5196 10 10.2652 10 10V6" stroke="white" stroke-linecap="round" stroke-linejoin="round"/>
                                 <path d="M8 3L6 1L4 3" stroke="white" stroke-linecap="round" stroke-linejoin="round"/>
                                 <path d="M6 1V7.5" stroke="white" stroke-linecap="round" stroke-linejoin="round"/>
                              </svg>
                           </i>
                           <span class="upload__btn" id="imageBtnText">Change Profile Image</span>
                        </label>
                     </div>
                     <div class="upload__info">
                        <h4>Profile Image</h4>
                        <ul>
                           <li>Recommended: 500 x 500 pixels</li>
                           <li>Format: JPG, PNG, or WebP</li>
                           <li>Max file size: 2 MB</li>
                        </ul>
                     </div>
                  </div>
                  @error('image')
                     <span class="text-danger">{{ $message }}</span>
                  @enderror
               </div>
            </div>

            <!-- Artist Info Section -->
            <div class="form__section form__section__wo__bg mr__top__24">
               <h3 class="section__title">Artist Information</h3>

               <div class="form-group form__group mr__top__16">
                  <label for="artist__name">Artist Name *</label>
                  <div class="input-group input__group">
                     <input class="form-control form__control @error('artist_name') is-invalid @enderror"
                            type="text"
                            name="artist_name"
                            id="artist__name"
                            placeholder="Your artist name"
                            value="{{ old('artist_name', $profile->artist_name) }}"
                            required>
                  </div>
                  @error('artist_name')
                     <span class="text-danger">{{ $message }}</span>
                  @enderror
               </div>

               <div class="form-group form__group">
                  <label for="bio">Bio</label>
                  <div class="input-group input__group">
                     <textarea class="form-control form__control @error('bio') is-invalid @enderror"
                               name="bio"
                               id="bio"
                               placeholder="Tell your fans about yourself..."
                               rows="6">{{ old('bio', $profile->bio) }}</textarea>
                  </div>
                  @error('bio')
                     <span class="text-danger">{{ $message }}</span>
                  @enderror
               </div>
            </div>

            <!-- Action Buttons -->
            <div class="links__wrap justify__content__space mr__top__24">
               <a href="{{ route('artist-profile.show') }}" class="btn__wrap trans__bg__btn">Cancel</a>
               <button type="submit" class="btn__wrap submit__btn">Save Changes</button>
            </div>
         </form>
      </div>
   </div>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
   // Cover photo preview
   const coverInput = document.getElementById('coverUpload');
   const coverBtnText = document.getElementById('coverBtnText');
   const coverPreview = document.getElementById('coverPreview');

   coverInput.addEventListener('change', function(e) {
      const file = e.target.files[0];
      if (file) {
         coverBtnText.textContent = file.name;
         const reader = new FileReader();
         reader.onload = function(e) {
            coverPreview.src = e.target.result;
         };
         reader.readAsDataURL(file);
      }
   });

   // Profile image preview
   const imageInput = document.getElementById('imageUpload');
   const imageBtnText = document.getElementById('imageBtnText');
   const imagePreview = document.getElementById('imagePreview');

   imageInput.addEventListener('change', function(e) {
      const file = e.target.files[0];
      if (file) {
         imageBtnText.textContent = file.name;
         const reader = new FileReader();
         reader.onload = function(e) {
            imagePreview.src = e.target.result;
         };
         reader.readAsDataURL(file);
      }
   });
});
</script>
@endpush

@push('scripts')
<script>
   @if(session('success'))
      showToast(@json(session('success')), 'success');
   @endif
   @if(session('error'))
      showToast(@json(session('error')), 'error');
   @endif
</script>
@endpush

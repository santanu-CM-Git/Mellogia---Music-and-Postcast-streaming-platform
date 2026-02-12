@extends('frontend.layouts.app')

@section('title', 'Mellogia | Edit My Profile')

@section('content')
<div class="body__content">
   <div class="content__six mr__top__30">
      <div class="heading__wrap">
         <h2 class="f__h2__large">Edit Profile</h2>
      </div>

      <div class="form__wrapper">
         <form action="{{ route('my-profile.update') }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            <!-- Cover Photo Section -->
            <div class="form__section form__section__wo__bg mr__top__24">
               <h3 class="section__title">Cover Photo</h3>
               <div class="form-group form__group upload__group mr__top__16">
                  <div class="upload__wrapper">
                     <div class="upload__box">
                        <div class="current__cover mr__bottom__16">
                           @if($user->cover_photo)
                              <img src="{{ $user->cover_photo }}" alt="Cover Photo" id="coverPreview" class="cover__preview__img" style="max-width: 100%; max-height: 200px; border-radius: 12px; object-fit: cover;"/>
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
               <h3 class="section__title">Profile Picture</h3>
               <div class="form-group form__group upload__group mr__top__16">
                  <div class="upload__wrapper">
                     <div class="upload__box">
                        <div class="current__cover mr__bottom__16" style="display: flex; justify-content: center;">
                           @if($user->profile_pic)
                              <img src="{{ $user->profile_pic }}" alt="Profile Picture" id="imagePreview" style="width: 150px; height: 150px; border-radius: 50%; object-fit: cover;"/>
                           @else
                              <img src="{{ asset('frontend/assets/images/Rectangle-2.webp') }}" alt="Profile Picture" id="imagePreview" style="width: 150px; height: 150px; border-radius: 50%; object-fit: cover;"/>
                           @endif
                        </div>
                        <input type="file" id="imageUpload" name="profile_pic" accept="image/jpeg,image/png,image/webp" hidden>
                        <label for="imageUpload" class="upload__label">
                           <i class="upload__icon mr__top__20">
                              <svg width="12" height="12" viewBox="0 0 12 12" fill="none" xmlns="http://www.w3.org/2000/svg">
                                 <path d="M2 6V10C2 10.2652 2.10536 10.5196 2.29289 10.7071C2.48043 10.8946 2.73478 11 3 11H9C9.26522 11 9.51957 10.8946 9.70711 10.7071C9.89464 10.5196 10 10.2652 10 10V6" stroke="white" stroke-linecap="round" stroke-linejoin="round"/>
                                 <path d="M8 3L6 1L4 3" stroke="white" stroke-linecap="round" stroke-linejoin="round"/>
                                 <path d="M6 1V7.5" stroke="white" stroke-linecap="round" stroke-linejoin="round"/>
                              </svg>
                           </i>
                           <span class="upload__btn" id="imageBtnText">Change Profile Picture</span>
                        </label>
                     </div>
                     <div class="upload__info">
                        <h4>Profile Picture</h4>
                        <ul>
                           <li>Recommended: 500 x 500 pixels</li>
                           <li>Format: JPG, PNG, or WebP</li>
                           <li>Max file size: 2 MB</li>
                        </ul>
                     </div>
                  </div>
                  @error('profile_pic')
                     <span class="text-danger">{{ $message }}</span>
                  @enderror
               </div>
            </div>

            <!-- User Info Section -->
            <div class="form__section form__section__wo__bg mr__top__24">
               <h3 class="section__title">User Information</h3>

               <div class="form-group form__group mr__top__16">
                  <label for="user__name">Name *</label>
                  <div class="input-group input__group">
                     <input class="form-control form__control @error('name') is-invalid @enderror"
                            type="text"
                            name="name"
                            id="user__name"
                            placeholder="Your name"
                            value="{{ old('name', $user->name) }}"
                            required>
                  </div>
                  @error('name')
                     <span class="text-danger">{{ $message }}</span>
                  @enderror
               </div>

               <div class="form-group form__group">
                  <label for="user__email">Email</label>
                  <div class="input-group input__group">
                     <input class="form-control form__control"
                            type="email"
                            id="user__email"
                            value="{{ $user->email }}"
                            disabled
                            readonly>
                  </div>
                  <small style="color: #999; margin-top: 4px; display: block;">Email cannot be changed.</small>
               </div>
            </div>

            <!-- Action Buttons -->
            <div class="links__wrap justify__content__space mr__top__24">
               <a href="{{ route('my-profile.show') }}" class="btn__wrap trans__bg__btn">Cancel</a>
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
   var coverInput = document.getElementById('coverUpload');
   var coverBtnText = document.getElementById('coverBtnText');
   var coverPreview = document.getElementById('coverPreview');

   coverInput.addEventListener('change', function(e) {
      var file = e.target.files[0];
      if (file) {
         coverBtnText.textContent = file.name;
         var reader = new FileReader();
         reader.onload = function(e) {
            coverPreview.src = e.target.result;
         };
         reader.readAsDataURL(file);
      }
   });

   // Profile image preview
   var imageInput = document.getElementById('imageUpload');
   var imageBtnText = document.getElementById('imageBtnText');
   var imagePreview = document.getElementById('imagePreview');

   imageInput.addEventListener('change', function(e) {
      var file = e.target.files[0];
      if (file) {
         imageBtnText.textContent = file.name;
         var reader = new FileReader();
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
   // Override showToast with inline-style version
   function showToast(message, type) {
      var bg = (type === 'error') ? '#ef4444' : (type === 'warning') ? '#f59e0b' : (type === 'info') ? '#3b82f6' : '#10b981';
      var el = document.createElement('div');
      el.innerHTML = '<span style="flex:1;">' + message + '</span><span style="cursor:pointer;opacity:0.7;margin-left:12px;" onclick="this.parentElement.remove()">&times;</span>';
      el.style.cssText = 'position:fixed;top:20px;right:20px;z-index:999999;background:' + bg + ';color:#fff;padding:16px 20px;border-radius:8px;font-size:14px;display:flex;align-items:center;min-width:300px;max-width:400px;box-shadow:0 4px 12px rgba(0,0,0,0.3);opacity:1;transition:opacity 0.3s;';
      document.body.appendChild(el);
      setTimeout(function() { el.style.opacity = '0'; setTimeout(function() { el.remove(); }, 300); }, 3000);
   }

   @if(session('success'))
      showToast(@json(session('success')), 'success');
   @endif
   @if(session('error'))
      showToast(@json(session('error')), 'error');
   @endif
</script>
@endpush

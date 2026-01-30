<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8" />
        <meta http-equiv="X-UA-Compatible" content="IE=edge" />
        <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />
        <meta name="description" content="" />
        <meta name="author" content="" />
        <title>Mellogia | Select Language</title>
        <link href="{{ asset('frontend/css/styles.css') }}" rel="stylesheet" />
        <script src="https://use.fontawesome.com/releases/v6.3.0/js/all.js" crossorigin="anonymous"></script>
        <link href="{{ asset('frontend/css/fonts.css') }}" rel="stylesheet" />
        <link href="{{ asset('frontend/css/custom-style.css') }}" rel="stylesheet" />
        <link href="{{ asset('frontend/css/core.css') }}" rel="stylesheet" />
        <link href="{{ asset('frontend/css/layout.css') }}" rel="stylesheet" />
        <link href="{{ asset('frontend/css/responsive.css') }}" rel="stylesheet" />
    </head>
    <body class="form__bg">
        <div class="container-fluid container__fluid">
            <div class="multisteps-form">
                <div class="step__wraper">
                    <div class="multisteps-form__progress multisteps__progress">
                        <div class="navbar__brand">
                            <img src="{{ asset('frontend/assets/images/logo.png') }}" alt="">
                        </div>
                        {{-- <button class="multisteps-form__progress-btn multisteps__progress__btn js-active" type="button" title="User Info">Your Favorite Language</button> --}}
                    </div>
                    <form class="multisteps-form__form multisteps__form" id="languageForm">
                        @csrf
                        <div class="multisteps-form__panel multisteps__form__panel js-active" data-animation="fade">

                            <div class="multisteps-form__content multisteps__form__content">
                                <h3 class="multisteps-form__title multisteps__form__title f__h1">What languages do you prefer?</h3>
                                <p>Minimum select 3 for continue</p>
                                <span class="text-danger" id="languageError" style="display: none; font-size: 0.875rem; margin-top: 0.25rem;"></span>
                                <div id="loadingLanguages" style="text-align: center; padding: 2rem;">
                                    <p>Loading languages...</p>
                                </div>
                                <fieldset class="checkbox-group checkbox__group" id="languagesContainer" style="display: none;">
                                    <!-- Languages will be loaded here via API -->
                                </fieldset>

                                <div class="button-row button__row">
                                    {{-- <a href="{{ route('home') }}" class="btn btn__wrap btn__white">Skip for Now</a> --}}
                                    <button type="submit" class="btn btn__wrap" id="submitBtn">Continue</button>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.bundle.min.js" crossorigin="anonymous"></script>
        <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.7.0/jquery.min.js" crossorigin="anonymous"></script>
        <script src="{{ asset('frontend/js/scripts.js') }}"></script>
        <script>
            // Toast notification function (same as login page)
            function showToast(message, type = 'success') {
                const toast = document.createElement('div');
                toast.className = `toast-notification toast-${type}`;
                toast.style.cssText = `
                    position: fixed;
                    top: 20px;
                    right: 20px;
                    padding: 16px 24px;
                    border-radius: 8px;
                    color: white;
                    font-size: 14px;
                    z-index: 10000;
                    box-shadow: 0 4px 12px rgba(0,0,0,0.15);
                    animation: slideIn 0.3s ease-out;
                    max-width: 400px;
                    ${type === 'success' ? 'background-color: #10b981;' : 'background-color: #ef4444;'}
                `;
                toast.textContent = message;
                document.body.appendChild(toast);

                setTimeout(() => {
                    toast.style.animation = 'slideOut 0.3s ease-out';
                    setTimeout(() => {
                        toast.remove();
                    }, 300);
                }, 3000);
            }

            // Add CSS animations
            const style = document.createElement('style');
            style.textContent = `
                @keyframes slideIn {
                    from {
                        transform: translateX(100%);
                        opacity: 0;
                    }
                    to {
                        transform: translateX(0);
                        opacity: 1;
                    }
                }
                @keyframes slideOut {
                    from {
                        transform: translateX(0);
                        opacity: 1;
                    }
                    to {
                        transform: translateX(100%);
                        opacity: 0;
                    }
                }
            `;
            document.head.appendChild(style);

            // Language image mapping (using default images or flags)
            const languageImageMap = {
                'English': 'pop.webp',
                'Spanish': 'latip-pop.webp',
                'French': 'pop.webp',
                'German': 'pop.webp',
                'Italian': 'pop.webp',
                'Portuguese': 'latip-pop.webp',
                'Hindi': 'bollywood.webp',
                'Arabic': 'arabic.webp',
                'Japanese': 'pop.webp',
                'Korean': 'pop.webp',
                'Chinese': 'pop.webp',
            };

            function getLanguageImage(language) {
                // If language has an image from API (already a full URL), use it
                if (language.image) {
                    return language.image;
                }
                // Otherwise, use default image mapping
                const languageNameLower = language.name.toLowerCase();
                for (const [key, image] of Object.entries(languageImageMap)) {
                    if (key.toLowerCase() === languageNameLower || languageNameLower.includes(key.toLowerCase())) {
                        return '{{ asset("frontend/assets/images") }}/' + image;
                    }
                }
                return '{{ asset("frontend/assets/images/pop.webp") }}';
            }

            // Load languages from API
            document.addEventListener('DOMContentLoaded', function() {
                const loadingDiv = document.getElementById('loadingLanguages');
                const languagesContainer = document.getElementById('languagesContainer');

                fetch('/api/languages', {
                    method: 'GET',
                    headers: {
                        'Accept': 'application/json'
                    }
                })
                .then(response => response.json())
                .then(data => {
                    console.log('Languages API Response:', data);

                    if (data.success && data.data) {
                        const languages = data.data;
                        let languagesHTML = '';

                        languages.forEach(language => {
                            const imageUrl = getLanguageImage(language);
                            languagesHTML += `
                                <div class="checkbox">
                                    <label class="checkbox-wrapper checkbox__wrapper">
                                        <input type="checkbox" name="languages[]" value="${language.id}" class="checkbox-input checkbox__input language-checkbox" />
                                        <span class="checkbox-tile checkbox__tile">
                                            <span class="checkbox-icon">
                                                <div class="image__box">
                                                    <img src="${imageUrl}" alt="${language.name}"/>
                                                </div>
                                            </span>
                                            <h3>${language.name}</h3>
                                            <div class="checkbox__label__box">
                                                <span class="checkbox-label checkbox__label">Select</span>
                                            </div>
                                        </span>
                                    </label>
                                </div>
                            `;
                        });

                        languagesContainer.innerHTML = languagesHTML;
                        loadingDiv.style.display = 'none';
                        languagesContainer.style.display = 'block';
                    } else {
                        loadingDiv.innerHTML = '<p class="text-danger">Failed to load languages. Please refresh the page.</p>';
                        showToast('Failed to load languages. Please try again.', 'error');
                    }
                })
                .catch(error => {
                    console.error('Error loading languages:', error);
                    loadingDiv.innerHTML = '<p class="text-danger">Error loading languages. Please refresh the page.</p>';
                    showToast('Error loading languages. Please try again.', 'error');
                });
            });

            document.getElementById('languageForm').addEventListener('submit', function(e) {
                e.preventDefault();

                const checkboxes = document.querySelectorAll('.language-checkbox:checked');
                const selectedLanguages = Array.from(checkboxes).map(cb => cb.value);
                const languageError = document.getElementById('languageError');
                const submitBtn = document.getElementById('submitBtn');

                languageError.style.display = 'none';
                languageError.textContent = '';

                if (selectedLanguages.length < 3) {
                    languageError.textContent = 'Please select at least 3 languages to continue.';
                    languageError.style.display = 'block';
                    showToast('Please select at least 3 languages to continue.', 'error');
                    return;
                }

                submitBtn.disabled = true;
                submitBtn.textContent = 'Saving...';

                const formData = new FormData();
                selectedLanguages.forEach(languageId => {
                    formData.append('languages[]', languageId);
                });

                fetch('{{ route("language.store") }}', {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': '{{ csrf_token() }}',
                        'Accept': 'application/json'
                    },
                    body: formData
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success || !data.errors) {
                        showToast('Your favorite languages have been saved!', 'success');
                        setTimeout(() => {
                            window.location.href = '{{ route("artist.show") }}';
                        }, 1500);
                    } else {
                        let errorMessage = 'Failed to save languages. Please try again.';
                        if (data.errors && data.errors.languages) {
                            errorMessage = data.errors.languages[0];
                        } else if (data.message) {
                            errorMessage = data.message;
                        }
                        showToast(errorMessage, 'error');
                        submitBtn.disabled = false;
                        submitBtn.textContent = 'Continue';
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                    showToast('An error occurred. Please try again.', 'error');
                    submitBtn.disabled = false;
                    submitBtn.textContent = 'Continue';
                });
            });
        </script>
    </body>
</html>

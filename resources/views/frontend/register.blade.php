<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8" />
        <meta http-equiv="X-UA-Compatible" content="IE=edge" />
        <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />
        <meta name="description" content="" />
        <meta name="author" content="" />
        <title>Mellogia | Register</title>
        <link href="{{ asset('frontend/css/styles.css') }}" rel="stylesheet" />
        <script src="https://use.fontawesome.com/releases/v6.3.0/js/all.js" crossorigin="anonymous"></script>
        <link href="{{ asset('frontend/css/styles.css') }}" rel="stylesheet" />
        <link href="{{ asset('frontend/css/fonts.css') }}" rel="stylesheet" />
        <link href="{{ asset('frontend/css/custom-style.css') }}" rel="stylesheet" />
        <link href="{{ asset('frontend/css/core.css') }}" rel="stylesheet" />
        <link href="{{ asset('frontend/css/layout.css') }}" rel="stylesheet" />
        <link href="{{ asset('frontend/css/responsive.css') }}" rel="stylesheet" />
    </head>
    <body class="form__bg">
        <div class="container-fluid container__fluid">
            <div class="form__page">
                <div class="card form__wrap">
                    <div class="card-header">
                        <div class="navbar__brand">
                            <img src="{{ asset('frontend/assets/images/logo.png') }}" alt="">
                        </div>
                        <h2 class="mr__top__56">Enter Account Details</h2>
                    </div>
                    <div class="card-body">
                        @if(session('success'))
                            <div class="alert alert-success" role="alert" style="margin-bottom: 1rem;">
                                {{ session('success') }}
                            </div>
                        @endif

                        @if(session('error'))
                            <div class="alert alert-danger" role="alert" style="margin-bottom: 1rem;">
                                {{ session('error') }}
                            </div>
                        @endif

                        @if($errors->any())
                            <div class="alert alert-danger" role="alert" style="margin-bottom: 1rem;">
                                <ul class="mb-0">
                                    @foreach($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif

                        <form id="registerForm">
                            @csrf
                            <div class="form-floating mr__top__12">
                                <label for="inputFname">First Name</label>
                                <input class="form-control form__control" id="inputFname" name="first_name" type="text" placeholder="John" value="{{ old('first_name') }}" required autofocus />
                                <span class="text-danger" id="firstNameError" style="font-size: 0.875rem; margin-top: 0.25rem; display: none;"></span>
                            </div>
                            <div class="form-floating mr__top__12">
                                <label for="inputLname">Last Name</label>
                                <input class="form-control form__control" id="inputLname" name="last_name" type="text" placeholder="Smith" value="{{ old('last_name') }}" required />
                                <span class="text-danger" id="lastNameError" style="font-size: 0.875rem; margin-top: 0.25rem; display: none;"></span>
                            </div>
                            <button type="submit" class="btn btn__wrap mr__top__24" id="submitBtn">Continue</button>
                        </form>
                        {{-- <div class="mr__top__24 text-center">
                            <p class="f__sm">Already have an account? <a href="{{ route('login') }}">Login here</a></p>
                        </div> --}}
                    </div>
                </div>
            </div>
        </div>
        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.bundle.min.js" crossorigin="anonymous"></script>
        <script src="{{ asset('frontend/js/scripts.js') }}"></script>
        <div id="toast-container" style="position: fixed; top: 1rem; right: 1rem; z-index: 1050;"></div>
        <script>
            function showToast(message, type = 'success') {
                const toastContainer = document.getElementById('toast-container');
                const toast = document.createElement('div');
                toast.className = `toast align-items-center text-white bg-${type} border-0`;
                toast.setAttribute('role', 'alert');
                toast.setAttribute('aria-live', 'assertive');
                toast.setAttribute('aria-atomic', 'true');
                toast.innerHTML = `
                    <div class="d-flex">
                        <div class="toast-body">
                            ${message}
                        </div>
                        <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast" aria-label="Close"></button>
                    </div>
                `;
                toastContainer.appendChild(toast);
                const bootstrapToast = new bootstrap.Toast(toast);
                bootstrapToast.show();
                setTimeout(() => toast.remove(), 5000); // Remove after 5 seconds
            }

            document.getElementById('registerForm').addEventListener('submit', function(e) {
                e.preventDefault();

                const firstName = document.getElementById('inputFname').value.trim();
                const lastName = document.getElementById('inputLname').value.trim();
                const firstNameError = document.getElementById('firstNameError');
                const lastNameError = document.getElementById('lastNameError');
                const submitBtn = document.getElementById('submitBtn');

                // Clear previous errors
                firstNameError.style.display = 'none';
                firstNameError.textContent = '';
                lastNameError.style.display = 'none';
                lastNameError.textContent = '';

                // Validate
                if (!firstName) {
                    firstNameError.textContent = 'First name is required.';
                    firstNameError.style.display = 'block';
                    showToast('First name is required.', 'danger');
                    return;
                }

                if (!lastName) {
                    lastNameError.textContent = 'Last name is required.';
                    lastNameError.style.display = 'block';
                    showToast('Last name is required.', 'danger');
                    return;
                }

                // Get token from localStorage
                const token = localStorage.getItem('auth_token');

                // If token exists, use API to update profile (coming from login)
                if (token) {
                    // Combine first and last name
                    const fullName = `${firstName} ${lastName}`.trim();

                    // Disable button and show loading
                    submitBtn.disabled = true;
                    submitBtn.textContent = 'Updating...';

                    // Call API to update profile
                    fetch('/api/user/profile-update', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'Authorization': 'Bearer ' + token,
                            'Accept': 'application/json'
                        },
                        body: JSON.stringify({
                            name: fullName
                        })
                    })
                    .then(response => response.json())
                    .then(data => {
                        console.log('Profile Update Response:', data);

                        if (data.success) {
                            showToast(data.message || 'Profile updated successfully!', 'success');
                            setTimeout(() => {
                                window.location.href = '{{ route("genre.show") }}';
                            }, 1500);
                        } else {
                            let errorMessage = 'Failed to update profile. Please try again.';
                            if (data.errors && data.errors.name) {
                                errorMessage = data.errors.name[0];
                            } else if (data.message) {
                                errorMessage = data.message;
                            }
                            showToast(errorMessage, 'danger');
                            submitBtn.disabled = false;
                            submitBtn.textContent = 'Continue';
                        }
                    })
                    .catch(error => {
                        console.error('Error:', error);
                        showToast('An error occurred. Please try again.', 'danger');
                        submitBtn.disabled = false;
                        submitBtn.textContent = 'Continue';
                    });
                } else {
                    // No token, use normal registration flow (submit to web route)
                    const form = document.getElementById('registerForm');
                    form.method = 'POST';
                    form.action = '{{ route("register") }}';
                    form.submit();
                }
            });
        </script>
    </body>
</html>

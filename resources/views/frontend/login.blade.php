<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8" />
        <meta http-equiv="X-UA-Compatible" content="IE=edge" />
        <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />
        <meta name="description" content="" />
        <meta name="author" content="" />
        <title>Mellogia | Login</title>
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
                        <!-- <h3 class="text-center font-weight-light my-4">Login</h3> -->
                        <div class="navbar__brand">
                            <img src="{{ asset('frontend/assets/images/logo.png') }}" alt="">
                        </div>
                        <h2 class="mr__top__56">Sign up to <span>start listening</span></h2>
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

                        <form id="loginForm">
                            <div class="form-floating mr__top__12">
                                <label for="inputEmail">Email address</label>
                                <input class="form-control form__control" id="inputEmail" name="email" type="email" placeholder="abc@gmail.com" value="{{ old('email') }}" required autofocus />
                                <span class="text-danger" id="emailError" style="font-size: 0.875rem; margin-top: 0.25rem; display: none;"></span>
                            </div>
                            <button type="submit" class="btn btn__wrap mr__top__24" id="submitBtn">Continue</button>
                            <p class="f__sm mr__top__24">or</p>
                            <a class="btn btn__wrap btn__white mr__top__24" href="#">
                                <i class="icon__box">
                                    <img src="{{ asset('frontend/assets/images/google.svg') }}">
                                </i>
                                Sign up with Google
                            </a>
                        </form>
                    </div>
                </div>
            </div>
        </div>
        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.bundle.min.js" crossorigin="anonymous"></script>
        <script src="{{ asset('frontend/js/scripts.js') }}"></script>
        <script>
            // Toast notification function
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

            document.getElementById('loginForm').addEventListener('submit', function(e) {
                e.preventDefault();

                const email = document.getElementById('inputEmail').value;
                const submitBtn = document.getElementById('submitBtn');
                const emailError = document.getElementById('emailError');

                // Clear previous errors
                emailError.style.display = 'none';
                emailError.textContent = '';

                // Disable button and show loading state
                submitBtn.disabled = true;
                submitBtn.textContent = 'Sending...';

                // Make API call
                fetch('/api/send-otp', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': '{{ csrf_token() }}',
                        'Accept': 'application/json'
                    },
                    body: JSON.stringify({
                        email: email
                    })
                })
                .then(response => response.json())
                .then(data => {
                    // Console log the response
                    console.log('API Response:', data);

                    if (data.success) {
                        // Store OTP from data section in localStorage
                        if (data.data && data.data.otp) {
                            localStorage.setItem('login_otp', data.data.otp);
                            localStorage.setItem('login_email', data.data.email);
                            console.log('OTP stored:', data.data.otp);
                            
                            // Show OTP in toast alert
                            showToast('OTP is ' + data.data.otp, 'success');
                        } else {
                            // Show success toast without OTP
                            showToast(data.message || 'OTP has been sent to your email address.', 'success');
                        }

                        // Redirect to OTP page after a short delay
                        setTimeout(() => {
                            window.location.href = '{{ route("login.otp") }}?email=' + encodeURIComponent(email);
                        }, 1500);
                    } else {
                        // Show error alert
                        const errorMsg = data.errors && data.errors.email ? data.errors.email[0] : (data.message || 'Failed to send OTP. Please try again.');
                        alert(errorMsg);

                        if (data.errors && data.errors.email) {
                            emailError.textContent = data.errors.email[0];
                            emailError.style.display = 'block';
                        }
                        submitBtn.disabled = false;
                        submitBtn.textContent = 'Continue';
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                    showToast('An error occurred. Please try again.', 'error');
                    emailError.textContent = 'An error occurred. Please try again.';
                    emailError.style.display = 'block';
                    submitBtn.disabled = false;
                    submitBtn.textContent = 'Continue';
                });
            });
        </script>
    </body>
</html>

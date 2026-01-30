<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8" />
        <meta http-equiv="X-UA-Compatible" content="IE=edge" />
        <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />
        <meta name="description" content="" />
        <meta name="author" content="" />
        <title>Mellogia | OTP</title>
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
                        <h2 class="mr__top__56">Enter 4-digit code</h2>
                        <p class="f__sml mr__top__24">We Sent a verification code to your email</p>
                    </div>
                    <div class="card-body">
                        <form class="otp-form otp__form" id="otpForm">
                            <input type="hidden" name="email" id="otpEmail" value="{{ session('login_email') ?? request()->query('email') ?? old('email') }}">

                            <div style="display: flex; gap: 1rem; justify-content: center; margin-bottom: 1.5rem;">
                                <input class="otp-field otp__field" type="text" name="otp[]" maxlength="1" pattern="[0-9]" inputmode="numeric" autocomplete="off" required autofocus>
                                <input class="otp-field otp__field" type="text" name="otp[]" maxlength="1" pattern="[0-9]" inputmode="numeric" autocomplete="off" required>
                                <input class="otp-field otp__field" type="text" name="otp[]" maxlength="1" pattern="[0-9]" inputmode="numeric" autocomplete="off" required>
                                <input class="otp-field otp__field" type="text" name="otp[]" maxlength="1" pattern="[0-9]" inputmode="numeric" autocomplete="off" required>
                            </div>

                            <input type="hidden" name="otp_code" id="otp_code">

                            <button type="submit" class="btn btn__wrap mr__top__24" id="submitBtn">Continue</button>
                            <p class="f__sml mr__top__24">You didn't received any code? <span><a href="#" id="resendLink">Resend Code</a></span></p>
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

            // Auto-focus and move to next input
            const otpInputs = document.querySelectorAll('.otp-field');

            otpInputs.forEach((input, index) => {
                input.addEventListener('input', function(e) {
                    if (this.value.length === 1 && index < otpInputs.length - 1) {
                        otpInputs[index + 1].focus();
                    }
                });

                input.addEventListener('keydown', function(e) {
                    if (e.key === 'Backspace' && this.value === '' && index > 0) {
                        otpInputs[index - 1].focus();
                    }
                });

                // Only allow numbers
                input.addEventListener('keypress', function(e) {
                    if (!/[0-9]/.test(e.key)) {
                        e.preventDefault();
                    }
                });
            });

            // Combine OTP inputs before form submission
            document.getElementById('otpForm').addEventListener('submit', function(e) {
                e.preventDefault();

                const otpCode = Array.from(otpInputs).map(input => input.value).join('');
                const email = document.getElementById('otpEmail').value;
                const submitBtn = document.getElementById('submitBtn');

                // Validate OTP length
                if (otpCode.length !== 4) {
                    showToast('Please enter a 4-digit OTP code.', 'error');
                    return;
                }

                // Disable button and show loading
                submitBtn.disabled = true;
                submitBtn.textContent = 'Verifying...';

                // Make API call to /api/login
                fetch('/api/login', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': '{{ csrf_token() }}',
                        'Accept': 'application/json'
                    },
                    body: JSON.stringify({
                        email: email,
                        otp: otpCode
                    })
                })
                .then(response => response.json())
                .then(data => {
                    // Console log the response
                    console.log('Login API Response:', data);

                    if (data.success) {
                        // Store token if provided
                        if (data.token) {
                            localStorage.setItem('auth_token', data.token);
                            console.log('Auth token stored');
                        }

                        // Clear stored OTP
                        localStorage.removeItem('login_otp');

                        // Check if user name is empty
                        const userName = data.user?.name || '';
                        const isNameEmpty = !userName || userName.trim() === '';

                        // Show success alert
                        showToast(data.message || 'Login successful!');

                        // Create web session
                        fetch('/login/create-session', {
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
                        .then(sessionData => {
                            console.log('Session created:', sessionData);

                            // Redirect based on name status
                            setTimeout(() => {
                                if (isNameEmpty) {
                                    // Name is empty, redirect to register page to fill name
                                    window.location.href = '{{ route("register") }}';
                                } else {
                                    // Name is not empty, redirect to home/dashboard
                                    window.location.href = '{{ route("home") }}';
                                }
                            }, 1500);
                        })
                        .catch(sessionError => {
                            console.error('Session creation error:', sessionError);
                            // Still redirect even if session creation fails (API token is stored)
                            setTimeout(() => {
                                if (isNameEmpty) {
                                    // Name is empty, redirect to register page to fill name
                                    window.location.href = '{{ route("register") }}';
                                } else {
                                    // Name is not empty, redirect to home/dashboard
                                    window.location.href = '{{ route("home") }}';
                                }
                            }, 1500);
                        });
                    } else {
                        // Show error toast
                        let errorMsg = 'Invalid OTP. Please try again.';
                        if (data.errors && data.errors.otp) {
                            errorMsg = data.errors.otp[0];
                        } else if (data.errors && data.errors.email) {
                            errorMsg = data.errors.email[0];
                        } else if (data.message) {
                            errorMsg = data.message;
                        }
                        showToast(errorMsg, 'error');

                        submitBtn.disabled = false;
                        submitBtn.textContent = 'Continue';

                        // Clear OTP inputs on error
                        otpInputs.forEach(input => input.value = '');
                        otpInputs[0].focus();
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                    showToast('An error occurred. Please try again.', 'error');
                    submitBtn.disabled = false;
                    submitBtn.textContent = 'Continue';
                });
            });

            // Handle resend OTP
            document.getElementById('resendLink').addEventListener('click', function(e) {
                e.preventDefault();
                const email = document.getElementById('otpEmail').value;

                if (!email) {
                    errorText.textContent = 'Email not found. Please go back to login page.';
                    errorMessage.style.display = 'block';
                    return;
                }

                // Make API call to resend OTP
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
                    console.log('Resend OTP Response:', data);

                    if (data.success) {
                        // Store new OTP
                        if (data.data && data.data.otp) {
                            localStorage.setItem('login_otp', data.data.otp);
                            console.log('New OTP stored:', data.data.otp);

                            // Show OTP in toast alert
                            showToast('OTP is ' + data.data.otp, 'success');
                        } else {
                            // Show success toast without OTP
                            showToast(data.message || 'A new OTP has been sent to your email.', 'success');
                        }

                        // Clear OTP inputs
                        otpInputs.forEach(input => input.value = '');
                        otpInputs[0].focus();
                    } else {
                        // Show error toast
                        showToast(data.message || 'Failed to resend OTP. Please try again.', 'error');
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                    showToast('An error occurred. Please try again.', 'error');
                });
            });
        </script>
    </body>
</html>

<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8" />
        <meta http-equiv="X-UA-Compatible" content="IE=edge" />
        <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />
        <meta name="description" content="" />
        <meta name="author" content="" />
        <title>Mellogia | Register OTP</title>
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

                        <form method="POST" action="{{ route('register.verify-otp') }}" class="otp-form otp__form" id="otpForm">
                            @csrf
                            
                            <div style="display: flex; gap: 1rem; justify-content: center; margin-bottom: 1.5rem;">
                                <input class="otp-field otp__field" type="text" name="otp[]" maxlength="1" pattern="[0-9]" inputmode="numeric" autocomplete="off" required autofocus>
                                <input class="otp-field otp__field" type="text" name="otp[]" maxlength="1" pattern="[0-9]" inputmode="numeric" autocomplete="off" required>
                                <input class="otp-field otp__field" type="text" name="otp[]" maxlength="1" pattern="[0-9]" inputmode="numeric" autocomplete="off" required>
                                <input class="otp-field otp__field" type="text" name="otp[]" maxlength="1" pattern="[0-9]" inputmode="numeric" autocomplete="off" required>
                            </div>
                            
                            <input type="hidden" name="otp_code" id="otp_code">
                            
                            <button type="submit" class="btn btn__wrap mr__top__24">Continue</button>
                            <p class="f__sml mr__top__24">You didn't received any code? <span><a href="{{ route('register.resend-otp') }}" id="resendLink">Resend Code</a></span></p>
                        </form>
                    </div>
                </div>
            </div>
        </div>
        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.bundle.min.js" crossorigin="anonymous"></script>
        <script src="{{ asset('frontend/js/scripts.js') }}"></script>
        <script>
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
                const otpCode = Array.from(otpInputs).map(input => input.value).join('');
                document.getElementById('otp_code').value = otpCode;
            });
        </script>
    </body>
</html>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Email Verification</title>

    <!-- Styles -->
    <link rel="stylesheet" href="{{ asset('public/assets/css/style.css') }}">
    <link rel="stylesheet" href="{{ asset('public/assets/css/color-1.css') }}">
    <link rel="stylesheet" href="{{ asset('public/assets/css/fontawesome-min.css') }}">
</head>
<body>

<div class="container-fluid p-0">
    <div class="row m-0">
        <div class="col-xl-7 p-0">
            <img class="bg-img-cover bg-center" src="{{ asset('public/assets/images/login/1.jpg') }}" alt="background">
        </div>

        <div class="col-xl-5 p-0">
            <div class="login-card login-dark login-bg">
                <div>
                    <div class="text-center mb-4">
                        <a class="logo" href="#">
                            <img class="img-fluid m-auto" src="{{ asset('public/assets/images/logo/logo1.png') }}" alt="logo">
                        </a>
                    </div>

                    <div class="login-main">
                        <h2 class="mb-2">Email Verification</h2>
                        <p>We've sent a 6-digit verification code to your email.</p>

                        @if(session('status'))
                            <div class="alert alert-success">{{ session('status') }}</div>
                        @endif

                        <form method="POST" action="{{ route('verification.verify') }}">
                            @csrf

                            <div class="form-group">
                                <label>Verification Code</label>
                                <input type="text" name="code" class="form-control" placeholder="Enter 6-digit code" required>
                            </div>

                            <button type="submit" class="btn btn-primary w-100 mt-3">Verify</button>
                        </form>

                        <div class="text-center mt-3">
                            <small class="text-muted">
                                Didn’t receive the code? 
                                <a href="{{ route('verification.resend') }}">Resend</a>
                            </small>
                        </div>

                        @if($errors->any())
                            <div class="alert alert-danger mt-3">
                                <ul class="mb-0">
                                    @foreach($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif

                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Scripts -->
<script src="{{ asset('public/assets/js/vendors/bootstrap/dist/js/bootstrap.bundle.min.js') }}"></script>
</body>
</html>

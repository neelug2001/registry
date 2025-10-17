<!DOCTYPE html>
<html lang="en">
  <head>
    <meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Two-Factor Authentication</title>
    <!-- Bootstrap 5 CDN -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="icon" href="{{ asset('public/assets/images/favicon.png') }}" type="image/x-icon">
  </head>
  <body class="d-flex justify-content-center align-items-center" style="height: 100vh; background-color: #f4f4f4;">

    <div class="card shadow-sm" style="width: 100%; max-width: 400px;">
      <div class="card-body text-center">
        <h2 class="card-title mb-4">Two-Factor Authentication</h2>
          <p class="card-text mb-4">Please enter the Authorization Code generated on your Google Authenticator App.
        </br>
        Ensure you submit the current one because Authorization Code refreshes every 30 seconds.</p>

        <!-- QR Code Display -->
        <div class="mb-4">
          <div style="display: inline-block; width: 200px; height: 200px;">
          
           @if (isset($QR_Image) && $QR_Image !== null)
            <div class="mb-4">
             {!! $QR_Image !!}

            </div>
            @else
            <p></p>
            @endif
          </div>
        </div>

        <!-- Display Success/Error Messages -->
        @if(session('success'))
          <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
          </div>
        @endif

        @if(session('error'))
          <div class="alert alert-danger alert-dismissible fade show" role="alert">
            {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
          </div>
        @endif

        @if($errors->any())
          <div class="alert alert-danger mt-3">
            <ul class="mb-0">
              @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
              @endforeach
            </ul>
          </div>
        @endif

        <!-- OTP Input Form -->
        <form method="POST" action="{{ route('2fa.verify') }}">
          @csrf
          <div class="mb-3">
            <label for="otp" class="form-label">Enter Authenticator Code</label>
            <input type="text" id="otp" name="otp" class="form-control" maxlength="6" required autofocus pattern="\d{6}" title="Enter the 6-digit code from Google Authenticator">
          </div>
          <button type="submit" class="btn btn-primary w-100">Verify</button>
        </form>
      </div>
    </div>

    <!-- Bootstrap 5 JS CDN -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>
  </body>
</html>

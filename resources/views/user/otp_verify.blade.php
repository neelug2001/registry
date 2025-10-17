<!DOCTYPE html>
<html lang="en">
  <head>
    <meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Enter OTP</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
  </head>
  <body class="d-flex justify-content-center align-items-center" style="height: 100vh; background-color: #f4f4f4;">
    <div class="card shadow-sm" style="width: 100%; max-width: 400px;">

      <!-- Success Message -->
      @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show mx-3 mt-3" role="alert">
          {{ session('success') }}
          <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
      @endif

      <!-- Error Message -->
      @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show mx-3 mt-3" role="alert">
          {{ session('error') }}
          <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
      @endif

      <div class="card-body text-center">
        <h2 class="card-title mb-4">Enter OTP</h2>
        <p class="card-text mb-4">Please enter the verification code sent to your email.</p>

        <form method="POST" action="{{ route('otp.verify') }}">
          @csrf
          <div class="mb-3">
            <label for="otp" class="form-label">OTP Code</label>
            <input type="text" id="otp" name="otp" class="form-control" maxlength="6" required autofocus pattern="\d{6}" title="Enter the 6-digit code you received.">
          </div>
          <button type="submit" class="btn btn-primary w-100">Verify OTP</button>
        </form>
      </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>
  </body>
</html>

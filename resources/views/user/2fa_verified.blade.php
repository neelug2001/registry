<!DOCTYPE html>
<html lang="en">
  <head>
    <meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Two-Factor Authentication</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
  </head>
  <body class="d-flex justify-content-center align-items-center" style="height: 100vh; background-color: #f4f4f4;">

    <div class="card shadow-sm" style="width: 100%; max-width: 400px;">
      
     
      
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show mx-3 mt-3" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
        @endif

        @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show mx-3 mt-3" role="alert">
            {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
        @endif

        @if($errors->any())
        <div class="alert alert-danger alert-dismissible fade show mt-3 mx-3" role="alert">
            <ul class="mb-0">
            @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
            </ul>
        </div>
        @endif


      <div class="card-body text-center">
        <h2 class="card-title mb-4">Enter Authenticator Code</h2>
        <p class="card-text mb-4">Please enter the Authorization Code generated on your Google Authenticator App.
        </br>
        Ensure you submit the current one because Authorization Code refreshes every 30 seconds.</p>

       
          @if (isset($QR_Image) && $QR_Image !== null)
            <div class="mb-4">
             {!! $QR_Image !!}

            </div>
            @else
            <p></p>
            @endif

        <!-- Display Success/Error Messages -->
       


        <!-- OTP Input Form -->
        <form method="POST" action="{{ route('2fa.verify') }}">
          @csrf
          <div class="mb-3">
            <label for="otp" class="form-label">Authenticator Code</label>
            <input type="text" id="otp" name="otp" class="form-control" maxlength="6" required autofocus pattern="\d{6}" title="Enter the 6-digit code from Google Authenticator">
          </div>
          <button type="submit" class="btn btn-primary w-100">Verify</button>
        </form>
 @if (isset($QR_Image) && $QR_Image !== null)
   @else
          <!-- Lost Device Button -->
        <div class="mt-3">
          <button class="btn btn-warning w-100" data-bs-toggle="modal" data-bs-target="#emailVerificationModal">Generate QR</button>
        </div> 
            @endif
        


      </div>
    </div>

    <!-- Modal for Email Verification -->
    <div class="modal fade" id="emailVerificationModal" tabindex="-1" aria-labelledby="emailVerificationModalLabel" aria-hidden="true">
      <div class="modal-dialog">
        <div class="modal-content">
          <div class="modal-header">
            <h5 class="modal-title" id="emailVerificationModalLabel">Verify Email</h5>
            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
          </div>
          <div class="modal-body">
            <p>Please enter your email to verify and regenerate your 2FA code.</p>
            <form action="{{ route('verify.email') }}" method="POST">
              @csrf
              <div class="mb-3">
                <label for="email" class="form-label">Email Address</label>
                <input type="email" id="email" name="email" class="form-control" required>
              </div>
              <button type="submit" class="btn btn-primary w-100">Verify Email</button>
            </form>
          </div>
        </div>
      </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>
  </body>
</html>


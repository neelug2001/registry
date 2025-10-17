
<!DOCTYPE html>
<html lang="en">
  <head>
    <meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Admiro admin is super flexible, powerful, clean &amp; modern responsive bootstrap 5 admin template with unlimited possibilities.">
    <meta name="keywords" content="admin template, Admiro admin template, best javascript admin, dashboard template, bootstrap admin template, responsive admin template, web app">
    <meta name="author" content="pixelstrap">
    <title>User Login</title>
    <!-- Favicon icon-->
    <link rel="icon" href="{{asset('public/assets/images/favicon.png')}}" type="image/x-icon">
    <link rel="shortcut icon" href="{{asset('public/assets/images/favicon.png')}}" type="image/x-icon">
    <!-- Google font-->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin="">
    <link href="https://fonts.googleapis.com/css2?family=Nunito+Sans:opsz,wght@6..12,200;6..12,300;6..12,400;6..12,500;6..12,600;6..12,700;6..12,800;6..12,900;6..12,1000&amp;display=swap" rel="stylesheet">
    <!-- Flag icon css -->
    <link rel="stylesheet" href="{{asset('public/assets/css/vendors/flag-icon.css')}}">
    <!-- iconly-icon-->
    <link rel="stylesheet" href="{{asset('public/assets/css/iconly-icon.css')}}">
    <link rel="stylesheet" href="{{asset('public/assets/css/bulk-style.css')}}">
    <!-- iconly-icon-->
    <link rel="stylesheet" href="{{asset('public/assets/css/themify.css')}}">
    <!--fontawesome-->
    <link rel="stylesheet" href="{{asset('public/assets/css/fontawesome-min.css')}}">
    <!-- Whether Icon css-->
    <link rel="stylesheet" type="text/css" href="{{asset('public/assets/css/vendors/weather-icons/weather-icons.min.css')}}">
    <!-- App css -->
    <link id="color" rel="stylesheet" href="{{asset('public/assets/css/color-1.css')}}" media="screen">
    <link rel="stylesheet" href="{{asset('public/assets/css/style.css')}}">
  </head>
  <body>
    <!-- tap on top starts-->
    <div class="tap-top"><i class="iconly-Arrow-Up icli"></i></div>
    <!-- tap on tap ends-->
    <!-- loader-->
    <div class="loader-wrapper">
      <div class="loader"><span></span><span></span><span></span><span></span><span></span></div>
    </div>
    <!-- login page start-->
    <div class="container-fluid">
      <div class="row">
        <div class="col-12 p-0">
          <div class="login-card login-dark">
            <div>
              <div><a class="logo text-center" href="#"><img class="img-fluid for-light m-auto" src="{{asset('public/assets/images/logo/logo1.png')}}" alt="looginpage"><img class="img-fluid for-dark" src="{{asset('public/assets/images/logo/logo-dark.png')}}" alt="logo"></a></div>
              <div class="login-main"> 
               
               
                
                <div class="container mt-5">
                    <h2 class="mb-5">Enable Two-Step Verification?</h2>
                    <form method="POST" action="{{ route('2fa.permission.store') }}">
                        @csrf
                        <div class="form-check">
                            <input class="form-check-input" type="radio" name="two_fac_auth" id="enable2fa" value="1" required>
                            <label class="form-check-label" for="enable2fa">Yes, enable 2-step verification</label>
                        </div>
                        <div class="form-check mb-3">
                            <input class="form-check-input" type="radio" name="two_fac_auth" id="disable2fa" value="0" required checked>
                            <label class="form-check-label" for="disable2fa">No, do not enable</label>
                        </div>
                        <button type="submit" class="btn btn-primary">Continue</button>
                    </form>
                </div>




              </div>
            </div>
          </div>
        </div>
      </div>

     

      <!-- jquery-->
      <script src="{{asset('public/assets/js/vendors/jquery/jquery.min.js')}}"></script>
      <!-- bootstrap js-->
      <script src="{{asset('public/assets/js/vendors/bootstrap/dist/js/bootstrap.bundle.min.js')}}" defer=""></script>
      <script src="{{asset('public/assets/js/vendors/bootstrap/dist/js/popper.min.js')}}" defer=""></script>
      <!--fontawesome-->
      <script src="{{asset('public/assets/js/vendors/font-awesome/fontawesome-min.js')}}"></script>
      <!-- password_show-->
      <script src="{{asset('public/assets/js/password.js')}}"></script>
      <!-- custom script -->
      <script src="{{asset('public/assets/js/script.js')}}"></script>
    </div>
  </body>
</html>
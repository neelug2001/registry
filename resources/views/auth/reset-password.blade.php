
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

     
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css" integrity="sha512-dOeNgICJIEo8plB27Z1Yc4H4RIr8ydLzvR0CR2sA3GLa7Bz6DpHcfK6gPC7PzLt7HoAnYV0Nsm44EHmf5a1PLg==" crossorigin="anonymous" referrerpolicy="no-referrer" />


   <style>
  .show-hide {
    position: absolute;
    right: 15px;
    top: 50%;
    transform: translateY(-50%);
    cursor: pointer;
    font-size: 13px;
    color: black;
    user-select: none;
  }
</style>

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
       <div class="container">
        <div class="login-card login-dark">
            <div class="login-main">
                <h2>Reset Password</h2>

                @if(session('status'))
                    <div class="alert alert-success">
                        {{ session('status') }}
                    </div>
                @endif

                <form method="POST" action="{{ route('password.update') }}">
                    @csrf

                    <input type="hidden" name="token" value="{{ $token }}">

                    <div class="form-group mt-3">
                        <label>Email Address</label>
                        <input type="email" name="email" required value="{{ old('email') }}" class="form-control">
                        @error('email')
                          <span class="text-danger">{{ $message }}</span>
                        @enderror
                    </div>

                  <div class="form-group">
  <label>Password</label>
  <div class="form-input position-relative">
    <input class="form-control toggle-password" type="password" name="password" required placeholder="New Password"   pattern="^(?=.*[!@#$%^&*(),.?&quot;:{}|<>])[A-Za-z\d!@#$%^&*(),.?&quot;:{}|<>]{8,}$"
      title="Password must be at least 8 characters and include at least one special character.">
    <div class="show-hide">Show</div>
  </div>
  @error('password')
    <span class="text-danger">{{ $message }}</span>
  @enderror
</div>

<div class="form-group mt-3">
  <label>Confirm Password</label>
  <div class="form-input position-relative">
    <input class="form-control toggle-password" type="password" name="password_confirmation" required placeholder="Confirm New Password">
    <div class="show-hide">Show</div>
  </div>
</div>


                 
                    

                    <button type="submit" class="btn btn-primary w-100 mt-3">Reset Password</button>
                </form>


            </div>
        </div>
    </div>
      </div>


     <script>
  document.querySelectorAll('.show-hide').forEach(function (toggle) {
    toggle.addEventListener('click', function () {
      const input = this.previousElementSibling;

      if (input.type === 'password') {
        input.type = 'text';
        this.textContent = 'Hide';
      } else {
        input.type = 'password';
        this.textContent = 'Show';
      }
    });
  });
</script>

<script>
  const passwordInput = document.querySelector('input[name="password"]');

  passwordInput.addEventListener('input', function () {
    const value = passwordInput.value;
    const specialCharRegex = /[!@#$%^&*(),.?":{}|<>]/;

    if (value.length < 8 || !specialCharRegex.test(value)) {
      passwordInput.setCustomValidity("Password must be at least 8 characters and include a special character.");
    } else {
      passwordInput.setCustomValidity("");
    }
  });
</script>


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
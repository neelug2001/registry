<x-userlayout>
     <div class="page-body">
          <div class="container-fluid">
            <div class="page-title">
              <div class="row">
                <div class="col-sm-6 col-12">
                  <h2>Enable Authentication</h2>
                </div>
                
              </div>
            </div>
          </div>
          <!-- Container-fluid starts-->
          <div class="container-fluid">
            <div class="row">
              <div class="col-sm-12">
                <div class="card">
                  <div class="card-body authentication-body">
                    <div class="authentication-wrapper">
                      <h2>Two-factor authentication</h2>
                      <p>Click on the button below to toggle the status of 2FA for your account.</p><img class="img-fluid" src="{{asset('public/assets/images/forms/qr-scan.png')}}" style="height:200px!important" alt="qr scan">
                       <br>
                       @if (Auth::user()->two_fac_auth == 1)
                                    <p class="text-bold mt-4" style="font-weight: 700;font-size: 17px;">Two-factor authentication is enabled.</p>
                                    <p>Click below to disable it.</p>
                                    <!-- Button to disable 2FA -->
                                    <form method="POST" action="{{ route('toggle.2fa') }}">
                                        @csrf
                                        <button type="submit" class="btn btn-danger w-50">Disable 2FA</button>
                                    </form>
                                @else
                                    <p class=" text-bold mt-4" style="font-weight: 700;font-size: 17px;">Two-factor authentication is disabled.</p>
                                    <p>Click below to enable it.</p>
                                    <form method="POST" action="{{ route('toggle.2fa') }}">
                                        @csrf
                                        <button type="submit" class="btn btn-primary w-50">Enable 2FA</button>
                                    </form>
                                @endif
                   
                    </div>
                 
                    
                </div>
              </div>
             
            </div>
          </div>
         
        </div>
</x-userlayout>   
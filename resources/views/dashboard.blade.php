<x-userlayout>
 <div class="page-body">
          <div class="container-fluid">
            <div class="page-title">
              <div class="row">
                <div class="col-sm-12 col-12" style="text-align:center">
                <h2>Hello {{ ucwords(Auth::user()->name) }}</h2>

                  <p class="mb-0 text-title-gray mt-2">You currently owe 0 domain, 0 listed for sale</p>
                </div>
                
              </div>
            </div>
          </div>
          <br>
          <!-- Container-fluid starts-->
          <div class="container-fluid dashboard-3">
            <div class="row">
              <div class="col-xxl-6 col-xl-6 col-md-6">
                <div class="card graphic-design overflow-hidden">
                  <div class="card-header card-no-border pb-0">
                    <div class="header-top">
                      <div class="d-flex align-items-center gap-2 p-3">
                        <div class="flex-shrink-0">
                          <div class="icon">
                            <i class="fas fa-globe fa-2x"></i>
                          </div>
                        </div>
                       <div class="flex-grow-1"> 
                        <h5>{{ $activeDomainsCount }}</h5>
                        <p class="mb-0">Active Domain</p>
                    </div>

                      </div>
                     
                    </div>
                  </div>
                  
                </div>
              </div>
              {{-- <div class="col-xxl-3 col-xl-3 col-md-6">
                <div class="card graphic-design overflow-hidden">
                  <div class="card-header card-no-border pb-0">
                    <div class="header-top">
                      <div class="d-flex align-items-center gap-2 p-3">
                        <div class="flex-shrink-0">
                          <div class="icon">
                            <i class="fas fa-globe fa-2x"></i>
                          </div>
                        </div>
                        <div class="flex-grow-1"> 
                          <h5> 0</h5>
                          <p class="mb-0"> Domain Listed</p>
                        </div>
                      </div>
                     
                    </div>
                  </div>
                  
                </div>
              </div> --}}
                {{-- <div class="col-xxl-3 col-xl-3 col-md-6">
                <div class="card graphic-design overflow-hidden">
                  <div class="card-header card-no-border pb-0">
                    <div class="header-top">
                      <div class="d-flex align-items-center gap-2 p-3">
                        <div class="flex-shrink-0">
                          <div class="icon">
                            <i class="fas fa-globe fa-2x"></i>
                          </div>
                        </div>
                        <div class="flex-grow-1"> 
                          <h5> 0</h5>
                          <p class="mb-0"> Domain in Cart</p>
                        </div>
                      </div>
                     
                    </div>
                  </div>
                  
                </div>
              </div> --}}
                 <div class="col-xxl-6 col-xl-6 col-md-6">
                <div class="card graphic-design overflow-hidden">
                  <div class="card-header card-no-border pb-0">
                    <div class="header-top">
                      <div class="d-flex align-items-center gap-2 p-3">
                        <div class="flex-shrink-0">
                          <div class="icon">
                            <i class="fas fa-globe fa-2x"></i>
                          </div>
                        </div>
                        
                        <div class="flex-grow-1"> 
                          <h5> {{ $expiringSoonCount }}</h5>
                          <p class="mb-0"> Expiring Soon</p>
                        </div>
                      </div>

                     
                    </div>
                  </div>
                  
                </div>
              </div>


              <!--search domain-->


                {{-- <div class="col-xxl-12 col-xl-12 order-xl-12 order-xxl-0 col-sm-12 box-col-12">
                <div class="card target-card overflow-hidden">
                  <div class="card-body p-0" style="display:flex; flex-wrap:wrap; align-items:center;">

                    <!-- Right Side Search Section -->
                    <div class="col-xxl-6 col-xl-6 col-sm-12" style="padding:30px; text-align:center;">
                      
                      <!-- Heading -->
                      <h3 style="font-size:40px; font-weight:700; margin-bottom:20px; color:#222;">
                        Build Your Brand with a Powerful Domain Name
                      </h3>
                      
                      <!-- Search Box -->
                      <div style="display:flex; justify-content:center; align-items:center; gap:10px; flex-wrap:wrap;">
                        
                        <!-- Input for Domain -->
                        <input type="text" placeholder="Enter domain name" 
                              style="flex:1; min-width:200px; padding:12px; border:1px solid #ccc; border-radius:6px; font-size:16px;">
                        
                        <!-- Dropdown for Extension -->
                        <select style="padding:12px; border:1px solid #ccc; border-radius:6px; font-size:16px;">
                          <option value=".in">.in</option>
                          <option value=".co.in">.co.in</option>
                          <option value=".com">.com</option>
                          <option value=".net">.net</option>
                        </select>
                        

                        <!-- Search Button -->
                        <button class="text-light bg-primary" style=" padding:12px 20px; border:none; border-radius:6px; font-size:16px; cursor:pointer;">
                          Search
                        </button>

                      </div>
                      
                    </div>

                    <!-- Left Side Image -->
                    <div class="col-xxl-6 col-xl-6 col-sm-12" style="padding:30px; text-align:center;">
                      <img class="img-fluid img-banner" src="{{asset('public/assets/images/dashboard-2/4.png')}}" alt=""
                          style="max-width:100%; height:auto; border-radius:8px;">
                    </div>

                  </div>
                </div>
              </div> --}}




           


    <form method="POST" action="{{ route('checkDomainAvailabilityuser') }}">
    @csrf
    <div class="col-xxl-12 col-xl-12 order-xl-12 order-xxl-0 col-sm-12 box-col-12">
        <div class="card target-card overflow-hidden">
            <div class="card-body p-0" style="display:flex; flex-wrap:wrap; align-items:center;">

                <!-- Right Side Search Section -->
                <div class="col-xxl-6 col-xl-6 col-sm-12" style="padding:30px; text-align:center;">
                    <h3 style="font-size:40px; font-weight:700; margin-bottom:20px; color:#222;">
                        Build Your Brand with a Powerful Domain Name
                    </h3>

                    <!-- Search Box -->
                    <div style="display:flex; justify-content:center; align-items:center; gap:10px; flex-wrap:wrap;">

                      
                        <!-- Input for Domain -->
                        <input type="text" name="domainName" placeholder="Enter domain name" 
                               style="flex:1; min-width:200px; padding:12px; border:1px solid #ccc; border-radius:6px; font-size:16px;" required>

                        <!-- Dropdown for Extension -->
                        <select name="extension" style="padding:12px; border:1px solid #ccc; border-radius:6px; font-size:16px;" required>
                            <option value="in">.in</option>
                            <option value="co.in">.co.in</option>
                            <option value="com">.com</option>
                            <option value="net">.net</option>
                        </select>

                        <!-- Search Button -->
                        <button type="submit" class="text-light bg-primary" style=" padding:12px 20px; border:none; border-radius:6px; font-size:16px; cursor:pointer;">
                            Search
                        </button>
                    </div>
                </div>

                <!-- Left Side Image -->
                <div class="col-xxl-6 col-xl-6 col-sm-12" style="padding:30px; text-align:center;">
                    <img class="img-fluid img-banner" src="{{ asset('public/assets/images/dashboard-2/4.png') }}" alt=""
                         style="max-width:100%; height:auto; border-radius:8px;">
                </div>

            </div>
        </div>
    </div>
</form>




              <!--search domain-->
            


                <!--transfer section-->
                <div class="container my-5">
                    <div class="row">
                      <div class="card p-5">
                      <!-- Domain Transfer Section -->
                      <div class="col-12 text-center mb-4">
                        <h1>Transfer Your Domain to ------</h1>
                        <p>Easily move your domain to our platform with zero downtime, secure transfers, and full control.</p>
                      </div>

                      <!-- Domain Input Field -->
                      <div class="col-12 text-center mb-4">
                    <div class="input-group input-group-lg" style="max-width:600px; margin:0 auto;">
                      <input type="text" class="form-control" placeholder="Enter a domain for transfer">
                      <button class="btn btn-primary">Transfer</button>
                    </div>
                  </div>


                      <!-- Information Cards -->
                      <div class="col-12 d-flex justify-content-center flex-wrap mb-4">
                        <!-- Meets Transfer Requirements Card -->
                        <div class="card mx-2 mb-3" style="width: 18rem;">
                          <div class="card-body text-center">
                            <img src="https://cdn-icons-png.flaticon.com/512/1482/1482497.png" alt="Meets Transfer Requirements" class="img-fluid mb-3" style="max-width: 50px;">
                          
                            <h5 class="card-title">Meets Transfer Requirements</h5>
                            <p class="card-text">Over 60 days have passed since the initial domain registration or last transfer.</p>
                          </div>
                        </div>

                        <!-- Domain Should be Unlocked Card -->
                        <div class="card mx-2 mb-3" style="width: 18rem;">
                          <div class="card-body text-center">
                            <img src="https://cdn-icons-png.flaticon.com/128/12795/12795852.png" alt="Domain should be unlocked" class="img-fluid mb-3" style="max-width: 50px;">
                            <h5 class="card-title">Domain Should Be Unlocked</h5>
                            <p class="card-text">Your domain must be unlocked from your current registrar before transferring. <a href="#">Learn more</a></p>
                          </div>
                        </div>

                        <!-- Have an Authorization Code Card -->
                        <div class="card mx-2 mb-3" style="width: 18rem;">
                          <div class="card-body text-center">
                            <img src="https://cdn-icons-png.flaticon.com/128/18251/18251275.png" alt="Authorization Code" class="img-fluid mb-3" style="max-width: 50px;">
                            <h5 class="card-title">Have an Authorization Code</h5>
                            <p class="card-text">You must have a valid domain authorization code. You can obtain it from the current registrar.</p>
                          </div>
                        </div>
                      </div>
                    </div>
                  </div>
                </div>
                <!--transfer section end-->








              

              <div class="col-xxl-6 col-xl-7 order-xxl-0 order-xl-1 col-sm-6 box-col-12">
                <div class="card">
                  <div class="card-header card-no-border pb-0">
                    <h3>Domain Details</h3>
                  </div>
                  <div class="card-body pt-0 details-table">
                    <div class="table-responsive theme-scrollbar">

               <table class="table display table-bordernone mt-0" id="student-detail" style="width:100%">
    <thead>
        <tr> 
            <th>Domain Name</th>
            <th>Duration (Years)</th>
            <th>Purchase Year</th>
            <th>Expiry Date</th>
            <th>Amount</th>
            <th class="text-center">Status</th>
        </tr>
    </thead>
    <tbody>
        @foreach($domainDetails as $domain)
            <tr>
                <td>
                    <h6 class="f-w-600">{{ $domain['domain_name'] }}</h6>
                </td>
                <td class="f-w-600">{{ $domain['duration'] }}</td>
                <td class="f-w-600 text-center">{{ $domain['purchase_year'] }}</td>
                <td class="f-w-600 text-center">{{ $domain['expiry_date'] }}</td>
                <td class="f-w-600 text-center">{{ $domain['amount'] }}</td>
                <td class="text-end">
                    @if($domain['status'] == 'Active')
                        <div class="btn bg-light-success border-light-success text-success">Active</div>
                    @else
                        <div class="btn bg-light-danger border-light-danger text-danger">Expired</div>
                    @endif
                </td>
            </tr>
        @endforeach
    </tbody>
</table>


                      

                    </div>
                  </div>
                </div>
              </div>
             
            
              
              <div class="col-xxl-3 col-xl-5 col-sm-6 box-col-6">
                <div class="card overflow-hidden">
                  <div class="card-header card-no-border pb-0">
                    <div class="header-top">
                      {{-- <h3>Schedule a lesson</h3> --}}
                      {{-- <div class="dropdown icon-dropdown">
                        <button class="btn" id="userdropdown02" type="button" data-bs-toggle="dropdown" aria-expanded="false"><i class="fa-solid fa-ellipsis"></i></button>
                        <div class="dropdown-menu dropdown-menu-end" aria-labelledby="userdropdown02"><a class="dropdown-item" href="#">Weekly</a><a class="dropdown-item" href="#">Monthly</a><a class="dropdown-item" href="#">Yearly</a></div>
                      </div> --}}
                    </div>
                  </div>
                  <div class="card-body p-0">
                    <div class="default-datepicker">
                      <div class="datepicker-here" data-language="en">                                   </div>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
<script>
document.querySelector('input[name="domain"]').addEventListener('input', function (e) {
    this.value = this.value.replace(/\./g, '');
});
</script>
</x-userlayout>        
      
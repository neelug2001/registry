<x-userlayout>
 <div class="page-body">
          <div class="container-fluid">
            <div class="page-title">
             Search Domain
            </div>
          </div>
          <br>
          <!-- Container-fluid starts-->
          <div class="container-fluid dashboard-3">
            <div class="row">
         
 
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
                        <input type="text" name="domainName" placeholder="Enter domain name (without extension)" 
                               style="flex:1; min-width:200px; padding:12px; border:1px solid #ccc; border-radius:6px; font-size:16px;" required>


                        
                        <!-- Dropdown for Extension -->
                        <select name="extension" style="padding:12px; border:1px solid #ccc; border-radius:6px; font-size:16px;" required>
                            <option value="in">.in</option>
                            <option value="co.in">.co.in</option>
                            <option value="com">.com</option>
                            <option value="net">.net</option>
                        </select>


                         <!-- Show error for domain -->
                            @error('domain')
                                <div style="color: red; margin-top: 5px; font-size: 14px;">{{ $message }}</div>
                            @enderror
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


         
            </div>
          </div>
        </div>
<script>
document.querySelector('input[name="domainName"]').addEventListener('input', function (e) {
    this.value = this.value.replace(/\./g, '');
});
</script>

</x-userlayout>        
      
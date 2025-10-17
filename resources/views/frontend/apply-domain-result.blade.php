<x-frontendlayout>
    <style>
        @media only screen and (max-width:576px){
            button.btn.btn-success.apply-btn {
                width: 100% !important;
            }
        }
    </style>

    <!-- Content wrapper -->
    <div class="content-wrapper">
        <!-- content -->
        <section class="apply-domain-content">
            <div class="container-fluid">
                <div class="apply-domain-inner">
                    <div class="">
                        <div class="apply-domain-note">
                            <div class="mt-5">
                                <div class="row">
                                    <div class="card m-5" style="width: 100%;">
                                        <div style="background-color:#004F6D;color:#fff" class="card-header mb-4">Domain Availability</div>

                                        <ul id="availableDomain" class="list-group-light">
                                            @foreach($data as $dt)
                                                

                                                <form method="POST" action="{{ route('domain.search') }}" class="domain-form">

                                                    @csrf
                                                    <input type="hidden" name="domain" value="{{ $dt['domainName'] }}">
                                                    <input type="hidden" name="domainLangID" value="{{ $dt['domainLangID'] }}">
                                                    <input type="hidden" name="extension" value="{{ $dt['domainExtensionID'] }}">
                                                    
                                                    <!-- Hidden input to store the selected year -->
                                                    <input type="hidden" name="selectedYear" id="selectedYear_{{ $dt['domainName'] }}">

                                                    @if($dt['domainAvailability'] == true)
                                                        <div class="row p-2 align-items-center">
                                                            <div class="col-md-4">
                                                                <label>
                                                                    <b>
                                                                        <i style="color:green;" class="bx bx-check"></i> 
                                                                        {{ $dt['domainName'] }} 
                                                                        @if($dt['domainPunycode'] != null) <br> ({{ $dt['domainPunycode'] }}) @endif
                                                                    </b>
                                                                </label>
                                                            </div>
                                                            <div class="col-md-4">
                                                                <select name="domainDuration" class="form-control domain-duration" required data-prices='@json($dt['domainPrice'])'
                                                                    onchange="updateSelectedYear(this, '{{ $dt['domainName'] }}')">
                                                                   
                                                                    @foreach($dt['domainPrice'] as $pr)
                                                                        <option value="{{ $pr->price }}" data-year="{{ $pr->year }}" data-id="{{ $pr->id }}">
                                                                            {{ $pr->year }} years (₹{{ $pr->price }}+Taxes)
                                                                        </option>
                                                                    @endforeach
                                                                </select>
                                                            </div>
                                                            
                                                          <div class="col-md-1 my-2">
                                                                @if(Auth::check())
                                                                  <button type="submit" class="btn btn-success apply-btn razorpay-btn"
                                                                        data-domain="{{ $dt['domainName'] }}"
                                                                        data-lang-id="{{ $dt['domainLangID'] }}"
                                                                        data-ext-id="{{ $dt['domainExtensionID'] }}"
                                                                    >Proceed</button>

                                                                 @else
                                                                    <a href="{{ route('register') }}" class="btn btn-success apply-btn" id="proceedBtn">Proceed</a>
                                                                @endif
                                                            </div>
                                                        

                                                        </div>
                                                    @else
                                                        <div class="row my-3">
                                                            <div class="col-md-6 d-flex align-items-center" style="color:red;">
                                                                <i class="bx bx-danger"></i>  
                                                                <label><b>{{ $dt['domainName'] }}</b><br>
                                                                    <span>{{ $dt['domainMessage'] ?? '' }}</span>
                                                                </label>
                                                            </div>
                                                            <div class="col-md-6 text-end">
                                                                <a href="#" class="btn btn-danger">Not Available</a>
                                                                <a href="{{ url('/') }}" class="btn btn-info ml-4">Search another domain</a>
                                                            </div>
                                                        </div>
                                                    @endif
                                                </form>
                                            @endforeach
                                        </ul>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </div>

    <script>
        // Function to update the hidden input field with the selected year
        function updateSelectedYear(selectElement, domainName) {
            const selectedYear = selectElement.options[selectElement.selectedIndex].getAttribute('data-year');
            const hiddenInput = document.getElementById('selectedYear_' + domainName);
            hiddenInput.value = selectedYear;
        }
    </script>
</x-frontendlayout>

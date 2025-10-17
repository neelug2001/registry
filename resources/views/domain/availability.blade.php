<x-userlayout>
    <style>
        @media only screen and (max-width:576px){
            button.btn.btn-success.apply-btn {
                width: 100% !important;
            }
        }
    </style>

    <div class="page-body">
        <div class="container-fluid">
            <div class="page-title">
                Domain Availability
            </div>
        </div>
        <br>

        <div class="container-fluid dashboard-3">
            <div class="row">
                <div class="col-12 box-col-12">
                    <div class="card target-card overflow-hidden">
                        <div class="card-body p-5">

                            <ul id="availableDomain" class="list-group-light p-0 m-0">
                                @foreach($data as $dt)
                                    <form method="POST" action="{{ route('domain.search') }}" class="domain-form mb-3">
                                        @csrf
                                        <input type="hidden" name="domain" value="{{ $dt['domainName'] }}">
                                        <input type="hidden" name="domainLangID" value="{{ $dt['domainLangID'] }}">
                                        <input type="hidden" name="extension" value="{{ $dt['domainExtensionID'] }}">
                                        <input type="hidden" name="selectedYear" id="selectedYear_{{ $dt['domainName'] }}">

                                        @if($dt['domainAvailability'] == true)
                                            <div class="row align-items-center">
                                                <div class="col-md-5">
                                                    <label>
                                                        <b>
                                                            <i style="color:green;" class="bx bx-check"></i> 
                                                            {{ $dt['domainName'] }} 
                                                            @if($dt['domainPunycode'] != null) <br> ({{ $dt['domainPunycode'] }}) @endif
                                                        </b>
                                                    </label>
                                                </div>
                                                <div class="col-md-4">
                                                    <select name="domainDuration" class="form-control domain-duration" required
                                                            onchange="updateSelectedYear(this, '{{ $dt['domainName'] }}')">
                                                        @foreach($dt['domainPrice'] as $pr)
                                                            <option value="{{ $pr->price }}" data-year="{{ $pr->year }}" data-id="{{ $pr->id }}">
                                                                {{ $pr->year }} years (₹{{ $pr->price }}+Taxes)
                                                            </option>
                                                        @endforeach
                                                    </select>
                                                </div>
                                                <div class="col-md-3 text-md-start text-center mt-3 mt-md-0">
                                                    @if(Auth::check())
                                                        <button type="submit" class="btn btn-success apply-btn razorpay-btn"
                                                            data-domain="{{ $dt['domainName'] }}"
                                                            data-lang-id="{{ $dt['domainLangID'] }}"
                                                            data-ext-id="{{ $dt['domainExtensionID'] }}">
                                                            Proceed
                                                        </button>
                                                    @else
                                                        <a href="{{ route('register') }}" class="btn btn-success apply-btn">Proceed</a>
                                                    @endif
                                                </div>
                                            </div>
                                        @else
                                            <div class="row my-3">
                                                <div class="col-md-6 d-flex align-items-center text-danger">
                                                    <i class="bx bx-danger me-2"></i>  
                                                    <label><b>{{ $dt['domainName'] }}</b><br>
                                                        <span>{{ $dt['domainMessage'] ?? '' }}</span>
                                                    </label>
                                                </div>

                                                <div class="col-md-6 text-md-end text-center mt-3 mt-md-0">
                                                    <a href="#" class="btn btn-danger">Not Available</a>
                                                    <a href="{{ url('search') }}" class="btn btn-info ms-3">Search another domain</a>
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
 <script>
        function updateSelectedYear(selectElement, domainName) {
            const selectedYear = selectElement.options[selectElement.selectedIndex].getAttribute('data-year');
            const hiddenInput = document.getElementById('selectedYear_' + domainName);
            hiddenInput.value = selectedYear;
        }
    </script>

    <script>
        document.querySelector('input[name="domain"]').addEventListener('input', function (e) {
            this.value = this.value.replace(/\./g, '');
        });
    </script>

</x-userlayout>

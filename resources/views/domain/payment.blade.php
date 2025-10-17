<x-userlayout>
    <div class="page-body">
        <div class="container-fluid">
            <div class="page-title">
                <div class="row">
                    <div class="col-sm-6 col-12">
                        <h2>Checkout</h2>
                    </div>
                   
                </div>
            </div>
        </div>

        <div class="container-fluid">
            <div class="card">
                <div class="card-header card-no-border pb-0">
                    <h3>Billing Details</h3>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-xl-6 col-sm-12">
                            <form method="POST" action="{{ route('payment.complete') }}">
                                @csrf
                                 <input type="hidden" name="razorpay_payment_id" id="razorpay_payment_id">
                                <input type="hidden" name="razorpay_order_id" id="razorpay_order_id">
                                <input type="hidden" name="razorpay_signature" id="razorpay_signature">
                                <div class="row">
                                    <div class="mb-3 col-sm-12">
                                        <label for="first_name"> Name</label>
                                        <input class="form-control" id="name" name="name" type="text" 
                                               value="{{ Auth::user()->name ?? '' }}" required />
                                    </div>
                                   
                                </div>
                                    <input type="hidden" name="discount_id" value="{{ $discountId }}">
                                    <input type="hidden" name="discount_amount" value="{{ $discountAmount  }}">
                                        
                                <div class="row">
                                    <div class="mb-3 col-sm-6">
                                        <label for="phone">Phone</label>
                                        <input class="form-control" id="phone" name="phone" type="text" 
                                               value="{{ Auth::user()->contact_number ?? '' }}" required />
                                    </div>
                                  <div class="mb-3 col-sm-6">
                                <label for="email">Email Address</label>
                                <input class="form-control" readonly id="email" name="email" type="email" 
                                    value="{{ Auth::user()->email ?? '' }}" required />
                            </div>

                                </div>

                                <!-- Dynamic Country Dropdown -->
                                <div class="mb-3">
                                    <label for="country">Country</label>
                                    <select class="form-control" id="country" name="country" required>
                                        <option value="" disabled selected>Select Country</option>
                                    </select>
                                </div>

                                <!-- Dynamic State Dropdown -->
                                <div class="mb-3">
                                    <label for="state">State</label>
                                    <select class="form-control" id="state" name="state" required disabled>
                                        <option value="" disabled selected>Select State</option>
                                    </select>
                                </div>

                                <!-- Dynamic City Dropdown -->
                                <div class="mb-3">
                                    <label for="city">City</label>
                                    <select class="form-control" id="city" name="city" required disabled>
                                        <option value="" disabled selected>Select City</option>
                                    </select>
                                </div>

                                <div class="mb-3">
                                    <label for="address">Address</label>
                                    <input class="form-control" id="address" name="address" type="text" 
                                           value="{{ Auth::user()->address ?? '' }}" required />
                                </div>

                                
                            </form>
                        </div>

                         <div class="col-xl-6 col-sm-12">
                            <div class="checkout-details">
                                @if (session('success'))
                                        <script>alert('{{ session('success') }}');</script>
                                    @endif
                                    @if (session('error'))
                                        <script>alert('{{ session('error') }}');</script>
                                    @endif

                                <div class="order-box">
                                    <div class="title-box">
                                        <div class="checkbox-title">
                                            <h3>Product</h3><span>Total</span>
                                        </div>
                                    </div>
                                    <ul class="qty">
                                        <li>{{ $domain }} <span>₹ {{ $price }}</span></li>
                                    </ul>
                                    <p>Duration: {{ $duration }} Years</p>
                                    <ul class="sub-total">
                                        <li>Subtotal <span class="count">₹ {{ $totalPrice }}</span></li>
                                    </ul>
                                    {{-- @if ($discountAmount > 0)
                                        <li>Discount <span class="count">- ₹ {{ $discountAmount }}</span></li>
                                    @endif --}}
                                   
                                   
                                  <form method="POST" action="{{ route('payment.complete') }}" id="checkout-form">
                                        @csrf
                                        <input type="hidden" name="amount" value="{{ $totalPrice }}">
                                        <input type="hidden" name="domain" value="{{ $domain }}">
                                        <input type="hidden" name="duration" value="{{ $duration }}">

                                            <input type="hidden" name="discount_id" value="{{ $discountId }}">
                                            <input type="hidden" name="discount_amount " value="{{ $discountAmount  }}">
                                        
                                       <input type="hidden" name="razorpay_payment_id" id="razorpay_payment_id">
                                        <input type="hidden" name="razorpay_order_id" id="razorpay_order_id">
                                        <input type="hidden" name="razorpay_signature" id="razorpay_signature">


                                        <!-- User Info Fields -->
                                        <input class="form-control" id="name" name="name" type="hidden" value="{{ Auth::user()->name ?? '' }}" required>
                                        <input class="form-control" id="phone" name="phone" type="hidden" value="{{ Auth::user()->phone ?? '' }}" required>
                                        <input class="form-control" id="email" name="email" type="hidden" value="{{ Auth::user()->email ?? '' }}" readonly>
                                        <select id="country" name="country" class="form-control" required style="display:none"></select>
                                        <select id="state" name="state" class="form-control" required disabled readonly style="display:none"></select>
                                        <select id="city" name="city" class="form-control" required readonly style="display:none"></select>
                                        <input class="form-control" id="address" name="address" type="hidden" value="{{ Auth::user()->address ?? '' }}" required>

                                        <!-- Place Order Button -->
                                        {{-- <button type="button" class="btn btn-primary mt-3" id="razorpay-button" disabled>Place Order</button>
                                   --}}

                                   <button type="button" class="btn btn-primary mt-3" id="razorpay-button">Place Order</button>

                                    </form>


                                   {{-- <div class="order-place mt-3">
                                        <button type="button" id="razorpay-button" class="btn btn-primary">Place Order</button>
                                    </div> --}}
                                </div>
                            </div>
                        </div>

                    </div>
                </div>
            </div>
        </div>
    </div>


<script>
    


</script>



    <script>
    document.addEventListener('DOMContentLoaded', function () {
        const countrySelect = document.getElementById("country");
        const stateSelect = document.getElementById("state");
        const citySelect = document.getElementById("city");

        // Load countries from API
        fetch("https://countriesnow.space/api/v0.1/countries/positions")
            .then(res => res.json())
            .then(data => {
                data.data.forEach(country => {
                    const option = document.createElement("option");
                    option.value = country.name;
                    option.textContent = country.name;

                    // Pre-select if old value matches
                    if ("{{ old('country', Auth::user()->country) }}" === country.name) {
                        option.selected = true;
                    }
                    countrySelect.appendChild(option);
                });

                // If country pre-selected, load states
                if (countrySelect.value) {
                    loadStates(countrySelect.value);
                }
            });

        // On country change, load states
        countrySelect.addEventListener("change", () => {
            loadStates(countrySelect.value);
        });

        // On state change, load cities
        stateSelect.addEventListener("change", () => {
            loadCities(countrySelect.value, stateSelect.value);
        });

        function loadStates(country) {
            stateSelect.innerHTML = '<option value="">Loading...</option>';
            citySelect.innerHTML = '<option value="">Select City</option>';
            stateSelect.disabled = false;
            citySelect.disabled = true;

            fetch("https://countriesnow.space/api/v0.1/countries/states", {
                method: "POST",
                headers: { "Content-Type": "application/json" },
                body: JSON.stringify({ country })
            })
            .then(res => res.json())
            .then(data => {
                stateSelect.innerHTML = '<option value="">Select State</option>';
                if (data.data && data.data.states.length > 0) {
                    data.data.states.forEach(state => {
                        const option = document.createElement("option");
                        option.value = state.name;
                        option.textContent = state.name;

                        if ("{{ old('state', Auth::user()->state) }}" === state.name) {
                            option.selected = true;
                        }
                        stateSelect.appendChild(option);
                    });

                    // If state pre-selected, load cities
                    if (stateSelect.value) {
                        loadCities(country, stateSelect.value);
                    }
                } else {
                    stateSelect.innerHTML = '<option value="">No states available</option>';
                }
            });
        }

        function loadCities(country, state) {
            citySelect.innerHTML = '<option value="">Loading...</option>';
            citySelect.disabled = false;

            fetch("https://countriesnow.space/api/v0.1/countries/state/cities", {
                method: "POST",
                headers: { "Content-Type": "application/json" },
                body: JSON.stringify({ country, state })
            })
            .then(res => res.json())
            .then(data => {
                citySelect.innerHTML = '<option value="">Select City</option>';
                if (data.data && data.data.length > 0) {
                    data.data.forEach(city => {
                        const option = document.createElement("option");
                        option.value = city;
                        option.textContent = city;

                        if ("{{ old('city', Auth::user()->city) }}" === city) {
                            option.selected = true;
                        }
                        citySelect.appendChild(option);
                    });
                } else {
                    citySelect.innerHTML = '<option value="">No cities available</option>';
                }
            });
        }
    });
    </script>

    <script src="https://checkout.razorpay.com/v1/checkout.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function () {
    const razorpayButton = document.getElementById('razorpay-button');

    razorpayButton.addEventListener('click', function () {
       const form = document.querySelector('form[action="{{ route('payment.complete') }}"]');


        // Grab all inputs
        const name = document.getElementById('name').value.trim();
        const phone = document.getElementById('phone').value.trim();
        const email = document.getElementById('email').value.trim();
        const country = document.getElementById('country').value;
        const state = document.getElementById('state').value;
        const city = document.getElementById('city').value;
        const address = document.getElementById('address').value.trim();

        // Validation
        if (!name || !phone || !email || !country || !state || !city || !address) {
            alert("Please fill in all fields before placing the order.");
            return;
        }

        razorpayButton.disabled = true;
        razorpayButton.innerText = 'Processing...';

        fetch("{{ route('razorpay.createOrder') }}", {
            method: "POST",
            headers: {
                "Content-Type": "application/json",
                "X-CSRF-TOKEN": "{{ csrf_token() }}",
            },
            body: JSON.stringify({
                name,
                phone,
                email,
                country,
                state,
                city,
                address,
                amount: {{ $totalPrice }},
                domain: "{{ $domain }}",
                duration: "{{ $duration }}",
                 discount_id: "{{ $discountId }}",  
                  discount_amount: "{{ $discountAmount }}"  
            })
        })
        .then(response => {
            if (!response.ok) throw response;
            return response.json();
        })
        .then(data => {
            razorpayButton.disabled = false;
            razorpayButton.innerText = 'Place Order';

            const options = {
                "key": "{{ env('RAZORPAY_KEY_ID') }}",
                "amount": {{ $totalPrice * 100 }},
                "currency": "INR",
                "order_id": data.id,
                "name": "Domain Purchase",
                "description": "Payment for domain: {{ $domain }}",
                "handler": function (response) {
                    // Fill Razorpay fields in form
                    document.getElementById('razorpay_payment_id').value = response.razorpay_payment_id;
                    document.getElementById('razorpay_order_id').value = response.razorpay_order_id;
                    document.getElementById('razorpay_signature').value = response.razorpay_signature;

                    form.submit();
                },
                "prefill": {
                    "name": name,
                    "email": email,
                    "contact": phone
                },
                "theme": {
                    "color": "#F37254"
                }
            };

            const rzp = new Razorpay(options);
            rzp.open();
        })
        .catch(async error => {
            try {
                const errorData = await error.json();
                const msg = Object.values(errorData.messages || {}).flat().join('\n') || errorData.error || 'Unexpected error';
                alert("Payment Error: " + msg);
            } catch {
                alert("Unexpected error occurred. Try again.");
            }

            razorpayButton.disabled = false;
            razorpayButton.innerText = 'Place Order';
        });
    });
});
</script>


</x-userlayout>

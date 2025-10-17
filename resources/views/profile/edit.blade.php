
<x-userlayout>
<div class="page-body">
          <div class="container-fluid">
            <div class="page-title">
              <div class="row">
<div class="container">
   

    <div class="card">
    <div class="card-header card-no-border pb-0">
    <h3>Profile</h3>
    <p class="mt-1 mb-0">
        Fill up your true details.   </p>
    </div>
    <div class="card-body">


    @if(session('success'))
      <div class="alert alert-success">{{ session('success') }}</div>
    @endif

<form method="POST" action="{{ route('profile.update') }}" class="row g-3 needs-validation basic-form" novalidate>
    @csrf
    @method('PUT')

     <div class="col-sm-6">
        <label for="name" class="form-label">Name <span class="text-danger">*</span></label>
        <input 
            type="text" 
            class="form-control @error('name') is-invalid @enderror" 
            id="name" 
            name="name" 
            readonly
            placeholder="Enter your name" 
            value="{{ old('name', auth()->user()->name) }}" 
            required>
        @error('name')
            <div class="invalid-feedback d-block">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-sm-6">
        <label for="contact_number" class="form-label">Contact Number</label>
        <input 
            type="tel" 
            class="form-control @error('contact_number') is-invalid @enderror" 
            id="contact_number" 
            name="contact_number" 
            placeholder="Enter number" 
            value="{{ old('contact_number', auth()->user()->contact_number) }}">
        @error('contact_number')
            <div class="invalid-feedback d-block">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-sm-6">
        <label for="email" class="form-label">Email <span class="text-danger">*</span></label>
        <input 
            type="email" 
            class="form-control @error('email') is-invalid @enderror" 
            id="email" 
            name="email" 
            readonly
            placeholder="admiro@example.com" 
            value="{{ old('email', auth()->user()->email) }}" 
            required>
        @error('email')
            <div class="invalid-feedback d-block">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-12">
        <label for="address" class="form-label">Address</label>
        <textarea 
            class="form-control @error('address') is-invalid @enderror" 
            id="address" 
            name="address" 
            rows="3">{{ old('address', auth()->user()->address) }}</textarea>
        @error('address')
            <div class="invalid-feedback d-block">{{ $message }}</div>
        @enderror
    </div>



    <div class="col-sm-4">
        <label for="countrySelect" class="form-label">Country</label>
        <select
            class="form-select @error('country') is-invalid @enderror"
            id="countrySelect"
            name="country"
            required
        >
            <option value="" disabled selected>Select Country</option>
            <!-- options populated dynamically -->
        </select>
        @error('country')
            <div class="invalid-feedback d-block">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-sm-4">
        <label for="stateSelect" class="form-label">State</label>
        <select
            class="form-select @error('state') is-invalid @enderror"
            id="stateSelect"
            name="state"
            required
        >
            <option value="" disabled selected>Select State</option>
            <!-- options populated dynamically -->
        </select>
        @error('state')
            <div class="invalid-feedback d-block">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-sm-4">
        <label for="citySelect" class="form-label">City</label>
        <select
            class="form-select @error('city') is-invalid @enderror"
            id="citySelect"
            name="city"
            required
        >
            <option value="" disabled selected>Select City</option>
            <!-- options populated dynamically -->
        </select>
        @error('city')
            <div class="invalid-feedback d-block">{{ $message }}</div>
        @enderror
    </div>

    <!-- Other fields/buttons -->
    <div class="col-12 text-end">
        <button type="submit" class="btn btn-primary">
            Save Changes
        </button>
    </div>
</form>


</div>
</div>
</div>
</div>
</div>
    </div>

    <script>
document.addEventListener('DOMContentLoaded', function () {
    const countrySelect = document.getElementById("countrySelect");
    const stateSelect = document.getElementById("stateSelect");
    const citySelect = document.getElementById("citySelect");

    // Load countries from API
    fetch("https://countriesnow.space/api/v0.1/countries/positions")
        .then(res => res.json())
        .then(data => {
            data.data.forEach(country => {
                const option = document.createElement("option");
                option.value = country.name;
                option.textContent = country.name;

                // Pre-select if old value matches
                if ("{{ old('country', auth()->user()->country) }}" === country.name) {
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

        fetch("https://countriesnow.space/api/v0.1/countries/states", {
            method: "POST",
            headers: { "Content-Type": "application/json" },
            body: JSON.stringify({ country })
        })
        .then(res => res.json())
        .then(data => {
            stateSelect.innerHTML = '<option value="" disabled>Select State</option>';
            if (data.data && data.data.states.length > 0) {
                data.data.states.forEach(state => {
                    const option = document.createElement("option");
                    option.value = state.name;
                    option.textContent = state.name;

                    if ("{{ old('state', auth()->user()->state) }}" === state.name) {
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

        fetch("https://countriesnow.space/api/v0.1/countries/state/cities", {
            method: "POST",
            headers: { "Content-Type": "application/json" },
            body: JSON.stringify({ country, state })
        })
        .then(res => res.json())
        .then(data => {
            citySelect.innerHTML = '<option value="" disabled>Select City</option>';
            if (data.data && data.data.length > 0) {
                data.data.forEach(city => {
                    const option = document.createElement("option");
                    option.value = city;
                    option.textContent = city;

                    if ("{{ old('city', auth()->user()->city) }}" === city) {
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

</x-userlayout>
<x-adminlayout>
    <div class="page-body">
        <div class="container-fluid">
            <div class="page-title">
                <div class="row">
                    <div class="col-sm-6 col-12">
                        <h2>Edit Offer</h2>
                    </div>
                </div>
            </div>
        </div>

        <div class="container-fluid">
            <div class="row">
                <div class="col-sm-12">
                    @if (session('success'))
    <div class="alert alert-success">
        {{ session('success') }}
    </div>
@endif

                    <div class="card">
                        <div class="card-header card-no-border pb-0">
                            <h3>Edit Offer Form</h3>
                            <p class="mt-1 mb-0">Modify the details of the selected offer.</p>
                        </div>
                        <div class="card-body">
                            <!-- Edit Offer Form -->
                            <form action="{{ route('admin.update-offer', $offer->id) }}" method="POST" enctype="multipart/form-data" class="row g-3 needs-validation custom-input tooltip-valid validation-forms" novalidate>
                                @csrf
                                @method('PUT')

                                <!-- Offer Title -->
                                <div class="col-md-4 position-relative">
                                    <label class="form-label" for="title">Title</label>
                                    <input class="form-control" id="title" name="title" type="text" value="{{ old('title', $offer->title) }}" placeholder="Offer Title" required>
                                    <div class="invalid-tooltip">Please provide a valid title.</div>
                                </div>

                                <!-- Discount Type -->
                            <div class="col-md-3 position-relative">
                                <label class="form-label" for="discount_type">Discount Type</label>
                                <select class="form-select" id="discount_type" name="discount_type" required>
                                    <option value="flat" {{ $offer->discount_type == 'flat' ? 'selected' : '' }}>Flat</option>
                                    <option value="percentage" {{ $offer->discount_type == 'percentage' ? 'selected' : '' }}>Percentage</option>
                                </select>
                                <div class="invalid-tooltip">Please select a valid discount type.</div>
                            </div>


                                <!-- Offer Discount -->
                                <div class="col-md-3 position-relative">
                                    <label class="form-label" for="discount">Discount</label>
                                    <input class="form-control" id="discount" name="discount" type="number" value="{{ old('discount', $offer->discount) }}" min="0" max="100" placeholder="Offer Discount" required>
                                    <div class="invalid-tooltip">Please provide a valid discount percentage.</div>
                                </div>

                                <!-- Expiration Date -->
                                <div class="col-md-3 position-relative">
                                    <label class="form-label" for="exp_date">Expiration Date</label>
                                    <input class="form-control" id="exp_date" name="exp_date" type="date" value="{{ old('exp_date', \Carbon\Carbon::parse($offer->exp_date)->toDateString()) }}" required>
                                    <div class="invalid-tooltip">Please provide a valid expiration date.</div>
                                </div>

                                  <!-- Offer Description -->
                                <div class="col-md-4 position-relative">
                                    <label class="form-label" for="description">Description</label>
                                    <textarea class="form-control" id="description" name="description" rows="4" placeholder="Offer Description" required>{{ old('description', $offer->description) }}</textarea>
                                    <div class="invalid-tooltip">Please provide a valid description.</div>
                                </div>

                                <!-- Offer Status -->
                                {{-- <div class="col-md-3 position-relative">
                                    <label class="form-label" for="status">Status</label>
                                    <select class="form-select" id="status" name="status" required>
                                        <option value="1" {{ $offer->status == 1 ? 'selected' : '' }}>Active</option>
                                        <option value="0" {{ $offer->status == 0 ? 'selected' : '' }}>Inactive</option>
                                    </select>
                                    <div class="invalid-tooltip">Please select a valid status.</div>
                                </div> --}}

                                  <input type="hidden" value="1" name="status">

                                <!-- Submit Button -->
                                <div class="col-12">
                                    <button class="btn btn-primary" type="submit">Update Offer</button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-adminlayout>

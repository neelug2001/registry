<x-adminlayout>
    <div class="page-body">
        <div class="container-fluid">
            <div class="page-title">
                <div class="row">
                    <div class="col-sm-6 col-12">
                        <h2>Add New Offer</h2>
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
                            <h3>Offer Form</h3>
                            <p class="mt-1 mb-0">Please fill in the details of the new offer.</p>
                        </div>
                        <div class="card-body">
                            <form action="{{ route('admin.add-offer') }}" method="POST" enctype="multipart/form-data" class="row g-3 needs-validation custom-input tooltip-valid validation-forms" novalidate>
                                @csrf

                                <!-- Offer Title -->
                                <div class="col-md-4 position-relative">
                                    <label class="form-label" for="title">Title</label>
                                    <input class="form-control" id="title" name="title" type="text" placeholder="Offer Title" required>
                                    <div class="invalid-tooltip">Please provide a valid title.</div>
                                </div>

                               <!-- Discount Type -->
                                <div class="col-md-3 position-relative">
                                    <label class="form-label" for="discount_type">Discount Type</label>
                                    <select class="form-select" id="discount_type" name="discount_type" required>
                                        <option value="flat" selected>Flat</option>
                                        <option value="percentage">Percentage</option>
                                    </select>
                                    <div class="invalid-tooltip">Please select a valid discount type.</div>
                                </div>


                                <!-- Offer Discount -->
                                <div class="col-md-3 position-relative">
                                    <label class="form-label" for="discount">Discount</label>
                                    <input class="form-control" id="discount" name="discount" type="number" min="0" max="100" placeholder="Offer Discount" required>
                                    <div class="invalid-tooltip">Please provide a valid discount percentage.</div>
                                </div>

                                <!-- Expiration Date -->
                                <div class="col-md-3 position-relative">
                                    <label class="form-label" for="exp_date">Expiration Date</label>
                                    <input class="form-control" id="exp_date" name="exp_date" type="date" required>
                                    <div class="invalid-tooltip">Please provide a valid expiration date.</div>
                                </div>
                                <!-- #region -->

                                 <!-- Offer Description -->
                                <div class="col-md-4 position-relative">
                                    <label class="form-label" for="description">Description</label>
                                    <textarea class="form-control" id="description" name="description" rows="4" placeholder="Offer Description" required></textarea>
                                    <div class="invalid-tooltip">Please provide a valid description.</div>
                                </div>

                                <!-- Offer Status -->
                                {{-- <div class="col-md-3 position-relative">
                                    <label class="form-label" for="status">Status</label>
                                    <select class="form-select" id="status" name="status" required>
                                        <option value="1" selected>Active</option>
                                        <option value="0">Inactive</option>
                                    </select>
                                    <div class="invalid-tooltip">Please select a valid status.</div>
                                </div> --}}

                                <input type="hidden" value="1" name="status">

                                <!-- Submit Button -->
                                <div class="col-12">
                                    <button class="btn btn-primary" type="submit">Add Offer</button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Offer List Section (Optional) -->
    <div class="container-fluid">
        <div class="row">
            <div class="col-sm-12">
                <div class="card">
                    <div class="card-header card-no-border pb-0">
                        <h3>Current Offers</h3>
                        <p class="mt-1 mb-0">View and manage the list of available offers.</p>
                    </div>
                    <div class="card-body dt-ext table-responsive">
                         <table class="display" id="export-button">
                            <thead>
                                <tr>
                                    <th>Title</th>
                                    <th>Description</th>
                                    <th>Discount Type</th> 
                                    <th>Discount</th>
                                     
                                    <th>Expiration Date</th>
                                    <th>Status</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                               @foreach($offers as $offer)
    <tr>
        <td>{{ $offer->title }}</td>
        <td>{{ $offer->description }}</td>
          <td>{{ ucfirst($offer->discount_type) }}</td> 
        <td>{{ $offer->discount }}</td>
        <td>{{ \Carbon\Carbon::parse($offer->exp_date)->format('d-m-Y') }}</td>
        <td>
            @if (\Carbon\Carbon::now()->gt(\Carbon\Carbon::parse($offer->exp_date)))
               <span class="badge badge-danger"> Expired</span>
            @else
              <span class="badge badge-success">   Active</span>
            @endif
        </td>
      <td style="display: flex; align-items: center;">
            <a href="{{ route('admin.edit-offer', $offer->id) }}" class="btn btn-info btn-sm">
                <i class="fa-solid fa-edit"></i>
            </a>
            <form action="{{ route('admin.delete-offer', $offer->id) }}" method="POST" class="delete-offer-form" style="margin-left: 10px;">
                @csrf
                @method('DELETE')
                <button type="button" class="btn btn-danger btn-sm delete-button">
                    <i class="fa-solid fa-trash"></i>
                </button>
            </form>
        </td>


    </tr>
@endforeach

                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
 <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
        document.querySelectorAll('.delete-button').forEach(button => {
            button.addEventListener('click', function() {
                const form = this.closest('form');
                Swal.fire({
                    title: 'Are you sure?',
                    text: "This offer will be permanently deleted!",
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonText: 'Yes, delete it!',
                    cancelButtonText: 'No, cancel!',
                    reverseButtons: true
                }).then((result) => {
                    if (result.isConfirmed) {
                        form.submit();  
                    }
                });
            });
        });
    </script>


</x-adminlayout>
